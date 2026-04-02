@extends('base-super-admin')

@section('title')
    Tableau de bord - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Tableau de bord</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Accueil</a></li>
                        <li class="breadcrumb-item">Tableau de bord</li>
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
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                            <div id="reportrange" class="reportrange-picker d-flex align-items-center">
                                <span class="reportrange-picker-field"></span>
                            </div>
                            <div class="dropdown filter-dropdown">
                                <a class="btn btn-md btn-light-brand" data-bs-toggle="dropdown" data-bs-offset="0, 10"
                                    data-bs-auto-close="outside">
                                    <i class="feather-filter me-2"></i>
                                    <span>Filtrer</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <div class="dropdown-item">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="Role"
                                                checked="checked" />
                                            <label class="custom-control-label c-pointer" for="Role">Rôle</label>
                                        </div>
                                    </div>
                                    <div class="dropdown-item">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="Team"
                                                checked="checked" />
                                            <label class="custom-control-label c-pointer" for="Team">Équipe</label>
                                        </div>
                                    </div>
                                    <div class="dropdown-item">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="Email"
                                                checked="checked" />
                                            <label class="custom-control-label c-pointer" for="Email">Email</label>
                                        </div>
                                    </div>
                                    <div class="dropdown-item">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="Member"
                                                checked="checked" />
                                            <label class="custom-control-label c-pointer" for="Member">Membre</label>
                                        </div>
                                    </div>
                                    <div class="dropdown-item">
                                        <div class="custom-control custom-checkbox">
                                            <input type="checkbox" class="custom-control-input" id="Recommendation"
                                                checked="checked" />
                                            <label class="custom-control-label c-pointer"
                                                for="Recommendation">Recommandation</label>
                                        </div>
                                    </div>
                                    <div class="dropdown-divider"></div>
                                    <a href="javascript:void(0);" class="dropdown-item">
                                        <i class="feather-plus me-3"></i>
                                        <span>Créer nouveau</span>
                                    </a>
                                    <a href="javascript:void(0);" class="dropdown-item">
                                        <i class="feather-filter me-3"></i>
                                        <span>Gérer les filtres</span>
                                    </a>
                                </div>
                            </div>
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
                    <!-- [Élèves inscrits] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-users"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">
                                                <span class="counter">{{ $statsGlobales['total_eleves'] }}</span>/
                                                <span class="counter">{{ $statsGlobales['objectif_eleves'] }}</span>
                                            </div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Élèves inscrits</h3>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);" class="">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Total plateforme</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $statsGlobales['total_eleves'] }} élèves</span>
                                            <span
                                                class="fs-11 text-muted">({{ $statsGlobales['pourcentage_eleves'] }}%)</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-primary" role="progressbar"
                                            style="width: {{ $statsGlobales['pourcentage_eleves'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Élèves inscrits] end -->

                    <!-- [Enseignants actifs] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-book"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">
                                                <span class="counter">{{ $statsGlobales['total_enseignants'] }}</span>/
                                                <span class="counter">{{ $statsGlobales['objectif_enseignants'] }}</span>
                                            </div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Enseignants actifs</h3>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);" class="">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Personnel
                                            enseignant</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $statsGlobales['total_enseignants'] }}
                                                enseignants</span>
                                            <span
                                                class="fs-11 text-muted">({{ $statsGlobales['pourcentage_enseignants'] }}%)</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            style="width: {{ $statsGlobales['pourcentage_enseignants'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Enseignants actifs] end -->

                    <!-- [Chiffre d'affaires] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-dollar-sign"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">
                                                <span
                                                    class="counter">{{ number_format($statsGlobales['ca_total'] / 1000000, 1) }}</span>/
                                                <span
                                                    class="counter">{{ number_format($statsGlobales['objectif_ca'] / 1000000, 1) }}</span>M
                                            </div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Chiffre d'affaires</h3>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);" class="">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Paiements
                                            souscriptions</a>
                                        <div class="w-100 text-end">
                                            <span
                                                class="fs-12 text-dark">{{ number_format($statsGlobales['ca_total'], 0, ',', ' ') }}
                                                {{ $statsGlobales['devise_code'] }}</span>
                                            <span
                                                class="fs-11 text-muted">({{ $statsGlobales['pourcentage_ca'] }}%)</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $statsGlobales['pourcentage_ca'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Chiffre d'affaires] end -->

                    <!-- [Parents] start -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-users"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">
                                                <span class="counter">{{ $statsGlobales['total_parents'] }}</span>/
                                                <span class="counter">{{ $statsGlobales['objectif_parents'] }}</span>
                                            </div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Parents</h3>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);" class="">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Comptes parents</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $statsGlobales['total_parents'] }}
                                                parents</span>
                                            <span
                                                class="fs-11 text-muted">({{ $statsGlobales['pourcentage_parents'] }}%)</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-info" role="progressbar"
                                            style="width: {{ $statsGlobales['pourcentage_parents'] }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [Parents] end -->

                    <!-- ========================================== -->
                    <!-- GRAPHIQUE 1: Évolution du chiffre d'affaires -->
                    <!-- ========================================== -->
                    <div class="col-xxl-6">
                        @livewire('super-admin.c-a-evolution')
                    </div>

                    <!-- ========================================== -->
                    <!-- GRAPHIQUE 2: Répartition des paiements (Donut) -->
                    <!-- ========================================== -->
                    <div class="col-xxl-6">
                        @livewire('super-admin.paiements-donut')
                    </div>

                    <!-- ========================================== -->
                    <!-- GRAPHIQUE 3: Top plans d'abonnement (Barres horizontales) -->
                    <!-- ========================================== -->
                    <div class="col-xxl-4">
                        @livewire('super-admin.top-plans')
                    </div>

                    <!-- ========================================== -->
                    <!-- GRAPHIQUE 4: Types d'établissements (Radar) -->
                    <!-- ========================================== -->
                    <div class="col-xxl-4">
                        @livewire('super-admin.types-etablissements')
                    </div>

                    <!-- ========================================== -->
                    <!-- GRAPHIQUE 5: Statuts des souscriptions (Polar Area) -->
                    <!-- ========================================== -->
                    <div class="col-xxl-4">
                        @livewire('super-admin.statuts-souscriptions')
                    </div>
                    <!-- Statistiques des paiements -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Statistiques des paiements</h5>
                            </div>
                            <div class="card-footer">
                                <div class="row g-4">
                                    <div class="col-lg-3">
                                        <div class="p-3 border border-dashed rounded">
                                            <div class="fs-12 text-muted mb-1">En attente</div>
                                            <h6 class="fw-bold text-dark">
                                                {{ $statsGlobales['paiements_en_attente_format'] ?? '0 ' . ($statsGlobales['devise_code'] ?? 'CDF') }}
                                            </h6>
                                            <div class="progress mt-2 ht-3">
                                                <div class="progress-bar bg-primary" role="progressbar"
                                                    style="width: {{ $statsGlobales['pourcentage_en_attente'] ?? 0 }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="p-3 border border-dashed rounded">
                                            <div class="fs-12 text-muted mb-1">Réussis</div>
                                            <h6 class="fw-bold text-dark">
                                                {{ $statsGlobales['paiements_reussis_format'] ?? '0 ' . ($statsGlobales['devise_code'] ?? 'CDF') }}
                                            </h6>
                                            <div class="progress mt-2 ht-3">
                                                <div class="progress-bar bg-success" role="progressbar"
                                                    style="width: {{ $statsGlobales['pourcentage_reussis'] ?? 0 }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="p-3 border border-dashed rounded">
                                            <div class="fs-12 text-muted mb-1">Échoués</div>
                                            <h6 class="fw-bold text-dark">
                                                {{ $statsGlobales['paiements_echoues_format'] ?? '0 ' . ($statsGlobales['devise_code'] ?? 'CDF') }}
                                            </h6>
                                            <div class="progress mt-2 ht-3">
                                                <div class="progress-bar bg-danger" role="progressbar"
                                                    style="width: {{ $statsGlobales['pourcentage_echoues'] ?? 0 }}%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-3">
                                        <div class="p-3 border border-dashed rounded">
                                            <div class="fs-12 text-muted mb-1">Total</div>
                                            <h6 class="fw-bold text-dark">
                                                {{ $statsGlobales['total_paiements_format'] ?? '0 ' . ($statsGlobales['devise_code'] ?? 'CDF') }}
                                            </h6>
                                            <div class="progress mt-2 ht-3">
                                                <div class="progress-bar bg-dark" role="progressbar" style="width: 100%">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- [Derniers établissements] start -->
                    <div class="col-xxl-4">
                        @livewire('super-admin.derniers-etablissements')
                    </div>
                    <!-- [Derniers établissements] end -->

                    <!-- [Derniers paiements] start -->
                    <div class="col-xxl-8">
                        @livewire('super-admin.derniers-paiements')
                    </div>
                    <!-- [Derniers paiements] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
        <!-- [ Footer ] start -->
        @include('Home/home-page/Super-admin/footer/Footer-page')
        <!-- [ Footer ] end -->
        @include('Home/container/Theme-Customizer')
    </main>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
@endpush
