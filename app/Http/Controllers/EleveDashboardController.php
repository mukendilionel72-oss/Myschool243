<?php

namespace App\Http\Controllers;

use App\Models\Absence;
use App\Models\Bulletin;
use App\Models\Cour;
use App\Models\Eleve;
use App\Models\Evenement;
use App\Models\Matiere;
use App\Models\Note;
use App\Models\Paiement;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EleveDashboardController extends Controller
{
    /**
     * Constantes pour les dossiers d'upload
     */
    const PHOTO_UTILISATEUR_DIR = 'utilisateurs/photos/';

    /**
     * Afficher le tableau de bord de l'élève
     */
    public function index()
    {
        // Vérification et récupération de l'élève
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        // Chargement des relations de base
        $eleve->load([
            'personne',
            'classe_actuelle.niveau',
            'classe_actuelle.section',
            'classe_actuelle.option',
            'inscription.annees_scolaire',
            'inscription.etablissement'
        ]);

        // Récupération de l'inscription
        $inscription = $eleve->inscription;

        // Collecte de toutes les données
        $notes = $this->getNotesEleve($eleve->id);
        $absences = $this->getAbsencesEleve($eleve->id);
        $bulletins = $this->getBulletinsEleve($eleve->id);
        $paiements = $this->getPaiementsEleve($eleve->id);
        $emploiDuTemps = $this->getEmploiDuTemps($eleve->classe_actuelle?->id);
        $evenementsAVenir = $this->getEvenementsAVenir($inscription->etablissement_id ?? null);

        // Calcul des statistiques
        $stats = $this->calculerStatistiques($eleve, $notes, $absences, $bulletins, $paiements);
        
        // Données formatées de l'inscription
        $donneesInscription = $this->formaterDonneesInscription($inscription, $eleve);
        
        // Activités récentes
        $activitesRecentes = $this->getActivitesRecentes($notes, $absences, $bulletins, $paiements);

        // Données pour le graphique d'évolution des notes
        $graphiqueNotes = $this->preparerDonneesGraphique($notes);
        $evolutionNotes = $graphiqueNotes['series'];
        $periodesNotes = $graphiqueNotes['categories'];
        $detailsNotes = $graphiqueNotes['details'];

        // Variables supplémentaires
        $dernieresNotes = $notes->take(5);
        $moyenneGenerale = $stats['moyenne_generale'];
        $notesParMatiere = $this->grouperNotesParMatiere($notes);
        $classe = $eleve->classe_actuelle;
        $user = Auth::user();

        return view('Home/Home-page/dasboard-eleves', compact(
            'user',
            'eleve',
            'inscription',
            'donneesInscription',
            'classe',
            'notes',
            'dernieresNotes',
            'moyenneGenerale',
            'notesParMatiere',
            'absences',
            'stats',
            'paiements',
            'bulletins',
            'emploiDuTemps',
            'evenementsAVenir',
            'activitesRecentes',
            'evolutionNotes',
            'periodesNotes',
            'detailsNotes'
        ));
    }

    /**
     * Récupérer l'élève connecté
     */
    private function getEleveConnecte(): ?Eleve
    {
        if (!Auth::check()) {
            return null;
        }
        return Auth::user()->eleve;
    }

    /**
     * Récupérer les notes de l'élève
     */
    private function getNotesEleve(int $eleveId)
    {
        return Note::where('eleve_id', $eleveId)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Récupérer les absences de l'élève
     */
    private function getAbsencesEleve(int $eleveId)
    {
        return Absence::where('eleve_id', $eleveId)
            ->with('cours.matiere')
            ->orderBy('date_absence', 'desc')
            ->get();
    }

    /**
     * Récupérer les bulletins de l'élève (harmonisé avec BulletinsController)
     */
    private function getBulletinsEleve(int $eleveId)
    {
        return Bulletin::where('eleve_id', $eleveId)
            ->with([
                'periode',
                'periode.anneeScolaire',
                'periode.trimestre'
            ])
            ->orderBy('date_edition', 'desc')
            ->get();
    }

    /**
     * Récupérer les paiements de l'élève
     */
    private function getPaiementsEleve(int $eleveId)
    {
        return Paiement::where('eleve_id', $eleveId)
            ->with(['frais', 'devise'])
            ->orderBy('date_paiement', 'desc')
            ->get();
    }

    /**
     * Récupérer l'emploi du temps de la classe
     */
    private function getEmploiDuTemps(?int $classeId)
    {
        if (!$classeId) {
            return collect();
        }

        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $emploi = [];

        $cours = Cour::where('classe_id', $classeId)
            ->where('statut', 'actif')
            ->with(['matiere', 'enseignant'])
            ->orderBy('heure_debut')
            ->get()
            ->groupBy('jour_semaine');

        foreach ($jours as $jour) {
            $emploi[$jour] = $cours[$jour] ?? collect();
        }

        return $emploi;
    }

    /**
     * Afficher l'emploi du temps de l'élève
     */
    public function emploiDuTemps(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        // Récupérer la classe de l'élève
        $classe = $eleve->classe_actuelle;
        
        if (!$classe) {
            return view('Home/Home-page/eleve/horaire-cours', compact('eleve') + [
                'emploiDuTemps' => collect(),
                'classe' => null,
                'stats' => ['total_cours' => 0, 'jours_avec_cours' => 0, 'matieres' => 0],
                'user' => Auth::user(),
                'message' => 'Aucune classe assignée'
            ]);
        }

        // Récupérer les cours de la classe
        $cours = Cour::where('classe_id', $classe->id)
            ->where('statut', 'actif')
            ->with(['matiere', 'enseignant'])
            ->orderBy('heure_debut')
            ->get();

        // Organiser par jour
        $jours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
        $emploiDuTemps = [];

        foreach ($jours as $jour) {
            $emploiDuTemps[$jour] = $cours->where('jour_semaine', $jour)->values();
        }

        // Statistiques
        $stats = [
            'total_cours' => $cours->count(),
            'jours_avec_cours' => collect($emploiDuTemps)->filter(function($cours) {
                return $cours->count() > 0;
            })->count(),
            'matieres' => $cours->pluck('matiere.nom')->unique()->count()
        ];

        $user = Auth::user();

        return view('Home/Home-page/eleve/horaire-cours', compact(
            'emploiDuTemps',
            'eleve',
            'classe',
            'stats',
            'user'
        ));
    }

    /**
     * Calculer la durée d'un cours en heures/minutes
     */
    private function calculerDuree($debut, $fin)
    {
        if (!$debut || !$fin) {
            return '';
        }
        
        $debut = Carbon::parse($debut);
        $fin = Carbon::parse($fin);
        $duree = $debut->diff($fin);
        
        if ($duree->h > 0 && $duree->i > 0) {
            return $duree->h . 'h ' . $duree->i . 'min';
        } elseif ($duree->h > 0) {
            return $duree->h . 'h';
        } elseif ($duree->i > 0) {
            return $duree->i . 'min';
        }
        
        return '';
    }

    /**
     * Récupérer les événements à venir
     */
    private function getEvenementsAVenir(?int $etablissementId)
    {
        if (!$etablissementId) {
            return collect();
        }

        return Evenement::where('etablissement_id', $etablissementId)
            ->where('date_debut', '>=', now())
            ->where(function($q) {
                $q->where('concerne_qui', 'tous')
                  ->orWhere('concerne_qui', 'eleves');
            })
            ->orderBy('date_debut')
            ->limit(5)
            ->get();
    }

    /**
     * Calculer toutes les statistiques
     */
    private function calculerStatistiques($eleve, $notes, $absences, $bulletins, $paiements): array
    {
        $moyenneGenerale = $notes->avg('cote_obtenue') ?? 0;
        
        $totalAbsences = $absences->count();
        $absencesJustifiees = $absences->where('justifiee', true)->count();
        
        $totalPaye = $paiements->sum('montant_paye');
        
        $effectifClasse = Eleve::where('classe_actuelle_id', $eleve->classe_actuelle?->id)
            ->where('statut', 'actif')
            ->count();

        return [
            'total_notes' => $notes->count(),
            'moyenne_generale' => number_format($moyenneGenerale, 2),
            'total_absences' => $totalAbsences,
            'absences_justifiees' => $absencesJustifiees,
            'pourcentage_absences_justifiees' => $totalAbsences > 0 
                ? round(($absencesJustifiees / $totalAbsences) * 100, 1) 
                : 0,
            'total_bulletins' => $bulletins->count(),
            'dernier_bulletin' => $bulletins->first(),
            'total_paiements' => $paiements->count(),
            'total_paye' => number_format($totalPaye, 0, ',', ' '),
            'paiements_complets' => $paiements->where('statut', 'complet')->count(),
            'paiements_en_retard' => $paiements->where('statut', 'en_retard')->count(),
            'effectif_classe' => $effectifClasse,
            'rang_classe' => $this->calculerRangClasse($eleve->id, $eleve->classe_actuelle?->id),
            'progression_annee' => $this->calculerProgressionAnnee($eleve->inscription?->annees_scolaire),
        ];
    }

    /**
     * Calculer le rang de l'élève
     */
    private function calculerRangClasse(int $eleveId, ?int $classeId): ?int
    {
        if (!$classeId) {
            return null;
        }

        $moyennes = Note::whereIn('eleve_id', function($q) use ($classeId) {
                $q->select('id')
                  ->from('eleves')
                  ->where('classe_actuelle_id', $classeId)
                  ->where('statut', 'actif');
            })
            ->select('eleve_id', DB::raw('AVG(cote_obtenue) as moyenne'))
            ->groupBy('eleve_id')
            ->orderByDesc('moyenne')
            ->get()
            ->pluck('moyenne', 'eleve_id')
            ->toArray();

        $rang = array_search($eleveId, array_keys($moyennes));
        return $rang !== false ? $rang + 1 : null;
    }

    /**
     * Calculer la progression dans l'année
     */
    private function calculerProgressionAnnee($anneeScolaire): float
    {
        if (!$anneeScolaire || !$anneeScolaire->date_debut || !$anneeScolaire->date_fin) {
            return 0;
        }

        $debut = Carbon::parse($anneeScolaire->date_debut);
        $fin = Carbon::parse($anneeScolaire->date_fin);
        $totalJours = $debut->diffInDays($fin);
        
        if ($totalJours <= 0) {
            return 0;
        }

        $joursPasses = $debut->diffInDays(now());
        return round(min(($joursPasses / $totalJours) * 100, 100), 1);
    }

    /**
     * Grouper les notes par matière
     */
    private function grouperNotesParMatiere($notes)
    {
        return $notes->groupBy(function($note) {
            return $note->evaluation->matiere->nom ?? 'Sans matière';
        })->map(function($matiereNotes) {
            return [
                'moyenne' => round($matiereNotes->avg('cote_obtenue'), 2),
                'count' => $matiereNotes->count()
            ];
        });
    }

    /**
     * Préparer les données pour le graphique d'évolution des notes
     */
    private function preparerDonneesGraphique($notes)
    {
        if ($notes->isEmpty()) {
            return [
                'series' => [0],
                'categories' => ['Aucune donnée'],
                'details' => collect([])
            ];
        }

        // Grouper les notes par semestre/période
        $notesParPeriode = $notes->groupBy(function($note) {
            $semestre = $note->evaluation->semestre ?? '1';
            $periode = $note->evaluation->periode ?? '1';
            return "S{$semestre}P{$periode}";
        })->map(function($groupe, $key) {
            // Extraire les infos de période
            preg_match('/S(\d+)P(\d+)/', $key, $matches);
            $semestre = $matches[1] ?? '1';
            $periode = $matches[2] ?? '1';
            
            // Déterminer le libellé
            $libelle = "Semestre {$semestre}";
            if ($periode == '1' || $periode == '2') {
                $libelle .= " - Période {$periode}";
            } elseif ($periode == 'exam') {
                $libelle .= " - Examen";
            }
            
            return [
                'periode' => $libelle,
                'moyenne' => round($groupe->avg('cote_obtenue'), 2),
                'nombre' => $groupe->count(),
                'semestre' => (int)$semestre,
                'periode_num' => $periode
            ];
        })->sortBy(function($item) {
            return ($item['semestre'] * 10) + (is_numeric($item['periode_num']) ? (int)$item['periode_num'] : 0);
        })->values();

        // Si pas assez de données, grouper par mois
        if ($notesParPeriode->count() < 2) {
            return $this->preparerDonneesGraphiqueParMois($notes);
        }

        return [
            'series' => $notesParPeriode->pluck('moyenne')->toArray(),
            'categories' => $notesParPeriode->pluck('periode')->toArray(),
            'details' => $notesParPeriode
        ];
    }

    /**
     * Préparer les données du graphique par mois
     */
    private function preparerDonneesGraphiqueParMois($notes)
    {
        if ($notes->isEmpty()) {
            return [
                'series' => [0],
                'categories' => ['Aucune donnée'],
                'details' => collect([])
            ];
        }

        $notesParMois = $notes->groupBy(function($note) {
            return Carbon::parse($note->evaluation->date_evaluation)->format('m/Y');
        })->map(function($groupe, $mois) {
            return [
                'periode' => $mois,
                'moyenne' => round($groupe->avg('cote_obtenue'), 2),
                'nombre' => $groupe->count()
            ];
        })->sortBy(function($item) {
            return Carbon::createFromFormat('m/Y', $item['periode'])->timestamp;
        })->values();

        return [
            'series' => $notesParMois->pluck('moyenne')->toArray(),
            'categories' => $notesParMois->pluck('periode')->toArray(),
            'details' => $notesParMois
        ];
    }

    /**
     * Formater les données de l'inscription
     */
    private function formaterDonneesInscription($inscription, $eleve): array
    {
        return [
            'nom_complet' => $inscription->nom_complet_eleve ?? $eleve->personne->nom_complet,
            'date_naissance' => $inscription->date_naissance_eleve ?? null,
            'lieu_naissance' => $inscription->lieu_naissance_eleve ?? null,
            'sexe' => $inscription->sexe_eleve ?? null,
            'nationalite' => $inscription->nationalite_eleve ?? 'Congolaise',
            'adresse' => $inscription->adresse_eleve ?? null,
            'telephone_urgence' => $inscription->telephone_urgence ?? $eleve->tel_urgence,
            'ecole_provenance' => $inscription->ecole_provenance ?? null,
            'classe_provenance' => $inscription->classe_provenance ?? null,
            'pourcentage_provenance' => $inscription->pourcentage_provenance ?? null,
            'informations_sante' => $inscription->informations_sante ?? null,
            'informations_alimentation' => $inscription->informations_alimentation ?? null,
            'langue_parlee' => $inscription->langue_parlee ?? null,
            'religion' => $inscription->religion ?? null,
            'transport' => $inscription->transport ?? null,
            'photo' => $inscription->photo_path_eleve ?? $eleve->personne->photo_url,
            'statut_inscription' => $inscription->statut_inscription ?? null,
            'date_inscription' => $inscription->created_at ?? $eleve->date_inscription,
        ];
    }

    /**
     * Générer le fil d'activités récentes
     */
    private function getActivitesRecentes($notes, $absences, $bulletins, $paiements)
    {
        $activites = collect();

        // Notes récentes
        foreach ($notes->take(5) as $note) {
            $activites->push([
                'type' => 'note',
                'titre' => 'Nouvelle note',
                'description' => "Note en {$note->evaluation->matiere->nom}: {$note->cote_obtenue}/{$note->evaluation->note_max}",
                'date' => $note->created_at,
                'icone' => 'feather-bar-chart-2',
                'couleur' => 'success'
            ]);
        }

        // Absences récentes
        foreach ($absences->take(3) as $absence) {
            $activites->push([
                'type' => 'absence',
                'titre' => $absence->justifiee ? 'Absence justifiée' : 'Absence',
                'description' => "Le " . Carbon::parse($absence->date_absence)->format('d/m/Y'),
                'date' => $absence->created_at,
                'icone' => 'feather-calendar',
                'couleur' => $absence->justifiee ? 'warning' : 'danger'
            ]);
        }

        // Bulletins récents
        foreach ($bulletins->take(2) as $bulletin) {
            $activites->push([
                'type' => 'bulletin',
                'titre' => 'Bulletin disponible',
                'description' => "Période: {$bulletin->periode->periode} - {$bulletin->pourcentage}%",
                'date' => $bulletin->date_edition,
                'icone' => 'feather-file-text',
                'couleur' => 'primary'
            ]);
        }

        // Paiements récents
        foreach ($paiements->take(3) as $paiement) {
            $activites->push([
                'type' => 'paiement',
                'titre' => 'Paiement enregistré',
                'description' => "{$paiement->montant_paye} {$paiement->devise->code}",
                'date' => $paiement->date_paiement,
                'icone' => 'feather-dollar-sign',
                'couleur' => 'info'
            ]);
        }

        return $activites->sortByDesc('date')->take(10);
    }

    // ============================================================
    // GESTION DU PROFIL UTILISATEUR (AVEC PHOTO)
    // ============================================================

    /**
     * Afficher le formulaire de modification du profil
     */
    public function editProfil()
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $user = Auth::user();
        
        return view('Home/Home-page/eleve-profil-edit', compact('eleve', 'user'));
    }

    /**
     * Mettre à jour le profil de l'utilisateur
     */
    public function updateProfil(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $user = Auth::user();

        $request->validate([
            'email' => 'nullable|email|unique:utilisateurs,email,' . $user->id,
            'telephone' => 'nullable|string|max:20',
            'photo_utilisateur' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        // ============================================
        // REQUÊTE BRUTE - 100% INFAILLIBLE
        // ============================================
        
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
            $data['photo_utilisateur'] = $this->uploadPhotoUtilisateur($request->file('photo_utilisateur'));
        }
        
        if (!empty($data)) {
            // ✅ SOLUTION ULTIME - REQUÊTE SQL DIRECTE
            DB::table('utilisateurs')
                ->where('id', $user->id)
                ->update($data);
            
            // Mettre à jour l'objet $user manuellement
            foreach ($data as $key => $value) {
                $user->{$key} = $value;
            }
            
            Log::info('✅ Profil utilisateur mis à jour', ['user_id' => $user->id]);
        }

        return redirect()->route('dashboard.eleve.profil')
            ->with('success', 'Votre profil a été mis à jour avec succès');
    }
    
    /**
     * Upload la photo de l'utilisateur
     */
    private function uploadPhotoUtilisateur($photo): string
    {
        try {
            $directory = self::PHOTO_UTILISATEUR_DIR;
            
            if (!Storage::disk('public')->exists($directory)) {
                Storage::disk('public')->makeDirectory($directory);
                Log::info('Dossier photo utilisateur créé : ' . $directory);
            }
            
            $extension = $photo->getClientOriginalExtension();
            $filename = 'user_' . Str::uuid() . '.' . $extension;
            
            $path = $photo->storeAs($directory, $filename, 'public');
            
            Log::info('Photo utilisateur enregistrée avec succès', [
                'path' => $path,
                'size' => $photo->getSize(),
                'mime_type' => $photo->getMimeType()
            ]);
            
            return $path;
            
        } catch (\Exception $e) {
            Log::error('Erreur upload photo utilisateur', [
                'error' => $e->getMessage(),
                'original_name' => $photo->getClientOriginalName()
            ]);
            
            throw new \Exception('Erreur lors de l\'upload de la photo: ' . $e->getMessage());
        }
    }

    // ============================================================
    // NOTES
    // ============================================================

    /**
     * Afficher les notes détaillées
     */
    public function notes(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $sortBy = $request->input('sort_by', 'date');
        $sortDir = $request->input('sort_dir', 'desc');

        $notes = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->paginate(20);

        $notesParMatiere = $this->grouperNotesParMatiere($notes);
        
        $stats = [
            'moyenne_generale' => number_format($notes->avg('cote_obtenue') ?? 0, 2),
            'total_notes' => $notes->total(),
            'rang_classe' => $this->calculerRangClasse($eleve->id, $eleve->classe_actuelle?->id)
        ];
        
        $graphiqueNotes = $this->preparerDonneesGraphique($notes);
        $evolutionNotes = $graphiqueNotes['series'];
        $periodesNotes = $graphiqueNotes['categories'];
        
        $user = Auth::user();

        return view('Home/Home-page/eleve/me-notes', compact(
            'notes', 
            'eleve', 
            'notesParMatiere',
            'stats',
            'evolutionNotes',
            'periodesNotes',
            'user',
            'sortBy',
            'sortDir'
        ));
    }

    /**
     * Afficher les détails d'une note
     */
    public function noteDetails($id)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $note = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->findOrFail($id);

        $user = Auth::user();

        return view('Home/Home-page/eleve-note-details', compact('note', 'user'));
    }

    /**
     * Afficher les notes d'une matière spécifique
     */
    public function notesParMatiere(Request $request, $matiereId)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $matiere = Matiere::findOrFail($matiereId);

        $notes = Note::where('eleve_id', $eleve->id)
            ->whereHas('evaluation', function($q) use ($matiereId) {
                $q->where('matiere_id', $matiereId);
            })
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->paginate(20);

        $stats = [
            'moyenne' => $notes->avg('cote_obtenue') ?? 0,
            'meilleure' => $notes->max('cote_obtenue') ?? 0,
            'moins_bonne' => $notes->min('cote_obtenue') ?? 0,
            'total_notes' => $notes->total(),
            'evolution' => $this->calculerEvolutionMatiere($notes)
        ];

        $graphiqueNotes = $this->preparerDonneesGraphique($notes);
        $evolutionNotes = $graphiqueNotes['series'];
        $periodesNotes = $graphiqueNotes['categories'];

        $user = Auth::user();

        return view('Home/Home-page/eleve/Note-par-matiere', compact(
            'matiere',
            'notes',
            'stats',
            'evolutionNotes',
            'periodesNotes',
            'eleve',
            'user'
        ));
    }

    /**
     * Afficher les notes par période
     */
    public function notesParPeriode($periode)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        preg_match('/S(\d+)P(\d+)/', $periode, $matches);
        $semestre = $matches[1] ?? '1';
        $periodeNum = $matches[2] ?? '1';

        $libellePeriode = "Semestre {$semestre}";
        if ($periodeNum == '1' || $periodeNum == '2') {
            $libellePeriode .= " - Période {$periodeNum}";
        } elseif ($periodeNum == 'exam') {
            $libellePeriode .= " - Examen";
        }

        $notes = Note::where('eleve_id', $eleve->id)
            ->whereHas('evaluation', function($q) use ($semestre, $periodeNum) {
                $q->where('semestre', $semestre)
                  ->where('periode', $periodeNum);
            })
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->paginate(20);

        $stats = [
            'moyenne' => $notes->avg('cote_obtenue') ?? 0,
            'total' => $notes->total(),
            'meilleure' => $notes->max('cote_obtenue') ?? 0,
            'moins_bonne' => $notes->min('cote_obtenue') ?? 0,
            'matieres' => $notes->groupBy('evaluation.matiere.nom')->count()
        ];

        $graphiqueNotes = $this->preparerDonneesGraphique($notes);
        $evolutionNotes = $graphiqueNotes['series'];
        $periodesNotes = $graphiqueNotes['categories'];

        $user = Auth::user();

        return view('Home/Home-page/eleve/notes-par-periode', compact(
            'notes',
            'eleve',
            'stats',
            'libellePeriode',
            'periode',
            'semestre',
            'periodeNum',
            'evolutionNotes',
            'periodesNotes',
            'user'
        ));
    }

    // ============================================================
    // ABSENCES
    // ============================================================

    /**
     * Afficher les absences détaillées
     */
    public function absences(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $absences = Absence::where('eleve_id', $eleve->id)
            ->with('cours.matiere')
            ->orderBy('date_absence', 'desc')
            ->paginate(20);

        $stats = [
            'total' => $absences->total(),
            'justifiees' => $absences->where('justifiee', true)->count(),
            'non_justifiees' => $absences->where('justifiee', false)->count(),
            'mois_en_cours' => Absence::where('eleve_id', $eleve->id)
                ->whereMonth('date_absence', now()->month)
                ->whereYear('date_absence', now()->year)
                ->count(),
            'moyenne_mensuelle' => $this->calculerMoyenneMensuelle($eleve->id)
        ];

        $absencesParMois = $this->getAbsencesParMois($eleve->id);
        $moisLabels = array_keys($absencesParMois);
        $absencesData = array_values($absencesParMois);

        $user = Auth::user();

        return view('Home/Home-page/eleve/eleve-absences', compact(
            'absences', 
            'eleve', 
            'stats',
            'absencesParMois',
            'moisLabels',
            'absencesData',
            'user'
        ));
    }

    // ============================================================
    // BULLETINS (HARMONISÉ AVEC BULLETINSCONTROLLER)
    // ============================================================

    /**
     * Afficher les bulletins de l'élève
     */
    public function bulletins(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        // ✅ UTILISER LES MÊMES RELATIONS QUE BULLETINSCONTROLLER
        $bulletins = Bulletin::where('eleve_id', $eleve->id)
            ->with([
                'periode',
                'periode.anneeScolaire',
                'periode.trimestre'
            ])
            ->orderBy('date_edition', 'desc')
            ->paginate(10);

        // Statistiques des bulletins
        $statsBulletins = [
            'total' => $bulletins->total(),
            'valides' => Bulletin::where('eleve_id', $eleve->id)
                ->where('statut', 'valide')
                ->count(),
            'moyenne_generale' => $bulletins->avg('pourcentage') ?? 0,
            'meilleur' => $bulletins->max('pourcentage') ?? 0,
        ];

        $user = Auth::user();

        return view('Home/Home-page/eleve/eleve-bulletins', compact(
            'bulletins', 
            'eleve', 
            'statsBulletins',
            'user'
        ));
    }

    /**
     * Télécharger un bulletin en PDF (harmonisé avec BulletinsController)
     */
    public function bulletinPDF($id)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $bulletin = Bulletin::where('eleve_id', $eleve->id)
            ->with([
                'eleve.personne',
                'eleve.classe_actuelle.section',
                'eleve.classe_actuelle.option',
                'periode',
                'periode.anneeScolaire',
                'periode.trimestre',
                'etablissement'
            ])
            ->findOrFail($id);

        // Récupérer les notes pour ce bulletin
        $notes = Note::with(['evaluation.matiere', 'evaluation.typeEvaluation'])
            ->where('eleve_id', $eleve->id)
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
     * Exporter tous les bulletins (ZIP ou PDF combiné)
     */
    public function exportAllBulletins()
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $bulletins = Bulletin::where('eleve_id', $eleve->id)
            ->with('periode')
            ->orderBy('date_edition', 'desc')
            ->get();

        // Logique d'export à implémenter
        return redirect()->route('dashboard.eleve.bulletins')
            ->with('info', 'Fonctionnalité d\'export en cours de développement');
    }

    // ============================================================
    // PAIEMENTS
    // ============================================================

    /**
     * Afficher les paiements
     */
    public function paiements()
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $paiements = Paiement::where('eleve_id', $eleve->id)
            ->with(['frais', 'devise'])
            ->orderBy('date_paiement', 'desc')
            ->paginate(20);

        $totalPaye = $paiements->sum('montant_paye');
        $user = Auth::user();

        return view('Home/Home-page/eleve/eleve-paiements', compact('paiements', 'eleve', 'totalPaye', 'user'));
    }

    // ============================================================
    // PROFIL
    // ============================================================

    /**
     * Afficher le profil complet
     */
    public function profil()
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $eleve->load([
            'personne',
            'classe_actuelle.niveau',
            'classe_actuelle.section',
            'classe_actuelle.option',
            'inscription.annees_scolaire',
            'inscription.etablissement'
        ]);
        
        $inscription = $eleve->inscription;
        $user = Auth::user();
        $stats = $this->calculerStatistiques($eleve, 
            $this->getNotesEleve($eleve->id),
            $this->getAbsencesEleve($eleve->id),
            $this->getBulletinsEleve($eleve->id),
            $this->getPaiementsEleve($eleve->id)
        );

        return view('Home/Home-page/eleve/profil', compact('eleve', 'inscription', 'stats', 'user'));
    }

    // ============================================================
    // RELEVÉ DE NOTES
    // ============================================================

    /**
     * Afficher le relevé de notes de l'élève
     */
    public function releveNotes(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $classe = $eleve->classe_actuelle;

        $notes = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('created_at', 'desc')
            ->get();

        $releveParMatiere = $notes->groupBy(function($note) {
            return $note->evaluation->matiere->id ?? 'sans_matiere';
        })->map(function($matiereNotes) {
            $premiereNote = $matiereNotes->first();
            $matiere = $premiereNote->evaluation->matiere ?? null;
            
            return [
                'matiere' => $matiere,
                'matiere_nom' => $matiere->nom ?? 'Sans matière',
                'matiere_code' => $matiere->code ?? '',
                'notes' => $matiereNotes,
                'moyenne' => round($matiereNotes->avg('cote_obtenue'), 2),
                'coefficient' => $matiere->coefficient ?? 1,
                'total_points' => round($matiereNotes->sum('cote_obtenue'), 2),
                'nombre_evaluations' => $matiereNotes->count(),
                'meilleure' => $matiereNotes->max('cote_obtenue'),
                'moins_bonne' => $matiereNotes->min('cote_obtenue')
            ];
        })->sortBy('matiere_nom');

        $stats = [
            'total_notes' => $notes->count(),
            'moyenne_generale' => round($notes->avg('cote_obtenue') ?? 0, 2),
            'meilleure_note' => $notes->max('cote_obtenue') ?? 0,
            'moins_bonne_note' => $notes->min('cote_obtenue') ?? 0,
            'nb_matieres' => $releveParMatiere->count(),
            'total_coefficients' => $releveParMatiere->sum('coefficient'),
            'moyenne_ponderee' => $this->calculerMoyennePonderee($releveParMatiere)
        ];

        $graphiqueData = $this->preparerDonneesGraphiqueReleve($releveParMatiere);
        
        $user = Auth::user();

        return view('Home/Home-page/eleve/eleve-releve-notes', compact(
            'eleve',
            'classe',
            'releveParMatiere',
            'notes',
            'stats',
            'graphiqueData',
            'user'
        ));
    }

    /**
     * Générer le relevé de notes au format PDF
     */
    public function releveNotesPDF(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $classe = $eleve->classe_actuelle;
        
        $notes = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->get();

        $releveParMatiere = $notes->groupBy(function($note) {
            return $note->evaluation->matiere->id ?? 'sans_matiere';
        })->map(function($matiereNotes) {
            $premiereNote = $matiereNotes->first();
            $matiere = $premiereNote->evaluation->matiere ?? null;
            
            return [
                'matiere_nom' => $matiere->nom ?? 'Sans matière',
                'matiere_code' => $matiere->code ?? '',
                'notes' => $matiereNotes,
                'moyenne' => round($matiereNotes->avg('cote_obtenue'), 2),
                'coefficient' => $matiere->coefficient ?? 1,
            ];
        })->sortBy('matiere_nom');

        $stats = [
            'moyenne_generale' => round($notes->avg('cote_obtenue') ?? 0, 2),
            'total_notes' => $notes->count(),
            'nb_matieres' => $releveParMatiere->count(),
        ];

        $user = Auth::user();
        $inscription = $eleve->inscription;
        $etablissement = $inscription->etablissement ?? null;

        $pdf = Pdf::loadView('pdf.releve-notes', compact(
            'eleve',
            'classe',
            'releveParMatiere',
            'notes',
            'stats',
            'user',
            'inscription',
            'etablissement'
        ));

        return $pdf->download('releve-notes-' . $eleve->matricule . '-' . date('Y-m-d') . '.pdf');
    }

    /**
     * Exporter le relevé de notes (CSV/Excel)
     */
    public function exportReleveNotes(Request $request)
    {
        $eleve = $this->getEleveConnecte();
        if (!$eleve) {
            return redirect()->route('accueil.index')->with('error', 'Aucun élève associé à ce compte');
        }

        $notes = Note::where('eleve_id', $eleve->id)
            ->with(['evaluation.matiere', 'evaluation.type_evaluation'])
            ->orderBy('evaluation.date_evaluation', 'desc')
            ->get();

        $filename = 'releve-notes-' . $eleve->matricule . '-' . date('Y-m-d') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $handle = fopen('php://temp', 'w+');
        fputcsv($handle, ['Matière', 'Évaluation', 'Type', 'Date', 'Note', 'Note Max', 'Pourcentage', 'Mention', 'Coefficient']);

        foreach ($notes as $note) {
            $pourcentage = round(($note->cote_obtenue / $note->evaluation->note_max) * 100, 1);
            
            fputcsv($handle, [
                $note->evaluation->matiere->nom ?? 'N/A',
                $note->evaluation->titre ?? 'Évaluation',
                $note->evaluation->type_evaluation->nom ?? 'N/A',
                $note->evaluation->date_evaluation ? Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y') : '',
                $note->cote_obtenue,
                $note->evaluation->note_max,
                $pourcentage . '%',
                $note->mention ?? '',
                $note->evaluation->matiere->coefficient ?? 1,
            ]);
        }

        fputcsv($handle, []);
        fputcsv($handle, ['STATISTIQUES']);
        fputcsv($handle, ['Moyenne générale', round($notes->avg('cote_obtenue') ?? 0, 2) . '/20']);
        fputcsv($handle, ['Total notes', $notes->count()]);

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content, 200, $headers);
    }

    // ============================================================
    // MÉTHODES PRIVÉES UTILITAIRES
    // ============================================================

    private function calculerEvolutionMatiere($notes)
    {
        if ($notes->count() < 2) {
            return 0;
        }

        $premiere = $notes->last()->cote_obtenue ?? 0;
        $derniere = $notes->first()->cote_obtenue ?? 0;
        
        if ($premiere == 0) return 0;
        
        return round((($derniere - $premiere) / $premiere) * 100, 1);
    }

    private function calculerMoyenneMensuelle($eleveId)
    {
        $totalAbsences = Absence::where('eleve_id', $eleveId)->count();
        $premiereAbsence = Absence::where('eleve_id', $eleveId)->orderBy('date_absence', 'asc')->first();
        
        if (!$premiereAbsence) {
            return 0;
        }
        
        $moisEcoules = Carbon::parse($premiereAbsence->date_absence)->diffInMonths(now()) + 1;
        
        return $moisEcoules > 0 ? round($totalAbsences / $moisEcoules, 1) : 0;
    }

    private function getAbsencesParMois($eleveId)
    {
        $absences = Absence::where('eleve_id', $eleveId)
            ->select(DB::raw('DATE_FORMAT(date_absence, "%m/%Y") as mois'), DB::raw('count(*) as total'))
            ->groupBy('mois')
            ->orderBy('mois', 'asc')
            ->get()
            ->pluck('total', 'mois')
            ->toArray();
        
        return $absences;
    }

    private function calculerMoyennePonderee($releveParMatiere)
    {
        if ($releveParMatiere->isEmpty()) {
            return 0;
        }

        $totalPoints = 0;
        $totalCoefficients = 0;

        foreach ($releveParMatiere as $matiere) {
            $moyenneMatiere = $matiere['moyenne'];
            $coefficient = $matiere['coefficient'];
            
            $totalPoints += $moyenneMatiere * $coefficient;
            $totalCoefficients += $coefficient;
        }

        return $totalCoefficients > 0 
            ? round($totalPoints / $totalCoefficients, 2) 
            : 0;
    }

    private function preparerDonneesGraphiqueReleve($releveParMatiere)
    {
        $data = [];
        
        foreach ($releveParMatiere as $matiereData) {
            $data[] = [
                'matiere' => $matiereData['matiere_nom'],
                'moyenne' => $matiereData['moyenne'],
                'coefficient' => $matiereData['coefficient']
            ];
        }
        
        return $data;
    }
}