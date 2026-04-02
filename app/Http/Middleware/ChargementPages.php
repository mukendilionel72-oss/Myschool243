<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class ChargementPages
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Récupérer l'établissement de l'utilisateur connecté (si disponible)
        $etablissementId = $this->getEtablissementId();
        
        // Charger les paramètres de l'établissement
        $parametres = $this->chargerParametresEtablissement($etablissementId);
        
        // Charger l'année scolaire en cours
        $anneeScolaire = $this->getAnneeScolaireEnCours($etablissementId);
        
        // Charger les statistiques rapides pour le dashboard
        $statsRapides = $this->getStatsRapides($etablissementId, $anneeScolaire?->id);
        
        // Charger les notifications non lues
        $notificationsNonLues = $this->getNotificationsNonLues();
        
        // Stocker dans la session pour un accès global
        Session::put('etablissement', $parametres);
        Session::put('annee_scolaire_en_cours', $anneeScolaire);
        Session::put('stats_rapides', $statsRapides);
        Session::put('notifications_non_lues', $notificationsNonLues);
        
        // Partager avec toutes les vues
        view()->share('etablissement', $parametres);
        view()->share('anneeScolaireEnCours', $anneeScolaire);
        view()->share('statsRapides', $statsRapides);
        view()->share('notificationsNonLues', $notificationsNonLues);
        
        // Partager spécifiquement les couleurs dynamiques
        view()->share('dynamicColor', $parametres['couleur_principale'] ?? '#3498db');
        view()->share('dynamicSecondaryColor', $parametres['couleur_secondaire'] ?? '#2ecc71');
        
        return $next($request);
    }
    
    /**
     * Récupère l'ID de l'établissement de l'utilisateur connecté
     */
    private function getEtablissementId(): ?int
    {
        /** @var \App\Models\Utilisateur|null $user */
        $user = Auth::user(); // ✅ CORRIGÉ : Auth::user() au lieu de Auth::id()
        
        if (!$user) {
            return null;
        }
        
        // Récupérer l'établissement depuis la relation de l'utilisateur
        if (property_exists($user, 'etablissement_id') && $user->etablissement_id) {
            return (int) $user->etablissement_id;
        }
        
        // Si l'utilisateur est lié à une personne qui a un établissement
        if ($user->personne_id) {
            $personne = DB::table('personnes')->find($user->personne_id);
            if ($personne && property_exists($personne, 'etablissement_id')) {
                return (int) $personne->etablissement_id;
            }
        }
        
        return (int) session('etablissement_id', 1); // Valeur par défaut
    }
    
    /**
     * Charge les paramètres de l'établissement
     */
    private function chargerParametresEtablissement(?int $etablissementId): array
    {
        if (!$etablissementId) {
            return $this->getParametresParDefaut();
        }
        
        $etablissement = DB::table('etablissements')
            ->where('id', $etablissementId)
            ->where('active', 1)
            ->first();
        
        if (!$etablissement) {
            return $this->getParametresParDefaut();
        }
        
        // Récupérer la devise de base
        $devise = DB::table('devises')
            ->where('id', $etablissement->devise_base_id ?? 1)
            ->first();
        
        return [
            'id' => (int) $etablissement->id,
            'nom' => $etablissement->nom ?? '',
            'sigle' => $etablissement->sigle ?? '',
            'type' => $etablissement->type ?? 'prive',
            'adresse' => $etablissement->adresse ?? '',
            'commune' => $etablissement->commune ?? '',
            'quartier' => $etablissement->quartier ?? '',
            'telephone' => $etablissement->telephone ?? '',
            'email' => $etablissement->email ?? '',
            'directeur_id' => $etablissement->directeur_id ?? null,
            'date_creation' => $etablissement->date_creation_etablissement ?? null,
            'numero_agrement' => $etablissement->numero_agrement ?? '',
            'devise_base' => $devise?->code ?? 'CDF',
            'devise_symbole' => $devise?->symbole ?? 'FC',
            'logo_url' => $etablissement->logo_url ?? null,
            'couleur_principale' => '#3498db', // À ajouter dans votre table etablissements si besoin
            'couleur_secondaire' => '#2ecc71', // À ajouter dans votre table etablissements si besoin
            'active' => (bool) ($etablissement->active ?? true),
        ];
    }
    
    /**
     * Récupère l'année scolaire en cours
     */
    private function getAnneeScolaireEnCours(?int $etablissementId): ?object
    {
        if (!$etablissementId) {
            return null;
        }
        
        return DB::table('annees_scolaires')
            ->where('etablissement_id', $etablissementId)
            ->where('statut', 'en_cours')
            ->first();
    }
    
    /**
     * Calcule les statistiques rapides pour le dashboard
     */
    private function getStatsRapides(?int $etablissementId, ?int $anneeScolaireId): array
    {
        if (!$etablissementId || !$anneeScolaireId) {
            return [
                'total_eleves' => 0,
                'total_enseignants' => 0,
                'total_classes' => 0,
                'total_inscriptions_attente' => 0,
                'paiements_en_retard' => 0,
                'absences_aujourdhui' => 0,
            ];
        }
        
        // Total élèves actifs
        $totalEleves = DB::table('eleves')
            ->join('inscriptions', 'eleves.inscription_id', '=', 'inscriptions.id')
            ->where('inscriptions.etablissement_id', $etablissementId)
            ->where('inscriptions.annee_scolaire_id', $anneeScolaireId)
            ->where('eleves.statut', 'actif')
            ->count();
        
        // Total enseignants actifs
        $totalEnseignants = DB::table('enseignants')
            ->where('etablissement_id', $etablissementId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->where('statut', 'actif')
            ->count();
        
        // Total classes actives
        $totalClasses = DB::table('classes')
            ->where('etablissement_id', $etablissementId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->where('active', 1)
            ->count();
        
        // Inscriptions en attente
        $inscriptionsAttente = DB::table('inscriptions')
            ->where('etablissement_id', $etablissementId)
            ->where('annee_scolaire_id', $anneeScolaireId)
            ->whereIn('statut_inscription', ['nouvelle', 'en_traitement'])
            ->count();
        
        // Paiements en retard
        $paiementsRetard = DB::table('paiements')
            ->join('eleves', 'paiements.eleve_id', '=', 'eleves.id')
            ->join('inscriptions', 'eleves.inscription_id', '=', 'inscriptions.id')
            ->where('inscriptions.etablissement_id', $etablissementId)
            ->where('inscriptions.annee_scolaire_id', $anneeScolaireId)
            ->where('paiements.statut', 'en_retard')
            ->count();
        
        // Absences aujourd'hui
        $absencesAujourdhui = DB::table('absences')
            ->join('eleves', 'absences.eleve_id', '=', 'eleves.id')
            ->join('inscriptions', 'eleves.inscription_id', '=', 'inscriptions.id')
            ->where('inscriptions.etablissement_id', $etablissementId)
            ->where('inscriptions.annee_scolaire_id', $anneeScolaireId)
            ->where('absences.date_absence', now()->toDateString())
            ->count();
        
        return [
            'total_eleves' => $totalEleves,
            'total_enseignants' => $totalEnseignants,
            'total_classes' => $totalClasses,
            'total_inscriptions_attente' => $inscriptionsAttente,
            'paiements_en_retard' => $paiementsRetard,
            'absences_aujourdhui' => $absencesAujourdhui,
        ];
    }
    
    /**
     * Récupère les notifications non lues
     */
    private function getNotificationsNonLues(): int
    {
        /** @var \App\Models\Utilisateur|null $user */
        $user = Auth::user(); // ✅ CORRIGÉ : Auth::user() au lieu de Auth::id()
        
        if (!$user) {
            return 0;
        }
        
        // Pour la direction - messages non lus
        if ($user->role_id == 1) { // Admin/Direction
            return (int) DB::table('messages_direction')
                ->where('lu_par_direction', 0)
                ->where('statut', 'nouveau')
                ->count();
        }
        
        // Pour les enseignants - communications non lues
        if ($user->enseignant_id) {
            return (int) DB::table('communications')
                ->where('destinataire_type', 'enseignants')
                ->where('statut', 'envoye')
                ->count();
        }
        
        // Pour les parents/élèves - accusés de réception non lus
        if ($user->parent_id || $user->eleve_id) {
            $type = $user->parent_id ? 'parent' : 'eleve';
            $id = $user->parent_id ?? $user->eleve_id;
            
            return (int) DB::table('accuses_reception')
                ->where('destinataire_id', $id)
                ->where('destinataire_type', $type)
                ->where('lu', 0)
                ->count();
        }
        
        return 0;
    }
    
    /**
     * Retourne les paramètres par défaut si aucun établissement trouvé
     */
    private function getParametresParDefaut(): array
    {
        return [
            'id' => 1,
            'nom' => 'Établissement Scolaire',
            'sigle' => 'ES',
            'type' => 'prive',
            'adresse' => 'Kinshasa, RDC',
            'commune' => 'Commune',
            'quartier' => 'Quartier',
            'telephone' => '+243 81 12 34 567',
            'email' => 'contact@ecole.cd',
            'directeur_id' => null,
            'date_creation' => null,
            'numero_agrement' => '',
            'devise_base' => 'CDF',
            'devise_symbole' => 'FC',
            'logo_url' => null,
            'couleur_principale' => '#3498db',
            'couleur_secondaire' => '#2ecc71',
            'active' => true,
        ];
    }
}