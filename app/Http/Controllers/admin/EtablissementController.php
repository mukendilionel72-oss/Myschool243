<?php
// app/Http/Controllers/Admin/EtablissementController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnneesScolaire;
use App\Models\Bulletin;
use App\Models\Classe;
use App\Models\Devise;
use App\Models\Enseignant;
use App\Models\Etablissement;
use App\Models\Evaluation;
use App\Models\Facture;
use App\Models\Inscription;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Paiement;
use App\Models\Personne;
use App\Models\Role;
use App\Models\Souscription;
use App\Models\Utilisateur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EtablissementController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté
     */
    private function getEtablissement()
    {
        $user = Auth::user();
        
        if (!$user) {
            return null;
        }
        
        // SUPER ADMIN voit tout (mais ce contrôleur est pour admin école)
        if ($user->role && $user->role->code_role === 'SUPER_ADMIN') {
            return null;
        }
        
        // Pour les autres utilisateurs, récupérer l'établissement via la personne
        $etablissementId = $user->personne?->etablissement_id;
        
        if (!$etablissementId) {
            return null;
        }
        
        return Etablissement::with(['deviseBase', 'directeur'])
            ->find($etablissementId);
    }

    /**
     * Afficher les informations de l'établissement
     */
    public function index(): View
    {
        $etablissement = $this->getEtablissement();
        
        if (!$etablissement) {
            abort(403, 'Aucun établissement associé à votre compte');
        }
        
        // Récupérer le directeur
        $directeur = null;
        if ($etablissement->directeur_id) {
            $directeur = Personne::find($etablissement->directeur_id);
        }
        
        // Récupérer les devises disponibles pour le formulaire
        $devises = Devise::where('active', true)
            ->orderBy('est_devise_base', 'desc')
            ->orderBy('code')
            ->get();
        
        // Récupérer la souscription active
        $souscription = Souscription::where('etablissement_id', $etablissement->id)
            ->where('statut', 'active')
            ->with('plan')
            ->first();
        
        // Récupérer l'année scolaire en cours
        $anneeScolaireEnCours = AnneesScolaire::where('etablissement_id', $etablissement->id)
            ->where('statut', 'en_cours')
            ->first();
        
        // Récupérer les inscriptions
        $inscriptions = Inscription::where('etablissement_id', $etablissement->id)
            ->with(['eleve', 'classe'])
            ->get();
        
        $eleves = $inscriptions->map(function($inscription) {
            return $inscription->eleve;
        })->filter();
        
        // Récupérer les enseignants
        $enseignants = Enseignant::where('etablissement_id', $etablissement->id)->get();
        
        // Récupérer les classes
        $classes = Classe::where('etablissement_id', $etablissement->id)->where('active', true)->get();
        
        // Récupérer les matières
        $matieres = Matiere::where('etablissement_id', $etablissement->id)->where('statut', 'actif')->get();
        
        // Récupérer les évaluations
        $evaluations = Evaluation::where('etablissement_id', $etablissement->id)->get();
        
        // Récupérer les notes via les évaluations
        $evaluationIds = $evaluations->pluck('id');
        $notes = Note::whereIn('evaluation_id', $evaluationIds)->get();
        
        // Récupérer les bulletins
        $bulletins = Bulletin::where('etablissement_id', $etablissement->id)->get();
        
        // Récupérer les paiements
        $paiements = Paiement::where('etablissement_id', $etablissement->id)->get();
        $totalPaiements = $paiements->sum('montant_paye');
        
        // Récupérer les factures
        $factures = Facture::where('etablissement_id', $etablissement->id)->get();
        $totalFactures = $factures->sum('montant_ttc');
        
        // Récupérer les années scolaires
        $anneesScolaires = AnneesScolaire::where('etablissement_id', $etablissement->id)
            ->orderBy('date_debut', 'desc')
            ->get();
        
        // Statistiques complètes
        $stats = [
            // Élèves
            'eleves' => [
                'total' => $eleves->count(),
                'actifs' => $eleves->where('statut', 'actif')->count(),
                'archives' => $eleves->where('statut', 'archive')->count(),
                'abandons' => $eleves->where('statut', 'abandon')->count(),
                'transfere' => $eleves->where('statut', 'transfere')->count(),
                'diplomes' => $eleves->where('statut', 'diplome')->count(),
                'par_classe' => $eleves->groupBy('classe_actuelle_id')->map(function($group) use ($classes) {
                    $classe = $classes->firstWhere('id', $group->first()->classe_actuelle_id);
                    return [
                        'nom' => $classe ? ($classe->nom_complet ?? $classe->nom) : 'Sans classe',
                        'total' => $group->count()
                    ];
                })->values(),
                'par_regime' => [
                    'interne' => $eleves->where('regime', 'interne')->count(),
                    'demi_pension' => $eleves->where('regime', 'demi_pension')->count(),
                    'externe' => $eleves->where('regime', 'externe')->count(),
                ],
                'par_sexe' => [
                    'M' => $eleves->filter(function($eleve) {
                        return $eleve->inscription?->sexe_eleve === 'M';
                    })->count(),
                    'F' => $eleves->filter(function($eleve) {
                        return $eleve->inscription?->sexe_eleve === 'F';
                    })->count(),
                ],
            ],
            
            // Enseignants
            'enseignants' => [
                'total' => $enseignants->count(),
                'actifs' => $enseignants->where('statut', 'actif')->count(),
                'conges' => $enseignants->where('statut', 'conge')->count(),
                'archives' => $enseignants->where('statut', 'archive')->count(),
                'par_contrat' => $enseignants->groupBy('type_contrat')->map(function($group) {
                    return [
                        'contrat' => $group->first()->type_contrat ?? 'Non spécifié',
                        'total' => $group->count()
                    ];
                })->values(),
                'par_sexe' => [
                    'M' => $enseignants->where('sexe', 'M')->count(),
                    'F' => $enseignants->where('sexe', 'F')->count(),
                ],
            ],
            
            // Classes
            'classes' => [
                'total' => $classes->count(),
                'actives' => $classes->where('active', true)->count(),
                'inactives' => $classes->where('active', false)->count(),
                'capacite_totale' => $classes->sum('effectif_max'),
                'taux_occupation' => function() use ($classes, $eleves) {
                    $totalCapacite = $classes->sum('effectif_max');
                    if ($totalCapacite == 0) return 0;
                    return round(($eleves->count() / $totalCapacite) * 100, 1);
                },
                'par_niveau' => $classes->groupBy('niveau_id')->map(function($group) {
                    $niveau = $group->first()->niveau;
                    return [
                        'niveau' => $niveau?->nom ?? 'N/A',
                        'total' => $group->count()
                    ];
                })->values(),
            ],
            
            // Matières
            'matieres' => [
                'total' => $matieres->count(),
                'actives' => $matieres->where('statut', 'actif')->count(),
                'inactives' => $matieres->where('statut', 'inactif')->count(),
            ],
            
            // Évaluations
            'evaluations' => [
                'total' => $evaluations->count(),
                'actives' => $evaluations->where('active', true)->count(),
                'inactives' => $evaluations->where('active', false)->count(),
                'par_mois' => $evaluations->groupBy(function($evaluation) {
                    return $evaluation->date_evaluation->format('Y-m');
                })->map(function($group) {
                    return [
                        'mois' => $group->first()->date_evaluation->format('F Y'),
                        'total' => $group->count()
                    ];
                })->values(),
                'par_type' => $evaluations->groupBy('type_evaluation_id')->map(function($group) {
                    $type = $group->first()->typeEvaluation;
                    return [
                        'type' => $type?->nom ?? 'Non défini',
                        'total' => $group->count()
                    ];
                })->values(),
            ],
            
            // Notes
            'notes' => [
                'total' => $notes->count(),
                'avec_notes' => $notes->where('est_absent', false)->count(),
                'absents' => $notes->where('est_absent', true)->count(),
                'moyenne_generale' => round($notes->where('est_absent', false)->avg('cote_obtenue') ?? 0, 2),
                'note_max' => round($notes->where('est_absent', false)->max('cote_obtenue') ?? 0, 2),
                'note_min' => round($notes->where('est_absent', false)->min('cote_obtenue') ?? 0, 2),
                'taux_reussite' => function() use ($notes) {
                    $totalNotes = $notes->where('est_absent', false)->count();
                    $notesReussies = $notes->where('est_absent', false)->where('cote_obtenue', '>=', 10)->count();
                    return $totalNotes > 0 ? round(($notesReussies / $totalNotes) * 100, 1) : 0;
                },
                'par_mention' => [
                    'excellent' => $notes->where('est_absent', false)->where('cote_obtenue', '>=', 18)->count(),
                    'tres_bien' => $notes->where('est_absent', false)->whereBetween('cote_obtenue', [16, 17.99])->count(),
                    'bien' => $notes->where('est_absent', false)->whereBetween('cote_obtenue', [14, 15.99])->count(),
                    'assez_bien' => $notes->where('est_absent', false)->whereBetween('cote_obtenue', [12, 13.99])->count(),
                    'passable' => $notes->where('est_absent', false)->whereBetween('cote_obtenue', [10, 11.99])->count(),
                    'insuffisant' => $notes->where('est_absent', false)->whereBetween('cote_obtenue', [8, 9.99])->count(),
                    'faible' => $notes->where('est_absent', false)->where('cote_obtenue', '<', 8)->count(),
                ],
            ],
            
            // Bulletins
            'bulletins' => [
                'total' => $bulletins->count(),
                'brouillons' => $bulletins->where('statut', 'brouillon')->count(),
                'edites' => $bulletins->where('statut', 'edite')->count(),
                'valides' => $bulletins->where('statut', 'valide')->count(),
                'imprimes' => $bulletins->where('statut', 'imprime')->count(),
                'remis' => $bulletins->where('statut', 'remis')->count(),
                'moyenne_generale' => round($bulletins->avg('pourcentage') ?? 0, 2),
                'meilleur_pourcentage' => round($bulletins->max('pourcentage') ?? 0, 2),
                'par_mention' => $bulletins->groupBy('mention')->map(function($group) {
                    return $group->count();
                })->toArray(),
                'par_decision' => $bulletins->groupBy('decision')->map(function($group) {
                    return $group->count();
                })->toArray(),
            ],
            
            // Finance
            'finance' => [
                'total_paiements' => $totalPaiements,
                'total_factures' => $totalFactures,
                'montant_impaye' => $totalFactures - $totalPaiements,
                'nombre_paiements' => $paiements->count(),
                'nombre_factures' => $factures->count(),
                'par_mode_paiement' => $paiements->groupBy('mode_paiement')->map(function($group) {
                    return [
                        'mode' => $group->first()->mode_paiement ?? 'Non spécifié',
                        'montant' => $group->sum('montant_paye'),
                        'nombre' => $group->count()
                    ];
                })->values(),
            ],
            
            // Souscription
            'souscription' => [
                'active' => $souscription ? true : false,
                'plan' => $souscription?->plan?->nom_plan,
                'date_debut' => $souscription?->date_debut?->format('d/m/Y'),
                'date_fin' => $souscription?->date_fin?->format('d/m/Y'),
                'statut' => $souscription?->statut,
            ],
            
            // Année scolaire
            'annee_scolaire' => [
                'en_cours' => $anneeScolaireEnCours ? $anneeScolaireEnCours->annee : null,
                'liste' => $anneesScolaires,
            ],
        ];
        
        // Calculer le taux d'occupation
        if (is_callable($stats['classes']['taux_occupation'])) {
            $stats['classes']['taux_occupation'] = $stats['classes']['taux_occupation']();
        }
        
        // Calculer le taux de réussite
        if (is_callable($stats['notes']['taux_reussite'])) {
            $stats['notes']['taux_reussite'] = $stats['notes']['taux_reussite']();
        }
        
        return view('components.etablissements.admin.index', compact('etablissement', 'devises', 'stats', 'directeur', 'souscription', 'anneeScolaireEnCours'));
    }

    /**
 * Afficher le formulaire d'édition
 */
