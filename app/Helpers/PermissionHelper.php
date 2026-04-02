<?php
// app/Helpers/PermissionHelper.php

namespace App\Helpers;

class PermissionHelper
{
    /**
     * Formater un nom de permission pour un affichage propre
     */
    public static function formatPermissionName(string $permissionName): array
    {
        // Séparer l'action et l'entité
        $parts = explode('_', $permissionName);
        
        if (count($parts) < 2) {
            return [
                'action' => ucfirst($permissionName),
                'entity' => '',
                'display' => ucfirst($permissionName),
                'icon' => self::getIconForPermission($permissionName),
                'class' => self::getClassForPermission($permissionName)
            ];
        }
        
        // La première partie est souvent l'action
        $action = $parts[0];
        
        // Le reste est l'entité (on reconstruit avec des espaces)
        $entityParts = array_slice($parts, 1);
        $entity = implode(' ', $entityParts);
        
        // Nettoyer les pluriels et formats
        $action = self::cleanAction($action);
        $entity = self::cleanEntity($entity);
        
        // Déterminer l'icône en fonction de l'action
        $icon = self::getIconForAction($action);
        
        return [
            'action' => ucfirst($action),
            'entity' => ucfirst($entity),
            'display' => trim(ucfirst($action) . ' ' . ucfirst($entity)),
            'icon' => $icon,
            'class' => self::getClassForAction($action)
        ];
    }
    
    /**
     * Obtenir la classe CSS pour une permission spécifique
     */
    private static function getClassForPermission(string $permissionName): string
    {
        if (strpos($permissionName, 'view') !== false) {
            return 'badge bg-info';
        }
        if (strpos($permissionName, 'create') !== false || strpos($permissionName, 'add') !== false) {
            return 'badge bg-success';
        }
        if (strpos($permissionName, 'edit') !== false || strpos($permissionName, 'update') !== false) {
            return 'badge bg-warning';
        }
        if (strpos($permissionName, 'delete') !== false || strpos($permissionName, 'destroy') !== false) {
            return 'badge bg-danger';
        }
        if (strpos($permissionName, 'export') !== false || strpos($permissionName, 'import') !== false) {
            return 'badge bg-dark';
        }
        if (strpos($permissionName, 'print') !== false || strpos($permissionName, 'preview') !== false) {
            return 'badge bg-light text-dark';
        }
        if (strpos($permissionName, 'archive') !== false || strpos($permissionName, 'restore') !== false) {
            return 'badge bg-secondary';
        }
        if (strpos($permissionName, 'activate') !== false || strpos($permissionName, 'enable') !== false) {
            return 'badge bg-success';
        }
        if (strpos($permissionName, 'deactivate') !== false || strpos($permissionName, 'disable') !== false) {
            return 'badge bg-danger';
        }
        if (strpos($permissionName, 'login') !== false || strpos($permissionName, 'logout') !== false) {
            return 'badge bg-primary';
        }
        if (strpos($permissionName, 'dashboard') !== false) {
            return 'badge bg-primary';
        }
        if (strpos($permissionName, 'profile') !== false) {
            return 'badge bg-info';
        }
        if (strpos($permissionName, 'settings') !== false || strpos($permissionName, 'config') !== false) {
            return 'badge bg-secondary';
        }
        if (strpos($permissionName, 'api') !== false) {
            return 'badge bg-dark';
        }
        if (strpos($permissionName, 'mobile') !== false) {
            return 'badge bg-purple';
        }
        
        return 'badge bg-secondary';
    }
    
