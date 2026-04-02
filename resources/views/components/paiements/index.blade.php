@extends('base')

@section('title')
    Liste des paiements - SchoolApp RDC
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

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
            padding: 0.25rem 0.5rem;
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

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            background-color: #f8f9fa;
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

        .bg-soft-purple {
            background-color: rgba(139, 92, 246, 0.1);
        }

        .text-purple {
            color: #8b5cf6 !important;
        }

        .eleve-info-compact {
            line-height: 1.4;
        }

        .eleve-badges {
            display: flex;
            gap: 4px;
            margin-top: 2px;
        }

        .recu-preview {
            font-family: 'Courier New', monospace;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            max-width: 80mm;
            margin: 0 auto;
            font-size: 10px;
            line-height: 1.3;
        }

        .recu-header {
            text-align: center;
            margin-bottom: 10px;
            padding-bottom: 5px;
            border-bottom: 1px dashed #000;
        }

        .recu-header h3 {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 3px 0;
            text-transform: uppercase;
        }

        .recu-info-eleve {
            margin: 10px 0;
            padding: 8px;
            border: 1px solid #000;
            border-radius: 3px;
        }

        .recu-details {
            margin: 10px 0;
            border: 1px solid #000;
        }

        .recu-details-header {
            background-color: #000;
            color: white;
            text-align: center;
            font-weight: bold;
            padding: 3px;
        }

        .recu-row {
            display: flex;
            border-bottom: 1px dotted #000;
        }

        .recu-label {
            width: 40%;
            padding: 4px 3px;
            font-weight: bold;
            background-color: #f0f0f0;
        }

        .recu-value {
            width: 60%;
            padding: 4px 3px;
            text-align: right;
        }

        .recu-table {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0;
        }

        .recu-table th {
            background-color: #000;
            color: white;
            padding: 4px 2px;
            text-align: center;
            font-size: 8px;
        }

        .recu-table td {
            border: 1px solid #000;
            padding: 4px 2px;
            text-align: center;
        }

        .recu-signatures {
            display: flex;
            justify-content: space-between;
            margin: 15px 0;
        }

        .recu-signature-box {
            width: 45%;
            text-align: center;
        }

        .recu-signature-line {
            border-top: 1px solid #000;
            margin-top: 15px;
            padding-top: 3px;
            font-size: 7px;
        }

        .recu-footer {
            text-align: center;
            font-size: 6px;
            border-top: 1px dashed #000;
            padding-top: 5px;
            margin-top: 10px;
        }

        .recu-barcode {
            text-align: center;
            margin: 5px 0;
            font-family: 'Courier New', monospace;
            font-size: 12px;
            letter-spacing: 2px;
        }

        .recu-mention {
            text-align: center;
            font-size: 6px;
            font-style: italic;
            margin: 5px 0;
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des paiements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Paiements</li>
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

            <div class="main-content">
                <div class="row">

                    <!-- Statistiques Cards -->
                    <div class="row justify-content-between">
                        <!-- Total paiements (GAUCHE) -->
                        <div class="col-xxl-3 col-md-4 mb-4">
                            <div class="card stretch stretch-full h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                            <i class="feather-dollar-sign fs-24"></i>
                                        </div>
                                        <div>
                                            <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                                            <span class="text-muted">Total paiements</span>
                                        </div>
                                    </div>
                                    <div class="mt-3 d-flex align-items-center">
                                        <span class="badge bg-soft-success text-success">
                                            <i class="feather-trending-up me-1"></i>+0%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Frais payés (CENTRE) -->
                        <div class="col-xxl-3 col-md-4 mb-4">
                            <div class="card stretch stretch-full h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                            <i class="feather-alert-circle fs-24"></i>
                                        </div>
                                        <div>
                                            <h2 class="fw-bold mb-0">{{ $stats['frais_complets'] }} /
                                                {{ $stats['total_frais'] }}</h2>
                                            <span class="text-muted">Frais payés</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        <span class="text-muted fs-12">
                                            <i class="feather-info me-1"></i>
                                            {{ $stats['frais_partiels'] }} frais en cours
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Devises utilisées (DROITE) -->
                        <div class="col-xxl-3 col-md-4 mb-4">
                            <div class="card stretch stretch-full h-100">
                                <div class="card-body">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                            <i class="feather-pie-chart fs-24"></i>
                                        </div>
                                        <div>
                                            <h2 class="fw-bold mb-0">{{ count($stats['par_devise']) }}</h2>
                                            <span class="text-muted">Devises utilisées</span>
                                        </div>
                                    </div>
                                    <div class="mt-3">
                                        @foreach ($stats['par_devise'] as $devise => $montant)
                                            <span
                                                class="badge bg-soft-{{ $devise == 'USD' ? 'primary' : 'info' }} text-{{ $devise == 'USD' ? 'primary' : 'info' }} me-1">
                                                {{ number_format($montant, 0, ',', ' ') }} {{ $devise }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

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

                    <!-- Filtres et Recherche -->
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
                                            <a href="{{ route('admin.paiements.index') }}"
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
                                <div class="row g-3 align-items-center">
                                    <div class="col-lg-4">
                                        <div class="position-relative">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Rechercher un paiement..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.paiements.index') }}"
                                                        class="btn btn-outline-secondary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            <div id="autocompleteResults"
                                                class="list-group position-absolute w-100 shadow"
                                                style="z-index: 1000; max-height: 400px; overflow-y: auto; display: none; border-radius: 8px;">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="d-flex gap-2">
                                            <select id="statutFilter" class="form-select" style="min-width: 120px;">
                                                <option value="">Statut</option>
                                                @foreach ($statuts as $key => $libelle)
                                                    <option value="{{ $key }}"
                                                        {{ request('statut') == $key ? 'selected' : '' }}>
                                                        {{ $libelle }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select id="fraisFilter" class="form-select" style="min-width: 120px;">
                                                <option value="">Frais</option>
                                                @foreach ($frais ?? [] as $f)
                                                    <option value="{{ $f->id }}"
                                                        {{ request('frais_id') == $f->id ? 'selected' : '' }}>
                                                        {{ Str::limit($f->designation, 12) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select id="deviseFilter" class="form-select" style="min-width: 90px;">
                                                <option value="">Devise</option>
                                                @if (isset($devises) && $devises->count() > 0)
                                                    @foreach ($devises as $devise)
                                                        @php
                                                            $deviseId = is_object($devise) ? $devise->id ?? '' : '';
                                                            $deviseCode = is_object($devise) ? $devise->code ?? '' : '';
                                                        @endphp
                                                        @if (!empty($deviseId))
                                                            <option value="{{ $deviseId }}"
                                                                {{ request('devise_id') == $deviseId ? 'selected' : '' }}>
                                                                {{ $deviseCode }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                @else
                                                    <option value="" disabled>Aucune devise disponible</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-3">
                                        <div class="d-flex gap-2">
                                            <button id="applyFilters" class="btn btn-primary flex-fill">
                                                <i class="feather-filter me-2"></i>Filtrer
                                            </button>
                                            <a href="{{ route('admin.paiements.index') }}"
                                                class="btn btn-secondary flex-fill">
                                                <i class="feather-rotate-ccw me-2"></i>Reset
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                @if (request('search') || request('statut') || request('frais_id') || request('devise_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    "{{ request('search') }}"
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ $statuts[request('statut')] ?? request('statut') }}
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('frais_id') && $frais->find(request('frais_id')))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-dollar-sign me-1"></i>
                                                    {{ Str::limit($frais->find(request('frais_id'))->designation, 15) }}
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->except(['frais_id', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('devise_id') && $devises->find(request('devise_id')))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-credit-card me-1"></i>
                                                    {{ $devises->find(request('devise_id'))->code }}
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->except(['devise_id', 'page']))) }}"
                                                        class="ms-2 text-primary">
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

                    <!-- Tableau des paiements -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    Liste des paiements
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.paiements.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>

                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.paiements.create.multiple') }}"
                                                class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.paiements.index') }}"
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
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->query(), ['sort_by' => 'date_paiement', 'sort_dir' => $sortBy == 'date_paiement' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date
                                                        @if ($sortBy == 'date_paiement')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Élève</th>
                                                <th scope="col">Matricule</th>
                                                <th scope="col">Frais</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->query(), ['sort_by' => 'montant_paye', 'sort_dir' => $sortBy == 'montant_paye' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Montant
                                                        @if ($sortBy == 'montant_paye')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Devise</th>
                                                <th scope="col">Reste</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.paiements.index', array_merge(request()->query(), ['sort_by' => 'statut', 'sort_dir' => $sortBy == 'statut' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if ($sortBy == 'statut')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Motif</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $service = app(\App\Services\PaiementService::class);
                                            @endphp

                                            @forelse($paiements as $paiement)
                                                @php
                                                    if ($paiement->frais_id) {
                                                        $resteReel = $service->getResteAPayer(
                                                            $paiement->eleve_id,
                                                            $paiement->frais_id,
                                                        );
                                                        $statutReel = $service->getStatutPaiement(
                                                            $paiement->eleve_id,
                                                            $paiement->frais_id,
                                                        );
                                                        $totalPaye = $service->getTotalPaye(
                                                            $paiement->eleve_id,
                                                            $paiement->frais_id,
                                                        );
                                                    } else {
                                                        $resteReel = $paiement->reste_a_payer ?? 0;
                                                        $statutReel = $paiement->statut;
                                                        $totalPaye = $paiement->montant_paye;
                                                    }

                                                    $statutColor = match ($statutReel) {
                                                        'complet' => 'success',
                                                        'partiel' => 'warning',
                                                        'annule' => 'danger',
                                                        'en_retard' => 'dark',
                                                        default => 'secondary',
                                                    };
                                                    $statutLibelle = match ($statutReel) {
                                                        'complet' => 'Complet',
                                                        'partiel' => 'Partiel',
                                                        'annule' => 'Annulé',
                                                        'en_retard' => 'En retard',
                                                        default => $statutReel,
                                                    };

                                                    $allIds = $paiement->all_ids ?? [$paiement->id];
                                                    $nombrePaiements = count($allIds);
                                                @endphp
                                                <tr id="paiement-row-{{ $paiement->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input paiement-checkbox"
                                                                type="checkbox" value="{{ $paiement->id }}"
                                                                data-all-ids="{{ json_encode($allIds) }}"
                                                                data-nombre="{{ $nombrePaiements }}"
                                                                data-statut="{{ $paiement->statut }}"
                                                                data-eleve="{{ $paiement->eleve->inscription->nom_complet_eleve ?? '' }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">
                                                            {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="eleve-info-compact">
                                                            <span class="fw-bold d-block">
                                                                <a href="{{ route('admin.eleves.show', $paiement->eleve_id) }}"
                                                                    class="text-dark">
                                                                    {{ $paiement->eleve->inscription->nom_complet_eleve ?? 'N/A' }}
                                                                </a>
                                                            </span>
                                                            @if ($paiement->eleve->classe)
                                                                <div class="eleve-badges">
                                                                    <span
                                                                        class="badge bg-soft-info text-info">{{ $paiement->eleve->classe->nom }}</span>
                                                                    @if ($paiement->eleve->classe->section)
                                                                        <span
                                                                            class="badge bg-soft-info text-info">{{ $paiement->eleve->classe->section->nom_section ?? $paiement->eleve->classe->section->code_section }}</span>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                            @if ($paiement->frais_id && $statutReel == 'partiel')
                                                                <small class="text-muted d-block mt-1">
                                                                    Total payé:
                                                                    {{ number_format($totalPaye, 0, ',', ' ') }}
                                                                </small>
                                                            @endif
                                                            @if ($nombrePaiements > 1)
                                                                <small class="badge bg-soft-info text-info mt-1">
                                                                    <i
                                                                        class="feather-layers me-1"></i>{{ $nombrePaiements }}
                                                                    paiements
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-secondary text-secondary">
                                                            {{ $paiement->eleve->matricule ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($paiement->frscolaire)
                                                            <span
                                                                class="d-block">{{ $paiement->frscolaire->designation }}</span>
                                                        @else
                                                            <span class="text-muted">Paiement libre</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-soft-info text-info fs-12">
                                                            {{ number_format($paiement->montant_paye, 0, ',', ' ') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($paiement->devise)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                {{ $paiement->devise->code ?? 'FC' }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">FC</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($paiement->frais_id)
                                                            @if ($resteReel > 0)
                                                                <span class="badge bg-soft-warning text-warning">
                                                                    {{ number_format($resteReel, 0, ',', ' ') }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        @else
                                                            @if ($paiement->reste_a_payer > 0)
                                                                <span class="badge bg-soft-warning text-warning">
                                                                    {{ number_format($paiement->reste_a_payer, 0, ',', ' ') }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                            {{ $statutLibelle }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($paiement->motif)
                                                            <span class="d-block small text-muted"
                                                                title="{{ $paiement->motif }}">
                                                                {{ Str::limit($paiement->motif, 20) }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <p class="mb-2 fw-semibold">Aucun paiement trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun paiement ne correspond à vos
                                                                critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.paiements.create') }}"
                                                                    class="btn btn-primary btn-sm mt-2">
                                                                    <i class="feather-plus me-1"></i>Nouveau paiement
                                                                </a>
                                                                <a href="{{ route('admin.paiements.create.multiple') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Création
                                                                    multiple
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($paiements->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $paiements->firstItem() }} à {{ $paiements->lastItem() }} sur
                                            {{ $paiements->total() }} paiements
                                        </div>
                                        <div>
                                            {{ $paiements->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>

    <!-- BOUTON FLOTTANT D'ACTIONS DE MASSE -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 paiement(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 complet · 0
                            partiel</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massAnnulerBtn" class="btn btn-danger flex-fill" style="display: none;">
                        <i class="feather-x-circle me-2"></i>Annuler (<span id="annulerCount">0</span>)
                    </button>

                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                        <i class="feather-edit me-2"></i>Modifier (<span id="editCount">0</span>)
                    </button>

                    <button type="button" id="massRecusBtn" class="btn btn-info flex-fill" style="display: none;">
                        <i class="feather-eye me-2"></i>Aperçu reçus (<span id="recusCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des paiements pour voir les reçus</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION ANNULATION MULTIPLE -->
    <div class="modal fade" id="massAnnulerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer l'annulation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir annuler <strong id="massAnnulerCount">0</strong> paiement(s) ?</p>
                    <div class="mb-3">
                        <label for="motifAnnulation" class="form-label">Motif d'annulation <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="motifAnnulation" rows="2" placeholder="Raison de l'annulation..." required></textarea>
                    </div>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massAnnulerForm" method="POST" action="{{ route('admin.paiements.mass.annuler') }}">
                        @csrf
                        <input type="hidden" name="paiement_ids" id="massAnnulerIds">
                        <input type="hidden" name="motif_annulation" id="motifAnnulationInput">
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-x-circle me-2"></i>Confirmer l'annulation
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL APERÇU REÇU -->
    <div class="modal fade" id="recuModal" tabindex="-1" aria-labelledby="recuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="recuModalLabel">
                        <i class="feather-printer me-2 text-info"></i>
                        Aperçu des reçus de paiement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="recuModalContent"
                    style="background-color: #f8f9fa; max-height: 80vh; overflow-y: auto;">
                    <div class="text-center py-5">
                        <div class="spinner-border text-info" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Génération des reçus en cours...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-2"></i>Fermer
                    </button>
                    <button type="button" class="btn btn-info" id="imprimerRecusBtn">
                        <i class="feather-printer me-2"></i>Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // AUTOCOMPLÉTION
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
                        url: '{{ route('admin.paiements.search') }}',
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
                results.forEach(function(paiement) {
                    const eleveNom = paiement.eleve || '';
                    const classe = paiement.classe || '';
                    const section = paiement.section || '';

                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${paiement.id}" 
                           data-eleve="${eleveNom}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${eleveNom ? eleveNom.charAt(0).toUpperCase() : 'P'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${eleveNom}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-info text-info">${paiement.montant_formate}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <div>
                                        ${classe ? `<span class="badge bg-soft-info text-info me-1">${classe}</span>` : ''}
                                        ${section ? `<span class="badge bg-soft-purple text-purple">${section}</span>` : ''}
                                    </div>
                                    <small class="text-muted ms-2">
                                        <i class="feather-calendar me-1"></i>${paiement.date}
                                    </small>
                                </div>
                                <div class="mt-1">
                                    <small class="text-muted">
                                        <i class="feather-tag me-1"></i>${paiement.frais || 'Paiement libre'}
                                    </small>
                                    <span class="badge bg-soft-${paiement.statut_couleur} text-${paiement.statut_couleur} ms-2">${paiement.statut_libelle}</span>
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
                const searchTerm = $(this).data('eleve');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.paiements.index') }}?search=' + encodeURIComponent(
                    searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.paiements.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // FILTRES
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.paiements.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const frais = $('#fraisFilter').val();
                if (frais) params.push('frais_id=' + encodeURIComponent(frais));

                const devise = $('#deviseFilter').val();
                if (devise) params.push('devise_id=' + encodeURIComponent(devise));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.paiements.index') }}';
                }
            });

            // SÉLECTION DE MASSE
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const massAnnulerBtn = $('#massAnnulerBtn');
            const massEditBtn = $('#massEditBtn');
            const massRecusBtn = $('#massRecusBtn');
            const annulerCount = $('#annulerCount');
            const editCount = $('#editCount');
            const recusCount = $('#recusCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');

            function updateMassActions() {
                const checkedCheckboxes = $('.paiement-checkbox:checked');
                let totalPaiementsReels = 0;
                let annulables = 0;

                checkedCheckboxes.each(function() {
                    const nombre = $(this).data('nombre') || 1;
                    totalPaiementsReels += parseInt(nombre);

                    const statut = $(this).data('statut');
                    if (statut !== 'annule') {
                        annulables += parseInt(nombre);
                    }
                });

                const count = checkedCheckboxes.length;

                if (count > 0) {
                    selectedCountBadge.html(`${count} ligne(s) · ${totalPaiementsReels} paiement(s)`);

                    massAnnulerBtn.show();
                    annulerCount.text(annulables);
                    massEditBtn.show();
                    editCount.text(count);
                    massRecusBtn.show();
                    recusCount.text(totalPaiementsReels);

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
                $('.paiement-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.paiement-checkbox', function() {
                const allChecked = $('.paiement-checkbox:checked').length === $('.paiement-checkbox')
                    .length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.paiement-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            massAnnulerBtn.on('click', function() {
                let allPaiementIds = [];

                $('.paiement-checkbox:checked').each(function() {
                    const ids = $(this).data('all-ids');
                    if (ids && Array.isArray(ids)) {
                        allPaiementIds = allPaiementIds.concat(ids);
                    }
                });

                $('#massAnnulerCount').text(allPaiementIds.length);
                $('#massAnnulerIds').val(allPaiementIds.join(','));
                const modal = new bootstrap.Modal(document.getElementById('massAnnulerModal'));
                modal.show();
            });

            $('#massAnnulerForm').on('submit', function(e) {
                const motif = $('#motifAnnulation').val().trim();
                if (!motif) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Motif requis',
                        text: 'Veuillez fournir un motif d\'annulation'
                    });
                    return;
                }
                $('#motifAnnulationInput').val(motif);
            });

            massEditBtn.on('click', function(e) {
                e.preventDefault();

                const selectedIds = [];
                $('.paiement-checkbox:checked').each(function() {
                    const id = $(this).val();
                    if (id) selectedIds.push(id);
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un paiement'
                    });
                    return;
                }

                const hasAnnule = $('.paiement-checkbox:checked').filter(function() {
                    return $(this).data('statut') === 'annule';
                }).length > 0;

                if (hasAnnule) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Paiements annulés',
                        text: 'Les paiements annulés ne peuvent pas être modifiés'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Chargement...',
                    text: 'Préparation du formulaire de modification multiple',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                window.location.href = '{{ route('admin.paiements.edit.multiple') }}?ids=' + selectedIds
                    .join(',');
            });

            massRecusBtn.on('click', function(e) {
                e.preventDefault();

                let allPaiementIds = [];

                $('.paiement-checkbox:checked').each(function() {
                    const ids = $(this).data('all-ids');
                    if (ids && Array.isArray(ids)) {
                        allPaiementIds = allPaiementIds.concat(ids);
                    }
                });

                if (allPaiementIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un paiement'
                    });
                    return;
                }

                const hasAnnule = $('.paiement-checkbox:checked').filter(function() {
                    return $(this).data('statut') === 'annule';
                }).length > 0;

                if (hasAnnule) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Paiements annulés',
                        text: 'Les paiements annulés ne peuvent pas être imprimés'
                    });
                    return;
                }

                $('#recuModalLabel').html(`
                    <i class="feather-printer me-2 text-info"></i>
                    Aperçu des reçus (${allPaiementIds.length} paiements)
                `);

                const modal = new bootstrap.Modal(document.getElementById('recuModal'));
                modal.show();

                $.ajax({
                    url: '{{ route('admin.paiements.recus.multiple') }}',
                    method: 'POST',
                    data: {
                        ids: allPaiementIds.join(','),
                        _token: '{{ csrf_token() }}',
                        preview: true
                    },
                    success: function(response) {
                        $('#recuModalContent').html(response);
                    },
                    error: function() {
                        $('#recuModalContent').html(`
                            <div class="alert alert-danger m-3">
                                <i class="feather-alert-triangle me-2"></i>
                                Erreur lors du chargement des reçus
                            </div>
                        `);
                    }
                });
            });

            $('#imprimerRecusBtn').on('click', function() {
                const printContent = $('#recuModalContent').html();
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>Reçus de paiement</title>
                            <style>
                                body { font-family: 'Courier New', monospace; padding: 20px; }
                                .recu { max-width: 80mm; margin: 0 auto 20px; page-break-after: always; }
                                .recu:last-child { page-break-after: auto; }
                                ${$('#recuModal style').html()}
                            </style>
                        </head>
                        <body>
                            ${printContent}
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            });
        });

        function voirTousLesRecus(paiementIds, nomEleve) {
            if (!paiementIds || paiementIds.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: 'Aucun paiement sélectionné'
                });
                return;
            }

            $('#recuModalLabel').html(`
                <i class="feather-printer me-2 text-info"></i>
                Reçus de ${nomEleve} (${paiementIds.length} paiements)
            `);

            const modal = new bootstrap.Modal(document.getElementById('recuModal'));
            modal.show();

            $.ajax({
                url: '{{ route('admin.paiements.recus.multiple') }}',
                method: 'POST',
                data: {
                    ids: paiementIds.join(','),
                    _token: '{{ csrf_token() }}',
                    preview: true
                },
                success: function(response) {
                    $('#recuModalContent').html(response);
                },
                error: function() {
                    $('#recuModalContent').html(`
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors du chargement des reçus
                        </div>
                    `);
                }
            });
        }
    </script>
@endpush
