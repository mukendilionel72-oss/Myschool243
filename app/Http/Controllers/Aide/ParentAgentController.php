<?php

namespace App\Http\Controllers\Aide;

use App\Http\Controllers\Controller;
use App\Services\Aide\ParentAgentIAService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ParentAgentController extends Controller
{
    protected ParentAgentIAService $agent;
    
    public function __construct(ParentAgentIAService $agent)
    {
        $this->agent = $agent;
    }
    
    /**
     * ✅ Vérifier si l'utilisateur parent a accès à l'assistant IA
     */
    private function hasAccess(): bool
    {
        $user = Auth::user();
        
        if (!$user || !$user->role) {
            return false;
        }
        
        // ✅ Seul le rôle PARENT a accès à cet assistant
        if ($user->role->code_role !== 'PARENT') {
            return false;
        }
        
        return true;
    }
    
    /**
     * Page de l'assistant IA parent avec statistiques
     */
    public function index()
    {
        // ✅ Vérifier l'accès
        if (!$this->hasAccess()) {
            abort(403, 'Accès non autorisé. Cet assistant est réservé aux parents d\'élèves.');
        }
        
        $stats = $this->getStats();
        
        return view('Home/Home-page/Espace-parent/aide/parent-agent', compact('stats'));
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
                'message' => 'Accès non autorisé. Cet assistant est réservé aux parents d\'élèves.'
            ], 403);
        }
        
        try {
            $request->validate([
                'question' => 'required|string|max:500'
            ]);
            
            $startTime = microtime(true);
            $userId = Auth::id();
            $sessionId = session()->getId();
            
            // Définir l'utilisateur parent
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
            Log::error('Erreur ParentAgentController ask: ' . $e->getMessage());
            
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
     * ✅ Suggestions de questions adaptées aux parents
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
        
        // ✅ Suggestions spécifiques pour les parents
        $suggestions = [
            'Comment consulter les notes de mon enfant ?',
            'Comment justifier une absence ?',
            'Comment télécharger un bulletin ?',
            'Comment payer les frais scolaires ?',
            'Comment voir l\'emploi du temps ?',
            'Comment contacter l\'école ?',
            'Comment suivre les paiements ?',
            'Comment voir la liste de mes enfants ?',
            'Comment modifier mon mot de passe ?',
            'Comment recevoir les notifications ?'
        ];
        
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