    /**
     * Nettoyer l'action
     */
    private static function cleanAction(string $action): string
    {
        $actionMap = [
            'view' => 'Voir',
            'create' => 'Créer',
            'edit' => 'Modifier',
            'update' => 'Mettre à jour',
            'delete' => 'Supprimer',
            'destroy' => 'Supprimer',
            'mass' => 'Massif',
            'multiple' => 'Multiple',
            'bulk' => 'Multiple',
            'export' => 'Exporter',
            'import' => 'Importer',
            'download' => 'Télécharger',
            'upload' => 'Uploader',
            'print' => 'Imprimer',
            'preview' => 'Aperçu',
            'generate' => 'Générer',
            'calculate' => 'Calculer',
            'recalculate' => 'Recalculer',
            'validate' => 'Valider',
            'approve' => 'Approuver',
            'reject' => 'Rejeter',
            'cancel' => 'Annuler',
            'archive' => 'Archiver',
            'restore' => 'Restaurer',
            'activate' => 'Activer',
            'deactivate' => 'Désactiver',
            'reactivate' => 'Réactiver',
            'suspend' => 'Suspendre',
            'assign' => 'Assigner',
            'remove' => 'Retirer',
            'sync' => 'Synchroniser',
            'search' => 'Rechercher',
            'filter' => 'Filtrer',
            'mark' => 'Marquer',
            'send' => 'Envoyer',
            'reply' => 'Répondre',
            'close' => 'Fermer',
            'open' => 'Ouvrir',
            'lock' => 'Verrouiller',
            'unlock' => 'Déverrouiller',
            'publish' => 'Publier',
            'schedule' => 'Planifier',
            'duplicate' => 'Dupliquer',
            'copy' => 'Copier',
            'move' => 'Déplacer',
            'convert' => 'Convertir',
            'merge' => 'Fusionner',
            'split' => 'Diviser',
            'login' => 'Connexion',
            'logout' => 'Déconnexion',
            'reset' => 'Réinitialiser',
            'forgot' => 'Mot de passe oublié',
            'change' => 'Changer',
            'profile' => 'Profil',
            'dashboard' => 'Tableau de bord',
            'settings' => 'Paramètres',
            'config' => 'Configuration',
            'setup' => 'Installation',
            'install' => 'Installer',
            'upgrade' => 'Mettre à niveau',
            'migrate' => 'Migrer',
            'seed' => 'Initialiser',
            'backup' => 'Sauvegarder',
            'clean' => 'Nettoyer',
            'clear' => 'Vider',
            'optimize' => 'Optimiser',
            'analyze' => 'Analyser',
            'report' => 'Rapport',
            'statistics' => 'Statistiques',
            'analytics' => 'Analyses',
            'audit' => 'Audit',
            'log' => 'Journal',
            'history' => 'Historique',
            'notification' => 'Notification',
            'message' => 'Message',
            'comment' => 'Commentaire',
            'note' => 'Note',
            'feedback' => 'Retour',
            'review' => 'Révision',
            'rate' => 'Évaluer',
            'like' => 'Aimer',
            'share' => 'Partager',
            'follow' => 'Suivre',
            'block' => 'Bloquer',
            'unblock' => 'Débloquer',
            'ban' => 'Bannir',
            'warn' => 'Avertir',
            'promote' => 'Promouvoir',
            'demote' => 'Rétrograder',
            'enroll' => 'Inscrire',
            'subscribe' => 'S\'abonner',
            'unsubscribe' => 'Se désabonner',
            'active' => 'Actif',
            'inactive' => 'Inactif',
            'pending' => 'En attente',
            'approved' => 'Approuvé',
            'rejected' => 'Rejeté',
            'completed' => 'Terminé',
            'failed' => 'Échoué',
            'success' => 'Succès',
            'error' => 'Erreur',
            'warning' => 'Avertissement',
            'info' => 'Information',
            'debug' => 'Débogage',
            'test' => 'Tester',
            'demo' => 'Démonstration',
            'help' => 'Aide',
            'support' => 'Support',
            'contact' => 'Contact',
            'about' => 'À propos',
            'faq' => 'FAQ',
            'api' => 'API',
            'documentation' => 'Documentation',
            'release' => 'Version',
            'beta' => 'Bêta',
            'feature' => 'Fonctionnalité',
            'module' => 'Module',
            'plugin' => 'Plugin',
            'integration' => 'Intégration',
            'cron' => 'Tâche planifiée',
            'job' => 'Tâche',
            'queue' => 'File d\'attente',
            'process' => 'Processus',
            'service' => 'Service',
            'server' => 'Serveur',
            'client' => 'Client',
            'mobile' => 'Mobile',
            'desktop' => 'Bureau',
            'online' => 'En ligne',
            'offline' => 'Hors ligne',
            'local' => 'Local',
            'remote' => 'Distant',
            'cloud' => 'Cloud',
        ];
        
        return $actionMap[strtolower($action)] ?? ucfirst($action);
    }
    
