@extends('base')

@section('title')
    Gestion des trimestres et semestres - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des trimestres et semestres</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Trimestres & Semestres</li>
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
                    <!-- Onglets -->
                    <div class="col-xxl-12 mb-4">
                        <ul class="nav nav-tabs" id="gestionTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="trimestres-tab" data-bs-toggle="tab" data-bs-target="#trimestres" type="button" role="tab">
                                    <i class="feather-layers me-2"></i>Trimestres
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="semestres-tab" data-bs-toggle="tab" data-bs-target="#semestres" type="button" role="tab">
                                    <i class="feather-calendar me-2"></i>Semestres
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="gestionTabsContent">
                        <!-- ============ ONGLET TRIMESTRES ============ -->
                        <div class="tab-pane fade show active" id="trimestres" role="tabpanel">
                            @include('components.trimestres.partials.stats', ['stats' => $statsTrimestres])
                            
                            @include('components.trimestres.partials.filters', [
                                'anneesScolaires' => $anneesScolaires,
                                'statuts' => $statutsTrimestres,
                                'route' => 'admin.trimestres.index',
                                'prefix' => 'trimestre'
                            ])
                            
                            @include('components.trimestres.partials.table', [
                                'trimestres' => $trimestres,
                                'sortBy' => $sortByTrimestres,
                                'sortDir' => $sortDirTrimestres
                            ])
                        </div>

                        <!-- ============ ONGLET SEMESTRES ============ -->
                        <div class="tab-pane fade" id="semestres" role="tabpanel">
                            @include('components.semestres.partials.stats', ['stats' => $statsSemestres])
                            
                            @include('components.semestres.partials.filters', [
                                'anneesScolaires' => $anneesScolaires,
                                'route' => 'admin.semestres.index',
                                'prefix' => 'semestre'
                            ])
                            
                            @include('components.semestres.partials.table', [
                                'semestres' => $semestres,
                                'sortBy' => $sortBySemestres,
                                'sortDir' => $sortDirSemestres
                            ])
                        </div>
                    </div>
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

    <!-- ============ MODALS TRIMESTRES ============ -->
    @include('components.trimestres.partials.modals', ['anneesScolaires' => $anneesScolaires])

    <!-- ============ MODALS SEMESTRES ============ -->
    @include('components.semestres.partials.modals')
@endsection

@push('styles')
    <style>
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            padding: 10px 20px;
            margin-right: 10px;
            border-radius: 0;
            position: relative;
        }

        .nav-tabs .nav-link:hover {
            color: #3454d1;
            background-color: rgba(52, 84, 209, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 3px solid #3454d1;
        }

        .nav-tabs .nav-link i {
            margin-right: 8px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            // ===== FILTRES TRIMESTRES =====
            $('#applyFiltersTrimestre').on('click', function() {
                let url = '{{ route('admin.trimestres.index') }}?';
                const params = [];

                const search = $('#searchInputTrimestre').val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const annee = $('#anneeScolaireFilterTrimestre').val();
                if (annee) params.push('annee_scolaire_id=' + annee);

                const statut = $('#statutFilterTrimestre').val();
                if (statut) params.push('statut=' + statut);

                window.location.href = params.length > 0 ? url + params.join('&') : '{{ route('admin.trimestres.index') }}';
            });

            // ===== FILTRES SEMESTRES =====
            $('#applyFiltersSemestre').on('click', function() {
                let url = '{{ route('admin.semestres.index') }}?';
                const params = [];

                const search = $('#searchInputSemestre').val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const annee = $('#anneeScolaireFilterSemestre').val();
                if (annee) params.push('annee_scolaire_id=' + annee);

                const semestre = $('#semestreFilter').val();
                if (semestre) params.push('semestre_numero=' + semestre);

                window.location.href = params.length > 0 ? url + params.join('&') : '{{ route('admin.semestres.index') }}';
            });

            // ===== SÉLECTION TOUT TRIMESTRES =====
            $('.trimestre-select-all').on('change', function() {
                $('.trimestre-checkbox').prop('checked', $(this).prop('checked'));
            });

            // ===== SÉLECTION TOUT SEMESTRES =====
            $('.semestre-select-all').on('change', function() {
                $('.semestre-checkbox').prop('checked', $(this).prop('checked'));
            });
        });
    </script>
@endpush