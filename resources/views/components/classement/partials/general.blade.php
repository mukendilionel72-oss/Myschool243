{{-- resources/views/components/classement/partials/general.blade.php --}}

<div class="modal fade" id="classementGeneralModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 1200px;">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-gradient-primary text-white" style="background: linear-gradient(135deg, #2c3e50 0%, #1a2a3a 100%);">
                <h5 class="modal-title">
                    <i class="feather-trending-up me-2"></i>
                    Classement général de l'établissement
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <div class="modal-body p-4" style="max-height: 80vh; overflow-y: auto;">
                <!-- Filtres -->
                <div class="filter-section mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Année scolaire</label>
                            <select id="anneeScolaireGeneral" class="form-select">
                                <option value="">Toutes les années</option>
                                @foreach($anneesScolaires as $annee)
                                    <option value="{{ $annee->id }}">{{ $annee->annee }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Type de classement</label>
                            <select id="typeClassementGeneral" class="form-select">
                                <option value="annuel">Annuel</option>
                                <option value="semestre">Semestre</option>
                                <option value="periode">Période</option>
                            </select>
                        </div>
                        
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">&nbsp;</label>
                            <button id="chargerGeneralBtn" class="btn btn-primary w-100">
                                <i class="feather-search me-1"></i> Charger le classement
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Statistiques générales -->
                <div id="generalStatsContainer" class="row mb-4"></div>

                <!-- Tableau classement général -->
                <div class="card ranking-table">
                    <div class="card-header bg-light">
                        <h5 class="card-title mb-0">
                            <i class="feather-users me-2"></i> Classement des élèves
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr class="border-b">
                                        <th style="width: 80px;">Rang</th>
                                        <th style="width: 120px;">Matricule</th>
                                        <th>Élève</th>
                                        <th style="width: 200px;">Classe</th>
                                        <th style="width: 100px;">Pourcentage</th>
                                        <th style="width: 150px;">Mention</th>
                                        <th style="width: 100px;">Décision</th>
                                    </tr>
                                </thead>
                                <tbody id="generalTableBody">
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="feather-info me-2"></i> Sélectionnez les filtres et cliquez sur "Charger"
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                <div id="generalPagination" class="d-flex justify-content-center mt-3"></div>
            </div>
            
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="feather-x me-1"></i> Fermer
                </button>
                <button type="button" id="exportGeneralBtn" class="btn btn-success">
                    <i class="feather-download me-1"></i> Exporter CSV
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    let currentPageGeneral = 1;
    let currentFilters = {
        annee_scolaire_id: null,
        type: 'annuel'
    };

    // Charger le classement général
    function loadClassementGeneral(page = 1) {
        const anneeScolaireId = $('#anneeScolaireGeneral').val();
        const type = $('#typeClassementGeneral').val();
        
        currentFilters = {
            annee_scolaire_id: anneeScolaireId,
            type: type
        };
        
        $('#generalTableBody').html(`
            <tr>
                <td colspan="7" class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement du classement...</p>
                </td>
            </tr>
        `);
        
        $.ajax({
            url: '{{ route("admin.classements.general") }}',
            method: 'GET',
            data: {
                annee_scolaire_id: anneeScolaireId,
                type: type,
                page: page
            },
            success: function(response) {
                if (response.success) {
                    renderGeneralTable(response.data);
                    renderGeneralStats(response.stats);
                    renderPaginationGeneral(response);
                } else {
                    $('#generalTableBody').html(`
                        <tr>
                            <td colspan="7" class="text-center py-5 text-danger">
                                <i class="feather-alert-triangle me-2"></i> ${response.message || 'Erreur de chargement'}
                            </td>
                        </tr>
                    `);
                }
            },
            error: function(xhr) {
                $('#generalTableBody').html(`
                    <tr>
                        <td colspan="7" class="text-center py-5 text-danger">
                            <i class="feather-alert-triangle me-2"></i> Erreur lors du chargement du classement
                        </td>
                    </tr>
                `);
            }
        });
    }

    // Rendu du tableau de classement
    function renderGeneralTable(data) {
        if (!data || !data.length) {
            $('#generalTableBody').html(`
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <i class="feather-info me-2"></i> Aucun classement disponible
                    </td>
                </tr>
            `);
            return;
        }
        
        let html = '';
        data.forEach(function(item) {
            let rangClass = '';
            if (item.rang === 1) rangClass = 'rang-1';
            else if (item.rang === 2) rangClass = 'rang-2';
            else if (item.rang === 3) rangClass = 'rang-3';
            else rangClass = 'rang-normal';
            
            let mentionClass = getMentionClass(item.mention);
            let decisionColor = getDecisionColor(item.decision);
            let classeNom = item.classe_nom_complet || item.classe?.nom || 'N/A';
            
            html += `
                <tr>
                    <td><span class="rang-badge ${rangClass}">${item.rang}</span></td>
                    <td>${item.eleve?.matricule || '-'}</td>
                    <td class="fw-semibold">${item.eleve?.personne?.nom_complet || 'N/A'}</td>
                    <td>${classeNom}</td>
                    <td class="fw-bold">${item.pourcentage}%</td>
                    <td><span class="badge ${mentionClass}">${item.mention}</span></td>
                    <td><span class="badge bg-${decisionColor}">${item.decision}</span></td>
                </tr>
            `;
        });
        $('#generalTableBody').html(html);
    }

    // Rendu des statistiques
    function renderGeneralStats(stats) {
        if (!stats) return;
        
        let html = `
            <div class="col-md-3">
                <div class="stats-card text-center p-3 bg-light rounded">
                    <div class="stats-value h2 fw-bold">${stats.total_eleves || 0}</div>
                    <div class="stats-label text-muted">Total élèves</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center p-3 bg-light rounded">
                    <div class="stats-value h2 fw-bold">${stats.moyenne_generale || 0}%</div>
                    <div class="stats-label text-muted">Moyenne générale</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center p-3 bg-light rounded">
                    <div class="stats-value h2 fw-bold">${stats.meilleur_pourcentage || 0}%</div>
                    <div class="stats-label text-muted">Meilleur élève</div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stats-card text-center p-3 bg-light rounded">
                    <div class="stats-value h2 fw-bold">${stats.taux_reussite || 0}%</div>
                    <div class="stats-label text-muted">Taux de réussite</div>
                </div>
            </div>
        `;
        $('#generalStatsContainer').html(html);
    }

    // Rendu de la pagination
    function renderPaginationGeneral(response) {
        if (response.last_page <= 1) {
            $('#generalPagination').empty();
            return;
        }
        
        let html = '<nav><ul class="pagination justify-content-center">';
        
        if (response.current_page > 1) {
            html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">« Précédent</a></li>`;
        } else {
            html += `<li class="page-item disabled"><span class="page-link">« Précédent</span></li>`;
        }
        
        let start = Math.max(1, response.current_page - 2);
        let end = Math.min(response.last_page, response.current_page + 2);
        
        for (let i = start; i <= end; i++) {
            if (i === response.current_page) {
                html += `<li class="page-item active"><span class="page-link">${i}</span></li>`;
            } else {
                html += `<li class="page-item"><a class="page-link" href="#" data-page="${i}">${i}</a></li>`;
            }
        }
        
        if (response.current_page < response.last_page) {
            html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">Suivant »</a></li>`;
        } else {
            html += `<li class="page-item disabled"><span class="page-link">Suivant »</span></li>`;
        }
        
        html += '</ul></nav>';
        $('#generalPagination').html(html);
        
        // Événement de pagination
        $('#generalPagination .page-link').off('click').on('click', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            if (page) {
                currentPageGeneral = page;
                loadClassementGeneral(page);
            }
        });
    }

    // Obtenir la classe CSS pour la mention
    function getMentionClass(mention) {
        const classes = {
            'Elite': 'bg-success text-white',
            'Tres Grande Distinction': 'bg-info text-white',
            'Grande Distinction': 'bg-primary text-white',
            'Distinction': 'bg-secondary text-white',
            'Satisfaction': 'bg-warning text-dark',
            'Echec': 'bg-danger text-white'
        };
        return classes[mention] || 'bg-secondary text-white';
    }

    // Obtenir la couleur pour la décision
    function getDecisionColor(decision) {
        if (decision === 'Admis') return 'success';
        if (decision === 'Repechage') return 'warning';
        if (decision === 'Redouble') return 'info';
        return 'danger';
    }

    // Événement du bouton charger
    $('#chargerGeneralBtn').on('click', function() {
        currentPageGeneral = 1;
        loadClassementGeneral(1);
    });

    // Événement d'export CSV
    $('#exportGeneralBtn').on('click', function() {
        const params = new URLSearchParams();
        if (currentFilters.annee_scolaire_id) params.append('annee_scolaire_id', currentFilters.annee_scolaire_id);
        if (currentFilters.type) params.append('type', currentFilters.type);
        
        const url = '{{ route("admin.classements.export.general") }}?' + params.toString();
        window.open(url, '_blank');
    });

    // Chargement automatique si l'utilisateur a déjà des filtres
    if ($('#anneeScolaireGeneral').val()) {
        loadClassementGeneral(1);
    }
});
</script>

<style>
    .rang-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
    }
    
    .rang-1 {
        background: linear-gradient(135deg, #ffd700, #ffb347);
        color: #fff;
    }
    
    .rang-2 {
        background: linear-gradient(135deg, #c0c0c0, #a0a0a0);
        color: #fff;
    }
    
    .rang-3 {
        background: linear-gradient(135deg, #cd7f32, #b87333);
        color: #fff;
    }
    
    .rang-normal {
        background: #e9ecef;
        color: #495057;
    }
    
    .stats-card {
        transition: all 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }
</style>
@endpush