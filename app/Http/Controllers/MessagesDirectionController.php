<?php
// app/Http/Controllers/MessagesDirectionController.php

namespace App\Http\Controllers;

use App\Models\Direction;
use App\Models\EchangeDirection;
use App\Models\Eleve;
use App\Models\Enseignant;
use App\Models\MessageDirection;
use App\Models\Parents;
use App\Models\Utilisateur;
use App\Notifications\MessageDirectionNotification;
use App\Notifications\ReponseMessageNotification;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MessagesDirectionController extends Controller
{
    const EXPEDITEUR_TYPES = [
        'parent'      => Parents::class,
        'eleve'       => Eleve::class,
        'enseignant'  => Enseignant::class,
        'direction'   => Direction::class,
        'utilisateur' => Utilisateur::class
    ];

    /**
     * Récupère l'ID de l'établissement de l'utilisateur connecté
     */
    private function getEtablissementId()
    {
        $user = Auth::user();

        if (!$user) {
            return null;
        }

        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return null;
        }

        return $user->personne?->etablissement_id;
    }

    /**
     * Récupère les informations de l'expéditeur connecté
     */
    private function getExpediteur()
    {
        $user = Auth::user();

        if ($user->parent) {
            return [
                'id'            => $user->parent->id,
                'type'          => 'parent',
                'nom'           => $user->parent->personne->nom_complet ?? 'Parent',
                'instance'      => $user->parent,
                'user'          => $user,
                'route_prefix'  => 'dashboard.parent.messages'
            ];
        }

        if ($user->eleve) {
            return [
                'id'            => $user->eleve->id,
                'type'          => 'eleve',
                'nom'           => $user->eleve->personne->nom_complet ?? 'Élève',
                'instance'      => $user->eleve,
                'user'          => $user,
                'route_prefix'  => 'dashboard.eleve.messages'
            ];
        }

        if ($user->enseignant) {
            return [
                'id'            => $user->enseignant->id,
                'type'          => 'enseignant',
                'nom'           => $user->enseignant->nom_complet ?? 'Enseignant',
                'instance'      => $user->enseignant,
                'user'          => $user,
                'route_prefix'  => 'dashboard.enseignant.messages'
            ];
        }

        return [
            'id'            => $user->id,
            'type'          => 'utilisateur',
            'nom'           => $user->username ?? 'Utilisateur',
            'instance'      => $user,
            'user'          => $user,
            'route_prefix'  => 'dashboard.administration.messages'
        ];
    }

    public function index(Request $request)
    {
        return $this->directionIndex($request);
    }

    /**
     * Vérifie si l'utilisateur connecté fait partie de la direction
     */
    private function estDirection()
    {
        $user = Auth::user();
        $roleCode = $user->role->code_role ?? '';
        return in_array($roleCode, ['SUPER_ADMIN', 'ADMIN_ECOLE', 'DIRECTION', 'SECRETAIRE', 'CENSEUR', 'PREFET']);
    }

    /**
     * Récupère les membres de la direction
     */
    private function getMembresDirection($directionId = null)
    {
        $etablissementId = $this->getEtablissementId();

        $query = Utilisateur::whereHas('role', function ($q) {
            $q->whereIn('code_role', ['SUPER_ADMIN', 'ADMIN_ECOLE', 'DIRECTION', 'SECRETAIRE', 'CENSEUR', 'PREFET']);
        });

        if ($etablissementId !== null) {
            $query->whereHas('personne', function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            });
        }

        if ($directionId) {
            $query->whereHas('direction', function ($q) use ($directionId) {
                $q->where('id', $directionId);
            });
        }

        return $query->get();
    }

    // ==========================================
    // MÉTHODES POUR LE PARENT
    // ==========================================

    public function parentIndex(Request $request)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversations = MessageDirection::where('expediteur_id', $expediteur['id'])
            ->where('expediteur_type', $expediteur['type'])
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->with(['direction', 'echanges' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->recherche($request->search)
            ->when($request->statut, function ($q, $statut) {
                return $q->where('statut', $statut);
            })
            ->when($request->direction, function ($q, $directionId) {
                return $q->where('direction_id', $directionId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total'       => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'en_attente'  => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->whereIn('statut', ['nouveau', 'en_cours'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'traites'     => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->whereIn('statut', ['traite', 'ferme'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'non_lus'     => EchangeDirection::whereHas('message', function ($q) use ($expediteur, $etablissementId) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type']);
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
            })->where('expediteur_type', 'direction')->where('lu', false)->count(),
        ];

        $directions = Direction::where('active', true)
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom_direction')
            ->get();

        return view('Home/Home-page/Espace-parent/boite-reception-message', compact('conversations', 'stats', 'directions'));
    }

    public function markAllAsRead()
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $nonLus = EchangeDirection::whereHas('message', function ($q) use ($expediteur, $etablissementId) {
            $q->where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type']);
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->where('expediteur_type', 'direction')->where('lu', false)->get();

        foreach ($nonLus as $echange) {
            $echange->lu = true;
            $echange->date_lecture = now();
            $echange->save();
        }

        return response()->json([
            'success' => true,
            'message' => count($nonLus) . ' message(s) marqué(s) comme lu(s)'
        ]);
    }

    public function markAsRead($id)
    {
        try {
            $etablissementId = $this->getEtablissementId();

            $message = MessageDirection::when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })->findOrFail($id);

            if (!$message->lu_par_direction) {
                $message->lu_par_direction = true;
                $message->date_lecture = now();
                $message->lu_par = Auth::id();
                $message->save();
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Erreur markAsRead: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function markAllRead(Request $request)
    {
        try {
            $ids = $request->input('ids', []);

            if (empty($ids)) {
                return response()->json(['success' => false, 'message' => 'Aucun message sélectionné'], 400);
            }

            $etablissementId = $this->getEtablissementId();

            $updated = MessageDirection::when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })->whereIn('id', $ids)->where('lu_par_direction', false)->update([
                'lu_par_direction' => true,
                'date_lecture'     => now(),
                'lu_par'           => Auth::id()
            ]);

            return response()->json(['success' => true, 'updated' => $updated]);
        } catch (\Exception $e) {
            Log::error('Erreur markAllRead: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function fermerConversation($id)
    {
        try {
            $etablissementId = $this->getEtablissementId();

            $message = MessageDirection::when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })->findOrFail($id);

            $message->statut = 'ferme';
            $message->cloture_par = Auth::id();
            $message->date_cloture = now();
            $message->save();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            Log::error('Erreur fermerConversation: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function export(Request $request)
    {
        try {
            $etablissementId = $this->getEtablissementId();

            $query = MessageDirection::when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })->with(['expediteur', 'direction'])->orderBy('created_at', 'desc');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('objet', 'like', "%{$search}%")->orWhere('contenu', 'like', "%{$search}%");
                });
            }

            if ($request->filled('type')) {
                $query->where('expediteur_type', $request->type);
            }

            if ($request->filled('statut')) {
                $query->where('statut', $request->statut);
            }

            if ($request->filled('priorite')) {
                $query->where('priorite', $request->priorite);
            }

            $messages = $query->get();

            $filename = 'messages_' . date('Y-m-d_H-i-s') . '.csv';
            $handle = fopen('php://temp', 'w+');

            fputcsv($handle, [
                'ID', 'Référence', 'Expéditeur', 'Type', 'Objet', 'Contenu',
                'Priorité', 'Statut', 'Date création', 'Date réponse', 'Date fermeture'
            ]);

            foreach ($messages as $message) {
                $expediteurNom = '';
                if ($message->expediteur_type === 'parent' && $message->expediteur) {
                    $expediteurNom = $message->expediteur->personne->nom_complet ?? 'Parent';
                } elseif ($message->expediteur_type === 'eleve' && $message->expediteur) {
                    $expediteurNom = $message->expediteur->personne->nom_complet ?? 'Élève';
                } elseif ($message->expediteur_type === 'enseignant' && $message->expediteur) {
                    $expediteurNom = $message->expediteur->nom_complet ?? 'Enseignant';
                } else {
                    $expediteurNom = ucfirst($message->expediteur_type);
                }

                fputcsv($handle, [
                    $message->id,
                    $message->reference,
                    $expediteurNom,
                    $message->expediteur_type,
                    $message->objet,
                    strip_tags($message->contenu),
                    $message->priorite,
                    $message->statut,
                    $message->created_at ? $message->created_at->format('d/m/Y H:i') : '',
                    $message->date_reponse ? date('d/m/Y H:i', strtotime($message->date_reponse)) : '',
                    $message->date_cloture ? date('d/m/Y H:i', strtotime($message->date_cloture)) : ''
                ]);
            }

            rewind($handle);
            $csv = stream_get_contents($handle);
            fclose($handle);

            return response($csv, 200, [
                'Content-Type'        => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ]);
        } catch (\Exception $e) {
            Log::error('Erreur export: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors de l\'export');
        }
    }

    /**
     * Affiche la conversation du côté parent
     */
    public function parentConversation($id)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversation = MessageDirection::with(['direction', 'echanges' => function ($q) {
            $q->orderBy('created_at', 'asc');
        }])
            ->where('id', $id)
            ->when($etablissementId, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })
            ->where(function ($q) use ($expediteur) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type'])
                    ->orWhereHas('echanges', function ($q2) use ($expediteur) {
                        $q2->where('expediteur_id', $expediteur['id'])
                            ->where('expediteur_type', $expediteur['type']);
                    });
            })
            ->firstOrFail();

        // Récupérer le nom de la direction depuis la table directions
        $directionNom = $conversation->direction ? $conversation->direction->nom_direction : 'Direction';

        $messages = [];
        
        // Message principal (envoyé par le parent)
        $messages[] = [
            'id' => $conversation->id,
            'contenu' => $conversation->contenu,
            'date' => $conversation->created_at->format('H:i'),
            'date_complete' => $conversation->created_at->format('d/m/Y H:i'),
            'est_moi' => true,
            'expediteur_nom' => $expediteur['nom'],
            'expediteur_type' => $conversation->expediteur_type,
            'lu' => $conversation->lu_par_direction,
            'pieces_jointes' => $conversation->pieces_jointes
        ];
        
        // Échanges (réponses)
        foreach ($conversation->echanges as $echange) {
            $estMoi = $echange->expediteur_id == $expediteur['id'] && 
                      $echange->expediteur_type == $expediteur['type'];
            
            $expediteurNomEchange = '';
            if ($estMoi) {
                $expediteurNomEchange = 'Moi';
            } else {
                // Pour les messages de la direction, on récupère le nom depuis la table directions
                if ($echange->expediteur_type === 'direction') {
                    // Si le champ expediteur_nom est déjà rempli avec le bon nom, on l'utilise
                    if ($echange->expediteur_nom && $echange->expediteur_nom !== 'Utilisateur inconnu') {
                        $expediteurNomEchange = $echange->expediteur_nom;
                    } else {
                        // Sinon on récupère le nom depuis la table directions via la conversation
                        $expediteurNomEchange = $directionNom;
                    }
                } else {
                    $expediteurNomEchange = $echange->expediteur_nom ?? 'Expéditeur';
                }
            }
            
            $messages[] = [
                'id' => $echange->id,
                'contenu' => $echange->contenu,
                'date' => $echange->created_at->format('H:i'),
                'date_complete' => $echange->created_at->format('d/m/Y H:i'),
                'est_moi' => $estMoi,
                'expediteur_nom' => $expediteurNomEchange,
                'expediteur_type' => $echange->expediteur_type,
                'lu' => $echange->lu,
                'pieces_jointes' => $echange->pieces_jointes
            ];
        }

        return view('Home/Home-page/Espace-parent/parent-message-details', compact('conversation', 'messages'));
    }

    private function getExpediteurNomForParent($message)
    {
        if ($message->expediteur_type === 'direction') {
            $direction = Direction::find($message->expediteur_id);
            return $direction ? $direction->nom_direction : 'Direction';
        } elseif ($message->expediteur_type === 'parent') {
            $parent = Parents::with('personne')->find($message->expediteur_id);
            return $parent && $parent->personne ? $parent->personne->nom_complet : 'Parent';
        } elseif ($message->expediteur_type === 'eleve') {
            $eleve = Eleve::with('personne')->find($message->expediteur_id);
            return $eleve && $eleve->personne ? $eleve->personne->nom_complet : 'Élève';
        } elseif ($message->expediteur_type === 'enseignant') {
            $enseignant = Enseignant::find($message->expediteur_id);
            return $enseignant ? $enseignant->nom_complet : 'Enseignant';
        }
        return $message->expediteur_nom ?? 'Expéditeur';
    }

    private function formatMessage($message, array $expediteur, $isPrincipal = false)
    {
        $estMoi = $message->expediteur_id == $expediteur['id'] && $message->expediteur_type == $expediteur['type'];

        if (!$estMoi && !$message->lu && $message->expediteur_type == 'direction') {
            $message->lu = true;
            $message->date_lecture = now();
            $message->save();
        }

        return [
            'id'              => $message->id,
            'contenu'         => $message->contenu,
            'date'            => $message->created_at->format('H:i'),
            'date_complete'   => $message->created_at->format('d/m/Y H:i'),
            'est_moi'         => $estMoi,
            'expediteur_nom'  => $estMoi ? 'Moi' : ($message->expediteur_nom ?? ($isPrincipal ? 'Expéditeur' : 'Direction')),
            'lu'              => $message->lu,
            'pieces_jointes'  => $message->pieces_jointes
        ];
    }

    public function parentCreate()
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $directions = Direction::where('active', true)
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom_direction')
            ->get();

        return view('Home/Home-page/Espace-parent/parent-message-create', compact('directions'));
    }

    // ==========================================
    // MÉTHODES POUR LA DIRECTION
    // ==========================================

    public function directionConversation($id)
    {
        if (!$this->estDirection()) {
            abort(403);
        }

        $etablissementId = $this->getEtablissementId();

        $conversation = MessageDirection::with(['expediteur', 'direction', 'echanges' => function ($q) {
            $q->orderBy('created_at', 'asc');
        }])->when($etablissementId !== null, function ($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })->findOrFail($id);

        if (!$conversation->lu_par_direction) {
            $conversation->lu_par_direction = true;
            $conversation->date_lecture = now();
            $conversation->lu_par = Auth::id();
            $conversation->save();
        }

        $expediteurNom = $this->getExpediteurNom($conversation);
        $conversation->expediteur_nom = $expediteurNom;

        $messages = [];
        $messages[] = [
            'id'              => $conversation->id,
            'contenu'         => $conversation->contenu,
            'date'            => $conversation->created_at->format('H:i'),
            'date_complete'   => $conversation->created_at->format('d/m/Y H:i'),
            'est_moi'         => false,
            'expediteur_nom'  => $expediteurNom,
            'expediteur_type' => $conversation->expediteur_type,
            'lu'              => $conversation->lu_par_direction,
            'pieces_jointes'  => $conversation->pieces_jointes
        ];

        foreach ($conversation->echanges as $echange) {
            $estMoi = $echange->expediteur_type === 'direction' && $echange->expediteur_id == Auth::id();

            if (!$estMoi && !$echange->lu && $echange->expediteur_type !== 'direction') {
                $echange->lu = true;
                $echange->date_lecture = now();
                $echange->save();
            }

            $messages[] = [
                'id'              => $echange->id,
                'contenu'         => $echange->contenu,
                'date'            => $echange->created_at->format('H:i'),
                'date_complete'   => $echange->created_at->format('d/m/Y H:i'),
                'est_moi'         => $estMoi,
                'expediteur_nom'  => $estMoi ? 'Moi (Direction)' : ($echange->expediteur_nom ?? $expediteurNom),
                'expediteur_type' => $estMoi ? 'direction' : $conversation->expediteur_type,
                'lu'              => $echange->lu,
                'pieces_jointes'  => $echange->pieces_jointes
            ];
        }

        return view('Home/Home-page/Espace-parent/direction-message-conversation', compact('conversation', 'messages'));
    }

    public function getConversation($id)
    {
        if (!$this->estDirection()) {
            abort(403);
        }

        $etablissementId = $this->getEtablissementId();

        $conversation = MessageDirection::with(['expediteur', 'direction', 'echanges' => function ($q) {
            $q->orderBy('created_at', 'asc');
        }])->when($etablissementId !== null, function ($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })->findOrFail($id);

        if (!$conversation->lu_par_direction) {
            $conversation->lu_par_direction = true;
            $conversation->date_lecture = now();
            $conversation->lu_par = Auth::id();
            $conversation->save();
        }

        $expediteurNom = $this->getExpediteurNom($conversation);
        $conversation->expediteur_nom = $expediteurNom;

        $messages = [];
        $messages[] = [
            'id'              => $conversation->id,
            'contenu'         => $conversation->contenu,
            'date'            => $conversation->created_at->format('H:i'),
            'date_complete'   => $conversation->created_at->format('d/m/Y H:i'),
            'est_moi'         => false,
            'expediteur_nom'  => $expediteurNom,
            'expediteur_type' => $conversation->expediteur_type,
            'lu'              => $conversation->lu_par_direction,
            'pieces_jointes'  => $conversation->pieces_jointes
        ];

        foreach ($conversation->echanges as $echange) {
            $estMoi = $echange->expediteur_type === 'direction' && $echange->expediteur_id == Auth::id();

            if (!$estMoi && !$echange->lu && $echange->expediteur_type !== 'direction') {
                $echange->lu = true;
                $echange->date_lecture = now();
                $echange->save();
            }

            $messages[] = [
                'id'              => $echange->id,
                'contenu'         => $echange->contenu,
                'date'            => $echange->created_at->format('H:i'),
                'date_complete'   => $echange->created_at->format('d/m/Y H:i'),
                'est_moi'         => $estMoi,
                'expediteur_nom'  => $estMoi ? 'Moi (Direction)' : ($echange->expediteur_nom ?? $expediteurNom),
                'expediteur_type' => $estMoi ? 'direction' : $conversation->expediteur_type,
                'lu'              => $echange->lu,
                'pieces_jointes'  => $echange->pieces_jointes
            ];
        }

        return view('Home/Home-page/Espace-admin/direction-message-conversation', compact('conversation', 'messages'));
    }

    public function getPieces($id)
    {
        if (!$this->estDirection()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $etablissementId = $this->getEtablissementId();

        $message = MessageDirection::when($etablissementId !== null, function ($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })->findOrFail($id);

        $pieces = [];

        if (!empty($message->pieces_jointes)) {
            foreach ($message->pieces_jointes as $piece) {
                $pieces[] = [
                    'nom'       => $piece['nom'] ?? 'Fichier',
                    'size'      => $piece['size'] ?? 0,
                    'type'      => $piece['type'] ?? 'document',
                    'extension' => $piece['extension'] ?? ''
                ];
            }
        }

        foreach ($message->echanges as $echange) {
            if (!empty($echange->pieces_jointes)) {
                foreach ($echange->pieces_jointes as $piece) {
                    $pieces[] = [
                        'nom'       => $piece['nom'] ?? 'Fichier',
                        'size'      => $piece['size'] ?? 0,
                        'type'      => $piece['type'] ?? 'document',
                        'extension' => $piece['extension'] ?? ''
                    ];
                }
            }
        }

        return response()->json(['pieces' => $pieces, 'total' => count($pieces)]);
    }

    public function downloadPieceJointe($messageId, $index)
    {
        $expediteur = $this->getExpediteur();
        $estDirection = $this->estDirection();
        $etablissementId = $this->getEtablissementId();

        $query = MessageDirection::where('id', $messageId)->when($etablissementId !== null, function ($q) use ($etablissementId) {
            $q->where('etablissement_id', $etablissementId);
        });

        if (!$estDirection) {
            $query->where('expediteur_id', $expediteur['id'])->where('expediteur_type', $expediteur['type']);
        }

        $message = $query->firstOrFail();

        $piece = null;

        if (!empty($message->pieces_jointes) && isset($message->pieces_jointes[$index])) {
            $piece = $message->pieces_jointes[$index];
        } else {
            foreach ($message->echanges as $echange) {
                if (!empty($echange->pieces_jointes) && isset($echange->pieces_jointes[$index])) {
                    $piece = $echange->pieces_jointes[$index];
                    break;
                }
            }
        }

        if (!$piece) {
            abort(404);
        }

        $path = storage_path('app/public/' . $piece['path']);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->download($path, $piece['nom']);
    }

    // ==========================================
    // MÉTHODES POUR L'ÉLÈVE
    // ==========================================

    public function eleveIndex(Request $request)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversations = MessageDirection::where('expediteur_id', $expediteur['id'])
            ->where('expediteur_type', $expediteur['type'])
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->with(['direction', 'echanges' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->recherche($request->search)
            ->when($request->statut, function ($q, $statut) {
                return $q->where('statut', $statut);
            })
            ->when($request->direction, function ($q, $directionId) {
                return $q->where('direction_id', $directionId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total'      => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'en_attente' => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->whereIn('statut', ['nouveau', 'en_cours'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'traites'    => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->whereIn('statut', ['traite', 'ferme'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'non_lus'    => EchangeDirection::whereHas('message', function ($q) use ($expediteur, $etablissementId) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type']);
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
            })->where('expediteur_type', 'direction')->where('lu', false)->count(),
        ];

        $directions = Direction::where('active', true)
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom_direction')
            ->get();

        return view('Home/Home-page/eleve/eleve-messages', compact('conversations', 'stats', 'directions'));
    }

    public function eleveConversation($id)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversation = MessageDirection::with(['direction'])
            ->where('id', $id)
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->where(function ($q) use ($expediteur) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type'])
                    ->orWhereHas('echanges', function ($q2) use ($expediteur) {
                        $q2->where('expediteur_id', $expediteur['id'])
                            ->where('expediteur_type', $expediteur['type']);
                    });
            })
            ->firstOrFail();

        $messages = EchangeDirection::where('message_direction_id', $id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) use ($expediteur) {
                $estMoi = $msg->expediteur_id == $expediteur['id'] && $msg->expediteur_type == $expediteur['type'];

                if (!$estMoi && !$msg->lu && $msg->expediteur_type == 'direction') {
                    $msg->lu = true;
                    $msg->date_lecture = now();
                    $msg->save();
                }

                return [
                    'id'              => $msg->id,
                    'contenu'         => $msg->contenu,
                    'date'            => $msg->created_at->format('H:i'),
                    'date_complete'   => $msg->created_at->format('d/m/Y H:i'),
                    'est_moi'         => $estMoi,
                    'expediteur_nom'  => $estMoi ? 'Moi' : ($msg->expediteur_nom ?? 'Direction'),
                    'lu'              => $msg->lu,
                    'pieces_jointes'  => $msg->pieces_jointes
                ];
            });

        return view('Home/Home-page/eleve/eleve-message-details', compact('conversation', 'messages'));
    }

    // ==========================================
    // MÉTHODES POUR L'ENSEIGNANT
    // ==========================================

    public function enseignantIndex(Request $request)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversations = MessageDirection::where('expediteur_id', $expediteur['id'])
            ->where('expediteur_type', $expediteur['type'])
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->with(['direction', 'echanges' => function ($q) {
                $q->orderBy('created_at', 'desc');
            }])
            ->recherche($request->search)
            ->when($request->statut, function ($q, $statut) {
                return $q->where('statut', $statut);
            })
            ->when($request->direction, function ($q, $directionId) {
                return $q->where('direction_id', $directionId);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $stats = [
            'total'      => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'en_attente' => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->whereIn('statut', ['nouveau', 'en_cours'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'traites'    => MessageDirection::where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->whereIn('statut', ['traite', 'ferme'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })->count(),
            'non_lus'    => EchangeDirection::whereHas('message', function ($q) use ($expediteur, $etablissementId) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type']);
                if ($etablissementId !== null) {
                    $q->where('etablissement_id', $etablissementId);
                }
            })->where('expediteur_type', 'direction')->where('lu', false)->count(),
        ];

        $directions = Direction::where('active', true)
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->orderBy('nom_direction')
            ->get();

        return view('Home/Home-page/enseignant/enseignant-messages', compact('conversations', 'stats', 'directions'));
    }

    public function enseignantConversation($id)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversation = MessageDirection::with(['direction'])
            ->where('id', $id)
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->where(function ($q) use ($expediteur) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type'])
                    ->orWhereHas('echanges', function ($q2) use ($expediteur) {
                        $q2->where('expediteur_id', $expediteur['id'])
                            ->where('expediteur_type', $expediteur['type']);
                    });
            })
            ->firstOrFail();

        $messages = EchangeDirection::where('message_direction_id', $id)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($msg) use ($expediteur) {
                $estMoi = $msg->expediteur_id == $expediteur['id'] && $msg->expediteur_type == $expediteur['type'];

                if (!$estMoi && !$msg->lu && $msg->expediteur_type == 'direction') {
                    $msg->lu = true;
                    $msg->date_lecture = now();
                    $msg->save();
                }

                return [
                    'id'              => $msg->id,
                    'contenu'         => $msg->contenu,
                    'date'            => $msg->created_at->format('H:i'),
                    'date_complete'   => $msg->created_at->format('d/m/Y H:i'),
                    'est_moi'         => $estMoi,
                    'expediteur_nom'  => $estMoi ? 'Moi' : ($msg->expediteur_nom ?? 'Direction'),
                    'lu'              => $msg->lu,
                    'pieces_jointes'  => $msg->pieces_jointes
                ];
            });

        return view('Home/Home-page/enseignant/enseignant-message-details', compact('conversation', 'messages'));
    }

    // ==========================================
    // MÉTHODES POUR LA DIRECTION (ADMIN)
    // ==========================================

    public function directionIndex(Request $request)
    {
        if (!$this->estDirection()) {
            abort(403, 'Accès réservé à la direction');
        }

        $etablissementId = $this->getEtablissementId();

        $messages = MessageDirection::with(['expediteur', 'direction'])
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->when($request->type, function ($q, $type) {
                return $q->where('expediteur_type', $type);
            })
            ->when($request->statut, function ($q, $statut) {
                return $q->where('statut', $statut);
            })
            ->when($request->direction, function ($q, $directionId) {
                return $q->where('direction_id', $directionId);
            })
            ->orderByRaw("FIELD(statut, 'nouveau', 'en_cours', 'traite', 'ferme')")
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        $stats = [
            'total'    => MessageDirection::when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })->count(),
            'nouveaux' => MessageDirection::where('statut', 'nouveau')->when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })->count(),
            'en_cours' => MessageDirection::where('statut', 'en_cours')->when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })->count(),
            'traites'  => MessageDirection::where('statut', 'traite')->when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })->count(),
            'fermes'   => MessageDirection::where('statut', 'ferme')->when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })->count(),
        ];

        $directions = Direction::where('active', true)
            ->when($etablissementId !== null, function ($q) use ($etablissementId) {
                $q->where('etablissement_id', $etablissementId);
            })
            ->get();

        return view('Home/Home-page/Espace-admin/boite-reception-message-direction', compact('messages', 'stats', 'directions'));
    }

    public function directionShow($id)
    {
        if (!$this->estDirection()) {
            abort(403);
        }

        $etablissementId = $this->getEtablissementId();

        $message = MessageDirection::with(['expediteur', 'direction', 'echanges' => function ($q) {
            $q->orderBy('created_at', 'asc');
        }])->when($etablissementId !== null, function ($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })->findOrFail($id);

        if (!$message->lu_par_direction) {
            $message->lu_par_direction = true;
            $message->date_lecture = now();
            $message->lu_par = Auth::id();
            $message->save();
        }

        $messages = [];
        $expediteurNom = $this->getExpediteurNom($message);

        $messages[] = [
            'id'              => $message->id,
            'contenu'         => $message->contenu,
            'date'            => $message->created_at->format('H:i'),
            'date_complete'   => $message->created_at->format('d/m/Y H:i'),
            'est_moi'         => false,
            'expediteur_nom'  => $expediteurNom,
            'expediteur_type' => $message->expediteur_type,
            'lu'              => $message->lu_par_direction,
            'pieces_jointes'  => $message->pieces_jointes
        ];

        foreach ($message->echanges as $echange) {
            $estMoi = $echange->expediteur_type === 'direction' && $echange->expediteur_id == Auth::id();

            if (!$estMoi && !$echange->lu && $echange->expediteur_type !== 'direction') {
                $echange->lu = true;
                $echange->date_lecture = now();
                $echange->save();
            }

            $messages[] = [
                'id'              => $echange->id,
                'contenu'         => $echange->contenu,
                'date'            => $echange->created_at->format('H:i'),
                'date_complete'   => $echange->created_at->format('d/m/Y H:i'),
                'est_moi'         => $estMoi,
                'expediteur_nom'  => $estMoi ? 'Moi (Direction)' : ($echange->expediteur_nom ?? $this->getExpediteurNom($message)),
                'expediteur_type' => $estMoi ? 'direction' : $message->expediteur_type,
                'lu'              => $echange->lu,
                'pieces_jointes'  => $echange->pieces_jointes
            ];
        }

        return view('admin.messages.show', compact('message', 'messages'));
    }

    /**
     * Récupère le nom de l'expéditeur d'un message
     */
    private function getExpediteurNom($message)
    {
        if ($message->expediteur_type === 'parent' && $message->expediteur) {
            return $message->expediteur->personne->nom_complet ?? 'Parent';
        } elseif ($message->expediteur_type === 'eleve' && $message->expediteur) {
            return $message->expediteur->personne->nom_complet ?? 'Élève';
        } elseif ($message->expediteur_type === 'enseignant' && $message->expediteur) {
            return $message->expediteur->nom_complet ?? 'Enseignant';
        }
        return ucfirst($message->expediteur_type);
    }

    /**
     * Envoie une réponse en tant que direction
     */
    public function directionReply(Request $request, $id)
    {
        if (!$this->estDirection()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'contenu'               => 'required|string',
            'pieces_jointes.*'      => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,mp3,wav,pdf,doc,docx|max:20480'
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()->first()], 422);
        }

        $etablissementId = $this->getEtablissementId();

        $message = MessageDirection::when($etablissementId, function ($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })->findOrFail($id);

        DB::beginTransaction();

        try {
            $piecesJointes = $this->handleAttachments($request);

            // Récupérer le nom de la personne connectée (direction)
            $user = Auth::user();
            $directionNom = 'Direction';
            
            // Priorité au nom de la personne (car c'est le vrai nom)
            if (method_exists($user, 'personne') && $user->personne && $user->personne->nom_complet) {
                $directionNom = $user->personne->nom_complet;
            } 
            // Sinon utiliser le username
            elseif ($user->username) {
                $directionNom = $user->username;
            }
            // Sinon utiliser le nom de la direction
            elseif (method_exists($user, 'direction') && $user->direction && $user->direction->nom_direction) {
                $directionNom = $user->direction->nom_direction;
            }

            $echange = EchangeDirection::create([
                'message_direction_id' => $message->id,
                'expediteur_id'        => Auth::id(),
                'expediteur_type'      => 'direction',
                'expediteur_nom'       => $directionNom,
                'contenu'              => $request->contenu,
                'pieces_jointes'       => $piecesJointes,
                'est_reponse_direction'=> true,
                'lu'                   => false
            ]);

            $this->notifyExpediteur($message, $echange);

            $message->statut = 'traite';
            $message->reponse_apportee = true;
            $message->date_reponse = now();
            $message->repondu_par = Auth::id();
            $message->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'redirect' => route('admin.messages.conversation', $message->id),
                'message' => 'Réponse envoyée avec succès.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur directionReply: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de l\'envoi de la réponse: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Récupère les nouveaux messages pour la vue parent (polling)
     */
    public function getParentNewMessages($id, Request $request)
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();
        $since = (int) $request->get('since', 0);

        $message = MessageDirection::where('id', $id)
            ->where('expediteur_id', $expediteur['id'])
            ->where('expediteur_type', $expediteur['type'])
            ->when($etablissementId, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->firstOrFail();

        // Récupérer le nom de la direction depuis la table directions
        $directionNom = $message->direction ? $message->direction->nom_direction : 'Direction';

        $echanges = $message->echanges()
            ->where('id', '>', $since)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($echange) use ($expediteur, $directionNom) {
                $estMoi = $echange->expediteur_id == $expediteur['id'] && 
                          $echange->expediteur_type == $expediteur['type'];
                
                $expediteurNom = '';
                if ($estMoi) {
                    $expediteurNom = 'Moi';
                } else {
                    if ($echange->expediteur_type === 'direction') {
                        $expediteurNom = $echange->expediteur_nom && $echange->expediteur_nom !== 'Utilisateur inconnu' 
                            ? $echange->expediteur_nom 
                            : $directionNom;
                    } else {
                        $expediteurNom = $echange->expediteur_nom ?? 'Expéditeur';
                    }
                }
                
                $piecesJointes = [];
                if (!empty($echange->pieces_jointes)) {
                    foreach ($echange->pieces_jointes as $piece) {
                        $piecesJointes[] = [
                            'nom' => $piece['nom'] ?? 'Fichier',
                            'size' => $piece['size'] ?? 0,
                            'type' => $piece['type'] ?? 'document',
                            'extension' => $piece['extension'] ?? '',
                            'mime' => $piece['mime'] ?? ''
                        ];
                    }
                }
                
                return [
                    'id' => $echange->id,
                    'contenu' => $echange->contenu,
                    'date_complete' => $echange->created_at->format('d/m/Y H:i'),
                    'est_moi' => $estMoi,
                    'expediteur_nom' => $expediteurNom,
                    'expediteur_type' => $echange->expediteur_type,
                    'pieces_jointes' => $piecesJointes,
                    'lu' => $echange->lu
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $echanges
        ]);
    }

    /**
     * Récupère les nouveaux messages pour la vue direction (polling)
     */
    public function getNewMessages($id, Request $request)
    {
        if (!$this->estDirection()) {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        $since = (int) $request->get('since', 0);
        $etablissementId = $this->getEtablissementId();

        $message = MessageDirection::when($etablissementId, function ($query) use ($etablissementId) {
            $query->where('etablissement_id', $etablissementId);
        })->findOrFail($id);

        $echanges = $message->echanges()
            ->where('id', '>', $since)
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function ($echange) use ($message) {
                $estMoi = $echange->expediteur_type === 'direction' && $echange->expediteur_id == Auth::id();
                
                $expediteurNom = '';
                if ($estMoi) {
                    $expediteurNom = 'Moi (Direction)';
                } else {
                    $expediteurNom = $echange->expediteur_nom ?? 'Expéditeur';
                }
                
                $piecesJointes = [];
                if (!empty($echange->pieces_jointes)) {
                    foreach ($echange->pieces_jointes as $piece) {
                        $piecesJointes[] = [
                            'nom' => $piece['nom'] ?? 'Fichier',
                            'size' => $piece['size'] ?? 0,
                            'type' => $piece['type'] ?? 'document',
                            'extension' => $piece['extension'] ?? '',
                            'mime' => $piece['mime'] ?? ''
                        ];
                    }
                }
                
                return [
                    'id' => $echange->id,
                    'contenu' => $echange->contenu,
                    'date_complete' => $echange->created_at->format('d/m/Y H:i'),
                    'est_moi' => $estMoi,
                    'expediteur_nom' => $expediteurNom,
                    'expediteur_type' => $echange->expediteur_type,
                    'pieces_jointes' => $piecesJointes,
                    'lu' => $echange->lu
                ];
            });

        return response()->json([
            'success' => true,
            'messages' => $echanges
        ]);
    }

    /**
     * Gère les pièces jointes
     */
    private function handleAttachments(Request $request): ?array
    {
        if (!$request->hasFile('pieces_jointes')) {
            return null;
        }

        $pieces = [];
        foreach ($request->file('pieces_jointes') as $file) {
            $path = $file->store('messages/reponses-direction/' . date('Y/m'), 'public');

            $mime = $file->getMimeType();
            $type = match (true) {
                str_starts_with($mime, 'image/') => 'image',
                str_starts_with($mime, 'video/') => 'video',
                str_starts_with($mime, 'audio/') => 'audio',
                default => 'document'
            };

            $pieces[] = [
                'nom'       => $file->getClientOriginalName(),
                'path'      => $path,
                'size'      => $file->getSize(),
                'type'      => $type,
                'mime'      => $mime,
                'extension' => $file->getClientOriginalExtension()
            ];
        }

        return $pieces;
    }

    /**
     * Notifie l'expéditeur d'une nouvelle réponse
     */
    private function notifyExpediteur(MessageDirection $message, EchangeDirection $echange): void
    {
        $expediteur = $this->findExpediteurUser($message->expediteur_id, $message->expediteur_type);

        if ($expediteur) {
            try {
                $expediteur->notify(new ReponseMessageNotification($message, $echange));
            } catch (\Exception $e) {
                Log::error('Erreur notification: ' . $e->getMessage());
            }
        }
    }

    // ==========================================
    // MÉTHODES COMMUNES
    // ==========================================

    /**
     * Crée un nouveau message
     */
    public function store(Request $request)
    {
        Log::info('STORE METHODE APPELEE', $request->all());

        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $validator = Validator::make($request->all(), [
            'direction_id'    => 'required|exists:directions,id',
            'objet'           => 'required|string|max:255',
            'contenu'         => 'required|string',
            'pieces_jointes.*' => 'nullable|file|mimes:jpg,jpeg,png,gif,pdf,doc,docx|max:20480',
            'priorite'        => 'in:basse,normale,haute,urgente'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $direction = Direction::where('id', $request->direction_id)
                ->when($etablissementId, fn($q) => $q->where('etablissement_id', $etablissementId))
                ->firstOrFail();

            $message = MessageDirection::create([
                'etablissement_id' => $etablissementId ?? $expediteur['instance']->etablissement_id ?? 1,
                'reference'        => 'MSG-' . date('Ymd') . '-' . strtoupper(Str::random(6)),
                'expediteur_id'    => $expediteur['id'],
                'expediteur_type'  => $expediteur['type'],
                'direction_id'     => $request->direction_id,
                'objet'            => $request->objet,
                'contenu'          => $request->contenu,
                'priorite'         => $request->priorite ?? 'normale',
                'statut'           => 'nouveau'
            ]);

            return redirect()->route($expediteur['route_prefix'] . '.conversation', $message->id)
                ->with('success', 'Votre message a été envoyé avec succès.');
        } catch (\Exception $e) {
            Log::error('Erreur création message:', ['error' => $e->getMessage()]);
            return back()->with('error', 'Erreur: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Détermine le type de fichier
     */
    private function getFileType(string $mime): string
    {
        if (str_starts_with($mime, 'image/')) return 'image';
        if (str_starts_with($mime, 'video/')) return 'video';
        if (str_starts_with($mime, 'audio/')) return 'audio';
        return 'document';
    }

    /**
     * Notifie les membres de la direction
     */
    private function notifyDirectionMembers(MessageDirection $message, int $directionId): void
    {
        $destinataires = $this->getMembresDirection($directionId);
        foreach ($destinataires as $destinataire) {
            $destinataire->notify(new MessageDirectionNotification($message));
        }
    }

    /**
     * Répondre à un message (côté parent/élève/enseignant)
     */
    public function reply(Request $request, $id)
    {
        try {
            $expediteur = $this->getExpediteur();
            $etablissementId = $this->getEtablissementId();

            $validator = Validator::make($request->all(), [
                'contenu'               => 'required|string',
                'pieces_jointes.*'      => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov,avi,mp3,wav,pdf,doc,docx|max:20480'
            ]);

            if ($validator->fails()) {
                return response()->json(['error' => $validator->errors()->first()], 422);
            }

            $message = MessageDirection::where('id', $id)
                ->where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type'])
                ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                    $query->where('etablissement_id', $etablissementId);
                })
                ->firstOrFail();

            DB::beginTransaction();

            $piecesJointes = [];
            if ($request->hasFile('pieces_jointes')) {
                foreach ($request->file('pieces_jointes') as $file) {
                    $path = $file->store('messages/reponses/' . date('Y/m'), 'public');

                    $mime = $file->getMimeType();
                    $type = match (true) {
                        str_starts_with($mime, 'image/') => 'image',
                        str_starts_with($mime, 'video/') => 'video',
                        str_starts_with($mime, 'audio/') => 'audio',
                        default => 'document'
                    };

                    $piecesJointes[] = [
                        'nom'       => $file->getClientOriginalName(),
                        'path'      => $path,
                        'size'      => $file->getSize(),
                        'type'      => $type,
                        'mime'      => $mime,
                        'extension' => $file->getClientOriginalExtension()
                    ];
                }
            }

            $echange = EchangeDirection::create([
                'message_direction_id' => $message->id,
                'expediteur_id'        => $expediteur['id'],
                'expediteur_type'      => $expediteur['type'],
                'expediteur_nom'       => $expediteur['nom'],
                'contenu'              => $request->contenu,
                'pieces_jointes'       => !empty($piecesJointes) ? $piecesJointes : null,
                'lu'                   => false
            ]);

            $message->statut = 'en_cours';
            $message->save();

            DB::commit();

            $newMessage = [
                'id' => $echange->id,
                'contenu' => $echange->contenu,
                'date_complete' => $echange->created_at->format('d/m/Y H:i'),
                'est_moi' => true,
                'expediteur_nom' => $expediteur['nom'],
                'expediteur_type' => $expediteur['type'],
                'pieces_jointes' => $piecesJointes,
                'lu' => false
            ];

            return response()->json([
                'success' => true,
                'message' => $newMessage,
                'redirect' => route($expediteur['route_prefix'] . '.conversation', $message->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur reply: ' . $e->getMessage());
            return response()->json(['error' => 'Erreur lors de l\'envoi de la réponse: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Récupère le nombre de messages non lus
     */
    public function getNonLusCount()
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        return EchangeDirection::whereHas('message', function ($q) use ($expediteur, $etablissementId) {
            $q->where('expediteur_id', $expediteur['id'])
                ->where('expediteur_type', $expediteur['type']);
            if ($etablissementId !== null) {
                $q->where('etablissement_id', $etablissementId);
            }
        })->where('expediteur_type', 'direction')->where('lu', false)->count();
    }

    /**
     * Récupère les conversations formatées
     */
    public function getConversations()
    {
        $expediteur = $this->getExpediteur();
        $etablissementId = $this->getEtablissementId();

        $conversations = MessageDirection::where('expediteur_id', $expediteur['id'])
            ->where('expediteur_type', $expediteur['type'])
            ->when($etablissementId !== null, function ($query) use ($etablissementId) {
                $query->where('etablissement_id', $etablissementId);
            })
            ->orWhereHas('echanges', function ($q) use ($expediteur) {
                $q->where('expediteur_id', $expediteur['id'])
                    ->where('expediteur_type', $expediteur['type']);
            })
            ->with(['direction', 'echanges' => function ($q) {
                $q->latest()->limit(1);
            }])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($conv) use ($expediteur) {
                $dernier = $conv->echanges->first();
                $nonLus = EchangeDirection::where('message_direction_id', $conv->id)
                    ->where('lu', false)
                    ->where('expediteur_id', '!=', $expediteur['id'])
                    ->count();

                return [
                    'id'              => $conv->id,
                    'nom'             => $conv->direction->nom_direction ?? 'Direction',
                    'avatar'          => $conv->direction->couleur_code ?? '#3498db',
                    'dernier_message' => $dernier ? Str::limit($dernier->contenu, 50) : $conv->contenu,
                    'date'            => $dernier ? $dernier->created_at->diffForHumans() : $conv->created_at->diffForHumans(),
                    'non_lus'         => $nonLus,
                    'priorite'        => $conv->priorite,
                    'statut'          => $conv->statut,
                    'a_des_pieces'    => $dernier ? !empty($dernier->pieces_jointes) : false
                ];
            });

        return response()->json($conversations);
    }

    /**
     * Trouve l'utilisateur expéditeur
     */
    private function findExpediteurUser($expediteurId, $expediteurType)
    {
        switch ($expediteurType) {
            case 'parent':
                return Utilisateur::where('parent_id', $expediteurId)->first();
            case 'eleve':
                return Utilisateur::where('eleve_id', $expediteurId)->first();
            case 'enseignant':
                return Utilisateur::where('enseignant_id', $expediteurId)->first();
            case 'utilisateur':
                return Utilisateur::find($expediteurId);
            default:
                return null;
        }
    }
}