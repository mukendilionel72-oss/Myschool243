<?php

namespace App\Http\Controllers;

use App\Models\EchangeDirection;
use App\Models\MessageDirection;
use App\Models\Eleve;
use App\Models\Parents;
use App\Models\Enseignant;
use App\Models\Direction;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EchangesDirectionController extends Controller
{
    /**
     * Types d'expéditeurs autorisés
     */
    const EXPEDITEUR_TYPES = [
        'parent' => Parents::class,
        'eleve' => Eleve::class,
        'enseignant' => Enseignant::class,
        'direction' => Direction::class,
        'utilisateur' => Utilisateur::class
    ];

    /**
     * Récupérer l'expéditeur connecté selon son rôle
     */
    private function getExpediteur()
    {
        $user = Auth::user();
        
        if ($user->parent) {
            return [
                'id' => $user->parent->id,
                'type' => 'parent',
                'nom' => $user->parent->personne->nom_complet ?? 'Parent',
                'instance' => $user->parent
            ];
        }
        
        if ($user->eleve) {
            return [
                'id' => $user->eleve->id,
                'type' => 'eleve',
                'nom' => $user->eleve->personne->nom_complet ?? 'Élève',
                'instance' => $user->eleve
            ];
        }
        
        if ($user->enseignant) {
            return [
                'id' => $user->enseignant->id,
                'type' => 'enseignant',
                'nom' => $user->enseignant->nom_complet ?? 'Enseignant',
                'instance' => $user->enseignant
            ];
        }
        
        // Pour les utilisateurs de type direction/admin
        return [
            'id' => $user->id,
            'type' => 'utilisateur',
            'nom' => $user->username ?? 'Utilisateur',
            'instance' => $user
        ];
    }

    /**
     * Vérifier si l'utilisateur est un membre de la direction
     */
    private function estDirection()
    {
        $user = Auth::user();
        // À adapter selon votre logique de rôles
        return in_array($user->role_id, [4, 5, 6, 7, 8, 9, 10]); // Rôles admin
    }

    /**
     * Vérifier si l'utilisateur a accès à un échange
     */
    private function peutAccederAEchange(EchangeDirection $echange)
    {
        $expediteur = $this->getExpediteur();
        
        // La direction peut tout voir
        if ($this->estDirection()) {
            return true;
        }
        
        // L'expéditeur du message original peut voir
        if ($echange->message->expediteur_id == $expediteur['id'] && 
            $echange->message->expediteur_type == $expediteur['type']) {
            return true;
        }
        
        // L'expéditeur de cet échange peut voir
        if ($echange->expediteur_id == $expediteur['id'] && 
            $echange->expediteur_type == $expediteur['type']) {
            return true;
        }
        
        return false;
    }

    // ==========================================
    // ROUTES PAR MESSAGE
    // ==========================================

    /**
     * Afficher tous les échanges d'un message
     */
    public function parMessage($messageId)
    {
        $expediteur = $this->getExpediteur();
        
        // Vérifier que l'utilisateur a accès à ce message
        $message = MessageDirection::where('id', $messageId)
            ->when(!$this->estDirection(), function($q) use ($expediteur) {
                return $q->where('expediteur_id', $expediteur['id'])
                         ->where('expediteur_type', $expediteur['type']);
            })
            ->firstOrFail();

        $echanges = EchangeDirection::where('message_direction_id', $messageId)
            ->with('expediteur')
            ->orderBy('created_at', 'asc')
            ->get();

        // Marquer comme lus les échanges reçus
        foreach ($echanges as $echange) {
            if ($echange->expediteur_type != $expediteur['type'] && !$echange->lu) {
                $echange->marquerCommeLu();
            }
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'echanges' => $echanges,
            'count' => $echanges->count()
        ]);
    }

    /**
     * Répondre à un message (créer un échange)
     */
    public function repondre(Request $request, $messageId)
    {
        $expediteur = $this->getExpediteur();

        $request->validate([
            'contenu' => 'required|string',
            'pieces_jointes.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,mp3,wav,pdf,doc,docx|max:20480'
        ]);

        // Vérifier que le message existe et que l'utilisateur peut y répondre
        $message = MessageDirection::where('id', $messageId)
            ->when(!$this->estDirection(), function($q) use ($expediteur) {
                return $q->where(function($query) use ($expediteur) {
                    // L'expéditeur original peut répondre
                    $query->where('expediteur_id', $expediteur['id'])
                          ->where('expediteur_type', $expediteur['type']);
                });
            })
            ->firstOrFail();

        DB::beginTransaction();

        try {
            // Gérer les pièces jointes
            $piecesJointes = [];
            if ($request->hasFile('pieces_jointes')) {
                foreach ($request->file('pieces_jointes') as $file) {
                    $path = $file->store('messages/echanges/' . date('Y/m'), 'public');
                    
                    $mime = $file->getMimeType();
                    $type = 'document';
                    if (strpos($mime, 'image/') === 0) $type = 'image';
                    elseif (strpos($mime, 'video/') === 0) $type = 'video';
                    elseif (strpos($mime, 'audio/') === 0) $type = 'audio';
                    
                    $piecesJointes[] = [
                        'nom' => $file->getClientOriginalName(),
                        'path' => $path,
                        'size' => $file->getSize(),
                        'type' => $type,
                        'mime' => $mime,
                        'extension' => $file->getClientOriginalExtension()
                    ];
                }
            }

            // Créer l'échange
            $echange = EchangeDirection::create([
                'message_direction_id' => $messageId,
                'expediteur_id' => $expediteur['id'],
                'expediteur_type' => $expediteur['type'],
                'contenu' => $request->contenu,
                'pieces_jointes' => !empty($piecesJointes) ? $piecesJointes : null,
                'lu' => false
            ]);

            // Recharger l'échange avec ses relations
            $echange->load('expediteur');

            Log::info('Nouvel échange créé', [
                'echange_id' => $echange->id,
                'message_id' => $messageId,
                'expediteur_type' => $expediteur['type'],
                'expediteur_id' => $expediteur['id']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Votre réponse a été envoyée avec succès.',
                'echange' => $echange
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur création échange', [
                'error' => $e->getMessage(),
                'message_id' => $messageId,
                'expediteur_type' => $expediteur['type']
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'envoi de votre réponse.'
            ], 500);
        }
    }

    // ==========================================
    // ROUTES PAR ÉCHANGE
    // ==========================================

    /**
     * Afficher les détails d'un échange
     */
    public function show($id)
    {
        $echange = EchangeDirection::with(['message', 'expediteur', 'accuses'])
            ->findOrFail($id);

        // Vérifier les droits d'accès
        if (!$this->peutAccederAEchange($echange)) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'avez pas accès à cet échange.'
            ], 403);
        }

        // Marquer comme lu si nécessaire
        $expediteur = $this->getExpediteur();
        if ($echange->expediteur_type != $expediteur['type'] && !$echange->lu) {
            $echange->marquerCommeLu();
        }

        return response()->json([
            'success' => true,
            'echange' => $echange
        ]);
    }

    /**
     * Marquer un échange comme lu
     */
    public function marquerLu($id)
    {
        $echange = EchangeDirection::findOrFail($id);

        // Vérifier les droits d'accès
        if (!$this->peutAccederAEchange($echange)) {
            return response()->json([
                'success' => false,
                'message' => 'Vous n\'avez pas accès à cet échange.'
            ], 403);
        }

        try {
            $echange->marquerCommeLu();

            return response()->json([
                'success' => true,
                'message' => 'Échange marqué comme lu.'
            ]);

        } catch (\Exception $e) {
            Log::error('Erreur marquage échange', [
                'error' => $e->getMessage(),
                'echange_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue.'
            ], 500);
        }
    }

    /**
     * Supprimer un échange
     */
    public function delete($id)
    {
        $echange = EchangeDirection::findOrFail($id);
        $expediteur = $this->getExpediteur();

        // Vérifier que l'utilisateur est l'expéditeur de l'échange
        if ($echange->expediteur_id != $expediteur['id'] || 
            $echange->expediteur_type != $expediteur['type']) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez supprimer que vos propres messages.'
            ], 403);
        }

        // Vérifier que l'échange peut être supprimé (moins de 24h)
        if (!$echange->peutEtreSupprime()) {
            return response()->json([
                'success' => false,
                'message' => 'Vous ne pouvez supprimer que les messages de moins de 24 heures.'
            ], 403);
        }

        DB::beginTransaction();

        try {
            // Supprimer les fichiers physiques des pièces jointes
            if ($echange->pieces_jointes) {
                foreach ($echange->pieces_jointes as $piece) {
                    Storage::disk('public')->delete($piece['path']);
                }
            }

            // Supprimer l'échange
            $echange->delete();

            Log::info('Échange supprimé', [
                'echange_id' => $id,
                'expediteur_type' => $expediteur['type'],
                'expediteur_id' => $expediteur['id']
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Message supprimé avec succès.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Erreur suppression échange', [
                'error' => $e->getMessage(),
                'echange_id' => $id
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de la suppression.'
            ], 500);
        }
    }

    /**
     * Télécharger une pièce jointe d'un échange
     */
    public function downloadPieceJointe($echangeId, $index)
    {
        $echange = EchangeDirection::findOrFail($echangeId);

        // Vérifier les droits d'accès
        if (!$this->peutAccederAEchange($echange)) {
            abort(403, 'Accès non autorisé');
        }

        if (!$echange->pieces_jointes || !isset($echange->pieces_jointes[$index])) {
            abort(404);
        }

        $piece = $echange->pieces_jointes[$index];
        $path = storage_path('app/public/' . $piece['path']);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path, $piece['nom']);
    }
}