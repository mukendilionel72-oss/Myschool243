@extends('base')

@section('title')
    Rapports financiers - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Rapports financiers</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Finance</li>
                        <li class="breadcrumb-item active">Rapports</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Retour</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">

                    <!-- [ Filtres communs ] end -->

                    <!-- [ Statistiques Cartes ] start -->
                    @include('components.rapports.finance.partials._stats_cartes')
                    <!-- [ Statistiques Cartes ] end -->

                    <!-- [ Onglets ] start -->
                    @include('components.rapports.finance.partials._onglets')
                    <!-- [ Onglets ] end -->

                    <!-- [ Contenu des onglets ] start -->
                    <div class="col-xxl-12">
                        <div class="tab-content" id="financeTabContent">
                            <!-- Tableau de bord -->
                            <div class="tab-pane fade {{ $activeTab == 'dashboard' ? 'show active' : '' }}" id="dashboard"
                                role="tabpanel">
                                @include('components.rapports.finance.partials._tableau_bord', [
                                    'graphiques' => $graphiques,
                                    'topEleves' => $topEleves,
                                    'topFrais' => $topFrais,
                                    'paiementsGroupes' => $paiementsGroupes,
                                    'devises' => $devises,
                                    'paiementService' => $paiementService,
                                    'statsElevesParClasse' => $statsElevesParClasse,
                                    'evolutionClasses' => $evolutionClasses,
                                    'histogrammeClasses' => $histogrammeClasses ?? [],
                                    'statistiquesStatuts' => $graphiques['par_statut'] ?? [],
                                ])
                            </div>

                            <!-- Paiements -->
                            <div class="tab-pane fade {{ $activeTab == 'paiements' ? 'show active' : '' }}" id="paiements"
                                role="tabpanel">
                                @include('components.rapports.finance.partials._paiements')
                            </div>

                            <!-- Frais -->
                            <div class="tab-pane fade {{ $activeTab == 'frais' ? 'show active' : '' }}" id="frais"
                                role="tabpanel">
                                @include('components.rapports.finance.partials._frais')
                            </div>

                            <!-- Élèves -->
                            <div class="tab-pane fade {{ $activeTab == 'eleves' ? 'show active' : '' }}" id="eleves"
                                role="tabpanel">
                                @include('components.rapports.finance.partials._eleves')
                            </div>

                            <!-- Détail élève -->
                            <div class="tab-pane fade {{ $activeTab == 'eleve-detail' ? 'show active' : '' }}"
                                id="eleve-detail" role="tabpanel">
                                @include('components.rapports.finance.partials._eleve_detail')
                            </div>

                            <!-- Recouvrement -->
                            <div class="tab-pane fade {{ $activeTab == 'recouvrement' ? 'show active' : '' }}"
                                id="recouvrement" role="tabpanel">
                                @include('components.rapports.finance.partials._recouvrement')
                            </div>
                        </div>
                    </div>
                    <!-- [ Contenu des onglets ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/container/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>

    <!-- Modal d'export -->
    @include('components.rapports.finance.partials._exports')
@endsection

@push('styles')
    <style>
        /* Styles pour les onglets */
        .nav-tabs .nav-link {
            color: #495057;
            font-weight: 500;
            padding: 0.75rem 1.25rem;
            border: none;
            border-bottom: 2px solid transparent;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #3454d1;
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 2px solid #3454d1;
        }

        .nav-tabs .nav-link i {
            margin-right: 8px;
        }

        /* Cartes de statistiques */
        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: #e9ecef;
        }

        .progress-bar {
            border-radius: 4px;
        }

        /* Tableaux */
        .table th {
            font-weight: 600;
            font-size: 0.85rem;
            color: #495057;
            border-bottom-width: 1px;
        }

        .table td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        /* Cartes extensibles */
        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            max-width: none !important;
            z-index: 1050 !important;
            margin: 0 !important;
            overflow: auto !important;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.2) !important;
        }

        /* Animation */
        .fade {
            transition: opacity 0.15s linear;
        }

        .fade:not(.show) {
            opacity: 0;
        }

        /* Tooltips */
        [data-bs-toggle="tooltip"] {
            cursor: pointer;
        }

        /* Badges de devise */
        .devise-badge {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            color: #495057;
            font-weight: 500;
        }

        /* Graphiques container */
        .chart-container {
            position: relative;
            height: 300px;
            width: 100%;
        }

        /* Lignes du tableau survolées */
        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        /* Pagination */
        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .page-item .page-link {
            color: #3454d1;
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.85rem;
        }

        .page-item.active .page-link {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        /* Classes personnalisées pour le responsive */
        .col-xl-15 {
            flex: 0 0 auto;
            width: 20%;
        }

        @media (max-width: 1200px) {
            .col-xl-15 {
                width: 25%;
            }
        }

        @media (max-width: 992px) {
            .col-xl-15 {
                width: 33.333%;
            }
        }

        @media (max-width: 768px) {
            .col-xl-15 {
                width: 50%;
            }
        }

        @media (max-width: 576px) {
            .col-xl-15 {
                width: 100%;
            }
        }

        /* Effet de survol */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-lift:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        /* Typographie */
        .tracking-wide {
            letter-spacing: 0.5px;
        }

        .display-6 {
            font-size: 1.8rem;
            line-height: 1.2;
        }

        /* Avatars */
        .avatar-text.avatar-md {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endpush

@push('scripts')
    <!-- ✅ 1. jQuery en premier (obligatoire) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!-- ✅ 2. Bootstrap JS (si nécessaire pour tooltips) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- ✅ 3. Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <!-- ✅ 4. SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Vérification que jQuery est bien chargé
        console.log('🔍 jQuery chargé?', typeof jQuery !== 'undefined' ? 'OUI' : 'NON');
        console.log('🔍 Chart.js chargé?', typeof Chart !== 'undefined' ? 'OUI' : 'NON');

        $(document).ready(function() {
            console.log('✅ DOM prêt, jQuery fonctionne!');

            // Initialisation des tooltips (vérifier que Bootstrap est chargé)
            if (typeof bootstrap !== 'undefined') {
                $('[data-bs-toggle="tooltip"]').tooltip();
                console.log('✅ Tooltips initialisés');
            } else {
                console.warn('⚠️ Bootstrap non chargé');
            }

            // Expansion des cartes
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // Gestion des onglets via URL
            function setActiveTab(tabId) {
                const url = new URL(window.location.href);
                url.searchParams.set('tab', tabId);
                window.history.replaceState({}, '', url);
            }

            $('.nav-tabs .nav-link').on('click', function(e) {
                const tabId = $(this).attr('href').replace('#', '');
                setActiveTab(tabId);
            });

            // Si l'URL contient un paramètre tab, activer cet onglet
            const urlParams = new URLSearchParams(window.location.search);
            const activeTab = urlParams.get('tab') || 'dashboard';
            if (activeTab) {
                $(`.nav-tabs .nav-link[href="#${activeTab}"]`).tab('show');
                console.log(`✅ Onglet activé: ${activeTab}`);
            }

            // Initialisation des graphiques (sera appelée par chaque partiel)
            window.initCharts = function() {
                console.log('📊 Initialisation des graphiques demandée');
                // Les graphiques seront initialisés dans les partiels
            };

            // Appeler l'initialisation après le chargement
            setTimeout(initCharts, 500);
        });

        // Fallback si jQuery n'est pas chargé
        window.onerror = function(msg, url, line) {
            if (msg.includes('$ is not defined')) {
                console.error('❌ ERREUR CRITIQUE: jQuery non chargé! Vérifiez le CDN');
                alert('Erreur de chargement: jQuery n\'a pas pu être chargé. Actualisez la page.');
            }
        };
    </script>
@endpush