    /**
     * Nettoyer l'entité
     */
    private static function cleanEntity(string $entity): string
    {
        // Remplacer les underscores par des espaces
        $entity = str_replace('_', ' ', $entity);
        
        // Nettoyer les pluriels et formats courants
        $entityMap = [
            'eleve' => 'Élève',
            'eleves' => 'Élèves',
            'parent' => 'Parent',
            'parents' => 'Parents',
            'enseignant' => 'Enseignant',
            'enseignants' => 'Enseignants',
            'classe' => 'Classe',
            'classes' => 'Classes',
            'cours' => 'Cours',
            'matiere' => 'Matière',
            'matieres' => 'Matières',
            'evaluation' => 'Évaluation',
            'evaluations' => 'Évaluations',
            'note' => 'Note',
            'notes' => 'Notes',
            'absence' => 'Absence',
            'absences' => 'Absences',
            'paiement' => 'Paiement',
            'paiements' => 'Paiements',
            'frais' => 'Frais scolaire',
            'frais_scolaire' => 'Frais scolaire',
            'inscription' => 'Inscription',
            'inscriptions' => 'Inscriptions',
            'bulletin' => 'Bulletin',
            'bulletins' => 'Bulletins',
            'periode' => 'Période',
            'periodes' => 'Périodes',
            'trimestre' => 'Trimestre',
            'trimestres' => 'Trimestres',
            'semestre' => 'Semestre',
            'semestres' => 'Semestres',
            'annee' => 'Année scolaire',
            'annees' => 'Années scolaires',
            'etablissement' => 'Établissement',
            'etablissements' => 'Établissements',
            'direction' => 'Direction',
            'directions' => 'Directions',
            'utilisateur' => 'Utilisateur',
            'utilisateurs' => 'Utilisateurs',
            'role' => 'Rôle',
            'roles' => 'Rôles',
            'permission' => 'Permission',
            'permissions' => 'Permissions',
            'communication' => 'Communication',
            'communications' => 'Communications',
            'evenement' => 'Événement',
            'evenements' => 'Événements',
            'message' => 'Message',
            'messages' => 'Messages',
            'echange' => 'Échange',
            'echanges' => 'Échanges',
            'notification' => 'Notification',
            'notifications' => 'Notifications',
            'rapport' => 'Rapport',
            'rapports' => 'Rapports',
            'statistique' => 'Statistique',
            'statistiques' => 'Statistiques',
            'dashboard' => 'Tableau de bord',
            'profile' => 'Profil',
            'profil' => 'Profil',
            'parametre' => 'Paramètre',
            'parametres' => 'Paramètres',
            'configuration' => 'Configuration',
            'config' => 'Configuration',
            'setting' => 'Paramètre',
            'settings' => 'Paramètres',
            'devise' => 'Devise',
            'devises' => 'Devises',
            'type_evaluation' => 'Type d\'évaluation',
            'types_evaluation' => 'Types d\'évaluation',
            'types_evaluations' => 'Types d\'évaluation',
        ];
        
        // Remplacer les termes dans l'entité
        foreach ($entityMap as $key => $value) {
            if (strpos($entity, $key) !== false) {
                $entity = str_replace($key, $value, $entity);
            }
        }
        
        // Mettre en majuscule la première lettre de chaque mot
        $entity = ucwords($entity);
        
        return $entity;
    }
    
