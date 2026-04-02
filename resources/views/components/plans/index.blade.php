@extends('base-super-admin')

@section('title')
    Gestion des plans d'abonnement - {{ $plateforme->nom ?? 'EduConnect RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des plans d'abonnement</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Plans</li>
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
                                        <i class="feather-package fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                                        <span class="text-muted">Total plans</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+{{ $stats['croissance'] ?? 8 }}%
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
                                        <h2 class="fw-bold mb-0">{{ $stats['actifs'] }}</h2>
                                        <span class="text-muted">Plans actifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $stats['total'] > 0 ? ($stats['actifs'] / $stats['total']) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ $stats['total'] > 0 ? round(($stats['actifs'] / $stats['total']) * 100, 1) : 0 }}%
                                        du total
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte : Plans populaires -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-star fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['populaires'] ?? 0 }}</h2>
                                        <span class="text-muted">Plans populaires</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-info me-1"></i>
                                        Mis en avant
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-dollar-sign fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['prix_moyen'] ?? 0, 0, ',', ' ') }}
                                        </h2>
                                        <span class="text-muted">Prix moyen/mois</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Min: {{ number_format($stats['prix_min'] ?? 0, 0, ',', ' ') }} | Max:
                                        {{ number_format($stats['prix_max'] ?? 0, 0, ',', ' ') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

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
                                            <a href="{{ route('dashboard.super-admin.plans.index') }}"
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
                                            <label class="form-label fw-semibold">Rechercher un plan</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, code, description..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('dashboard.super-admin.plans.index') }}"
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
                                                style="width: auto; min-width: 130px;">
                                                <option value="">Tous statuts</option>
                                                <option value="1" {{ request('actif') === '1' ? 'selected' : '' }}>
                                                    Actifs</option>
                                                <option value="0" {{ request('actif') === '0' ? 'selected' : '' }}>
                                                    Inactifs</option>
                                            </select>

                                            <select id="populaireFilter" class="form-select"
                                                style="width: auto; min-width: 140px;">
                                                <option value="">Populaire</option>
                                                <option value="1"
                                                    {{ request('est_populaire') == '1' ? 'selected' : '' }}>Populaires
                                                </option>
                                                <option value="0"
                                                    {{ request('est_populaire') == '0' ? 'selected' : '' }}>Non populaires
                                                </option>
                                            </select>

                                            <select id="visibleFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Visibilité</option>
                                                <option value="1"
                                                    {{ request('visible_public') === '1' ? 'selected' : '' }}>Visibles
                                                    public</option>
                                                <option value="0"
                                                    {{ request('visible_public') === '0' ? 'selected' : '' }}>Masqués
                                                </option>
                                            </select>

                                            <select id="deviseFilter" class="form-select"
                                                style="width: auto; min-width: 130px;">
                                                <option value="">Toutes devises</option>
                                                @foreach ($devises as $devise)
                                                    <option value="{{ $devise->id }}"
                                                        {{ request('devise_id') == $devise->id ? 'selected' : '' }}>
                                                        {{ $devise->code }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('dashboard.super-admin.plans.index') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') ||
                                        request('actif') !== null ||
                                        request('est_populaire') !== null ||
                                        request('visible_public') !== null ||
                                        request('devise_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('actif') !== null)
                                                <span
                                                    class="badge bg-soft-{{ request('actif') == '1' ? 'success' : 'secondary' }} text-{{ request('actif') == '1' ? 'success' : 'secondary' }} p-2">
                                                    <i
                                                        class="feather-{{ request('actif') == '1' ? 'check-circle' : 'x-circle' }} me-1"></i>
                                                    {{ request('actif') == '1' ? 'Actifs' : 'Inactifs' }}
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->except(['actif', 'page']))) }}"
                                                        class="ms-2 text-{{ request('actif') == '1' ? 'success' : 'secondary' }}">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('est_populaire') !== null)
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-star me-1"></i>
                                                    {{ request('est_populaire') == '1' ? 'Populaires' : 'Non populaires' }}
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->except(['est_populaire', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('visible_public') !== null)
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-eye me-1"></i>
                                                    {{ request('visible_public') == '1' ? 'Visibles' : 'Masqués' }}
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->except(['visible_public', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('devise_id'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-dollar-sign me-1"></i>
                                                    Devise:
                                                    {{ $devises->firstWhere('id', request('devise_id'))->code ?? request('devise_id') }}
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->except(['devise_id', 'page']))) }}"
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
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des plans ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-package me-2"></i>
                                    Liste des plans d'abonnement
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('dashboard.super-admin.plans.export', ['format' => 'csv']) }}"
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
                                            <a href="{{ route('dashboard.super-admin.plans.create') }}"
                                                class="dropdown-item">
                                                <i class="feather-plus me-2"></i>Nouveau plan
                                            </a>
                                            <a href="{{ route('dashboard.super-admin.plans.create.multiple') }}"
                                                class="dropdown-item">
                                                <i class="feather-layers me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('dashboard.super-admin.plans.export', ['format' => 'csv']) }}"
                                                class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <a href="{{ route('dashboard.super-admin.plans.export', ['format' => 'pdf']) }}"
                                                class="dropdown-item">
                                                <i class="feather-file-text me-2"></i>Exporter PDF
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('dashboard.super-admin.plans.index') }}"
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
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->query(), ['sort_by' => 'nom_plan', 'sort_dir' => $sortBy == 'nom_plan' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Plan
                                                        @if ($sortBy == 'nom_plan')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->query(), ['sort_by' => 'code_plan', 'sort_dir' => $sortBy == 'code_plan' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Code
                                                        @if ($sortBy == 'code_plan')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->query(), ['sort_by' => 'prix_mensuel', 'sort_dir' => $sortBy == 'prix_mensuel' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Prix mensuel
                                                        @if ($sortBy == 'prix_mensuel')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->query(), ['sort_by' => 'prix_annuel', 'sort_dir' => $sortBy == 'prix_annuel' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Prix annuel
                                                        @if ($sortBy == 'prix_annuel')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Souscriptions</th>
                                                <th scope="col">
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->query(), ['sort_by' => 'ordre_affichage', 'sort_dir' => $sortBy == 'ordre_affichage' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Ordre
                                                        @if ($sortBy == 'ordre_affichage')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('dashboard.super-admin.plans.index', array_merge(request()->query(), ['sort_by' => 'actif', 'sort_dir' => $sortBy == 'actif' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if ($sortBy == 'actif')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($plans as $plan)
                                            <tr>
                                                <td>
                                                    <div class="form-check">
                                                        <input class="form-check-input plan-checkbox" type="checkbox"
                                                            value="{{ $plan->id }}"
                                                            data-statut="{{ $plan->actif ? 'actif' : 'inactif' }}"
                                                            data-populaire="{{ $plan->est_populaire ? '1' : '0' }}">
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-image me-3">
                                                            @if ($plan->icone)
                                                                <div class="avatar-text avatar-md rounded-circle"
                                                                    style="background-color: {{ $plan->couleur_hex ?? '#3454d1' }}; color: white;">
                                                                    <i class="feather-{{ $plan->icone }}"></i>
                                                                </div>
                                                            @else
                                                                <div
                                                                    class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                                    <i class="feather-package"></i>
                                                                </div>
                                                            @endif
                                                        </div>
                                                        <div>
                                                            <span class="fw-bold text-dark">
                                                                {{ $plan->nom_plan }}
                                                            </span>
                                                            @if ($plan->badge_texte)
                                                                <span class="badge ms-2"
                                                                    style="background-color: {{ $plan->couleur_hex ?? '#3454d1' }}; color: white;">
                                                                    {{ $plan->badge_texte }}
                                                                </span>
                                                            @endif
                                                            @if ($plan->est_populaire)
                                                                <span class="badge bg-soft-warning text-warning ms-1">
                                                                    <i class="feather-star"></i>
                                                                </span>
                                                            @endif
                                                            @if ($plan->description)
                                                                <span class="fs-12 d-block text-muted text-truncate"
                                                                    style="max-width: 200px;">
                                                                    {{ Str::limit($plan->description, 50) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-info text-info">
                                                        {{ $plan->code_plan }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold">
                                                        {{ number_format($plan->prix_mensuel, 0, ',', ' ') }}
                                                    </span>
                                                    <small
                                                        class="text-muted d-block">{{ $plan->devise->code ?? 'CDF' }}</small>
                                                </td>
                                                <td>
                                                    @if ($plan->prix_annuel)
                                                        <span>{{ number_format($plan->prix_annuel, 0, ',', ' ') }}</span>
                                                        <small
                                                            class="text-muted d-block">{{ $plan->devise->code ?? 'CDF' }}</small>
                                                    @else
                                                        <span class="text-muted">—</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="fw-semibold">{{ $plan->souscriptions_count }}</span>
                                                    @if ($plan->souscriptions_count > 0)
                                                        <small class="text-muted d-block">actives:
                                                            {{ $plan->souscriptions()->where('statut', 'active')->count() }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-secondary text-secondary">
                                                        {{ $plan->ordre_affichage }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @php
                                                        $statutColor = $plan->actif ? 'success' : 'secondary';
                                                        $statutLibelle = $plan->actif ? 'Actif' : 'Inactif';
                                                    @endphp
                                                    <span
                                                        class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                        {{ $statutLibelle }}
                                                    </span>
                                                    @if (!$plan->visible_public)
                                                        <small class="text-muted d-block">masqué</small>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="dropdown">
                                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                            data-bs-toggle="dropdown">
                                                            <i class="feather-more-vertical"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <button type="button" class="dropdown-item view-details"
                                                                data-id="{{ $plan->id }}">
                                                                <i class="feather-info me-2"></i>Détails complets
                                                            </button>
                                                           
                                                            <div class="dropdown-divider"></div>

                                                            @if ($plan->actif)
                                                                <button type="button"
                                                                    class="dropdown-item text-warning toggle-status"
                                                                    data-id="{{ $plan->id }}"
                                                                    data-name="{{ $plan->nom_plan }}"
                                                                    data-action="desactiver">
                                                                    <i class="feather-pause-circle me-2"></i>Désactiver
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                    class="dropdown-item text-success toggle-status"
                                                                    data-id="{{ $plan->id }}"
                                                                    data-name="{{ $plan->nom_plan }}"
                                                                    data-action="activer">
                                                                    <i class="feather-play-circle me-2"></i>Activer
                                                                </button>
                                                            @endif

                                                            @if (!$plan->est_populaire)
                                                                <button type="button"
                                                                    class="dropdown-item text-warning toggle-populaire"
                                                                    data-id="{{ $plan->id }}"
                                                                    data-name="{{ $plan->nom_plan }}"
                                                                    data-action="populaire">
                                                                    <i class="feather-star me-2"></i>Marquer populaire
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                    class="dropdown-item text-secondary toggle-populaire"
                                                                    data-id="{{ $plan->id }}"
                                                                    data-name="{{ $plan->nom_plan }}"
                                                                    data-action="non-populaire">
                                                                    <i class="feather-star-off me-2"></i>Enlever populaire
                                                                </button>
                                                            @endif

                                                            @if (!$plan->visible_public)
                                                                <button type="button"
                                                                    class="dropdown-item text-info toggle-visibilite"
                                                                    data-id="{{ $plan->id }}"
                                                                    data-name="{{ $plan->nom_plan }}"
                                                                    data-action="afficher">
                                                                    <i class="feather-eye me-2"></i>Afficher publiquement
                                                                </button>
                                                            @else
                                                                <button type="button"
                                                                    class="dropdown-item text-secondary toggle-visibilite"
                                                                    data-id="{{ $plan->id }}"
                                                                    data-name="{{ $plan->nom_plan }}"
                                                                    data-action="masquer">
                                                                    <i class="feather-eye-off me-2"></i>Masquer
                                                                </button>
                                                            @endif

                                                            <div class="dropdown-divider"></div>

                                                            <button type="button"
                                                                class="dropdown-item text-primary duplicate-plan"
                                                                data-id="{{ $plan->id }}"
                                                                data-name="{{ $plan->nom_plan }}">
                                                                <i class="feather-copy me-2"></i>Dupliquer
                                                            </button>

                                                            <button type="button"
                                                                class="dropdown-item text-danger delete-plan"
                                                                data-id="{{ $plan->id }}"
                                                                data-name="{{ $plan->nom_plan }}">
                                                                <i class="feather-trash-2 me-2"></i>Supprimer
                                                            </button>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="10" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="feather-package fs-40 mb-3 d-block"></i>
                                                        <p class="mb-2 fw-semibold">Aucun plan trouvé</p>
                                                        <p class="fs-13 mb-3">Aucun plan ne correspond à vos critères
                                                            de recherche.</p>
                                                        <a href="{{ route('dashboard.super-admin.plans.create') }}"
                                                            class="btn btn-primary">
                                                            <i class="feather-plus me-2"></i>Créer un plan
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($plans->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $plans->firstItem() }} à {{ $plans->lastItem() }} sur
                                            {{ $plans->total() }} plans
                                        </div>
                                        <div>
                                            {{ $plans->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des plans ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/home-page/Super-admin/footer/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 plan(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 actif · 0
                            inactif</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massActivateBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-play-circle me-2"></i>Activer (<span id="activateCount">0</span>)
                    </button>
                    <button type="button" id="massDeactivateBtn" class="btn btn-warning flex-fill"
                        style="display: none;">
                        <i class="feather-pause-circle me-2"></i>Désactiver (<span id="deactivateCount">0</span>)
                    </button>

                    <!-- BOUTON MODIFICATION - ÉDITION MULTIPLE -->
                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                        <i class="feather-edit me-2"></i>Modifier multiple (<span id="editCount">1</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">
                            <span class="badge bg-soft-warning text-warning me-1">⚠️</span>
                            Modification multiple: sélectionnez les plans à modifier
                        </span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE CONFIRMATION ============ -->
    <!-- Modal de confirmation d'activation/désactivation individuelle -->
    <div class="modal fade" id="toggleStatusModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="toggleStatusTitle">Confirmer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p id="toggleStatusMessage">Êtes-vous sûr de vouloir <span id="toggleStatusAction"></span> le plan
                        <strong id="toggleStatusName"></strong> ?
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="toggleStatusForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn" id="toggleStatusButton">Confirmer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de suppression -->
    <div class="modal fade" id="deletePlanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le plan <strong id="deletePlanName"></strong> ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est réversible (soft delete). Le plan pourra être restauré.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deletePlanForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de duplication -->
    <div class="modal fade" id="duplicatePlanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-primary">Confirmer la duplication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir dupliquer le plan <strong id="duplicatePlanName"></strong> ?</p>
                    <p class="text-primary mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Un nouveau plan sera créé avec le suffixe "(Copie)".</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="duplicatePlanForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">
                            <i class="feather-copy me-2"></i>Dupliquer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation d'activation de masse -->
    <div class="modal fade" id="massActivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer l'activation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir activer <strong id="massActivateCount">0</strong> plan(s) ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les plans seront disponibles pour les souscriptions.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massActivateForm" method="POST"
                        action="{{ route('dashboard.super-admin.plans.mass.activate') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="plan_ids" id="massActivateIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-play-circle me-2"></i>Activer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de désactivation de masse -->
    <div class="modal fade" id="massDeactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer la désactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver <strong id="massDeactivateCount">0</strong> plan(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les plans ne seront plus disponibles pour les nouvelles souscriptions.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeactivateForm" method="POST"
                        action="{{ route('dashboard.super-admin.plans.mass.deactivate') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="plan_ids" id="massDeactivateIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-pause-circle me-2"></i>Désactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ MODAL POUR LES DÉTAILS DU PLAN (PARTIEL) -->
    @include('components.plans.partials.plan-details-modal')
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

        .text-truncate {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        td {
            vertical-align: middle;
        }

        .text-center {
            text-align: center;
        }

        .bg-soft-dark {
            background-color: rgba(52, 58, 64, 0.15) !important;
        }

        .text-dark {
            color: #343a40 !important;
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

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            clear: both;
            font-weight: 400;
            color: #212529;
            text-align: inherit;
            text-decoration: none;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            color: #1e2125;
            background-color: #f8f9fa;
        }

        .dropdown-menu button.dropdown-item.text-warning:hover {
            color: #fff !important;
            background-color: #ffc107 !important;
        }

        .dropdown-menu button.dropdown-item.text-success:hover {
            color: #fff !important;
            background-color: #198754 !important;
        }

        .dropdown-menu button.dropdown-item.text-danger:hover {
            color: #fff !important;
            background-color: #dc3545 !important;
        }

        .dropdown-menu button.dropdown-item.text-primary:hover {
            color: #fff !important;
            background-color: #3454d1 !important;
        }

        .dropdown-menu button.dropdown-item i {
            margin-right: 0.5rem;
        }

        .avatar-text.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }

        .avatar-text.bg-success {
            background-color: #198754 !important;
            color: #fff !important;
        }

        .avatar-text.bg-primary {
            background-color: #3454d1 !important;
            color: #fff !important;
        }

        .avatar-text.bg-info {
            background-color: #0dcaf0 !important;
            color: #212529 !important;
        }

        .avatar-text.bg-secondary {
            background-color: #6c757d !important;
            color: #fff !important;
        }

        .avatar-text.bg-danger {
            background-color: #dc3545 !important;
            color: #fff !important;
        }

        .avatar-text.bg-warning:hover {
            background-color: #ffca2c !important;
            color: #212529 !important;
        }

        .avatar-text.bg-success:hover {
            background-color: #157347 !important;
        }

        .avatar-text.bg-primary:hover {
            background-color: #2a3f9e !important;
        }

        .avatar-text.bg-info:hover {
            background-color: #31d2f2 !important;
            color: #212529 !important;
        }

        .avatar-text.bg-secondary:hover {
            background-color: #5a6268 !important;
        }

        .avatar-text.bg-danger:hover {
            background-color: #bb2d3b !important;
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

        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Tooltip initialization
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Toggle expand card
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
                        url: '{{ route('dashboard.super-admin.plans.search') }}',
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
                results.forEach(function(plan) {
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${plan.id}" 
                           data-nom="${plan.nom_plan}"
                           data-code="${plan.code_plan}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    <i class="feather-package"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${plan.nom_plan}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-info text-info">${plan.code_plan}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-dollar-sign me-1"></i>${plan.prix_mensuel} ${plan.devise}/mois
                                    </small>
                                    ${plan.badge_html}
                                </div>
                            </div>
                        </a>
                    `;
                });

                autocompleteResults.html(html).show();
            }

            // Fermer l'autocomplétion en cliquant ailleurs
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchInput, #autocompleteResults').length) {
                    autocompleteResults.hide();
                }
            });

            // Gestionnaire pour les résultats de recherche
            $(document).on('click', '.search-result', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const searchTerm = $(this).data('nom');
                searchInput.val(searchTerm);
                autocompleteResults.hide();

                window.location.href = '{{ route('dashboard.super-admin.plans.index') }}?search=' +
                    encodeURIComponent(searchTerm);
            });

            // Soumettre la recherche avec Enter
            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href =
                            '{{ route('dashboard.super-admin.plans.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('dashboard.super-admin.plans.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut !== '') params.push('actif=' + encodeURIComponent(statut));

                const populaire = $('#populaireFilter').val();
                if (populaire !== '') params.push('est_populaire=' + encodeURIComponent(populaire));

                const visible = $('#visibleFilter').val();
                if (visible !== '') params.push('visible_public=' + encodeURIComponent(visible));

                const devise = $('#deviseFilter').val();
                if (devise) params.push('devise_id=' + encodeURIComponent(devise));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('dashboard.super-admin.plans.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massActivateBtn = $('#massActivateBtn');
            const massDeactivateBtn = $('#massDeactivateBtn');
            const massEditBtn = $('#massEditBtn');
            const activateCount = $('#activateCount');
            const deactivateCount = $('#deactivateCount');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            // Fonction pour mettre à jour l'état du bouton flottant
            function updateMassActions() {
                const checkedCheckboxes = $('.plan-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let inactifs = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        if (statut === 'actif') actifs++;
                        else if (statut === 'inactif') inactifs++;
                    });

                    selectedCountBadge.text(`${count} plan(s) sélectionné(s)`);

                    if (actifs > 0 && inactifs > 0) {
                        selectedStatsBadge.text(`${actifs} actif · ${inactifs} inactif`).show();
                        massActivateBtn.hide();
                        massDeactivateBtn.hide();
                        massEditBtn.show();
                        editCount.text(count);
                        massEditHint.html(`Modifier les ${count} plan(s) sélectionné(s) (édition multiple)`);
                    } else {
                        selectedStatsBadge.hide();

                        if (actifs > 0) {
                            massActivateBtn.hide();
                            massDeactivateBtn.show();
                            deactivateCount.text(actifs);
                            massEditBtn.show();
                            editCount.text(actifs);
                            massEditHint.html(`Modifier les ${actifs} plan(s) actif(s) (édition multiple)`);
                        } else if (inactifs > 0) {
                            massActivateBtn.show();
                            massDeactivateBtn.hide();
                            activateCount.text(inactifs);
                            massEditBtn.show();
                            editCount.text(inactifs);
                            massEditHint.html(`Modifier les ${inactifs} plan(s) inactif(s) (édition multiple)`);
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

            // Sélectionner tout
            selectAllCheckbox.on('change', function() {
                const isChecked = $(this).prop('checked');
                $('.plan-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            // Sélection individuelle
            $(document).on('change', '.plan-checkbox', function() {
                const allChecked = $('.plan-checkbox:checked').length === $('.plan-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            // Effacer la sélection
            clearSelectionBtn.on('click', function() {
                $('.plan-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            // Fermer le FAB
            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ ACTIVATION DE MASSE ============
            massActivateBtn.on('click', function() {
                const selectedIds = [];
                $('.plan-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massActivateCount').text(selectedIds.length);
                $('#massActivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massActivateModal')).show();
            });

            // ============ DÉSACTIVATION DE MASSE ============
            massDeactivateBtn.on('click', function() {
                const selectedIds = [];
                $('.plan-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDeactivateCount').text(selectedIds.length);
                $('#massDeactivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDeactivateModal')).show();
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedIds = [];
                $('.plan-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un plan à modifier'
                    });
                    return;
                }

                const url = '{{ route("dashboard.super-admin.plans.edit.multiple") }}?ids=' + selectedIds.join(',');

                Swal.fire({
                    title: 'Redirection...',
                    text: 'Chargement du formulaire de modification multiple',
                    timer: 1000,
                    showConfirmButton: false
                });

                setTimeout(function() {
                    window.location.href = url;
                }, 800);
            });

            // ============ DÉTAILS DU PLAN (MODAL) ============
            // Le script est maintenant dans le partiel

            // ============ ACTIVATION/DÉSACTIVATION INDIVIDUELLE ============
            $('.toggle-status').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const planId = $(this).data('id');
                const planName = $(this).data('name');
                const action = $(this).data('action');

                const isActivation = action === 'activer';
                const title = isActivation ? 'Confirmer l\'activation' : 'Confirmer la désactivation';
                const actionText = isActivation ? 'activer' : 'désactiver';
                const buttonClass = isActivation ? 'btn-success' : 'btn-warning';
                const icon = isActivation ? 'play-circle' : 'pause-circle';

                $('#toggleStatusTitle').text(title);
                $('#toggleStatusAction').text(actionText);
                $('#toggleStatusName').text(planName);
                $('#toggleStatusButton').removeClass('btn-success btn-warning').addClass(buttonClass);
                $('#toggleStatusButton').html(
                    `<i class="feather-${icon} me-2"></i>${isActivation ? 'Activer' : 'Désactiver'}`);

                const url = '/dashboard/super-admin/plans/toggle-actif/' + planId;

                $('#toggleStatusForm').attr('action', url);

                new bootstrap.Modal(document.getElementById('toggleStatusModal')).show();
            });

            // ============ MARQUER POPULAIRE / NON POPULAIRE ============
            $('.toggle-populaire').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const planId = $(this).data('id');
                const planName = $(this).data('name');
                const action = $(this).data('action');

                const isPopulaire = action === 'populaire';
                const title = isPopulaire ? 'Marquer comme populaire' : 'Enlever le statut populaire';
                const message = isPopulaire ?
                    `Voulez-vous marquer le plan <strong>${planName}</strong> comme populaire ?` :
                    `Voulez-vous enlever le statut populaire du plan <strong>${planName}</strong> ?`;

                Swal.fire({
                    title: title,
                    html: message,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: isPopulaire ? '#ffc107' : '#6c757d',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: isPopulaire ? 'Oui, marquer' : 'Oui, enlever'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = '/dashboard/super-admin/plans/toggle-populaire/' + planId;

                        $.ajax({
                            url: url,
                            method: 'PUT',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès',
                                    text: response.message || 'Opération effectuée',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: xhr.responseJSON?.message || 'Une erreur est survenue'
                                });
                            }
                        });
                    }
                });
            });

            // ============ VISIBILITÉ PUBLIQUE ============
            $('.toggle-visibilite').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const planId = $(this).data('id');
                const planName = $(this).data('name');
                const action = $(this).data('action');

                const isAfficher = action === 'afficher';
                const title = isAfficher ? 'Afficher publiquement' : 'Masquer';
                const message = isAfficher ?
                    `Voulez-vous rendre le plan <strong>${planName}</strong> visible sur le site public ?` :
                    `Voulez-vous masquer le plan <strong>${planName}</strong> du site public ?`;

                Swal.fire({
                    title: title,
                    html: message,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: isAfficher ? '#0dcaf0' : '#6c757d',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: isAfficher ? 'Oui, afficher' : 'Oui, masquer'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = '/dashboard/super-admin/plans/toggle-visible/' + planId;

                        $.ajax({
                            url: url,
                            method: 'PUT',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Succès',
                                    text: response.message || 'Opération effectuée',
                                    timer: 1500,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: xhr.responseJSON?.message || 'Une erreur est survenue'
                                });
                            }
                        });
                    }
                });
            });

            // ============ DUPLICATION ============
            $('.duplicate-plan').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const planId = $(this).data('id');
                const planName = $(this).data('name');

                $('#duplicatePlanName').text(planName);
                const url = '/dashboard/super-admin/plans/duplicate/' + planId;

                $('#duplicatePlanForm').attr('action', url);

                new bootstrap.Modal(document.getElementById('duplicatePlanModal')).show();
            });

            // ============ SUPPRESSION (SOFT DELETE) ============
            $('.delete-plan').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const planId = $(this).data('id');
                const planName = $(this).data('name');

                $('#deletePlanName').text(planName);
                const url = '/dashboard/super-admin/plans/delete/' + planId;

                $('#deletePlanForm').attr('action', url);

                new bootstrap.Modal(document.getElementById('deletePlanModal')).show();
            });

            // Gestionnaire de soumission du formulaire de suppression
            $('#deletePlanForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const url = form.attr('action');
                const modal = bootstrap.Modal.getInstance(document.getElementById('deletePlanModal'));

                if (modal) modal.hide();

                Swal.fire({
                    title: 'Suppression en cours...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: url,
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès !',
                                text: response.message || 'Plan supprimé avec succès',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message || 'Une erreur est survenue'
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error('Erreur:', xhr);
                        let errorMsg = 'Erreur lors de la suppression';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMsg = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: errorMsg
                        });
                    }
                });
            });

            // Gestionnaire de soumission du formulaire de duplication
            $('#duplicatePlanForm').on('submit', function(e) {
                e.preventDefault();

                const form = $(this);
                const url = form.attr('action');
                const modal = bootstrap.Modal.getInstance(document.getElementById('duplicatePlanModal'));

                if (modal) modal.hide();

                Swal.fire({
                    title: 'Duplication en cours...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: url,
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès !',
                                text: response.message || 'Plan dupliqué avec succès',
                                timer: 1500,
                                showConfirmButton: false
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message || 'Une erreur est survenue'
                            });
                        }
                    },
                    error: function(xhr) {
                        console.error('Erreur:', xhr);
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Impossible de dupliquer le plan'
                        });
                    }
                });
            });

            // ============ GESTION DES ERREURS AJAX ============
            $(document).ajaxError(function(event, xhr, settings, error) {
                console.error('AJAX Error:', {
                    url: settings.url,
                    method: settings.type,
                    status: xhr.status,
                    error: error
                });
            });

            // ============ MESSAGES FLASH ============
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '{{ session('success') }}',
                    timer: 3000,
                    showConfirmButton: true
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: '{{ session('error') }}',
                    timer: 5000,
                    showConfirmButton: true
                });
            @endif

            @if (session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Information',
                    text: '{{ session('info') }}',
                    timer: 4000,
                    showConfirmButton: true
                });
            @endif

            @if (session('warning'))
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: '{{ session('warning') }}',
                    timer: 4000,
                    showConfirmButton: true
                });
            @endif
        });
    </script>
@endpush