@extends('base-super-admin')

@section('title')
    Liste des souscriptions - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des souscriptions</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Souscriptions</li>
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
                                        <i class="feather-file-text fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $souscriptions->total() }}</h2>
                                        <span class="text-muted">Total souscriptions</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+{{ $stats['actives'] ?? 0 }} active(s)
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
                                        <h2 class="fw-bold mb-0">{{ $stats['actives'] ?? 0 }}</h2>
                                        <span class="text-muted">Souscriptions actives</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @php
                                        $actives = $stats['actives'] ?? 0;
                                        $total = $stats['total'] ?? 1;
                                        $pourcentage = $total > 0 ? ($actives / $total) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: {{ $pourcentage }}%"></div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ number_format($pourcentage, 1) }}% du total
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
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['periode_essai'] ?? 0 }}</h2>
                                        <span class="text-muted">Période d'essai</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-info me-1"></i>
                                        Expirent bientôt
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-alert-triangle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['expirees'] ?? 0 }}</h2>
                                        <span class="text-muted">Expirées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $souscriptions->currentPage() }} / {{ $souscriptions->lastPage() }}
                                    </span>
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
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" id="refreshPageBtn">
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
                                    <!-- Recherche -->
                                    <div class="col-lg-5">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher une souscription</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Établissement, numéro de souscription..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="javascript:void(0);" id="clearSearchBtn"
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
                                                <option value="active" {{ request('statut') == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="periode_essai" {{ request('statut') == 'periode_essai' ? 'selected' : '' }}>Période d'essai</option>
                                                <option value="suspendue" {{ request('statut') == 'suspendue' ? 'selected' : '' }}>Suspendue</option>
                                                <option value="expiree" {{ request('statut') == 'expiree' ? 'selected' : '' }}>Expirée</option>
                                                <option value="resiliee" {{ request('statut') == 'resiliee' ? 'selected' : '' }}>Résiliée</option>
                                            </select>

                                            <select id="planFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les plans</option>
                                                @foreach ($plans ?? [] as $plan)
                                                    <option value="{{ $plan->id }}"
                                                        {{ request('plan_id') == $plan->id ? 'selected' : '' }}>
                                                        {{ $plan->nom_plan }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <button id="resetFilters" class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                <div id="activeFiltersContainer" class="mt-3 pt-3 border-top">
                                    @if (request('search') || request('statut') || request('plan_id'))
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="javascript:void(0);" class="ms-2 text-primary remove-filter" data-filter="search">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut: 
                                                    @switch(request('statut'))
                                                        @case('active') Active @break
                                                        @case('periode_essai') Période d'essai @break
                                                        @case('suspendue') Suspendue @break
                                                        @case('expiree') Expirée @break
                                                        @case('resiliee') Résiliée @break
                                                        @default {{ request('statut') }}
                                                    @endswitch
                                                    <a href="javascript:void(0);" class="ms-2 text-info remove-filter" data-filter="statut">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('plan_id'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-cube me-1"></i>
                                                    Plan: {{ $plans->find(request('plan_id'))->nom_plan ?? request('plan_id') }}
                                                    <a href="javascript:void(0);" class="ms-2 text-success remove-filter" data-filter="plan_id">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des souscriptions ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-file-text me-2"></i>
                                    Liste des souscriptions
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            
                                            <a href="javascript:void(0);" id="checkExpiredBtn" class="dropdown-item">
                                                <i class="feather-clock me-2"></i>Vérifier expirations
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="javascript:void(0);" id="expiringSoonBtn" class="dropdown-item text-warning">
                                                <i class="feather-alert-triangle me-2"></i>Expirations proches
                                            </a>
                                            <a href="javascript:void(0);" id="refreshPageBtn" class="dropdown-item">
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
                                                <th scope="col">N° Souscription</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Plan</th>
                                                <th scope="col">Date début</th>
                                                <th scope="col">Date fin</th>
                                                <th scope="col">Montant</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                             </tr>
                                        </thead>
                                        <tbody id="souscriptionsTableBody">
                                            @forelse($souscriptions as $souscription)
                                                @php
                                                    $statutColors = [
                                                        'active' => ['class' => 'success', 'label' => 'Active', 'icon' => 'play-circle'],
                                                        'periode_essai' => ['class' => 'info', 'label' => 'Période d\'essai', 'icon' => 'clock'],
                                                        'suspendue' => ['class' => 'warning', 'label' => 'Suspendue', 'icon' => 'pause-circle'],
                                                        'expiree' => ['class' => 'secondary', 'label' => 'Expirée', 'icon' => 'x-circle'],
                                                        'resiliee' => ['class' => 'danger', 'label' => 'Résiliée', 'icon' => 'trash-2'],
                                                    ];
                                                    $statut = $statutColors[$souscription->statut] ?? ['class' => 'secondary', 'label' => 'Inconnu', 'icon' => 'help-circle'];
                                                    
                                                    $dateFin = \Carbon\Carbon::parse($souscription->date_fin);
                                                    $today = \Carbon\Carbon::today();
                                                    $isExpiredDate = $dateFin->lt($today);
                                                    $isToday = $dateFin->isToday();
                                                @endphp
                                                <tr id="souscription-row-{{ $souscription->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input souscription-checkbox" type="checkbox"
                                                                value="{{ $souscription->id }}"
                                                                data-statut="{{ $souscription->statut }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold text-primary">{{ $souscription->numero_souscription }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                                <i class="feather-building"></i>
                                                            </div>
                                                            <div>
                                                                <span class="d-block fw-medium">{{ $souscription->etablissement->nom ?? 'N/A' }}</span>
                                                                @if($souscription->etablissement && $souscription->etablissement->sigle)
                                                                    <span class="fs-12 text-muted">{{ $souscription->etablissement->sigle }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary">
                                                            <i class="feather-cube me-1"></i>
                                                            {{ $souscription->plan->nom_plan ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">{{ \Carbon\Carbon::parse($souscription->date_debut)->format('d/m/Y') }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal {{ $isExpiredDate ? 'text-danger' : ($isToday ? 'text-warning' : '') }}">
                                                            {{ $dateFin->format('d/m/Y') }}
                                                        </span>
                                                        
                                                        @if($isExpiredDate && $souscription->statut == 'active')
                                                            <span class="badge bg-danger ms-1">Expiré</span>
                                                        @endif
                                                        
                                                        @if($isToday && $souscription->statut == 'active')
                                                            <span class="badge bg-warning ms-1">Expire aujourd'hui</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">
                                                            {{ number_format($souscription->montant_souscrit, 0, ',', ' ') }}
                                                            <small class="text-muted">{{ $souscription->devise->code ?? 'CDF' }}</small>
                                                        </div>
                                                        <small class="text-muted">{{ $souscription->mode_paiement == 'annuel' ? '/an' : '/mois' }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                                            <i class="feather-{{ $statut['icon'] }} me-1"></i>
                                                            {{ $statut['label'] }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a href="javascript:void(0);" class="dropdown-item view-details"
                                                                   data-id="{{ $souscription->id }}"
                                                                   data-numero="{{ $souscription->numero_souscription }}"
                                                                   data-etablissement="{{ $souscription->etablissement->nom ?? 'N/A' }}"
                                                                   data-plan="{{ $souscription->plan->nom_plan ?? 'N/A' }}"
                                                                   data-date-debut="{{ \Carbon\Carbon::parse($souscription->date_debut)->format('d/m/Y') }}"
                                                                   data-date-fin="{{ $dateFin->format('d/m/Y') }}"
                                                                   data-montant="{{ number_format($souscription->montant_souscrit, 0, ',', ' ') }}"
                                                                   data-devise="{{ $souscription->devise->code ?? 'CDF' }}"
                                                                   data-mode-paiement="{{ $souscription->mode_paiement }}"
                                                                   data-statut="{{ $statut['label'] }}"
                                                                   data-statut-class="{{ $statut['class'] }}"
                                                                   data-auto-renouvellement="{{ $souscription->auto_renouvellement ? 'Oui' : 'Non' }}"
                                                                   data-created-at="{{ $souscription->created_at->format('d/m/Y H:i') }}">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </a>
                                                                <a href="javascript:void(0);" class="dropdown-item view-history"
                                                                   data-id="{{ $souscription->id }}"
                                                                   data-numero="{{ $souscription->numero_souscription }}">
                                                                    <i class="feather-archive me-2"></i>Historique
                                                                </a>
                                                                <div class="dropdown-divider"></div>
                                                                <a href="javascript:void(0);" class="dropdown-item changer-plan"
                                                                   data-id="{{ $souscription->id }}"
                                                                   data-plan="{{ $souscription->plan->nom_plan ?? '' }}"
                                                                   data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                    <i class="feather-refresh-cw me-2"></i>Changer de plan
                                                                </a>
                                                                <a href="javascript:void(0);" class="dropdown-item prolonger"
                                                                   data-id="{{ $souscription->id }}"
                                                                   data-fin="{{ $dateFin->format('d/m/Y') }}"
                                                                   data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                    <i class="feather-calendar me-2"></i>Prolonger
                                                                </a>
                                                                <div class="dropdown-divider"></div>
                                                                @if($souscription->statut == 'active')
                                                                    <a href="javascript:void(0);" class="dropdown-item text-warning suspendre"
                                                                       data-id="{{ $souscription->id }}"
                                                                       data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                        <i class="feather-pause-circle me-2"></i>Suspendre
                                                                    </a>
                                                                @endif
                                                                @if($souscription->statut == 'suspendue')
                                                                    <a href="javascript:void(0);" class="dropdown-item text-success activer"
                                                                       data-id="{{ $souscription->id }}"
                                                                       data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                        <i class="feather-play-circle me-2"></i>Réactiver
                                                                    </a>
                                                                @endif
                                                                @if($souscription->statut == 'resiliee')
                                                                    <a href="javascript:void(0);" class="dropdown-item text-success reactiver"
                                                                       data-id="{{ $souscription->id }}"
                                                                       data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Réactiver
                                                                    </a>
                                                                @endif
                                                                @if(in_array($souscription->statut, ['active', 'periode_essai', 'suspendue']))
                                                                    <a href="javascript:void(0);" class="dropdown-item text-danger resilier"
                                                                       data-id="{{ $souscription->id }}"
                                                                       data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                        <i class="feather-trash-2 me-2"></i>Résilier
                                                                    </a>
                                                                @endif
                                                                <div class="dropdown-divider"></div>
                                                                <a href="javascript:void(0);" class="dropdown-item send-reminder"
                                                                   data-id="{{ $souscription->id }}"
                                                                   data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                    <i class="feather-bell me-2"></i>Envoyer rappel paiement
                                                                </a>
                                                                <a href="javascript:void(0);" class="dropdown-item send-invoice"
                                                                   data-id="{{ $souscription->id }}"
                                                                   data-etablissement="{{ $souscription->etablissement->nom ?? '' }}">
                                                                    <i class="feather-file me-2"></i>Envoyer facture
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-file-text fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune souscription trouvée</p>
                                                            <p class="fs-13 mb-3">Aucune souscription ne correspond à vos critères de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($souscriptions->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $souscriptions->firstItem() }} à {{ $souscriptions->lastItem() }} sur {{ $souscriptions->total() }} souscriptions
                                        </div>
                                        <div id="paginationLinks">
                                            {{ $souscriptions->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des souscriptions ] end -->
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

    <!-- ============ MODALS ============ -->

    <!-- MODAL DÉTAILS SOUSCRIPTION -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="feather-info me-2"></i>Détails de la souscription
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">N° Souscription</label>
                                <p class="fw-bold mb-0" id="details_numero">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Établissement</label>
                                <p class="fw-bold mb-0" id="details_etablissement">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Plan</label>
                                <p class="fw-bold mb-0" id="details_plan">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Statut</label>
                                <p class="mb-0" id="details_statut">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Date début</label>
                                <p class="fw-bold mb-0" id="details_date_debut">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Date fin</label>
                                <p class="fw-bold mb-0" id="details_date_fin">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Montant</label>
                                <p class="fw-bold mb-0" id="details_montant">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Mode paiement</label>
                                <p class="fw-bold mb-0" id="details_mode_paiement">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Auto-renouvellement</label>
                                <p class="fw-bold mb-0" id="details_auto_renouvellement">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Créé le</label>
                                <p class="fw-bold mb-0" id="details_created_at">-</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL HISTORIQUE SOUSCRIPTION -->
    <div class="modal fade" id="historiqueModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-info text-white">
                    <h5 class="modal-title">
                        <i class="feather-archive me-2"></i>Historique de la souscription
                        <span id="historique_numero" class="badge bg-light text-dark ms-2"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="historique_content">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary"></div>
                        <p class="mt-2">Chargement...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CHANGER DE PLAN -->
    <div class="modal fade" id="changerPlanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-warning">
                    <h5 class="modal-title">
                        <i class="feather-refresh-cw me-2"></i>Changer de plan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="changerPlanForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="feather-info me-2"></i>
                            <strong>Établissement :</strong> <span id="changerPlanEtablissement"></span><br>
                            <strong>Plan actuel :</strong> <span id="changerPlanActuel"></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nouveau plan <span class="text-danger">*</span></label>
                            <select name="nouveau_plan_id" class="form-select" required>
                                <option value="">Sélectionnez un plan</option>
                                @foreach($plans ?? [] as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->nom_plan }} - {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} {{ $plan->devise->code ?? 'CDF' }}/mois</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Date d'effet <span class="text-danger">*</span></label>
                            <input type="date" name="date_effet" class="form-control" value="{{ now()->format('Y-m-d') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Motif <span class="text-danger">*</span></label>
                            <textarea name="motif" class="form-control" rows="3" placeholder="Ex: Demande de l'établissement, migration vers un plan supérieur..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning">Changer de plan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL PROLONGER -->
    <div class="modal fade" id="prolongerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="feather-calendar me-2"></i>Prolonger l'abonnement
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="prolongerForm" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info">
                            <i class="feather-info me-2"></i>
                            <strong>Établissement :</strong> <span id="prolongerEtablissement"></span><br>
                            <strong>Date fin actuelle :</strong> <span id="prolongerDateFin"></span>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Durée à ajouter <span class="text-danger">*</span></label>
                            <select name="duree_mois" class="form-select" required>
                                <option value="1">1 mois</option>
                                <option value="3">3 mois</option>
                                <option value="6">6 mois</option>
                                <option value="12">12 mois</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Motif <span class="text-danger">*</span></label>
                            <textarea name="motif" class="form-control" rows="3" placeholder="Ex: Prolongation exceptionnelle, paiement effectué..." required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-success">Prolonger</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION GÉNÉRIQUE -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" id="confirmationModalHeader">
                    <h5 class="modal-title" id="confirmationModalTitle">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmationModalBody">
                    <p>Êtes-vous sûr de vouloir effectuer cette action ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmationModalConfirm">Confirmer</button>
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
            padding: 0.35rem 0.65rem;
        }
        .fs-10, .fs-12, .fs-13, .fs-24, .fs-40 { font-size: 12px; }
        .fs-24 { font-size: 24px; }
        .fs-40 { font-size: 40px; }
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
        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }
        .progress-bar {
            border-radius: 10px;
        }
        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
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
        .btn-loading {
            opacity: 0.6;
            pointer-events: none;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Initialisation des tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // Fonction de rafraîchissement
            function refreshTable() {
                $('#loadingModal').modal('show');
                let url = '{{ route("dashboard.super-admin.paiements-souscriptions.index") }}';
                let params = [];
                const search = $('#searchInput').val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));
                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));
                const plan = $('#planFilter').val();
                if (plan) params.push('plan_id=' + encodeURIComponent(plan));
                if (params.length > 0) url += '?' + params.join('&');
                $.ajax({
                    url: url,
                    method: 'GET',
                    success: function(response) {
                        const newHtml = $(response).find('#souscriptionsTableBody').html();
                        $('#souscriptionsTableBody').html(newHtml);
                        const paginationHtml = $(response).find('#paginationLinks').html();
                        if (paginationHtml) $('#paginationLinks').html(paginationHtml);
                        $('#loadingModal').modal('hide');
                        updateActiveFiltersDisplay();
                    },
                    error: function() {
                        $('#loadingModal').modal('hide');
                        Swal.fire({ icon: 'error', title: 'Erreur', text: 'Impossible de rafraîchir la liste' });
                    }
                });
            }

            // Actions massives
            $('#generateMonthlyInvoicesBtn').on('click', function() {
                Swal.fire({
                    title: 'Génération des factures mensuelles',
                    html: `<div class="text-start"><p>Voulez-vous générer les factures pour le mois en cours ?</p></div>`,
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Oui, générer', confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.generate-monthly-invoices") }}',
                            method: 'POST', data: { _token: '{{ csrf_token() }}' },
                            success: function(response) {
                                $('#loadingModal').modal('hide');
                                Swal.fire({ icon: 'success', title: 'Factures générées !', text: response.message }).then(() => refreshTable());
                            },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur', text: 'Erreur lors de la génération' }); }
                        });
                    }
                });
            });

            $('#checkExpiredBtn').on('click', function() {
                Swal.fire({
                    title: 'Vérification des expirations',
                    html: `<div class="text-start"><p>Voulez-vous vérifier les souscriptions expirées ?</p></div>`,
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Oui, vérifier', confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.check-expired") }}',
                            method: 'POST', data: { _token: '{{ csrf_token() }}' },
                            success: function(response) {
                                $('#loadingModal').modal('hide');
                                Swal.fire({ icon: 'success', title: 'Vérification terminée', text: response.message }).then(() => refreshTable());
                            },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });

            // ✅ NOUVEAU : Afficher les expirations proches dans SweetAlert
            $('#expiringSoonBtn').on('click', function() {
                // Afficher un SweetAlert avec chargement
                Swal.fire({
                    title: '⏰ Souscriptions expirant bientôt',
                    html: '<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Recherche des souscriptions qui expirent dans les 30 prochains jours...</p></div>',
                    showConfirmButton: false,
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                // Récupérer les données via AJAX
                $.ajax({
                    url: '{{ route("dashboard.super-admin.paiements-souscriptions.get-expiring-soon") }}',
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            const data = response.data;
                            
                            if (data.length === 0) {
                                Swal.fire({
                                    icon: 'info',
                                    title: 'Aucune expiration proche',
                                    html: '<p class="text-muted">Aucune souscription n\'expire dans les 30 prochains jours.</p>',
                                    confirmButtonText: 'OK',
                                    confirmButtonColor: '#3454d1'
                                });
                                return;
                            }
                            
                            // Construire le HTML du tableau
                            let html = `
                                <div style="max-height: 500px; overflow-y: auto;">
                                    <table class="table table-sm table-bordered" style="font-size: 13px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>N° Souscription</th>
                                                <th>Établissement</th>
                                                <th>Date fin</th>
                                                <th>Jours restants</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                            `;
                            
                            data.forEach(function(item) {
                                let badgeClass = '';
                                let badgeText = '';
                                
                                if (item.jours_restants <= 3) {
                                    badgeClass = 'danger';
                                    badgeText = 'URGENT';
                                } else if (item.jours_restants <= 7) {
                                    badgeClass = 'warning';
                                    badgeText = 'Bientôt';
                                } else {
                                    badgeClass = 'info';
                                    badgeText = 'Normal';
                                }
                                
                                html += `
                                    <tr>
                                        <td><strong>${item.numero_souscription}</strong></td>
                                        <td>${item.etablissement}</td>
                                        <td>${item.date_fin}</td>
                                        <td>
                                            <span class="badge bg-${badgeClass}">${item.jours_restants} jour(s)</span>
                                        </td>
                                    </tr>
                                `;
                            });
                            
                            html += `
                                        </tbody>
                                    </table>
                                </div>
                                <div class="mt-3 text-muted small">
                                    <i class="feather-info me-1"></i>
                                    Les souscriptions en <span class="badge bg-danger">URGENT</span> expirent dans moins de 3 jours.
                                </div>
                            `;
                            
                            Swal.fire({
                                title: '⏰ Souscriptions expirant bientôt',
                                html: html,
                                width: '800px',
                                confirmButtonText: 'Fermer',
                                confirmButtonColor: '#3454d1',
                                showCloseButton: true
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message || 'Impossible de récupérer les données',
                                confirmButtonText: 'OK'
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue lors de la récupération des données',
                            confirmButtonText: 'OK'
                        });
                    }
                });
            });

            $('#refreshPageBtn').on('click', function() { refreshTable(); });
            $('#resetFilters').on('click', function() { window.location.href = '{{ route("dashboard.super-admin.paiements-souscriptions.index") }}'; });

            // Autocomplétion
            let searchTimeout;
            const searchInput = $('#searchInput');
            const autocompleteResults = $('#autocompleteResults');
            searchInput.on('input', function() {
                const term = $(this).val().trim();
                clearTimeout(searchTimeout);
                if (term.length < 2) { autocompleteResults.hide(); return; }
                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route("dashboard.super-admin.paiements-souscriptions.search") }}',
                        method: 'GET', data: { q: term },
                        success: function(data) { displayAutocompleteResults(data); },
                        error: function() { autocompleteResults.hide(); }
                    });
                }, 300);
            });

            function displayAutocompleteResults(results) {
                if (results.length === 0) { autocompleteResults.html('<div class="list-group-item text-center text-muted">Aucun résultat</div>').show(); return; }
                let html = '';
                results.forEach(function(s) {
                    html += `<a href="#" class="list-group-item list-group-item-action search-result" data-numero="${s.numero_souscription}">
                        <div class="d-flex justify-content-between"><strong>${s.numero_souscription}</strong><small>${s.etablissement}</small></div>
                        <small class="text-muted">${s.date_debut} - ${s.date_fin}</small>
                    </a>`;
                });
                autocompleteResults.html(html).show();
            }

            $(document).on('click', '.search-result', function(e) {
                e.preventDefault();
                const searchTerm = $(this).data('numero');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route("dashboard.super-admin.paiements-souscriptions.index") }}?search=' + encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13 && $(this).val().trim().length >= 2) {
                    window.location.href = '{{ route("dashboard.super-admin.paiements-souscriptions.index") }}?search=' + encodeURIComponent($(this).val().trim());
                }
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchInput, #autocompleteResults').length) autocompleteResults.hide();
            });

            $('#applyFilters').on('click', function() {
                let url = '{{ route("dashboard.super-admin.paiements-souscriptions.index") }}?';
                const params = [];
                if (searchInput.val().trim().length >= 2) params.push('search=' + encodeURIComponent(searchInput.val().trim()));
                if ($('#statutFilter').val()) params.push('statut=' + $('#statutFilter').val());
                if ($('#planFilter').val()) params.push('plan_id=' + $('#planFilter').val());
                window.location.href = params.length ? url + params.join('&') : '{{ route("dashboard.super-admin.paiements-souscriptions.index") }}';
            });

            // Sélection de masse
            $('#selectAll').on('change', function() {
                $('.souscription-checkbox').prop('checked', $(this).prop('checked'));
                $('tr').removeClass('table-active');
                if ($(this).prop('checked')) $('.souscription-checkbox').each(function() { $(this).closest('tr').addClass('table-active'); });
            });
            $(document).on('change', '.souscription-checkbox', function() {
                $('#selectAll').prop('checked', $('.souscription-checkbox:checked').length === $('.souscription-checkbox').length);
                $(this).prop('checked') ? $(this).closest('tr').addClass('table-active') : $(this).closest('tr').removeClass('table-active');
            });

            // MODAL DÉTAILS
            $(document).on('click', '.view-details', function() {
                $('#details_numero').text($(this).data('numero') || '-');
                $('#details_etablissement').text($(this).data('etablissement') || '-');
                $('#details_plan').text($(this).data('plan') || '-');
                $('#details_date_debut').text($(this).data('date-debut') || '-');
                $('#details_date_fin').text($(this).data('date-fin') || '-');
                $('#details_montant').text($(this).data('montant') + ' ' + ($(this).data('devise') || 'CDF'));
                $('#details_mode_paiement').text($(this).data('mode-paiement') == 'annuel' ? 'Annuel' : 'Mensuel');
                $('#details_auto_renouvellement').html($(this).data('auto-renouvellement') == 'Oui' ? '<span class="badge bg-success">Oui</span>' : '<span class="badge bg-secondary">Non</span>');
                $('#details_created_at').text($(this).data('created-at') || '-');
                let statut = $(this).data('statut');
                let statutClass = $(this).data('statut-class');
                $('#details_statut').html('<span class="badge bg-soft-' + statutClass + ' text-' + statutClass + '">' + statut + '</span>');
                new bootstrap.Modal(document.getElementById('detailsModal')).show();
            });

            // MODAL HISTORIQUE
            $(document).on('click', '.view-history', function() {
                const id = $(this).data('id');
                const numero = $(this).data('numero');
                $('#historique_numero').text(numero);
                $('#historique_content').html('<div class="text-center py-4"><div class="spinner-border text-primary"></div><p class="mt-2">Chargement...</p></div>');
                $.ajax({
                    url: '{{ route("dashboard.super-admin.paiements-souscriptions.history", ":id") }}'.replace(':id', id),
                    method: 'GET',
                    success: function(data) {
                        if (data.html) $('#historique_content').html(data.html);
                        else $('#historique_content').html('<div class="text-center text-muted py-4">Aucun historique trouvé</div>');
                    },
                    error: function() { $('#historique_content').html('<div class="text-center text-danger py-4">Erreur de chargement</div>'); }
                });
                new bootstrap.Modal(document.getElementById('historiqueModal')).show();
            });

            // Changer de plan
            $(document).on('click', '.changer-plan', function() {
                const id = $(this).data('id');
                const planActuel = $(this).data('plan');
                const etablissement = $(this).data('etablissement');
                $('#changerPlanEtablissement').text(etablissement);
                $('#changerPlanActuel').text(planActuel);
                $('#changerPlanForm').attr('action', '{{ route("dashboard.super-admin.paiements-souscriptions.changer-plan", ":id") }}'.replace(':id', id));
                new bootstrap.Modal(document.getElementById('changerPlanModal')).show();
            });

            // Prolonger
            $(document).on('click', '.prolonger', function() {
                const id = $(this).data('id');
                const dateFin = $(this).data('fin');
                const etablissement = $(this).data('etablissement');
                $('#prolongerEtablissement').text(etablissement);
                $('#prolongerDateFin').text(dateFin);
                $('#prolongerForm').attr('action', '{{ route("dashboard.super-admin.paiements-souscriptions.prolonger", ":id") }}'.replace(':id', id));
                new bootstrap.Modal(document.getElementById('prolongerModal')).show();
            });

            // Suspendre
            $(document).on('click', '.suspendre', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                Swal.fire({
                    title: 'Suspendre la souscription',
                    html: `<div class="text-start"><p>Êtes-vous sûr de vouloir suspendre la souscription de <strong>${etablissement}</strong> ?</p></div>`,
                    icon: 'warning', showCancelButton: true, confirmButtonText: 'Oui, suspendre', confirmButtonColor: '#ffc107',
                    preConfirm: () => document.getElementById('motifSuspension')?.value || ''
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.suspendre", ":id") }}'.replace(':id', id),
                            method: 'PUT', data: { _token: '{{ csrf_token() }}', motif: result.value },
                            success: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'success', title: 'Souscription suspendue' }).then(() => refreshTable()); },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });

            // Activer
            $(document).on('click', '.activer', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                Swal.fire({
                    title: 'Réactiver la souscription',
                    html: `<div class="text-start"><p>Êtes-vous sûr de vouloir réactiver la souscription de <strong>${etablissement}</strong> ?</p></div>`,
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Oui, réactiver', confirmButtonColor: '#28a745',
                    preConfirm: () => document.getElementById('motifActivation')?.value || ''
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.activer", ":id") }}'.replace(':id', id),
                            method: 'PUT', data: { _token: '{{ csrf_token() }}', motif: result.value },
                            success: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'success', title: 'Souscription réactivée' }).then(() => refreshTable()); },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });

            // Réactiver (pour résiliée)
            $(document).on('click', '.reactiver', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                Swal.fire({
                    title: 'Réactiver la souscription',
                    html: `<div class="text-start"><p>Êtes-vous sûr de vouloir réactiver la souscription de <strong>${etablissement}</strong> ?</p></div>`,
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Oui, réactiver', confirmButtonColor: '#28a745',
                    input: 'textarea', inputPlaceholder: 'Motif de la réactivation (10 caractères minimum)',
                    preConfirm: (motif) => { if (!motif || motif.length < 10) Swal.showValidationMessage('Motif requis (10 caractères minimum)'); return motif; }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.reactiver", ":id") }}'.replace(':id', id),
                            method: 'PUT', data: { _token: '{{ csrf_token() }}', motif: result.value },
                            success: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'success', title: 'Souscription réactivée' }).then(() => refreshTable()); },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });

            // Résilier
            $(document).on('click', '.resilier', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                Swal.fire({
                    title: '⚠️ Résilier la souscription',
                    html: `<div class="text-start"><p class="text-danger">Cette action est IRRÉVERSIBLE !</p><p>Êtes-vous sûr de vouloir résilier la souscription de <strong>${etablissement}</strong> ?</p></div>`,
                    icon: 'warning', showCancelButton: true, confirmButtonText: 'Oui, résilier', confirmButtonColor: '#dc3545',
                    input: 'textarea', inputPlaceholder: 'Motif de la résiliation (10 caractères minimum)',
                    preConfirm: (motif) => { if (!motif || motif.length < 10) Swal.showValidationMessage('Motif requis (10 caractères minimum)'); return motif; }
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.resilier", ":id") }}'.replace(':id', id),
                            method: 'PUT', data: { _token: '{{ csrf_token() }}', motif_resiliation: result.value },
                            success: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'success', title: 'Souscription résiliée' }).then(() => refreshTable()); },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });

            // Envoi rappel
            $(document).on('click', '.send-reminder', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                Swal.fire({
                    title: 'Envoyer un rappel de paiement',
                    html: `<p>Confirmez-vous l'envoi d'un rappel de paiement à <strong>${etablissement}</strong> ?</p>`,
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Oui, envoyer', confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.send-reminder", ":id") }}'.replace(':id', id),
                            method: 'POST', data: { _token: '{{ csrf_token() }}' },
                            success: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'success', title: 'Rappel envoyé !' }); },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });

            // Envoi facture
            $(document).on('click', '.send-invoice', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                Swal.fire({
                    title: 'Envoyer la facture',
                    html: `<p>Confirmez-vous l'envoi de la facture à <strong>${etablissement}</strong> ?</p>`,
                    icon: 'question', showCancelButton: true, confirmButtonText: 'Oui, envoyer', confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingModal').modal('show');
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements-souscriptions.send-invoice", ":id") }}'.replace(':id', id),
                            method: 'POST', data: { _token: '{{ csrf_token() }}' },
                            success: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'success', title: 'Facture envoyée !' }); },
                            error: function() { $('#loadingModal').modal('hide'); Swal.fire({ icon: 'error', title: 'Erreur' }); }
                        });
                    }
                });
            });
        });
    </script>
@endpush