    /**
     * Obtenir l'icône pour une action
     */
    private static function getIconForAction(string $action): string
    {
        $iconMap = [
            'view' => 'fa-eye',
            'voir' => 'fa-eye',
            'create' => 'fa-plus-circle',
            'créer' => 'fa-plus-circle',
            'add' => 'fa-plus',
            'edit' => 'fa-edit',
            'modifier' => 'fa-edit',
            'update' => 'fa-save',
            'delete' => 'fa-trash',
            'supprimer' => 'fa-trash',
            'destroy' => 'fa-trash-alt',
            'mass' => 'fa-layer-group',
            'multiple' => 'fa-copy',
            'export' => 'fa-file-export',
            'exporter' => 'fa-file-export',
            'import' => 'fa-file-import',
            'importer' => 'fa-file-import',
            'download' => 'fa-download',
            'télécharger' => 'fa-download',
            'upload' => 'fa-upload',
            'print' => 'fa-print',
            'imprimer' => 'fa-print',
            'preview' => 'fa-eye',
            'aperçu' => 'fa-eye',
            'generate' => 'fa-cogs',
            'générer' => 'fa-cogs',
            'calculate' => 'fa-calculator',
            'calculer' => 'fa-calculator',
            'recalculate' => 'fa-sync',
            'recalculer' => 'fa-sync',
            'validate' => 'fa-check-circle',
            'valider' => 'fa-check-circle',
            'approve' => 'fa-thumbs-up',
            'approuver' => 'fa-thumbs-up',
            'reject' => 'fa-thumbs-down',
            'rejeter' => 'fa-thumbs-down',
            'cancel' => 'fa-ban',
            'annuler' => 'fa-ban',
            'archive' => 'fa-archive',
            'archiver' => 'fa-archive',
            'restore' => 'fa-trash-restore',
            'restaurer' => 'fa-trash-restore',
            'activate' => 'fa-toggle-on',
            'activer' => 'fa-toggle-on',
            'deactivate' => 'fa-toggle-off',
            'désactiver' => 'fa-toggle-off',
            'reactivate' => 'fa-redo',
            'réactiver' => 'fa-redo',
            'assign' => 'fa-user-tag',
            'assigner' => 'fa-user-tag',
            'remove' => 'fa-user-minus',
            'retirer' => 'fa-user-minus',
            'sync' => 'fa-sync-alt',
            'synchroniser' => 'fa-sync-alt',
            'search' => 'fa-search',
            'rechercher' => 'fa-search',
            'filter' => 'fa-filter',
            'filtrer' => 'fa-filter',
            'mark' => 'fa-check',
            'marquer' => 'fa-check',
            'send' => 'fa-paper-plane',
            'envoyer' => 'fa-paper-plane',
            'reply' => 'fa-reply',
            'répondre' => 'fa-reply',
            'close' => 'fa-times',
            'fermer' => 'fa-times',
            'open' => 'fa-folder-open',
            'ouvrir' => 'fa-folder-open',
            'lock' => 'fa-lock',
            'verrouiller' => 'fa-lock',
            'unlock' => 'fa-unlock',
            'déverrouiller' => 'fa-unlock',
            'publish' => 'fa-globe',
            'publier' => 'fa-globe',
            'schedule' => 'fa-calendar-alt',
            'planifier' => 'fa-calendar-alt',
            'duplicate' => 'fa-clone',
            'dupliquer' => 'fa-clone',
            'copy' => 'fa-copy',
            'copier' => 'fa-copy',
            'move' => 'fa-arrows-alt',
            'déplacer' => 'fa-arrows-alt',
            'convert' => 'fa-exchange-alt',
            'convertir' => 'fa-exchange-alt',
            'login' => 'fa-sign-in-alt',
            'connexion' => 'fa-sign-in-alt',
            'logout' => 'fa-sign-out-alt',
            'déconnexion' => 'fa-sign-out-alt',
            'reset' => 'fa-undo',
            'réinitialiser' => 'fa-undo',
            'change' => 'fa-exchange-alt',
            'changer' => 'fa-exchange-alt',
            'profile' => 'fa-user-circle',
            'profil' => 'fa-user-circle',
            'dashboard' => 'fa-tachometer-alt',
            'tableau de bord' => 'fa-tachometer-alt',
            'settings' => 'fa-cog',
            'paramètres' => 'fa-cog',
            'config' => 'fa-wrench',
            'configuration' => 'fa-wrench',
            'help' => 'fa-question-circle',
            'aide' => 'fa-question-circle',
            'support' => 'fa-headset',
            'contact' => 'fa-address-card',
            'api' => 'fa-code',
            'documentation' => 'fa-book',
            'mobile' => 'fa-mobile-alt',
        ];
        
        $actionLower = strtolower($action);
        
        foreach ($iconMap as $key => $icon) {
            if (strpos($actionLower, $key) !== false || $key === $actionLower) {
                return $icon;
            }
        }
        
        return 'fa-key';
    }
    
