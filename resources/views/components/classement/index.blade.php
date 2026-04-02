{{-- resources/views/components/classement/index.blade.php --}}

@extends('base')

@section('title')
    Gestion des classements - SchoolApp RDC
@endsection

@section('styles')
    <style>
        /* Styles pour les onglets */
        .nav-tabs-custom {
            border-bottom: 2px solid #e9ecef;
        }
        
        .nav-tabs-custom .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 12px 20px;
            position: relative;
            transition: all 0.3s ease;
        }
        
        .nav-tabs-custom .nav-link:hover {
            color: #3454d1;
            background-color: transparent;
        }
        
        .nav-tabs-custom .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 3px solid #3454d1;
        }
        
        .nav-tabs-custom .nav-link i {
            margin-right: 8px;
        }
        
        /* Cartes de statistiques */
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }
        
        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }
        
        .stats-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        
        .stats-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stats-label {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 0;
        }
        
        /* Tableau de classement */
        .ranking-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
        }
        
        .ranking-table thead th {
            background: #f8f9fa;
            border-bottom: 2px solid #e9ecef;
            padding: 15px;
            font-weight: 600;
        }
        
        .ranking-table tbody tr {
            transition: all 0.2s ease;
        }
        
        .ranking-table tbody tr:hover {
            background: #f8f9fa;
        }
        
        .ranking-table td {
            padding: 12px 15px;
            vertical-align: middle;
        }
        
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
        
        /* Filtres */
        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        /* Loading spinner */
        .loading-spinner {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            display: none;
        }
        
        /* Mentions badges */
        .mention-elite { background: #28a745; color: white; }
        .mention-tgd { background: #17a2b8; color: white; }
        .mention-gd { background: #007bff; color: white; }
        .mention-distinction { background: #6f42c1; color: white; }
        .mention-satisfaction { background: #ffc107; color: #212529; }
        .mention-echec { background: #dc3545; color: white; }
        
        /* Top 3 Cards */
        .gold-card { border-top: 5px solid #ffd700; }
        .silver-card { border-top: 5px solid #c0c0c0; }
        .bronze-card { border-top: 5px solid #cd7f32; }
        
        /* Pagination */
        .pagination {
            gap: 5px;
        }
        .page-item .page-link {
            color: #3454d1;
            border-radius: 6px;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.85rem;
        }
        .page-item.active .page-link {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des classements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Classements</li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Loading Spinner -->
                <div class="loading-spinner" id="loadingSpinner">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>

                <!-- Onglets -->
                <div class="card">
                    <div class="card-body p-0">
                        <ul class="nav nav-tabs nav-tabs-custom" id="classementTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="classe-tab" data-bs-toggle="tab" data-bs-target="#classe" type="button" role="tab">
                                    <i class="feather-users"></i> Classement par classe
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                                    <i class="feather-trending-up"></i> Classement général
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="top3-tab" data-bs-toggle="tab" data-bs-target="#top3" type="button" role="tab">
                                    <i class="feather-award"></i> Top 3 Établissement
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="statistiques-tab" data-bs-toggle="tab" data-bs-target="#statistiques" type="button" role="tab">
                                    <i class="feather-bar-chart-2"></i> Statistiques
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Contenu des onglets -->
                <div class="tab-content mt-3">
                    <!-- Onglet Classement par classe -->
                    <div class="tab-pane fade show active" id="classe" role="tabpanel">
                        @include('components.classement.partials.classe-tab')
                    </div>

                    <!-- Onglet Classement général -->
                    <div class="tab-pane fade" id="general" role="tabpanel">
                        @include('components.classement.partials.general-tab')
                    </div>

                    <!-- Onglet Top 3 -->
                    <div class="tab-pane fade" id="top3" role="tabpanel">
                        @include('components.classement.partials.top3-tab')
                    </div>

                    <!-- Onglet Statistiques -->
                    <div class="tab-pane fade" id="statistiques" role="tabpanel">
                        @include('components.classement.partials.statistiques-tab')
                    </div>
                </div>
            </div>

            <!-- Footer -->
            @include('Home/container/Footer-page')
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function() {
            // ============================================
            // VARIABLES GLOBALES
            // ============================================
            let mentionsChartInstance = null;

            // ============================================
            // FONCTIONS UTILITAIRES
            // ============================================
            function showLoading() { $('#loadingSpinner').fadeIn(); }
            function hideLoading() { $('#loadingSpinner').fadeOut(); }

            // Obtenir la classe CSS pour la mention
            function getMentionClass(mention) {
                const classes = {
                    'Elite': 'mention-elite',
                    'Tres Grande Distinction': 'mention-tgd',
                    'Grande Distinction': 'mention-gd',
                    'Distinction': 'mention-distinction',
                    'Satisfaction': 'mention-satisfaction',
                    'Echec': 'mention-echec'
                };
                return classes[mention] || 'mention-echec';
            }

            // Obtenir la couleur pour le badge de décision
            function getDecisionColor(decision) {
                if (decision === 'Admis') return 'success';
                if (decision === 'Repechage') return 'warning';
                if (decision === 'Redouble') return 'info';
                return 'danger';
            }

            // ============================================
            // 1. CLASSEMENT PAR CLASSE
            // ============================================
            
            // Chargement du classement d'une classe
            function loadClassementClasse(classeId, periodeId, type) {
                if (!classeId) return;
                
                showLoading();
                $.ajax({
                    url: '{{ route("admin.classements.api.classement.classe", ":classeId") }}'.replace(':classeId', classeId),
                    method: 'GET',
                    data: { periode_id: periodeId, type: type },
                    success: function(response) {
                        if (response.success) {
                            $('#classementTableBody').html(renderClassementTable(response.data));
                            $('#classeStats').html(renderClasseStats(response.data));
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Erreur', xhr.responseJSON?.message || 'Impossible de charger le classement', 'error');
                    },
                    complete: hideLoading
                });
            }

            // Rendu du tableau de classement
            function renderClassementTable(data) {
                if (!data.length) {
                    return '<tr><td colspan="8" class="text-center py-5 text-muted"><i class="feather-info me-2"></i>Aucun élève trouvé</td></tr>';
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
                    
                    html += `
                        <tr>
                            <td><span class="rang-badge ${rangClass}">${item.rang}</span></td>
                            <td>${item.eleve?.matricule || '-'}</td>
                            <td class="fw-semibold">${item.eleve?.personne?.nom_complet || 'N/A'}</td>
                            <td>${item.total_points_obtenus}</td>
                            <td>${item.total_points_maximum}</td>
                            <td class="fw-bold">${item.pourcentage}%</td>
                            <td><span class="badge ${mentionClass}">${item.mention}</span></td>
                            <td><span class="badge bg-${decisionColor}">${item.decision}</span></td>
                        </tr>
                    `;
                });
                return html;
            }

            // Rendu des statistiques de la classe
            function renderClasseStats(data) {
                if (!data.length) {
                    return '<div class="alert alert-info">Aucune donnée disponible</div>';
                }
                
                let total = data.length;
                let admis = data.filter(e => e.decision === 'Admis').length;
                let pourcentageAdmis = total > 0 ? (admis / total * 100).toFixed(1) : 0;
                let moyenne = (data.reduce((sum, e) => sum + parseFloat(e.pourcentage), 0) / total).toFixed(1);
                
                return `
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${total}</div>
                                <div class="stats-label">Total élèves</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${admis}</div>
                                <div class="stats-label">Admis</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${pourcentageAdmis}%</div>
                                <div class="stats-label">Taux de réussite</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${moyenne}%</div>
                                <div class="stats-label">Moyenne classe</div>
                            </div>
                        </div>
                    </div>
                `;
            }

            // Événements pour l'onglet classe
            $('#genererClassementBtn').on('click', function() {
                const classeId = $('#classeFilter').val();
                const periodeId = $('#periodeFilter').val();
                const type = $('#typeClassement').val();
                
                if (!classeId) {
                    Swal.fire('Attention', 'Veuillez sélectionner une classe', 'warning');
                    return;
                }
                
                showLoading();
                $.ajax({
                    url: '{{ route("admin.classements.generer.classe") }}',
                    method: 'POST',
                    data: {
                        classe_id: classeId,
                        periode_id: periodeId,
                        type: type,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        Swal.fire('Succès', response.message, 'success');
                        loadClassementClasse(classeId, periodeId, type);
                    },
                    error: function(xhr) {
                        Swal.fire('Erreur', xhr.responseJSON?.message || 'Erreur lors de la génération', 'error');
                    },
                    complete: hideLoading
                });
            });

            $('#validerClassementBtn').on('click', function() {
                const classeId = $('#classeFilter').val();
                const periodeId = $('#periodeFilter').val();
                const type = $('#typeClassement').val();
                
                if (!classeId) {
                    Swal.fire('Attention', 'Veuillez sélectionner une classe', 'warning');
                    return;
                }
                
                Swal.fire({
                    title: 'Confirmation',
                    text: 'Êtes-vous sûr de vouloir valider ce classement ?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoading();
                        $.ajax({
                            url: '{{ route("admin.classements.valider.classe", ":classeId") }}'.replace(':classeId', classeId),
                            method: 'POST',
                            data: {
                                periode_id: periodeId,
                                type: type,
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire('Succès', response.message, 'success');
                                loadClassementClasse(classeId, periodeId, type);
                            },
                            error: function(xhr) {
                                Swal.fire('Erreur', xhr.responseJSON?.message || 'Erreur lors de la validation', 'error');
                            },
                            complete: hideLoading
                        });
                    }
                });
            });

            $('#exportCsvBtn').on('click', function() {
                const classeId = $('#classeFilter').val();
                const periodeId = $('#periodeFilter').val();
                const type = $('#typeClassement').val();
                
                if (!classeId) {
                    Swal.fire('Attention', 'Veuillez sélectionner une classe', 'warning');
                    return;
                }
                
                let url = '{{ route("admin.classements.export.classe", ":classeId") }}'.replace(':classeId', classeId);
                let params = [];
                if (periodeId) params.push('periode_id=' + periodeId);
                if (type) params.push('type=' + type);
                if (params.length) url += '?' + params.join('&');
                
                window.open(url, '_blank');
            });

            $('#classeFilter, #periodeFilter, #typeClassement').on('change', function() {
                const classeId = $('#classeFilter').val();
                const periodeId = $('#periodeFilter').val();
                const type = $('#typeClassement').val();
                if (classeId) {
                    loadClassementClasse(classeId, periodeId, type);
                }
            });

            // ============================================
            // 2. CLASSEMENT GÉNÉRAL
            // ============================================
            
            let currentPage = 1;
            
            function loadClassementGeneral(anneeScolaireId, type, page = 1) {
                showLoading();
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
                            $('#generalTableBody').html(renderGeneralTable(response.data));
                            $('#generalPagination').html(renderPagination(response));
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Erreur', xhr.responseJSON?.message || 'Impossible de charger le classement général', 'error');
                    },
                    complete: hideLoading
                });
            }

            function renderGeneralTable(data) {
                if (!data.length) {
                    return '<tr><td colspan="7" class="text-center py-5 text-muted"><i class="feather-info me-2"></i>Aucun classement disponible</td></tr>';
                }
                
                let html = '';
                data.forEach(function(item) {
                    let mentionClass = getMentionClass(item.mention);
                    let decisionColor = getDecisionColor(item.decision);
                    let classeNom = item.classe_nom_complet || item.classe?.nom || 'N/A';
                    
                    html += `
                        <tr>
                            <td><span class="rang-badge rang-normal">${item.rang}</span></td>
                            <td>${item.eleve?.matricule || '-'}</td>
                            <td class="fw-semibold">${item.eleve?.personne?.nom_complet || 'N/A'}</td>
                            <td>${classeNom}</td>
                            <td class="fw-bold">${item.pourcentage}%</td>
                            <td><span class="badge ${mentionClass}">${item.mention}</span></td>
                            <td><span class="badge bg-${decisionColor}">${item.decision}</span></td>
                        </tr>
                    `;
                });
                return html;
            }

            function renderPagination(response) {
                if (response.last_page <= 1) return '';
                
                let html = '<nav><ul class="pagination justify-content-center">';
                
                if (response.current_page > 1) {
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page - 1}">Précédent</a></li>`;
                } else {
                    html += `<li class="page-item disabled"><span class="page-link">Précédent</span></li>`;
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
                    html += `<li class="page-item"><a class="page-link" href="#" data-page="${response.current_page + 1}">Suivant</a></li>`;
                } else {
                    html += `<li class="page-item disabled"><span class="page-link">Suivant</span></li>`;
                }
                
                html += '</ul></nav>';
                return html;
            }

            $('#chargerGeneralBtn').on('click', function() {
                const anneeScolaireId = $('#anneeScolaireGeneral').val();
                const type = $('#typeClassementGeneral').val();
                currentPage = 1;
                loadClassementGeneral(anneeScolaireId, type, currentPage);
            });

            $(document).on('click', '#generalPagination .page-link', function(e) {
                e.preventDefault();
                const page = $(this).data('page');
                if (page) {
                    currentPage = page;
                    const anneeScolaireId = $('#anneeScolaireGeneral').val();
                    const type = $('#typeClassementGeneral').val();
                    loadClassementGeneral(anneeScolaireId, type, currentPage);
                }
            });

            // ============================================
            // 3. TOP 3 ÉTABLISSEMENT
            // ============================================
            
            function loadTop3(anneeScolaireId) {
                showLoading();
                $.ajax({
                    url: '{{ route("admin.classements.api.top3") }}',
                    method: 'GET',
                    data: { annee_scolaire_id: anneeScolaireId },
                    success: function(response) {
                        if (response.success) {
                            $('#top3Container').html(renderTop3Cards(response.data));
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Erreur', xhr.responseJSON?.message || 'Impossible de charger le Top 3', 'error');
                    },
                    complete: hideLoading
                });
            }

            function renderTop3Cards(data) {
                if (!data.length) {
                    return `
                        <div class="row justify-content-center">
                            <div class="col-12 text-center py-5 text-muted">
                                <i class="feather-award fs-40 mb-3 d-block"></i>
                                <p>Aucun classement disponible</p>
                            </div>
                        </div>
                    `;
                }
                
                let medals = ['🥇', '🥈', '🥉'];
                let medalClasses = ['gold-card', 'silver-card', 'bronze-card'];
                
                let html = '<div class="row justify-content-center">';
                data.forEach(function(item, index) {
                    let classeNom = item.classe_nom_complet || item.classe?.nom || 'N/A';
                    let mentionClass = getMentionClass(item.mention);
                    
                    html += `
                        <div class="col-md-4 mb-3">
                            <div class="card text-center border-0 shadow-sm ${medalClasses[index]}">
                                <div class="card-body">
                                    <div class="mb-3">
                                        <span class="display-1">${medals[index]}</span>
                                    </div>
                                    <h4 class="mb-2">${item.eleve?.personne?.nom_complet || 'N/A'}</h4>
                                    <p class="mb-1 text-muted">${item.eleve?.matricule || '-'}</p>
                                    <p class="mb-1">Classe: ${classeNom}</p>
                                    <h3 class="text-primary mt-3">${item.pourcentage}%</h3>
                                    <span class="badge ${mentionClass}">${item.mention}</span>
                                </div>
                            </div>
                        </div>
                    `;
                });
                html += '</div>';
                return html;
            }

            $('#chargerTop3Btn').on('click', function() {
                const anneeScolaireId = $('#anneeScolaireTop3').val();
                loadTop3(anneeScolaireId);
            });

            // ============================================
            // 4. STATISTIQUES
            // ============================================
            
            function loadStatistiques(classeId, periodeId) {
                if (!classeId) return;
                
                showLoading();
                $.ajax({
                    url: '{{ route("admin.classements.api.statistiques.classe", ":classeId") }}'.replace(':classeId', classeId),
                    method: 'GET',
                    data: { periode_id: periodeId },
                    success: function(response) {
                        if (response.success) {
                            $('#statsCardsContainer').html(renderStatsCards(response.data));
                            renderMentionsChart(response.data.par_mention);
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Erreur', xhr.responseJSON?.message || 'Impossible de charger les statistiques', 'error');
                    },
                    complete: hideLoading
                });
            }

            function renderStatsCards(data) {
                return `
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.total_eleves}</div>
                                <div class="stats-label">Total élèves</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.eleves_admis}</div>
                                <div class="stats-label">Admis</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.eleves_ajournes}</div>
                                <div class="stats-label">Ajournés</div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.taux_reussite}%</div>
                                <div class="stats-label">Taux de réussite</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.moyenne_classe}%</div>
                                <div class="stats-label">Moyenne de la classe</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.meilleur_pourcentage}%</div>
                                <div class="stats-label">Meilleur élève</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="stats-card text-center">
                                <div class="stats-value">${data.plus_faible_pourcentage}%</div>
                                <div class="stats-label">Plus faible élève</div>
                            </div>
                        </div>
                    </div>
                `;
            }

            function renderMentionsChart(mentions) {
                const ctx = document.getElementById('mentionsChart').getContext('2d');
                
                if (mentionsChartInstance) {
                    mentionsChartInstance.destroy();
                }
                
                mentionsChartInstance = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: ['Élite', 'Très Grande Distinction', 'Grande Distinction', 'Distinction', 'Satisfaction', 'Échec'],
                        datasets: [{
                            data: [
                                mentions['Elite'] || 0,
                                mentions['Tres Grande Distinction'] || 0,
                                mentions['Grande Distinction'] || 0,
                                mentions['Distinction'] || 0,
                                mentions['Satisfaction'] || 0,
                                mentions['Echec'] || 0
                            ],
                            backgroundColor: ['#28a745', '#17a2b8', '#007bff', '#6f42c1', '#ffc107', '#dc3545'],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    font: { size: 12 }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        const label = context.label || '';
                                        const value = context.raw || 0;
                                        const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                        const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                        return `${label}: ${value} (${percentage}%)`;
                                    }
                                }
                            }
                        }
                    }
                });
            }

            $('#chargerStatsBtn').on('click', function() {
                const classeId = $('#classeStatsFilter').val();
                const periodeId = $('#periodeStatsFilter').val();
                
                if (!classeId) {
                    Swal.fire('Attention', 'Veuillez sélectionner une classe', 'warning');
                    return;
                }
                
                loadStatistiques(classeId, periodeId);
            });

            // Chargement initial si une classe est pré-sélectionnée
            const initialClasseId = $('#classeFilter').val();
            if (initialClasseId) {
                loadClassementClasse(initialClasseId, $('#periodeFilter').val(), $('#typeClassement').val());
            }
        });
    </script>
@endpush