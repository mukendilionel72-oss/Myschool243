<?php
// app/Http/Controllers/Aide/AgentController.php

namespace App\Http\Controllers\Aide;

use App\Http\Controllers\Controller;
use App\Services\Aide\AgentIAService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AgentController extends Controller
{
    protected AgentIAService $agent;
    
    public function __construct(AgentIAService $agent)
    {
        $this->agent = $agent;
    }
    
    /**
     * ✅ Vérifier si l'utilisateur a accès à l'assistant IA
     * Tous les rôles sauf SUPER_ADMIN ont accès
     */
    private function hasAccess(): bool
    {
        $user = Auth::user();
        
        if (!$user || !$user->role) {
            return false;
        }
        
        // ❌ Seul le SUPER ADMIN n'a pas accès
        if ($user->role->code_role === 'SUPER_ADMIN') {
            return false;
        }
        
        // ✅ Tous les autres rôles ont accès
        return true;
    }
    
    /**
     * Page de l'assistant IA avec statistiques
     */
    public function index()
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            abort(403, 'Accès non autorisé. L\'assistant IA est réservé aux utilisateurs des établissements.');
        }
        
        $stats = $this->getStats();
        
        return view('components.aide.agent', compact('stats'));
    }
    
    /**
     * Récupérer les statistiques réelles de l'assistant
     */
    private function getStats(): array
    {
        $userId = Auth::id();
        
        if (!$userId) {
            return [
                'total_questions' => 0,
                'satisfaction_rate' => 0,
                'avg_response_time' => '0s',
                'questions_today' => 0
            ];
        }
        
        // Total des questions posées par l'utilisateur
        $totalQuestions = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->count();
        
        // Taux de satisfaction (questions jugées utiles)
        $totalEvaluations = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->whereNotNull('evaluation')
            ->count();
        
        $evaluationsUtiles = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->where('evaluation', 'utile')
            ->count();
        
        $satisfactionRate = $totalEvaluations > 0 
            ? round(($evaluationsUtiles / $totalEvaluations) * 100) 
            : 0;
        
        // Temps de réponse moyen (en secondes)
        $avgResponseTimeMs = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->whereNotNull('response_time')
            ->avg('response_time');
        
        $avgResponseTime = $avgResponseTimeMs 
            ? round($avgResponseTimeMs / 1000, 1) . 's' 
            : '0s';
        
        // Nombre de questions aujourd'hui
        $questionsAujourdhui = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->whereDate('created_at', Carbon::today())
            ->count();
        
        return [
            'total_questions' => $totalQuestions,
            'satisfaction_rate' => $satisfactionRate,
            'avg_response_time' => $avgResponseTime,
            'questions_today' => $questionsAujourdhui
        ];
    }
    
    /**
     * API: Poser une question
     */
    public function ask(Request $request)
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé. L\'assistant IA est réservé aux utilisateurs des établissements.'
            ], 403);
        }
        
        try {
            $request->validate([
                'question' => 'required|string|max:500'
            ]);
            
            $startTime = microtime(true);
            $userId = Auth::id();
            $sessionId = session()->getId();
            
            // Définir l'utilisateur
            $this->agent->setUser(Auth::user());
            
            // Générer la réponse
            $response = $this->agent->answer($request->question);
            
            $responseTimeMs = round((microtime(true) - $startTime) * 1000);
            
            // Sauvegarder l'interaction
            $interactionId = DB::table('aide_conversations')->insertGetId([
                'utilisateur_id' => $userId,
                'session_id' => $sessionId,
                'message' => $request->question,
                'reponse' => $response['reponse'],
                'articles_suggests' => isset($response['connaissances']) ? json_encode($response['connaissances']) : null,
                'confidence' => $response['confidence'] ?? 0.5,
                'response_time' => $responseTimeMs,
                'created_at' => now()
            ]);
            
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $interactionId,
                    'reponse' => $response['reponse'],
                    'connaissances' => $response['connaissances'] ?? [],
                    'module' => $response['module'],
                    'confidence' => $response['confidence'],
                    'response_time' => round($responseTimeMs / 1000, 1)
                ]
            ]);
            
        } catch (\Exception $e) {
            Log::error('Erreur AgentController ask: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue. Veuillez réessayer.'
            ], 500);
        }
    }
    
   /**
 * API: Évaluer la réponse
 */
