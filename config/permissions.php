<?php
// config/permissions.php

return [
    /*
    |--------------------------------------------------------------------------
    | Mapping des contrôleurs vers les modules
    |--------------------------------------------------------------------------
    */
    'modules' => [
        // Contrôleurs métier principaux
        'InscriptionController' => 'inscriptions',
        'PaiementsController' => 'paiements',
        'EleveController' => 'eleves',
        'ParentController' => 'parents',
        'EnseignantController' => 'enseignants',
        'ClassesController' => 'classes',
        'MatieresController' => 'matieres',
        'CoursController' => 'cours',
        'EvaluationsController' => 'evaluations',
        'NotesController' => 'notes',
        'BulletinsController' => 'bulletins',
        'AbsenceEleveController' => 'absences',
        'EnseignantAbsenceController' => 'absences_enseignants',
        'FrScolairesController' => 'frais',
        'RapportFinanceController' => 'rapports_finance',
        'DevisesController' => 'devises',
        'CommunicationController' => 'communications',
        'MessagesDirectionController' => 'messages',
        'EchangesDirectionController' => 'echanges',
        'AccuseReceptionController' => 'accuses',
        
        // Structure pédagogique
        'StructurePedagogiqueController' => 'structure_pedagogique',
        
        // Paramètres
        'UtilisateurController' => 'utilisateurs',
        'RoleController' => 'roles',
        'DirectionsController' => 'directions',
        'AnneesScolairesController' => 'annees_scolaires',
        'TrimestresController' => 'trimestres',
        'SemestresController' => 'semestres',
        'PeriodesScolairesController' => 'periodes',
        'TypeEvaluationsController' => 'types_evaluations',
        'EtablissementsController' => 'etablissements',
        
        // Dashboards
        'AdministrationDashboardController' => 'dashboard_admin',
        'EleveDashboardController' => 'dashboard_eleve',
        'EnseignantDashboardController' => 'dashboard_enseignant',
        'ParentDashboardController' => 'dashboard_parent',
        
        // Super Admin
        'superAdmin\DashboardController' => 'super_admin',
        'superAdmin\EtablissementController' => 'super_admin_etablissements',
        'superAdmin\PlanController' => 'plans',
        'superAdmin\SouscriptionController' => 'souscriptions',
        'superAdmin\FactureController' => 'factures',
        'superAdmin\PaiementSouscriptionController' => 'paiements_souscriptions',
        'superAdmin\UtilisateurController' => 'super_admin_utilisateurs',
        'superAdmin\PlateformeController' => 'plateforme',
        'superAdmin\StatistiqueController' => 'super_admin_stats',
        
        // Public
        'WelcomeController' => 'public',
        'public\DemandeInscriptionController' => 'public_inscriptions',
        
        // API
        'Api\MobileEleveController' => 'api_eleve',
        
        // Autres
        'PourcentagesController' => 'pourcentages',
        'NotificationController' => 'notifications',
        'ImpressionController' => 'impressions',
        'LoginController' => 'auth',
        'admin\ProfilController' => 'profil',
    ],

    /*
    |--------------------------------------------------------------------------
    | Mapping des méthodes vers les actions standards
    |--------------------------------------------------------------------------
    */
    'actions' => [
        // ===== ACTIONS DE VISUALISATION (VIEW) =====
        'index' => 'view',
        'liste' => 'view',
        'lister' => 'view',
        'afficher' => 'view',
        'show' => 'view',
        'details' => 'view',
        'consulter' => 'view',
        'get' => 'view',
        'search' => 'view',
        'recherche' => 'view',
        'filter' => 'view',
        'filtre' => 'view',
        'quickFilter' => 'view',
        'autocomplete' => 'view',
        'getAllForSelect' => 'view',
        'getListe' => 'view',
        'getConversations' => 'view',
        'getConversation' => 'view',
        'getEnfants' => 'view',
        'getForEleve' => 'view',
        'getNotesEleve' => 'view',
        'getOptionsWithSection' => 'view',
        'getTranches' => 'view',
        'getForPeriode' => 'view',
        'getForAnneeScolaire' => 'view',
        'getDetails' => 'view',
        'getPlanDetails' => 'view',
        'getDocumentsUrls' => 'view',
        'getNonLusCount' => 'view',
        'getStats' => 'view',
        'statistiques' => 'view',
        'stats' => 'view',
        'nonLus' => 'view',
        'entrants' => 'view',
        'periodesEnCours' => 'view',
        'prochainesPeriodes' => 'view',
        'emploiDuTemps' => 'view',
        'calendrier' => 'view',
        'programme' => 'view',
        'annuaire' => 'view',
        'actu' => 'view',
        'ecole' => 'view',
        'admission' => 'view',
        'pedagogie' => 'view',
        'communication' => 'view',
        'contact' => 'view',
        'plans' => 'view',
        'planDetail' => 'view',
        'historique' => 'view',
        'archives' => 'view',
        'reussis' => 'view',
        'echoues' => 'view',
        'enAttente' => 'view',
        'parMode' => 'view',
        'active' => 'view',
        'expired' => 'view',
        'suspended' => 'view',
        'trial' => 'view',
        'expiringSoon' => 'view',
        'admins' => 'view',
        'profile' => 'view',
        'profil' => 'view',
        'parentIndex' => 'view',

        // ===== ACTIONS DE CRÉATION (CREATE) =====
        'create' => 'create',
        'creer' => 'create',
        'nouveau' => 'create',
        'ajouter' => 'create',
        'store' => 'create',
        'enregistrer' => 'create',
        'soumettre' => 'create',
        'storeMultiple' => 'create',
        'createMultiple' => 'create',
        'createDefault' => 'create',
        'registerPayment' => 'create',
        'generateMonthlyInvoices' => 'create',
        'generer' => 'create',
        'genererPeriodes' => 'create',
        'createFromDemand' => 'create',
        'duplicate' => 'create',

        // ===== ACTIONS DE MODIFICATION (EDIT) =====
        'edit' => 'edit',
        'editer' => 'edit',
        'modifier' => 'edit',
        'update' => 'edit',
        'mettreAJour' => 'edit',
        'updateMultiple' => 'edit',
        'updateSpeed' => 'edit',
        'massUpdate' => 'edit',
        'editMultiple' => 'edit',
        'editDirect' => 'edit',
        'massEditForm' => 'edit',
        'repondre' => 'edit',
        'reply' => 'edit',
        'repondreDirection' => 'edit',
        'assignerResponsable' => 'edit',
        'assignerRemplacant' => 'edit',
        'changerPlan' => 'edit',
        'prolonger' => 'edit',
        'updatePassword' => 'edit',
        'updateProfile' => 'edit',
        'changePassword' => 'edit',
        'forgotPassword' => 'edit',
        'resetPassword' => 'edit',

        // ===== ACTIONS DE SUPPRESSION (DELETE) =====
        'delete' => 'delete',
        'supprimer' => 'delete',
        'destroy' => 'delete',
        'effacer' => 'delete',
        'deleteMultiple' => 'delete',
        'massDelete' => 'delete',
        'forceDelete' => 'delete',
        'destroyDemand' => 'delete',

        // ===== ACTIONS D'EXPORT/IMPORT =====
        'export' => 'export',
        'exporter' => 'export',
        'telecharger' => 'export',
        'download' => 'export',
        'downloadReceipt' => 'export',
        'downloadLogo' => 'export',
        'downloadAgrement' => 'export',
        'downloadStatuts' => 'export',
        'downloadPieceJointe' => 'export',
        'exportAllBulletins' => 'export',
        'exportReleveNotes' => 'export',
        'generatePdf' => 'export',
        'genererPdfHoraire' => 'export',
        'genererFormulairePDF' => 'export',
        'pdf' => 'export',
        'releveNotesPDF' => 'export',
        'receipt' => 'export',
        'import' => 'import',
        'importer' => 'import',

        // ===== ACTIONS D'IMPRESSION =====
        'print' => 'print',
        'imprimer' => 'print',
        'imprimerRecu' => 'print',
        'imprimerRecusMultiple' => 'print',
        'previsualiserHoraire' => 'print',
        'apercuRecus' => 'print',

        // ===== ACTIONS DE TRAITEMENT =====
        'process' => 'process',
        'processManually' => 'process',
        'traiter' => 'process',
        'valider' => 'approve',
        'approuver' => 'approve',
        'rejeter' => 'reject',
        'refuser' => 'reject',
        'annuler' => 'cancel',
        'suspendre' => 'suspend',
        'resilier' => 'terminate',
        'activer' => 'activate',
        'reactiver' => 'activate',
        'desactiver' => 'deactivate',
        'archiver' => 'archive',
        'restaurer' => 'restore',
        'cloturer' => 'close',
        'justifier' => 'justify',
        'soumettreJustificatif' => 'justify',
        'validerJustificatif' => 'approve_justification',
        'refuserJustificatif' => 'reject_justification',
        'telechargerJustificatif' => 'download_justification',
        'coursARemplacer' => 'manage_replacement',
        'checkConflits' => 'check_conflicts',
        'verifierPaiementsEnRetard' => 'check_overdue',
        'checkExpired' => 'check_expired',
        'sendReminder' => 'send_reminder',
        'sendInvoice' => 'send_invoice',
        'envoyerRecu' => 'send_receipt',
        'envoyerImmediat' => 'send_now',
        'marquerLu' => 'mark_read',
        'marquerToutLu' => 'mark_all_read',
        'changerStatut' => 'change_status',
        'transferStudents' => 'transfer',
        'transferForm' => 'transfer',

        // ===== ACTIONS SPÉCIFIQUES AUX INSCRIPTIONS =====
        'showCredentials' => 'view_credentials',
        'sendCredentials' => 'send_credentials',
        'sendCredentialsEmail' => 'send_credentials',
        'envoyerIdentifiants' => 'send_credentials',

        // ===== ACTIONS POUR LES NOTES/BULLETINS =====
        'saisieNotes' => 'enter_grades',
        'storeNotes' => 'enter_grades',
        'publierResultats' => 'publish_results',
        'releveNotes' => 'view_grades',
        'noteDetails' => 'view_grades',
        'notesParMatiere' => 'view_grades',
        'notesParPeriode' => 'view_grades',

        // ===== ACTIONS POUR LES PAIEMENTS =====
        'annulerPaiement' => 'cancel_payment',
        'rembourser' => 'refund',
        'verifierReçu' => 'verify_receipt',

        // ===== ACTIONS POUR LES DEMANDES =====
        'showDemande' => 'view_request',
        'validerDemande' => 'approve_request',
        'refuserDemande' => 'reject_request',
        'demandesStats' => 'view_request_stats',
        'showDocuments' => 'view_documents',

        // ===== ACTIONS POUR LES ABONNEMENTS =====
        'history' => 'view_history',
        'checkExpired' => 'check_expired',

        // ===== ACTIONS D'AUTHENTIFICATION =====
        'showLoginForm' => 'login',
        'login' => 'login',
        'logout' => 'logout',
        'verifyToken' => 'verify_token',

        // ===== ACTIONS POUR LES RAPPORTS =====
        'rapportParEnseignant' => 'view_report',
        'rapportGlobal' => 'view_report',
        'previewRapportPdf' => 'preview_report',
        'telechargerRapportPdf' => 'download_report',
        'genererRapportAjax' => 'generate_report',

        // ===== ACTIONS DIVERSES =====
        'consistency' => 'check_consistency',
        'checkConsistency' => 'check_consistency',
        'checkProcessingStatus' => 'check_status',
        'verifier' => 'verify',
        'verify' => 'verify',
        'searchArchive' => 'search_archive',
        'getEnfantsArchives' => 'view_archived',
        'autocompleteArchives' => 'search_archive',
        'getProchainOrdre' => 'get_next_order',
        'genererCodeDepuisNom' => 'generate_code',
        'calculer' => 'calculate',
        'recalculer' => 'recalculate',
        'convert' => 'convert',
        'toggleActif' => 'toggle_active',
        'parMessage' => 'view_by_message',
        'accuses' => 'view_acknowledgments',
        'retirerResponsable' => 'remove_responsible',
        'historiqueStats' => 'view_history_stats',
        'getStatut' => 'get_status',
    ],

    /*
    |--------------------------------------------------------------------------
    | Permissions spéciales (actions qui ne suivent pas le pattern module.action)
    |--------------------------------------------------------------------------
    */
    'special_permissions' => [
        // Super Admin
        'superAdmin\DashboardController@index' => 'super_admin.access',
        'superAdmin\EtablissementController@*' => 'super_admin.etablissements',
        'superAdmin\PlanController@*' => 'super_admin.plans',
        'superAdmin\SouscriptionController@*' => 'super_admin.souscriptions',
        'superAdmin\FactureController@*' => 'super_admin.factures',
        'superAdmin\PaiementSouscriptionController@*' => 'super_admin.paiements',
        'superAdmin\UtilisateurController@*' => 'super_admin.utilisateurs',
        'superAdmin\PlateformeController@*' => 'super_admin.plateforme',
        'superAdmin\StatistiqueController@*' => 'super_admin.stats',
        
        // Dashboard
        'AdministrationDashboardController@index' => 'dashboard.admin.view',
        'EleveDashboardController@*' => 'dashboard.eleve.access',
        'EnseignantDashboardController@*' => 'dashboard.enseignant.access',
        'ParentDashboardController@*' => 'dashboard.parent.access',
        
        // Public
        'WelcomeController@*' => 'public.access',
        'public\DemandeInscriptionController@*' => 'public.inscriptions',
        
        // API
        'Api\MobileEleveController@*' => 'api.eleve.access',
    ],
];