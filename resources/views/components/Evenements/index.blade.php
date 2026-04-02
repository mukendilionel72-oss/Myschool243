@extends('base')

@section('title')
    Liste des événements - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des événements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Événements</li>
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
                                        @php
                                            $totalEvenements = $stats['total'] ?? $evenements->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalEvenements }}</h2>
                                        <span class="text-muted">Total événements</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalEvenements > 0 ? round($totalEvenements * 0.05, 0) : 0;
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
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                                        <span class="text-muted">En cours</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-info me-1"></i>
                                        Actuellement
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
                                        <i class="feather-arrow-right-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['a_venir'] ?? 0 }}</h2>
                                        <span class="text-muted">À venir</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-calendar me-1"></i>
                                        Prochains événements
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
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['obligatoires'] ?? 0 }}</h2>
                                        <span class="text-muted">Obligatoires</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $evenements->currentPage() }} / {{ $evenements->lastPage() }}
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
                                            <a href="{{ route('admin.evenements.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <!-- Recherche avec autocomplétion -->
                                    <div class="col-lg-4">
                                        <div class="position-relative" style="position: relative; z-index: 9999;">
                                            <label class="form-label fw-semibold">Rechercher un événement</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Titre, description, lieu..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.evenements.index') }}"
                                                        class="btn btn-outline-secondary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                @endif
                                            </div>
                                            <div id="autocompleteResults"
                                                class="list-group position-absolute w-100 shadow"
                                                style="z-index: 99999; max-height: 400px; overflow-y: auto; display: none; border-radius: 8px; background: white; left: 0; top: 100%; margin-top: 5px; border: 1px solid #e9ecef;">
                                            </div>
                                            <small class="text-muted mt-1 d-block">
                                                <i class="feather-info me-1"></i>
                                                Tapez au moins 2 caractères
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Filtres rapides -->
                                    <div class="col-lg-8">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-nowrap overflow-auto pb-2">
                                            <!-- FILTRE ÉTABLISSEMENT -->
                                            <select id="etablissementFilter" class="form-select" style="min-width: 150px; width: auto; flex: 1 1 0;">
                                                <option value="">Tous établissements</option>
                                                @foreach($etablissements as $etablissement)
                                                    <option value="{{ $etablissement->id }}" {{ request('etablissement_id') == $etablissement->id ? 'selected' : '' }}>
                                                        {{ $etablissement->nom }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE TYPE -->
                                            <select id="typeFilter" class="form-select" style="min-width: 140px; width: auto; flex: 1 1 0;">
                                                <option value="">Tous types</option>
                                                @foreach($typesEvenement as $value => $label)
                                                    <option value="{{ $value }}" {{ request('type_evenement') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE PÉRIODE -->
                                            <select id="periodeFilter" class="form-select" style="min-width: 130px; width: auto; flex: 1 1 0;">
                                                <option value="">Période</option>
                                                <option value="aujourd_hui" {{ request('periode') == 'aujourd_hui' ? 'selected' : '' }}>Aujourd'hui</option>
                                                <option value="en_cours" {{ request('periode') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                                <option value="a_venir" {{ request('periode') == 'a_venir' ? 'selected' : '' }}>À venir</option>
                                                <option value="semaine" {{ request('periode') == 'semaine' ? 'selected' : '' }}>Cette semaine</option>
                                                <option value="mois" {{ request('periode') == 'mois' ? 'selected' : '' }}>Ce mois</option>
                                                <option value="passes" {{ request('periode') == 'passes' ? 'selected' : '' }}>Passés</option>
                                            </select>

                                            <!-- FILTRE CONCERNE -->
                                            <select id="concerneFilter" class="form-select" style="min-width: 140px; width: auto; flex: 1 1 0;">
                                                <option value="">Concerne</option>
                                                @foreach($concernes as $value => $label)
                                                    <option value="{{ $value }}" {{ request('concerne_qui') == $value ? 'selected' : '' }}>
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- BOUTONS -->
                                            <button id="applyFilters" class="btn btn-primary" style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-filter me-1"></i>OK
                                            </button>
                                            <a href="{{ route('admin.evenements.index') }}" class="btn btn-soft-secondary text-dark" style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-rotate-ccw me-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('etablissement_id') || request('type_evenement') || request('periode') || request('concerne_qui'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('etablissement_id'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-building me-1"></i>
                                                    Établissement: {{ $etablissements->find(request('etablissement_id'))->nom ?? '' }}
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->except(['etablissement_id', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('type_evenement'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Type: {{ $typesEvenement[request('type_evenement')] ?? '' }}
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->except(['type_evenement', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('periode'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-clock me-1"></i>
                                                    Période: 
                                                    @switch(request('periode'))
                                                        @case('aujourd_hui') Aujourd'hui @break
                                                        @case('en_cours') En cours @break
                                                        @case('a_venir') À venir @break
                                                        @case('semaine') Cette semaine @break
                                                        @case('mois') Ce mois @break
                                                        @case('passes') Passés @break
                                                        @default {{ request('periode') }}
                                                    @endswitch
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->except(['periode', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('concerne_qui'))
                                                <span class="badge bg-soft-secondary text-secondary p-2">
                                                    <i class="feather-users me-1"></i>
                                                    Concerne: {{ $concernes[request('concerne_qui')] ?? '' }}
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->except(['concerne_qui', 'page']))) }}"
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

                    <!-- [ Tableau des événements ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-calendar me-2"></i>
                                    Liste des événements
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <!-- BOUTON CRÉATION MULTIPLE -->
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.evenements.create-multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>
                                        <!-- BOUTON IMPRIMER -->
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
                                            <a href="{{ route('admin.evenements.create-multiple') }}" class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.evenements.historique') }}" class="dropdown-item">
                                                <i class="feather-archive me-2"></i>Historique
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.evenements.index') }}"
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
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->query(), ['sort_by' => 'titre', 'sort_dir' => $sortBy == 'titre' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Titre
                                                        @if ($sortBy == 'titre')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->query(), ['sort_by' => 'date_debut', 'sort_dir' => $sortBy == 'date_debut' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date début
                                                        @if ($sortBy == 'date_debut')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.evenements.index', array_merge(request()->query(), ['sort_by' => 'date_fin', 'sort_dir' => $sortBy == 'date_fin' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date fin
                                                        @if ($sortBy == 'date_fin')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Lieu</th>
                                                <th scope="col">Concerne</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($evenements as $evenement)
                                                @php
                                                    $statutClass = $evenement->est_en_cours ? 'success' : ($evenement->est_a_venir ? 'warning' : 'secondary');
                                                    $statutIcon = $evenement->est_en_cours ? 'feather-clock' : ($evenement->est_a_venir ? 'feather-arrow-right' : 'feather-check');
                                                    $statutText = $evenement->est_en_cours ? 'En cours' : ($evenement->est_a_venir ? 'À venir' : 'Terminé');
                                                @endphp
                                                <tr id="evenement-row-{{ $evenement->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input evenement-checkbox"
                                                                type="checkbox" value="{{ $evenement->id }}"
                                                                data-est-en-cours="{{ $evenement->est_en_cours ? 'true' : 'false' }}"
                                                                data-est-a-venir="{{ $evenement->est_a_venir ? 'true' : 'false' }}"
                                                                data-est-passe="{{ $evenement->est_passe ? 'true' : 'false' }}"
                                                                data-titre="{{ $evenement->titre }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">{{ $evenement->titre }}</span>
                                                        <small class="text-muted">{{ Str::limit($evenement->description ?? 'Aucune description', 30) }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $evenement->type_color }} text-{{ $evenement->type_color }}">
                                                            <i class="{{ $evenement->type_icon }} me-1"></i>
                                                            {{ $evenement->type_libelle }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary">
                                                            {{ $evenement->etablissement->nom ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">{{ $evenement->date_debut_formatee }}</span>
                                                        @if($evenement->est_multi_jours)
                                                            <small class="text-muted d-block">{{ $evenement->heure_debut }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">{{ $evenement->date_fin_formatee }}</span>
                                                        @if($evenement->est_multi_jours)
                                                            <small class="text-muted d-block">{{ $evenement->heure_fin }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-secondary text-secondary">
                                                            <i class="feather-map-pin me-1"></i>
                                                            {{ $evenement->lieu ?? 'Non précisé' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-info text-info">
                                                            <i class="feather-users me-1"></i>
                                                            {{ $evenement->concerne_libelle }}
                                                        </span>
                                                        @if($evenement->est_obligatoire)
                                                            <span class="badge bg-soft-danger text-danger mt-1 d-inline-block">
                                                                <i class="feather-alert-circle me-1"></i>Obligatoire
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">
                                                            <i class="{{ $statutIcon }} me-1"></i>
                                                            {{ $statutText }}
                                                        </span>
                                                        @if($evenement->jours_restants > 0 && $evenement->est_a_venir)
                                                            <small class="text-muted d-block">{{ $evenement->jours_restants }}j restants</small>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <!-- VOIR DÉTAILS -->
                                                                <button type="button" class="dropdown-item"
                                                                    onclick="loadEvenementDetails({{ $evenement->id }})">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </button>

                                                                <!-- MODIFIER -->
                                                                <button type="button" class="dropdown-item edit-evenement-btn"
                                                                    data-id="{{ $evenement->id }}"
                                                                    data-titre="{{ $evenement->titre }}"
                                                                    data-type="{{ $evenement->type_evenement }}"
                                                                    data-description="{{ $evenement->description }}"
                                                                    data-date-debut="{{ $evenement->date_debut }}"
                                                                    data-date-fin="{{ $evenement->date_fin }}"
                                                                    data-lieu="{{ $evenement->lieu }}"
                                                                    data-est-obligatoire="{{ $evenement->est_obligatoire ? 'true' : 'false' }}"
                                                                    data-concerne="{{ $evenement->concerne_qui }}">
                                                                    <i class="feather-edit me-2"></i>Modifier
                                                                </button>

                                                                <div class="dropdown-divider"></div>

                                                                <!-- DUPLIQUER -->
                                                                <button type="button" class="dropdown-item text-info duplicate-evenement"
                                                                    data-id="{{ $evenement->id }}"
                                                                    data-titre="{{ $evenement->titre }}">
                                                                    <i class="feather-copy me-2"></i>Dupliquer
                                                                </button>

                                                                <!-- SUPPRIMER -->
                                                                <button type="button" class="dropdown-item text-danger delete-evenement"
                                                                    data-id="{{ $evenement->id }}"
                                                                    data-titre="{{ $evenement->titre }}">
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
                                                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun événement trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun événement ne correspond à vos critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.evenements.create-multiple') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Création multiple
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
                            @if ($evenements->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $evenements->firstItem() }} à {{ $evenements->lastItem() }}
                                            sur {{ $evenements->total() }} événements
                                        </div>
                                        <div>
                                            {{ $evenements->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des événements ] end -->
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

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 400px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 événement(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 à venir · 0 en cours</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- BOUTON MODIFICATION MULTIPLE -->
                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill">
                        <i class="feather-edit me-2"></i>Modifier (<span id="editCount">0</span>)
                    </button>

                    <!-- BOUTON SUPPRESSION DE MASSE -->
                    <button type="button" id="massDeleteBtn" class="btn btn-danger flex-fill">
                        <i class="feather-trash-2 me-2"></i>Supprimer (<span id="deleteCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des événements pour les modifier en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL MODIFICATION ÉVÉNEMENT -->
    <div class="modal fade" id="editEvenementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Modifier l'événement</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editEvenementForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label">Titre <span class="text-danger">*</span></label>
                                <input type="text" name="titre" id="edit_titre" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Type <span class="text-danger">*</span></label>
                                <select name="type_evenement" id="edit_type" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($typesEvenement as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Établissement <span class="text-danger">*</span></label>
                                <select name="etablissement_id" id="edit_etablissement_id" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($etablissements as $etablissement)
                                        <option value="{{ $etablissement->id }}">{{ $etablissement->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" id="edit_description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date début <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="date_debut" id="edit_date_debut" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Date fin <span class="text-danger">*</span></label>
                                <input type="datetime-local" name="date_fin" id="edit_date_fin" class="form-control" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Lieu</label>
                                <input type="text" name="lieu" id="edit_lieu" class="form-control" placeholder="Au sein de l'établissement">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Concerne</label>
                                <select name="concerne_qui" id="edit_concerne" class="form-select">
                                    @foreach($concernes as $value => $label)
                                        <option value="{{ $value }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input type="checkbox" name="est_obligatoire" id="edit_est_obligatoire" class="form-check-input" value="1">
                                    <label class="form-check-label" for="edit_est_obligatoire">Événement obligatoire</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION SUPPRESSION -->
    <div class="modal fade" id="deleteEvenementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer l'événement <strong id="deleteEvenementTitre"></strong> ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteEvenementForm" method="POST">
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

    <!-- MODAL CONFIRMATION SUPPRESSION MULTIPLE -->
    <div class="modal fade" id="massDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer <strong id="massDeleteCount">0</strong> événement(s) ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeleteForm" method="POST" action="{{ route('admin.evenements.mass-delete') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="evenement_ids" id="massDeleteIds">
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION DUPLICATION -->
    <div class="modal fade" id="duplicateEvenementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Confirmer la duplication</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir dupliquer l'événement <strong id="duplicateEvenementTitre"></strong> ?</p>
                    <p class="text-info mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Un nouvel événement sera créé avec le suffixe "(Copie)".</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="duplicateEvenementForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-info">
                            <i class="feather-copy me-2"></i>Dupliquer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DÉTAILS ÉVÉNEMENT -->
    <div class="modal fade" id="evenementDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-calendar me-2"></i>Détails de l'événement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="evenementDetailsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement des informations...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i>Fermer
                    </button>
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

        /* Styles pour l'autocomplétion */
        #autocompleteResults {
            position: absolute;
            width: 100%;
            max-height: 350px;
            overflow-y: auto;
            z-index: 99999 !important;
            background: white;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: none;
            margin-top: 2px;
            left: 0;
            top: 100%;
        }

        #autocompleteResults .list-group-item {
            cursor: pointer;
            transition: all 0.2s;
            border: none;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 16px;
        }

        #autocompleteResults .list-group-item:last-child {
            border-bottom: none;
        }

        #autocompleteResults .list-group-item:hover {
            background-color: #f8f9fc;
            transform: translateX(5px);
        }

        #autocompleteResults .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        /* Pour s'assurer que le conteneur parent a un position relative */
        .position-relative {
            position: relative !important;
            z-index: 1000;
        }

        /* Styles pour le modal */
        .modal {
            z-index: 1050 !important;
        }

        .modal-backdrop {
            z-index: 1040 !important;
        }

        .modal-dialog {
            z-index: 1055 !important;
            pointer-events: auto !important;
        }

        .modal-content {
            pointer-events: auto !important;
            position: relative !important;
            z-index: 1060 !important;
        }

        #evenementDetailsModal {
            background-color: rgba(0, 0, 0, 0.5);
        }

        #evenementDetailsModal .modal-dialog {
            transform: none !important;
            margin: 1.75rem auto !important;
        }

        #evenementDetailsModal.show {
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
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

        .dropdown-menu button.dropdown-item.text-danger:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }

        .dropdown-menu button.dropdown-item.text-info:hover {
            background-color: #0dcaf0 !important;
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

        /* Styles pour le modal des détails */
        .modal-content {
            max-height: 85vh;
            overflow-y: auto;
        }

        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 15px;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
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

        .card.border-0 {
            box-shadow: none;
        }

        .border-end {
            border-right: 1px solid #dee2e6 !important;
        }

        .avatar-image-large img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .avatar-text-large {
            width: 80px;
            height: 80px;
            font-size: 32px;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .badge.fs-6 {
            font-size: 0.9rem !important;
            padding: 0.5rem 1rem;
        }

        code {
            background: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            color: #d63384;
            font-size: 0.875rem;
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

                // Afficher un indicateur de chargement
                autocompleteResults.html(`
                    <div class="list-group-item text-center text-muted">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        Recherche en cours...
                    </div>
                `).show();

                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route('admin.evenements.search') }}',
                        method: 'GET',
                        data: { q: term },
                        dataType: 'json',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        success: function(data) {
                            displayAutocompleteResults(data);
                        },
                        error: function(xhr, status, error) {
                            console.error('Erreur recherche:', error);
                            autocompleteResults.html(`
                                <div class="list-group-item text-center text-danger">
                                    <i class="feather-alert-triangle me-2"></i>
                                    Erreur lors de la recherche
                                </div>
                            `).show();
                        }
                    });
                }, 300);
            });

            function displayAutocompleteResults(results) {
                if (!results || results.length === 0) {
                    autocompleteResults.html(`
                        <div class="list-group-item text-center text-muted">
                            <i class="feather-search me-2"></i>Aucun événement trouvé
                        </div>
                    `).show();
                    return;
                }

                let html = '';
                results.forEach(function(event) {
                    const statutClass = event.est_en_cours ? 'success' : (event.est_a_venir ? 'warning' : 'secondary');
                    const statutIcon = event.est_en_cours ? 'feather-clock' : (event.est_a_venir ? 'feather-arrow-right' : 'feather-check');
                    
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${event.id}" 
                           data-titre="${event.titre || ''}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-${event.type_color} text-${event.type_color} rounded-circle">
                                    <i class="${event.type_icon}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${event.titre || 'Sans titre'}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-${statutClass} text-${statutClass}">
                                            <i class="${statutIcon} me-1"></i>${statutClass == 'success' ? 'En cours' : (statutClass == 'warning' ? 'À venir' : 'Terminé')}
                                        </span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1 flex-wrap gap-2">
                                    <small class="text-muted">
                                        <i class="feather-calendar me-1"></i>${event.date_debut_formatee || ''}
                                    </small>
                                    <small class="text-muted">
                                        <i class="feather-map-pin me-1"></i>${event.lieu || 'Non précisé'}
                                    </small>
                                    <span class="badge bg-soft-${event.type_color} text-${event.type_color}">${event.type_libelle}</span>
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
                const searchTerm = $(this).data('titre');
                if (searchTerm) {
                    searchInput.val(searchTerm);
                    autocompleteResults.hide();
                    window.location.href = '{{ route('admin.evenements.index') }}?search=' +
                        encodeURIComponent(searchTerm);
                }
            });

            // Soumettre la recherche avec Enter
            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.evenements.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.evenements.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const etablissement = $('#etablissementFilter').val();
                if (etablissement !== '') params.push('etablissement_id=' + encodeURIComponent(etablissement));

                const type = $('#typeFilter').val();
                if (type !== '') params.push('type_evenement=' + encodeURIComponent(type));

                const periode = $('#periodeFilter').val();
                if (periode !== '') params.push('periode=' + encodeURIComponent(periode));

                const concerne = $('#concerneFilter').val();
                if (concerne !== '') params.push('concerne_qui=' + encodeURIComponent(concerne));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.evenements.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massEditBtn = $('#massEditBtn');
            const massDeleteBtn = $('#massDeleteBtn');
            const editCount = $('#editCount');
            const deleteCount = $('#deleteCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.evenement-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let aVenir = 0;
                    let enCours = 0;

                    checkedCheckboxes.each(function() {
                        const estAVenir = $(this).data('est-a-venir') === 'true';
                        const estEnCours = $(this).data('est-en-cours') === 'true';
                        if (estAVenir) aVenir++;
                        if (estEnCours) enCours++;
                    });

                    selectedCountBadge.text(`${count} événement(s) sélectionné(s)`);

                    if (aVenir > 0 && enCours > 0) {
                        selectedStatsBadge.text(`${aVenir} à venir · ${enCours} en cours`).show();
                        massEditBtn.hide();
                        massDeleteBtn.hide();
                        massEditHint.html('Sélectionnez des événements du même statut');
                    } else {
                        selectedStatsBadge.hide();
                        massEditBtn.show();
                        massDeleteBtn.show();
                        editCount.text(count);
                        deleteCount.text(count);
                        massEditHint.html('Modification: ' + count + ' · Suppression: ' + count);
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
                $('.evenement-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.evenement-checkbox', function() {
                const allChecked = $('.evenement-checkbox:checked').length === $('.evenement-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.evenement-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ MODIFICATION INDIVIDUELLE ============
            $(document).on('click', '.edit-evenement-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const id = $(this).data('id');
                const titre = $(this).data('titre');
                const type = $(this).data('type');
                const description = $(this).data('description');
                const dateDebut = $(this).data('date-debut');
                const dateFin = $(this).data('date-fin');
                const lieu = $(this).data('lieu');
                const estObligatoire = $(this).data('est-obligatoire') === 'true';
                const concerne = $(this).data('concerne');

                $('#edit_titre').val(titre);
                $('#edit_type').val(type);
                $('#edit_description').val(description);
                
                // Formater les dates pour input datetime-local
                if (dateDebut) {
                    const date = new Date(dateDebut);
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    const hours = String(date.getHours()).padStart(2, '0');
                    const minutes = String(date.getMinutes()).padStart(2, '0');
                    $('#edit_date_debut').val(`${year}-${month}-${day}T${hours}:${minutes}`);
                }
                
                if (dateFin) {
                    const date = new Date(dateFin);
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, '0');
                    const day = String(date.getDate()).padStart(2, '0');
                    const hours = String(date.getHours()).padStart(2, '0');
                    const minutes = String(date.getMinutes()).padStart(2, '0');
                    $('#edit_date_fin').val(`${year}-${month}-${day}T${hours}:${minutes}`);
                }
                
                $('#edit_lieu').val(lieu);
                $('#edit_est_obligatoire').prop('checked', estObligatoire);
                $('#edit_concerne').val(concerne);

                $('#editEvenementForm').attr('action', '/admin/evenements/' + id);
                new bootstrap.Modal(document.getElementById('editEvenementModal')).show();
            });

            // ============ SUPPRESSION INDIVIDUELLE ============
            $(document).on('click', '.delete-evenement', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const eventId = $(this).data('id');
                const eventTitre = $(this).data('titre');

                $('#deleteEvenementTitre').text(eventTitre);
                $('#deleteEvenementForm').attr('action', '/admin/evenements/' + eventId);
                new bootstrap.Modal(document.getElementById('deleteEvenementModal')).show();
            });

            // ============ DUPLICATION ============
            $(document).on('click', '.duplicate-evenement', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const eventId = $(this).data('id');
                const eventTitre = $(this).data('titre');

                $('#duplicateEvenementTitre').text(eventTitre);
                $('#duplicateEvenementForm').attr('action', '/admin/evenements/' + eventId + '/duplicate');
                new bootstrap.Modal(document.getElementById('duplicateEvenementModal')).show();
            });

            // ============ SUPPRESSION DE MASSE ============
            massDeleteBtn.on('click', function() {
                const selectedIds = [];
                $('.evenement-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDeleteCount').text(selectedIds.length);
                $('#massDeleteIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDeleteModal')).show();
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedIds = [];
                $('.evenement-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un événement'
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

                window.location.href = '{{ route('admin.evenements.edit-multiple') }}?ids=' + selectedIds.join(',');
            });
        });

        // ===== CHARGER LES DÉTAILS DE L'ÉVÉNEMENT =====
        function loadEvenementDetails(eventId) {
            console.log('Chargement des détails pour l\'événement:', eventId);
            
            const modalElement = document.getElementById('evenementDetailsModal');
            const contentDiv = document.getElementById('evenementDetailsContent');
            
            if (!modalElement || !contentDiv) {
                console.error('Éléments du modal non trouvés');
                return;
            }

            contentDiv.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-3 text-muted">Chargement des informations...</p>
                </div>
            `;

            const modal = new bootstrap.Modal(modalElement, {
                backdrop: 'static',
                keyboard: true,
                focus: true
            });
            
            modal.show();

            fetch('/admin/evenements/' + eventId, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Erreur réseau: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                console.log('Données reçues:', data);
                if (data.success) {
                    contentDiv.innerHTML = generateEvenementDetailsHtml(data.evenement);
                } else {
                    contentDiv.innerHTML = `
                        <div class="alert alert-danger m-4">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur: ${data.message || 'Impossible de charger les détails'}
                        </div>
                    `;
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                contentDiv.innerHTML = `
                    <div class="alert alert-danger m-4">
                        <i class="feather-alert-triangle me-2"></i>
                        Erreur lors du chargement des données: ${error.message}
                    </div>
                `;
            });
        }

        // ===== GÉNÉRER LE HTML DES DÉTAILS =====
        function generateEvenementDetailsHtml(event) {
            const statutClass = event.est_en_cours ? 'success' : (event.est_a_venir ? 'warning' : 'secondary');
            const statutText = event.est_en_cours ? 'En cours' : (event.est_a_venir ? 'À venir' : 'Terminé');
            const statutIcon = event.est_en_cours ? 'feather-clock' : (event.est_a_venir ? 'feather-arrow-right' : 'feather-check');

            return `
                <div class="container-fluid p-3">
                    <!-- En-tête -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="mb-1">${event.titre || 'Non spécifié'}</h4>
                                    <p class="text-muted mb-0">
                                        <strong>Type:</strong> 
                                        <span class="badge bg-soft-${event.type_color} text-${event.type_color}">
                                            <i class="${event.type_icon} me-1"></i>${event.type_libelle}
                                        </span>
                                    </p>
                                    <p class="text-muted mb-0">
                                        <strong>Établissement:</strong> ${event.etablissement || 'N/A'}
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-soft-${statutClass} text-${statutClass} fs-6 p-2">
                                        <i class="${statutIcon} me-1"></i>${statutText}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations principales -->
                    <div class="row mb-3">
                        <div class="col-md-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Date et heure de début</strong>
                                                <span class="fs-5 fw-bold">${event.date_debut_formatee || 'Non définie'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Date et heure de fin</strong>
                                                <span class="fs-5 fw-bold">${event.date_fin_formatee || 'Non définie'}</span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row mt-2">
                                        <div class="col-md-6 border-end">
                                            <p class="mb-0">
                                                <strong class="text-muted">Durée:</strong> 
                                                <span class="fw-bold">${event.duree_jours || 1} jour(s)</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-0">
                                                <strong class="text-muted">Lieu:</strong> 
                                                <span class="fw-bold">${event.lieu || 'Au sein de l\'établissement'}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card border-0">
                                <div class="card-body">
                                    <h6 class="mb-3">
                                        <i class="feather-info me-2 text-primary"></i>Description
                                    </h6>
                                    <p class="mb-0">${event.description || 'Aucune description disponible.'}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong class="text-muted">Concerne:</strong> 
                                                <span class="fw-bold">${event.concerne_libelle || 'Tous'}</span>
                                            </p>
                                            <p class="mb-2">
                                                <strong class="text-muted">Obligatoire:</strong> 
                                                <span class="fw-bold">${event.est_obligatoire ? 'Oui' : 'Non'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong class="text-muted">Créé le:</strong> 
                                                <span class="fw-bold">${event.created_at || 'N/A'}</span>
                                            </p>
                                            <p class="mb-2">
                                                <strong class="text-muted">Dernière modification:</strong> 
                                                <span class="fw-bold">${event.updated_at || 'N/A'}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
@endpush