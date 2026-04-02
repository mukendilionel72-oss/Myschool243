@extends('base')

@section('title')
    Liste des années scolaires - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des années scolaires</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Années scolaires</li>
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
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $anneesScolaires->total() }}</h2>
                                        <span class="text-muted">Total années</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+{{ $stats['planifiees'] ?? 0 }} planifiée(s)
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
                                        <h2 class="fw-bold mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                                        <span class="text-muted">Année en cours</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @php
                                        $enCours = $stats['en_cours'] ?? 0;
                                        $total = $stats['total'] ?? 1;
                                        $pourcentage = $total > 0 ? ($enCours / $total) * 100 : 0;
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
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-layers fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['planifiees'] ?? 0 }}</h2>
                                        <span class="text-muted">Planifiées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-clock me-1"></i>
                                        À venir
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
                                        <h2 class="fw-bold mb-0">{{ $stats['archivees'] ?? 0 }}</h2>
                                        <span class="text-muted">Archivées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $anneesScolaires->currentPage() }} / {{ $anneesScolaires->lastPage() }}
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
                                            <a href="{{ route('admin.annees-scolaires.index') }}"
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
                                            <label class="form-label fw-semibold">Rechercher une année scolaire</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Année, description, établissement..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.annees-scolaires.index') }}"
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
                                                <option value="planifiee" {{ request('statut') == 'planifiee' ? 'selected' : '' }}>Planifiée</option>
                                                <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                                <option value="terminee" {{ request('statut') == 'terminee' ? 'selected' : '' }}>Terminée</option>
                                                <option value="archivee" {{ request('statut') == 'archivee' ? 'selected' : '' }}>Archivée</option>
                                            </select>

                                            <select id="etablissementFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les établissements</option>
                                                @foreach ($etablissements ?? [] as $etab)
                                                    <option value="{{ $etab->id }}"
                                                        {{ request('etablissement_id') == $etab->id ? 'selected' : '' }}>
                                                        {{ $etab->nom }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('admin.annees-scolaires.index') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('statut') || request('etablissement_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut: 
                                                    @switch(request('statut'))
                                                        @case('planifiee') Planifiée @break
                                                        @case('en_cours') En cours @break
                                                        @case('terminee') Terminée @break
                                                        @case('archivee') Archivée @break
                                                        @default {{ request('statut') }}
                                                    @endswitch
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('etablissement_id'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-home me-1"></i>
                                                    Établissement:
                                                    {{ $etablissements->find(request('etablissement_id'))->nom ?? request('etablissement_id') }}
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->except(['etablissement_id', 'page']))) }}"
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

                    <!-- [ Tableau des années scolaires ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-calendar me-2"></i>
                                    Liste des années scolaires
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.annees-scolaires.export.pdf', ['type' => 'all']) }}" class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Historique">
                                            <a href="{{ route('admin.annees-scolaires.historique') }}" class="avatar-text avatar-xs bg-secondary">
                                                <i class="feather-archive"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#createAnneeModal">
                                                <i class="feather-plus me-2"></i>Nouvelle année
                                            </a>
                                            <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#generateYearsModal">
                                                <i class="feather-calendar me-2"></i>Générer prochaines années
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.annees-scolaires.export.pdf', ['type' => 'all']) }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter PDF
                                            </a>
                                            <a href="{{ route('admin.annees-scolaires.export.csv', ['type' => 'all']) }}" class="dropdown-item">
                                                <i class="feather-file-text me-2"></i>Exporter CSV
                                            </a>
                                            <a href="{{ route('admin.annees-scolaires.export.excel', ['type' => 'all']) }}" class="dropdown-item">
                                                <i class="feather-file me-2"></i>Exporter Excel
                                            </a>
                                           
        
                                            <div class="dropdown-divider"></div>
                                          
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer cette page
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.annees-scolaires.historique') }}" class="dropdown-item text-secondary">
                                                <i class="feather-archive me-2"></i>Historique
                                            </a>
                                            <a href="{{ route('admin.annees-scolaires.index') }}"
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
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->query(), ['sort_by' => 'annee', 'sort_dir' => $sortBy == 'annee' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Année
                                                        @if ($sortBy == 'annee')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Description</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->query(), ['sort_by' => 'date_debut', 'sort_dir' => $sortBy == 'date_debut' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date début
                                                        @if ($sortBy == 'date_debut')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->query(), ['sort_by' => 'date_fin', 'sort_dir' => $sortBy == 'date_fin' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date fin
                                                        @if ($sortBy == 'date_fin')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->query(), ['sort_by' => 'etablissement', 'sort_dir' => $sortBy == 'etablissement' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Établissement
                                                        @if ($sortBy == 'etablissement')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.annees-scolaires.index', array_merge(request()->query(), ['sort_by' => 'statut', 'sort_dir' => $sortBy == 'statut' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if ($sortBy == 'statut')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($anneesScolaires as $annee)
                                                @php
                                                    $statutColors = [
                                                        'en_cours' => ['class' => 'success', 'label' => 'En cours', 'icon' => 'play-circle'],
                                                        'planifiee' => ['class' => 'info', 'label' => 'Planifiée', 'icon' => 'clock'],
                                                        'terminee' => ['class' => 'secondary', 'label' => 'Terminée', 'icon' => 'check-circle'],
                                                        'archivee' => ['class' => 'warning', 'label' => 'Archivée', 'icon' => 'archive'],
                                                    ];
                                                    $statut = $statutColors[$annee->statut] ?? ['class' => 'secondary', 'label' => 'Inconnu', 'icon' => 'help-circle'];
                                                @endphp
                                                <tr id="annee-row-{{ $annee->id }}" class="annee-row" data-id="{{ $annee->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input annee-checkbox" type="checkbox"
                                                                value="{{ $annee->id }}"
                                                                data-statut="{{ $annee->statut }}"
                                                                data-annee="{{ $annee->annee }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $annee->annee }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">{{ Str::limit($annee->description ?? 'Sans description', 30) }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">{{ $annee->date_debut->format('d/m/Y') }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-normal">{{ $annee->date_fin->format('d/m/Y') }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($annee->etablissement)
                                                            <span class="d-block">{{ $annee->etablissement->nom ?? 'N/A' }}</span>
                                                            @if ($annee->etablissement->sigle)
                                                                <span class="fs-12 d-block fw-normal text-muted">
                                                                    ({{ $annee->etablissement->sigle }})
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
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
                                                                <!-- Détails -->
                                                                <a href="javascript:void(0);" 
                                                                   class="dropdown-item view-annee-details"
                                                                   data-id="{{ $annee->id }}"
                                                                   data-annee="{{ $annee->annee }}"
                                                                   data-description="{{ $annee->description }}"
                                                                   data-date-debut="{{ $annee->date_debut->format('d/m/Y') }}"
                                                                   data-date-fin="{{ $annee->date_fin->format('d/m/Y') }}"
                                                                   data-date-limite-inscription="{{ $annee->date_limite_inscription ? $annee->date_limite_inscription->format('d/m/Y') : 'Non définie' }}"
                                                                   data-date-limite-desistement="{{ $annee->date_limite_desistement ? $annee->date_limite_desistement->format('d/m/Y') : 'Non définie' }}"
                                                                   data-statut="{{ $annee->statut }}"
                                                                   data-statut-label="{{ $statut['label'] }}"
                                                                   data-statut-class="{{ $statut['class'] }}"
                                                                   data-statut-icon="{{ $statut['icon'] }}"
                                                                   data-etablissement="{{ $annee->etablissement->nom ?? 'N/A' }}"
                                                                   data-etablissement-sigle="{{ $annee->etablissement->sigle ?? '' }}"
                                                                   data-classes-count="{{ $annee->classes->count() }}"
                                                                   data-inscriptions-count="{{ $annee->inscriptions->count() }}"
                                                                   data-frais-count="{{ $annee->frais_scolaires->count() }}"
                                                                   data-periodes-count="{{ $annee->periodes_scolaires->count() }}"
                                                                   data-paiements-count="{{ $annee->paiements->count() }}"
                                                                   data-matieres-count="{{ $annee->matieres->count() }}">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </a>

                                                                <!-- Modifier -->
                                                                <a href="javascript:void(0);" 
                                                                   class="dropdown-item edit-annee"
                                                                   data-id="{{ $annee->id }}"
                                                                   data-annee="{{ $annee->annee }}"
                                                                   data-description="{{ $annee->description }}"
                                                                   data-date-debut="{{ $annee->date_debut->format('Y-m-d') }}"
                                                                   data-date-fin="{{ $annee->date_fin->format('Y-m-d') }}"
                                                                   data-date-limite-inscription="{{ $annee->date_limite_inscription ? $annee->date_limite_inscription->format('Y-m-d') : '' }}"
                                                                   data-date-limite-desistement="{{ $annee->date_limite_desistement ? $annee->date_limite_desistement->format('Y-m-d') : '' }}"
                                                                   data-statut="{{ $annee->statut }}"
                                                                   data-etablissement-id="{{ $annee->etablissement_id }}">
                                                                    <i class="feather-edit me-2"></i>Modifier
                                                                </a>

                                                               

                                                                <div class="dropdown-divider"></div>

                                                                <!-- Définir comme année en cours -->
                                                                @if ($annee->statut !== 'en_cours' && $annee->statut !== 'archivee')
                                                                    <a href="javascript:void(0);" 
                                                                       class="dropdown-item text-success activate-annee"
                                                                       data-id="{{ $annee->id }}"
                                                                       data-annee="{{ $annee->annee }}">
                                                                        <i class="feather-play-circle me-2"></i>Définir année en cours
                                                                    </a>
                                                                    <form id="activate-form-{{ $annee->id }}" action="{{ route('admin.annees-scolaires.activate', $annee->id) }}" method="POST" style="display: none;">
                                                                        @csrf
                                                                    </form>
                                                                @endif

                                                                <!-- Archiver -->
                                                                @if ($annee->statut !== 'archivee' && $annee->statut !== 'en_cours')
                                                                    <a href="javascript:void(0);" 
                                                                       class="dropdown-item text-warning archive-annee"
                                                                       data-id="{{ $annee->id }}"
                                                                       data-annee="{{ $annee->annee }}">
                                                                        <i class="feather-archive me-2"></i>Archiver
                                                                    </a>
                                                                    <form id="archive-form-{{ $annee->id }}" action="{{ route('admin.annees-scolaires.archive', $annee->id) }}" method="POST" style="display: none;">
                                                                        @csrf
                                                                    </form>
                                                                @endif

                                                                <!-- Restaurer (pour archivées) -->
                                                                @if ($annee->statut === 'archivee')
                                                                    <a href="javascript:void(0);" 
                                                                       class="dropdown-item text-info restore-annee"
                                                                       data-id="{{ $annee->id }}"
                                                                       data-annee="{{ $annee->annee }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Restaurer
                                                                    </a>
                                                                    <form id="restore-form-{{ $annee->id }}" action="{{ route('admin.annees-scolaires.restore', $annee->id) }}" method="POST" style="display: none;">
                                                                        @csrf
                                                                    </form>
                                                                @endif

                                                                <!-- Supprimer -->
                                                                @if ($annee->statut === 'archivee' || $annee->statut === 'planifiee')
                                                                    <div class="dropdown-divider"></div>
                                                                    <button type="button" class="dropdown-item text-danger" 
                                                                            onclick="confirmDelete({{ $annee->id }}, '{{ $annee->annee }}')">
                                                                        <i class="feather-trash-2 me-2"></i>Supprimer
                                                                    </button>
                                                                    <form id="delete-form-{{ $annee->id }}" action="{{ route('admin.annees-scolaires.delete', $annee->id) }}" method="POST" style="display: none;">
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
                                                    <td colspan="8" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune année scolaire trouvée</p>
                                                            <p class="fs-13 mb-3">Aucune année scolaire ne correspond à vos critères de recherche.</p>
                                                            <button type="button" class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#createAnneeModal">
                                                                <i class="feather-plus me-1"></i>Créer une année scolaire
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($anneesScolaires->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $anneesScolaires->firstItem() }} à
                                            {{ $anneesScolaires->lastItem() }} sur
                                            {{ $anneesScolaires->total() }} années scolaires
                                        </div>
                                        <div>
                                            {{ $anneesScolaires->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des années scolaires ] end -->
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
    <div class="modal fade" id="createAnneeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-plus-circle me-2"></i>
                        Nouvelle année scolaire
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.annees-scolaires.store') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Année <span class="text-danger">*</span></label>
                                <input type="text" name="annee" class="form-control" placeholder="2024-2025" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Établissement <span class="text-danger">*</span></label>
                                <select name="etablissement_id" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($etablissements as $etab)
                                        <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <input type="text" name="description" class="form-control" placeholder="Description optionnelle">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date début <span class="text-danger">*</span></label>
                                <input type="date" name="date_debut" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                <input type="date" name="date_fin" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date limite inscription</label>
                                <input type="date" name="date_limite_inscription" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date limite désistement</label>
                                <input type="date" name="date_limite_desistement" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Statut</label>
                                <select name="statut" class="form-select">
                                    <option value="planifiee">Planifiée</option>
                                    <option value="en_cours">En cours</option>
                                    <option value="terminee">Terminée</option>
                                    <option value="archivee">Archivée</option>
                                </select>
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

    <!-- ============ MODAL DE GÉNÉRATION D'ANNÉES ============ -->
    <div class="modal fade" id="generateYearsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-calendar me-2"></i>
                        Générer les prochaines années
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.annees-scolaires.generate-next-years') }}" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Établissement <span class="text-danger">*</span></label>
                                <select name="etablissement_id" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($etablissements as $etab)
                                        <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Nombre d'années à générer <span class="text-danger">*</span></label>
                                <input type="number" name="nombre_annees" class="form-control" min="1" max="10" value="3" required>
                                <small class="text-muted">Générera automatiquement les années suivantes basées sur la dernière année</small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Générer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE MODIFICATION ============ -->
    <div class="modal fade" id="editAnneeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-edit me-2"></i>
                        Modifier année scolaire
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editAnneeForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Année <span class="text-danger">*</span></label>
                                <input type="text" name="annee" id="edit_annee" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Établissement <span class="text-danger">*</span></label>
                                <select name="etablissement_id" id="edit_etablissement_id" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($etablissements as $etab)
                                        <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <input type="text" name="description" id="edit_description" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date début <span class="text-danger">*</span></label>
                                <input type="date" name="date_debut" id="edit_date_debut" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                <input type="date" name="date_fin" id="edit_date_fin" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date limite inscription</label>
                                <input type="date" name="date_limite_inscription" id="edit_date_limite_inscription" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Date limite désistement</label>
                                <input type="date" name="date_limite_desistement" id="edit_date_limite_desistement" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Statut</label>
                                <select name="statut" id="edit_statut" class="form-select">
                                    <option value="planifiee">Planifiée</option>
                                    <option value="en_cours">En cours</option>
                                    <option value="terminee">Terminée</option>
                                    <option value="archivee">Archivée</option>
                                </select>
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

    <!-- ============ MODAL DE VISUALISATION (HAUTEUR RÉDUITE) ============ -->
    <div class="modal fade" id="viewAnneeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
            <div class="modal-content">
                <div class="modal-header py-2" style="background-color: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                    <h5 class="modal-title fs-6" style="color: #333;">
                        <i class="feather-calendar me-2" style="color: #666;"></i>
                        Détails de l'année scolaire
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3" style="background-color: #fafafa;">
                    <div class="row g-2">
                        <!-- En-tête avec l'année et le statut -->
                        <div class="col-12 mb-2">
                            <div class="d-flex align-items-center justify-content-between" style="background-color: white; padding: 10px 15px; border-radius: 6px; border: 1px solid #eaeaea;">
                                <div>
                                    <h5 class="mb-0" id="view_annee" style="color: #333; font-size: 1.2rem; font-weight: 600;">2024-2025</h5>
                                    <small class="text-muted" id="view_description" style="color: #666;">Description de l'année</small>
                                </div>
                                <div>
                                    <span class="badge" id="view_statut_badge" style="padding: 5px 10px; font-size: 0.8rem;">
                                        <i class="feather-play-circle me-1"></i>
                                        <span id="view_statut_label">En cours</span>
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Informations générales et Établissement côte à côte -->
                        <div class="col-md-6">
                            <div style="background-color: white; border-radius: 6px; border: 1px solid #eaeaea; padding: 12px;">
                                <h6 style="color: #555; font-weight: 600; margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #eaeaea; padding-bottom: 6px;">
                                    <i class="feather-info me-1" style="color: #777; font-size: 0.8rem;"></i>
                                    Informations
                                </h6>
                                <table style="width: 100%; font-size: 0.85rem;">
                                    <tr>
                                        <td style="padding: 4px 0; color: #666; width: 45%;">Début :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_date_debut">01/09/2024</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Fin :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_date_fin">31/08/2025</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Inscription :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_date_limite_inscription">15/10/2024</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Désistement :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_date_limite_desistement">30/11/2024</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div style="background-color: white; border-radius: 6px; border: 1px solid #eaeaea; padding: 12px;">
                                <h6 style="color: #555; font-weight: 600; margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #eaeaea; padding-bottom: 6px;">
                                    <i class="feather-home me-1" style="color: #777; font-size: 0.8rem;"></i>
                                    Établissement
                                </h6>
                                <table style="width: 100%; font-size: 0.85rem;">
                                    <tr>
                                        <td style="padding: 4px 0; color: #666; width: 45%;">Nom :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_etablissement">Complexe Scolaire</td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 4px 0; color: #666;">Sigle :</td>
                                        <td style="padding: 4px 0; color: #333;" id="view_etablissement_sigle">CS</td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Statistiques - compactes -->
                        <div class="col-12 mt-2">
                            <div style="background-color: white; border-radius: 6px; border: 1px solid #eaeaea; padding: 12px;">
                                <h6 style="color: #555; font-weight: 600; margin-bottom: 10px; font-size: 0.9rem; border-bottom: 1px solid #eaeaea; padding-bottom: 6px;">
                                    <i class="feather-bar-chart-2 me-1" style="color: #777; font-size: 0.8rem;"></i>
                                    Statistiques
                                </h6>
                                <div class="row g-2">
                                    <!-- Première ligne -->
                                    <div class="col-4">
                                        <div style="background-color: #f8f8f8; border-radius: 6px; padding: 8px; text-align: center;">
                                            <div class="fw-bold" id="view_classes_count" style="color: #555; font-size: 1rem;">0</div>
                                            <small style="color: #777; font-size: 0.7rem;">Classes</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div style="background-color: #f8f8f8; border-radius: 6px; padding: 8px; text-align: center;">
                                            <div class="fw-bold" id="view_inscriptions_count" style="color: #555; font-size: 1rem;">0</div>
                                            <small style="color: #777; font-size: 0.7rem;">Inscriptions</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div style="background-color: #f8f8f8; border-radius: 6px; padding: 8px; text-align: center;">
                                            <div class="fw-bold" id="view_frais_count" style="color: #555; font-size: 1rem;">0</div>
                                            <small style="color: #777; font-size: 0.7rem;">Frais</small>
                                        </div>
                                    </div>
                                    <!-- Deuxième ligne -->
                                    <div class="col-4">
                                        <div style="background-color: #f8f8f8; border-radius: 6px; padding: 8px; text-align: center;">
                                            <div class="fw-bold" id="view_periodes_count" style="color: #555; font-size: 1rem;">0</div>
                                            <small style="color: #777; font-size: 0.7rem;">Périodes</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div style="background-color: #f8f8f8; border-radius: 6px; padding: 8px; text-align: center;">
                                            <div class="fw-bold" id="view_paiements_count" style="color: #555; font-size: 1rem;">0</div>
                                            <small style="color: #777; font-size: 0.7rem;">Paiements</small>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div style="background-color: #f8f8f8; border-radius: 6px; padding: 8px; text-align: center;">
                                            <div class="fw-bold" id="view_matieres_count" style="color: #555; font-size: 1rem;">0</div>
                                            <small style="color: #777; font-size: 0.7rem;">Matières</small>
                                        </div>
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

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 année(s) sélectionnée(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;"></span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- 🟢 BOUTON : ACTIVER COMME ANNÉE EN COURS -->
                    <button type="button" id="massActivateAsCurrentBtn" class="btn btn-success flex-fill" style="display: none;">
                        <i class="feather-play-circle me-2"></i>
                        <span id="massActivateAsCurrentText">Définir comme année en cours</span>
                    </button>
                    
                    <!-- 🟡 BOUTON : ARCHIVER MULTIPLE -->
                    <button type="button" id="massArchiveBtn" class="btn btn-warning flex-fill" style="display: none;">
                        <i class="feather-archive me-2"></i>Archiver (<span id="archiveCount">0</span>)
                    </button>

                    <!-- 🔵 BOUTON : RESTAURER MULTIPLE -->
                    <button type="button" id="massRestoreBtn" class="btn btn-info flex-fill" style="display: none;">
                        <i class="feather-refresh-cw me-2"></i>Restaurer (<span id="restoreCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des années pour les actions de masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation d'archivage multiple -->
    <div class="modal fade" id="massArchiveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver <strong id="massArchiveCount">0</strong> année(s) scolaire(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les années archivées ne seront plus modifiables.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massArchiveForm" method="POST" action="{{ route('admin.annees-scolaires.mass-archive') }}">
                        @csrf
                        <input type="hidden" name="annee_ids" id="massArchiveIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Archiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de restauration multiple -->
    <div class="modal fade" id="massRestoreModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Confirmer la restauration multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir restaurer <strong id="massRestoreCount">0</strong> année(s) scolaire(s) ?</p>
                    <p class="text-info mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les années seront replanifiées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massRestoreForm" method="POST" action="{{ route('admin.annees-scolaires.mass-restore') }}">
                        @csrf
                        <input type="hidden" name="annee_ids" id="massRestoreIds">
                        <button type="submit" class="btn btn-info">
                            <i class="feather-refresh-cw me-2"></i>Restaurer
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
        
        .table td, .table th {
            padding: 0.5rem;
        }
        
        /* Réduction de la taille du modal */
        #viewAnneeModal .modal-dialog {
            max-width: 700px;
        }
        
        #viewAnneeModal .modal-content {
            border-radius: 10px;
        }
        
        /* Boutons plus petits */
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        
        /* Badge pour les années */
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
                        url: '{{ route('admin.annees-scolaires.search') }}',
                        method: 'GET',
                        data: { q: term },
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
                results.forEach(function(annee) {
                    const statutColors = {
                        'en_cours': 'success',
                        'planifiee': 'info',
                        'terminee': 'secondary',
                        'archivee': 'warning'
                    };
                    const statutClass = statutColors[annee.statut] || 'secondary';
                    const statutLibelle = {
                        'en_cours': 'En cours',
                        'planifiee': 'Planifiée',
                        'terminee': 'Terminée',
                        'archivee': 'Archivée'
                    }[annee.statut] || annee.statut;

                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${annee.id}" 
                           data-annee="${annee.annee}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${annee.annee ? annee.annee.charAt(0) : 'A'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${annee.annee}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${annee.etablissement || ''}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-calendar me-1"></i>${annee.date_debut || ''} - ${annee.date_fin || ''}
                                    </small>
                                    <span class="badge bg-soft-${statutClass} text-${statutClass} ms-2">${statutLibelle}</span>
                                </div>
                            </div>
                        </a>
                    `;
                });

                autocompleteResults.html(html).show();
            }

            // ============ OUVERTURE AUTO DU MODAL D'ÉDITION ============
            @if(isset($anneeScolaire))
                setTimeout(function() {
                    $('#edit_annee').val('{{ $anneeScolaire->annee }}');
                    $('#edit_description').val('{{ $anneeScolaire->description }}');
                    $('#edit_date_debut').val('{{ $anneeScolaire->date_debut->format('Y-m-d') }}');
                    $('#edit_date_fin').val('{{ $anneeScolaire->date_fin->format('Y-m-d') }}');
                    $('#edit_date_limite_inscription').val('{{ $anneeScolaire->date_limite_inscription ? $anneeScolaire->date_limite_inscription->format('Y-m-d') : '' }}');
                    $('#edit_date_limite_desistement').val('{{ $anneeScolaire->date_limite_desistement ? $anneeScolaire->date_limite_desistement->format('Y-m-d') : '' }}');
                    $('#edit_statut').val('{{ $anneeScolaire->statut }}');
                    $('#edit_etablissement_id').val('{{ $anneeScolaire->etablissement_id }}');
                    $('#editAnneeForm').attr('action', '/annees-scolaires/{{ $anneeScolaire->id }}');
                    
                    new bootstrap.Modal(document.getElementById('editAnneeModal')).show();
                }, 500);
            @endif

            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchInput, #autocompleteResults').length) {
                    autocompleteResults.hide();
                }
            });

            $(document).on('click', '.search-result', function(e) {
                e.preventDefault();
                e.stopPropagation();
                const searchTerm = $(this).data('annee');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.annees-scolaires.index') }}?search=' + encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.annees-scolaires.index') }}?search=' + encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.annees-scolaires.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const etablissement = $('#etablissementFilter').val();
                if (etablissement) params.push('etablissement_id=' + encodeURIComponent(etablissement));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.annees-scolaires.index') }}';
                }
            });

            // ============ FILTRE RAPIDE AJAX ============
            $('#statutFilter, #etablissementFilter').on('change', function() {
                // Optionnel : faire une requête AJAX pour les filtres rapides
                $.ajax({
                    url: '{{ route('admin.annees-scolaires.quick-filter') }}',
                    method: 'GET',
                    data: {
                        statut: $('#statutFilter').val(),
                        etablissement_id: $('#etablissementFilter').val()
                    },
                    success: function(response) {
                        console.log('Filtres rapides:', response);
                    }
                });
            });

            // ============ MODAL DE VISUALISATION ============
            $(document).on('click', '.view-annee-details', function(e) {
                e.preventDefault();
                
                const annee = $(this).data('annee');
                const description = $(this).data('description') || 'Aucune description';
                const dateDebut = $(this).data('date-debut');
                const dateFin = $(this).data('date-fin');
                const dateLimiteInscription = $(this).data('date-limite-inscription');
                const dateLimiteDesistement = $(this).data('date-limite-desistement');
                const statutLabel = $(this).data('statut-label');
                const statutClass = $(this).data('statut-class');
                const statutIcon = $(this).data('statut-icon');
                const etablissement = $(this).data('etablissement');
                const etablissementSigle = $(this).data('etablissement-sigle');
                const classesCount = $(this).data('classes-count');
                const inscriptionsCount = $(this).data('inscriptions-count');
                const fraisCount = $(this).data('frais-count');
                const periodesCount = $(this).data('periodes-count');
                const paiementsCount = $(this).data('paiements-count');
                const matieresCount = $(this).data('matieres-count');
                const anneeId = $(this).data('id');

                $('#view_annee').text(annee);
                $('#view_description').text(description);
                $('#view_date_debut').text(dateDebut);
                $('#view_date_fin').text(dateFin);
                $('#view_date_limite_inscription').text(dateLimiteInscription);
                $('#view_date_limite_desistement').text(dateLimiteDesistement);
                
                $('#view_statut_label').text(statutLabel);
                $('#view_statut_badge').removeClass().addClass(`badge bg-soft-${statutClass} text-${statutClass}`)
                    .html(`<i class="feather-${statutIcon} me-1"></i>${statutLabel}`);
                
                $('#view_etablissement').text(etablissement);
                $('#view_etablissement_sigle').text(etablissementSigle || '-');
                
                $('#view_classes_count').text(classesCount);
                $('#view_inscriptions_count').text(inscriptionsCount);
                $('#view_frais_count').text(fraisCount);
                $('#view_periodes_count').text(periodesCount);
                $('#view_paiements_count').text(paiementsCount);
                $('#view_matieres_count').text(matieresCount);
                
                $('#view_edit_button').attr('href', '/annees-scolaires/' + anneeId + '/edit');

                new bootstrap.Modal(document.getElementById('viewAnneeModal')).show();
            });

            // ============ MODAL DE MODIFICATION ============
            $(document).on('click', '.edit-annee', function(e) {
                e.preventDefault();
                
                const id = $(this).data('id');
                const annee = $(this).data('annee');
                const description = $(this).data('description');
                const dateDebut = $(this).data('date-debut');
                const dateFin = $(this).data('date-fin');
                const dateLimiteInscription = $(this).data('date-limite-inscription');
                const dateLimiteDesistement = $(this).data('date-limite-desistement');
                const statut = $(this).data('statut');
                const etablissementId = $(this).data('etablissement-id');

                $('#edit_annee').val(annee);
                $('#edit_description').val(description);
                $('#edit_date_debut').val(dateDebut);
                $('#edit_date_fin').val(dateFin);
                $('#edit_date_limite_inscription').val(dateLimiteInscription);
                $('#edit_date_limite_desistement').val(dateLimiteDesistement);
                $('#edit_statut').val(statut);
                $('#edit_etablissement_id').val(etablissementId);
                
                $('#editAnneeForm').attr('action', '/annees-scolaires/' + id);
                
                new bootstrap.Modal(document.getElementById('editAnneeModal')).show();
            });

            // ============ DUPLICATION ============
            $(document).on('click', '.duplicate-annee', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const annee = $(this).data('annee');
                
                Swal.fire({
                    title: 'Confirmer la duplication',
                    html: `<p>Êtes-vous sûr de vouloir dupliquer l'année <strong>${annee}</strong> ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, dupliquer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#17a2b8'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Logique de duplication (à implémenter)
                        Swal.fire('Succès', 'Fonctionnalité en cours de développement', 'info');
                    }
                });
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massActivateAsCurrentBtn = $('#massActivateAsCurrentBtn');
            const massArchiveBtn = $('#massArchiveBtn');
            const massRestoreBtn = $('#massRestoreBtn');
            const archiveCount = $('#archiveCount');
            const restoreCount = $('#restoreCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');
            const massActivateAsCurrentText = $('#massActivateAsCurrentText');

            function updateMassActions() {
                const checkedCheckboxes = $('.annee-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let planifiees = 0;
                    let enCours = 0;
                    let terminees = 0;
                    let archivees = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        switch(statut) {
                            case 'planifiee': planifiees++; break;
                            case 'en_cours': enCours++; break;
                            case 'terminee': terminees++; break;
                            case 'archivee': archivees++; break;
                        }
                    });

                    selectedCountBadge.text(`${count} année(s) sélectionnée(s)`);

                    const statsParts = [];
                    if (planifiees > 0) statsParts.push(`${planifiees} planifiée(s)`);
                    if (enCours > 0) statsParts.push(`${enCours} en cours`);
                    if (terminees > 0) statsParts.push(`${terminees} terminée(s)`);
                    if (archivees > 0) statsParts.push(`${archivees} archivée(s)`);
                    
                    if (statsParts.length > 0) {
                        selectedStatsBadge.text(statsParts.join(' · ')).show();
                    } else {
                        selectedStatsBadge.hide();
                    }

                    // Réinitialiser tous les boutons
                    massActivateAsCurrentBtn.hide();
                    massArchiveBtn.hide();
                    massRestoreBtn.hide();

                    if (count === 1 && planifiees === 1) {
                        // Une seule année planifiée
                        massActivateAsCurrentBtn.show();
                        const firstCheckbox = checkedCheckboxes.first();
                        const annee = firstCheckbox.data('annee');
                        massActivateAsCurrentText.html(`Définir ${annee} comme année en cours`);
                        massActivateAsCurrentBtn.data('id', firstCheckbox.val());
                        massActivateAsCurrentBtn.data('annee', annee);
                        massEditHint.html('Activation comme année en cours');
                    } 
                    
                    if (planifiees === count && count > 0) {
                        // Toutes planifiées
                        massArchiveBtn.show();
                        archiveCount.text(count);
                        massEditHint.html(`Archiver ${count} année(s) planifiée(s)`);
                    }
                    
                    if (archivees === count && count > 0) {
                        // Toutes archivées
                        massRestoreBtn.show();
                        restoreCount.text(count);
                        massEditHint.html(`Restaurer ${count} année(s) archivée(s)`);
                    }
                    
                    if ((planifiees > 0 && archivees > 0) || enCours > 0 || terminees > 0) {
                        massEditHint.html('Sélectionnez des années du même type pour les actions de masse');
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
                $('.annee-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.annee-checkbox', function() {
                const allChecked = $('.annee-checkbox:checked').length === $('.annee-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.annee-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ ACTIONS AVEC SWEETALERT ============

            // Activation individuelle avec SweetAlert
            $(document).on('click', '.activate-annee', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const annee = $(this).data('annee');
                
                Swal.fire({
                    title: 'Confirmer l\'activation',
                    html: `<p>Êtes-vous sûr de vouloir définir <strong>${annee}</strong> comme année en cours ?</p>
                           <p class="text-warning"><small>L'année en cours actuelle sera automatiquement terminée.</small></p>`,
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

            // Activation multiple avec SweetAlert
            massActivateAsCurrentBtn.on('click', function() {
                const anneeId = $(this).data('id');
                const annee = $(this).data('annee');

                Swal.fire({
                    title: 'Confirmer l\'activation',
                    html: `<p>Êtes-vous sûr de vouloir définir <strong>${annee}</strong> comme année en cours ?</p>
                           <p class="text-warning"><small>L'année en cours actuelle sera automatiquement terminée.</small></p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, activer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#28a745'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const form = $(`<form action="/annees-scolaires/${anneeId}/activate" method="POST"></form>`);
                        form.append('@csrf');
                        $('body').append(form);
                        form.submit();
                    }
                });
            });

            // Archivage individuel avec SweetAlert
            $(document).on('click', '.archive-annee', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const annee = $(this).data('annee');
                
                Swal.fire({
                    title: 'Confirmer l\'archivage',
                    html: `<p>Êtes-vous sûr de vouloir archiver l'année <strong>${annee}</strong> ?</p>
                           <p class="text-warning"><small>Les années archivées ne seront plus modifiables.</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, archiver',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('archive-form-' + id).submit();
                    }
                });
            });

            // Archivage multiple avec SweetAlert
            massArchiveBtn.on('click', function() {
                const selectedIds = [];
                $('.annee-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                Swal.fire({
                    title: 'Confirmer l\'archivage multiple',
                    html: `<p>Êtes-vous sûr de vouloir archiver <strong>${selectedIds.length}</strong> année(s) scolaire(s) ?</p>
                           <p class="text-warning"><small>Les années archivées ne seront plus modifiables.</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, archiver',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#massArchiveIds').val(selectedIds.join(','));
                        $('#massArchiveForm').submit();
                    }
                });
            });

            // Restauration individuelle avec SweetAlert
            $(document).on('click', '.restore-annee', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const annee = $(this).data('annee');
                
                Swal.fire({
                    title: 'Confirmer la restauration',
                    html: `<p>Êtes-vous sûr de vouloir restaurer l'année <strong>${annee}</strong> ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, restaurer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#17a2b8'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('restore-form-' + id).submit();
                    }
                });
            });

            // Restauration multiple avec SweetAlert
            massRestoreBtn.on('click', function() {
                const selectedIds = [];
                $('.annee-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                Swal.fire({
                    title: 'Confirmer la restauration multiple',
                    html: `<p>Êtes-vous sûr de vouloir restaurer <strong>${selectedIds.length}</strong> année(s) scolaire(s) ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, restaurer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#17a2b8'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#massRestoreIds').val(selectedIds.join(','));
                        $('#massRestoreForm').submit();
                    }
                });
            });

            // Suppression avec SweetAlert
            window.confirmDelete = function(id, annee) {
                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `<p>Êtes-vous sûr de vouloir supprimer l'année <strong>${annee}</strong> ?</p>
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

            // ============ VÉRIFICATION DE COHÉRENCE ============
            $('#checkConsistencyBtn').on('click', function() {
                $.ajax({
                    url: '#',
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
                            html = '<div class="alert alert-success">Aucune incohérence détectée. Les données sont cohérentes.</div>';
                        }
                        $('#consistencyModalBody').html(html);
                        new bootstrap.Modal(document.getElementById('consistencyModal')).show();
                    },
                    error: function() {
                        $('#consistencyModalBody').html('<div class="alert alert-danger">Erreur lors de la vérification de cohérence.</div>');
                        new bootstrap.Modal(document.getElementById('consistencyModal')).show();
                    }
                });
            });
        });
    </script>
@endpush