    /**
     * Obtenir la classe CSS pour une action
     */
    private static function getClassForAction(string $action): string
    {
        $classMap = [
            'view' => 'badge bg-info',
            'voir' => 'badge bg-info',
            'create' => 'badge bg-success',
            'créer' => 'badge bg-success',
            'add' => 'badge bg-success',
            'edit' => 'badge bg-warning',
            'modifier' => 'badge bg-warning',
            'update' => 'badge bg-primary',
            'delete' => 'badge bg-danger',
            'supprimer' => 'badge bg-danger',
            'destroy' => 'badge bg-danger',
            'mass' => 'badge bg-secondary',
            'multiple' => 'badge bg-secondary',
            'export' => 'badge bg-dark',
            'exporter' => 'badge bg-dark',
            'import' => 'badge bg-dark',
            'importer' => 'badge bg-dark',
            'download' => 'badge bg-dark',
            'télécharger' => 'badge bg-dark',
            'upload' => 'badge bg-dark',
            'print' => 'badge bg-light text-dark',
            'imprimer' => 'badge bg-light text-dark',
            'preview' => 'badge bg-light text-dark',
            'aperçu' => 'badge bg-light text-dark',
            'generate' => 'badge bg-purple',
            'générer' => 'badge bg-purple',
            'calculate' => 'badge bg-purple',
            'calculer' => 'badge bg-purple',
            'recalculate' => 'badge bg-warning',
            'recalculer' => 'badge bg-warning',
            'validate' => 'badge bg-success',
            'valider' => 'badge bg-success',
            'approve' => 'badge bg-success',
            'approuver' => 'badge bg-success',
            'reject' => 'badge bg-danger',
            'rejeter' => 'badge bg-danger',
            'cancel' => 'badge bg-secondary',
            'annuler' => 'badge bg-secondary',
            'archive' => 'badge bg-secondary',
            'archiver' => 'badge bg-secondary',
            'restore' => 'badge bg-warning',
            'restaurer' => 'badge bg-warning',
            'activate' => 'badge bg-success',
            'activer' => 'badge bg-success',
            'deactivate' => 'badge bg-danger',
            'désactiver' => 'badge bg-danger',
            'reactivate' => 'badge bg-warning',
            'réactiver' => 'badge bg-warning',
            'assign' => 'badge bg-primary',
            'assigner' => 'badge bg-primary',
            'sync' => 'badge bg-info',
            'synchroniser' => 'badge bg-info',
            'search' => 'badge bg-light text-dark',
            'rechercher' => 'badge bg-light text-dark',
            'filter' => 'badge bg-light text-dark',
            'filtrer' => 'badge bg-light text-dark',
            'mark' => 'badge bg-success',
            'marquer' => 'badge bg-success',
            'send' => 'badge bg-primary',
            'envoyer' => 'badge bg-primary',
            'reply' => 'badge bg-info',
            'répondre' => 'badge bg-info',
            'close' => 'badge bg-secondary',
            'fermer' => 'badge bg-secondary',
            'open' => 'badge bg-success',
            'ouvrir' => 'badge bg-success',
            'lock' => 'badge bg-danger',
            'verrouiller' => 'badge bg-danger',
            'unlock' => 'badge bg-success',
            'déverrouiller' => 'badge bg-success',
            'publish' => 'badge bg-success',
            'publier' => 'badge bg-success',
            'schedule' => 'badge bg-info',
            'planifier' => 'badge bg-info',
            'duplicate' => 'badge bg-warning',
            'dupliquer' => 'badge bg-warning',
            'login' => 'badge bg-primary',
            'connexion' => 'badge bg-primary',
            'logout' => 'badge bg-secondary',
            'déconnexion' => 'badge bg-secondary',
            'reset' => 'badge bg-warning',
            'réinitialiser' => 'badge bg-warning',
            'profile' => 'badge bg-info',
            'profil' => 'badge bg-info',
            'dashboard' => 'badge bg-primary',
            'tableau de bord' => 'badge bg-primary',
            'settings' => 'badge bg-secondary',
            'paramètres' => 'badge bg-secondary',
            'config' => 'badge bg-secondary',
            'configuration' => 'badge bg-secondary',
            'help' => 'badge bg-info',
            'aide' => 'badge bg-info',
            'support' => 'badge bg-primary',
            'api' => 'badge bg-dark',
            'mobile' => 'badge bg-purple',
        ];
        
        $actionLower = strtolower($action);
        
        foreach ($classMap as $key => $class) {
            if (strpos($actionLower, $key) !== false || $key === $actionLower) {
                return $class;
            }
        }
        
        return 'badge bg-secondary';
    }
    
