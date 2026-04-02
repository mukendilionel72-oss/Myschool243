<?php
// database/seeders/RolePermissionSeeder.php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\Permission;
use App\Models\Etablissement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Désactiver les contraintes
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        
        // Vider les tables (optionnel, selon tes besoins)
        Permission::truncate();
        DB::table('role_has_permissions')->truncate();
        
        // ==========================================
        // 1. CRÉATION DE TOUTES LES PERMISSIONS
        // Basé sur TES contrôleurs
        // ==========================================
        $permissions = [
            // ========================================
            // ABSENCES ÉLÈVES
            // ========================================
            'view_absences',
            'create_absences',
            'edit_absences',
            'delete_absences',
            'validate_absences',
            'justify_absences',
            'export_absences',
            'import_absences',
            'stats_absences',
            'search_absences',
            'parent_view_absences',
            'download_justificatif',
            
            // ========================================
            // ABSENCES ENSEIGNANTS
            // ========================================
            'view_absences_enseignants',
            'create_absences_enseignants',
            'edit_absences_enseignants',
            'delete_absences_enseignants',
            'validate_absences_enseignants',
            'export_absences_enseignants',
            'rapport_absences_enseignants',
            'stats_absences_enseignants',
            'search_absences_enseignants',
            
            // ========================================
            // ACCUSÉS RÉCEPTION
            // ========================================
            'view_accuses',
            'mark_read_accuses',
            'stats_accuses',
            'delete_accuses',
            
            // ========================================
            // ANNÉES SCOLAIRES
            // ========================================
            'view_annees',
            'create_annees',
            'edit_annees',
            'delete_annees',
            'archive_annees',
            'restore_annees',
            'activate_annees',
            'export_annees',
            'import_annees',
            'stats_annees',
            'search_annees',
            'generate_next_annees',
            'check_consistency_annees',
            'quick_filter_annees',
            
            // ========================================
            // BULLETINS
            // ========================================
            'view_bulletins',
            'create_bulletins',
            'edit_bulletins',
            'delete_bulletins',
            'validate_bulletins',
            'generate_bulletins',
            'publish_bulletins',
            'download_bulletins',
            'export_bulletins',
            'parent_view_bulletins',
            'stats_bulletins',
            'search_bulletins',
            'generate_periode_bulletins',
            
            // ========================================
            // CLASSES
            // ========================================
            'view_classes',
            'create_classes',
            'edit_classes',
            'delete_classes',
            'archive_classes',
            'restore_classes',
            'activate_classes',
            'deactivate_classes',
            'export_classes',
            'import_classes',
            'transfer_students',
            'view_historique_classes',
            'duplicate_classes',
            'stats_classes',
            'search_classes',
            'get_options_sections',
            'mass_activate_classes',
            'mass_deactivate_classes',
            'delete_historique_classes',
            
            // ========================================
            // COMMUNICATIONS
            // ========================================
            'view_communications',
            'create_communications',
            'edit_communications',
            'delete_communications',
            'send_communications',
            'view_accuses_communications',
            'export_communications',
            'stats_communications',
            'search_communications',
            
            // ========================================
            // COURS
            // ========================================
            'view_cours',
            'create_cours',
            'edit_cours',
            'delete_cours',
            'archive_cours',
            'restore_cours',
            'check_conflits_cours',
            'view_emploi_temps',
            'generate_horaire',
            'export_horaire',
            'cancel_cours',
            'assign_remplacant',
            'view_cours_remplacement',
            'duplicate_cours',
            'stats_cours',
            'search_cours',
            'preview_horaire',
            
            // ========================================
            // DEVISES
            // ========================================
            'view_devises',
            'create_devises',
            'edit_devises',
            'delete_devises',
            'activate_devises',
            'deactivate_devises',
            'update_taux_devises',
            'convert_devises',
            'export_devises',
            'import_devises',
            'stats_devises',
            'search_devises',
            'view_historique_taux',
            'check_consistency_devises',
            'generate_default_devises',
            
            // ========================================
            // DIRECTIONS
            // ========================================
            'view_directions',
            'create_directions',
            'edit_directions',
            'delete_directions',
            'activate_directions',
            'deactivate_directions',
            'assign_responsable',
            'remove_responsable',
            'stats_directions',
            'search_directions',
            'get_liste_directions',
            
            // ========================================
            // ÉCHANGES DIRECTION
            // ========================================
            'view_echanges',
            'reply_echanges',
            'mark_read_echanges',
            'delete_echanges',
            'download_piece_jointe',
            
            // ========================================
            // ÉLÈVES
            // ========================================
            'view_eleves',
            'create_eleves',
            'edit_eleves',
            'delete_eleves',
            'archive_eleves',
            'reactivate_eleves',
            'export_eleves',
            'import_eleves',
            'autocomplete_eleves',
            'quick_filter_eleves',
            'mass_edit_eleves',
            'mass_update_eleves',
            'mass_archive_eleves',
            'mass_reactivate_eleves',
            'view_details_eleves',
            
            // ========================================
            // DASHBOARD ÉLÈVE
            // ========================================
            'eleve_view_dashboard',
            'eleve_view_emploi_temps',
            'eleve_edit_profil',
            'eleve_view_notes',
            'eleve_view_absences',
            'eleve_view_bulletins',
            'eleve_view_paiements',
            'eleve_view_releve_notes',
            'eleve_export_releve_notes',
            'eleve_download_bulletins',
            
            // ========================================
            // ENSEIGNANTS
            // ========================================
            'view_enseignants',
            'create_enseignants',
            'edit_enseignants',
            'delete_enseignants',
            'archive_enseignants',
            'reactivate_enseignants',
            'export_enseignants',
            'import_enseignants',
            'quick_filter_enseignants',
            'mass_edit_enseignants',
            'mass_update_enseignants',
            'mass_archive_enseignants',
            'mass_reactivate_enseignants',
            'reset_password_enseignants',
            'duplicate_enseignants',
            'view_historique_enseignants',
            'search_archive_enseignants',
            'stats_enseignants',
            'search_enseignants',
            
            // ========================================
            // DASHBOARD ENSEIGNANT
            // ========================================
            'enseignant_view_dashboard',
            
            // ========================================
            // ÉVALUATIONS
            // ========================================
            'view_evaluations',
            'create_evaluations',
            'edit_evaluations',
            'delete_evaluations',
            'export_evaluations',
            'import_evaluations',
            'stats_evaluations',
            'search_evaluations',
            'saisie_notes_evaluations',
            
            // ========================================
            // ÉVÉNEMENTS
            // ========================================
            'view_evenements',
            'create_evenements',
            'edit_evenements',
            'delete_evenements',
            'archive_evenements',
            'restore_evenements',
            'force_delete_evenements',
            'export_evenements',
            'import_evenements',
            'quick_filter_evenements',
            'mass_delete_evenements',
            'stats_evenements',
            'search_evenements',
            
            // ========================================
            // FRAIS SCOLAIRES
            // ========================================
            'view_frais',
            'create_frais',
            'edit_frais',
            'delete_frais',
            'desactiver_frais',
            'reactiver_frais',
            'export_frais',
            'import_frais',
            'duplicate_frais',
            'view_historique_frais',
            'mass_desactiver_frais',
            'mass_reactiver_frais',
            'stats_frais',
            'search_frais',
            'get_tranches_frais',
            
            // ========================================
            // IMPRESSION
            // ========================================
            'print_recu',
            'print_recus_multiple',
            'preview_recus',
            
            // ========================================
            // INSCRIPTIONS
            // ========================================
            'view_inscriptions',
            'create_inscriptions',
            'edit_inscriptions',
            'delete_inscriptions',
            'validate_inscriptions',
            'process_inscriptions',
            'view_credentials_inscriptions',
            'send_credentials_email',
            'export_inscriptions',
            'import_inscriptions',
            'generate_pdf_inscriptions',
            
            // ========================================
            // MATIÈRES
            // ========================================
            'view_matieres',
            'create_matieres',
            'edit_matieres',
            'delete_matieres',
            'archive_matieres',
            'reactivate_matieres',
            'export_matieres',
            'import_matieres',
            'duplicate_matieres',
            'view_historique_matieres',
            'mass_archive_matieres',
            'mass_reactivate_matieres',
            'stats_matieres',
            'search_matieres',
            
            // ========================================
            // MESSAGES DIRECTION
            // ========================================
            'view_messages',
            'create_messages',
            'reply_messages',
            'change_status_messages',
            'view_entrants_messages',
            'download_piece_jointe_messages',
            'get_non_lus_messages',
            'search_messages',
            'get_conversations',
            
            // ========================================
            // NOTES
            // ========================================
            'view_notes',
            'create_notes',
            'edit_notes',
            'delete_notes',
            'validate_notes',
            'export_notes',
            'import_notes',
            'stats_notes',
            'search_notes',
            'get_notes_eleve',
            
            // ========================================
            // NOTIFICATIONS
            // ========================================
            'view_notifications',
            'mark_read_notifications',
            'delete_notifications',
            'mass_mark_read_notifications',
            'mass_delete_notifications',
            'get_unread_count',
            
            // ========================================
            // PAIEMENTS
            // ========================================
            'view_paiements',
            'create_paiements',
            'edit_paiements',
            'delete_paiements',
            'validate_paiements',
            'annuler_paiements',
            'export_paiements',
            'import_paiements',
            'duplicate_paiements',
            'print_recu_paiements',
            'print_recus_multiple_paiements',
            'verify_paiements',
            'check_retards_paiements',
            'stats_paiements',
            'search_paiements',
            'get_eleve_info_paiements',
            
            // ========================================
            // PARENTS
            // ========================================
            'view_parents',
            'create_parents',
            'edit_parents',
            'delete_parents',
            'export_parents',
            'import_parents',
            'autocomplete_parents',
            'view_archives_parents',
            'get_enfants_parents',
            'autocomplete_archives_parents',
            
            // ========================================
            // DASHBOARD PARENT
            // ========================================
            'parent_view_dashboard',
            
            // ========================================
            // PÉRIODES SCOLAIRES
            // ========================================
            'view_periodes',
            'create_periodes',
            'edit_periodes',
            'delete_periodes',
            'activate_periodes',
            'cloturer_periodes',
            'archive_periodes',
            'restore_periodes',
            'generate_periodes',
            'export_periodes',
            'import_periodes',
            'stats_periodes',
            'search_periodes',
            'view_historique_periodes',
            'get_for_annee_periodes',
            
            // ========================================
            // POURCENTAGES
            // ========================================
            'view_pourcentages',
            'create_pourcentages',
            'edit_pourcentages',
            'delete_pourcentages',
            'recalculer_pourcentages',
            'export_pourcentages',
            'filter_pourcentages',
            
            // ========================================
            // RAPPORTS FINANCE
            // ========================================
            'view_rapports_finance',
            'export_pdf_rapports',
            'export_csv_rapports',
            'print_selected_paiements',
            'generate_ajax_rapports',
            'preview_pdf_rapports',
            'download_pdf_rapports',
            'export_excel_frais',
            'autocomplete_eleves_rapports',
            
            // ========================================
            // SEMESTRES
            // ========================================
            'view_semestres',
            'create_semestres',
            'edit_semestres',
            'delete_semestres',
            'export_semestres',
            'import_semestres',
            'stats_semestres',
            'search_semestres',
            'quick_filter_semestres',
            'get_all_for_select',
            
            // ========================================
            // STRUCTURE PÉDAGOGIQUE
            // ========================================
            'view_niveaux',
            'create_niveaux',
            'edit_niveaux',
            'delete_niveaux',
            'view_sections',
            'create_sections',
            'edit_sections',
            'delete_sections',
            'view_options',
            'create_options',
            'edit_options',
            'delete_options',
            'get_options_by_section',
            'get_sections_list',
            'get_niveaux_list',
            'generate_code',
            'get_prochain_ordre',
            'stats_structure',
            
            // ========================================
            // SUPER ADMIN - ÉTABLISSEMENTS
            // ========================================
            'super_admin_view_etablissements',
            'super_admin_create_etablissements',
            'super_admin_edit_etablissements',
            'super_admin_delete_etablissements',
            'super_admin_suspendre_etablissements',
            'super_admin_activer_etablissements',
            'super_admin_view_demandes',
            'super_admin_validate_demandes',
            'super_admin_refuser_demandes',
            'super_admin_download_documents',
            'super_admin_stats_demandes',
            'super_admin_create_from_demand',
            'super_admin_destroy_demand',
            
            // ========================================
            // SUPER ADMIN - FACTURES
            // ========================================
            'super_admin_view_factures',
            'super_admin_generate_factures',
            
            // ========================================
            // SUPER ADMIN - PAIEMENTS SOUSCRIPTION
            // ========================================
            'super_admin_view_paiements_souscription',
            'super_admin_view_reussis',
            'super_admin_view_echoues',
            'super_admin_view_en_attente',
            'super_admin_view_par_mode',
            'super_admin_create_paiement',
            'super_admin_register_paiement',
            'super_admin_view_recu',
            'super_admin_download_recu',
            'super_admin_validate_paiement',
            'super_admin_refuser_paiement',
            'super_admin_rembourser_paiement',
            'super_admin_send_recu',
            'super_admin_stats_paiements',
            
            // ========================================
            // SUPER ADMIN - PLANS
            // ========================================
            'super_admin_view_plans',
            'super_admin_create_plans',
            'super_admin_edit_plans',
            'super_admin_toggle_plans',
            
            // ========================================
            // SUPER ADMIN - PLATEFORME
            // ========================================
            'super_admin_view_plateforme',
            'super_admin_create_plateforme',
            'super_admin_edit_plateforme',
            'super_admin_delete_plateforme',
            
            // ========================================
            // SUPER ADMIN - SOUSCRIPTIONS
            // ========================================
            'super_admin_view_souscriptions',
            'super_admin_view_active',
            'super_admin_view_expired',
            'super_admin_view_suspended',
            'super_admin_view_trial',
            'super_admin_create_souscription',
            'super_admin_view_history',
            'super_admin_suspendre_souscription',
            'super_admin_activer_souscription',
            'super_admin_resilier_souscription',
            'super_admin_changer_plan',
            'super_admin_prolonger_souscription',
            'super_admin_send_reminder',
            'super_admin_send_invoice',
            'super_admin_view_expiring_soon',
            'super_admin_generate_invoices',
            'super_admin_check_expired',
            
            // ========================================
            // SUPER ADMIN - STATISTIQUES
            // ========================================
            'super_admin_view_stats',
            
            // ========================================
            // SUPER ADMIN - UTILISATEURS
            // ========================================
            'super_admin_view_utilisateurs',
            'super_admin_view_admins',
            'super_admin_view_profile',
            'super_admin_create_utilisateur',
            'super_admin_edit_utilisateur',
            'super_admin_update_password',
            'super_admin_update_profile',
            'super_admin_activer_utilisateur',
            'super_admin_desactiver_utilisateur',
            
            // ========================================
            // TRIMESTRES
            // ========================================
            'view_trimestres',
            'create_trimestres',
            'edit_trimestres',
            'delete_trimestres',
            'cloturer_trimestres',
            'activer_trimestres',
            'generate_trimestres',
            'export_trimestres',
            'import_trimestres',
            'stats_trimestres',
            'search_trimestres',
            'quick_filter_trimestres',
            'view_prochaines_periodes',
            'view_periodes_en_cours',
            
            // ========================================
            // TYPE ÉVALUATIONS
            // ========================================
            'view_types_evaluations',
            'create_types_evaluations',
            'edit_types_evaluations',
            'delete_types_evaluations',
            'desactiver_types_evaluations',
            'reactiver_types_evaluations',
            'export_types_evaluations',
            'import_types_evaluations',
            'duplicate_types_evaluations',
            'view_historique_types',
            'mass_desactiver_types',
            'mass_reactiver_types',
            'create_default_types',
            'stats_types_evaluations',
            'search_types_evaluations',
            'quick_filter_types',
            'get_details_types',
            
            // ========================================
            // WELCOME / PUBLIC
            // ========================================
            'public_view_welcome',
            'public_view_plans',
            'public_view_plan_detail',
            'public_download_formulaire',
            'public_view_contact',
            'public_view_ecole',
            'public_view_admission',
            'public_view_pedagogie',
            'public_view_actu',
            'public_view_communication',
            'public_view_calendrier',
            'public_view_programme',
            'public_view_annuaire',
            
            // ========================================
            // DEMANDE INSCRIPTION PUBLIQUE
            // ========================================
            'public_submit_demande',
            'public_view_merci',
            'public_get_plan_details',
            
            // ========================================
            // PROFIL ADMIN
            // ========================================
            'admin_edit_profil',
            'admin_update_profil',
            'admin_delete_photo',
            
            // ========================================
            // DASHBOARD ADMINISTRATION
            // ========================================
            'admin_view_dashboard',
            
            // ========================================
            // LOGIN / AUTH
            // ========================================
            'view_login',
            'perform_login',
            'perform_logout',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                ['guard_name' => 'web']
            );
        }

        // Récupérer toutes les permissions créées
        $allPermissions = Permission::pluck('id')->toArray();

        // ==========================================
        // 2. CRÉATION DU SUPER ADMIN (GLOBAL)
        // ==========================================
        $superAdmin = Role::firstOrCreate(
            ['code_role' => 'SUPER_ADMIN'],
            [
                'nom_role' => 'Super Administrateur',
                'description' => 'Accès total à toute la plateforme',
                'niveau_hierarchique' => 100,
                'etablissement_id' => null,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );
        $superAdmin->permissions()->sync($allPermissions);

        // ==========================================
        // 3. CRÉATION DES RÔLES PAR ÉTABLISSEMENT
        // ==========================================
        $etablissements = Etablissement::all();

        if ($etablissements->isEmpty()) {
            $this->command->warn('⚠️ Aucun établissement trouvé. Les rôles par établissement ne seront pas créés.');
        } else {
            foreach ($etablissements as $etablissement) {
                $this->createEtablissementRoles($etablissement);
            }
        }

        // Réactiver les contraintes
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        $this->command->info('✅ Rôles et permissions créés avec succès !');
        $this->command->info('📊 Total permissions : ' . count($permissions));
        $this->command->info('🏫 Établissements traités : ' . $etablissements->count());
    }

    private function createEtablissementRoles($etablissement)
    {
        $this->command->info("Création des rôles pour : {$etablissement->nom}");

        // ==========================================
        // ADMIN_ECOLE
        // ==========================================
        $adminEcole = Role::firstOrCreate(
            [
                'code_role' => 'ADMIN_ECOLE',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Admin École',
                'description' => 'Administration complète de l\'établissement',
                'niveau_hierarchique' => 90,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        // Toutes les permissions SAUF super_admin_*
        $adminPermissions = Permission::whereNotIn('name', function($query) {
            $query->select('name')->from('permissions')
                  ->where('name', 'like', 'super_admin_%');
        })->pluck('id')->toArray();
        
        $adminEcole->permissions()->sync($adminPermissions);

        // ==========================================
        // DIRECTEUR
        // ==========================================
        $directeur = Role::firstOrCreate(
            [
                'code_role' => 'DIRECTEUR',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Directeur',
                'description' => 'Direction pédagogique',
                'niveau_hierarchique' => 80,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $directeurPermissions = Permission::whereIn('name', [
            'view_eleves', 'view_enseignants', 'view_classes',
            'view_matieres', 'view_cours', 'view_evaluations',
            'view_notes', 'validate_notes', 'view_absences',
            'view_absences_enseignants', 'view_bulletins',
            'validate_bulletins', 'publish_bulletins',
            'view_rapports_notes', 'view_rapports_absences',
            'view_communications', 'create_communications',
            'view_evenements', 'create_evenements',
            'assign_titulaire', 'view_periodes', 'view_trimestres',
            'view_semestres', 'view_pourcentages',
            'recalculer_pourcentages', 'view_emploi_temps',
            'stats_absences', 'stats_notes', 'stats_bulletins',
            'search_eleves', 'search_enseignants', 'search_classes'
        ])->pluck('id')->toArray();
        
        $directeur->permissions()->sync($directeurPermissions);

        // ==========================================
        // COMPTABLE
        // ==========================================
        $comptable = Role::firstOrCreate(
            [
                'code_role' => 'COMPTABLE',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Comptable',
                'description' => 'Gestion financière',
                'niveau_hierarchique' => 70,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $comptablePermissions = Permission::whereIn('name', [
            'view_paiements', 'create_paiements', 'edit_paiements',
            'validate_paiements', 'annuler_paiements', 'view_frais',
            'create_frais', 'edit_frais', 'delete_frais',
            'desactiver_frais', 'reactiver_frais',
            'view_rapports_finance', 'export_pdf_rapports',
            'export_csv_rapports', 'print_selected_paiements',
            'generate_ajax_rapports', 'preview_pdf_rapports',
            'download_pdf_rapports', 'export_excel_frais',
            'view_devises', 'create_devises', 'edit_devises',
            'update_taux_devises', 'convert_devises',
            'print_recu', 'print_recus_multiple', 'preview_recus',
            'view_eleves', 'view_inscriptions', 'autocomplete_eleves',
            'stats_paiements', 'search_paiements', 'export_paiements',
            'check_retards_paiements', 'get_eleve_info_paiements',
            'duplicate_paiements', 'verify_paiements'
        ])->pluck('id')->toArray();
        
        $comptable->permissions()->sync($comptablePermissions);

        // ==========================================
        // SECRETAIRE
        // ==========================================
        $secretaire = Role::firstOrCreate(
            [
                'code_role' => 'SECRETAIRE',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Secrétaire',
                'description' => 'Gestion administrative et inscriptions',
                'niveau_hierarchique' => 60,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $secretairePermissions = Permission::whereIn('name', [
            'view_inscriptions', 'create_inscriptions', 'edit_inscriptions',
            'validate_inscriptions', 'process_inscriptions',
            'view_credentials_inscriptions', 'send_credentials_email',
            'export_inscriptions', 'generate_pdf_inscriptions',
            'view_eleves', 'create_eleves', 'edit_eleves',
            'archive_eleves', 'reactivate_eleves', 'export_eleves',
            'autocomplete_eleves', 'view_parents', 'create_parents',
            'edit_parents', 'export_parents', 'autocomplete_parents',
            'view_enfants_parents', 'view_classes', 'view_annees',
            'view_periodes', 'view_trimestres', 'view_semestres',
            'view_communications', 'create_communications',
            'view_accuses_communications', 'view_absences',
            'create_absences', 'justify_absences',
            'view_utilisateurs', 'search_inscriptions',
            'quick_filter_eleves', 'mass_edit_eleves'
        ])->pluck('id')->toArray();
        
        $secretaire->permissions()->sync($secretairePermissions);

        // ==========================================
        // CENSEUR
        // ==========================================
        $censeur = Role::firstOrCreate(
            [
                'code_role' => 'CENSEUR',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Censeur',
                'description' => 'Discipline et suivi pédagogique',
                'niveau_hierarchique' => 65,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $censeurPermissions = Permission::whereIn('name', [
            'view_absences', 'validate_absences', 'justify_absences',
            'view_absences_enseignants', 'validate_absences_enseignants',
            'view_notes', 'view_eleves', 'view_enseignants',
            'view_classes', 'view_evenements', 'create_evenements',
            'edit_evenements', 'view_communications',
            'create_communications', 'view_absences',
            'export_absences', 'stats_absences', 'search_absences',
            'download_justificatif', 'view_emploi_temps',
            'view_cours', 'view_evaluations'
        ])->pluck('id')->toArray();
        
        $censeur->permissions()->sync($censeurPermissions);

        // ==========================================
        // ENSEIGNANT
        // ==========================================
        $enseignant = Role::firstOrCreate(
            [
                'code_role' => 'ENSEIGNANT',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Enseignant',
                'description' => 'Corps enseignant',
                'niveau_hierarchique' => 50,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $enseignantPermissions = Permission::whereIn('name', [
            'view_eleves', 'view_classes', 'view_matieres',
            'view_cours', 'view_evaluations', 'view_notes',
            'create_notes', 'edit_notes', 'view_absences',
            'create_absences', 'view_communications',
            'view_evenements', 'view_emploi_temps',
            'enseignant_view_dashboard', 'search_eleves',
            'get_notes_eleve', 'export_notes', 'saisie_notes_evaluations'
        ])->pluck('id')->toArray();
        
        $enseignant->permissions()->sync($enseignantPermissions);

        // ==========================================
        // PARENT
        // ==========================================
        $parent = Role::firstOrCreate(
            [
                'code_role' => 'PARENT',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Parent',
                'description' => 'Parent d\'élève',
                'niveau_hierarchique' => 30,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $parentPermissions = Permission::whereIn('name', [
            'parent_view_dashboard',
            'parent_view_absences',
            'justify_absences',
            'view_notes',
            'get_notes_eleve',
            'view_bulletins',
            'parent_view_bulletins',
            'download_bulletins',
            'view_communications',
            'view_evenements',
            'view_emploi_temps',
            'view_absences',
            'view_paiements',
            'print_recu',
            'view_eleves',
            'get_enfants_parents'
        ])->pluck('id')->toArray();
        
        $parent->permissions()->sync($parentPermissions);

        // ==========================================
        // ELEVE
        // ==========================================
        $eleve = Role::firstOrCreate(
            [
                'code_role' => 'ELEVE',
                'etablissement_id' => $etablissement->id
            ],
            [
                'nom_role' => 'Élève',
                'description' => 'Élève',
                'niveau_hierarchique' => 20,
                'actif' => true,
                'guard_name' => 'web'
            ]
        );

        $elevePermissions = Permission::whereIn('name', [
            'eleve_view_dashboard',
            'eleve_view_emploi_temps',
            'eleve_edit_profil',
            'eleve_view_notes',
            'eleve_view_absences',
            'eleve_view_bulletins',
            'eleve_view_paiements',
            'eleve_view_releve_notes',
            'eleve_export_releve_notes',
            'eleve_download_bulletins',
            'view_communications',
            'view_evenements',
            'view_notes',
            'view_absences',
            'view_bulletins'
        ])->pluck('id')->toArray();
        
        $eleve->permissions()->sync($elevePermissions);

        $this->command->info("   ✅ 9 rôles créés pour {$etablissement->nom}");
    }
}