@extends('base')

@section('title')
    Liste des devises - SchoolApp RDC
@endsection

@section('styles')
    <style>
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        .fs-10 {
            font-size: 10px;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .fs-40 {
            font-size: 40px;
        }

        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .fw-bold {
            font-weight: 600;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        td {
            vertical-align: middle;
        }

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

        .card.expanded .table-responsive {
            height: calc(100vh - 200px) !important;
            overflow-y: auto !important;
        }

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

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            border-radius: 6px !important;
        }

        .page-link:hover {
            background-color: #e9ecef;
            border-color: #dee2e6;
            color: #1e3a8a;
        }

        .page-item.active .page-link:hover {
            background-color: #1e3a8a;
            border-color: #1e3a8a;
        }

        #autocompleteResults .list-group-item {
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 16px;
        }

        #autocompleteResults .list-group-item:hover {
            background-color: #f8f9fc;
            transform: translateX(5px);
        }

        #autocompleteResults .list-group-item:last-child {
            border-bottom: none;
        }

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .badge.bg-soft-primary a,
        .badge.bg-soft-info a,
        .badge.bg-soft-success a,
        .badge.bg-soft-warning a {
            text-decoration: none;
        }

        .badge.bg-soft-primary a:hover,
        .badge.bg-soft-info a:hover,
        .badge.bg-soft-success a:hover,
        .badge.bg-soft-warning a:hover {
            opacity: 0.8;
        }

        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }

        @keyframes slideIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Ajustements pour le modal de visualisation compact */
        .modal-dialog {
            margin: 1.5rem auto;
        }

        .modal-body {
            padding: 1rem;
        }

        .table td,
        .table th {
            padding: 0.5rem;
        }

        /* Réduction de la taille du modal */
        #viewDeviseModal .modal-dialog {
            max-width: 700px;
        }

        #viewDeviseModal .modal-content {
            border-radius: 10px;
        }

        /* Boutons plus petits */
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }

        /* Badge pour les devises */
        .badge-statut {
            padding: 5px 10px;
            font-size: 0.75rem;
            border-radius: 4px;
        }

        /* Animation pour le FAB */
        .fab-enter {
            animation: slideIn 0.3s ease;
        }

        .fab-exit {
            animation: slideOut 0.3s ease;
        }

        @keyframes slideOut {
            from {
                transform: translateY(0);
                opacity: 1;
            }

            to {
                transform: translateY(100%);
                opacity: 0;
            }
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des devises</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Paramètres</li>
                        <li class="breadcrumb-item active">Devises</li>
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

                  <!-- [ Statistiques Cards ] start -->
<div class="row justify-content-between">
    <!-- Carte 1 : Total devises (extrême gauche) -->
    <div class="col-xxl-3 col-md-4 mb-4">
        <div class="card stretch stretch-full h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                        <i class="feather-credit-card fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $devises->total() }}</h2>
                        <span class="text-muted">Total devises</span>
                    </div>
                </div>
                <div class="mt-3 d-flex align-items-center">
                    <span class="badge bg-soft-success text-success">
                        <i class="feather-check-circle me-1"></i>{{ $stats['actives'] ?? 0 }} active(s)
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Carte 2 : Devises de base (milieu) -->
    <div class="col-xxl-3 col-md-4 mb-4">
        <div class="card stretch stretch-full h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                        <i class="feather-star fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['devises_base'] ?? 0 }}</h2>
                        <span class="text-muted">Devises de base</span>
                    </div>
                </div>
                <div class="mt-3">
                    @php
                        $deviseBase = $stats['devise_principale'] ?? null;
                    @endphp

                    @if ($stats['devises_base'] > 0 && $deviseBase)
                        <span class="text-muted fs-12 mt-1 d-block">
                            <i class="feather-check me-1 text-success"></i>
                            {{ $deviseBase->code }} - {{ $deviseBase->nom }}
                        </span>
                    @elseif ($stats['devises_base'] > 0)
                        <span class="text-muted fs-12 mt-1 d-block">
                            <i class="feather-check me-1 text-success"></i>
                            {{ $stats['devises_base'] }} devise(s) de base
                        </span>
                    @else
                        <span class="text-muted fs-12 mt-1 d-block">
                            <i class="feather-alert-circle me-1 text-warning"></i>
                            Aucune devise de base
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Carte 3 : Inactives (extrême droite) -->
    <div class="col-xxl-3 col-md-4 mb-4">
        <div class="card stretch stretch-full h-100">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                        <i class="feather-clock fs-24"></i>
                    </div>
                    <div>
                        <h2 class="fw-bold mb-0">{{ $stats['inactives'] ?? 0 }}</h2>
                        <span class="text-muted">Inactives</span>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="text-muted fs-12">
                        <i class="feather-chevrons-right me-1"></i>
                        Page {{ $devises->currentPage() }} / {{ $devises->lastPage() }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- [ Statistiques Cards ] end -->
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="feather-info me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- [ Filtres et Recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Recherche et filtres
                                </h5>
                                <div class="card-header-action text-info">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.devises.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Agrandir/Réduire">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success"
                                                data-bs-toggle="expand">
                                                <i class="feather-maximize-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <!-- Recherche avec autocomplétion -->
                                    <div class="col-lg-5">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher une devise</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Code, nom, symbole..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.devises.index') }}"
                                                        class="btn btn-outline-secondary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            <div id="autocompleteResults"
                                                class="list-group position-absolute w-100 shadow"
                                                style="z-index: 1000; max-height: 400px; overflow-y: auto; display: none; border-radius: 8px;">
                                            </div>
                                            <small class="text-muted mt-1 d-block">
                                                <i class="feather-info me-1"></i>
                                                Tapez au moins 2 caractères
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Filtres rapides -->
                                    <div class="col-lg-7">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <select id="statutFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les statuts</option>
                                                <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>
                                                    Actives</option>
                                                <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>
                                                    Inactives</option>
                                            </select>

                                            <select id="baseFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Toutes les devises</option>
                                                <option value="1"
                                                    {{ request('est_devise_base') === '1' ? 'selected' : '' }}>Devises de
                                                    base</option>
                                                <option value="0"
                                                    {{ request('est_devise_base') === '0' ? 'selected' : '' }}>Devises
                                                    secondaires</option>
                                            </select>

                                            <select id="tauxFilter" class="form-select"
                                                style="width: auto; min-width: 120px;">
                                                <option value="">Taux</option>
                                                <option value="1" {{ request('taux_min') == 1 ? 'selected' : '' }}>
                                                    Taux = 1</option>
                                                <option value="gt1" {{ request('taux_min') > 1 ? 'selected' : '' }}>
                                                    Taux > 1</option>
                                                <option value="lt1" {{ request('taux_max') < 1 ? 'selected' : '' }}>
                                                    Taux < 1</option>
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('admin.devises.index') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('active') !== null || request('est_devise_base') !== null)
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('active') !== null)
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-activity me-1"></i>
                                                    Statut: {{ request('active') == '1' ? 'Actives' : 'Inactives' }}
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->except(['active', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('est_devise_base') !== null)
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-star me-1"></i>
                                                    Type:
                                                    {{ request('est_devise_base') == '1' ? 'Devises de base' : 'Devises secondaires' }}
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->except(['est_devise_base', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des devises ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-credit-card me-2"></i>
                                    Liste des devises
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Générer devises par défaut">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success"
                                                id="generateDefaultBtn">
                                                <i class="feather-zap"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Exporter PDF">
                                            <a href="{{ route('admin.devises.export.pdf') }}"
                                                class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Vérifier cohérence">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-secondary"
                                                id="checkConsistencyBtn">
                                                <i class="feather-check-circle"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal"
                                                data-bs-target="#createDeviseModal">
                                                <i class="feather-plus me-2"></i>Nouvelle devise
                                            </a>
                                            <a href="javascript:void(0);" class="dropdown-item"
                                                id="generateDefaultDropdown">
                                                <i class="feather-zap me-2"></i>Générer devises par défaut
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.devises.export.pdf') }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter PDF
                                            </a>

                                            <div class="dropdown-divider"></div>

                                            <div class="dropdown-divider"></div>
                                            <a href="javascript:void(0);" class="dropdown-item"
                                                id="checkConsistencyDropdown">
                                                <i class="feather-check-circle me-2"></i>Vérifier cohérence
                                            </a>
                                            <a href="{{ route('admin.devises.index') }}"
                                                class="dropdown-item text-warning">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th scope="col" width="50">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                                    </div>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->query(), ['sort_by' => 'code', 'sort_dir' => $sortBy == 'code' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Code
                                                        @if ($sortBy == 'code')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Nom
                                                        @if ($sortBy == 'nom')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Symbole</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->query(), ['sort_by' => 'taux_change', 'sort_dir' => $sortBy == 'taux_change' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Taux
                                                        @if ($sortBy == 'taux_change')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->query(), ['sort_by' => 'est_devise_base', 'sort_dir' => $sortBy == 'est_devise_base' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Devise de base
                                                        @if ($sortBy == 'est_devise_base')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.devises.index', array_merge(request()->query(), ['sort_by' => 'active', 'sort_dir' => $sortBy == 'active' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if ($sortBy == 'active')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Dernière mise à jour</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($devises as $devise)
                                                @php
                                                    $statutColors = [
                                                        'active' => [
                                                            'class' => 'success',
                                                            'label' => 'Active',
                                                            'icon' => 'check-circle',
                                                        ],
                                                        'inactive' => [
                                                            'class' => 'danger',
                                                            'label' => 'Inactive',
                                                            'icon' => 'x-circle',
                                                        ],
                                                    ];
                                                    $statut = $devise->active
                                                        ? $statutColors['active']
                                                        : $statutColors['inactive'];
                                                @endphp
                                                <tr id="devise-row-{{ $devise->id }}" class="devise-row"
                                                    data-id="{{ $devise->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input devise-checkbox"
                                                                type="checkbox" value="{{ $devise->id }}"
                                                                data-statut="{{ $devise->active ? 'active' : 'inactive' }}"
                                                                data-code="{{ $devise->code }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $devise->code }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">{{ $devise->nom }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">{{ $devise->symbole ?? '-' }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-bold">{{ number_format($devise->taux_change, 4, ',', ' ') }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($devise->est_devise_base)
                                                            <span class="badge bg-soft-success text-success">
                                                                <i class="feather-star me-1"></i>Base
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-credit-card me-1"></i>Secondaire
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                                            <i class="feather-{{ $statut['icon'] }} me-1"></i>
                                                            {{ $statut['label'] }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">
                                                            {{ $devise->date_maj_taux ? $devise->date_maj_taux->format('d/m/Y H:i') : 'Jamais' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <!-- Détails -->
                                                                <a href="javascript:void(0);"
                                                                    class="dropdown-item view-devise-details"
                                                                    data-id="{{ $devise->id }}"
                                                                    data-code="{{ $devise->code }}"
                                                                    data-nom="{{ $devise->nom }}"
                                                                    data-symbole="{{ $devise->symbole }}"
                                                                    data-taux="{{ $devise->taux_change }}"
                                                                    data-taux-formate="{{ number_format($devise->taux_change, 4, ',', ' ') }}"
                                                                    data-est-devise-base="{{ $devise->est_devise_base }}"
                                                                    data-est-devise-base-label="{{ $devise->est_devise_base ? 'Oui' : 'Non' }}"
                                                                    data-date-maj="{{ $devise->date_maj_taux ? $devise->date_maj_taux->format('d/m/Y H:i') : 'Jamais' }}"
                                                                    data-active="{{ $devise->active }}"
                                                                    data-active-label="{{ $devise->active ? 'Active' : 'Inactive' }}"
                                                                    data-active-class="{{ $devise->active ? 'success' : 'danger' }}"
                                                                    data-active-icon="{{ $devise->active ? 'check-circle' : 'x-circle' }}"
                                                                    data-created-at="{{ $devise->created_at->format('d/m/Y H:i') }}"
                                                                    data-updated-at="{{ $devise->updated_at->format('d/m/Y H:i') }}">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </a>

                                                                <!-- Modifier -->
                                                                <a href="javascript:void(0);"
                                                                    class="dropdown-item edit-devise"
                                                                    data-id="{{ $devise->id }}"
                                                                    data-code="{{ $devise->code }}"
                                                                    data-nom="{{ $devise->nom }}"
                                                                    data-symbole="{{ $devise->symbole }}"
                                                                    data-taux="{{ $devise->taux_change }}"
                                                                    data-est-devise-base="{{ $devise->est_devise_base }}"
                                                                    data-active="{{ $devise->active }}">
                                                                    <i class="feather-edit me-2"></i>Modifier
                                                                </a>

                                                                <!-- Mettre à jour le taux -->
                                                                <a href="javascript:void(0);"
                                                                    class="dropdown-item update-taux"
                                                                    data-id="{{ $devise->id }}"
                                                                    data-code="{{ $devise->code }}"
                                                                    data-taux="{{ $devise->taux_change }}">
                                                                    <i class="feather-trending-up me-2"></i>Mettre à jour
                                                                    le taux
                                                                </a>

                                                                <div class="dropdown-divider"></div>

                                                                <!-- Activer / Désactiver -->
                                                                @if (!$devise->active)
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-success activate-devise"
                                                                        data-id="{{ $devise->id }}"
                                                                        data-code="{{ $devise->code }}">
                                                                        <i class="feather-play-circle me-2"></i>Activer
                                                                    </a>
                                                                    <form id="activate-form-{{ $devise->id }}"
                                                                        action="{{ route('admin.devises.activate', $devise->id) }}"
                                                                        method="POST" style="display: none;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                    </form>
                                                                @endif

                                                                @if ($devise->active && !$devise->est_devise_base)
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-warning deactivate-devise"
                                                                        data-id="{{ $devise->id }}"
                                                                        data-code="{{ $devise->code }}">
                                                                        <i class="feather-pause-circle me-2"></i>Désactiver
                                                                    </a>
                                                                    <form id="deactivate-form-{{ $devise->id }}"
                                                                        action="{{ route('admin.devises.deactivate', $devise->id) }}"
                                                                        method="POST" style="display: none;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                    </form>
                                                                @endif

                                                                <!-- Définir comme devise de base -->
                                                                @if (!$devise->est_devise_base && $devise->active)
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-primary set-base-devise"
                                                                        data-id="{{ $devise->id }}"
                                                                        data-code="{{ $devise->code }}">
                                                                        <i class="feather-star me-2"></i>Définir comme
                                                                        devise de base
                                                                    </a>
                                                                    <form id="setbase-form-{{ $devise->id }}"
                                                                        action="{{ route('admin.devises.update', $devise->id) }}"
                                                                        method="POST" style="display: none;">
                                                                        @csrf
                                                                        @method('PUT')
                                                                        <input type="hidden" name="est_devise_base"
                                                                            value="1">
                                                                        <input type="hidden" name="code"
                                                                            value="{{ $devise->code }}">
                                                                        <input type="hidden" name="nom"
                                                                            value="{{ $devise->nom }}">
                                                                        <input type="hidden" name="taux_change"
                                                                            value="{{ $devise->taux_change }}">
                                                                    </form>
                                                                @endif

                                                                <!-- Historique -->
                                                                <a href="javascript:void(0);"
                                                                    class="dropdown-item view-historique"
                                                                    data-id="{{ $devise->id }}"
                                                                    data-code="{{ $devise->code }}">
                                                                    <i class="feather-clock me-2"></i>Historique
                                                                </a>

                                                                <!-- Supprimer -->
                                                                @if (!$devise->est_devise_base || $devises->total() == 1)
                                                                    <div class="dropdown-divider"></div>
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger"
                                                                        onclick="confirmDelete({{ $devise->id }}, '{{ $devise->code }}')">
                                                                        <i class="feather-trash-2 me-2"></i>Supprimer
                                                                    </button>
                                                                    <form id="delete-form-{{ $devise->id }}"
                                                                        action="{{ route('admin.devises.delete', $devise->id) }}"
                                                                        method="POST" style="display: none;">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-credit-card fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune devise trouvée</p>
                                                            <p class="fs-13 mb-3">Aucune devise ne correspond à vos
                                                                critères de recherche.</p>
                                                            <button type="button" class="btn btn-primary btn-sm mt-2"
                                                                data-bs-toggle="modal"
                                                                data-bs-target="#createDeviseModal">
                                                                <i class="feather-plus me-1"></i>Créer une devise
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($devises->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $devises->firstItem() }} à
                                            {{ $devises->lastItem() }} sur
                                            {{ $devises->total() }} devises
                                        </div>
                                        <div>
                                            {{ $devises->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des devises ] end -->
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

    <!-- ============ MODAL DE CRÉATION ============ -->
    <div class="modal fade" id="createDeviseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-plus-circle me-2"></i>
                        Nouvelle devise
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.devises.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Code <span class="text-danger">*</span></label>
                                <input type="text" name="code" class="form-control" placeholder="USD"
                                    maxlength="3" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Symbole</label>
                                <input type="text" name="symbole" class="form-control" placeholder="$"
                                    maxlength="5">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" class="form-control" placeholder="Dollar Américain"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Taux de change <span class="text-danger">*</span></label>
                                <input type="number" name="taux_change" class="form-control" step="0.0001"
                                    min="0.0001" value="1.0000" required>
                                <small class="text-muted">Par rapport à la devise de base</small>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">&nbsp;</label>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="est_devise_base"
                                        id="est_devise_base" value="1">
                                    <label class="form-check-label" for="est_devise_base">
                                        Devise de base
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="active" id="active"
                                        value="1" checked>
                                    <label class="form-check-label" for="active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE MODIFICATION ============ -->
    <div class="modal fade" id="editDeviseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-edit me-2"></i>
                        Modifier la devise
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editDeviseForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Code <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="edit_code" class="form-control" maxlength="3"
                                    required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Symbole</label>
                                <input type="text" name="symbole" id="edit_symbole" class="form-control"
                                    maxlength="5">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" id="edit_nom" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Taux de change <span class="text-danger">*</span></label>
                                <input type="number" name="taux_change" id="edit_taux" class="form-control"
                                    step="0.0001" min="0.0001" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">&nbsp;</label>
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="est_devise_base"
                                        id="edit_est_devise_base" value="1">
                                    <label class="form-check-label" for="edit_est_devise_base">
                                        Devise de base
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="active" id="edit_active"
                                        value="1">
                                    <label class="form-check-label" for="edit_active">
                                        Active
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE VISUALISATION ============ -->
    <div class="modal fade" id="viewDeviseModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
            <div class="modal-content">
                <div class="modal-header py-2" style="background-color: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                    <h5 class="modal-title fs-6" style="color: #333;">
                        <i class="feather-credit-card me-2" style="color: #666;"></i>
                        Détails de la devise
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3" style="background-color: #fafafa;">
                    <div class="row g-2">
                        <!-- En-tête avec le code et le statut -->
                        <div class="col-12 mb-2">
                            <div class="d-flex align-items-center justify-content-between"
                                style="background-color: white; padding: 10px 15px; border-radius: 6px; border: 1px solid #eaeaea;">
                                <div>
                                    <h5 class="mb-0" id="view_code"
                                        style="color: #333; font-size: 1.2rem; font-weight: 600;">USD</h5>
                                    <small class="text-muted" id="view_nom" style="color: #666;">Dollar
                                        Américain</small>
                                </div>
                                <div>
                                    <span class="badge" id="view_statut_badge"
                                        style="padding: 5px 10px; font-size: 0.8rem;">
                                        <i class="feather-check-circle me-1"></i>
                                        <span id="view_statut_label">Active</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Informations générales -->
                        <div class="col-md-6">
                            <div
                                style="background-color: white; border-radius: 6px; border: 1px solid #eaeaea; padding: 12px;">
                                <h6
                                    style="color: #555; font-weight: 600; margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #eaeaea; padding-bottom: 6px;">
                                    <i class="feather-info me-1" style="color: #777; font-size: 0.8rem;"></i>
                                    Informations
                                </h6>
                                <table style="width: 100%; font-size: 0.85rem;">
                                    <tr>
                                        <td style="padding: 4px 0; color: #666; width: 45%;">Code :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_code_detail">USD</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Nom :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_nom_detail">Dollar Américain
                                        </td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Symbole :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_symbole">$</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Taux :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_taux">1.0000</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Statuts et dates -->
                        <div class="col-md-6">
                            <div
                                style="background-color: white; border-radius: 6px; border: 1px solid #eaeaea; padding: 12px;">
                                <h6
                                    style="color: #555; font-weight: 600; margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #eaeaea; padding-bottom: 6px;">
                                    <i class="feather-activity me-1" style="color: #777; font-size: 0.8rem;"></i>
                                    Statuts
                                </h6>
                                <table style="width: 100%; font-size: 0.85rem;">
                                    <tr>
                                        <td style="padding: 4px 0; color: #666; width: 45%;">Devise de base :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_est_base">Non</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Statut :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_active">Active</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Dernière mise à jour :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_date_maj">15/03/2025 10:30</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Dates de création/modification -->
                        <div class="col-12 mt-2">
                            <div
                                style="background-color: white; border-radius: 6px; border: 1px solid #eaeaea; padding: 12px;">
                                <h6
                                    style="color: #555; font-weight: 600; margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #eaeaea; padding-bottom: 6px;">
                                    <i class="feather-clock me-1" style="color: #777; font-size: 0.8rem;"></i>
                                    Horodatage
                                </h6>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">Créé le :</small>
                                        <div class="fw-bold" id="view_created_at">15/03/2025 10:30</div>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">Modifié le :</small>
                                        <div class="fw-bold" id="view_updated_at">15/03/2025 10:30</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2" style="background-color: #f5f5f5; border-top: 1px solid #e0e0e0;">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <a href="#" id="view_edit_button" class="btn btn-sm btn-primary">Modifier</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE MISE À JOUR DU TAUX ============ -->
    <div class="modal fade" id="updateTauxModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-trending-up me-2"></i>
                        Mettre à jour le taux
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="updateTauxForm" method="POST" action="">
                    @csrf
                    <div class="modal-body">
                        <p>Devise : <strong id="update_taux_code"></strong></p>
                        <div class="mb-3">
                            <label class="form-label">Nouveau taux <span class="text-danger">*</span></label>
                            <input type="number" name="taux_change" id="update_taux_value" class="form-control"
                                step="0.0001" min="0.0001" required>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL D'HISTORIQUE ============ -->
    <div class="modal fade" id="historiqueModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-clock me-2"></i>
                        Historique des modifications
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="historiqueModalBody">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Chargement de l'historique...</p>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 devise(s) sélectionnée(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;"></span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- 🟢 BOUTON : ACTIVER MULTIPLE -->
                    <button type="button" id="massActivateBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-play-circle me-2"></i>Activer (<span id="activateCount">0</span>)
                    </button>

                    <!-- 🟡 BOUTON : DÉSACTIVER MULTIPLE -->
                    <button type="button" id="massDeactivateBtn" class="btn btn-warning flex-fill"
                        style="display: none;">
                        <i class="feather-pause-circle me-2"></i>Désactiver (<span id="deactivateCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des devises pour les actions de masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation d'activation multiple -->
    <div class="modal fade" id="massActivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer l'activation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir activer <strong id="massActivateCount">0</strong> devise(s) ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massActivateForm" method="POST" action="{{ route('admin.devises.mass.activate') }}">
                        @csrf
                        <input type="hidden" name="devise_ids" id="massActivateIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-play-circle me-2"></i>Activer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de désactivation multiple -->
    <div class="modal fade" id="massDeactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer la désactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver <strong id="massDeactivateCount">0</strong> devise(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Les devises de base ne peuvent pas être désactivées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeactivateForm" method="POST" action="{{ route('admin.devises.mass.deactivate') }}">
                        @csrf
                        <input type="hidden" name="devise_ids" id="massDeactivateIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-pause-circle me-2"></i>Désactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de vérification de cohérence -->
    <div class="modal fade" id="consistencyModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Vérification de cohérence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="consistencyModalBody">
                    Chargement...
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();

            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ============ AUTOCOMPLÉTION ============
            let searchTimeout;
            const searchInput = $('#searchInput');
            const autocompleteResults = $('#autocompleteResults');

            searchInput.on('input', function() {
                const term = $(this).val().trim();
                clearTimeout(searchTimeout);

                if (term.length < 2) {
                    autocompleteResults.hide();
                    return;
                }

                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route('admin.devises.search') }}',
                        method: 'GET',
                        data: {
                            q: term
                        },
                        success: function(data) {
                            displayAutocompleteResults(data);
                        },
                        error: function() {
                            autocompleteResults.hide();
                        }
                    });
                }, 300);
            });

            function displayAutocompleteResults(results) {
                if (results.length === 0) {
                    autocompleteResults.html(`
                        <div class="list-group-item text-center text-muted">
                            <i class="feather-search me-2"></i>Aucun résultat trouvé
                        </div>
                    `).show();
                    return;
                }

                let html = '';
                results.forEach(function(devise) {
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${devise.id}" 
                           data-code="${devise.code}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${devise.code ? devise.code.charAt(0) : 'D'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${devise.code} - ${devise.nom}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-${devise.active_color} text-${devise.active_color}">${devise.active_label}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-dollar-sign me-1"></i>Taux: ${devise.taux_formate}
                                    </small>
                                    ${devise.est_devise_base ? '<span class="badge bg-soft-success text-success ms-2">Base</span>' : ''}
                                </div>
                            </div>
                        </a>
                    `;
                });

                autocompleteResults.html(html).show();
            }

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchInput, #autocompleteResults').length) {
                    autocompleteResults.hide();
                }
            });

            $(document).on('click', '.search-result', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const searchTerm = $(this).data('code');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.devises.index') }}?search=' + encodeURIComponent(
                    searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.devises.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.devises.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut !== '') params.push('active=' + encodeURIComponent(statut));

                const base = $('#baseFilter').val();
                if (base !== '') params.push('est_devise_base=' + encodeURIComponent(base));

                const taux = $('#tauxFilter').val();
                if (taux === '1') {
                    params.push('taux_min=1&taux_max=1');
                } else if (taux === 'gt1') {
                    params.push('taux_min=1.0001');
                } else if (taux === 'lt1') {
                    params.push('taux_max=0.9999');
                }

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.devises.index') }}';
                }
            });

            // ============ GÉNÉRATION DES DEVISES PAR DÉFAUT ============
            function generateDefaultDevises() {
                Swal.fire({
                    title: 'Générer les devises par défaut',
                    html: `<p>Êtes-vous sûr de vouloir générer les devises par défaut (CDF, USD, EUR) ?</p>
                           <p class="text-info"><small>Les devises existantes ne seront pas dupliquées.</small></p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, générer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('admin.devises.generate.default') }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire('Succès', 'Devises générées avec succès', 'success')
                                    .then(() => window.location.reload());
                            },
                            error: function() {
                                Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                            }
                        });
                    }
                });
            }

            $('#generateDefaultBtn').on('click', generateDefaultDevises);
            $('#generateDefaultDropdown').on('click', generateDefaultDevises);

            // ============ MODAL DE VISUALISATION ============
            $(document).on('click', '.view-devise-details', function(e) {
                e.preventDefault();

                const code = $(this).data('code');
                const nom = $(this).data('nom');
                const symbole = $(this).data('symbole') || '-';
                const taux = $(this).data('taux-formate');
                const estBase = $(this).data('est-devise-base');
                const estBaseLabel = $(this).data('est-devise-base-label');
                const dateMaj = $(this).data('date-maj');
                const activeLabel = $(this).data('active-label');
                const activeClass = $(this).data('active-class');
                const activeIcon = $(this).data('active-icon');
                const createdAt = $(this).data('created-at');
                const updatedAt = $(this).data('updated-at');
                const deviseId = $(this).data('id');

                $('#view_code').text(code);
                $('#view_nom').text(nom);
                $('#view_code_detail').text(code);
                $('#view_nom_detail').text(nom);
                $('#view_symbole').text(symbole);
                $('#view_taux').text(taux);
                $('#view_est_base').text(estBaseLabel);
                $('#view_date_maj').text(dateMaj);
                $('#view_created_at').text(createdAt);
                $('#view_updated_at').text(updatedAt);

                $('#view_statut_label').text(activeLabel);
                $('#view_statut_badge').removeClass().addClass(
                        `badge bg-soft-${activeClass} text-${activeClass}`)
                    .html(`<i class="feather-${activeIcon} me-1"></i>${activeLabel}`);

                $('#view_active').text(activeLabel);

                $('#view_edit_button').attr('href', '/admin/devises/edit/' + deviseId);

                new bootstrap.Modal(document.getElementById('viewDeviseModal')).show();
            });

            // ============ MODAL DE MODIFICATION ============
            $(document).on('click', '.edit-devise', function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const code = $(this).data('code');
                const nom = $(this).data('nom');
                const symbole = $(this).data('symbole') || '';
                const taux = $(this).data('taux');
                const estBase = $(this).data('est-devise-base') ? true : false;
                const active = $(this).data('active') ? true : false;

                $('#edit_code').val(code);
                $('#edit_nom').val(nom);
                $('#edit_symbole').val(symbole);
                $('#edit_taux').val(taux);
                $('#edit_est_devise_base').prop('checked', estBase);
                $('#edit_active').prop('checked', active);

                $('#editDeviseForm').attr('action', '/admin/devises/update/' + id);

                new bootstrap.Modal(document.getElementById('editDeviseModal')).show();
            });

            // ============ MODAL DE MISE À JOUR DU TAUX ============
            $(document).on('click', '.update-taux', function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const code = $(this).data('code');
                const taux = $(this).data('taux');

                $('#update_taux_code').text(code);
                $('#update_taux_value').val(taux);

                $('#updateTauxForm').attr('action', '/admin/devises/update-taux/' + id);

                new bootstrap.Modal(document.getElementById('updateTauxModal')).show();
            });

            // ============ MODAL D'HISTORIQUE ============
            $(document).on('click', '.view-historique', function(e) {
                e.preventDefault();

                const id = $(this).data('id');
                const code = $(this).data('code');

                $('#historiqueModal .modal-title').html(
                    `<i class="feather-clock me-2"></i>Historique - ${code}`);
                $('#historiqueModalBody').html(`
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Chargement de l'historique...</p>
                    </div>
                `);

                $.ajax({
                    url: '/admin/devises/historique/' + id,
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            let html = '<div class="timeline">';
                            response.historique.forEach(function(item) {
                                html += `
                                    <div class="timeline-item mb-3 pb-2 border-bottom">
                                        <div class="d-flex justify-content-between">
                                            <strong>${item.action}</strong>
                                            <small class="text-muted">${item.date}</small>
                                        </div>
                                        <div class="mt-1">${item.details}</div>
                                    </div>
                                `;
                            });
                            html += '</div>';
                            $('#historiqueModalBody').html(html);
                        } else {
                            $('#historiqueModalBody').html(
                                '<div class="alert alert-danger">Erreur lors du chargement</div>'
                            );
                        }
                    },
                    error: function() {
                        $('#historiqueModalBody').html(
                            '<div class="alert alert-danger">Erreur lors du chargement</div>'
                        );
                    }
                });

                new bootstrap.Modal(document.getElementById('historiqueModal')).show();
            });

            // ============ ACTIONS AVEC SWEETALERT ============

            // Activation individuelle
            $(document).on('click', '.activate-devise', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const code = $(this).data('code');

                Swal.fire({
                    title: 'Confirmer l\'activation',
                    html: `<p>Êtes-vous sûr de vouloir activer la devise <strong>${code}</strong> ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, activer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('activate-form-' + id).submit();
                    }
                });
            });

            // Désactivation individuelle
            $(document).on('click', '.deactivate-devise', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const code = $(this).data('code');

                Swal.fire({
                    title: 'Confirmer la désactivation',
                    html: `<p>Êtes-vous sûr de vouloir désactiver la devise <strong>${code}</strong> ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, désactiver',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('deactivate-form-' + id).submit();
                    }
                });
            });

            // Définir comme devise de base
            $(document).on('click', '.set-base-devise', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const code = $(this).data('code');

                Swal.fire({
                    title: 'Confirmer',
                    html: `<p>Êtes-vous sûr de vouloir définir <strong>${code}</strong> comme devise de base ?</p>
                           <p class="text-warning"><small>L'ancienne devise de base perdra ce statut.</small></p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, définir',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#007bff'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('setbase-form-' + id).submit();
                    }
                });
            });

            // Suppression
            window.confirmDelete = function(id, code) {
                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `<p>Êtes-vous sûr de vouloir supprimer la devise <strong>${code}</strong> ?</p>
                           <p class="text-danger"><small>Cette action est irréversible.</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(`delete-form-${id}`).submit();
                    }
                });
            };

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massActivateBtn = $('#massActivateBtn');
            const massDeactivateBtn = $('#massDeactivateBtn');
            const activateCount = $('#activateCount');
            const deactivateCount = $('#deactivateCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.devise-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actives = 0;
                    let inactives = 0;
                    let hasBaseDevise = false;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        if (statut === 'active') actives++;
                        else inactives++;

                        // ✅ Vérifier spécifiquement si la devise est la devise de base
                        const row = $(this).closest('tr');
                        if (row.find('.badge.bg-soft-success:contains("Base")').length > 0) {
                            hasBaseDevise = true;
                        }
                    });
                    selectedCountBadge.text(`${count} devise(s) sélectionnée(s)`);

                    const statsParts = [];
                    if (actives > 0) statsParts.push(`${actives} active(s)`);
                    if (inactives > 0) statsParts.push(`${inactives} inactive(s)`);

                    if (statsParts.length > 0) {
                        selectedStatsBadge.text(statsParts.join(' · ')).show();
                    } else {
                        selectedStatsBadge.hide();
                    }

                    // Réinitialiser tous les boutons
                    massActivateBtn.hide();
                    massDeactivateBtn.hide();

                    if (inactives === count && count > 0 && !hasBaseDevise) {
                        // Toutes inactives
                        massActivateBtn.show();
                        activateCount.text(count);
                        massEditHint.html(`Activer ${count} devise(s) inactive(s)`);
                    }

                    if (actives === count && count > 0 && !hasBaseDevise) {
                        // Toutes actives sans devise de base
                        massDeactivateBtn.show();
                        deactivateCount.text(count);
                        massEditHint.html(`Désactiver ${count} devise(s) active(s)`);
                    }

                    if ((actives > 0 && inactives > 0) || hasBaseDevise) {
                        if (hasBaseDevise) {
                            massEditHint.html('La devise de base ne peut pas être modifiée');
                        } else {
                            massEditHint.html('Sélectionnez des devises du même type');
                        }
                    }

                    massActionsFab.show();
                    $('tr').removeClass('table-active');
                    checkedCheckboxes.each(function() {
                        $(this).closest('tr').addClass('table-active');
                    });

                } else {
                    massActionsFab.hide();
                    $('tr').removeClass('table-active');
                }
            }

            selectAllCheckbox.on('change', function() {
                const isChecked = $(this).prop('checked');
                $('.devise-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.devise-checkbox', function() {
                const allChecked = $('.devise-checkbox:checked').length === $('.devise-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.devise-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // Activation multiple
            massActivateBtn.on('click', function() {
                const selectedIds = [];
                $('.devise-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                Swal.fire({
                    title: 'Confirmer l\'activation multiple',
                    html: `<p>Êtes-vous sûr de vouloir activer <strong>${selectedIds.length}</strong> devise(s) ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, activer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#massActivateIds').val(selectedIds.join(','));
                        $('#massActivateForm').submit();
                    }
                });
            });

            // Désactivation multiple
            massDeactivateBtn.on('click', function() {
                const selectedIds = [];
                $('.devise-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                Swal.fire({
                    title: 'Confirmer la désactivation multiple',
                    html: `<p>Êtes-vous sûr de vouloir désactiver <strong>${selectedIds.length}</strong> devise(s) ?</p>
                           <p class="text-warning"><small>Les devises de base ne peuvent pas être désactivées.</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, désactiver',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#massDeactivateIds').val(selectedIds.join(','));
                        $('#massDeactivateForm').submit();
                    }
                });
            });

            // ============ VÉRIFICATION DE COHÉRENCE ============
            function checkConsistency() {
                $.ajax({
                    url: '{{ route('admin.devises.check.consistency') }}',
                    method: 'GET',
                    success: function(response) {
                        let html = '';
                        if (response.inconsistances.length > 0) {
                            html = '<div class="alert alert-warning">';
                            html += '<h6>Incohérences détectées :</h6>';
                            html += '<ul>';
                            response.inconsistances.forEach(function(item) {
                                html += `<li>${item}</li>`;
                            });
                            html += '</ul>';
                            html += '</div>';
                        } else {
                            html =
                                '<div class="alert alert-success">Aucune incohérence détectée. Les données sont cohérentes.</div>';
                        }
                        $('#consistencyModalBody').html(html);
                        new bootstrap.Modal(document.getElementById('consistencyModal')).show();
                    },
                    error: function() {
                        $('#consistencyModalBody').html(
                            '<div class="alert alert-danger">Erreur lors de la vérification de cohérence.</div>'
                        );
                        new bootstrap.Modal(document.getElementById('consistencyModal')).show();
                    }
                });
            }

            $('#checkConsistencyBtn').on('click', checkConsistency);
            $('#checkConsistencyDropdown').on('click', checkConsistency);
        });
    </script>
@endpush
