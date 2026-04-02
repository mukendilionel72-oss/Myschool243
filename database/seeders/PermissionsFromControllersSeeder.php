<?php
// database/seeders/PermissionsFromControllersSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PermissionsFromControllersSeeder extends Seeder
{
    /**
     * Nettoie un nom de permission pour le rendre plus lisible
     * 
     * @param string $name
     * @return string
     */
    private function cleanPermissionName(string $name): string
    {
        // Remplacer les underscores par des tirets pour la lisibilité
        $name = str_replace('_', '-', $name);
        
        // Remplacer les tirets multiples par un seul
        $name = preg_replace('/-+/', '-', $name);
        
        // Supprimer les tirets en début et fin
        $name = trim($name, '-');
        
        // Mettre en minuscules
        $name = strtolower($name);
        
        return $name;
    }
    
    /**
     * Vérifie si une permission existe déjà (avec ou sans underscores)
     * 
     * @param string $originalName
     * @param string $guardName
     * @return bool
     */
    private function permissionExists(string $originalName, string $guardName): bool
    {
        // Vérifier avec le nom original
        $exists = DB::table('permissions')
            ->where('name', $originalName)
            ->where('guard_name', $guardName)
            ->exists();
        
        if ($exists) {
            return true;
        }
        
        // Vérifier avec le nom nettoyé (sans underscores)
        $cleanedName = $this->cleanPermissionName($originalName);
        if ($cleanedName !== $originalName) {
            $exists = DB::table('permissions')
                ->where('name', $cleanedName)
                ->where('guard_name', $guardName)
                ->exists();
                
            if ($exists) {
                $this->command->warn("⚠️ Permission '{$originalName}' existe déjà sous le nom '{$cleanedName}'");
                return true;
            }
        }
        
        return false;
    }
    
    /**
     * Nettoie la liste des permissions avant insertion
     * 
     * @param array $permissions
     * @return array
     */
    private function cleanPermissionsList(array $permissions): array
    {
        $cleaned = [];
        $seen = [];
        
        foreach ($permissions as $permission) {
            $originalName = $permission['name'];
            $guardName = $permission['guard_name'];
            
            // Nettoyer le nom
            $cleanedName = $this->cleanPermissionName($originalName);
            
            // Éviter les doublons dans la liste
            $key = $cleanedName . '|' . $guardName;
            if (isset($seen[$key])) {
                $this->command->warn("⚠️ Permission dupliquée ignorée: '{$originalName}' -> '{$cleanedName}'");
                continue;
            }
            
            $seen[$key] = true;
            
            $cleaned[] = [
                'name' => $cleanedName,
                'guard_name' => $guardName,
                'original_name' => $originalName // Pour log uniquement
            ];
        }
        
        return $cleaned;
    }
    
    /**
     * Grouper les permissions par module
     * 
     * @param array $permissions
     * @return array
     */
    private function groupPermissionsByModule(array $permissions): array
    {
        $grouped = [];
        
        foreach ($permissions as $permission) {
            $name = $permission['name'];
            $parts = explode('-', $name);
            $module = $parts[0] ?? 'autres';
            
            if (!isset($grouped[$module])) {
                $grouped[$module] = [];
            }
            
            $grouped[$module][] = $permission;
        }
        
        // Trier par module
        ksort($grouped);
        
        return $grouped;
    }

    /**
     * Retourne les descriptions détaillées des permissions
     * 
     * @return array
     */
    private function getPermissionDescriptions(): array
    {
        return [


        
        

            // ==========================================
            // PERMISSIONS POUR LES NIVEAUX SCOLAIRES
            // ==========================================
            'view-niveaux' => 'Permet de consulter la liste des niveaux scolaires et leurs détails',
            'search-niveaux' => 'Permet de rechercher des niveaux scolaires par différents critères',
            'create-niveaux' => 'Permet d\'accéder au formulaire de création d\'un niveau scolaire',
            'store-niveaux' => 'Permet d\'enregistrer un nouveau niveau scolaire dans la base de données',
            'edit-niveaux' => 'Permet d\'accéder au formulaire de modification d\'un niveau scolaire',
            'update-niveaux' => 'Permet de mettre à jour les informations d\'un niveau scolaire',
            'delete-niveaux' => 'Permet de supprimer un niveau scolaire (s\'il n\'est pas utilisé)',

            // ==========================================
            // PERMISSIONS POUR LES SECTIONS
            // ==========================================
            'view-sections' => 'Permet de consulter la liste des sections pédagogiques',
            'search-sections' => 'Permet de rechercher des sections par différents critères',
            'create-sections' => 'Permet d\'accéder au formulaire de création d\'une section',
            'store-sections' => 'Permet d\'enregistrer une nouvelle section dans la base de données',
            'show-sections' => 'Permet de consulter les détails complets d\'une section',
            'edit-sections' => 'Permet d\'accéder au formulaire de modification d\'une section',
            'update-sections' => 'Permet de mettre à jour les informations d\'une section',
            'update-speed-sections' => 'Permet la mise à jour rapide des sections (édition inline)',
            'delete-sections' => 'Permet de supprimer une section (s\'il n\'y a pas d\'options associées)',
            'deactivate-sections' => 'Permet de désactiver temporairement une section',
            'reactivate-sections' => 'Permet de réactiver une section précédemment désactivée',

            // ==========================================
            // PERMISSIONS POUR LES OPTIONS
            // ==========================================
            'view-options' => 'Permet de consulter la liste des options (BIO, MATH, LATIN, etc.)',
            'search-options' => 'Permet de rechercher des options par différents critères',
            'create-options' => 'Permet d\'accéder au formulaire de création d\'une option',
            'store-options' => 'Permet d\'enregistrer une nouvelle option dans la base de données',
            'show-options' => 'Permet de consulter les détails complets d\'une option',
            'edit-options' => 'Permet d\'accéder au formulaire de modification d\'une option',
            'update-options' => 'Permet de mettre à jour les informations d\'une option',
            'update-speed-options' => 'Permet la mise à jour rapide des options (édition inline)',
            'delete-options' => 'Permet de supprimer une option (s\'il n\'y a pas de classes associées)',
            'deactivate-options' => 'Permet de désactiver temporairement une option',
            'reactivate-options' => 'Permet de réactiver une option précédemment désactivée',

            // ==========================================
            // GESTION DES ACCÈS (RÔLES, UTILISATEURS, PERMISSIONS)
            // ==========================================
            'view-roles' => 'Permet de consulter la liste des rôles et leurs détails',
            'create-roles' => 'Permet de créer de nouveaux rôles dans le système',
            'edit-roles' => 'Permet de modifier les informations des rôles existants',
            'delete-roles' => 'Permet de supprimer des rôles (sauf les rôles système protégés)',
            'assign-permissions' => 'Permet d\'assigner des permissions aux rôles et aux utilisateurs',
            
            'view-utilisateurs' => 'Permet de voir la liste complète des utilisateurs du système',
            'create-utilisateurs' => 'Permet d\'ajouter de nouveaux utilisateurs (création de comptes)',
            'edit-utilisateurs' => 'Permet de modifier les informations des utilisateurs existants',
            'delete-utilisateurs' => 'Permet de supprimer des utilisateurs du système',
            
            'view-permissions' => 'Permet de consulter la liste de toutes les permissions disponibles',
            'create-permissions' => 'Permet de créer de nouvelles permissions (utilisation avancée)',
            'edit-permissions' => 'Permet de modifier les permissions existantes',
            'delete-permissions' => 'Permet de supprimer des permissions du système',
            
            // ==========================================
            // GESTION ACCÈS ADMIN (INTERFACE SPÉCIFIQUE)
            // ==========================================
            'view-gestion-acces' => 'Permet d\'accéder à l\'interface de gestion des accès',
            'store-role' => 'Permet d\'enregistrer un nouveau rôle via l\'interface',
            'edit-role' => 'Permet d\'accéder au formulaire de modification d\'un rôle',
            'update-role' => 'Permet de mettre à jour les informations d\'un rôle',
            'destroy-role' => 'Permet de supprimer un rôle depuis l\'interface',
            'store-utilisateur' => 'Permet d\'enregistrer un nouvel utilisateur',
            'edit-utilisateur' => 'Permet d\'accéder au formulaire de modification d\'un utilisateur',
            'update-utilisateur' => 'Permet de mettre à jour les informations d\'un utilisateur',
            'destroy-utilisateur' => 'Permet de supprimer un utilisateur depuis l\'interface',
            'refresh-tab' => 'Permet de rafraîchir un onglet dans l\'interface de gestion',
            
            // ==========================================
            // PROFIL ADMIN
            // ==========================================
            'admin-edit-profil' => 'Permet d\'accéder au formulaire de modification de son propre profil',
            'admin-update-profil' => 'Permet de mettre à jour les informations de son propre profil',
            'admin-delete-photo' => 'Permet de supprimer sa photo de profil',
            
            // ==========================================
            // ABSENCES ÉLÈVES
            // ==========================================
            'view-absences' => 'Permet de consulter la liste des absences des élèves',
            'create-absences' => 'Permet d\'enregistrer de nouvelles absences',
            'edit-absences' => 'Permet de modifier des absences existantes',
            'delete-absences' => 'Permet de supprimer des absences',
            'stats-absences' => 'Permet de consulter les statistiques d\'absence',
            'search-absences' => 'Permet de rechercher des absences par critères',
            'store-multiple-absences' => 'Permet d\'enregistrer plusieurs absences à la fois',
            'justify-absences' => 'Permet de justifier une absence (soumettre un motif)',
            'validate-justification' => 'Permet de valider une justification d\'absence',
            'reject-justification' => 'Permet de rejeter une justification d\'absence',
            'update-speed-absence' => 'Permet la mise à jour rapide des absences',
            'show-absence' => 'Permet de voir les détails d\'une absence',
            'download-justificatif' => 'Permet de télécharger un document justificatif',
            'delete-multiple-absences' => 'Permet de supprimer plusieurs absences à la fois',
            'export-absences' => 'Permet d\'exporter la liste des absences',

            // ==========================================
            // ACCUSÉS RÉCEPTION
            // ==========================================
            'view-accuses' => 'Permet de consulter les accusés de réception',
            'show-accuse' => 'Permet de voir les détails d\'un accusé',
            'mark-read-accuse' => 'Permet de marquer un accusé comme lu',
            'mark-all-read-accuses' => 'Permet de marquer tous les accusés comme lus',
            'stats-accuses' => 'Permet de consulter les statistiques des accusés',
            'view-non-lus-accuses' => 'Permet de voir uniquement les accusés non lus',
            'delete-accuse' => 'Permet de supprimer un accusé',

            // ==========================================
            // ADMIN DASHBOARD
            // ==========================================
            'view-admin-dashboard' => 'Permet d\'accéder au tableau de bord administrateur',

           // ==========================================
            // PERMISSIONS POUR LA GESTION DES ÉTABLISSEMENTS
            // ==========================================
            'view-etablissements' => 'Permet de consulter la liste des établissements scolaires et leurs informations de base',
            'search-etablissements' => 'Permet de rechercher des établissements par nom, code ou localisation',
            'stats-etablissements' => 'Permet de voir les statistiques globales des établissements (nombre total, actifs, inactifs, etc.)',
            'create-etablissements' => 'Permet d\'accéder au formulaire de création d\'un nouvel établissement',
            'store-etablissements' => 'Permet d\'enregistrer un nouvel établissement dans le système',
            'show-etablissements' => 'Permet de voir les détails complets d\'un établissement',
            'details-etablissements' => 'Permet de consulter les informations détaillées d\'un établissement (adresse, contacts, etc.)',
            'edit-etablissements' => 'Permet d\'accéder au formulaire de modification d\'un établissement',
            'update-etablissements' => 'Permet de mettre à jour les informations d\'un établissement',
            'update-speed-etablissements' => 'Permet la mise à jour rapide des informations d\'un établissement',
            'activate-etablissements' => 'Permet d\'activer un établissement (le rendre accessible aux utilisateurs)',
            'deactivate-etablissements' => 'Permet de désactiver temporairement un établissement',
            'mass-activate-etablissements' => 'Permet d\'activer plusieurs établissements en une seule action',
            'mass-deactivate-etablissements' => 'Permet de désactiver plusieurs établissements en une seule action',
            'delete-etablissements' => 'Permet de supprimer définitivement un établissement du système',
            'export-pdf-etablissements' => 'Permet d\'exporter la liste des établissements au format PDF',
            'export-csv-etablissements' => 'Permet d\'exporter la liste des établissements au format CSV',
            'historique-etablissements' => 'Permet de consulter l\'historique des modifications des établissements',
            'search-archive-etablissements' => 'Permet de rechercher dans les établissements archivés',
            'restore-etablissements' => 'Permet de restaurer un établissement précédemment archivé',

            

            // ==========================================
            // BULLETINS
            // ==========================================
            'view-bulletins' => 'Permet de consulter la liste des bulletins scolaires',
            'stats-bulletins' => 'Permet de voir les statistiques des bulletins',
            'search-bulletins' => 'Permet de rechercher des bulletins',
            'create-bulletins' => 'Permet de créer de nouveaux bulletins',
            'generate-bulletins' => 'Permet de générer les bulletins',
            'generate-periode-bulletins' => 'Permet de générer les bulletins pour une période',
            'show-bulletins' => 'Permet de voir les détails d\'un bulletin',
            'edit-bulletins' => 'Permet de modifier un bulletin',
            'update-bulletins' => 'Permet de mettre à jour un bulletin',
            'validate-bulletins' => 'Permet de valider des bulletins',
            'publish-results' => 'Permet de publier les résultats',
            'download-bulletins' => 'Permet de télécharger des bulletins',
            'delete-bulletins' => 'Permet de supprimer des bulletins',
            'delete-multiple-bulletins' => 'Permet de supprimer plusieurs bulletins',
            'export-bulletins' => 'Permet d\'exporter les bulletins',

            // ==========================================
            // CLASSES
            // ==========================================
            'view-classes' => 'Permet de consulter la liste des classes',
            'search-classes' => 'Permet de rechercher des classes',
            'stats-classes' => 'Permet de voir les statistiques des classes',
            'create-classes' => 'Permet de créer une nouvelle classe',
            'create-multiple-classes' => 'Permet de créer plusieurs classes à la fois',
            'edit-multiple-classes' => 'Permet de modifier plusieurs classes',
            'show-classes' => 'Permet de voir les détails d\'une classe',
            'edit-classes' => 'Permet d\'accéder au formulaire de modification',
            'store-classes' => 'Permet d\'enregistrer une classe',
            'store-multiple-classes' => 'Permet d\'enregistrer plusieurs classes',
            'update-multiple-classes' => 'Permet de mettre à jour plusieurs classes',
            'mass-activate-classes' => 'Permet d\'activer plusieurs classes',
            'mass-deactivate-classes' => 'Permet de désactiver plusieurs classes',
            'activate-classes' => 'Permet d\'activer une classe',
            'deactivate-classes' => 'Permet de désactiver une classe',
            'multiple-success-classes' => 'Message de succès pour actions multiples',
            'update-classes' => 'Permet de mettre à jour une classe',
            'update-speed-classes' => 'Permet la mise à jour rapide des classes',
            'delete-classes' => 'Permet de supprimer une classe',
            'duplicate-classes' => 'Permet de dupliquer une classe',
            'export-classes' => 'Permet d\'exporter la liste des classes',
            'historique-classes' => 'Permet de consulter l\'historique des classes',
            'restore-classes' => 'Permet de restaurer une classe archivée',
            'delete-historique-classes' => 'Permet de supprimer l\'historique',
            'historique-stats-classes' => 'Permet de voir les statistiques historiques',
            'transfer-form-classes' => 'Permet d\'accéder au formulaire de transfert',
            'transfer-students' => 'Permet de transférer des élèves entre classes',
            'get-options-with-section' => 'Permet d\'obtenir les options par section',

            // ==========================================
            // COMMUNICATIONS
            // ==========================================
            'view-communications' => 'Permet de consulter les communications',
            'stats-communications' => 'Permet de voir les statistiques des communications',
            'search-communications' => 'Permet de rechercher des communications',
            'create-communications' => 'Permet de créer une communication',
            'store-communications' => 'Permet d\'enregistrer une communication',
            'send-immediate-communication' => 'Permet d\'envoyer une communication immédiate',
            'edit-communications' => 'Permet de modifier une communication',
            'update-communications' => 'Permet de mettre à jour une communication',
            'update-speed-communications' => 'Permet la mise à jour rapide',
            'show-communications' => 'Permet de voir une communication',
            'delete-communications' => 'Permet de supprimer une communication',
            'delete-multiple-communications' => 'Permet de supprimer plusieurs communications',
            'view-accuses-communications' => 'Permet de voir les accusés',
            'export-communications' => 'Permet d\'exporter les communications',

            // ==========================================
            // COURS
            // ==========================================
            'view-cours' => 'Permet de consulter la liste des cours',
            'search-cours' => 'Permet de rechercher des cours',
            'stats-cours' => 'Permet de voir les statistiques des cours',
            'check-conflits-cours' => 'Permet de vérifier les conflits d\'horaires',
            'create-cours' => 'Permet de créer un cours',
            'create-multiple-cours' => 'Permet de créer plusieurs cours',
            'edit-multiple-cours' => 'Permet de modifier plusieurs cours',
            'edit-cours' => 'Permet de modifier un cours',
            'update-cours' => 'Permet de mettre à jour un cours',
            'update-multiple-cours' => 'Permet de mettre à jour plusieurs cours',
            'update-speed-cours' => 'Permet la mise à jour rapide',
            'show-cours' => 'Permet de voir un cours',
            'archive-cours' => 'Permet d\'archiver un cours',
            'reactivate-cours' => 'Permet de réactiver un cours',
            'mass-archive-cours' => 'Permet d\'archiver plusieurs cours',
            'mass-reactivate-cours' => 'Permet de réactiver plusieurs cours',
            'delete-cours' => 'Permet de supprimer un cours',
            'store-multiple-cours' => 'Permet d\'enregistrer plusieurs cours',
            'historique-cours' => 'Permet de consulter l\'historique',
            'duplicate-cours' => 'Permet de dupliquer un cours',
            'export-cours' => 'Permet d\'exporter les cours',
            'multiple-success-cours' => 'Message de succès pour actions multiples',
            'view-emploi-temps-enseignant' => 'Permet de voir l\'emploi du temps d\'un enseignant',
            'view-emploi-temps-classe' => 'Permet de voir l\'emploi du temps d\'une classe',
            'view-calendrier' => 'Permet de voir le calendrier',
            'cancel-cours' => 'Permet d\'annuler un cours',
            'assign-remplacant' => 'Permet d\'assigner un remplaçant',
            'view-cours-remplacement' => 'Permet de voir les cours à remplacer',
            'generate-pdf-horaire' => 'Permet de générer un PDF de l\'horaire',
            'preview-horaire' => 'Permet de prévisualiser l\'horaire',

            // ==========================================
            // DASHBOARD
            // ==========================================
            'view-dashboard' => 'Permet d\'accéder au tableau de bord principal',

            // ==========================================
            // DEVISES
            // ==========================================
            'view-devises' => 'Permet de consulter la liste des devises',
            'search-devises' => 'Permet de rechercher des devises',
            'quick-filter-devises' => 'Permet un filtrage rapide des devises',
            'stats-devises' => 'Permet de voir les statistiques des devises',
            'get-base-devise' => 'Permet d\'obtenir la devise de base',
            'create-devises' => 'Permet de créer une devise',
            'store-devises' => 'Permet d\'enregistrer une devise',
            'show-devises' => 'Permet de voir une devise',
            'details-devises' => 'Permet de voir les détails d\'une devise',
            'edit-devises' => 'Permet de modifier une devise',
            'update-devises' => 'Permet de mettre à jour une devise',
            'update-speed-devises' => 'Permet la mise à jour rapide',
            'update-taux-devises' => 'Permet de mettre à jour le taux de change',
            'activate-devises' => 'Permet d\'activer une devise',
            'deactivate-devises' => 'Permet de désactiver une devise',
            'mass-activate-devises' => 'Permet d\'activer plusieurs devises',
            'mass-deactivate-devises' => 'Permet de désactiver plusieurs devises',
            'delete-devises' => 'Permet de supprimer une devise',
            'export-pdf-devises' => 'Permet d\'exporter les devises en PDF',
            'export-csv-devises' => 'Permet d\'exporter les devises en CSV',
            'historique-taux-devises' => 'Permet de voir l\'historique des taux',
            'historique-devises' => 'Permet de voir l\'historique des devises',
            'generate-default-devises' => 'Permet de générer les devises par défaut',
            'check-consistency-devises' => 'Permet de vérifier la cohérence',
            'get-active-devises' => 'Permet d\'obtenir les devises actives',
            'convert-devises' => 'Permet de convertir un montant entre devises',

            // ==========================================
            // DIRECTIONS
            // ==========================================
            'view-directions' => 'Permet de consulter la liste des directions',
            'create-directions' => 'Permet de créer une direction',
            'store-directions' => 'Permet d\'enregistrer une direction',
            'show-directions' => 'Permet de voir une direction',
            'edit-directions' => 'Permet de modifier une direction',
            'update-directions' => 'Permet de mettre à jour une direction',
            'destroy-directions' => 'Permet de supprimer une direction',
            'activate-directions' => 'Permet d\'activer une direction',
            'deactivate-directions' => 'Permet de désactiver une direction',
            'assign-responsable' => 'Permet d\'assigner un responsable',
            'remove-responsable' => 'Permet de retirer un responsable',
            'statistiques-directions' => 'Permet de voir les statistiques',
            'search-directions' => 'Permet de rechercher des directions',
            'get-liste-directions' => 'Permet d\'obtenir la liste des directions',

            // ==========================================
            // ÉCHANGES DIRECTION
            // ==========================================
            'view-echanges-by-message' => 'Permet de voir les échanges par message',
            'reply-echanges' => 'Permet de répondre à un échange',
            'show-echanges' => 'Permet de voir un échange',
            'mark-read-echanges' => 'Permet de marquer un échange comme lu',
            'delete-echanges' => 'Permet de supprimer un échange',
            'download-piece-jointe-echanges' => 'Permet de télécharger une pièce jointe',

            // ==========================================
            // ÉLÈVES
            // ==========================================
            'search-eleves' => 'Permet de rechercher des élèves',
            'stats-eleves' => 'Permet de voir les statistiques des élèves',
            'create-eleves' => 'Permet de créer un nouvel élève',
            'edit-multiple-eleves' => 'Permet de modifier plusieurs élèves',
            'update-multiple-eleves' => 'Permet de mettre à jour plusieurs élèves',
            'multiple-update-success-eleves' => 'Message de succès pour mise à jour multiple',
            'view-eleves' => 'Permet de consulter la liste des élèves',
            'autocomplete-eleves' => 'Permet l\'auto-complétion dans les recherches',
            'quick-filter-eleves' => 'Permet un filtrage rapide des élèves',
            'show-eleves' => 'Permet de voir les détails d\'un élève',
            'details-eleves' => 'Permet de consulter les informations complètes',
            'mass-edit-form-eleves' => 'Permet d\'accéder au formulaire d\'édition multiple',
            'edit-direct-eleves' => 'Permet l\'édition directe depuis la liste',
            'mass-update-eleves' => 'Permet de mettre à jour plusieurs élèves',
            'mass-archive-eleves' => 'Permet d\'archiver plusieurs élèves',
            'mass-reactivate-eleves' => 'Permet de réactiver plusieurs élèves',
            'archive-eleves' => 'Permet d\'archiver un élève',
            'reactivate-eleves' => 'Permet de réactiver un élève',
            'edit-eleves' => 'Permet de modifier un élève',
            'store-eleves' => 'Permet d\'enregistrer un élève',
            'update-eleves' => 'Permet de mettre à jour un élève',
            'update-speed-eleves' => 'Permet la mise à jour rapide',
            'destroy-eleves' => 'Permet de supprimer définitivement un élève',

            // ==========================================
            // DASHBOARD ÉLÈVE
            // ==========================================
            'eleve-view-dashboard' => 'Permet à l\'élève d\'accéder à son tableau de bord',
            'eleve-view-emploi-temps' => 'Permet à l\'élève de voir son emploi du temps',
            'eleve-edit-profil' => 'Permet à l\'élève de modifier son profil',
            'eleve-view-notes' => 'Permet à l\'élève de consulter ses notes',
            'eleve-view-absences' => 'Permet à l\'élève de voir ses absences',
            'eleve-view-bulletins' => 'Permet à l\'élève de consulter ses bulletins',
            'eleve-export-all-bulletins' => 'Permet à l\'élève d\'exporter tous ses bulletins',
            'eleve-view-paiements' => 'Permet à l\'élève de voir ses paiements',
            'eleve-view-profil' => 'Permet à l\'élève de voir son profil',
            'eleve-view-note-details' => 'Permet de voir les détails des notes',
            'eleve-view-notes-by-matiere' => 'Permet de voir les notes par matière',
            'eleve-view-notes-by-periode' => 'Permet de voir les notes par période',
            'eleve-view-releve-notes' => 'Permet de voir le relevé de notes',
            'eleve-download-releve-notes-pdf' => 'Permet de télécharger le relevé en PDF',
            'eleve-export-releve-notes' => 'Permet d\'exporter le relevé de notes',

            // ==========================================
            // ABSENCES ENSEIGNANTS
            // ==========================================
            'view-absences-enseignants' => 'Permet de consulter les absences des enseignants',
            'stats-absences-enseignants' => 'Permet de voir les statistiques',
            'search-absences-enseignants' => 'Permet de rechercher des absences',
            'create-absences-enseignants' => 'Permet de créer une absence',
            'store-absences-enseignants' => 'Permet d\'enregistrer une absence',
            'store-multiple-absences-enseignants' => 'Permet d\'enregistrer plusieurs absences',
            'edit-absences-enseignants' => 'Permet de modifier une absence',
            'update-absences-enseignants' => 'Permet de mettre à jour une absence',
            'validate-absences-enseignants' => 'Permet de valider une absence',
            'cancel-absences-enseignants' => 'Permet d\'annuler une absence',
            'update-speed-absences-enseignants' => 'Permet la mise à jour rapide',
            'show-absences-enseignants' => 'Permet de voir une absence',
            'delete-absences-enseignants' => 'Permet de supprimer une absence',
            'delete-multiple-absences-enseignants' => 'Permet de supprimer plusieurs absences',
            'rapport-par-enseignant' => 'Permet de générer un rapport par enseignant',
            'rapport-global-absences' => 'Permet de générer un rapport global',
            'export-absences-enseignants' => 'Permet d\'exporter les absences',

            // ==========================================
            // DASHBOARD ENSEIGNANT
            // ==========================================
            'enseignant-view-dashboard' => 'Permet à l\'enseignant d\'accéder à son tableau de bord',

            // ==========================================
            // ENSEIGNANTS
            // ==========================================
            'view-enseignants' => 'Permet de consulter la liste des enseignants',
            'search-enseignants' => 'Permet de rechercher des enseignants',
            'quick-filter-enseignants' => 'Permet un filtrage rapide',
            'stats-enseignants' => 'Permet de voir les statistiques',
            'create-enseignants' => 'Permet de créer un enseignant',
            'create-multiple-enseignants' => 'Permet de créer plusieurs enseignants',
            'edit-multiple-enseignants' => 'Permet de modifier plusieurs enseignants',
            'mass-edit-form-enseignants' => 'Formulaire d\'édition multiple',
            'edit-direct-enseignants' => 'Édition directe depuis la liste',
            'store-enseignants' => 'Enregistrer un enseignant',
            'store-multiple-enseignants' => 'Enregistrer plusieurs enseignants',
            'edit-enseignants' => 'Modifier un enseignant',
            'update-enseignants' => 'Mettre à jour un enseignant',
            'mass-update-enseignants' => 'Mise à jour multiple',
            'update-multiple-enseignants' => 'Mettre à jour plusieurs',
            'update-speed-enseignants' => 'Mise à jour rapide',
            'show-enseignants' => 'Voir un enseignant',
            'details-enseignants' => 'Voir les détails complets',
            'archive-enseignants' => 'Archiver un enseignant',
            'reactivate-enseignants' => 'Réactiver un enseignant',
            'mass-archive-enseignants' => 'Archiver plusieurs',
            'mass-reactivate-enseignants' => 'Réactiver plusieurs',
            'destroy-enseignants' => 'Supprimer définitivement',
            'historique-enseignants' => 'Historique des modifications',
            'search-archive-enseignants' => 'Rechercher dans les archives',
            'duplicate-enseignants' => 'Dupliquer un enseignant',
            'export-enseignants' => 'Exporter la liste',
            'multiple-success-enseignants' => 'Message de succès pour actions multiples',
            'reset-password-enseignants' => 'Réinitialiser le mot de passe',

            // ==========================================
            // ÉVALUATIONS
            // ==========================================
            'view-evaluations' => 'Consulter la liste des évaluations',
            'stats-evaluations' => 'Voir les statistiques des évaluations',
            'search-evaluations' => 'Rechercher des évaluations',
            'create-evaluations' => 'Créer une évaluation',
            'store-evaluations' => 'Enregistrer une évaluation',
            'store-multiple-evaluations' => 'Enregistrer plusieurs évaluations',
            'edit-evaluations' => 'Modifier une évaluation',
            'update-evaluations' => 'Mettre à jour une évaluation',
            'update-speed-evaluations' => 'Mise à jour rapide',
            'show-evaluations' => 'Voir une évaluation',
            'delete-evaluations' => 'Supprimer une évaluation',
            'delete-multiple-evaluations' => 'Supprimer plusieurs évaluations',
            'saisie-notes-evaluations' => 'Saisir les notes d\'une évaluation',
            'store-notes-evaluations' => 'Enregistrer les notes',
            'export-evaluations' => 'Exporter les évaluations',

            // ==========================================
            // ÉVÉNEMENTS
            // ==========================================
            'view-evenements' => 'Consulter la liste des événements',
            'search-evenements' => 'Rechercher des événements',
            'stats-evenements' => 'Voir les statistiques',
            'quick-filter-evenements' => 'Filtrage rapide',
            'create-evenements' => 'Créer un événement',
            'create-multiple-evenements' => 'Créer plusieurs événements',
            'mass-delete-evenements' => 'Supprimer plusieurs événements',
            'edit-multiple-evenements' => 'Modifier plusieurs événements',
            'store-evenements' => 'Enregistrer un événement',
            'store-multiple-evenements' => 'Enregistrer plusieurs',
            'edit-evenements' => 'Modifier un événement',
            'update-evenements' => 'Mettre à jour un événement',
            'update-multiple-evenements' => 'Mettre à jour plusieurs',
            'update-speed-evenements' => 'Mise à jour rapide',
            'show-evenements' => 'Voir un événement',
            'delete-evenements' => 'Supprimer un événement',
            'historique-evenements' => 'Historique des événements',
            'restore-evenements' => 'Restaurer un événement',
            'force-delete-evenements' => 'Supprimer définitivement',
            'get-for-periode-evenements' => 'Obtenir les événements par période',
            'multiple-success-evenements' => 'Message de succès pour actions multiples',

            // ==========================================
            // FRAIS SCOLAIRES
            // ==========================================
            'view-frais' => 'Consulter la liste des frais scolaires',
            'search-frais' => 'Rechercher des frais',
            'stats-frais' => 'Voir les statistiques',
            'create-frais' => 'Créer un frais',
            'create-multiple-frais' => 'Créer plusieurs frais',
            'edit-multiple-frais' => 'Modifier plusieurs frais',
            'store-frais' => 'Enregistrer un frais',
            'store-multiple-frais' => 'Enregistrer plusieurs frais',
            'edit-frais' => 'Modifier un frais',
            'update-frais' => 'Mettre à jour un frais',
            'update-multiple-frais' => 'Mettre à jour plusieurs',
            'update-speed-frais' => 'Mise à jour rapide',
            'show-frais' => 'Voir un frais',
            'deactivate-frais' => 'Désactiver un frais',
            'reactivate-frais' => 'Réactiver un frais',
            'mass-deactivate-frais' => 'Désactiver plusieurs',
            'mass-reactivate-frais' => 'Réactiver plusieurs',
            'delete-frais' => 'Supprimer un frais',
            'historique-frais' => 'Historique des frais',
            'duplicate-frais' => 'Dupliquer un frais',
            'export-frais' => 'Exporter les frais',
            'multiple-success-frais' => 'Message de succès pour actions multiples',
            'get-tranches-frais' => 'Obtenir les tranches de frais',

            // ==========================================
            // IMPRESSION
            // ==========================================
            'print-recus' => 'Imprimer un reçu',
            'print-multiple-recus' => 'Imprimer plusieurs reçus',
            'preview-recus' => 'Prévisualiser les reçus',

            // ==========================================
            // PERMISSIONS POUR LES INSCRIPTIONS
            // ==========================================
            'view-inscriptions' => 'Consulter la liste des inscriptions',
            'search-inscriptions' => 'Rechercher des inscriptions',
            'stats-inscriptions' => 'Voir les statistiques des inscriptions',
            'export-inscriptions' => 'Exporter les inscriptions',
            'create-inscriptions' => 'Créer une inscription',
            'store-inscriptions' => 'Enregistrer une inscription',
            'create-multiple-inscriptions' => 'Créer plusieurs inscriptions',
            'store-multiple-inscriptions' => 'Enregistrer plusieurs inscriptions',
            'multiple-success-inscriptions' => 'Voir le succès des créations multiples',
            'generate-pdf-inscriptions' => 'Générer un PDF d\'inscription',
            'show-inscriptions' => 'Voir les détails d\'une inscription',
            'check-status-inscriptions' => 'Vérifier le statut de traitement',
            'edit-inscriptions' => 'Modifier une inscription',
            'update-inscriptions' => 'Mettre à jour une inscription',
            'update-speed-inscriptions' => 'Mise à jour rapide',
            'edit-multiple-inscriptions' => 'Modifier plusieurs inscriptions',
            'update-multiple-inscriptions' => 'Mettre à jour plusieurs inscriptions',
            'multiple-update-success-inscriptions' => 'Succès des mises à jour multiples',
            'process-inscriptions' => 'Traiter manuellement une inscription',
            'delete-inscriptions' => 'Supprimer une inscription',
            'view-credentials-inscriptions' => 'Voir les identifiants générés',
            'send-credentials-inscriptions' => 'Envoyer les identifiants par email',
            'download-credentials-inscriptions' => 'Télécharger les identifiants en PDF',
            'view-users-inscriptions' => 'Voir les utilisateurs créés',
            'reset-password-inscriptions' => 'Réinitialiser le mot de passe',

            // ==========================================
            // LOGIN
            // ==========================================
            'show-login-form' => 'Afficher le formulaire de connexion',
            'login' => 'Se connecter à l\'application',
            'logout' => 'Se déconnecter de l\'application',

            // ==========================================
            // MATIÈRES
            // ==========================================
            'view-matieres' => 'Consulter la liste des matières',
            'search-matieres' => 'Rechercher des matières',
            'stats-matieres' => 'Voir les statistiques',
            'create-matieres' => 'Créer une matière',
            'create-multiple-matieres' => 'Créer plusieurs matières',
            'edit-multiple-matieres' => 'Modifier plusieurs matières',
            'store-matieres' => 'Enregistrer une matière',
            'store-multiple-matieres' => 'Enregistrer plusieurs',
            'edit-matieres' => 'Modifier une matière',
            'update-matieres' => 'Mettre à jour une matière',
            'update-multiple-matieres' => 'Mettre à jour plusieurs',
            'update-speed-matieres' => 'Mise à jour rapide',
            'show-matieres' => 'Voir une matière',
            'archive-matieres' => 'Archiver une matière',
            'reactivate-matieres' => 'Réactiver une matière',
            'mass-archive-matieres' => 'Archiver plusieurs',
            'mass-reactivate-matieres' => 'Réactiver plusieurs',
            'delete-matieres' => 'Supprimer une matière',
            'historique-matieres' => 'Historique des matières',
            'duplicate-matieres' => 'Dupliquer une matière',
            'export-matieres' => 'Exporter les matières',
            'multiple-success-matieres' => 'Message de succès pour actions multiples',

            // ==========================================
            // MESSAGES DIRECTION
            // ==========================================
            'view-messages' => 'Consulter les messages',
            'show-messages' => 'Voir un message',
            'store-messages' => 'Envoyer un message',
            'reply-messages' => 'Répondre à un message',
            'view-entrants-messages' => 'Voir les messages entrants',
            'show-direction-messages' => 'Voir les messages de la direction',
            'reply-direction-messages' => 'Répondre aux messages de la direction',
            'change-status-messages' => 'Changer le statut d\'un message',
            'download-piece-jointe-messages' => 'Télécharger une pièce jointe',
            'get-non-lus-messages' => 'Obtenir les messages non lus',
            'search-messages' => 'Rechercher des messages',
            'get-conversations' => 'Obtenir les conversations',

            // ==========================================
            // NOTES
            // ==========================================
            'view-notes' => 'Consulter la liste des notes',
            'stats-notes' => 'Voir les statistiques des notes',
            'search-notes' => 'Rechercher des notes',
            'create-notes' => 'Créer une note',
            'store-notes' => 'Enregistrer une note',
            'store-multiple-notes' => 'Enregistrer plusieurs notes',
            'edit-notes' => 'Modifier une note',
            'update-notes' => 'Mettre à jour une note',
            'update-speed-notes' => 'Mise à jour rapide',
            'show-notes' => 'Voir une note',
            'delete-notes' => 'Supprimer une note',
            'delete-multiple-notes' => 'Supprimer plusieurs notes',
            'get-notes-eleve' => 'Obtenir les notes d\'un élève',
            'export-notes' => 'Exporter les notes',

            // ==========================================
            // NOTIFICATIONS
            // ==========================================
            'view-notifications' => 'Consulter les notifications',
            'get-dropdown-notifications' => 'Voir les notifications dans le menu',
            'mark-read-notification' => 'Marquer une notification comme lue',
            'mark-all-read-notifications' => 'Marquer toutes les notifications comme lues',
            'mass-mark-read-notifications' => 'Marquer plusieurs notifications comme lues',
            'destroy-notification' => 'Supprimer une notification',
            'mass-destroy-notifications' => 'Supprimer plusieurs notifications',
            'get-unread-count' => 'Obtenir le nombre de notifications non lues',

            // ==========================================
            // PAIEMENTS
            // ==========================================
            'view-paiements' => 'Consulter la liste des paiements',
            'search-paiements' => 'Rechercher des paiements',
            'stats-paiements' => 'Voir les statistiques des paiements',
            'create-paiements' => 'Créer un paiement',
            'create-multiple-paiements' => 'Créer plusieurs paiements',
            'get-eleve-info-paiements' => 'Obtenir les informations de l\'élève pour paiement',
            'edit-multiple-paiements' => 'Modifier plusieurs paiements',
            'store-paiements' => 'Enregistrer un paiement',
            'store-multiple-paiements' => 'Enregistrer plusieurs paiements',
            'show-paiements' => 'Voir un paiement',
            'edit-paiements' => 'Modifier un paiement',
            'update-paiements' => 'Mettre à jour un paiement',
            'update-multiple-paiements' => 'Mettre à jour plusieurs paiements',
            'update-speed-paiements' => 'Mise à jour rapide',
            'cancel-paiements' => 'Annuler un paiement',
            'mass-cancel-paiements' => 'Annuler plusieurs paiements',
            'delete-paiements' => 'Supprimer un paiement',
            'check-retards-paiements' => 'Vérifier les retards de paiement',
            'duplicate-paiements' => 'Dupliquer un paiement',
            'export-paiements' => 'Exporter les paiements',
            'multiple-update-success-paiements' => 'Message de succès pour mise à jour multiple',
            'print-recu-paiements' => 'Imprimer un reçu de paiement',
            'print-multiple-recus-paiements' => 'Imprimer plusieurs reçus',
            'verify-recu-paiements' => 'Vérifier un reçu de paiement',

            // ==========================================
            // PARENTS
            // ==========================================
            'view-parents' => 'Consulter la liste des parents',
            'archives-parents' => 'Consulter les archives des parents',
            'autocomplete-parents' => 'Auto-complétion pour les parents',
            'show-parents' => 'Voir un parent',
            'get-enfants-parents' => 'Obtenir la liste des enfants d\'un parent',
            'get-enfants-archives-parents' => 'Obtenir les enfants archivés',
            'export-parents' => 'Exporter la liste des parents',
            'autocomplete-archives-parents' => 'Auto-complétion dans les archives',

            // ==========================================
            // DASHBOARD PARENT
            // ==========================================
            'parent-view-dashboard' => 'Permet au parent d\'accéder à son tableau de bord',

            // ==========================================
            // PÉRIODES SCOLAIRES
            // ==========================================
            'view-periodes' => 'Consulter la liste des périodes',
            'stats-periodes' => 'Voir les statistiques des périodes',
            'create-periodes' => 'Créer une période',
            'create-multiple-periodes' => 'Créer plusieurs périodes',
            'edit-multiple-periodes' => 'Modifier plusieurs périodes',
            'store-periodes' => 'Enregistrer une période',
            'store-multiple-periodes' => 'Enregistrer plusieurs périodes',
            'generate-periodes' => 'Générer les périodes automatiquement',
            'edit-periodes' => 'Modifier une période',
            'update-periodes' => 'Mettre à jour une période',
            'update-multiple-periodes' => 'Mettre à jour plusieurs périodes',
            'update-speed-periodes' => 'Mise à jour rapide',
            'show-periodes' => 'Voir une période',
            'search-periodes' => 'Rechercher des périodes',
            'get-details-periodes' => 'Obtenir les détails d\'une période',
            'activate-periodes' => 'Activer une période',
            'close-periodes' => 'Clôturer une période',
            'archive-periodes' => 'Archiver une période',
            'restore-periodes' => 'Restaurer une période',
            'delete-periodes' => 'Supprimer une période',
            'historique-periodes' => 'Historique des périodes',
            'get-for-annee-periodes' => 'Obtenir les périodes par année',
            'multiple-success-periodes' => 'Message de succès pour actions multiples',

            // ==========================================
            // POURCENTAGES
            // ==========================================
            'view-pourcentages' => 'Consulter les pourcentages',
            'liste-generaux-pourcentages' => 'Voir la liste des pourcentages généraux',
            'show-general-pourcentages' => 'Voir un pourcentage général',
            'filter-generaux-pourcentages' => 'Filtrer les pourcentages',
            'recalculate-pourcentages' => 'Recalculer les pourcentages',
            'export-pourcentages' => 'Exporter les pourcentages',
            'create-calcul-pourcentages' => 'Créer un calcul de pourcentage',
            'store-calcul-pourcentages' => 'Enregistrer un calcul',
            'edit-pourcentages' => 'Modifier un pourcentage',
            'update-pourcentages' => 'Mettre à jour un pourcentage',
            'destroy-pourcentages' => 'Supprimer un pourcentage',

            // ==========================================
            // RAPPORTS FINANCE
            // ==========================================
            'view-rapports-finance' => 'Consulter les rapports financiers',
            'export-pdf-rapports' => 'Exporter un rapport en PDF',
            'export-csv-rapports' => 'Exporter un rapport en CSV',
            'print-selected-paiements' => 'Imprimer les paiements sélectionnés',
            'generate-ajax-rapports' => 'Générer un rapport via AJAX',
            'preview-pdf-rapports' => 'Prévisualiser un rapport PDF',
            'download-pdf-rapports' => 'Télécharger un rapport PDF',
            'export-excel-frais' => 'Exporter les frais en Excel',
            'autocomplete-eleves-rapports' => 'Auto-complétion élèves pour rapports',

            // ==========================================
            // SEMESTRES
            // ==========================================
            'view-semestres' => 'Consulter la liste des semestres',
            'search-semestres' => 'Rechercher des semestres',
            'get-all-for-select-semestres' => 'Obtenir la liste pour sélection',
            'stats-semestres' => 'Voir les statistiques',
            'quick-filter-semestres' => 'Filtrage rapide',
            'store-semestres' => 'Enregistrer un semestre',
            'update-semestres' => 'Mettre à jour un semestre',
            'show-semestres' => 'Voir un semestre',
            'delete-semestres' => 'Supprimer un semestre',

            // ==========================================
            // STRUCTURE PÉDAGOGIQUE
            // ==========================================
            'view-structure-pedagogique' => 'Consulter la structure pédagogique',
            'store-niveau' => 'Créer un niveau',
            'update-niveau' => 'Modifier un niveau',
            'destroy-niveau' => 'Supprimer un niveau',
            'store-section' => 'Créer une section',
            'update-section' => 'Modifier une section',
            'destroy-section' => 'Supprimer une section',
            'store-option' => 'Créer une option',
            'update-option' => 'Modifier une option',
            'destroy-option' => 'Supprimer une option',
            'get-options-by-section' => 'Obtenir les options par section',
            'get-sections' => 'Obtenir la liste des sections',
            'get-niveaux' => 'Obtenir la liste des niveaux',
            'generate-code' => 'Générer un code',
            'get-prochain-ordre' => 'Obtenir le prochain ordre',
            'get-stats-structure' => 'Obtenir les statistiques de la structure',

            // ==========================================
            // TRIMESTRES
            // ==========================================
            'view-trimestres' => 'Consulter la liste des trimestres',
            'store-trimestres' => 'Créer un trimestre',
            'update-trimestres' => 'Modifier un trimestre',
            'search-trimestres' => 'Rechercher des trimestres',
            'stats-trimestres' => 'Voir les statistiques',
            'quick-filter-trimestres' => 'Filtrage rapide',
            'generate-trimestres' => 'Générer les trimestres',
            'show-trimestres' => 'Voir un trimestre',
            'delete-trimestres' => 'Supprimer un trimestre',
            'close-trimestres' => 'Clôturer un trimestre',
            'activate-trimestres' => 'Activer un trimestre',
            'view-prochaines-periodes' => 'Voir les prochaines périodes',
            'view-periodes-en-cours' => 'Voir les périodes en cours',

            // ==========================================
            // TYPES ÉVALUATIONS
            // ==========================================
            'view-types-evaluations' => 'Consulter les types d\'évaluation',
            'search-types-evaluations' => 'Rechercher des types',
            'quick-filter-types-evaluations' => 'Filtrage rapide',
            'stats-types-evaluations' => 'Voir les statistiques',
            'show-types-evaluations' => 'Voir un type',
            'create-types-evaluations' => 'Créer un type',
            'create-multiple-types-evaluations' => 'Créer plusieurs types',
            'edit-multiple-types-evaluations' => 'Modifier plusieurs types',
            'store-types-evaluations' => 'Enregistrer un type',
            'store-multiple-types-evaluations' => 'Enregistrer plusieurs types',
            'create-default-types-evaluations' => 'Créer les types par défaut',
            'edit-types-evaluations' => 'Modifier un type',
            'update-types-evaluations' => 'Mettre à jour un type',
            'deactivate-types-evaluations' => 'Désactiver un type',
            'reactivate-types-evaluations' => 'Réactiver un type',
            'update-multiple-types-evaluations' => 'Mettre à jour plusieurs',
            'get-details-types-evaluations' => 'Obtenir les détails',
            'mass-deactivate-types-evaluations' => 'Désactiver plusieurs',
            'mass-reactivate-types-evaluations' => 'Réactiver plusieurs',
            'delete-types-evaluations' => 'Supprimer un type',
            'historique-types-evaluations' => 'Historique des types',
            'duplicate-types-evaluations' => 'Dupliquer un type',
            'multiple-success-types-evaluations' => 'Message de succès pour actions multiples',
            'mass-delete-types-evaluations' => 'Supprimer plusieurs types',

            // ==========================================
            // PERMISSIONS POUR LES ANNÉES SCOLAIRES
            // ==========================================
            'view-annees' => 'Permet de consulter la liste des années scolaires',
            'search-annees' => 'Permet de rechercher des années scolaires',
            'search-archive-annees' => 'Permet de rechercher dans les années scolaires archivées',
            'quick-filter-annees' => 'Permet un filtrage rapide des années scolaires',
            'stats-annees' => 'Permet de consulter les statistiques des années scolaires',
            'autocomplete-annees' => 'Permet l\'auto-complétion pour la recherche d\'années scolaires',
            'get-current-year-annees' => 'Permet d\'obtenir l\'année scolaire en cours',
            'create-annees' => 'Permet d\'accéder au formulaire de création d\'une année scolaire',
            'store-annees' => 'Permet d\'enregistrer une nouvelle année scolaire',
            'show-annees' => 'Permet de consulter les détails d\'une année scolaire',
            'edit-annees' => 'Permet d\'accéder au formulaire de modification d\'une année scolaire',
            'update-annees' => 'Permet de mettre à jour les informations d\'une année scolaire',
            'update-speed-annees' => 'Permet la mise à jour rapide des années scolaires',
            'delete-annees' => 'Permet de supprimer une année scolaire',
            'activate-annees' => 'Permet d\'activer une année scolaire',
            'archive-annees' => 'Permet d\'archiver une année scolaire',
            'restore-annees' => 'Permet de restaurer une année scolaire archivée',
            'mass-archive-annees' => 'Permet d\'archiver plusieurs années scolaires',
            'mass-restore-annees' => 'Permet de restaurer plusieurs années scolaires',
            'mass-delete-annees' => 'Permet de supprimer plusieurs années scolaires',
            'generate-next-years-annees' => 'Permet de générer les prochaines années scolaires',
            'export-pdf-annees' => 'Permet d\'exporter la liste des années scolaires en PDF',
            'export-csv-annees' => 'Permet d\'exporter la liste des années scolaires en CSV',
            'export-excel-annees' => 'Permet d\'exporter la liste des années scolaires en Excel',
            'historique-annees' => 'Permet de consulter l\'historique des années scolaires',
        ];
    }

    public function run(): void
    {
        $now = Carbon::now();
        
        $this->command->info('🚀 Début du nettoyage et de l\'insertion des permissions ADMIN...');
        
        // ==========================================
        // COLLECTE DES PERMISSIONS ADMIN UNIQUEMENT
        // ==========================================
        $rawPermissions = [


        // ==========================================
        // PERMISSIONS POUR LES NIVEAUX SCOLAIRES
        // ==========================================
        ['name' => 'view_niveaux', 'guard_name' => 'web'],
        ['name' => 'search_niveaux', 'guard_name' => 'web'],
        ['name' => 'create_niveaux', 'guard_name' => 'web'],
        ['name' => 'store_niveaux', 'guard_name' => 'web'],
        ['name' => 'edit_niveaux', 'guard_name' => 'web'],
        ['name' => 'update_niveaux', 'guard_name' => 'web'],
        ['name' => 'delete_niveaux', 'guard_name' => 'web'],

        // ==========================================
        // PERMISSIONS POUR LES SECTIONS
        // ==========================================
        ['name' => 'view_sections', 'guard_name' => 'web'],
        ['name' => 'search_sections', 'guard_name' => 'web'],
        ['name' => 'create_sections', 'guard_name' => 'web'],
        ['name' => 'store_sections', 'guard_name' => 'web'],
        ['name' => 'show_sections', 'guard_name' => 'web'],
        ['name' => 'edit_sections', 'guard_name' => 'web'],
        ['name' => 'update_sections', 'guard_name' => 'web'],
        ['name' => 'update_speed_sections', 'guard_name' => 'web'],
        ['name' => 'delete_sections', 'guard_name' => 'web'],
        ['name' => 'deactivate_sections', 'guard_name' => 'web'],
        ['name' => 'reactivate_sections', 'guard_name' => 'web'],

        // ==========================================
        // PERMISSIONS POUR LES OPTIONS
        // ==========================================
        ['name' => 'view_options', 'guard_name' => 'web'],
        ['name' => 'search_options', 'guard_name' => 'web'],
        ['name' => 'create_options', 'guard_name' => 'web'],
        ['name' => 'store_options', 'guard_name' => 'web'],
        ['name' => 'show_options', 'guard_name' => 'web'],
        ['name' => 'edit_options', 'guard_name' => 'web'],
        ['name' => 'update_options', 'guard_name' => 'web'],
        ['name' => 'update_speed_options', 'guard_name' => 'web'],
        ['name' => 'delete_options', 'guard_name' => 'web'],
        ['name' => 'deactivate_options', 'guard_name' => 'web'],
        ['name' => 'reactivate_options', 'guard_name' => 'web'],
           // ==========================================
        // PERMISSIONS POUR LA GESTION DES ACCÈS
        // ==========================================
        ['name' => 'view_roles', 'guard_name' => 'web'],
        ['name' => 'create_roles', 'guard_name' => 'web'],
        ['name' => 'edit_roles', 'guard_name' => 'web'],
        ['name' => 'delete_roles', 'guard_name' => 'web'],
        ['name' => 'assign_permissions', 'guard_name' => 'web'],

        ['name' => 'view_utilisateurs', 'guard_name' => 'web'],
        ['name' => 'create_utilisateurs', 'guard_name' => 'web'],
        ['name' => 'edit_utilisateurs', 'guard_name' => 'web'],
        ['name' => 'delete_utilisateurs', 'guard_name' => 'web'],

        ['name' => 'view_permissions', 'guard_name' => 'web'],
        ['name' => 'create_permissions', 'guard_name' => 'web'],
        ['name' => 'edit_permissions', 'guard_name' => 'web'],
        ['name' => 'delete_permissions', 'guard_name' => 'web'],
            
            // ==========================================
            // ABSENCES ÉLÈVES
            // ==========================================
            ['name' => 'view_absences', 'guard_name' => 'web'],
            ['name' => 'create_absences', 'guard_name' => 'web'],
            ['name' => 'edit_absences', 'guard_name' => 'web'],
            ['name' => 'delete_absences', 'guard_name' => 'web'],
            ['name' => 'stats_absences', 'guard_name' => 'web'],
            ['name' => 'search_absences', 'guard_name' => 'web'],
            ['name' => 'store_multiple_absences', 'guard_name' => 'web'],
            ['name' => 'justify_absences', 'guard_name' => 'web'],
            ['name' => 'validate_justification', 'guard_name' => 'web'],
            ['name' => 'reject_justification', 'guard_name' => 'web'],
            ['name' => 'update_speed_absence', 'guard_name' => 'web'],
            ['name' => 'show_absence', 'guard_name' => 'web'],
            ['name' => 'download_justificatif', 'guard_name' => 'web'],
            ['name' => 'delete_multiple_absences', 'guard_name' => 'web'],
            ['name' => 'export_absences', 'guard_name' => 'web'],

            // ==========================================
            // ACCUSÉS RÉCEPTION
            // ==========================================
            ['name' => 'view_accuses', 'guard_name' => 'web'],
            ['name' => 'show_accuse', 'guard_name' => 'web'],
            ['name' => 'mark_read_accuse', 'guard_name' => 'web'],
            ['name' => 'mark_all_read_accuses', 'guard_name' => 'web'],
            ['name' => 'stats_accuses', 'guard_name' => 'web'],
            ['name' => 'view_non_lus_accuses', 'guard_name' => 'web'],
            ['name' => 'delete_accuse', 'guard_name' => 'web'],

            // ==========================================
            // ADMIN DASHBOARD
            // ==========================================
            ['name' => 'view_admin_dashboard', 'guard_name' => 'web'],

            // ==========================================
            // PERMISSIONS POUR LA GESTION DES ÉTABLISSEMENTS
            // ==========================================
            ['name' => 'view_etablissements', 'guard_name' => 'web'],
            ['name' => 'search_etablissements', 'guard_name' => 'web'],
            ['name' => 'stats_etablissements', 'guard_name' => 'web'],
            ['name' => 'create_etablissements', 'guard_name' => 'web'],
            ['name' => 'store_etablissements', 'guard_name' => 'web'],
            ['name' => 'show_etablissements', 'guard_name' => 'web'],
            ['name' => 'details_etablissements', 'guard_name' => 'web'],
            ['name' => 'edit_etablissements', 'guard_name' => 'web'],
            ['name' => 'update_etablissements', 'guard_name' => 'web'],
            ['name' => 'update_speed_etablissements', 'guard_name' => 'web'],
            ['name' => 'activate_etablissements', 'guard_name' => 'web'],
            ['name' => 'deactivate_etablissements', 'guard_name' => 'web'],
            ['name' => 'mass_activate_etablissements', 'guard_name' => 'web'],
            ['name' => 'mass_deactivate_etablissements', 'guard_name' => 'web'],
            ['name' => 'delete_etablissements', 'guard_name' => 'web'],
            ['name' => 'export_pdf_etablissements', 'guard_name' => 'web'],
            ['name' => 'export_csv_etablissements', 'guard_name' => 'web'],
            ['name' => 'historique_etablissements', 'guard_name' => 'web'],
            ['name' => 'search_archive_etablissements', 'guard_name' => 'web'],
            ['name' => 'restore_etablissements', 'guard_name' => 'web'],

            // ==========================================
            // BULLETINS
            // ==========================================
            ['name' => 'view_bulletins', 'guard_name' => 'web'],
            ['name' => 'stats_bulletins', 'guard_name' => 'web'],
            ['name' => 'search_bulletins', 'guard_name' => 'web'],
            ['name' => 'create_bulletins', 'guard_name' => 'web'],
            ['name' => 'generate_bulletins', 'guard_name' => 'web'],
            ['name' => 'generate_periode_bulletins', 'guard_name' => 'web'],
            ['name' => 'show_bulletins', 'guard_name' => 'web'],
            ['name' => 'edit_bulletins', 'guard_name' => 'web'],
            ['name' => 'update_bulletins', 'guard_name' => 'web'],
            ['name' => 'validate_bulletins', 'guard_name' => 'web'],
            ['name' => 'publish_results', 'guard_name' => 'web'],
            ['name' => 'download_bulletins', 'guard_name' => 'web'],
            ['name' => 'delete_bulletins', 'guard_name' => 'web'],
            ['name' => 'delete_multiple_bulletins', 'guard_name' => 'web'],
            ['name' => 'export_bulletins', 'guard_name' => 'web'],

            // ==========================================
            // CLASSES
            // ==========================================
            ['name' => 'view_classes', 'guard_name' => 'web'],
            ['name' => 'search_classes', 'guard_name' => 'web'],
            ['name' => 'stats_classes', 'guard_name' => 'web'],
            ['name' => 'create_classes', 'guard_name' => 'web'],
            ['name' => 'create_multiple_classes', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_classes', 'guard_name' => 'web'],
            ['name' => 'show_classes', 'guard_name' => 'web'],
            ['name' => 'edit_classes', 'guard_name' => 'web'],
            ['name' => 'store_classes', 'guard_name' => 'web'],
            ['name' => 'store_multiple_classes', 'guard_name' => 'web'],
            ['name' => 'update_multiple_classes', 'guard_name' => 'web'],
            ['name' => 'mass_activate_classes', 'guard_name' => 'web'],
            ['name' => 'mass_deactivate_classes', 'guard_name' => 'web'],
            ['name' => 'activate_classes', 'guard_name' => 'web'],
            ['name' => 'deactivate_classes', 'guard_name' => 'web'],
            ['name' => 'multiple_success_classes', 'guard_name' => 'web'],
            ['name' => 'update_classes', 'guard_name' => 'web'],
            ['name' => 'update_speed_classes', 'guard_name' => 'web'],
            ['name' => 'delete_classes', 'guard_name' => 'web'],
            ['name' => 'duplicate_classes', 'guard_name' => 'web'],
            ['name' => 'export_classes', 'guard_name' => 'web'],
            ['name' => 'historique_classes', 'guard_name' => 'web'],
            ['name' => 'restore_classes', 'guard_name' => 'web'],
            ['name' => 'delete_historique_classes', 'guard_name' => 'web'],
            ['name' => 'historique_stats_classes', 'guard_name' => 'web'],
            ['name' => 'transfer_form_classes', 'guard_name' => 'web'],
            ['name' => 'transfer_students', 'guard_name' => 'web'],
            ['name' => 'get_options_with_section', 'guard_name' => 'web'],

            // ==========================================
            // COMMUNICATIONS
            // ==========================================
            ['name' => 'view_communications', 'guard_name' => 'web'],
            ['name' => 'stats_communications', 'guard_name' => 'web'],
            ['name' => 'search_communications', 'guard_name' => 'web'],
            ['name' => 'create_communications', 'guard_name' => 'web'],
            ['name' => 'store_communications', 'guard_name' => 'web'],
            ['name' => 'send_immediate_communication', 'guard_name' => 'web'],
            ['name' => 'edit_communications', 'guard_name' => 'web'],
            ['name' => 'update_communications', 'guard_name' => 'web'],
            ['name' => 'update_speed_communications', 'guard_name' => 'web'],
            ['name' => 'show_communications', 'guard_name' => 'web'],
            ['name' => 'delete_communications', 'guard_name' => 'web'],
            ['name' => 'delete_multiple_communications', 'guard_name' => 'web'],
            ['name' => 'view_accuses_communications', 'guard_name' => 'web'],
            ['name' => 'export_communications', 'guard_name' => 'web'],

            // ==========================================
            // COURS
            // ==========================================
            ['name' => 'view_cours', 'guard_name' => 'web'],
            ['name' => 'search_cours', 'guard_name' => 'web'],
            ['name' => 'stats_cours', 'guard_name' => 'web'],
            ['name' => 'check_conflits_cours', 'guard_name' => 'web'],
            ['name' => 'create_cours', 'guard_name' => 'web'],
            ['name' => 'create_multiple_cours', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_cours', 'guard_name' => 'web'],
            ['name' => 'edit_cours', 'guard_name' => 'web'],
            ['name' => 'update_cours', 'guard_name' => 'web'],
            ['name' => 'update_multiple_cours', 'guard_name' => 'web'],
            ['name' => 'update_speed_cours', 'guard_name' => 'web'],
            ['name' => 'show_cours', 'guard_name' => 'web'],
            ['name' => 'archive_cours', 'guard_name' => 'web'],
            ['name' => 'reactivate_cours', 'guard_name' => 'web'],
            ['name' => 'mass_archive_cours', 'guard_name' => 'web'],
            ['name' => 'mass_reactivate_cours', 'guard_name' => 'web'],
            ['name' => 'delete_cours', 'guard_name' => 'web'],
            ['name' => 'store_multiple_cours', 'guard_name' => 'web'],
            ['name' => 'historique_cours', 'guard_name' => 'web'],
            ['name' => 'duplicate_cours', 'guard_name' => 'web'],
            ['name' => 'export_cours', 'guard_name' => 'web'],
            ['name' => 'multiple_success_cours', 'guard_name' => 'web'],
            ['name' => 'view_emploi_temps_enseignant', 'guard_name' => 'web'],
            ['name' => 'view_emploi_temps_classe', 'guard_name' => 'web'],
            ['name' => 'view_calendrier', 'guard_name' => 'web'],
            ['name' => 'cancel_cours', 'guard_name' => 'web'],
            ['name' => 'assign_remplacant', 'guard_name' => 'web'],
            ['name' => 'view_cours_remplacement', 'guard_name' => 'web'],
            ['name' => 'generate_pdf_horaire', 'guard_name' => 'web'],
            ['name' => 'preview_horaire', 'guard_name' => 'web'],

            // ==========================================
            // DASHBOARD
            // ==========================================
            ['name' => 'view_dashboard', 'guard_name' => 'web'],

            // ==========================================
            // DEVISES
            // ==========================================
            ['name' => 'view_devises', 'guard_name' => 'web'],
            ['name' => 'search_devises', 'guard_name' => 'web'],
            ['name' => 'quick_filter_devises', 'guard_name' => 'web'],
            ['name' => 'stats_devises', 'guard_name' => 'web'],
            ['name' => 'get_base_devise', 'guard_name' => 'web'],
            ['name' => 'create_devises', 'guard_name' => 'web'],
            ['name' => 'store_devises', 'guard_name' => 'web'],
            ['name' => 'show_devises', 'guard_name' => 'web'],
            ['name' => 'details_devises', 'guard_name' => 'web'],
            ['name' => 'edit_devises', 'guard_name' => 'web'],
            ['name' => 'update_devises', 'guard_name' => 'web'],
            ['name' => 'update_speed_devises', 'guard_name' => 'web'],
            ['name' => 'update_taux_devises', 'guard_name' => 'web'],
            ['name' => 'activate_devises', 'guard_name' => 'web'],
            ['name' => 'deactivate_devises', 'guard_name' => 'web'],
            ['name' => 'mass_activate_devises', 'guard_name' => 'web'],
            ['name' => 'mass_deactivate_devises', 'guard_name' => 'web'],
            ['name' => 'delete_devises', 'guard_name' => 'web'],
            ['name' => 'export_pdf_devises', 'guard_name' => 'web'],
            ['name' => 'export_csv_devises', 'guard_name' => 'web'],
            ['name' => 'historique_taux_devises', 'guard_name' => 'web'],
            ['name' => 'historique_devises', 'guard_name' => 'web'],
            ['name' => 'generate_default_devises', 'guard_name' => 'web'],
            ['name' => 'check_consistency_devises', 'guard_name' => 'web'],
            ['name' => 'get_active_devises', 'guard_name' => 'web'],
            ['name' => 'convert_devises', 'guard_name' => 'web'],

            // ==========================================
            // DIRECTIONS
            // ==========================================
            ['name' => 'view_directions', 'guard_name' => 'web'],
            ['name' => 'create_directions', 'guard_name' => 'web'],
            ['name' => 'store_directions', 'guard_name' => 'web'],
            ['name' => 'show_directions', 'guard_name' => 'web'],
            ['name' => 'edit_directions', 'guard_name' => 'web'],
            ['name' => 'update_directions', 'guard_name' => 'web'],
            ['name' => 'destroy_directions', 'guard_name' => 'web'],
            ['name' => 'activate_directions', 'guard_name' => 'web'],
            ['name' => 'deactivate_directions', 'guard_name' => 'web'],
            ['name' => 'assign_responsable', 'guard_name' => 'web'],
            ['name' => 'remove_responsable', 'guard_name' => 'web'],
            ['name' => 'statistiques_directions', 'guard_name' => 'web'],
            ['name' => 'search_directions', 'guard_name' => 'web'],
            ['name' => 'get_liste_directions', 'guard_name' => 'web'],

            // ==========================================
            // ÉCHANGES DIRECTION
            // ==========================================
            ['name' => 'view_echanges_by_message', 'guard_name' => 'web'],
            ['name' => 'reply_echanges', 'guard_name' => 'web'],
            ['name' => 'show_echanges', 'guard_name' => 'web'],
            ['name' => 'mark_read_echanges', 'guard_name' => 'web'],
            ['name' => 'delete_echanges', 'guard_name' => 'web'],
            ['name' => 'download_piece_jointe_echanges', 'guard_name' => 'web'],

            // ==========================================
            // ÉLÈVES
            // ==========================================
            ['name' => 'view_eleves', 'guard_name' => 'web'],
            ['name' => 'autocomplete_eleves', 'guard_name' => 'web'],
            ['name' => 'quick_filter_eleves', 'guard_name' => 'web'],
            ['name' => 'show_eleves', 'guard_name' => 'web'],
            ['name' => 'details_eleves', 'guard_name' => 'web'],
            ['name' => 'mass_edit_form_eleves', 'guard_name' => 'web'],
            ['name' => 'edit_direct_eleves', 'guard_name' => 'web'],
            ['name' => 'mass_update_eleves', 'guard_name' => 'web'],
            ['name' => 'mass_archive_eleves', 'guard_name' => 'web'],
            ['name' => 'mass_reactivate_eleves', 'guard_name' => 'web'],
            ['name' => 'archive_eleves', 'guard_name' => 'web'],
            ['name' => 'reactivate_eleves', 'guard_name' => 'web'],
            ['name' => 'edit_eleves', 'guard_name' => 'web'],
            ['name' => 'store_eleves', 'guard_name' => 'web'],
            ['name' => 'update_eleves', 'guard_name' => 'web'],
            ['name' => 'update_speed_eleves', 'guard_name' => 'web'],
            ['name' => 'destroy_eleves', 'guard_name' => 'web'],
            ['name' => 'search_eleves', 'guard_name' => 'web'],
            ['name' => 'stats_eleves', 'guard_name' => 'web'],
            ['name' => 'create_eleves', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_eleves', 'guard_name' => 'web'],
            ['name' => 'update_multiple_eleves', 'guard_name' => 'web'],
            ['name' => 'multiple_update_success_eleves', 'guard_name' => 'web'],
            // ==========================================
            // DASHBOARD ÉLÈVE
            // ==========================================
            ['name' => 'eleve_view_dashboard', 'guard_name' => 'web'],
            ['name' => 'eleve_view_emploi_temps', 'guard_name' => 'web'],
            ['name' => 'eleve_edit_profil', 'guard_name' => 'web'],
            ['name' => 'eleve_view_notes', 'guard_name' => 'web'],
            ['name' => 'eleve_view_absences', 'guard_name' => 'web'],
            ['name' => 'eleve_view_bulletins', 'guard_name' => 'web'],
            ['name' => 'eleve_export_all_bulletins', 'guard_name' => 'web'],
            ['name' => 'eleve_view_paiements', 'guard_name' => 'web'],
            ['name' => 'eleve_view_profil', 'guard_name' => 'web'],
            ['name' => 'eleve_view_note_details', 'guard_name' => 'web'],
            ['name' => 'eleve_view_notes_by_matiere', 'guard_name' => 'web'],
            ['name' => 'eleve_view_notes_by_periode', 'guard_name' => 'web'],
            ['name' => 'eleve_view_releve_notes', 'guard_name' => 'web'],
            ['name' => 'eleve_download_releve_notes_pdf', 'guard_name' => 'web'],
            ['name' => 'eleve_export_releve_notes', 'guard_name' => 'web'],

            // ==========================================
            // ABSENCES ENSEIGNANTS
            // ==========================================
            ['name' => 'view_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'stats_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'search_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'create_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'store_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'store_multiple_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'edit_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'update_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'validate_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'cancel_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'update_speed_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'show_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'delete_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'delete_multiple_absences_enseignants', 'guard_name' => 'web'],
            ['name' => 'rapport_par_enseignant', 'guard_name' => 'web'],
            ['name' => 'rapport_global_absences', 'guard_name' => 'web'],
            ['name' => 'export_absences_enseignants', 'guard_name' => 'web'],

            // ==========================================
            // DASHBOARD ENSEIGNANT
            // ==========================================
            ['name' => 'enseignant_view_dashboard', 'guard_name' => 'web'],

            // ==========================================
            // ENSEIGNANTS
            // ==========================================
            ['name' => 'view_enseignants', 'guard_name' => 'web'],
            ['name' => 'search_enseignants', 'guard_name' => 'web'],
            ['name' => 'quick_filter_enseignants', 'guard_name' => 'web'],
            ['name' => 'stats_enseignants', 'guard_name' => 'web'],
            ['name' => 'create_enseignants', 'guard_name' => 'web'],
            ['name' => 'create_multiple_enseignants', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_enseignants', 'guard_name' => 'web'],
            ['name' => 'mass_edit_form_enseignants', 'guard_name' => 'web'],
            ['name' => 'edit_direct_enseignants', 'guard_name' => 'web'],
            ['name' => 'store_enseignants', 'guard_name' => 'web'],
            ['name' => 'store_multiple_enseignants', 'guard_name' => 'web'],
            ['name' => 'edit_enseignants', 'guard_name' => 'web'],
            ['name' => 'update_enseignants', 'guard_name' => 'web'],
            ['name' => 'mass_update_enseignants', 'guard_name' => 'web'],
            ['name' => 'update_multiple_enseignants', 'guard_name' => 'web'],
            ['name' => 'update_speed_enseignants', 'guard_name' => 'web'],
            ['name' => 'show_enseignants', 'guard_name' => 'web'],
            ['name' => 'details_enseignants', 'guard_name' => 'web'],
            ['name' => 'archive_enseignants', 'guard_name' => 'web'],
            ['name' => 'reactivate_enseignants', 'guard_name' => 'web'],
            ['name' => 'mass_archive_enseignants', 'guard_name' => 'web'],
            ['name' => 'mass_reactivate_enseignants', 'guard_name' => 'web'],
            ['name' => 'destroy_enseignants', 'guard_name' => 'web'],
            ['name' => 'historique_enseignants', 'guard_name' => 'web'],
            ['name' => 'search_archive_enseignants', 'guard_name' => 'web'],
            ['name' => 'duplicate_enseignants', 'guard_name' => 'web'],
            ['name' => 'export_enseignants', 'guard_name' => 'web'],
            ['name' => 'multiple_success_enseignants', 'guard_name' => 'web'],
            ['name' => 'reset_password_enseignants', 'guard_name' => 'web'],

            // ==========================================
            // ÉVALUATIONS
            // ==========================================
            ['name' => 'view_evaluations', 'guard_name' => 'web'],
            ['name' => 'stats_evaluations', 'guard_name' => 'web'],
            ['name' => 'search_evaluations', 'guard_name' => 'web'],
            ['name' => 'create_evaluations', 'guard_name' => 'web'],
            ['name' => 'store_evaluations', 'guard_name' => 'web'],
            ['name' => 'store_multiple_evaluations', 'guard_name' => 'web'],
            ['name' => 'edit_evaluations', 'guard_name' => 'web'],
            ['name' => 'update_evaluations', 'guard_name' => 'web'],
            ['name' => 'update_speed_evaluations', 'guard_name' => 'web'],
            ['name' => 'show_evaluations', 'guard_name' => 'web'],
            ['name' => 'delete_evaluations', 'guard_name' => 'web'],
            ['name' => 'delete_multiple_evaluations', 'guard_name' => 'web'],
            ['name' => 'saisie_notes_evaluations', 'guard_name' => 'web'],
            ['name' => 'store_notes_evaluations', 'guard_name' => 'web'],
            ['name' => 'export_evaluations', 'guard_name' => 'web'],

            // ==========================================
            // ÉVÉNEMENTS
            // ==========================================
            ['name' => 'view_evenements', 'guard_name' => 'web'],
            ['name' => 'search_evenements', 'guard_name' => 'web'],
            ['name' => 'stats_evenements', 'guard_name' => 'web'],
            ['name' => 'quick_filter_evenements', 'guard_name' => 'web'],
            ['name' => 'create_evenements', 'guard_name' => 'web'],
            ['name' => 'create_multiple_evenements', 'guard_name' => 'web'],
            ['name' => 'mass_delete_evenements', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_evenements', 'guard_name' => 'web'],
            ['name' => 'store_evenements', 'guard_name' => 'web'],
            ['name' => 'store_multiple_evenements', 'guard_name' => 'web'],
            ['name' => 'edit_evenements', 'guard_name' => 'web'],
            ['name' => 'update_evenements', 'guard_name' => 'web'],
            ['name' => 'update_multiple_evenements', 'guard_name' => 'web'],
            ['name' => 'update_speed_evenements', 'guard_name' => 'web'],
            ['name' => 'show_evenements', 'guard_name' => 'web'],
            ['name' => 'delete_evenements', 'guard_name' => 'web'],
            ['name' => 'historique_evenements', 'guard_name' => 'web'],
            ['name' => 'restore_evenements', 'guard_name' => 'web'],
            ['name' => 'force_delete_evenements', 'guard_name' => 'web'],
            ['name' => 'get_for_periode_evenements', 'guard_name' => 'web'],
            ['name' => 'multiple_success_evenements', 'guard_name' => 'web'],
            // ==========================================
            // FRAIS SCOLAIRES
            // ==========================================
            ['name' => 'view_frais', 'guard_name' => 'web'],
            ['name' => 'search_frais', 'guard_name' => 'web'],
            ['name' => 'stats_frais', 'guard_name' => 'web'],
            ['name' => 'create_frais', 'guard_name' => 'web'],
            ['name' => 'create_multiple_frais', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_frais', 'guard_name' => 'web'],
            ['name' => 'store_frais', 'guard_name' => 'web'],
            ['name' => 'store_multiple_frais', 'guard_name' => 'web'],
            ['name' => 'edit_frais', 'guard_name' => 'web'],
            ['name' => 'update_frais', 'guard_name' => 'web'],
            ['name' => 'update_multiple_frais', 'guard_name' => 'web'],
            ['name' => 'update_speed_frais', 'guard_name' => 'web'],
            ['name' => 'show_frais', 'guard_name' => 'web'],
            ['name' => 'deactivate_frais', 'guard_name' => 'web'],
            ['name' => 'reactivate_frais', 'guard_name' => 'web'],
            ['name' => 'mass_deactivate_frais', 'guard_name' => 'web'],
            ['name' => 'mass_reactivate_frais', 'guard_name' => 'web'],
            ['name' => 'delete_frais', 'guard_name' => 'web'],
            ['name' => 'historique_frais', 'guard_name' => 'web'],
            ['name' => 'duplicate_frais', 'guard_name' => 'web'],
            ['name' => 'export_frais', 'guard_name' => 'web'],
            ['name' => 'multiple_success_frais', 'guard_name' => 'web'],
            ['name' => 'get_tranches_frais', 'guard_name' => 'web'],

            // ==========================================
            // IMPRESSION
            // ==========================================
            ['name' => 'print_recu', 'guard_name' => 'web'],
            ['name' => 'print_multiple_recus', 'guard_name' => 'web'],
            ['name' => 'preview_recus', 'guard_name' => 'web'],

            // ==========================================
            // PERMISSIONS POUR LES INSCRIPTIONS
            // ==========================================
            ['name' => 'view_inscriptions', 'guard_name' => 'web'],
            ['name' => 'search_inscriptions', 'guard_name' => 'web'],
            ['name' => 'stats_inscriptions', 'guard_name' => 'web'],
            ['name' => 'export_inscriptions', 'guard_name' => 'web'],
            ['name' => 'create_inscriptions', 'guard_name' => 'web'],
            ['name' => 'store_inscriptions', 'guard_name' => 'web'],
            ['name' => 'create_multiple_inscriptions', 'guard_name' => 'web'],
            ['name' => 'store_multiple_inscriptions', 'guard_name' => 'web'],
            ['name' => 'multiple_success_inscriptions', 'guard_name' => 'web'],
            ['name' => 'generate_pdf_inscriptions', 'guard_name' => 'web'],
            ['name' => 'show_inscriptions', 'guard_name' => 'web'],
            ['name' => 'check_status_inscriptions', 'guard_name' => 'web'],
            ['name' => 'edit_inscriptions', 'guard_name' => 'web'],
            ['name' => 'update_inscriptions', 'guard_name' => 'web'],
            ['name' => 'update_speed_inscriptions', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_inscriptions', 'guard_name' => 'web'],
            ['name' => 'update_multiple_inscriptions', 'guard_name' => 'web'],
            ['name' => 'multiple_update_success_inscriptions', 'guard_name' => 'web'],
            ['name' => 'process_inscriptions', 'guard_name' => 'web'],
            ['name' => 'delete_inscriptions', 'guard_name' => 'web'],
            ['name' => 'view_credentials_inscriptions', 'guard_name' => 'web'],
            ['name' => 'send_credentials_inscriptions', 'guard_name' => 'web'],
            ['name' => 'download_credentials_inscriptions', 'guard_name' => 'web'],
            ['name' => 'view_users_inscriptions', 'guard_name' => 'web'],
            ['name' => 'reset_password_inscriptions', 'guard_name' => 'web'],

            // ==========================================
            // LOGIN
            // ==========================================
            ['name' => 'show_login_form', 'guard_name' => 'web'],
            ['name' => 'login', 'guard_name' => 'web'],
            ['name' => 'logout', 'guard_name' => 'web'],

            // ==========================================
            // MATIÈRES
            // ==========================================
            ['name' => 'view_matieres', 'guard_name' => 'web'],
            ['name' => 'search_matieres', 'guard_name' => 'web'],
            ['name' => 'stats_matieres', 'guard_name' => 'web'],
            ['name' => 'create_matieres', 'guard_name' => 'web'],
            ['name' => 'create_multiple_matieres', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_matieres', 'guard_name' => 'web'],
            ['name' => 'store_matieres', 'guard_name' => 'web'],
            ['name' => 'store_multiple_matieres', 'guard_name' => 'web'],
            ['name' => 'edit_matieres', 'guard_name' => 'web'],
            ['name' => 'update_matieres', 'guard_name' => 'web'],
            ['name' => 'update_multiple_matieres', 'guard_name' => 'web'],
            ['name' => 'update_speed_matieres', 'guard_name' => 'web'],
            ['name' => 'show_matieres', 'guard_name' => 'web'],
            ['name' => 'archive_matieres', 'guard_name' => 'web'],
            ['name' => 'reactivate_matieres', 'guard_name' => 'web'],
            ['name' => 'mass_archive_matieres', 'guard_name' => 'web'],
            ['name' => 'mass_reactivate_matieres', 'guard_name' => 'web'],
            ['name' => 'delete_matieres', 'guard_name' => 'web'],
            ['name' => 'historique_matieres', 'guard_name' => 'web'],
            ['name' => 'duplicate_matieres', 'guard_name' => 'web'],
            ['name' => 'export_matieres', 'guard_name' => 'web'],
            ['name' => 'multiple_success_matieres', 'guard_name' => 'web'],

            // ==========================================
            // MESSAGES DIRECTION
            // ==========================================
            ['name' => 'view_messages', 'guard_name' => 'web'],
            ['name' => 'show_messages', 'guard_name' => 'web'],
            ['name' => 'store_messages', 'guard_name' => 'web'],
            ['name' => 'reply_messages', 'guard_name' => 'web'],
            ['name' => 'view_entrants_messages', 'guard_name' => 'web'],
            ['name' => 'show_direction_messages', 'guard_name' => 'web'],
            ['name' => 'reply_direction_messages', 'guard_name' => 'web'],
            ['name' => 'change_status_messages', 'guard_name' => 'web'],
            ['name' => 'download_piece_jointe_messages', 'guard_name' => 'web'],
            ['name' => 'get_non_lus_messages', 'guard_name' => 'web'],
            ['name' => 'search_messages', 'guard_name' => 'web'],
            ['name' => 'get_conversations', 'guard_name' => 'web'],

            // ==========================================
            // NOTES
            // ==========================================
            ['name' => 'view_notes', 'guard_name' => 'web'],
            ['name' => 'stats_notes', 'guard_name' => 'web'],
            ['name' => 'search_notes', 'guard_name' => 'web'],
            ['name' => 'create_notes', 'guard_name' => 'web'],
            ['name' => 'store_notes', 'guard_name' => 'web'],
            ['name' => 'store_multiple_notes', 'guard_name' => 'web'],
            ['name' => 'edit_notes', 'guard_name' => 'web'],
            ['name' => 'update_notes', 'guard_name' => 'web'],
            ['name' => 'update_speed_notes', 'guard_name' => 'web'],
            ['name' => 'show_notes', 'guard_name' => 'web'],
            ['name' => 'delete_notes', 'guard_name' => 'web'],
            ['name' => 'delete_multiple_notes', 'guard_name' => 'web'],
            ['name' => 'get_notes_eleve', 'guard_name' => 'web'],
            ['name' => 'export_notes', 'guard_name' => 'web'],

            // ==========================================
            // NOTIFICATIONS
            // ==========================================
            ['name' => 'view_notifications', 'guard_name' => 'web'],
            ['name' => 'get_dropdown_notifications', 'guard_name' => 'web'],
            ['name' => 'mark_read_notification', 'guard_name' => 'web'],
            ['name' => 'mark_all_read_notifications', 'guard_name' => 'web'],
            ['name' => 'mass_mark_read_notifications', 'guard_name' => 'web'],
            ['name' => 'destroy_notification', 'guard_name' => 'web'],
            ['name' => 'mass_destroy_notifications', 'guard_name' => 'web'],
            ['name' => 'get_unread_count', 'guard_name' => 'web'],

            // ==========================================
            // PAIEMENTS
            // ==========================================
            ['name' => 'view_paiements', 'guard_name' => 'web'],
            ['name' => 'search_paiements', 'guard_name' => 'web'],
            ['name' => 'stats_paiements', 'guard_name' => 'web'],
            ['name' => 'create_paiements', 'guard_name' => 'web'],
            ['name' => 'create_multiple_paiements', 'guard_name' => 'web'],
            ['name' => 'get_eleve_info_paiements', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_paiements', 'guard_name' => 'web'],
            ['name' => 'store_paiements', 'guard_name' => 'web'],
            ['name' => 'store_multiple_paiements', 'guard_name' => 'web'],
            ['name' => 'show_paiements', 'guard_name' => 'web'],
            ['name' => 'edit_paiements', 'guard_name' => 'web'],
            ['name' => 'update_paiements', 'guard_name' => 'web'],
            ['name' => 'update_multiple_paiements', 'guard_name' => 'web'],
            ['name' => 'update_speed_paiements', 'guard_name' => 'web'],
            ['name' => 'cancel_paiements', 'guard_name' => 'web'],
            ['name' => 'mass_cancel_paiements', 'guard_name' => 'web'],
            ['name' => 'delete_paiements', 'guard_name' => 'web'],
            ['name' => 'check_retards_paiements', 'guard_name' => 'web'],
            ['name' => 'duplicate_paiements', 'guard_name' => 'web'],
            ['name' => 'export_paiements', 'guard_name' => 'web'],
            ['name' => 'multiple_update_success_paiements', 'guard_name' => 'web'],
            ['name' => 'print_recu_paiements', 'guard_name' => 'web'],
            ['name' => 'print_multiple_recus_paiements', 'guard_name' => 'web'],
            ['name' => 'verify_recu_paiements', 'guard_name' => 'web'],

            // ==========================================
            // PARENTS
            // ==========================================
            ['name' => 'view_parents', 'guard_name' => 'web'],
            ['name' => 'archives_parents', 'guard_name' => 'web'],
            ['name' => 'autocomplete_parents', 'guard_name' => 'web'],
            ['name' => 'show_parents', 'guard_name' => 'web'],
            ['name' => 'get_enfants_parents', 'guard_name' => 'web'],
            ['name' => 'get_enfants_archives_parents', 'guard_name' => 'web'],
            ['name' => 'export_parents', 'guard_name' => 'web'],
            ['name' => 'autocomplete_archives_parents', 'guard_name' => 'web'],

            // ==========================================
            // DASHBOARD PARENT
            // ==========================================
            ['name' => 'parent_view_dashboard', 'guard_name' => 'web'],

            // ==========================================
            // PÉRIODES SCOLAIRES
            // ==========================================
            ['name' => 'view_periodes', 'guard_name' => 'web'],
            ['name' => 'stats_periodes', 'guard_name' => 'web'],
            ['name' => 'create_periodes', 'guard_name' => 'web'],
            ['name' => 'create_multiple_periodes', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_periodes', 'guard_name' => 'web'],
            ['name' => 'store_periodes', 'guard_name' => 'web'],
            ['name' => 'store_multiple_periodes', 'guard_name' => 'web'],
            ['name' => 'generate_periodes', 'guard_name' => 'web'],
            ['name' => 'edit_periodes', 'guard_name' => 'web'],
            ['name' => 'update_periodes', 'guard_name' => 'web'],
            ['name' => 'update_multiple_periodes', 'guard_name' => 'web'],
            ['name' => 'update_speed_periodes', 'guard_name' => 'web'],
            ['name' => 'show_periodes', 'guard_name' => 'web'],
            ['name' => 'search_periodes', 'guard_name' => 'web'],
            ['name' => 'get_details_periodes', 'guard_name' => 'web'],
            ['name' => 'activate_periodes', 'guard_name' => 'web'],
            ['name' => 'close_periodes', 'guard_name' => 'web'],
            ['name' => 'archive_periodes', 'guard_name' => 'web'],
            ['name' => 'restore_periodes', 'guard_name' => 'web'],
            ['name' => 'delete_periodes', 'guard_name' => 'web'],
            ['name' => 'historique_periodes', 'guard_name' => 'web'],
            ['name' => 'get_for_annee_periodes', 'guard_name' => 'web'],
            ['name' => 'multiple_success_periodes', 'guard_name' => 'web'],

            // ==========================================
            // POURCENTAGES
            // ==========================================
            ['name' => 'view_pourcentages', 'guard_name' => 'web'],
            ['name' => 'liste_generaux_pourcentages', 'guard_name' => 'web'],
            ['name' => 'show_general_pourcentages', 'guard_name' => 'web'],
            ['name' => 'filter_generaux_pourcentages', 'guard_name' => 'web'],
            ['name' => 'recalculate_pourcentages', 'guard_name' => 'web'],
            ['name' => 'export_pourcentages', 'guard_name' => 'web'],
            ['name' => 'create_calcul_pourcentages', 'guard_name' => 'web'],
            ['name' => 'store_calcul_pourcentages', 'guard_name' => 'web'],
            ['name' => 'edit_pourcentages', 'guard_name' => 'web'],
            ['name' => 'update_pourcentages', 'guard_name' => 'web'],
            ['name' => 'destroy_pourcentages', 'guard_name' => 'web'],

            // ==========================================
            // RAPPORTS FINANCE
            // ==========================================
            ['name' => 'view_rapports_finance', 'guard_name' => 'web'],
            ['name' => 'export_pdf_rapports', 'guard_name' => 'web'],
            ['name' => 'export_csv_rapports', 'guard_name' => 'web'],
            ['name' => 'print_selected_paiements', 'guard_name' => 'web'],
            ['name' => 'generate_ajax_rapports', 'guard_name' => 'web'],
            ['name' => 'preview_pdf_rapports', 'guard_name' => 'web'],
            ['name' => 'download_pdf_rapports', 'guard_name' => 'web'],
            ['name' => 'export_excel_frais', 'guard_name' => 'web'],
            ['name' => 'autocomplete_eleves_rapports', 'guard_name' => 'web'],

            // ==========================================
            // SEMESTRES
            // ==========================================
            ['name' => 'view_semestres', 'guard_name' => 'web'],
            ['name' => 'search_semestres', 'guard_name' => 'web'],
            ['name' => 'get_all_for_select_semestres', 'guard_name' => 'web'],
            ['name' => 'stats_semestres', 'guard_name' => 'web'],
            ['name' => 'quick_filter_semestres', 'guard_name' => 'web'],
            ['name' => 'store_semestres', 'guard_name' => 'web'],
            ['name' => 'update_semestres', 'guard_name' => 'web'],
            ['name' => 'show_semestres', 'guard_name' => 'web'],
            ['name' => 'delete_semestres', 'guard_name' => 'web'],

            // ==========================================
            // STRUCTURE PÉDAGOGIQUE
            // ==========================================
            ['name' => 'view_structure_pedagogique', 'guard_name' => 'web'],
            ['name' => 'store_niveau', 'guard_name' => 'web'],
            ['name' => 'update_niveau', 'guard_name' => 'web'],
            ['name' => 'destroy_niveau', 'guard_name' => 'web'],
            ['name' => 'store_section', 'guard_name' => 'web'],
            ['name' => 'update_section', 'guard_name' => 'web'],
            ['name' => 'destroy_section', 'guard_name' => 'web'],
            ['name' => 'store_option', 'guard_name' => 'web'],
            ['name' => 'update_option', 'guard_name' => 'web'],
            ['name' => 'destroy_option', 'guard_name' => 'web'],
            ['name' => 'get_options_by_section', 'guard_name' => 'web'],
            ['name' => 'get_sections', 'guard_name' => 'web'],
            ['name' => 'get_niveaux', 'guard_name' => 'web'],
            ['name' => 'generate_code', 'guard_name' => 'web'],
            ['name' => 'get_prochain_ordre', 'guard_name' => 'web'],
            ['name' => 'get_stats_structure', 'guard_name' => 'web'],

            // ==========================================
            // TRIMESTRES
            // ==========================================
            ['name' => 'view_trimestres', 'guard_name' => 'web'],
            ['name' => 'store_trimestres', 'guard_name' => 'web'],
            ['name' => 'update_trimestres', 'guard_name' => 'web'],
            ['name' => 'search_trimestres', 'guard_name' => 'web'],
            ['name' => 'stats_trimestres', 'guard_name' => 'web'],
            ['name' => 'quick_filter_trimestres', 'guard_name' => 'web'],
            ['name' => 'generate_trimestres', 'guard_name' => 'web'],
            ['name' => 'show_trimestres', 'guard_name' => 'web'],
            ['name' => 'delete_trimestres', 'guard_name' => 'web'],
            ['name' => 'close_trimestres', 'guard_name' => 'web'],
            ['name' => 'activate_trimestres', 'guard_name' => 'web'],
            ['name' => 'view_prochaines_periodes', 'guard_name' => 'web'],
            ['name' => 'view_periodes_en_cours', 'guard_name' => 'web'],
            // ==========================================
            // TYPES ÉVALUATIONS
            // ==========================================
            ['name' => 'view_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'search_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'quick_filter_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'stats_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'show_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'create_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'create_multiple_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'edit_multiple_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'store_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'store_multiple_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'create_default_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'edit_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'update_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'deactivate_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'reactivate_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'update_multiple_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'get_details_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'mass_deactivate_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'mass_reactivate_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'delete_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'historique_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'duplicate_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'multiple_success_types_evaluations', 'guard_name' => 'web'],
            ['name' => 'mass_delete_types_evaluations', 'guard_name' => 'web'],

            // ==========================================
            // GESTION ACCÈS ADMIN
            // ==========================================
            ['name' => 'view_gestion_acces', 'guard_name' => 'web'],
            ['name' => 'store_role', 'guard_name' => 'web'],
            ['name' => 'edit_role', 'guard_name' => 'web'],
            ['name' => 'update_role', 'guard_name' => 'web'],
            ['name' => 'destroy_role', 'guard_name' => 'web'],
            ['name' => 'store_utilisateur', 'guard_name' => 'web'],
            ['name' => 'edit_utilisateur', 'guard_name' => 'web'],
            ['name' => 'update_utilisateur', 'guard_name' => 'web'],
            ['name' => 'destroy_utilisateur', 'guard_name' => 'web'],
            ['name' => 'refresh_tab', 'guard_name' => 'web'],

            // ==========================================
            // PROFIL ADMIN
            // ==========================================
            ['name' => 'admin_edit_profil', 'guard_name' => 'web'],
            ['name' => 'admin_update_profil', 'guard_name' => 'web'],
            ['name' => 'admin_delete_photo', 'guard_name' => 'web'],
            
            // ==========================================
            // PERMISSIONS POUR LES ANNÉES SCOLAIRES
            // ==========================================
            ['name' => 'view_annees', 'guard_name' => 'web'],
            ['name' => 'search_annees', 'guard_name' => 'web'],
            ['name' => 'search_archive_annees', 'guard_name' => 'web'],
            ['name' => 'quick_filter_annees', 'guard_name' => 'web'],
            ['name' => 'stats_annees', 'guard_name' => 'web'],
            ['name' => 'autocomplete_annees', 'guard_name' => 'web'],
            ['name' => 'get_current_year_annees', 'guard_name' => 'web'],
            ['name' => 'create_annees', 'guard_name' => 'web'],
            ['name' => 'store_annees', 'guard_name' => 'web'],
            ['name' => 'show_annees', 'guard_name' => 'web'],
            ['name' => 'edit_annees', 'guard_name' => 'web'],
            ['name' => 'update_annees', 'guard_name' => 'web'],
            ['name' => 'update_speed_annees', 'guard_name' => 'web'],
            ['name' => 'delete_annees', 'guard_name' => 'web'],
            ['name' => 'activate_annees', 'guard_name' => 'web'],
            ['name' => 'archive_annees', 'guard_name' => 'web'],
            ['name' => 'restore_annees', 'guard_name' => 'web'],
            ['name' => 'mass_archive_annees', 'guard_name' => 'web'],
            ['name' => 'mass_restore_annees', 'guard_name' => 'web'],
            ['name' => 'mass_delete_annees', 'guard_name' => 'web'],
            ['name' => 'generate_next_years_annees', 'guard_name' => 'web'],
            ['name' => 'export_pdf_annees', 'guard_name' => 'web'],
            ['name' => 'export_csv_annees', 'guard_name' => 'web'],
            ['name' => 'export_excel_annees', 'guard_name' => 'web'],
            ['name' => 'historique_annees', 'guard_name' => 'web'],
        ];

        $this->command->info('📋 Nettoyage des noms de permissions...');
        
        // Nettoyer la liste des permissions
        $cleanedPermissions = $this->cleanPermissionsList($rawPermissions);
        
        // Récupérer les descriptions
        $descriptions = $this->getPermissionDescriptions();
        
        $this->command->info('📊 Regroupement par module...');
        $groupedPermissions = $this->groupPermissionsByModule($cleanedPermissions);
        
        // Afficher un résumé
        $this->command->info('📊 Résumé des permissions par module :');
        foreach ($groupedPermissions as $module => $perms) {
            $this->command->line("   - {$module}: " . count($perms) . " permissions");
        }

        // ==========================================
        // INSERTION DES PERMISSIONS (sans doublons)
        // ==========================================
        $this->command->info('💾 Insertion des permissions avec descriptions...');
        
        $inserted = 0;
        $skipped = 0;
        
        foreach ($cleanedPermissions as $permission) {
            // Vérifier si la permission existe déjà
            if (!$this->permissionExists($permission['name'], $permission['guard_name'])) {
                
                // Déterminer le module à partir du nom
                $parts = explode('-', $permission['name']);
                $module = strtoupper($parts[0] ?? 'AUTRES');
                
                DB::table('permissions')->insert([
                    'name' => $permission['name'],
                    'guard_name' => $permission['guard_name'],
                    'description' => $descriptions[$permission['name']] ?? 'Aucune description disponible',
                    'module' => $module,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $inserted++;
                $this->command->line("   ✅ Insertion: {$permission['name']} ({$permission['guard_name']})");
            } else {
                $skipped++;
            }
        }

        $this->command->info('✅ Opération terminée avec succès !');
        $this->command->table(
            ['Statistiques', 'Valeurs'],
            [
                ['Total permissions traitées', count($cleanedPermissions)],
                ['Permissions insérées', $inserted],
                ['Permissions déjà existantes', $skipped],
                ['Permissions ignorées (doublons)', count($rawPermissions) - count($cleanedPermissions)]
            ]
        );
    }
}