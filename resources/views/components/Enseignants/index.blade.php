@extends('base')

@section('title')
    Liste des enseignants - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des enseignants</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Enseignants</li>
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
                                        @php
                                            $totalEnseignants = $stats['total'] ?? $enseignants->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalEnseignants }}</h2>
                                        <span class="text-muted">Total enseignants</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalEnseignants > 0 ? round($totalEnseignants * 0.05, 0) : 0;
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
                                        <span class="text-muted">Enseignants actifs</span>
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

                    <!-- CARTE ENSEIGNANTS ARCHIVÉS -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['archives'] ?? 0 }}</h2>
                                        <span class="text-muted">Enseignants archivés</span>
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
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $enseignants->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $enseignants->currentPage() }} / {{ $enseignants->lastPage() }}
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

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('warning') }}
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
                                            <a href="{{ route('admin.enseignants.index') }}"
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
                                    <div class="col-lg-5">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher un enseignant</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, matricule, email..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.enseignants.index') }}"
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
                                        <div class="d-flex gap-2 flex-nowrap overflow-auto pb-2">
                                            <!-- FILTRE STATUT -->
                                            <select id="statutFilter" class="form-select"
                                                style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Statut</option>
                                                <option value="actif"
                                                    {{ request('statut') == 'actif' ? 'selected' : '' }}>Actif</option>
                                                <option value="archive"
                                                    {{ request('statut') == 'archive' ? 'selected' : '' }}>Archivé</option>
                                            </select>

                                            <!-- FILTRE TYPE CONTRAT -->
                                            <select id="typeContratFilter" class="form-select"
                                                style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Contrat</option>
                                                <option value="CDI"
                                                    {{ request('type_contrat') == 'CDI' ? 'selected' : '' }}>CDI</option>
                                                <option value="CDD"
                                                    {{ request('type_contrat') == 'CDD' ? 'selected' : '' }}>CDD</option>
                                                <option value="Vacataire"
                                                    {{ request('type_contrat') == 'Vacataire' ? 'selected' : '' }}>
                                                    Vacataire</option>
                                                <option value="Stagiaire"
                                                    {{ request('type_contrat') == 'Stagiaire' ? 'selected' : '' }}>
                                                    Stagiaire</option>
                                            </select>

                                            <!-- FILTRE SEXE -->
                                            <select id="sexeFilter" class="form-select"
                                                style="min-width: 80px; width: auto; flex: 1 1 0;">
                                                <option value="">Sexe</option>
                                                <option value="M" {{ request('sexe') == 'M' ? 'selected' : '' }}>M
                                                </option>
                                                <option value="F" {{ request('sexe') == 'F' ? 'selected' : '' }}>F
                                                </option>
                                            </select>

                                            <!-- FILTRE ANNÉE SCOLAIRE -->
                                            <select id="anneeFilter" class="form-select"
                                                style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Année</option>
                                                @foreach ($academicYears ?? [] as $year)
                                                    <option value="{{ $year->id }}"
                                                        {{ request('annee_scolaire_id') == $year->id ? 'selected' : '' }}>
                                                        {{ $year->annee_scolaire ?? $year->annee }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- BOUTONS -->
                                            <button id="applyFilters" class="btn btn-primary"
                                                style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-filter me-1"></i>OK
                                            </button>
                                            <a href="{{ route('admin.enseignants.index') }}"
                                                class="btn btn-soft-secondary text-dark"
                                                style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-rotate-ccw me-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') ||
                                        request('statut') ||
                                        request('type_contrat') ||
                                        request('sexe') ||
                                        request('annee_scolaire_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>

                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    "{{ request('search') }}"
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ request('statut') == 'actif' ? 'Actif' : 'Archivé' }}
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('type_contrat'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-briefcase me-1"></i>
                                                    {{ request('type_contrat') }}
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->except(['type_contrat', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('sexe'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-user me-1"></i>
                                                    Sexe: {{ request('sexe') }}
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->except(['sexe', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('annee_scolaire_id') && isset($academicYears))
                                                @php
                                                    $annee = $academicYears->firstWhere(
                                                        'id',
                                                        request('annee_scolaire_id'),
                                                    );
                                                @endphp
                                                @if ($annee)
                                                    <span class="badge bg-soft-dark text-dark p-2">
                                                        <i class="feather-calendar me-1"></i>
                                                        {{ $annee->annee_scolaire ?? $annee->annee }}
                                                        <a href="{{ route('admin.enseignants.index', array_merge(request()->except(['annee_scolaire_id', 'page']))) }}"
                                                            class="ms-2 text-dark">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->
                    <!-- [ Tableau des enseignants ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-users me-2"></i>
                                    Liste des enseignants
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <!-- BOUTON HISTORIQUE -->
                                        <div data-bs-toggle="tooltip" title="Historique des enseignants">
                                            <a href="{{ route('admin.enseignants.historique') }}"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-archive"></i>
                                            </a>
                                        </div>
                                        <!-- BOUTON CRÉATION MULTIPLE -->
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.enseignants.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>
                                        <!-- BOUTON EXPORT -->
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.enseignants.export') }}"
                                                class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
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
                                            <a href="{{ route('admin.enseignants.create.multiple') }}"
                                                class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.enseignants.export') }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.enseignants.index') }}"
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
                                                <th scope="col">Photo</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->query(), ['sort_by' => 'matricule', 'sort_dir' => $sortBy == 'matricule' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Matricule
                                                        @if ($sortBy == 'matricule')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->query(), ['sort_by' => 'nom_complet', 'sort_dir' => $sortBy == 'nom_complet' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Nom complet
                                                        @if ($sortBy == 'nom_complet')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Contact</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.enseignants.index', array_merge(request()->query(), ['sort_by' => 'type_contrat', 'sort_dir' => $sortBy == 'type_contrat' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Contrat
                                                        @if ($sortBy == 'type_contrat')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Compte</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($enseignants as $enseignant)
                                                <tr id="enseignant-row-{{ $enseignant->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input enseignant-checkbox"
                                                                type="checkbox" value="{{ $enseignant->id }}"
                                                                data-statut="{{ $enseignant->statut }}"
                                                                data-nom="{{ $enseignant->nom_complet }}"
                                                                data-matricule="{{ $enseignant->matricule }}"
                                                                data-has-compte="{{ $enseignant->utilisateur ? 'true' : 'false' }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($enseignant->photo_url)
                                                            <div class="avatar-image"
                                                                style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                                                                <img src="{{ Storage::url($enseignant->photo_url) }}"
                                                                    alt="{{ $enseignant->nom_complet }}"
                                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                                            </div>
                                                        @else
                                                            <div
                                                                class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                                {{ substr($enseignant->nom_complet, 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-primary">{{ $enseignant->matricule ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">
                                                            {{ $enseignant->nom_complet ?? 'Sans nom' }}
                                                        </span>
                                                        @if ($enseignant->sexe)
                                                            <small class="text-muted">
                                                                <i
                                                                    class="feather-{{ $enseignant->sexe == 'M' ? 'user' : 'user-check' }} me-1"></i>
                                                                {{ $enseignant->sexe == 'M' ? 'Masculin' : 'Féminin' }}
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div>
                                                            @if ($enseignant->telephone)
                                                                <span class="d-block">
                                                                    <i class="feather-phone me-1 text-muted"></i>
                                                                    {{ $enseignant->telephone }}
                                                                </span>
                                                            @endif
                                                            @if ($enseignant->email)
                                                                <small class="text-muted d-block">
                                                                    <i class="feather-mail me-1"></i>
                                                                    {{ Str::limit($enseignant->email, 20) }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-info text-info">
                                                            {{ $enseignant->type_contrat ?? 'Non spécifié' }}
                                                        </span>
                                                        @if ($enseignant->salaire_base > 0)
                                                            <small class="d-block text-muted mt-1">
                                                                {{ number_format($enseignant->salaire_base, 0, ',', ' ') }}
                                                                {{ $enseignant->devise->code ?? 'CDF' }}
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($enseignant->etablissement)
                                                            <span
                                                                class="d-block">{{ $enseignant->etablissement->nom ?? 'N/A' }}</span>
                                                            @if ($enseignant->etablissement->sigle)
                                                                <span class="fs-12 d-block fw-normal text-muted">
                                                                    ({{ $enseignant->etablissement->sigle }})
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($enseignant->utilisateur)
                                                            <span class="badge bg-soft-success text-success"
                                                                data-bs-toggle="tooltip"
                                                                title="Username: {{ $enseignant->utilisateur->username }}">
                                                                <i class="feather-user-check me-1"></i>Actif
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-user-x me-1"></i>Aucun
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statutColor =
                                                                $enseignant->statut == 'actif'
                                                                    ? 'success'
                                                                    : ($enseignant->statut == 'conge'
                                                                        ? 'warning'
                                                                        : 'secondary');
                                                            $statutLibelle =
                                                                $enseignant->statut == 'actif'
                                                                    ? 'Actif'
                                                                    : ($enseignant->statut == 'conge'
                                                                        ? 'En congé'
                                                                        : 'Archivé');
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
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
                                                                <!-- VOIR DÉTAILS -->
                                                                <button type="button" class="dropdown-item"
                                                                    onclick="loadEnseignantDetails({{ $enseignant->id }})">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </button>

                                                                @if ($enseignant->statut === 'actif')
                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- GESTION DU COMPTE -->
                                                                    @if (!$enseignant->utilisateur)
                                                                        <button type="button"
                                                                            class="dropdown-item text-success create-user-btn"
                                                                            data-id="{{ $enseignant->id }}"
                                                                            data-nom="{{ $enseignant->nom_complet }}">
                                                                            <i class="feather-user-plus me-2"></i>Créer
                                                                            compte
                                                                        </button>
                                                                    @else
                                                                        <button type="button"
                                                                            class="dropdown-item text-info reset-password-btn"
                                                                            data-id="{{ $enseignant->id }}"
                                                                            data-nom="{{ $enseignant->nom_complet }}">
                                                                            <i class="feather-key me-2"></i>Réinitialiser
                                                                            mot de passe
                                                                        </button>
                                                                    @endif

                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- BOUTON ARCHIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning archive-enseignant"
                                                                        data-id="{{ $enseignant->id }}"
                                                                        data-nom="{{ $enseignant->nom_complet }}">
                                                                        <i class="feather-archive me-2"></i>Archiver
                                                                    </button>
                                                                @elseif ($enseignant->statut === 'archive')
                                                                    <!-- BOUTON RÉACTIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-success reactivate-enseignant"
                                                                        data-id="{{ $enseignant->id }}"
                                                                        data-nom="{{ $enseignant->nom_complet }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Réactiver
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-users fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun enseignant trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun enseignant ne correspond à vos
                                                                critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">

                                                                <a href="{{ route('admin.enseignants.create.multiple') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Création
                                                                    multiple
                                                                </a>
                                                                <a href="{{ route('admin.enseignants.historique') }}"
                                                                    class="btn btn-info btn-sm mt-2">
                                                                    <i class="feather-archive me-1"></i>Historique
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
                            @if ($enseignants->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $enseignants->firstItem() }} à {{ $enseignants->lastItem() }}
                                            sur {{ $enseignants->total() }} enseignants
                                        </div>
                                        <div>
                                            {{ $enseignants->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des enseignants ] end -->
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
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 enseignant(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 actif · 0
                            archivé</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- BOUTON ARCHIVAGE DE MASSE -->
                    <button type="button" id="massArchiveBtn" class="btn btn-warning flex-fill" style="display: none;">
                        <i class="feather-archive me-2"></i>Archiver (<span id="archiveCount">0</span>)
                    </button>

                    <!-- BOUTON RÉACTIVATION DE MASSE -->
                    <button type="button" id="massReactivateBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-refresh-cw me-2"></i>Réactiver (<span id="reactivateCount">0</span>)
                    </button>

                    <!-- BOUTON MODIFICATION MULTIPLE -->
                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                        <i class="feather-edit me-2"></i>Modifier (<span id="editCount">0</span>)
                    </button>

                    <!-- BOUTON CRÉATION DE COMPTES EN MASSE -->
                    <button type="button" id="massCreateUserBtn" class="btn btn-info flex-fill" style="display: none;">
                        <i class="feather-user-plus me-2"></i>Créer comptes (<span id="createUserCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des enseignants pour les modifier en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION ARCHIVAGE INDIVIDUEL -->
    <div class="modal fade" id="archiveEnseignantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver l'enseignant <strong id="archiveEnseignantName"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'enseignant sera désactivé mais toutes ses données seront conservées. Son compte utilisateur
                            sera également désactivé.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="archiveEnseignantForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Archiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION RÉACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="reactivateEnseignantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver l'enseignant <strong id="reactivateEnseignantName"></strong> ?
                    </p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'enseignant sera à nouveau actif dans le système. Son compte utilisateur sera également
                            réactivé.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactivateEnseignantForm" method="POST">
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

    <!-- MODAL CONFIRMATION ARCHIVAGE MULTIPLE -->
    <div class="modal fade" id="massArchiveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver <strong id="massArchiveCount">0</strong> enseignant(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les enseignants seront désactivés mais toutes leurs données seront conservées. Leurs comptes
                            utilisateurs seront également désactivés.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massArchiveForm" method="POST" action="{{ route('admin.enseignants.mass.archive') }}">
                        @csrf
                        @method('PUT') <!-- ✅ CORRECTION : PUT au lieu de POST -->
                        <input type="hidden" name="enseignant_ids" id="massArchiveIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Archiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION RÉACTIVATION MULTIPLE -->
    <div class="modal fade" id="massReactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactivateCount">0</strong> enseignant(s) ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les enseignants seront à nouveau actifs dans le système. Leurs comptes utilisateurs seront
                            également réactivés.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactivateForm" method="POST"
                        action="{{ route('admin.enseignants.mass.reactivate') }}">
                        @csrf
                        @method('PUT') <!-- ✅ CORRECTION : PUT au lieu de POST -->
                        <input type="hidden" name="enseignant_ids" id="massReactivateIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-refresh-cw me-2"></i>Réactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRÉATION DE COMPTE INDIVIDUEL -->
    <div class="modal fade" id="createUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Créer un compte utilisateur</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Créer un compte utilisateur pour l'enseignant <strong id="createUserName"></strong> ?</p>
                    <p class="text-info mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Un username sera généré automatiquement. Le mot de passe par défaut sera
                            <strong>enseignant123</strong>.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="createUserForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="feather-user-plus me-2"></i>Créer le compte
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL RÉINITIALISATION MOT DE PASSE -->
    <div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Réinitialiser le mot de passe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Réinitialiser le mot de passe de l'enseignant <strong id="resetPasswordName"></strong> ?</p>
                    <p class="text-info mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le nouveau mot de passe sera <strong>Password123!</strong>. L'enseignant devra le changer à
                            la prochaine connexion.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="resetPasswordForm" method="POST">
                        @csrf
                        @method('PUT') <!-- ✅ LIGNE AJOUTÉE -->
                        <button type="submit" class="btn btn-info">
                            <i class="feather-key me-2"></i>Réinitialiser
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRÉATION DE COMPTES EN MASSE -->
    <div class="modal fade" id="massCreateUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Créer des comptes utilisateurs</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Créer des comptes utilisateurs pour <strong id="massCreateUserCount">0</strong> enseignant(s)
                        sélectionné(s) ?</p>
                    <p class="text-warning mb-2">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Seuls les enseignants sans compte existant seront traités.</small>
                    </p>
                    <p class="text-info mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les usernames seront générés automatiquement. Mot de passe par défaut:
                            <strong>enseignant123</strong></small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" id="confirmMassCreateUser" class="btn btn-info">
                        <i class="feather-user-plus me-2"></i>Créer les comptes
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DÉTAILS ENSEIGNANT -->
    <div class="modal fade" id="enseignantDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-user me-2"></i>Détails de l'enseignant
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="enseignantDetailsContent">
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

                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route('admin.enseignants.search') }}',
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
                results.forEach(function(enseignant) {
                    const statutColor = enseignant.statut === 'actif' ? 'success' : 'secondary';
                    const statutLibelle = enseignant.statut === 'actif' ? 'Actif' : 'Archivé';
                    const hasCompteBadge = enseignant.a_compte ?
                        '<span class="badge bg-soft-success text-success ms-2"><i class="feather-user-check"></i></span>' :
                        '<span class="badge bg-soft-secondary text-secondary ms-2"><i class="feather-user-x"></i></span>';

                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${enseignant.id}" 
                           data-nom="${enseignant.nom_complet}"
                           data-matricule="${enseignant.matricule}">
                            <div class="flex-shrink-0">
                                ${enseignant.photo_url ? 
                                    `<div class="avatar-image" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                                                    <img src="${enseignant.photo_url}" alt="${enseignant.nom_complet}" style="width: 100%; height: 100%; object-fit: cover;">
                                                </div>` : 
                                    `<div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                    ${enseignant.nom_complet ? enseignant.nom_complet.charAt(0).toUpperCase() : 'E'}
                                                </div>`
                                }
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${enseignant.nom_complet}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${enseignant.matricule || 'N/A'}</span>
                                        ${hasCompteBadge}
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-phone me-1"></i>${enseignant.telephone || 'N/A'}
                                    </small>
                                    <small class="text-muted ms-2">
                                        <i class="feather-home me-1"></i>${enseignant.etablissement || 'N/A'}
                                    </small>
                                    <span class="badge bg-soft-${statutColor} text-${statutColor} ms-2">${statutLibelle}</span>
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
                const searchTerm = $(this).data('nom');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.enseignants.index') }}?search=' +
                    encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.enseignants.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.enseignants.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const typeContrat = $('#typeContratFilter').val();
                if (typeContrat) params.push('type_contrat=' + encodeURIComponent(typeContrat));

                const sexe = $('#sexeFilter').val();
                if (sexe) params.push('sexe=' + encodeURIComponent(sexe));

                const etablissement = $('#etablissementFilter').val();
                if (etablissement) params.push('etablissement_id=' + encodeURIComponent(etablissement));

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee_scolaire_id=' + encodeURIComponent(annee));

                const hasCompte = $('#hasCompteFilter').val();
                if (hasCompte) params.push('has_compte=' + encodeURIComponent(hasCompte));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.enseignants.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massArchiveBtn = $('#massArchiveBtn');
            const massReactivateBtn = $('#massReactivateBtn');
            const massEditBtn = $('#massEditBtn');
            const massCreateUserBtn = $('#massCreateUserBtn');
            const archiveCount = $('#archiveCount');
            const reactivateCount = $('#reactivateCount');
            const editCount = $('#editCount');
            const createUserCount = $('#createUserCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.enseignant-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let archives = 0;
                    let sansCompte = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        if (statut === 'actif') actifs++;
                        else if (statut === 'archive') archives++;

                        const hasCompte = $(this).data('has-compte') === 'true';
                        if (!hasCompte) sansCompte++;
                    });

                    selectedCountBadge.text(`${count} enseignant(s) sélectionné(s)`);

                    if (actifs > 0 && archives > 0) {
                        selectedStatsBadge.text(`${actifs} actif · ${archives} archivé`).show();
                        massArchiveBtn.hide();
                        massReactivateBtn.hide();
                        massEditBtn.hide();
                        massCreateUserBtn.hide();
                        massEditHint.html('Sélectionnez des enseignants du même statut');
                    } else {
                        selectedStatsBadge.hide();

                        if (actifs > 0) {
                            massArchiveBtn.show();
                            massReactivateBtn.hide();
                            archiveCount.text(actifs);
                            massEditBtn.show();
                            editCount.text(count);

                            if (sansCompte > 0) {
                                massCreateUserBtn.show();
                                createUserCount.text(sansCompte);
                                massEditHint.html('Archivage: ' + actifs + ' · Modification: ' + count +
                                    ' · Créer comptes: ' + sansCompte);
                            } else {
                                massCreateUserBtn.hide();
                                massEditHint.html('Archivage: ' + actifs + ' · Modification: ' + count);
                            }
                        } else if (archives > 0) {
                            massArchiveBtn.hide();
                            massReactivateBtn.show();
                            reactivateCount.text(archives);
                            massEditBtn.show();
                            editCount.text(count);
                            massCreateUserBtn.hide();
                            massEditHint.html('Réactivation: ' + archives + ' · Modification: ' + count);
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
                $('.enseignant-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.enseignant-checkbox', function() {
                const allChecked = $('.enseignant-checkbox:checked').length === $('.enseignant-checkbox')
                    .length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.enseignant-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ ARCHIVAGE INDIVIDUEL ============
            $(document).on('click', '.archive-enseignant', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const enseignantId = $(this).data('id');
                const enseignantName = $(this).data('nom');

                $('#archiveEnseignantName').text(enseignantName);
                $('#archiveEnseignantForm').attr('action', '/admin/enseignants/archiver/' + enseignantId);
                new bootstrap.Modal(document.getElementById('archiveEnseignantModal')).show();
            });

            // ============ RÉACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.reactivate-enseignant', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const enseignantId = $(this).data('id');
                const enseignantName = $(this).data('nom');

                $('#reactivateEnseignantName').text(enseignantName);
                $('#reactivateEnseignantForm').attr('action', '/admin/enseignants/reactiver/' +
                    enseignantId);
                new bootstrap.Modal(document.getElementById('reactivateEnseignantModal')).show();
            });

            // ============ CRÉATION DE COMPTE INDIVIDUEL ============
            $(document).on('click', '.create-user-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const enseignantId = $(this).data('id');
                const enseignantName = $(this).data('nom');

                $('#createUserName').text(enseignantName);
                $('#createUserForm').attr('action', '/admin/enseignants/' + enseignantId + '/create-user');
                new bootstrap.Modal(document.getElementById('createUserModal')).show();
            });

            // ============ RÉINITIALISATION MOT DE PASSE ============
            $(document).on('click', '.reset-password-btn', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const enseignantId = $(this).data('id');
                const enseignantName = $(this).data('nom');

                $('#resetPasswordName').text(enseignantName);

                // ✅ CORRECTION : Utiliser la bonne URL selon votre route
                $('#resetPasswordForm').attr('action', '/admin/enseignants/reset-password/' + enseignantId);

                new bootstrap.Modal(document.getElementById('resetPasswordModal')).show();
            });
            // ============ ARCHIVAGE DE MASSE ============
            massArchiveBtn.on('click', function() {
                const selectedIds = [];
                $('.enseignant-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massArchiveCount').text(selectedIds.length);
                $('#massArchiveIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massArchiveModal')).show();
            });

            // ============ RÉACTIVATION DE MASSE ============
            massReactivateBtn.on('click', function() {
                const selectedIds = [];
                $('.enseignant-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massReactivateCount').text(selectedIds.length);
                $('#massReactivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massReactivateModal')).show();
            });

            // ============ CRÉATION DE COMPTES EN MASSE ============
            massCreateUserBtn.on('click', function() {
                const sansCompteIds = [];

                $('.enseignant-checkbox:checked').each(function() {
                    const hasCompte = $(this).data('has-compte') === 'true';
                    if (!hasCompte) {
                        sansCompteIds.push($(this).val());
                    }
                });

                if (sansCompteIds.length === 0) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Information',
                        text: 'Tous les enseignants sélectionnés ont déjà un compte utilisateur.'
                    });
                    return;
                }

                $('#massCreateUserCount').text(sansCompteIds.length);
                $('#confirmMassCreateUser').data('ids', sansCompteIds);
                new bootstrap.Modal(document.getElementById('massCreateUserModal')).show();
            });

            $('#confirmMassCreateUser').on('click', function() {
                const ids = $(this).data('ids');

                Swal.fire({
                    title: 'Création en cours...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                let success = 0;
                let errors = 0;
                let promises = [];

                ids.forEach(function(id) {
                    promises.push(
                        $.ajax({
                            url: '/admin/enseignants/' + id + '/create-user',
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        }).then(function() {
                            success++;
                        }).catch(function() {
                            errors++;
                        })
                    );
                });

                Promise.all(promises).then(function() {
                    Swal.close();
                    bootstrap.Modal.getInstance(document.getElementById('massCreateUserModal'))
                        .hide();

                    Swal.fire({
                        icon: 'success',
                        title: 'Comptes créés',
                        html: `<strong>${success}</strong> compte(s) créé(s) avec succès.<br>
                               ${errors > 0 ? `<span class="text-warning">${errors} erreur(s)</span>` : ''}`,
                        confirmButtonColor: '#3454d1'
                    }).then(() => {
                        location.reload();
                    });
                });
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedIds = [];
                $('.enseignant-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un enseignant'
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

                window.location.href = '{{ route('admin.enseignants.edit.multiple') }}?ids=' + selectedIds
                    .join(',');
            });

            // ============ EXPORT CSV ============
            function exportToCSV() {
                const rows = [];

                // En-têtes
                rows.push([
                    'Matricule',
                    'Nom complet',
                    'Sexe',
                    'Téléphone',
                    'Email',
                    'Type contrat',
                    'Salaire base',
                    'Établissement',
                    'Statut',
                    'Compte utilisateur'
                ].join(','));

                // Données
                $('tbody tr').each(function() {
                    if ($(this).find('td').length > 1) {
                        const row = [];

                        const matricule = $(this).find('.badge.bg-primary').text().trim() || 'N/A';
                        row.push(`"${matricule}"`);

                        const nom = $(this).find('.fw-bold').first().text().trim() || 'N/A';
                        row.push(`"${nom}"`);

                        const sexeText = $(this).find(
                                'small.text-muted i.feather-user, small.text-muted i.feather-user-check')
                            .first().parent().text().trim();
                        const sexe = sexeText.includes('Masculin') ? 'M' : (sexeText.includes('Féminin') ?
                            'F' : 'N/A');
                        row.push(`"${sexe}"`);

                        const telephone = $(this).find('.feather-phone').first().parent().text().trim() ||
                            'N/A';
                        row.push(`"${telephone}"`);

                        const email = $(this).find('.feather-mail').first().parent().text().trim() || 'N/A';
                        row.push(`"${email}"`);

                        const contrat = $(this).find('.badge.bg-soft-info').text().trim() || 'N/A';
                        row.push(`"${contrat}"`);

                        const salaire = $(this).find('small.text-muted.mt-1').text().trim() || 'N/A';
                        row.push(`"${salaire}"`);

                        const etablissement = $(this).find('td:eq(6) .d-block').first().text().trim() ||
                            'N/A';
                        row.push(`"${etablissement}"`);

                        const statut = $(this).find('td:eq(8) .badge').text().trim() || 'N/A';
                        row.push(`"${statut}"`);

                        const compte = $(this).find('td:eq(7) .badge').text().trim() || 'N/A';
                        row.push(`"${compte}"`);

                        rows.push(row.join(','));
                    }
                });

                const csvContent = rows.join('\n');
                const blob = new Blob(["\uFEFF" + csvContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                const link = document.createElement('a');
                const url = URL.createObjectURL(blob);
                link.href = url;
                link.setAttribute('download', 'enseignants_' + new Date().toISOString().slice(0, 10) + '.csv');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            }

            $('#exportBtn, #exportMenuItem').on('click', function(e) {
                e.preventDefault();
                exportToCSV();
            });

            // ============ RACCOURCIS CLAVIER ============
            $(document).on('keydown', function(e) {
                if (e.ctrlKey && e.key === 'f') {
                    e.preventDefault();
                    $('#searchInput').focus();
                }

                if (e.key === 'Escape') {
                    $('.modal').modal('hide');
                }
            });
        });

        // ===== CHARGER LES DÉTAILS DE L'ENSEIGNANT DANS LE MODAL =====
        function loadEnseignantDetails(enseignantId) {
            const modal = new bootstrap.Modal(document.getElementById('enseignantDetailsModal'));
            const contentDiv = document.getElementById('enseignantDetailsContent');

            // Afficher le chargement
            contentDiv.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2 text-muted">Chargement des informations...</p>
        </div>
    `;

            modal.show();

            // ❌ SUPPRIMEZ CETTE LIGNE (plus de bouton modifier)
            // document.getElementById('editEnseignantBtn').href = '/admin/enseignants/edit-direct/' + enseignantId;

            // Requête AJAX pour récupérer les détails
            fetch('/admin/enseignants/details/' + enseignantId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        contentDiv.innerHTML = generateEnseignantDetailsHtml(data.enseignant);
                    } else {
                        contentDiv.innerHTML = `
                <div class="alert alert-danger m-3">
                    <i class="feather-alert-triangle me-2"></i>
                    Erreur: ${data.message || 'Impossible de charger les détails'}
                </div>
            `;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    contentDiv.innerHTML = `
            <div class="alert alert-danger m-3">
                <i class="feather-alert-triangle me-2"></i>
                Erreur lors du chargement des données
            </div>
        `;
                });
        }
        // ===== GÉNÉRER LE HTML DES DÉTAILS DE L'ENSEIGNANT =====
        function generateEnseignantDetailsHtml(enseignant) {
            // Déterminer la photo ou l'initiale
            const photoHtml = enseignant.photo_url ?
                `<img src="${enseignant.photo_url}" alt="${enseignant.nom_complet}" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">` :
                `<div class="avatar-text bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 32px;">
                    ${enseignant.nom_complet ? enseignant.nom_complet.charAt(0).toUpperCase() : 'E'}
                </div>`;

            // Couleur du statut
            const statutColors = {
                'actif': 'success',
                'conge': 'warning',
                'ancien': 'secondary',
                'archive': 'danger'
            };
            const statutColor = statutColors[enseignant.statut] || 'secondary';

            // Sexe
            const sexeText = enseignant.sexe === 'M' ? 'Masculin' : (enseignant.sexe === 'F' ? 'Féminin' : 'Non spécifié');

            // Mode de paiement
            const modePaiementMap = {
                'banque': 'Banque/Virement',
                'mobile_money': 'Mobile Money',
                'cash': 'Espèces/Cash'
            };
            const modePaiement = modePaiementMap[enseignant.mode_paiement] || enseignant.mode_paiement || 'Non spécifié';

            // Contenu du compte utilisateur
            const compteHtml = enseignant.utilisateur ? `
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Nom d'utilisateur</strong>
                            <code>${enseignant.utilisateur.username}</code>
                        </p>
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Email</strong>
                            ${enseignant.utilisateur.email || 'Non spécifié'}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Téléphone</strong>
                            ${enseignant.utilisateur.telephone || 'Non spécifié'}
                        </p>
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Date de création</strong>
                            ${enseignant.utilisateur.date_creation_formatee || 'Non spécifiée'}
                        </p>
                    </div>
                </div>
                <div class="alert alert-warning mt-3 mb-0">
                    <div class="d-flex align-items-center">
                        <i class="feather-alert-triangle me-3 fs-4"></i>
                        <div>
                            <strong>Mot de passe par défaut:</strong> 
                            <code class="ms-2">Password123!</code>
                            <p class="mb-0 mt-1 small">L'enseignant devra changer son mot de passe à la première connexion.</p>
                        </div>
                    </div>
                </div>
            ` : `
                <div class="text-center py-4">
                    <div class="avatar-text bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 64px; height: 64px; font-size: 24px;">
                        <i class="feather-user-x"></i>
                    </div>
                    <h5 class="mb-2">Aucun compte utilisateur</h5>
                    <p class="text-muted mb-3">Cet enseignant n'a pas encore de compte utilisateur.</p>
                </div>
            `;

            return `
                <div class="container-fluid">
                    <!-- En-tête -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="avatar-image-large me-3">
                                    ${photoHtml}
                                </div>
                                <div>
                                    <h4 class="mb-1">${enseignant.nom_complet || 'Non spécifié'}</h4>
                                    <p class="text-muted mb-0">
                                        <strong>Matricule:</strong> ${enseignant.matricule || 'N/A'}
                                    </p>
                                    <p class="text-muted mb-0">
                                        <strong>Spécialité:</strong> ${enseignant.specialite || 'Non spécifiée'}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-${statutColor} fs-6 p-2">
                                ${enseignant.statut === 'actif' ? 'Actif' : 
                                  (enseignant.statut === 'conge' ? 'En congé' : 
                                   (enseignant.statut === 'ancien' ? 'Ancien' : 
                                    (enseignant.statut === 'archive' ? 'Archivé' : enseignant.statut)))}
                            </span>
                        </div>
                    </div>

                    <!-- Onglets -->
                    <ul class="nav nav-tabs mb-3" id="detailsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-perso-tab" data-bs-toggle="tab" data-bs-target="#info-perso" type="button" role="tab">
                                <i class="feather-user me-2"></i>Informations personnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="info-pro-tab" data-bs-toggle="tab" data-bs-target="#info-pro" type="button" role="tab">
                                <i class="feather-briefcase me-2"></i>Informations professionnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="compte-tab" data-bs-toggle="tab" data-bs-target="#compte" type="button" role="tab">
                                <i class="feather-lock me-2"></i>Compte utilisateur
                            </button>
                        </li>
                    </ul>
                    
                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="detailsTabContent">
                        <!-- Onglet 1: Informations personnelles -->
                        <div class="tab-pane fade show active" id="info-perso" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-user me-2 text-primary"></i>État civil
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Sexe</strong>
                                                ${sexeText}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Date de naissance</strong>
                                                ${enseignant.date_naissance_formatee || 'Non spécifiée'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Lieu de naissance</strong>
                                                ${enseignant.lieu_naissance || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Nationalité</strong>
                                                ${enseignant.nationalite || 'Non spécifiée'}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-phone me-2 text-primary"></i>Coordonnées
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Téléphone</strong>
                                                ${enseignant.telephone || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Email</strong>
                                                ${enseignant.email || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Adresse</strong>
                                                ${enseignant.adresse || 'Non spécifiée'}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Contact d'urgence -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="bg-light p-3 rounded">
                                                <h6 class="mb-3">
                                                    <i class="feather-alert-circle me-2 text-danger"></i>Contact d'urgence
                                                </h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Nom:</strong> ${enseignant.contact_urgence_nom || 'Non spécifié'}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Téléphone:</strong> ${enseignant.contact_urgence_tel || 'Non spécifié'}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    ${enseignant.observations ? `
                                                <div class="row mt-3">
                                                    <div class="col-12">
                                                        <div class="alert alert-info mb-0">
                                                            <i class="feather-info me-2"></i>
                                                            <strong>Observations:</strong>
                                                            <p class="mb-0 mt-1">${enseignant.observations}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                ` : ''}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Onglet 2: Informations professionnelles -->
                        <div class="tab-pane fade" id="info-pro" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-book-open me-2 text-primary"></i>Formation
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Diplôme</strong>
                                                ${enseignant.diplome || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Spécialité</strong>
                                                ${enseignant.specialite || 'Non spécifiée'}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-briefcase me-2 text-primary"></i>Contrat
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Type de contrat</strong>
                                                ${enseignant.type_contrat || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Date d'embauche</strong>
                                                ${enseignant.date_embauche_formatee || 'Non spécifiée'}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Rémunération -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="bg-light p-3 rounded">
                                                <h6 class="mb-3">
                                                    <i class="feather-dollar-sign me-2 text-success"></i>Rémunération
                                                </h6>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Salaire de base:</strong> 
                                                            <span class="fw-bold text-success">${new Intl.NumberFormat('fr-CD').format(enseignant.salaire_base || 0)}</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Devise:</strong> 
                                                            <span>${enseignant.devise || 'FC'}</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Mode de paiement:</strong> 
                                                            <span>${modePaiement}</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Affectation -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <h6 class="mb-3">
                                                <i class="feather-home me-2 text-primary"></i>Affectation
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-2">
                                                        <strong class="text-muted">Établissement:</strong> 
                                                        <span>${enseignant.etablissement || 'Non spécifié'}</span>
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-2">
                                                        <strong class="text-muted">Année scolaire:</strong> 
                                                        <span>${enseignant.annee_scolaire || 'Non spécifiée'}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Onglet 3: Compte utilisateur -->
                        <div class="tab-pane fade" id="compte" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    ${compteHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
@endpush
