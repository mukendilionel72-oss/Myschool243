<!-- resources/views/components/plans/partials/plan-details-modal.blade.php -->
<div class="modal fade" id="planDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white py-2">
                <h5 class="modal-title text-white">
                    <i class="feather-info-circle me-2"></i>
                    Détails du plan
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" style="background-color: #f5f5f5;" id="planDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des détails...</p>
                </div>
            </div>
            <div class="modal-footer py-2">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Mapping des icônes
    const featureIcons = {
        'creation': 'plus-circle',
        'modification': 'edit-2',
        'gestion_active': 'toggle-right',
        'documents': 'file-text',
        'statistiques': 'bar-chart-2',
        'eleves': 'users',
        'parents': 'heart',
        'enseignants': 'user-check',
        'administratifs': 'briefcase',
        'preinscription': 'edit',
        'inscription_complete': 'check-circle',
        'validation': 'check-square',
        'paiement_frais': 'dollar-sign',
        'matricule': 'hash',
        'matieres': 'book-open',
        'cours': 'video',
        'emploi_temps': 'calendar',
        'salles': 'home',
        'types_evaluations': 'list',
        'saisie_notes': 'edit-3',
        'calcul_moyennes': 'trending-up',
        'import_excel': 'download-cloud',
        'graphiques': 'pie-chart',
        'alertes': 'bell',
        'analyse': 'activity',
        'consultation': 'eye',
        'impression_pdf': 'printer',
        'envoi_email': 'mail',
        'export_excel': 'file',
        'historique': 'clock',
        'personnalisation': 'settings',
        'appel_manuel': 'check-square',
        'appel_par_cours': 'book',
        'justification': 'message-square',
        'notifications': 'bell',
        'devises': 'dollar-sign',
        'frais': 'credit-card',
        'paiements_especes': 'coffee',
        'mobile_money': 'smartphone',
        'carte_bancaire': 'credit-card',
        'recus_pdf': 'file-text',
        'relances': 'refresh-cw',
        'rapports': 'pie-chart',
        'export_comptable': 'download',
        'directions': 'compass',
        'messages': 'message-circle',
        'echanges': 'repeat',
        'accuses': 'check',
        'annonces': 'megaphone',
        'pieces_jointes': 'paperclip',
        'notifications_sms': 'message-square',
        'notifications_email': 'mail',
        'roles': 'shield',
        'permissions': 'lock',
        'assignation': 'user-plus',
        'gestion_acces': 'key',
        'connexions': 'log-in',
        'profil': 'user',
        'mot_de_passe': 'key',
        'lignes': 'map',
        'gps': 'navigation',
        'menus': 'menu',
        'reservations': 'calendar',
        'credit': 'dollar-sign',
        'restrictions': 'alert-triangle',
        'catalogue': 'book',
        'emprunts': 'book-open',
        'retours': 'rotate-ccw',
        'qr_code': 'grid',
        'dashboard': 'monitor',
        'taux_reussite': 'trending-up',
        'evolution': 'activity',
        'projections': 'trending-up',
        'benchmark': 'bar-chart-2',
        'souscriptions': 'package',
        'factures': 'file-text',
        'paiements': 'credit-card',
        'coupons': 'tag'
    };

    const paymentLabels = {
        'carte_bancaire': 'Carte bancaire',
        'mobile_money': 'Mobile Money',
        'virement': 'Virement bancaire',
        'cash': 'Espèces'
    };

    const paymentIcons = {
        'carte_bancaire': 'credit-card',
        'mobile_money': 'smartphone',
        'virement': 'arrow-left-right',
        'cash': 'dollar-sign'
    };

    const supportLabels = {
        'standard': 'Standard',
        'prioritaire': 'Prioritaire',
        'dedie': 'Dédié'
    };

    $('.view-details').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        const planId = $(this).data('id');
        const modal = new bootstrap.Modal(document.getElementById('planDetailsModal'));
        
        $('#planDetailsContent').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2">Chargement des détails...</p>
            </div>
        `);
        
        modal.show();
        
        $.ajax({
            url: '/dashboard/super-admin/plans/show/' + planId,
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
                if (response.success) {
                    let plan = response.data || response;
                    if (!plan || !plan.id) {
                        $('#planDetailsContent').html(`<div class="alert alert-warning">Données du plan incomplètes.</div>`);
                        return;
                    }
                    const html = generatePlanDetailsHtml(plan);
                    $('#planDetailsContent').html(html);
                } else {
                    $('#planDetailsContent').html(`<div class="alert alert-danger">${response.message || 'Erreur lors du chargement.'}</div>`);
                }
            },
            error: function(xhr) {
                $('#planDetailsContent').html(`<div class="alert alert-danger">Erreur de chargement (${xhr.status})</div>`);
            }
        });
    });

    function generatePlanDetailsHtml(plan) {
        const badgeStatut = plan.actif ? '<span class="badge bg-success">Actif</span>' : '<span class="badge bg-secondary">Inactif</span>';
        const badgePopulaire = plan.est_populaire ? '<span class="badge bg-warning ms-2">Populaire</span>' : '';
        const badgeVisible = plan.visible_public ? '<span class="badge bg-info ms-2">Visible public</span>' : '<span class="badge bg-secondary ms-2">Masqué</span>';
        const supportLabel = supportLabels[plan.support_niveau] || plan.support_niveau || 'Standard';
        const couleurBadge = plan.couleur_hex || '#3454d1';
        const deviseCode = plan.devise?.code || 'CDF';
        
        // Modules
        let modulesHtml = '';
        const modulesList = plan.modules_inclus || [];
        if (modulesList.length > 0) {
            modulesList.forEach(module => {
                const icon = featureIcons[module] || 'check-circle';
                const label = module.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                modulesHtml += `<li class="mb-1"><i class="feather-${icon} text-success me-2"></i>${label}</li>`;
            });
        } else {
            modulesHtml = '<li class="text-muted"><i class="feather-info me-2"></i>Aucun module</li>';
        }
        
        // Modes de paiement
        let paiementHtml = '';
        const modesList = plan.modes_paiement_acceptes || [];
        if (modesList.length > 0) {
            modesList.forEach(mode => {
                const icon = paymentIcons[mode] || 'credit-card';
                const label = paymentLabels[mode] || mode;
                paiementHtml += `<li class="mb-1"><i class="feather-${icon} text-primary me-2"></i>${label}</li>`;
            });
        } else {
            paiementHtml = '<li class="text-muted"><i class="feather-info me-2"></i>Tous les modes</li>';
        }
        
        // Limites
        const stats = plan.statistiques || { souscriptions_count: 0, souscriptions_actives: 0, revenu_mensuel: 0 };
        
        return `
        <div class="plan-details">
            <!-- En-tête -->
            <div class="d-flex justify-content-between align-items-start mb-3 pb-2 border-bottom">
                <div>
                    <h5 class="mb-1">
                        <span style="display: inline-block; width: 10px; height: 10px; background-color: ${couleurBadge}; border-radius: 50%; margin-right: 6px;"></span>
                        ${plan.nom_plan || 'Plan sans nom'}
                    </h5>
                    <div>
                        ${badgeStatut} ${badgePopulaire} ${badgeVisible}
                        <span class="ms-2 text-muted small">Code: ${plan.code_plan || 'N/A'}</span>
                    </div>
                </div>
                <div class="text-end">
                    <h4 class="mb-0 text-primary">${formatNumber(plan.prix_mensuel || 0)} ${deviseCode}<small class="fs-6 text-muted">/mois</small></h4>
                    ${plan.prix_annuel ? `<small class="text-muted">Annuel: ${formatNumber(plan.prix_annuel)} ${deviseCode}</small>` : ''}
                </div>
            </div>
            
            <!-- Onglets -->
            <ul class="nav nav-tabs mb-3" id="planTabs" role="tablist">
                <li class="nav-item">
                    <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info-tab-pane" type="button" role="tab">
                        <i class="feather-info me-1"></i>Infos
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="limits-tab" data-bs-toggle="tab" data-bs-target="#limits-tab-pane" type="button" role="tab">
                        <i class="feather-sliders me-1"></i>Limites
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="modules-tab" data-bs-toggle="tab" data-bs-target="#modules-tab-pane" type="button" role="tab">
                        <i class="feather-package me-1"></i>Modules
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment-tab-pane" type="button" role="tab">
                        <i class="feather-credit-card me-1"></i>Paiements
                    </button>
                </li>
                <li class="nav-item">
                    <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats-tab-pane" type="button" role="tab">
                        <i class="feather-bar-chart-2 me-1"></i>Statistiques
                    </button>
                </li>
            </ul>
            
            <div class="tab-content">
                <!-- Onglet Infos -->
                <div class="tab-pane fade show active" id="info-tab-pane" role="tabpanel">
                    <div class="row">
                        <div class="col-12 mb-2">
                            <strong><i class="feather-file-text me-1"></i>Description</strong>
                            <p class="mb-0 mt-1 small">${plan.description || 'Aucune description'}</p>
                        </div>
                        <div class="col-6">
                            <strong><i class="feather-tag me-1"></i>Badge</strong>
                            <p class="mb-0 mt-1 small">${plan.badge_texte || 'Aucun badge'}</p>
                        </div>
                        <div class="col-6">
                            <strong><i class="feather-star me-1"></i>Support</strong>
                            <p class="mb-0 mt-1 small">${supportLabel}</p>
                        </div>
                        <div class="col-6 mt-2">
                            <strong><i class="feather-clock me-1"></i>Période essai</strong>
                            <p class="mb-0 mt-1 small">${plan.periode_essai_jours > 0 ? plan.periode_essai_jours + ' jours' : 'Aucune'}</p>
                        </div>
                        <div class="col-6 mt-2">
                            <strong><i class="feather-calendar me-1"></i>Dates</strong>
                            <p class="mb-0 mt-1 small">Créé: ${plan.dates?.created_at || 'N/A'}<br>Modifié: ${plan.dates?.updated_at || 'N/A'}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Limites -->
                <div class="tab-pane fade" id="limits-tab-pane" role="tabpanel">
                    <div class="row">
                        <div class="col-6">
                            <div class="card bg-white mb-2">
                                <div class="card-body py-2">
                                    <i class="feather-users text-primary me-1"></i>
                                    <strong>Max élèves</strong>
                                    <span class="float-end">${plan.max_eleves || 'Illimité'}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-white mb-2">
                                <div class="card-body py-2">
                                    <i class="feather-user-check text-primary me-1"></i>
                                    <strong>Max enseignants</strong>
                                    <span class="float-end">${plan.max_enseignants || 'Illimité'}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-white mb-2">
                                <div class="card-body py-2">
                                    <i class="feather-book-open text-primary me-1"></i>
                                    <strong>Max classes</strong>
                                    <span class="float-end">${plan.max_classes || 'Illimité'}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card bg-white mb-2">
                                <div class="card-body py-2">
                                    <i class="feather-hard-drive text-primary me-1"></i>
                                    <strong>Stockage</strong>
                                    <span class="float-end">${plan.stockage_max_mb ? plan.stockage_max_mb + ' Mo' : 'Illimité'}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Modules -->
                <div class="tab-pane fade" id="modules-tab-pane" role="tabpanel">
                    <div class="row">
                        <div class="col-12">
                            <div class="bg-white p-2 rounded" style="max-height: 200px; overflow-y: auto;">
                                <ul class="list-unstyled mb-0">
                                    ${modulesHtml}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Paiements -->
                <div class="tab-pane fade" id="payment-tab-pane" role="tabpanel">
                    <div class="row">
                        <div class="col-12">
                            <div class="bg-white p-2 rounded">
                                <ul class="list-unstyled mb-0">
                                    ${paiementHtml}
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Onglet Statistiques -->
                <div class="tab-pane fade" id="stats-tab-pane" role="tabpanel">
                    <div class="row">
                        <div class="col-4">
                            <div class="card bg-white text-center">
                                <div class="card-body py-2">
                                    <h5 class="mb-0">${stats.souscriptions_count || 0}</h5>
                                    <small class="text-muted">Total</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card bg-white text-center">
                                <div class="card-body py-2">
                                    <h5 class="mb-0">${stats.souscriptions_actives || 0}</h5>
                                    <small class="text-muted">Actives</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="card bg-white text-center">
                                <div class="card-body py-2">
                                    <h5 class="mb-0">${formatNumber(stats.revenu_mensuel || 0)}</h5>
                                    <small class="text-muted">Revenu/mois</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    ${plan.dernieres_souscriptions && plan.dernieres_souscriptions.length > 0 ? `
                    <div class="mt-3">
                        <strong class="small">Dernières souscriptions</strong>
                        <div class="bg-white p-2 rounded mt-1" style="max-height: 150px; overflow-y: auto;">
                            <table class="table table-sm mb-0">
                                <thead>
                                    <tr><th>Établissement</th><th>Début</th><th>Statut</th></tr>
                                </thead>
                                <tbody>
                                    ${plan.dernieres_souscriptions.slice(0, 3).map(s => `
                                    <tr>
                                        <td class="small">${s.etablissement || 'N/A'}</td>
                                        <td class="small">${s.date_debut || 'N/A'}</td>
                                        <td><span class="badge bg-${s.statut === 'active' ? 'success' : 'secondary'}">${s.statut || 'N/A'}</span></td>
                                    </tr>
                                    `).join('')}
                                </tbody>
                            </table>
                        </div>
                    </div>
                    ` : ''}
                </div>
            </div>
        </div>`;
    }
    
    function formatNumber(number) {
        if (!number && number !== 0) return '0';
        return new Intl.NumberFormat('fr-FR').format(number);
    }
});
</script>
@endpush