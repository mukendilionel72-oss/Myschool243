@extends('base')

@section('title')
    Liste des frais scolaires - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des frais scolaires</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Frais scolaires</li>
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
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-dollar-sign fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $totalFrais = $stats['total'] ?? ($fraisScolaires->total() ?? 0);
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalFrais }}</h2>
                                        <span class="text-muted">Total frais</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalFrais > 0 ? round($totalFrais * 0.05, 0) : 0;
                                    @endphp
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+{{ $croissance }}%
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['actifs'] ?? 0 }}</h2>
                                        <span class="text-muted">Frais actifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['actifs'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ ($stats['total'] ?? 0) > 0 ? round((($stats['actifs'] ?? 0) / ($stats['total'] ?? 1)) * 100, 1) : 0 }}%
                                        du total
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['inactifs'] ?? 0 }}</h2>
                                        <span class="text-muted">Frais inactifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-info me-1"></i>
                                        Données conservées
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-pie-chart fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $montantsParDevise = $stats['montants_par_devise'] ?? [];
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ count($montantsParDevise) }}</h2>
                                        <span class="text-muted">Devises utilisées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @foreach ($montantsParDevise as $devise => $montant)
                                        <span class="badge bg-soft-info text-info me-1">
                                            {{ number_format($montant, 0, ',', ' ') }} {{ $devise }}
                                        </span>
                                    @endforeach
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

                    <!-- [ Filtres et Recherche ] start - VERSION CORRIGÉE -->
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
                                            <a href="{{ route('admin.frais-scolaires.index') }}"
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
                                <div class="row g-3 align-items-end">
                                    <!-- Recherche -->
                                    <div class="col-md-4">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher un frais</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Désignation, type..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.frais-scolaires.index') }}"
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

                                    <!-- Filtres rapides - Une seule ligne horizontale -->
                                    <div class="col-md-8">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-wrap align-items-center">
                                            <!-- FILTRE STATUT (actif/inactif) -->
                                            <select id="statutFilter" class="form-select"
                                                style="width: auto; min-width: 100px;">
                                                <option value="">Tous statuts</option>
                                                <option value="actif"
                                                    {{ request('statut') == 'actif' ? 'selected' : '' }}>Actifs</option>
                                                <option value="inactif"
                                                    {{ request('statut') == 'inactif' ? 'selected' : '' }}>Inactifs
                                                </option>
                                            </select>

                                            <!-- FILTRE TYPE -->
                                            <select id="typeFilter" class="form-select"
                                                style="width: auto; min-width: 100px;">
                                                <option value="">Type</option>
                                                <option value="mensuel"
                                                    {{ request('type') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                                                <option value="trimestriel"
                                                    {{ request('type') == 'trimestriel' ? 'selected' : '' }}>Trimestriel
                                                </option>
                                                <option value="annuel"
                                                    {{ request('type') == 'annuel' ? 'selected' : '' }}>Annuel</option>
                                                <option value="ponctuel"
                                                    {{ request('type') == 'ponctuel' ? 'selected' : '' }}>Ponctuel</option>
                                            </select>

                                            <!-- FILTRE TRANCHE -->
                                            <select id="typeTrancheFilter" class="form-select"
                                                style="width: auto; min-width: 100px;">
                                                <option value="">Tranche</option>
                                                <option value="unique"
                                                    {{ request('type_tranche') == 'unique' ? 'selected' : '' }}>Unique
                                                </option>
                                                <option value="tranche1"
                                                    {{ request('type_tranche') == 'tranche1' ? 'selected' : '' }}>Tranche 1
                                                </option>
                                                <option value="tranche2"
                                                    {{ request('type_tranche') == 'tranche2' ? 'selected' : '' }}>Tranche 2
                                                </option>
                                                <option value="tranche3"
                                                    {{ request('type_tranche') == 'tranche3' ? 'selected' : '' }}>Tranche 3
                                                </option>
                                                <option value="tranche4"
                                                    {{ request('type_tranche') == 'tranche4' ? 'selected' : '' }}>Tranche 4
                                                </option>
                                                <option value="tranche5"
                                                    {{ request('type_tranche') == 'tranche5' ? 'selected' : '' }}>Tranche 5
                                                </option>
                                                <option value="tranche6"
                                                    {{ request('type_tranche') == 'tranche6' ? 'selected' : '' }}>Tranche 6
                                                </option>
                                                <option value="tranche7"
                                                    {{ request('type_tranche') == 'tranche7' ? 'selected' : '' }}>Tranche 7
                                                </option>
                                                <option value="tranche8"
                                                    {{ request('type_tranche') == 'tranche8' ? 'selected' : '' }}>Tranche 8
                                                </option>
                                                <option value="tranche9"
                                                    {{ request('type_tranche') == 'tranche9' ? 'selected' : '' }}>Tranche 9
                                                </option>
                                                <option value="tranche10"
                                                    {{ request('type_tranche') == 'tranche10' ? 'selected' : '' }}>Tranche
                                                    10</option>
                                            </select>

                                            <!-- FILTRE ANNÉE -->
                                            <select id="anneeFilter" class="form-select"
                                                style="width: auto; min-width: 100px;">
                                                <option value="">Année</option>
                                                @if (isset($academicYears) && $academicYears->count() > 0)
                                                    @foreach ($academicYears as $year)
                                                        @php
                                                            $anneeValue = '';
                                                            if (is_object($year)) {
                                                                $anneeValue =
                                                                    $year->annee_scolaire ?? ($year->annee ?? '');
                                                            }
                                                        @endphp
                                                        <option value="{{ $year->id ?? '' }}"
                                                            {{ request('annee_scolaire_id') == ($year->id ?? '') ? 'selected' : '' }}>
                                                            {{ $anneeValue }}
                                                        </option>
                                                    @endforeach
                                                @else
                                                    <option value="" disabled>Aucune année disponible</option>
                                                @endif
                                            </select>

                                            <!-- BOUTON OK -->
                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-1"></i>Filtrer
                                            </button>

                                            <!-- BOUTON RÉINITIALISER -->
                                            <a href="{{ route('admin.frais-scolaires.index') }}"
                                                class="btn btn-outline-secondary">
                                                <i class="feather-rotate-ccw me-1"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') ||
                                        request('statut') ||
                                        request('type') ||
                                        request('type_tranche') ||
                                        request('annee_scolaire_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    "{{ request('search') }}"
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-eye me-1"></i>
                                                    {{ request('statut') == 'actif' ? 'Actifs' : 'Inactifs' }}
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('type'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-repeat me-1"></i>
                                                    {{ ucfirst(request('type')) }}
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->except(['type', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('type_tranche'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-layers me-1"></i>
                                                    {{ str_replace('tranche', 'Tranche ', request('type_tranche')) }}
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->except(['type_tranche', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('annee_scolaire_id'))
                                                @php
                                                    $anneeTrouvee = null;
                                                    if (isset($academicYears)) {
                                                        $anneeTrouvee = $academicYears->find(
                                                            request('annee_scolaire_id'),
                                                        );
                                                    }
                                                @endphp
                                                <span class="badge bg-soft-secondary text-secondary p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    {{ $anneeTrouvee ? $anneeTrouvee->annee_scolaire ?? $anneeTrouvee->annee : request('annee_scolaire_id') }}
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->except(['annee_scolaire_id', 'page']))) }}"
                                                        class="ms-2 text-secondary">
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

                    <!-- [ Tableau des frais ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-dollar-sign me-2"></i>
                                    Liste des frais scolaires
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.frais-scolaires.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.frais-scolaires.export') }}"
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
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.frais-scolaires.create.multiple') }}"
                                                class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.frais-scolaires.export') }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.frais-scolaires.index') }}"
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
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->query(), ['sort_by' => 'designation', 'sort_dir' => ($sortBy ?? 'designation') == 'designation' && ($sortDir ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Désignation
                                                        @if (($sortBy ?? 'designation') == 'designation')
                                                            <i
                                                                class="feather-chevron-{{ ($sortDir ?? 'asc') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->query(), ['sort_by' => 'montant', 'sort_dir' => ($sortBy ?? 'designation') == 'montant' && ($sortDir ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Montant
                                                        @if (($sortBy ?? 'designation') == 'montant')
                                                            <i
                                                                class="feather-chevron-{{ ($sortDir ?? 'asc') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Devise</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Oblig.</th>
                                                <th scope="col">Classe</th>
                                                <th scope="col">Tranche</th>
                                                <th scope="col">Période</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.frais-scolaires.index', array_merge(request()->query(), ['sort_by' => 'actif', 'sort_dir' => ($sortBy ?? 'designation') == 'actif' && ($sortDir ?? 'asc') == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if (($sortBy ?? 'designation') == 'actif')
                                                            <i
                                                                class="feather-chevron-{{ ($sortDir ?? 'asc') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($fraisScolaires as $frais)
                                                <tr id="frais-row-{{ $frais->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input frais-checkbox" type="checkbox"
                                                                value="{{ $frais->id }}"
                                                                data-actif="{{ $frais->actif ? '1' : '0' }}"
                                                                data-designation="{{ $frais->designation }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">
                                                            {{ $frais->designation ?? 'Sans nom' }}
                                                        </span>
                                                        @if ($frais->description)
                                                            <small
                                                                class="text-muted">{{ Str::limit($frais->description, 30) }}</small>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-soft-info text-info fs-12">
                                                            {{ number_format($frais->montant ?? 0, 0, ',', ' ') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($frais->devise)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                {{ $frais->devise->code ?? 'FC' }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">FC</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($frais->type)
                                                            @php
                                                                $typeColor = 'secondary';
                                                                if ($frais->type == 'mensuel') {
                                                                    $typeColor = 'info';
                                                                } elseif ($frais->type == 'trimestriel') {
                                                                    $typeColor = 'primary';
                                                                } elseif ($frais->type == 'annuel') {
                                                                    $typeColor = 'success';
                                                                } elseif ($frais->type == 'ponctuel') {
                                                                    $typeColor = 'dark';
                                                                }
                                                            @endphp
                                                            <span
                                                                class="badge bg-soft-{{ $typeColor }} text-{{ $typeColor }}">
                                                                {{ ucfirst($frais->type) }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($frais->obligatoire)
                                                            <span class="badge bg-soft-success text-success">
                                                                <i class="feather-check me-1"></i>Oui
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-x me-1"></i>Non
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($frais->classe)
                                                            @php
                                                                $classeNom = $frais->classe->nom;
                                                                if ($frais->classe->option) {
                                                                    $classeNom .=
                                                                        ' - ' . $frais->classe->option->nom_option;
                                                                }
                                                            @endphp
                                                            <span class="badge bg-soft-primary text-primary">
                                                                {{ $classeNom }}
                                                            </span>
                                                        @else
                                                            <span
                                                                class="badge bg-soft-secondary text-secondary">Toutes</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($frais->type_tranche)
                                                            @if ($frais->type_tranche == 'unique')
                                                                <span class="badge bg-soft-info text-info">Unique</span>
                                                            @else
                                                                <span class="badge bg-soft-warning text-warning">
                                                                    {{ str_replace('tranche', 'T', $frais->type_tranche) }}
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($frais->estUneTranche())
                                                            <span class="d-block small">
                                                                {{ $frais->date_debut_tranche ? $frais->date_debut_tranche->format('d/m') : '?' }}
                                                                -
                                                                {{ $frais->date_fin_tranche ? $frais->date_fin_tranche->format('d/m') : '?' }}
                                                            </span>
                                                            @if ($frais->trancheEstExpiree())
                                                                <span
                                                                    class="badge bg-soft-danger text-danger">Expirée</span>
                                                            @elseif($frais->trancheEstEnCours())
                                                                <span class="badge bg-soft-success text-success">En
                                                                    cours</span>
                                                                @if ($frais->joursRestants() && $frais->joursRestants() <= 15)
                                                                    <span
                                                                        class="badge bg-soft-warning text-warning">{{ $frais->joursRestants() }}j</span>
                                                                @endif
                                                            @elseif($frais->trancheEstAVenir())
                                                                <span class="badge bg-soft-info text-info">À venir</span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($frais->actif)
                                                            <span class="badge bg-soft-success text-success">Actif</span>
                                                        @else
                                                            <span
                                                                class="badge bg-soft-secondary text-secondary">Inactif</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                @if ($frais->actif)
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning desactiver-frais"
                                                                        data-id="{{ $frais->id }}"
                                                                        data-designation="{{ $frais->designation }}">
                                                                        <i class="feather-archive me-2"></i>Désactiver
                                                                    </button>
                                                                @else
                                                                    <button type="button"
                                                                        class="dropdown-item text-success reactiver-frais"
                                                                        data-id="{{ $frais->id }}"
                                                                        data-designation="{{ $frais->designation }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Réactiver
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="12" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-dollar-sign fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun frais trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun frais ne correspond à vos critères.
                                                            </p>
                                                            <a href="{{ route('admin.frais-scolaires.create.multiple') }}"
                                                                class="btn btn-success btn-sm">
                                                                <i class="feather-plus-circle me-1"></i>Création multiple
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($fraisScolaires->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $fraisScolaires->firstItem() }} à
                                            {{ $fraisScolaires->lastItem() }} sur {{ $fraisScolaires->total() }} frais
                                        </div>
                                        <div>
                                            {{ $fraisScolaires->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des frais ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            @include('Home/container/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 frais sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 actif · 0
                            inactif</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massDesactiverBtn" class="btn btn-warning flex-fill"
                        style="display: none;">
                        <i class="feather-archive me-2"></i>Désactiver (<span id="desactiverCount">0</span>)
                    </button>
                    <button type="button" id="massReactiverBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-refresh-cw me-2"></i>Réactiver (<span id="reactiverCount">0</span>)
                    </button>
                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                        <i class="feather-edit me-2"></i>Modifier (<span id="editCount">0</span>)
                    </button>
                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des frais pour les modifier en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION DÉSACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="desactiverFraisModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer la désactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver le frais <strong id="desactiverFraisDesignation"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le frais sera désactivé mais toutes ses données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="desactiverFraisForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Désactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION RÉACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="reactiverFraisModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver le frais <strong id="reactiverFraisDesignation"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le frais sera à nouveau actif dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactiverFraisForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">
                            <i class="feather-refresh-cw me-2"></i>Réactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION DÉSACTIVATION MULTIPLE -->
    <div class="modal fade" id="massDesactiverModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer la désactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver <strong id="massDesactiverCount">0</strong> frais ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les frais seront désactivés mais toutes leurs données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDesactiverForm" method="POST"
                        action="{{ route('admin.frais-scolaires.mass.desactiver') }}">
                        @csrf
                        <input type="hidden" name="frais_ids" id="massDesactiverIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Désactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION RÉACTIVATION MULTIPLE -->
    <div class="modal fade" id="massReactiverModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactiverCount">0</strong> frais ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les frais seront à nouveau actifs dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactiverForm" method="POST"
                        action="{{ route('admin.frais-scolaires.mass.reactiver') }}">
                        @csrf
                        <input type="hidden" name="frais_ids" id="massReactiverIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-refresh-cw me-2"></i>Réactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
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

        .dropdown-menu button.dropdown-item.text-warning:hover {
            background-color: #ffc107 !important;
            color: white !important;
        }

        .dropdown-menu button.dropdown-item.text-success:hover {
            background-color: #198754 !important;
            color: white !important;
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
    </style>
@endpush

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
                        url: '{{ route('admin.frais-scolaires.search') }}',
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
                results.forEach(function(frais) {
                    const statutBadgeClass = frais.actif ? 'badge bg-soft-success text-success' :
                        'badge bg-soft-secondary text-secondary';
                    const statutText = frais.actif ? 'Actif' : 'Inactif';
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${frais.id}" 
                           data-designation="${frais.designation}"
                           data-montant="${frais.montant}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${frais.designation ? frais.designation.charAt(0).toUpperCase() : 'F'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${frais.designation}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-info text-info">${frais.montant_formate || frais.montant + ' ' + (frais.devise || 'FC')}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-tag me-1"></i>${frais.type_libelle || frais.type || 'Non spécifié'}
                                    </small>
                                    <small class="text-muted ms-2">
                                        <i class="feather-home me-1"></i>${frais.classe || 'Toutes classes'}
                                    </small>
                                    <span class="${statutBadgeClass} ms-2">${statutText}</span>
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
                const searchTerm = $(this).data('designation');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.frais-scolaires.index') }}?search=' +
                    encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.frais-scolaires.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES (avec statut) ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.frais-scolaires.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut !== '') params.push('statut=' + encodeURIComponent(statut));

                const type = $('#typeFilter').val();
                if (type) params.push('type=' + encodeURIComponent(type));

                const typeTranche = $('#typeTrancheFilter').val();
                if (typeTranche) params.push('type_tranche=' + encodeURIComponent(typeTranche));

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee_scolaire_id=' + encodeURIComponent(annee));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.frais-scolaires.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massDesactiverBtn = $('#massDesactiverBtn');
            const massReactiverBtn = $('#massReactiverBtn');
            const massEditBtn = $('#massEditBtn');
            const desactiverCount = $('#desactiverCount');
            const reactiverCount = $('#reactiverCount');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.frais-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let inactifs = 0;

                    checkedCheckboxes.each(function() {
                        const actif = $(this).data('actif') == '1';
                        if (actif) actifs++;
                        else inactifs++;
                    });

                    selectedCountBadge.text(`${count} frais sélectionné(s)`);

                    if (actifs > 0 && inactifs > 0) {
                        selectedStatsBadge.text(`${actifs} actif · ${inactifs} inactif`).show();
                        massDesactiverBtn.hide();
                        massReactiverBtn.hide();
                        massEditBtn.hide();
                        massEditHint.html('Sélectionnez des frais du même type');
                    } else {
                        selectedStatsBadge.hide();

                        if (actifs > 0) {
                            massDesactiverBtn.show();
                            massReactiverBtn.hide();
                            desactiverCount.text(actifs);
                            massEditBtn.show();
                            editCount.text(count);
                            massEditHint.html('Désactivation: ' + actifs + ' frais · Modification: ' + count +
                                ' frais');
                        } else if (inactifs > 0) {
                            massDesactiverBtn.hide();
                            massReactiverBtn.show();
                            reactiverCount.text(inactifs);
                            massEditBtn.show();
                            editCount.text(count);
                            massEditHint.html('Réactivation: ' + inactifs + ' frais · Modification: ' + count +
                                ' frais');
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
                $('.frais-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.frais-checkbox', function() {
                const allChecked = $('.frais-checkbox:checked').length === $('.frais-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.frais-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ DÉSACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.desactiver-frais', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const fraisId = $(this).data('id');
                const fraisDesignation = $(this).data('designation');

                $('#desactiverFraisDesignation').text(fraisDesignation);
                $('#desactiverFraisForm').attr('action', '/admin/frais-scolaires/desactiver/' + fraisId);
                new bootstrap.Modal(document.getElementById('desactiverFraisModal')).show();
            });

            // ============ RÉACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.reactiver-frais', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const fraisId = $(this).data('id');
                const fraisDesignation = $(this).data('designation');

                $('#reactiverFraisDesignation').text(fraisDesignation);
                $('#reactiverFraisForm').attr('action', '/admin/frais-scolaires/reactiver/' + fraisId);
                new bootstrap.Modal(document.getElementById('reactiverFraisModal')).show();
            });

            // ============ DÉSACTIVATION DE MASSE ============
            massDesactiverBtn.on('click', function() {
                const selectedIds = [];
                $('.frais-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDesactiverCount').text(selectedIds.length);
                $('#massDesactiverIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDesactiverModal')).show();
            });

            // ============ RÉACTIVATION DE MASSE ============
            massReactiverBtn.on('click', function() {
                const selectedIds = [];
                $('.frais-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massReactiverCount').text(selectedIds.length);
                $('#massReactiverIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massReactiverModal')).show();
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedIds = [];
                $('.frais-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un frais'
                    });
                    return;
                }

                window.location.href = '{{ route('admin.frais-scolaires.edit.multiple') }}?ids=' +
                    selectedIds.join(',');
            });
        });
    </script>
@endpush
