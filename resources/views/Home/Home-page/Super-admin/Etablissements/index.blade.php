@extends('base-super-admin')

@section('title')
    Gestion des établissements - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des établissements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Établissements</li>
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
                                        <i class="feather-users fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total_etablissements'] ?? 0 }}</h2>
                                        <span class="text-muted">Total établissements</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+{{ $stats['croissance'] ?? 0 }}%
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
                                        <h2 class="fw-bold mb-0">{{ $stats['etablissements_actifs'] ?? 0 }}</h2>
                                        <span class="text-muted">Établissements actifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['total_etablissements'] ?? 0) > 0 ? (($stats['etablissements_actifs'] ?? 0) / ($stats['total_etablissements'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Carte : Demandes en attente -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['demandes_attente'] ?? 0 }}</h2>
                                        <span class="text-muted">Demandes en attente</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-info me-1"></i>
                                        En attente de validation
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
                                        <i class="feather-file-text fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $etablissements->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $etablissements->currentPage() }} / {{ $etablissements->lastPage() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    <!-- [ Onglets ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" id="etablissementTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link {{ $activeTab == 'demandes' ? 'active' : '' }}" 
                                           id="demandes-tab" 
                                           data-bs-toggle="tab" 
                                           href="#demandes" 
                                           role="tab">
                                            <i class="feather-clock me-2"></i>
                                            Demandes en attente
                                            @if(($stats['demandes_attente'] ?? 0) > 0)
                                                <span class="badge bg-warning ms-2">{{ $stats['demandes_attente'] }}</span>
                                            @endif
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ $activeTab == 'etablissements' ? 'active' : '' }}" 
                                           id="etablissements-tab" 
                                           data-bs-toggle="tab" 
                                           href="#etablissements" 
                                           role="tab">
                                            <i class="feather-building me-2"></i>
                                            Établissements enregistrés
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="etablissementTabsContent">
                                    
                                    <!-- ============ ONGLET 1: DEMANDES EN ATTENTE ============ -->
                                    <div class="tab-pane fade {{ $activeTab == 'demandes' ? 'show active' : '' }}" 
                                         id="demandes" 
                                         role="tabpanel">
                                        
                                        <!-- Filtres pour les demandes -->
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0">
                                                        <i class="feather-search text-muted"></i>
                                                    </span>
                                                    <input type="text" id="searchDemandes" 
                                                           class="form-control border-start-0" 
                                                           placeholder="Rechercher une demande..."
                                                           value="{{ request('search_demandes') ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <select id="statutDemandeFilter" class="form-select">
                                                    <option value="">Tous les statuts</option>
                                                    <option value="en_attente" {{ request('statut_demande') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                                    <option value="valide" {{ request('statut_demande') == 'valide' ? 'selected' : '' }}>Validée</option>
                                                    <option value="refuse" {{ request('statut_demande') == 'refuse' ? 'selected' : '' }}>Refusée</option>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <select id="planFilter" class="form-select">
                                                    <option value="">Tous les plans</option>
                                                    @foreach($plans as $plan)
                                                        <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                                            {{ $plan->nom_plan }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <button id="applyDemandesFilters" class="btn btn-primary w-100">
                                                    <i class="feather-filter me-2"></i>Filtrer
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tableau des demandes -->
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Date</th>
                                                        <th>Soumetteur</th>
                                                        <th>Établissement</th>
                                                        <th>Plan</th>
                                                        <th>Statut</th>
                                                        <th>Documents</th>
                                                        <th class="text-end">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($demandes as $demande)
                                                        <tr>
                                                            <td>
                                                                <span class="text-muted">
                                                                    <i class="feather-calendar me-1"></i>
                                                                    {{ $demande->created_at->format('d/m/Y') }}
                                                                </span>
                                                                <small class="d-block text-muted">
                                                                    {{ $demande->created_at->format('H:i') }}
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <span class="fw-semibold">{{ $demande->nom_soumetteur }}</span>
                                                                <small class="d-block text-muted">
                                                                    <i class="feather-mail me-1"></i>{{ $demande->email_soumetteur }}
                                                                </small>
                                                                <small class="d-block text-muted">
                                                                    <i class="feather-phone me-1"></i>{{ $demande->telephone_soumetteur }}
                                                                </small>
                                                            </td>
                                                            <td>
                                                                <span class="d-block">{{ $demande->nom_etablissement ?? 'N/A' }}</span>
                                                                @if($demande->documents)
                                                                    @php
                                                                        $docs = is_string($demande->documents) ? json_decode($demande->documents, true) : $demande->documents;
                                                                        $etablissementsDocs = $docs['etablissements'] ?? [];
                                                                    @endphp
                                                                    @if(!empty($etablissementsDocs))
                                                                        <small class="text-muted">
                                                                            <i class="feather-file-text me-1"></i>
                                                                            {{ count($etablissementsDocs) }} document(s)
                                                                        </small>
                                                                    @endif
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-soft-info text-info">
                                                                    {{ $demande->plan->nom_plan ?? 'N/A' }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $statutColors = [
                                                                        'en_attente' => 'warning',
                                                                        'valide' => 'success',
                                                                        'refuse' => 'danger',
                                                                        'expire' => 'secondary'
                                                                    ];
                                                                    $statutLabels = [
                                                                        'en_attente' => 'En attente',
                                                                        'valide' => 'Validée',
                                                                        'refuse' => 'Refusée',
                                                                        'expire' => 'Expirée'
                                                                    ];
                                                                    $color = $statutColors[$demande->statut] ?? 'secondary';
                                                                @endphp
                                                                <span class="badge bg-soft-{{ $color }} text-{{ $color }}">
                                                                    {{ $statutLabels[$demande->statut] ?? $demande->statut }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex gap-1 flex-wrap">
                                                                    <!-- Bouton pour voir tous les documents -->
                                                                    @if($demande->documents || $demande->logo_path || $demande->agrement_path || $demande->statuts_path)
                                                                        <button class="btn btn-sm btn-outline-info view-documents" 
                                                                                data-id="{{ $demande->id }}"
                                                                                data-bs-toggle="tooltip" 
                                                                                title="Voir tous les documents">
                                                                            <i class="feather-eye"></i>
                                                                        </button>
                                                                        
                                                                        <!-- Logo -->
                                                                        @if($demande->logo_path)
                                                                            <a href="{{ route('dashboard.super-admin.etablissements.demandes.download-logo', $demande->id) }}" 
                                                                               class="btn btn-sm btn-outline-primary" 
                                                                               data-bs-toggle="tooltip" 
                                                                               title="Télécharger le logo"
                                                                               download>
                                                                                <i class="fas fa-image"></i>
                                                                            </a>
                                                                        @endif
                                                                        
                                                                        <!-- Agrément -->
                                                                        @if($demande->agrement_path)
                                                                            <a href="{{ route('dashboard.super-admin.etablissements.demandes.download-agrement', $demande->id) }}" 
                                                                               class="btn btn-sm btn-outline-primary" 
                                                                               data-bs-toggle="tooltip" 
                                                                               title="Télécharger l'agrément"
                                                                               download>
                                                                                <i class="fas fa-file-pdf text-danger"></i>
                                                                            </a>
                                                                        @endif
                                                                        
                                                                        <!-- Statuts -->
                                                                        @if($demande->statuts_path)
                                                                            <a href="{{ route('dashboard.super-admin.etablissements.demandes.download-statuts', $demande->id) }}" 
                                                                               class="btn btn-sm btn-outline-primary" 
                                                                               data-bs-toggle="tooltip" 
                                                                               title="Télécharger les statuts"
                                                                               download>
                                                                                <i class="fas fa-file-pdf text-success"></i>
                                                                            </a>
                                                                        @endif
                                                                        
                                                                        <!-- Tous les documents en ZIP -->
                                                                        <a href="{{ route('dashboard.super-admin.etablissements.demandes.documents', $demande->id) }}" 
                                                                           class="btn btn-sm btn-outline-secondary" 
                                                                           data-bs-toggle="tooltip" 
                                                                           title="Télécharger tous les documents (ZIP)">
                                                                            <i class="feather-download-cloud"></i>
                                                                        </a>
                                                                    @else
                                                                        <span class="text-muted">Aucun document</span>
                                                                    @endif
                                                                </div>
                                                            </td>
                                                            <td class="text-end">
                                                                @if($demande->statut == 'en_attente')
                                                                    <div class="btn-group" role="group">
                                                                        <!-- 🟢 CRÉER - Formulaire pré-rempli -->
                                                                        <a href="{{ route('dashboard.super-admin.etablissements.demandes.create-from-demand', $demande->id) }}" 
                                                                           class="btn btn-sm btn-success" 
                                                                           data-bs-toggle="tooltip" 
                                                                           title="Créer un établissement avec ces informations">
                                                                            <i class="feather-plus-circle"></i>
                                                                        </a>
                                                                        
                                                                        <!-- 🟡 REFUSER - Change le statut -->
                                                                        <button class="btn btn-sm btn-warning reject-demand" 
                                                                                data-id="{{ $demande->id }}"
                                                                                data-name="{{ $demande->nom_soumetteur }}"
                                                                                data-bs-toggle="tooltip" 
                                                                                title="Refuser la demande (conserver trace)">
                                                                            <i class="feather-x-circle"></i>
                                                                        </button>
                                                                        
                                                                        <!-- 🔴 SUPPRIMER - Suppression définitive -->
                                                                        <button class="btn btn-sm btn-danger delete-demand" 
                                                                                data-id="{{ $demande->id }}"
                                                                                data-name="{{ $demande->nom_soumetteur }}"
                                                                                data-bs-toggle="tooltip" 
                                                                                title="Supprimer définitivement la demande">
                                                                            <i class="feather-trash-2"></i>
                                                                        </button>
                                                                    </div>
                                                                @else
                                                                    <span class="text-muted">—</span>
                                                                @endif
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="7" class="text-center py-5">
                                                                <div class="text-muted">
                                                                    <i class="feather-inbox fs-40 mb-3 d-block"></i>
                                                                    <p class="mb-2 fw-semibold">Aucune demande en attente</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>
                                        
                                        <!-- Pagination des demandes -->
                                        @if(method_exists($demandes, 'links'))
                                            <div class="mt-3">
                                                {{ $demandes->appends(['tab' => 'demandes'])->links('pagination::bootstrap-5') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- ============ ONGLET 2: ÉTABLISSEMENTS ENREGISTRÉS ============ -->
                                    <div class="tab-pane fade {{ $activeTab == 'etablissements' ? 'show active' : '' }}" 
                                         id="etablissements" 
                                         role="tabpanel">
                                        
                                        <!-- Filtres et recherche -->
                                        <div class="row g-3 mb-4">
                                            <div class="col-lg-5">
                                                <div class="position-relative">
                                                    <label class="form-label fw-semibold">Rechercher un établissement</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-white border-end-0">
                                                            <i class="feather-search text-muted"></i>
                                                        </span>
                                                        <input type="text" id="searchEtablissement"
                                                            class="form-control border-start-0 ps-0"
                                                            placeholder="Nom, email, téléphone..."
                                                            value="{{ request('search') ?? '' }}" autocomplete="off">
                                                        @if (request('search'))
                                                            <a href="{{ route('dashboard.super-admin.etablissements.index', ['tab' => 'etablissements']) }}"
                                                                class="btn btn-outline-secondary">
                                                                <i class="feather-x"></i>
                                                            </a>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-lg-7">
                                                <label class="form-label fw-semibold">Filtres rapides</label>
                                                <div class="d-flex gap-2 flex-wrap">
                                                    <select id="typeFilter" class="form-select" style="width: auto; min-width: 140px;">
                                                        <option value="">Tous types</option>
                                                        @foreach($typesEtablissement ?? [] as $type)
                                                            <option value="{{ $type }}" {{ request('type') == $type ? 'selected' : '' }}>
                                                                {{ ucfirst($type) }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <select id="statutEtablissementFilter" class="form-select" style="width: auto; min-width: 140px;">
                                                        <option value="">Statut</option>
                                                        <option value="1" {{ request('active') === '1' ? 'selected' : '' }}>Actif</option>
                                                        <option value="0" {{ request('active') === '0' ? 'selected' : '' }}>Inactif</option>
                                                    </select>

                                                    <select id="statutSouscriptionFilter" class="form-select" style="width: auto; min-width: 160px;">
                                                        <option value="">Souscription</option>
                                                        @foreach($statutsSouscription ?? [] as $statut)
                                                            <option value="{{ $statut }}" {{ request('statut_souscription') == $statut ? 'selected' : '' }}>
                                                                {{ ucfirst($statut) }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <select id="planEtablissementFilter" class="form-select" style="width: auto; min-width: 140px;">
                                                        <option value="">Plan</option>
                                                        @foreach($plans as $plan)
                                                            <option value="{{ $plan->id }}" {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                                                {{ $plan->nom_plan }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    <button id="applyEtablissementFilters" class="btn btn-primary">
                                                        <i class="feather-filter me-2"></i>Appliquer
                                                    </button>
                                                    <a href="{{ route('dashboard.super-admin.etablissements.index', ['tab' => 'etablissements']) }}" 
                                                       class="btn btn-soft-secondary text-dark">
                                                        <i class="feather-rotate-ccw me-2"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Tableau des établissements -->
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
                                                            <a href="{{ route('dashboard.super-admin.etablissements.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc', 'tab' => 'etablissements'])) }}"
                                                                class="text-decoration-none text-dark d-flex align-items-center">
                                                                Établissement
                                                                @if ($sortBy == 'nom')
                                                                    <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                                @else
                                                                    <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                                @endif
                                                            </a>
                                                        </th>
                                                        <th scope="col">Contact</th>
                                                        <th scope="col">
                                                            <a href="{{ route('dashboard.super-admin.etablissements.index', array_merge(request()->query(), ['sort_by' => 'type', 'sort_dir' => $sortBy == 'type' && $sortDir == 'asc' ? 'desc' : 'asc', 'tab' => 'etablissements'])) }}"
                                                                class="text-decoration-none text-dark d-flex align-items-center">
                                                                Type
                                                                @if ($sortBy == 'type')
                                                                    <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                                @else
                                                                    <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                                @endif
                                                            </a>
                                                        </th>
                                                        <th scope="col">Plan</th>
                                                        <th scope="col">Souscription</th>
                                                        <th scope="col">Statut</th>
                                                        <th scope="col" class="text-end">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($etablissements as $etablissement)
                                                        <tr>
                                                            <td>
                                                                <div class="form-check">
                                                                    <input class="form-check-input etablissement-checkbox"
                                                                        type="checkbox" value="{{ $etablissement->id }}"
                                                                        data-statut="{{ $etablissement->active ? 'actif' : 'inactif' }}">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <div class="avatar-image me-3">
                                                                        @if($etablissement->logo_url)
                                                                            <img src="{{ asset($etablissement->logo_url) }}"
                                                                                alt="{{ $etablissement->nom }}"
                                                                                style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                                                        @else
                                                                            <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                                                {{ substr($etablissement->nom, 0, 2) }}
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    <div>
                                                                        <span class="fw-bold text-dark">
                                                                            {{ $etablissement->nom }}
                                                                        </span>
                                                                        @if($etablissement->sigle)
                                                                            <span class="fs-12 d-block text-muted">
                                                                                <i class="feather-tag me-1"></i>{{ $etablissement->sigle }}
                                                                            </span>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <span class="d-block">
                                                                    <i class="feather-mail me-1 text-muted"></i>
                                                                    {{ $etablissement->email ?? 'N/A' }}
                                                                </span>
                                                                <span class="d-block">
                                                                    <i class="feather-phone me-1 text-muted"></i>
                                                                    {{ $etablissement->telephone ?? 'N/A' }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                <span class="badge bg-soft-info text-info">
                                                                    {{ ucfirst($etablissement->type ?? 'N/A') }}
                                                                </span>
                                                            </td>
                                                            <td>
                                                                @if($etablissement->souscription && $etablissement->souscription->plan)
                                                                    <span class="fw-semibold">
                                                                        {{ $etablissement->souscription->plan->nom_plan }}
                                                                    </span>
                                                                    <small class="d-block text-muted">
                                                                        {{ number_format($etablissement->souscription->montant_souscrit, 0, ',', ' ') }} 
                                                                        {{ $etablissement->souscription->devise->code ?? 'CDF' }}/mois
                                                                    </small>
                                                                @else
                                                                    <span class="text-muted">Aucun plan</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @if($etablissement->souscription)
                                                                    @php
                                                                        $souscriptionColors = [
                                                                            'active' => 'success',
                                                                            'suspendue' => 'warning',
                                                                            'expiree' => 'danger',
                                                                            'periode_essai' => 'info',
                                                                        ];
                                                                        $souscriptionColor = $souscriptionColors[$etablissement->souscription->statut] ?? 'secondary';
                                                                    @endphp
                                                                    <span class="badge bg-soft-{{ $souscriptionColor }} text-{{ $souscriptionColor }}">
                                                                        {{ ucfirst($etablissement->souscription->statut) }}
                                                                    </span>
                                                                    <small class="d-block text-muted">
                                                                        Fin: {{ $etablissement->souscription->date_fin->format('d/m/Y') }}
                                                                    </small>
                                                                @else
                                                                    <span class="text-muted">Aucune</span>
                                                                @endif
                                                            </td>
                                                            <td>
                                                                @php
                                                                    $statutColor = $etablissement->active ? 'success' : 'secondary';
                                                                    $statutLibelle = $etablissement->active ? 'Actif' : 'Inactif';
                                                                @endphp
                                                                <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                                    {{ $statutLibelle }}
                                                                </span>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="dropdown">
                                                                    <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                        data-bs-toggle="dropdown">
                                                                        <i class="feather-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a href="{{ route('dashboard.super-admin.etablissements.show', $etablissement->id) }}" 
                                                                           class="dropdown-item">
                                                                            <i class="feather-eye me-2"></i>Détails
                                                                        </a>
                                                                        <div class="dropdown-divider"></div>
                                                                        
                                                                        @if($etablissement->souscription)
                                                                            @if($etablissement->souscription->statut == 'active')
                                                                                <button type="button" 
                                                                                        class="dropdown-item text-warning suspend-etablissement"
                                                                                        data-id="{{ $etablissement->id }}">
                                                                                    <i class="feather-pause-circle me-2"></i>Suspendre
                                                                                </button>
                                                                            @elseif($etablissement->souscription->statut == 'suspendue')
                                                                                <button type="button" 
                                                                                        class="dropdown-item text-success activate-etablissement"
                                                                                        data-id="{{ $etablissement->id }}">
                                                                                    <i class="feather-play-circle me-2"></i>Réactiver
                                                                                </button>
                                                                            @endif
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="8" class="text-center py-5">
                                                                <div class="text-muted">
                                                                    <i class="feather-building fs-40 mb-3 d-block"></i>
                                                                    <p class="mb-2 fw-semibold">Aucun établissement trouvé</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination -->
                                        @if($etablissements->hasPages())
                                            <div class="card-footer">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <div class="text-muted">
                                                        Affichage de {{ $etablissements->firstItem() }} à {{ $etablissements->lastItem() }} sur
                                                        {{ $etablissements->total() }} établissements
                                                    </div>
                                                    <div>
                                                        {{ $etablissements->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Onglets ] end -->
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

    <!-- MODAL DOCUMENTS -->
    <div class="modal fade" id="documentsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Documents de la demande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="documentsModalBody">
                    <!-- Contenu dynamique -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL VALIDATION -->
    <div class="modal fade" id="validateDemandModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Valider la demande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir valider la demande de <strong id="validateDemandName"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Un établissement sera automatiquement créé avec les informations fournies.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="validateDemandForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">
                            <i class="feather-check-circle me-2"></i>Valider et créer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL REFUS -->
    <div class="modal fade" id="rejectDemandModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Refuser la demande</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir refuser la demande de <strong id="rejectDemandName"></strong> ?</p>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motif du refus</label>
                        <textarea class="form-control" id="rejectMotif" rows="3" placeholder="Expliquez la raison du refus..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="rejectDemandForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="motif_refus" id="rejectMotifInput">
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-x-circle me-2"></i>Refuser
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL SUPPRESSION -->
    <div class="modal fade" id="deleteDemandModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer définitivement la demande de <strong id="deleteDemandName"></strong> ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible. Tous les documents associés seront également supprimés.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteDemandForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1.25rem;
        }
        .nav-tabs .nav-link.active {
            color: #3454d1;
            border-bottom-color: #3454d1;
            background-color: transparent;
        }
        .nav-tabs .nav-link .badge {
            font-size: 0.7rem;
        }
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
        .btn-group .btn {
            padding: 0.25rem 0.5rem;
        }
        .btn-outline-primary i.fa-image {
            color: #0d6efd;
        }
        .btn-outline-primary i.fa-file-pdf.text-danger {
            color: #dc3545 !important;
        }
        .btn-outline-primary i.fa-file-pdf.text-success {
            color: #198754 !important;
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // ============ GESTION DES ONGLETS ============
        @if(request('tab'))
            $('#etablissementTabs a[href="#{{ request('tab') }}"]').tab('show');
        @endif

        // ============ FILTRES DEMANDES ============
        $('#applyDemandesFilters').on('click', function() {
            let url = '{{ route('dashboard.super-admin.etablissements.index') }}?tab=demandes';
            const params = [];

            const search = $('#searchDemandes').val().trim();
            if (search) params.push('search_demandes=' + encodeURIComponent(search));

            const statut = $('#statutDemandeFilter').val();
            if (statut) params.push('statut_demande=' + encodeURIComponent(statut));

            const plan = $('#planFilter').val();
            if (plan) params.push('plan_id=' + encodeURIComponent(plan));

            if (params.length > 0) {
                window.location.href = url + '&' + params.join('&');
            } else {
                window.location.href = url;
            }
        });

        // ============ FILTRES ÉTABLISSEMENTS ============
        $('#applyEtablissementFilters').on('click', function() {
            let url = '{{ route('dashboard.super-admin.etablissements.index') }}?tab=etablissements';
            const params = [];

            const search = $('#searchEtablissement').val().trim();
            if (search) params.push('search=' + encodeURIComponent(search));

            const type = $('#typeFilter').val();
            if (type) params.push('type=' + encodeURIComponent(type));

            const active = $('#statutEtablissementFilter').val();
            if (active !== '') params.push('active=' + encodeURIComponent(active));

            const statutSouscription = $('#statutSouscriptionFilter').val();
            if (statutSouscription) params.push('statut_souscription=' + encodeURIComponent(statutSouscription));

            const plan = $('#planEtablissementFilter').val();
            if (plan) params.push('plan_id=' + encodeURIComponent(plan));

            if (params.length > 0) {
                window.location.href = url + '&' + params.join('&');
            } else {
                window.location.href = url;
            }
        });

        // ============ AFFICHER LES DOCUMENTS DANS LE MODAL ============
        $('.view-documents').on('click', function() {
            const demandeId = $(this).data('id');
            const modalBody = $('#documentsModalBody');
            
            modalBody.html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des documents...</p>
                </div>
            `);
            
            $.ajax({
                url: '{{ route("dashboard.super-admin.etablissements.demandes.show-documents", ":id") }}'.replace(':id', demandeId),
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        modalBody.html(response.html);
                    } else {
                        modalBody.html('<div class="alert alert-warning">' + (response.message || 'Aucun document trouvé') + '</div>');
                    }
                },
                error: function(xhr) {
                    console.error('Erreur:', xhr);
                    let errorMsg = 'Erreur lors du chargement des documents';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    modalBody.html('<div class="alert alert-danger">' + errorMsg + '</div>');
                }
            });
            
            new bootstrap.Modal(document.getElementById('documentsModal')).show();
        });

        // ============ TÉLÉCHARGER TOUS LES DOCUMENTS ============
        $('.download-all-documents').on('click', function() {
            const demandeId = $(this).data('id');
            window.location.href = '/dashboard/super-admin/etablissements/demandes/' + demandeId + '/documents';
        });

        // ============ VALIDATION DEMANDE ============
        $('.validate-demand').on('click', function() {
            const demandId = $(this).data('id');
            const demandName = $(this).data('name');

            $('#validateDemandName').text(demandName);
            $('#validateDemandForm').attr('action', '/dashboard/super-admin/etablissements/demandes/' + demandId + '/valider');
            new bootstrap.Modal(document.getElementById('validateDemandModal')).show();
        });

        // ============ REFUS DEMANDE ============
        $('.reject-demand').on('click', function() {
            const demandId = $(this).data('id');
            const demandName = $(this).data('name');

            $('#rejectDemandName').text(demandName);
            $('#rejectDemandForm').attr('action', '/dashboard/super-admin/etablissements/demandes/' + demandId + '/refuser');
            new bootstrap.Modal(document.getElementById('rejectDemandModal')).show();
        });

        // Mettre à jour le motif de refus
        $('#rejectMotif').on('input', function() {
            $('#rejectMotifInput').val($(this).val());
        });

        // ============ SUPPRESSION DEMANDE ============
        $('.delete-demand').on('click', function() {
            const demandId = $(this).data('id');
            const demandName = $(this).data('name');

            $('#deleteDemandName').text(demandName);
            $('#deleteDemandForm').attr('action', '/dashboard/super-admin/etablissements/demandes/' + demandId);
            new bootstrap.Modal(document.getElementById('deleteDemandModal')).show();
        });

        // Gestionnaire de soumission du formulaire de suppression
        $('#deleteDemandForm').on('submit', function(e) {
            e.preventDefault();
            
            const form = $(this);
            const url = form.attr('action');
            const modal = bootstrap.Modal.getInstance(document.getElementById('deleteDemandModal'));
            
            // Fermer le modal
            if (modal) modal.hide();
            
            // Afficher le chargement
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
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            // Redirection vers l'index
                            window.location.href = response.redirect || '{{ route('dashboard.super-admin.etablissements.index', ['tab' => 'demandes']) }}';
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

        // ============ SUSPENSION/RÉACTIVATION ÉTABLISSEMENT ============
        $('.suspend-etablissement').on('click', function() {
            const etablissementId = $(this).data('id');
            
            Swal.fire({
                title: 'Confirmer la suspension',
                text: 'Voulez-vous vraiment suspendre cet établissement ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ffc107',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, suspendre'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/super-admin/etablissements/suspendre/' + etablissementId,
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function() {
                            location.reload();
                        }
                    });
                }
            });
        });

        $('.activate-etablissement').on('click', function() {
            const etablissementId = $(this).data('id');
            
            Swal.fire({
                title: 'Confirmer la réactivation',
                text: 'Voulez-vous vraiment réactiver cet établissement ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#198754',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, réactiver'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/super-admin/etablissements/activer/' + etablissementId,
                        method: 'PUT',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        success: function() {
                            location.reload();
                        }
                    });
                }
            });
        });

        // ============ SÉLECTION DE MASSE ============
        const massActionsFab = $('#massActionsFab');
        const selectAllCheckbox = $('#selectAll');
        const selectedCountBadge = $('#selectedCountBadge');
        const selectedStatsBadge = $('#selectedStatsBadge');
        const massArchiveBtn = $('#massArchiveBtn');
        const massReactivateBtn = $('#massReactivateBtn');
        const massEditBtn = $('#massEditBtn');
        const archiveCount = $('#archiveCount');
        const reactivateCount = $('#reactivateCount');
        const editCount = $('#editCount');
        const clearSelectionBtn = $('#clearSelectionBtn');
        const closeMassActionsFab = $('#closeMassActionsFab');
        const massEditHint = $('#massEditHint');

        function updateMassActions() {
            const checkedCheckboxes = $('.etablissement-checkbox:checked');
            const count = checkedCheckboxes.length;

            if (count > 0) {
                let actifs = 0;
                let inactifs = 0;

                checkedCheckboxes.each(function() {
                    const statut = $(this).data('statut');
                    if (statut === 'actif') actifs++;
                    else if (statut === 'inactif') inactifs++;
                });

                selectedCountBadge.text(`${count} établissement(s) sélectionné(s)`);

                if (actifs > 0 && inactifs > 0) {
                    selectedStatsBadge.text(`${actifs} actif · ${inactifs} inactif`).show();
                    massArchiveBtn.hide();
                    massReactivateBtn.hide();
                    massEditBtn.hide();
                    massEditHint.html('Sélectionnez des établissements du même type');
                } else {
                    selectedStatsBadge.hide();

                    if (actifs > 0) {
                        massArchiveBtn.show();
                        massReactivateBtn.hide();
                        archiveCount.text(actifs);
                        massEditBtn.hide();
                        massEditHint.html('Désactiver les établissements sélectionnés');
                    } else if (inactifs > 0) {
                        massArchiveBtn.hide();
                        massReactivateBtn.show();
                        reactivateCount.text(inactifs);
                        massEditBtn.hide();
                        massEditHint.html('Activer les établissements sélectionnés');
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
            $('.etablissement-checkbox').prop('checked', isChecked);
            updateMassActions();
        });

        $(document).on('change', '.etablissement-checkbox', function() {
            const allChecked = $('.etablissement-checkbox:checked').length === $('.etablissement-checkbox').length;
            selectAllCheckbox.prop('checked', allChecked);
            updateMassActions();
        });

        clearSelectionBtn.on('click', function() {
            $('.etablissement-checkbox').prop('checked', false);
            selectAllCheckbox.prop('checked', false);
            updateMassActions();
        });

        closeMassActionsFab.on('click', function() {
            massActionsFab.hide();
        });
    });
</script>
@endpush