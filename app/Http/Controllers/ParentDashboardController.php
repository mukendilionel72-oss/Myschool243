<?php
// app/Http/Controllers/ParentDashboardController.php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Bulletin;
use App\Models\Eleve;
use App\Models\Evenement;
use App\Models\Note;
use App\Models\Paiement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ParentDashboardController extends Controller
{
    /**
     * Constantes pour les dossiers d'upload
     */
    const PHOTO_UTILISATEUR_DIR = 'utilisateurs/photos/';

    /**
     * Récupérer le parent connecté
     */
    private function getParentConnecte()
    {
        if (!Auth::check()) {
            return null;
        }
        return Auth::user()->parent;
    }

    /**
     * Récupérer les enfants du parent
     */
    private function getEnfants()
    {
        $parent = $this->getParentConnecte();
        if (!$parent) {
            return collect();
        }
        
        return $parent->eleves()->with([
            'personne',
            'classe_actuelle.niveau',
            'classe_actuelle.section',
            'classe_actuelle.option',
            'inscription.annees_scolaire',
            'inscription.etablissement'
        ])->get();
    }
  /**
 * Récupérer les détails d'un enfant en AJAX
 */
public function getDetailsAjax($id)
{
    if (!$this->verifierAccesEleve($id)) {
        return response()->json(['success' => false, 'message' => 'Accès non autorisé'], 403);
    }

    $eleve = Eleve::with(['personne', 'classe_actuelle.section', 'classe_actuelle.option', 'classe_actuelle.niveau', 'inscription.annees_scolaire'])->findOrFail($id);
    
    // Construction du nom complet de la classe
    $classeComplet = $eleve->classe_actuelle->nom ?? 'N/A';
    if ($eleve->classe_actuelle && $eleve->classe_actuelle->section) {
        $classeComplet .= ' ' . $eleve->classe_actuelle->section->nom_section;
    }
    if ($eleve->classe_actuelle && $eleve->classe_actuelle->section_lettre) {
        $classeComplet .= ' ' . $eleve->classe_actuelle->section_lettre;
    }
    if ($eleve->classe_actuelle && $eleve->classe_actuelle->option) {
        $classeComplet .= ' (' . $eleve->classe_actuelle->option->nom_option . ')';
    }
    
    // Calcul des présences
    $totalPresences = $eleve->presences()->count();
    $totalAbsences = $eleve->presences()->where('est_absence', true)->count();
    $tauxPresence = $totalPresences > 0 ? round((($totalPresences - $totalAbsences) / $totalPresences) * 100, 1) : 100;
    
    $photoUrl = null;
    if ($eleve->personne && $eleve->personne->photo_url && Storage::disk('public')->exists($eleve->personne->photo_url)) {
        $photoUrl = Storage::url($eleve->personne->photo_url);
    }
    
    return response()->json([
        'success' => true,
        'enfant' => [
            'id' => $eleve->id,
            'nom_complet' => $eleve->personne->nom_complet ?? 'N/A',
            'initiale' => strtoupper(substr($eleve->personne->nom_complet ?? 'E', 0, 1)),
            'photo' => $photoUrl,
            'matricule' => $eleve->matricule ?? 'N/A',
            'date_naissance' => $eleve->personne->date_naissance ? Carbon::parse($eleve->personne->date_naissance)->format('d/m/Y') : 'N/A',
            'classe_complet' => $classeComplet,
            'annee_scolaire' => $eleve->inscription->annees_scolaire->annee ?? 'N/A',
            'taux_presence' => $tauxPresence,
            'presents' => $totalPresences - $totalAbsences,
            'absences' => $totalAbsences,
            'absences_non_justifiees' => $eleve->presences()->where('statut', 'absent')->count(),
            'statut_libelle' => match($eleve->statut) {
                'actif' => 'Actif',
                'archive' => 'Archivé',
                'abandon' => 'Abandon',
                'transfere' => 'Transféré',
                'exclu' => 'Exclu',
                'diplome' => 'Diplômé',
                default => ucfirst($eleve->statut ?? 'N/A'),
            },
            'statut_badge' => match($eleve->statut) {
                'actif' => 'bg-soft-success text-success',
                'archive' => 'bg-soft-secondary text-secondary',
                'abandon' => 'bg-soft-danger text-danger',
                'transfere' => 'bg-soft-warning text-warning',
                'exclu' => 'bg-soft-danger text-danger',
                'diplome' => 'bg-soft-primary text-primary',
                default => 'bg-soft-info text-info',
            },
            'telephone' => $eleve->personne->telephone ?? 'Non renseigné',
            'email' => $eleve->personne->email ?? 'Non renseigné',
            'adresse' => $eleve->personne->adresse ?? 'Non renseignée',
        ]
    ]);
}
    /**
     * Vérifier si un élève appartient au parent
     */
    private function verifierAccesEleve($eleveId)
    {
        $parent = $this->getParentConnecte();
        if (!$parent) {
            return false;
        }
        
        return $parent->eleves()->where('eleve_id', $eleveId)->exists();
    }

    /**
     * Afficher le tableau de bord du parent
     */
    public function index()
    {
        $parent = $this->getParentConnecte();
        if (!$parent) {
            return redirect()->route('accueil.index')->with('error', 'Aucun compte parent associé');
        }

        $enfants = $this->getEnfants();
        
        // Statistiques globales pour tous les enfants
        $statsGlobales = [
            'total_enfants' => $enfants->count(),
            'moyenne_generale' => 0,
            'total_absences' => 0,
            'absences_non_justifiees' => 0,
            'total_paiements_restants' => 0,
            'bulletins_recents' => collect(),
        ];

        $absencesNonJustifiees = 0;
        $totalMoyennes = 0;
        $compteurMoyennes = 0;
        $totalRestesAPayer = 0;
        $tousBulletins = collect();

        foreach ($enfants as $eleve) {
            // Notes
            $notes = Note::where('eleve_id', $eleve->id)
                ->with(['evaluation.matiere'])
                ->get();
            $moyenne = $notes->avg('cote_obtenue') ?? 0;
            if ($moyenne > 0) {
                $totalMoyennes += $moyenne;
                $compteurMoyennes++;
            }
            
            // Absences non justifiées
            $absencesNonJustifiees += Absence::where('eleve_id', $eleve->id)
                ->where('justifiee', false)
                ->count();
            
            // Restes à payer
            $totalRestesAPayer += Paiement::where('eleve_id', $eleve->id)
                ->where('statut', '!=', 'complet')
                ->sum('reste_a_payer');
            
            // Bulletins récents
            $bulletins = Bulletin::where('eleve_id', $eleve->id)
                ->with('periode')
                ->orderBy('date_edition', 'desc')
                ->limit(2)
                ->get();
            foreach ($bulletins as $bulletin) {
                $bulletin->eleve_nom = $eleve->personne->nom_complet;
                $tousBulletins->push($bulletin);
            }
        }

        $statsGlobales = [
            'total_enfants' => $enfants->count(),
            'moyenne_generale' => $compteurMoyennes > 0 ? round($totalMoyennes / $compteurMoyennes, 2) : 0,
            'total_absences' => $absencesNonJustifiees,
            'absences_non_justifiees' => $absencesNonJustifiees,
            'total_paiements_restants' => number_format($totalRestesAPayer, 0, ',', ' '),
            'bulletins_recents' => $tousBulletins->sortByDesc('date_edition')->take(5),
        ];

        // Événements à venir
        $etablissementId = $enfants->first()?->inscription->etablissement_id;
        $evenementsAVenir = Evenement::where('etablissement_id', $etablissementId)
            ->where('date_debut', '>=', now())
            ->where(function($q) {
                $q->where('concerne_qui', 'tous')
                  ->orWhere('concerne_qui', 'parents');
            })
            ->orderBy('date_debut')
            ->limit(5)
            ->get();

        $user = Auth::user();

        return view('Home/Home-page/dasboard-parents', compact(
            'parent',
            'enfants',
            'statsGlobales',
            'evenementsAVenir',
            'user'
        ));
    }

    /**
     * Afficher la liste des enfants
     */
    public function enfants()
    {
        $parent = $this->getParentConnecte();
        if (!$parent) {
            return redirect()->route('accueil.index')->with('error', 'Aucun compte parent associé');
        }

        $enfants = $this->getEnfants();
        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/mes-enfants', compact('enfants', 'user'));
    }

    /**
     * Afficher les détails d'un enfant
     */
    public function enfantDetails($id)
    {
        if (!$this->verifierAccesEleve($id)) {
            abort(403, 'Accès non autorisé');
        }

        $eleve = Eleve::with([
            'personne',
            'classe_actuelle.niveau',
            'classe_actuelle.section',
            'classe_actuelle.option',
            'inscription.annees_scolaire',
            'inscription.etablissement'
        ])->findOrFail($id);

        $notes = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('created_at', 'desc')
            ->get();

        $stats = [
            'moyenne_generale' => round($notes->avg('cote_obtenue') ?? 0, 2),
            'total_notes' => $notes->count(),
            'meilleure_note' => $notes->max('cote_obtenue') ?? 0,
            'moins_bonne_note' => $notes->min('cote_obtenue') ?? 0,
        ];

        $absences = Absence::where('eleve_id', $eleve->id)
            ->with('cours.matiere')
            ->orderBy('date_absence', 'desc')
            ->limit(10)
            ->get();

        $user = Auth::user();

        return view('parent.enfant-details', compact('eleve', 'notes', 'stats', 'absences', 'user'));
    }

    /**
     * Afficher les notes d'un enfant
     */
    public function notes($eleveId, Request $request)
    {
        if (!$this->verifierAccesEleve($eleveId)) {
            abort(403, 'Accès non autorisé');
        }

        $eleve = Eleve::with(['personne', 'classe_actuelle'])->findOrFail($eleveId);

        $notes = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->paginate(20);

        $stats = [
            'moyenne_generale' => round($notes->avg('cote_obtenue') ?? 0, 2),
            'total_notes' => $notes->total(),
            'par_matiere' => $notes->groupBy('evaluation.matiere.nom')->map(function($groupe) {
                return round($groupe->avg('cote_obtenue'), 2);
            }),
        ];

        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/enfants-notes', compact('eleve', 'notes', 'stats', 'user'));
    }

    /**
     * Afficher les notes d'une matière spécifique
     */
    public function notesMatiere($eleveId, $matiereId)
    {
        if (!$this->verifierAccesEleve($eleveId)) {
            abort(403, 'Accès non autorisé');
        }

        $eleve = Eleve::with(['personne'])->findOrFail($eleveId);
        $matiere = \App\Models\Matiere::findOrFail($matiereId);

        $notes = Note::where('eleve_id', $eleve->id)
            ->whereHas('evaluation', function($q) use ($matiereId) {
                $q->where('matiere_id', $matiereId);
            })
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->get();

        $stats = [
            'moyenne' => round($notes->avg('cote_obtenue') ?? 0, 2),
            'meilleure' => $notes->max('cote_obtenue') ?? 0,
            'moins_bonne' => $notes->min('cote_obtenue') ?? 0,
            'total' => $notes->count(),
        ];

        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/notes-par-matiere', compact('eleve', 'matiere', 'notes', 'stats', 'user'));
    }

    /**
     * Afficher les bulletins d'un enfant
     */
    public function bulletins($eleveId, Request $request)
    {
        if (!$this->verifierAccesEleve($eleveId)) {
            abort(403, 'Accès non autorisé');
        }

        $eleve = Eleve::with(['personne', 'classe_actuelle'])->findOrFail($eleveId);

        $bulletins = Bulletin::where('eleve_id', $eleve->id)
            ->with(['periode', 'periode.anneeScolaire', 'periode.trimestre'])
            ->orderBy('date_edition', 'desc')
            ->paginate(10);

        $stats = [
            'total' => $bulletins->total(),
            'valides' => Bulletin::where('eleve_id', $eleve->id)
                ->where('statut', 'valide')
                ->count(),
            'moyenne_generale' => round($bulletins->avg('pourcentage') ?? 0, 2),
            'meilleur' => round($bulletins->max('pourcentage') ?? 0, 2),
        ];

        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/bulletins-enfants', compact('eleve', 'bulletins', 'stats', 'user'));
    }

    /**
     * Télécharger un bulletin en PDF
     */
    public function bulletinPDF($bulletinId)
    {
        $bulletin = Bulletin::with([
            'eleve.personne',
            'eleve.classe_actuelle.section',
            'eleve.classe_actuelle.option',
            'periode',
            'periode.anneeScolaire',
            'periode.trimestre',
            'etablissement'
        ])->findOrFail($bulletinId);

        if (!$this->verifierAccesEleve($bulletin->eleve_id)) {
            abort(403, 'Accès non autorisé');
        }

        $notes = Note::with(['evaluation.matiere', 'evaluation.typeEvaluation'])
            ->where('eleve_id', $bulletin->eleve_id)
            ->where('periode_id', $bulletin->periode_id)
            ->where('statut', 'valide')
            ->get()
            ->groupBy('evaluation.matiere.nom');

        $matieres = [];
        foreach ($notes as $matiereNom => $notesMatiere) {
            $moyenne = $notesMatiere->where('est_absent', false)->avg('cote_obtenue');
            $noteSur20 = $moyenne ? round(($moyenne / ($notesMatiere->first()->valeur_sur ?? 20)) * 20, 2) : 0;
            
            $matieres[] = [
                'nom' => $matiereNom,
                'moyenne' => $noteSur20,
                'coefficient' => $notesMatiere->first()->evaluation->matiere->coefficient ?? 1,
                'notes' => $notesMatiere,
            ];
        }

        $pdf = Pdf::loadView('pdf.bulletin', [
            'bulletin' => $bulletin,
            'matieres' => $matieres,
            'appreciations' => json_decode($bulletin->appreciations_matieres, true) ?? [],
            'appreciation_generale' => $bulletin->appreciation_generale,
            'date' => now()->format('d/m/Y'),
            'qr_code' => $bulletin->qr_code,
        ]);

        $pdf->setPaper('A4', 'portrait');

        return $pdf->download('bulletin-' . $bulletin->numero_bulletin . '.pdf');
    }

    /**
     * Afficher les absences d'un enfant
     */
    public function absences($eleveId, Request $request)
    {
        if (!$this->verifierAccesEleve($eleveId)) {
            abort(403, 'Accès non autorisé');
        }

        $eleve = Eleve::with(['personne'])->findOrFail($eleveId);

        $absences = Absence::where('eleve_id', $eleve->id)
            ->with('cours.matiere')
            ->orderBy('date_absence', 'desc')
            ->paginate(20);

        $stats = [
            'total' => $absences->total(),
            'justifiees' => $absences->where('justifiee', true)->count(),
            'non_justifiees' => $absences->where('justifiee', false)->count(),
            'en_attente' => $absences->where('statut_justification', 'en_attente')->count(),
            'refusees' => $absences->where('statut_justification', 'refuse')->count(),
        ];

        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/absence-enfants', compact('eleve', 'absences', 'stats', 'user'));
    }

    /**
     * Justifier une absence
     */
    public function justifierAbsence(Request $request, $absenceId)
    {
        $absence = Absence::findOrFail($absenceId);

        if (!$this->verifierAccesEleve($absence->eleve_id)) {
            abort(403, 'Accès non autorisé');
        }

        $request->validate([
            'motif' => 'required|string|max:1000',
            'type_motif' => 'required|in:maladie,deuil,force_majeure,pluie,autre',
            'document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $data = [
                'motif' => $request->motif,
                'type_motif' => $request->type_motif,
                'justification_par' => 'parent',
                'justification_date' => now(),
                'statut_justification' => 'en_attente',
            ];

            if ($request->hasFile('document')) {
                $path = $request->file('document')->store('justificatifs/' . date('Y/m'), 'public');
                $data['document_justificatif'] = $path;
            }

            $absence->update($data);

            DB::commit();

            return redirect()->back()->with('success', 'Justificatif soumis avec succès');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur: ' . $e->getMessage());
        }
    }

    /**
     * Afficher les paiements d'un enfant
     */
    public function paiements($eleveId, Request $request)
    {
        if (!$this->verifierAccesEleve($eleveId)) {
            abort(403, 'Accès non autorisé');
        }

        $eleve = Eleve::with(['personne'])->findOrFail($eleveId);

        $paiements = Paiement::where('eleve_id', $eleve->id)
            ->with(['frais', 'devise'])
            ->orderBy('date_paiement', 'desc')
            ->paginate(20);

        $totalPaye = $paiements->sum('montant_paye');
        $resteAPayer = $paiements->sum('reste_a_payer');

        $stats = [
            'total_paye' => number_format($totalPaye, 0, ',', ' '),
            'reste_a_payer' => number_format($resteAPayer, 0, ',', ' '),
            'complets' => $paiements->where('statut', 'complet')->count(),
            'partiels' => $paiements->where('statut', 'partiel')->count(),
            'en_retard' => $paiements->where('statut', 'en_retard')->count(),
        ];

        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/paiements-enfants', compact('eleve', 'paiements', 'stats', 'user'));
    }

   /**
 * Afficher l'aperçu du reçu (version imprimable) - POUR MODAL
 */
public function previewRecu($paiementId)
{
    Log::info('🖨️ Aperçu d\'un reçu de paiement', [
        'paiement_id' => $paiementId,
        'user' => Auth::user()->username
    ]);

    $paiement = Paiement::with(['eleve.personne', 'frais', 'devise'])
        ->findOrFail($paiementId);

    if (!$this->verifierAccesEleve($paiement->eleve_id)) {
        return response()->json([
            'success' => false,
            'message' => 'Accès non autorisé'
        ], 403);
    }

    $plateforme = \App\Models\Plateforme::first();
    $etablissement = $paiement->eleve->inscription->etablissement ?? null;

    $html = view('Home/Home-page/Espace-parent/recu-preview', compact('paiement', 'plateforme', 'etablissement'))->render();

    return response()->json([
        'success' => true,
        'html' => $html,
        'paiement' => $paiement
    ]);
}

   /**
 * Afficher l'emploi du temps d'un enfant
 */
public function emploiDuTemps($eleveId)
{
    if (!$this->verifierAccesEleve($eleveId)) {
        abort(403, 'Accès non autorisé');
    }

    $eleve = Eleve::with(['personne', 'classe_actuelle'])->findOrFail($eleveId);
    $classe = $eleve->classe_actuelle;

    $cours = collect();
    if ($classe) {
        $cours = \App\Models\Cour::where('classe_id', $classe->id)
            ->where('statut', 'actif')
            ->with(['matiere', 'enseignant'])
            ->orderBy('heure_debut')
            ->get();
    }

    $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $emploiDuTemps = [];

    foreach ($jours as $jour) {
        $emploiDuTemps[$jour] = $cours->where('jour_semaine', $jour)->values();
    }

    $user = Auth::user();

    // ✅ AJOUTER $cours DANS LE COMPACT
    return view('Home/Home-page/Espace-parent/Horaire-enfants', compact('eleve', 'emploiDuTemps', 'classe', 'cours', 'user'));
}

   /**
 * Afficher le profil du parent
 */
public function profil()
{
    $parent = $this->getParentConnecte();
    if (!$parent) {
        return redirect()->route('accueil.index')->with('error', 'Aucun compte parent associé');
    }

    // Charger les relations correctes
    $parent->load(['personne', 'inscription.etablissement']);
    
    // Récupérer l'utilisateur connecté via la personne
    $user = Auth::user();
    
    // Récupérer les enfants du parent
    $enfants = $parent->eleves()->with(['personne', 'classe_actuelle'])->get();

    return view('Home/Home-page/Espace-parent/parent-profil', compact('parent', 'user', 'enfants'));
}

    /**
     * Modifier le profil du parent
     */
    public function editProfil()
    {
        $parent = $this->getParentConnecte();
        if (!$parent) {
            return redirect()->route('accueil.index')->with('error', 'Aucun compte parent associé');
        }

        $user = Auth::user();

        return view('Home/Home-page/Espace-parent/parent-profil', compact('parent', 'user'));
    }

    /**
     * Mettre à jour le profil
     */
    public function updateProfil(Request $request)
    {
        $parent = $this->getParentConnecte();
        if (!$parent) {
            return redirect()->route('accueil.index')->with('error', 'Aucun compte parent associé');
        }

        $user = Auth::user();

        $request->validate([
            'email' => 'nullable|email|unique:utilisateurs,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo_utilisateur' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $data = [];
        
        if ($request->filled('email')) {
            $data['email'] = $request->email;
        }
        
        if ($request->filled('telephone')) {
            $data['telephone'] = $request->telephone;
        }
        
        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }
        
        if ($request->hasFile('photo_utilisateur')) {
            if ($user->photo_utilisateur && Storage::disk('public')->exists($user->photo_utilisateur)) {
                Storage::disk('public')->delete($user->photo_utilisateur);
            }
            $data['photo_utilisateur'] = $this->uploadPhoto($request->file('photo_utilisateur'));
        }
        
        if (!empty($data)) {
            DB::table('utilisateurs')
                ->where('id', $user->id)
                ->update($data);
        }

        return redirect()->route('dashboard.parent.profil')
            ->with('success', 'Votre profil a été mis à jour avec succès');
    }

    /**
     * Upload de photo
     */
    private function uploadPhoto($photo): string
    {
        $directory = self::PHOTO_UTILISATEUR_DIR;
        
        if (!Storage::disk('public')->exists($directory)) {
            Storage::disk('public')->makeDirectory($directory);
        }
        
        $extension = $photo->getClientOriginalExtension();
        $filename = 'parent_' . Str::uuid() . '.' . $extension;
        
        return $photo->storeAs($directory, $filename, 'public');
    }

    /**
     * Changer le mot de passe
     */
    public function changePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password_hash)) {
            return redirect()->back()->with('error', 'Mot de passe actuel incorrect');
        }

        DB::table('utilisateurs')
            ->where('id', $user->id)
            ->update(['password_hash' => Hash::make($request->new_password)]);

        return redirect()->back()->with('success', 'Mot de passe modifié avec succès');
    }

    /**
     * Afficher les messages
     */
    public function messages()
    {
        $user = Auth::user();
        $parent = $this->getParentConnecte();

        return view('parent.messages', compact('user', 'parent'));
    }

    /**
     * API: Récupérer les notifications
     */
    public function notifications()
    {
        $user = Auth::user();
        
        $notifications = DB::table('notifications')
            ->where('notifiable_id', $user->id)
            ->where('notifiable_type', 'App\Models\Utilisateur')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get()
            ->map(function($notif) {
                $data = json_decode($notif->data, true);
                return [
                    'id' => $notif->id,
                    'title' => $data['title'] ?? 'Notification',
                    'message' => $data['message'] ?? '',
                    'read_at' => $notif->read_at,
                    'created_at' => Carbon::parse($notif->created_at)->diffForHumans(),
                ];
            });

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }
}