public function evaluate(Request $request)
{
    // ✅ Vérifier l'accès
    if (!$this->hasAccess()) {
        return response()->json([
            'success' => false,
            'message' => 'Accès non autorisé.'
        ], 403);
    }
    
    $request->validate([
        'question' => 'required|string',
        'utile' => 'required|boolean'
    ]);
    
    try {
        $userId = Auth::id();
        $evaluation = $request->utile ? 'utile' : 'inutile';
        
        // ✅ Récupérer la dernière question de l'utilisateur
        $conversation = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->where('message', $request->question)
            ->whereNull('evaluation')
            ->latest('created_at')
            ->first();
        
        if (!$conversation) {
            return response()->json([
                'success' => false,
                'message' => 'Aucune conversation trouvée ou déjà évaluée.'
            ], 404);
        }
        
        // ✅ Mettre à jour l'évaluation
        $updated = DB::table('aide_conversations')
            ->where('id', $conversation->id)
            ->update([
                'evaluation' => $evaluation,
                'evaluated_at' => now()
            ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Merci pour votre évaluation !'
        ]);
        
    } catch (\Exception $e) {
        Log::error('Erreur evaluate: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Erreur lors de l\'évaluation: ' . $e->getMessage()
        ], 500);
    }
}
    
    /**
     * API: Récupérer les statistiques
     */
    public function stats()
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.'
            ], 403);
        }
        
        $stats = $this->getStats();
        
        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
    
    /**
     * ✅ Suggestions de questions adaptées au rôle
     * (Sans SUPER ADMIN)
     */
    public function suggestions()
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.'
            ], 403);
        }
        
        $user = Auth::user();
        $role = $user?->role?->code_role ?? 'USER';
        
        // ✅ Suggestions pour tous les rôles (sauf SUPER_ADMIN)
        $suggestionsByRole = [
            'ADMIN_ECOLE' => [
                'Comment ajouter un nouvel enseignant ?',
                'Comment créer une classe ?',
                'Comment configurer l\'année scolaire ?',
                'Comment gérer les frais scolaires ?',
                'Comment générer des bulletins ?',
                'Comment importer des élèves ?',
                'Comment gérer les absences ?'
            ],
            'ENSEIGNANT' => [
                'Comment faire l\'appel des présences ?',
                'Comment saisir des notes ?',
                'Comment justifier une absence ?',
                'Comment consulter mon emploi du temps ?',
                'Comment calculer les moyennes ?',
                'Comment exporter mes notes ?'
            ],
            'PARENT' => [
                'Comment suivre les notes de mon enfant ?',
                'Comment justifier une absence ?',
                'Comment consulter les bulletins ?',
                'Comment payer les frais scolaires ?',
                'Comment contacter l\'école ?',
                'Comment voir l\'emploi du temps ?'
            ],
            'ELEVE' => [
                'Comment consulter mes notes ?',
                'Comment voir mon classement ?',
                'Comment accéder à mes bulletins ?',
                'Comment signaler une absence ?',
                'Comment voir l\'emploi du temps ?',
                'Comment contacter mes professeurs ?'
            ],
            'DIRECTION' => [
                'Comment valider les bulletins ?',
                'Comment gérer les inscriptions ?',
                'Comment consulter les statistiques ?',
                'Comment gérer les enseignants ?',
                'Comment approuver les absences ?'
            ],
            'SECRETAIRE' => [
                'Comment inscrire un nouvel élève ?',
                'Comment gérer les dossiers ?',
                'Comment modifier les informations ?',
                'Comment générer les certificats ?'
            ],
            'COMPTABLE' => [
                'Comment enregistrer un paiement ?',
                'Comment générer une facture ?',
                'Comment consulter les impayés ?',
                'Comment gérer les devises ?'
            ],
            'CENSEUR' => [
                'Comment gérer la discipline ?',
                'Comment consulter les sanctions ?',
                'Comment suivre les absences ?'
            ],
            'PREFET' => [
                'Comment gérer les classes ?',
                'Comment organiser les examens ?',
                'Comment suivre les résultats ?'
            ]
        ];
        
        // ✅ Rôle par défaut pour les autres rôles non listés
        $defaultSuggestions = [
            'Comment utiliser l\'assistant ?',
            'Comment consulter mon profil ?',
            'Comment modifier mon mot de passe ?',
            'Comment contacter le support ?'
        ];
        
        $suggestions = $suggestionsByRole[$role] ?? $defaultSuggestions;
        
        return response()->json([
            'success' => true,
            'suggestions' => $suggestions
        ]);
    }
    
    /**
     * API: Historique des conversations
     */
    public function historique(Request $request)
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.'
            ], 403);
        }
        
        $userId = Auth::id();
        $limit = $request->get('limit', 20);
        
        $historique = DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get(['id', 'message', 'reponse', 'evaluation', 'created_at']);
        
        return response()->json([
            'success' => true,
            'data' => $historique
        ]);
    }
    
    /**
     * API: Supprimer une interaction
     */
    public function deleteInteraction(int $id)
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.'
            ], 403);
        }
        
        $userId = Auth::id();
        
        $deleted = DB::table('aide_conversations')
            ->where('id', $id)
            ->where('utilisateur_id', $userId)
            ->delete();
        
        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Conversation supprimée'
            ]);
        }
        
        return response()->json([
            'success' => false,
            'message' => 'Conversation non trouvée'
        ], 404);
    }
    
    /**
     * API: Effacer tout l'historique
     */
    public function clearHistory()
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé.'
            ], 403);
        }
        
        $userId = Auth::id();
        
        DB::table('aide_conversations')
            ->where('utilisateur_id', $userId)
            ->delete();
        
        return response()->json([
            'success' => true,
            'message' => 'Historique effacé'
        ]);
    }
}