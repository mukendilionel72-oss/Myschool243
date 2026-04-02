<?php

namespace App\Http\Controllers;

use App\Models\AccuseReception;
use App\Models\EchangeDirection;
use App\Models\Eleve;
use App\Models\Parents;
use App\Models\Enseignant;
use App\Models\Direction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AccuseReceptionController extends Controller
{
    /**
     * Types de destinataires autorisés
     */
    const DESTINATAIRE_TYPES = [
        'parent' => Parents::class,
        'eleve' => Eleve::class,
        'enseignant' => Enseignant::class,
        'direction' => Direction::class
    ];

    /**
     * Récupérer le destinataire connecté selon son rôle
     */
    private function getDestinataire()
    {
        $user = Auth::user();
        
        if ($user->parent) {
            return [
                'id' => $user->parent->id,
                'type' => 'parent',
                'nom' => $user->parent->personne->nom_complet ?? 'Parent'
            ];
        }
        
        if ($user->eleve) {
            return [
                'id' => $user->eleve->id,
                'type' => 'eleve',
                'nom' => $user->eleve->personne->nom_complet ?? 'Élève'
            ];
        }
        
        if ($user->enseignant) {
            return [
                'id' => $user->enseignant->id,
                'type' => 'enseignant',
                'nom' => $user->enseignant->nom_complet ?? 'Enseignant'
            ];
        }
        
        if ($user->direction) {
            return [
                'id' => $user->direction->id,
                'type' => 'direction',
                'nom' => $user->direction->nom_direction ?? 'Direction'
            ];
        }
        
        return null;
    }

    /**
     * Vérifier si l'utilisateur a accès à un accusé
     */
    private function peutAccederAAccuse(AccuseReception $accuse): bool
    {
        $destinataire = $this->getDestinataire();
        
        if (!$destinataire) {
            return false;
        }
        
        return $accuse->destinataire_id == $destinataire['id'] && 
               $accuse->destinataire_type == $destinataire['type'];
    }

    // ==========================================
    // ROUTES API
    // ==========================================

    /**
     * Afficher tous les accusés du destinataire connecté
     */
    public function index(Request $request)
    {
        $destinataire = $this->getDestinataire();
        
        if (!$destinataire) {
            return response()->json([
                'success' => false,
                'message' => 'Destinataire non identifié'
            ], 403);
        }

        $accuses = AccuseReception::pourDestinataire($destinataire['id'], $destinataire['type'])
            ->with('echange.message')
            ->when($request->non_lus, function($q) {
                return $q->nonLus();
            })
            ->when($request->date_debut && $request->date_fin, function($q) use ($request) {
                return $q->entreDates($request->date_debut, $request->date_fin);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($request->per_page ?? 20);

        return response()->json([
            'success' => true,
            'accuses' => $accuses,
            'statistiques' => AccuseReception::statistiquesPourDestinataire(
                $destinataire['id'], 
                $destinataire['type']
            )
        ]);
    }

    /**
     * Afficher les détails d'un accusé
     */
    public function show($id)
    {
        $accuse = AccuseReception::with(['echange', 'echange.message'])
            ->findOrFail($id);

        if (!$this->peutAccederAAccuse($accuse)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'accuse' => $accuse
        ]);
    }

    /**
     * Marquer un accusé comme lu
     */
    public function marquerLu($id)
    {
        $accuse = AccuseReception::findOrFail($id);

        if (!$this->peutAccederAAccuse($accuse)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        try {
            $accuse->marquerCommeLu();

            return response()->json([
                'success' => true,
                'message' => 'Accusé marqué comme lu'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur marquage accusé', [
                'error' => $e->getMessage(),
                'accuse_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue'
            ], 500);
        }
    }

    /**
     * Marquer tous les accusés comme lus
     */
    public function marquerToutLu()
    {
        $destinataire = $this->getDestinataire();
        
        if (!$destinataire) {
            return response()->json([
                'success' => false,
                'message' => 'Destinataire non identifié'
            ], 403);
        }

        try {
            $count = AccuseReception::pourDestinataire($destinataire['id'], $destinataire['type'])
                ->nonLus()
                ->get()
                ->each(function($accuse) {
                    $accuse->marquerCommeLu();
                })
                ->count();

            return response()->json([
                'success' => true,
                'message' => "$count accusé(s) marqué(s) comme lu(s)"
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur marquage tous accusés', [
                'error' => $e->getMessage(),
                'destinataire' => $destinataire
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue'
            ], 500);
        }
    }

    /**
     * Obtenir les statistiques des accusés
     */
    public function statistiques()
    {
        $destinataire = $this->getDestinataire();
        
        if (!$destinataire) {
            return response()->json([
                'success' => false,
                'message' => 'Destinataire non identifié'
            ], 403);
        }

        $stats = AccuseReception::statistiquesPourDestinataire(
            $destinataire['id'], 
            $destinataire['type']
        );

        return response()->json([
            'success' => true,
            'statistiques' => $stats
        ]);
    }

    /**
     * Obtenir le nombre d'accusés non lus
     */
    public function nonLus()
    {
        $destinataire = $this->getDestinataire();
        
        if (!$destinataire) {
            return response()->json([
                'success' => false,
                'message' => 'Destinataire non identifié'
            ], 403);
        }

        $count = AccuseReception::pourDestinataire($destinataire['id'], $destinataire['type'])
            ->nonLus()
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Supprimer un accusé
     */
    public function delete($id)
    {
        $accuse = AccuseReception::findOrFail($id);

        if (!$this->peutAccederAAccuse($accuse)) {
            return response()->json([
                'success' => false,
                'message' => 'Accès non autorisé'
            ], 403);
        }

        if (!$accuse->peutEtreSupprime()) {
            return response()->json([
                'success' => false,
                'message' => 'Les accusés de plus de 24h ne peuvent pas être supprimés'
            ], 403);
        }

        try {
            $accuse->delete();

            return response()->json([
                'success' => true,
                'message' => 'Accusé supprimé avec succès'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur suppression accusé', [
                'error' => $e->getMessage(),
                'accuse_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue'
            ], 500);
        }
    }

    /**
     * Créer un accusé pour un échange (appelé automatiquement)
     */
    public static function creerPourEchange(EchangeDirection $echange, $destinataireId, $destinataireType)
    {
        return AccuseReception::creerPourEchange($echange, $destinataireId, $destinataireType);
    }
}