    /**
     * Obtenir l'icône pour une permission spécifique
     */
    private static function getIconForPermission(string $permissionName): string
    {
        if (strpos($permissionName, 'dashboard') !== false) {
            return 'fa-tachometer-alt';
        }
        if (strpos($permissionName, 'eleve') !== false) {
            return 'fa-user-graduate';
        }
        if (strpos($permissionName, 'parent') !== false) {
            return 'fa-users';
        }
        if (strpos($permissionName, 'enseignant') !== false) {
            return 'fa-chalkboard-teacher';
        }
        if (strpos($permissionName, 'classe') !== false) {
            return 'fa-door-open';
        }
        if (strpos($permissionName, 'cours') !== false) {
            return 'fa-book-open';
        }
        if (strpos($permissionName, 'matiere') !== false) {
            return 'fa-flask';
        }
        if (strpos($permissionName, 'note') !== false) {
            return 'fa-star';
        }
        if (strpos($permissionName, 'evaluation') !== false) {
            return 'fa-clipboard-check';
        }
        if (strpos($permissionName, 'absence') !== false) {
            return 'fa-calendar-times';
        }
        if (strpos($permissionName, 'paiement') !== false) {
            return 'fa-money-bill';
        }
        if (strpos($permissionName, 'frais') !== false) {
            return 'fa-coins';
        }
        if (strpos($permissionName, 'inscription') !== false) {
            return 'fa-pen';
        }
        if (strpos($permissionName, 'bulletin') !== false) {
            return 'fa-file-pdf';
        }
        if (strpos($permissionName, 'periode') !== false) {
            return 'fa-calendar';
        }
        if (strpos($permissionName, 'trimestre') !== false) {
            return 'fa-calendar-alt';
        }
        if (strpos($permissionName, 'annee') !== false) {
            return 'fa-calendar-plus';
        }
        if (strpos($permissionName, 'etablissement') !== false) {
            return 'fa-school';
        }
        if (strpos($permissionName, 'direction') !== false) {
            return 'fa-building';
        }
        if (strpos($permissionName, 'utilisateur') !== false) {
            return 'fa-user';
        }
        if (strpos($permissionName, 'role') !== false) {
            return 'fa-user-tag';
        }
        if (strpos($permissionName, 'permission') !== false) {
            return 'fa-key';
        }
        if (strpos($permissionName, 'communication') !== false) {
            return 'fa-bullhorn';
        }
        if (strpos($permissionName, 'evenement') !== false) {
            return 'fa-calendar-day';
        }
        if (strpos($permissionName, 'message') !== false) {
            return 'fa-envelope';
        }
        if (strpos($permissionName, 'notification') !== false) {
            return 'fa-bell';
        }
        if (strpos($permissionName, 'rapport') !== false) {
            return 'fa-chart-bar';
        }
        if (strpos($permissionName, 'statistique') !== false) {
            return 'fa-chart-line';
        }
        if (strpos($permissionName, 'profile') !== false) {
            return 'fa-user-circle';
        }
        if (strpos($permissionName, 'parametre') !== false) {
            return 'fa-cog';
        }
        if (strpos($permissionName, 'devise') !== false) {
            return 'fa-dollar-sign';
        }
        if (strpos($permissionName, 'api') !== false) {
            return 'fa-code';
        }
        if (strpos($permissionName, 'mobile') !== false) {
            return 'fa-mobile-alt';
        }
        
        return 'fa-key';
    }
}