public function edit(): View
{
    $etablissement = $this->getEtablissement();
    
    if (!$etablissement) {
        abort(403, 'Aucun établissement associé à votre compte');
    }
    
    // Récupérer le rôle ADMIN_ECOLE pour cet établissement
    $adminRole = Role::where('code_role', 'ADMIN_ECOLE')
        ->where('etablissement_id', $etablissement->id)
        ->first();
    
    // Récupérer l'admin école (utilisateur qui a le rôle ADMIN_ECOLE pour cet établissement)
    $adminEcole = null;
    if ($adminRole) {
        $adminEcole = Utilisateur::where('role_id', $adminRole->id)
            ->whereHas('personne', function($q) use ($etablissement) {
                $q->where('etablissement_id', $etablissement->id);
            })
            ->first();
    }
    
    // Récupérer tous les directeurs disponibles (personnes de type direction)
    $directeurs = Personne::where('type', 'direction')
        ->where('etablissement_id', $etablissement->id)
        ->orderBy('nom_complet')
        ->get();
    
    // Si l'admin école n'est pas déjà dans la liste, l'ajouter
    if ($adminEcole && $adminEcole->personne && !$directeurs->contains('id', $adminEcole->personne->id)) {
        $directeurs->prepend($adminEcole->personne);
    }
    
    $devises = Devise::where('active', true)
        ->orderBy('est_devise_base', 'desc')
        ->orderBy('code')
        ->get();
    
    return view('components.etablissements.admin.edit', compact('etablissement', 'devises', 'directeurs'));
}

    /**
     * Mettre à jour les informations de l'établissement
     */
    public function update(Request $request)
    {
        $etablissement = $this->getEtablissement();
        
        if (!$etablissement) {
            abort(403, 'Aucun établissement associé à votre compte');
        }
        
        // Validation des données
        $validated = $request->validate([
            'nom' => 'required|string|max:200',
            'sigle' => 'nullable|string|max:50',
            'type' => 'required|in:etatique,conventionne,prive,confessionnel',
            'adresse' => 'nullable|string',
            'commune' => 'nullable|string|max:100',
            'quartier' => 'nullable|string|max:100',
            'telephone' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:100',
            'directeur_id' => 'nullable|exists:personnes,id',
            'date_creation_etablissement' => 'nullable|date',
            'numero_agrement' => 'nullable|string|max:50',
            'devise_base_id' => 'nullable|exists:devises,id',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        Log::info('=== MISE À JOUR ÉTABLISSEMENT ===');
        Log::info('ID établissement: ' . $etablissement->id);
        Log::info('Données reçues:', $validated);
        
        DB::beginTransaction();
        
        try {
            // Gestion du logo
            if ($request->hasFile('logo')) {
                if ($etablissement->logo_url) {
                    Storage::disk('public')->delete($etablissement->logo_url);
                }
                $path = $request->file('logo')->store('etablissements/logos', 'public');
                $validated['logo_url'] = $path;
                Log::info('Nouveau logo uploadé: ' . $path);
            }
            
            // Gestion de la suppression du logo
            if ($request->has('remove_logo') && $request->remove_logo) {
                if ($etablissement->logo_url) {
                    Storage::disk('public')->delete($etablissement->logo_url);
                }
                $validated['logo_url'] = null;
                Log::info('Logo supprimé');
            }
            
            // Mise à jour de l'établissement
            $etablissement->update($validated);
            
            DB::commit();
            
            Log::info('Établissement mis à jour avec succès');
            
            return redirect()->route('admin.etablissement.index')
                ->with('success', 'Informations de l\'établissement mises à jour avec succès !');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Erreur mise à jour établissement: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Exporter les informations de l'établissement en CSV
     */
    public function export()
    {
        $etablissement = $this->getEtablissement();
        
        if (!$etablissement) {
            abort(403, 'Aucun établissement associé à votre compte');
        }
        
        $filename = 'etablissement-' . ($etablissement->sigle ?? $etablissement->nom) . '-' . date('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'w+');
        
        // En-têtes
        fputcsv($handle, [
            'Champ',
            'Valeur'
        ]);
        
        // Données de base
        fputcsv($handle, ['Nom', $etablissement->nom]);
        fputcsv($handle, ['Sigle', $etablissement->sigle ?? 'N/A']);
        fputcsv($handle, ['Type', $etablissement->type_libelle ?? $etablissement->type]);
        fputcsv($handle, ['Adresse', $etablissement->adresse ?? 'N/A']);
        fputcsv($handle, ['Commune', $etablissement->commune ?? 'N/A']);
        fputcsv($handle, ['Quartier', $etablissement->quartier ?? 'N/A']);
        fputcsv($handle, ['Téléphone', $etablissement->telephone ?? 'N/A']);
        fputcsv($handle, ['Email', $etablissement->email ?? 'N/A']);
        fputcsv($handle, ['Date de création', $etablissement->date_creation_etablissement ?? 'N/A']);
        fputcsv($handle, ['Numéro d\'agrément', $etablissement->numero_agrement ?? 'N/A']);
        fputcsv($handle, ['Devise de base', $etablissement->deviseBase?->code ?? 'N/A']);
        fputcsv($handle, ['Date d\'inscription', $etablissement->created_at?->format('d/m/Y H:i') ?? 'N/A']);
        fputcsv($handle, ['Dernière mise à jour', $etablissement->updated_at?->format('d/m/Y H:i') ?? 'N/A']);
        
        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}