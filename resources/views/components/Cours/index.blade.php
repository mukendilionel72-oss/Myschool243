@extends('base')

@section('title')
    Liste des cours - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des cours</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Cours</li>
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
                                            $totalCours = $stats['total'] ?? $cours->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalCours }}</h2>
                                        <span class="text-muted">Total cours</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalCours > 0 ? round($totalCours * 0.05, 0) : 0;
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
                                        <span class="text-muted">Cours actifs</span>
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

                    <!-- ✅ CARTE COURS AUJOURD'HUI -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['aujourd_hui'] ?? 0 }}</h2>
                                        <span class="text-muted">Aujourd'hui</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-calendar me-1"></i>
                                        {{ \Carbon\Carbon::now()->locale('fr')->isoFormat('dddd D MMMM') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ CARTE HEURES TOTALES -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-hourglass fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total_heures_semaine'] ?? 0 }}h</h2>
                                        <span class="text-muted">Heures/semaine</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $cours->currentPage() }} / {{ $cours->lastPage() }}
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
                                            <a href="{{ route('admin.cours.index') }}"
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
                                <!-- FILTRES HORIZONTAUX SUR UNE SEULE LIGNE -->
                                <div class="d-flex gap-3 align-items-end flex-wrap">
                                    <!-- Recherche (plus large) -->
                                    <div style="flex: 2; min-width: 250px;">
                                        <label class="form-label fw-semibold">Recherche</label>
                                        <div class="position-relative">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Classe, matière, enseignant..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.cours.index') }}"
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

                                    <!-- Statut -->
                                    <div style="min-width: 120px;">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select id="statutFilter" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="actif" {{ request('statut') == 'actif' ? 'selected' : '' }}>
                                                Actif</option>
                                            <option value="suspendu"
                                                {{ request('statut') == 'suspendu' ? 'selected' : '' }}>Suspendu</option>
                                            <option value="archive"
                                                {{ request('archive') == 'archive' ? 'selected' : '' }}>Archive</option>
                                        </select>
                                    </div>

                                    <!-- Jour -->
                                    <div style="min-width: 120px;">
                                        <label class="form-label fw-semibold">Jour</label>
                                        <select id="jourFilter" class="form-select">
                                            <option value="">Tous</option>
                                            @foreach ($joursSemaine ?? [] as $jour)
                                                <option value="{{ $jour }}"
                                                    {{ request('jour_semaine') == $jour ? 'selected' : '' }}>
                                                    {{ ucfirst($jour) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>


                                    <!-- Année -->
                                    <div style="min-width: 120px;">
                                        <label class="form-label fw-semibold">Année</label>
                                        <select id="anneeFilter" class="form-select">
                                            <option value="">Toutes</option>
                                            @foreach ($academicYears ?? [] as $year)
                                                <option value="{{ $year->id }}"
                                                    {{ request('annee_scolaire_id') == $year->id ? 'selected' : '' }}>
                                                    {{ $year->annee ?? $year->code }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="d-flex gap-2">
                                        <button id="applyFilters" class="btn btn-primary">
                                            <i class="feather-filter me-2"></i>OK
                                        </button>
                                        <a href="{{ route('admin.cours.index') }}"
                                            class="btn btn-soft-secondary text-dark">
                                            <i class="feather-rotate-ccw me-2"></i>
                                        </a>
                                    </div>
                                </div>

                                <!-- Filtres actifs (inchangé) -->
                                @if (request('search') ||
                                        request('statut') ||
                                        request('jour_semaine') ||
                                        request('classe_id') ||
                                        request('matiere_id') ||
                                        request('enseignant_id') ||
                                        request('annee_scolaire_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    "{{ request('search') }}"
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ ucfirst(request('statut')) }}
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('jour_semaine'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    {{ ucfirst(request('jour_semaine')) }}
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->except(['jour_semaine', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('classe_id') && isset($classes))
                                                @php
                                                    $classe = $classes->firstWhere('id', request('classe_id'));
                                                    $classeComplet = $classe->nom ?? '';
                                                    if ($classe && $classe->option) {
                                                        $classeComplet .= ' - ' . $classe->option->nom_option;
                                                    }
                                                    if ($classe && $classe->section) {
                                                        $classeComplet .=
                                                            ' (' .
                                                            ($classe->section->nom_section ?? $classe->section->nom) .
                                                            ')';
                                                    }
                                                @endphp
                                                @if ($classe)
                                                    <span class="badge bg-soft-warning text-warning p-2">
                                                        <i class="feather-users me-1"></i>
                                                        {{ $classeComplet }}
                                                        <a href="{{ route('admin.cours.index', array_merge(request()->except(['classe_id', 'page']))) }}"
                                                            class="ms-2 text-warning">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif
                                            @if (request('matiere_id') && isset($matieres))
                                                @php $matiere = $matieres->firstWhere('id', request('matiere_id')); @endphp
                                                @if ($matiere)
                                                    <span class="badge bg-soft-secondary text-secondary p-2">
                                                        <i class="feather-book me-1"></i>
                                                        {{ $matiere->nom }}
                                                        <a href="{{ route('admin.cours.index', array_merge(request()->except(['matiere_id', 'page']))) }}"
                                                            class="ms-2 text-secondary">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif
                                            @if (request('enseignant_id') && isset($enseignants))
                                                @php $enseignant = $enseignants->firstWhere('id', request('enseignant_id')); @endphp
                                                @if ($enseignant)
                                                    <span class="badge bg-soft-dark text-dark p-2">
                                                        <i class="feather-user me-1"></i>
                                                        {{ $enseignant->nom_complet }}
                                                        <a href="{{ route('admin.cours.index', array_merge(request()->except(['enseignant_id', 'page']))) }}"
                                                            class="ms-2 text-dark">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif
                                            @if (request('annee_scolaire_id') && isset($academicYears))
                                                @php $year = $academicYears->firstWhere('id', request('annee_scolaire_id')); @endphp
                                                @if ($year)
                                                    <span class="badge bg-soft-primary text-primary p-2">
                                                        <i class="feather-calendar me-1"></i>
                                                        {{ $year->annee ?? $year->code }}
                                                        <a href="{{ route('admin.cours.index', array_merge(request()->except(['annee_scolaire_id', 'page']))) }}"
                                                            class="ms-2 text-primary">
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

                    <!-- [ Tableau des cours ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-calendar me-2"></i>
                                    Liste des cours
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <!-- BOUTON HISTORIQUE -->
                                        <div data-bs-toggle="tooltip" title="Historique des cours">
                                            <a href="{{ route('admin.cours.historique') }}"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-archive"></i>
                                            </a>
                                        </div>
                                        <!-- BOUTON CALENDRIER -->
                                        <div data-bs-toggle="tooltip" title="Vue calendrier">
                                            <a href="javascript:void(0);" onclick="loadCalendrier(0)"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-grid"></i>
                                            </a>
                                        </div>
                                        <!-- BOUTON CRÉATION MULTIPLE -->
                                        <div data-bs-toggle="tooltip" title="Attribution multiple">
                                            <a href="{{ route('admin.cours.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-primary">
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

                                            <a href="{{ route('admin.cours.create.multiple') }}" class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Attribution multiple
                                            </a>
                                            <a href="javascript:void(0);" onclick="loadCalendrier(0)"
                                                class="dropdown-item">
                                                <i class="feather-grid me-2"></i>Vue calendrier
                                            </a>
                                            <div class="dropdown-divider"></div>

                                            <div class="dropdown-divider"></div>


                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.cours.index') }}"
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
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->query(), ['sort_by' => 'classe', 'sort_dir' => $sortBy == 'classe' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center text-center">
                                                        Classe 
                                                        @if ($sortBy == 'classe')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->query(), ['sort_by' => 'matiere', 'sort_dir' => $sortBy == 'matiere' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Matière
                                                        @if ($sortBy == 'matiere')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->query(), ['sort_by' => 'enseignant', 'sort_dir' => $sortBy == 'enseignant' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Enseignant
                                                        @if ($sortBy == 'enseignant')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->query(), ['sort_by' => 'jour_semaine', 'sort_dir' => $sortBy == 'jour_semaine' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Jour
                                                        @if ($sortBy == 'jour_semaine')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.cours.index', array_merge(request()->query(), ['sort_by' => 'heure_debut', 'sort_dir' => $sortBy == 'heure_debut' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Horaire
                                                        @if ($sortBy == 'heure_debut')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Salle</th>
                                                <th scope="col">Année scolaire</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($cours as $cour)
                                                <tr id="cour-row-{{ $cour->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input cour-checkbox" type="checkbox"
                                                                value="{{ $cour->id }}"
                                                                data-enseignant-id="{{ $cour->enseignant_id }}"
                                                                data-statut="{{ $cour->statut }}"
                                                                data-classe="{{ $cour->class->nom ?? '' }}"
                                                                data-matiere="{{ $cour->matiere->nom ?? '' }}">
                                                        </div>
                                                    </td>

                                                    <td>
                                                        @php
                                                            $classeComplet = $cour->class->nom ?? 'N/A';

                                                            if ($cour->class && $cour->class->option) {
                                                                $classeComplet .=
                                                                    ' - ' . $cour->class->option->nom_option;
                                                            }

                                                            if ($cour->class && $cour->class->section) {
                                                                $classeComplet .=
                                                                    ' (' .
                                                                    ($cour->class->section->nom_section ??
                                                                        $cour->class->section->nom) .
                                                                    ')';
                                                            }
                                                        @endphp
                                                        <span class="badge bg-primary">{{ $classeComplet }}</span>
                                                    </td>

                                                    <td>
                                                        <span
                                                            class="fw-semibold">{{ $cour->matiere->nom ?? 'N/A' }}</span>
                                                        <small class="text-muted d-block">Coef:
                                                            {{ $cour->matiere->coefficient ?? '1' }}</small>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div
                                                                class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                                {{ $cour->enseignant ? substr($cour->enseignant->nom_complet, 0, 1) : '?' }}
                                                            </div>
                                                            <div>
                                                                <span
                                                                    class="d-block fw-semibold">{{ $cour->enseignant->nom_complet ?? 'Non assigné' }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-info text-info">
                                                            {{ ucfirst($cour->jour_semaine) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">
                                                            {{ $cour->heure_debut ? \Carbon\Carbon::parse($cour->heure_debut)->format('H:i') : '??' }}
                                                            -
                                                            {{ $cour->heure_fin ? \Carbon\Carbon::parse($cour->heure_fin)->format('H:i') : '??' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($cour->class && $cour->class->salle)
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i
                                                                    class="feather-map-pin me-1"></i>{{ $cour->class->salle }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($cour->anneesScolaire)
                                                            <span
                                                                class="fw-normal">{{ $cour->anneesScolaire->annee ?? ($cour->anneesScolaire->code ?? 'N/A') }}</span>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statutColors = [
                                                                'actif' => 'success',
                                                                'suspendu' => 'warning',
                                                                'termine' => 'secondary',
                                                                'archive' => 'dark',
                                                            ];
                                                            $statutColor = $statutColors[$cour->statut] ?? 'secondary';
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                            {{ ucfirst($cour->statut) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                @if ($cour->statut === 'actif')
                                                                    <a href="{{ route('admin.cours.edit', $cour->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="feather-edit me-2"></i>Modifier
                                                                    </a>


                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- BOUTON ANNULER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning annuler-cour"
                                                                        data-id="{{ $cour->id }}"
                                                                        data-nom="{{ $cour->class->nom ?? '' }} - {{ $cour->matiere->nom ?? '' }}">
                                                                        <i class="feather-x-circle me-2"></i>Annuler
                                                                    </button>

                                                                    <!-- BOUTON REMPLAÇANT -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-info assigner-remplacant"
                                                                        data-id="{{ $cour->id }}"
                                                                        data-nom="{{ $cour->class->nom ?? '' }} - {{ $cour->matiere->nom ?? '' }}">
                                                                        <i class="feather-user-plus me-2"></i>Remplaçant
                                                                    </button>

                                                                    <div class="dropdown-divider"></div>

                                                                    <!-- BOUTON ARCHIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning archive-cour"
                                                                        data-id="{{ $cour->id }}"
                                                                        data-nom="{{ $cour->class->nom ?? '' }} - {{ $cour->matiere->nom ?? '' }}">
                                                                        <i class="feather-archive me-2"></i>Archiver
                                                                    </button>
                                                                @elseif ($cour->statut === 'archive')
                                                                    <!-- BOUTON RÉACTIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-success reactivate-cour"
                                                                        data-id="{{ $cour->id }}"
                                                                        data-nom="{{ $cour->class->nom ?? '' }} - {{ $cour->matiere->nom ?? '' }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Réactiver
                                                                    </button>
                                                                @else
                                                                    <span class="dropdown-item text-muted">Aucune
                                                                        action</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun cours trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun cours ne correspond à vos critères
                                                                de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">

                                                                <a href="{{ route('admin.cours.create.multiple') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Attribution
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
                            @if ($cours->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $cours->firstItem() }} à {{ $cours->lastItem() }} sur
                                            {{ $cours->total() }} cours
                                        </div>
                                        <div>
                                            {{ $cours->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des cours ] end -->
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
            style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 cours sélectionné(s)</span>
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

                    <!-- BOUTON EMPLOI DU TEMPS DE MASSE -->
                    <button type="button" id="massEmploiBtn" class="btn btn-info flex-fill" style="display: none;">
                        <i class="feather-calendar me-2"></i>Emploi du temps
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des cours pour les modifier en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION ARCHIVAGE INDIVIDUEL -->
    <div class="modal fade" id="archiveCourModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver le cours <strong id="archiveCourName"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le cours sera désactivé mais toutes ses données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="archiveCourForm" method="POST">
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
    <div class="modal fade" id="reactivateCourModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver le cours <strong id="reactivateCourName"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le cours sera à nouveau actif dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactivateCourForm" method="POST">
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

    <!-- MODAL CONFIRMATION ANNULATION -->
    <div class="modal fade" id="annulerCourModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'annulation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir annuler le cours <strong id="annulerCourName"></strong> ?</p>
                    <div class="mb-3 mt-3">
                        <label for="motifAnnulation" class="form-label">Motif de l'annulation <span
                                class="text-danger">*</span></label>
                        <textarea class="form-control" id="motifAnnulation" rows="3"
                            placeholder="Veuillez saisir le motif de l'annulation..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="annulerCourForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="motif_annulation" id="motifAnnulationInput">
                        <input type="hidden" name="date_annulation" value="{{ date('Y-m-d') }}">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-x-circle me-2"></i>Confirmer l'annulation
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
                    <p>Êtes-vous sûr de vouloir archiver <strong id="massArchiveCount">0</strong> cours ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les cours seront désactivés mais toutes leurs données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massArchiveForm" method="POST" action="{{ route('admin.cours.mass.archive') }}">
                        @csrf
                        <input type="hidden" name="cour_ids" id="massArchiveIds">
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
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactivateCount">0</strong> cours ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les cours seront à nouveau actifs dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactivateForm" method="POST" action="{{ route('admin.cours.mass.reactivate') }}">
                        @csrf
                        <input type="hidden" name="cour_ids" id="massReactivateIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-refresh-cw me-2"></i>Réactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ASSIGNATION REMPLAÇANT -->
    <div class="modal fade" id="assignerRemplacantModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-info">Assigner un remplaçant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Assigner un remplaçant pour le cours <strong id="remplacantCourName"></strong></p>
                    <div class="mb-3 mt-3">
                        <label for="remplacantId" class="form-label">Remplaçant <span
                                class="text-danger">*</span></label>
                        <select class="form-select" id="remplacantId" required>
                            <option value="">Sélectionnez un remplaçant</option>
                            @foreach ($enseignants ?? [] as $enseignant)
                                <option value="{{ $enseignant->id }}">{{ $enseignant->nom_complet }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="dateRemplacement" class="form-label">Date du remplacement</label>
                        <input type="date" class="form-control" id="dateRemplacement" value="{{ date('Y-m-d') }}">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="assignerRemplacantForm" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="remplacant_id" id="remplacantIdInput">
                        <input type="hidden" name="date_remplacement" id="dateRemplacementInput">
                        <button type="submit" class="btn btn-info">
                            <i class="feather-user-plus me-2"></i>Assigner
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL EMPLOI DU TEMPS -->
    <div class="modal fade" id="emploiDuTempsModal" tabindex="-1" aria-labelledby="emploiDuTempsModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="emploiDuTempsModalLabel">
                        <i class="feather-calendar me-2 text-primary"></i>
                        Emploi du temps
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="emploiDuTempsContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement de l'emploi du temps...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-2"></i>Fermer
                    </button>

                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CALENDRIER -->
    <div class="modal fade" id="calendrierModal" tabindex="-1" aria-labelledby="calendrierModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="calendrierModalLabel">
                        <i class="feather-grid me-2 text-success"></i>
                        Calendrier des cours
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="calendrierContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement du calendrier...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <div class="btn-group me-auto">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="changerSemaine(-1)">
                            <i class="feather-chevron-left"></i> Semaine précédente
                        </button>
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="changerSemaine(1)">
                            Semaine suivante <i class="feather-chevron-right"></i>
                        </button>
                    </div>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-2"></i>Fermer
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

        .avatar-text.avatar-sm {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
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

        /* Styles pour le modal d'emploi du temps */
        .modal-xl {
            max-width: 90%;
        }

        .table-emploi th {
            background-color: #f8f9fa;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .table-emploi td,
        .table-emploi th {
            vertical-align: middle;
            padding: 0.75rem;
        }

        .cours-cell {
            background-color: rgba(52, 84, 209, 0.05);
            border-left: 3px solid #3454d1;
        }

        /* Styles pour le calendrier */
        .calendrier-grid {
            display: grid;
            grid-template-columns: 100px repeat(6, 1fr);
            gap: 1px;
            background-color: #dee2e6;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
        }

        .calendrier-header {
            background-color: #f8f9fa;
            padding: 1rem;
            text-align: center;
            font-weight: 600;
            border-bottom: 2px solid #dee2e6;
        }

        .calendrier-cell {
            background-color: white;
            padding: 0.5rem;
            min-height: 80px;
            border-right: 1px solid #dee2e6;
            border-bottom: 1px solid #dee2e6;
        }

        .calendrier-cell:last-child {
            border-right: none;
        }

        .calendrier-cell:hover {
            background-color: #f8f9fc;
        }

        .calendrier-cours {
            background-color: rgba(52, 84, 209, 0.1);
            border-left: 3px solid #3454d1;
            border-radius: 4px;
            padding: 0.25rem;
            margin-bottom: 0.25rem;
            font-size: 0.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .calendrier-cours:hover {
            background-color: rgba(52, 84, 209, 0.2);
            transform: translateX(2px);
        }

        .calendrier-filtres {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .calendrier-filtre {
            min-width: 200px;
        }

        .calendrier-legende {
            display: flex;
            gap: 2rem;
            margin-top: 1rem;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 8px;
        }

        .legende-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
        }

        .legende-couleur {
            width: 20px;
            height: 20px;
            border-radius: 4px;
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
                        url: '{{ route('admin.cours.search') }}',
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
                results.forEach(function(cour) {
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${cour.id}" 
                           data-text="${cour.text}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${cour.classe ? cour.classe.charAt(0).toUpperCase() : 'C'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${cour.classe} - ${cour.matiere}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${cour.heure_debut || ''}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-user me-1"></i>${cour.enseignant}
                                    </small>
                                    <small class="text-muted ms-2">
                                        <i class="feather-map-pin me-1"></i>${cour.salle || 'N/A'}
                                    </small>
                                    <span class="badge bg-soft-${cour.statut_couleur || 'secondary'} text-${cour.statut_couleur || 'secondary'} ms-2">${cour.statut_libelle || cour.statut}</span>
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
                const searchTerm = $(this).data('text');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.cours.index') }}?search=' + encodeURIComponent(
                    searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.cours.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.cours.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const jour = $('#jourFilter').val();
                if (jour) params.push('jour_semaine=' + encodeURIComponent(jour));

                const classe = $('#classeFilter').val();
                if (classe) params.push('classe_id=' + encodeURIComponent(classe));

                const matiere = $('#matiereFilter').val();
                if (matiere) params.push('matiere_id=' + encodeURIComponent(matiere));

                const enseignant = $('#enseignantFilter').val();
                if (enseignant) params.push('enseignant_id=' + encodeURIComponent(enseignant));

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee_scolaire_id=' + encodeURIComponent(annee));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.cours.index') }}';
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
            const massEmploiBtn = $('#massEmploiBtn');
            const archiveCount = $('#archiveCount');
            const reactivateCount = $('#reactivateCount');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.cour-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let archives = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        if (statut === 'actif') actifs++;
                        else if (statut === 'archive') archives++;
                    });

                    selectedCountBadge.text(`${count} cours sélectionné(s)`);

                    if (actifs > 0 && archives > 0) {
                        selectedStatsBadge.text(`${actifs} actif · ${archives} archivé`).show();
                        massArchiveBtn.hide();
                        massReactivateBtn.hide();
                        massEditBtn.hide();
                        massEmploiBtn.hide();
                        massEditHint.html('Sélectionnez des cours du même type');
                    } else {
                        selectedStatsBadge.hide();

                        if (actifs > 0) {
                            massArchiveBtn.show();
                            massReactivateBtn.hide();
                            archiveCount.text(actifs);
                            massEditBtn.show();
                            editCount.text(count);
                            massEmploiBtn.show();
                            massEditHint.html('Archivage: ' + actifs + ' cours · Modification: ' + count +
                                ' cours');
                        } else if (archives > 0) {
                            massArchiveBtn.hide();
                            massReactivateBtn.show();
                            reactivateCount.text(archives);
                            massEditBtn.show();
                            editCount.text(count);
                            massEmploiBtn.hide();
                            massEditHint.html('Réactivation: ' + archives + ' cours · Modification: ' + count +
                                ' cours');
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
                $('.cour-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.cour-checkbox', function() {
                const allChecked = $('.cour-checkbox:checked').length === $('.cour-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.cour-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ ARCHIVAGE INDIVIDUEL ============
            $(document).on('click', '.archive-cour', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const courId = $(this).data('id');
                const courName = $(this).data('nom');

                $('#archiveCourName').text(courName);
                $('#archiveCourForm').attr('action', '/admin/cours/archiver/' + courId);
                new bootstrap.Modal(document.getElementById('archiveCourModal')).show();
            });

            // ============ RÉACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.reactivate-cour', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const courId = $(this).data('id');
                const courName = $(this).data('nom');

                $('#reactivateCourName').text(courName);
                $('#reactivateCourForm').attr('action', '/admin/cours/reactiver/' + courId);
                new bootstrap.Modal(document.getElementById('reactivateCourModal')).show();
            });

            // ============ ANNULATION ============
            $(document).on('click', '.annuler-cour', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const courId = $(this).data('id');
                const courName = $(this).data('nom');

                $('#annulerCourName').text(courName);
                $('#annulerCourForm').attr('action', '/admin/cours/annuler/' + courId);
                new bootstrap.Modal(document.getElementById('annulerCourModal')).show();
            });

            $('#motifAnnulation').on('input', function() {
                $('#motifAnnulationInput').val($(this).val());
            });

            // ============ ASSIGNATION REMPLAÇANT ============
            $(document).on('click', '.assigner-remplacant', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const courId = $(this).data('id');
                const courName = $(this).data('nom');

                $('#remplacantCourName').text(courName);
                $('#assignerRemplacantForm').attr('action', '/admin/cours/assigner-remplacant/' + courId);
                new bootstrap.Modal(document.getElementById('assignerRemplacantModal')).show();
            });

            $('#remplacantId').on('change', function() {
                $('#remplacantIdInput').val($(this).val());
            });

            $('#dateRemplacement').on('change', function() {
                $('#dateRemplacementInput').val($(this).val());
            });

            // ============ ARCHIVAGE DE MASSE ============
            massArchiveBtn.on('click', function() {
                const selectedIds = [];
                $('.cour-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massArchiveCount').text(selectedIds.length);
                $('#massArchiveIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massArchiveModal')).show();
            });

            // ============ RÉACTIVATION DE MASSE ============
            massReactivateBtn.on('click', function() {
                const selectedIds = [];
                $('.cour-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massReactivateCount').text(selectedIds.length);
                $('#massReactivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massReactivateModal')).show();
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedIds = [];
                $('.cour-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un cours'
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

                window.location.href = '{{ route('admin.cours.edit.multiple') }}?ids=' + selectedIds.join(
                    ',');
            });

            // ============ EMPLOI DU TEMPS DE MASSE ============
            massEmploiBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const selectedCheckboxes = $('.cour-checkbox:checked');

                if (selectedCheckboxes.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un cours'
                    });
                    return;
                }

                // Récupérer les IDs des enseignants uniques
                const enseignantsIds = new Set();
                selectedCheckboxes.each(function() {
                    const enseignantId = $(this).data('enseignant-id');
                    if (enseignantId) {
                        enseignantsIds.add(enseignantId);
                    }
                });

                // ✅ CAS 1: Tous les cours sont du même enseignant
                if (enseignantsIds.size === 1) {
                    const enseignantId = Array.from(enseignantsIds)[0];

                    Swal.fire({
                        title: 'Emploi du temps',
                        text: 'Afficher l\'emploi du temps de cet enseignant ?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Oui',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            loadEmploiDuTemps(enseignantId);
                        }
                    });
                }
                // ✅ CAS 2: Plusieurs enseignants
                else if (enseignantsIds.size > 1) {
                    Swal.fire({
                        title: 'Plusieurs enseignants',
                        text: 'Les cours sélectionnés ont des enseignants différents. Voulez-vous voir le calendrier général ?',
                        icon: 'info',
                        showCancelButton: true,
                        confirmButtonText: 'Voir le calendrier',
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            loadCalendrier(0);
                        }
                    });
                }
                // ✅ CAS 3: Aucun enseignant trouvé
                else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Impossible de déterminer l\'enseignant'
                    });
                }
            });
        });

        // Variables globales pour le calendrier
        let semaineOffset = 0;
        let calendrierFiltres = {
            classe_id: '',
            enseignant_id: '',
            salle: ''
        };

        // Fonction pour charger l'emploi du temps dans le modal
        function loadEmploiDuTemps(enseignantId) {
            const modal = new bootstrap.Modal(document.getElementById('emploiDuTempsModal'));
            const content = $('#emploiDuTempsContent');

            // Afficher le chargement
            content.html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement de l'emploi du temps...</p>
                </div>
            `);

            modal.show();

            // Requête AJAX pour récupérer l'emploi du temps
            $.ajax({
                url: '{{ route('admin.cours.emploi.enseignant', ':id') }}'.replace(':id', enseignantId),
                method: 'GET',
                data: {
                    ajax: true
                },
                success: function(response) {
                    console.log('Réponse AJAX:', response);
                    if (response.success) {
                        content.html(response.html);
                    } else {
                        content.html(`
                            <div class="alert alert-danger m-3">
                                <i class="feather-alert-triangle me-2"></i>
                                Erreur lors du chargement de l'emploi du temps
                            </div>
                        `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    content.html(`
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors du chargement de l'emploi du temps
                        </div>
                    `);
                }
            });
        }
        // Fonction pour charger le calendrier
        function loadCalendrier(offset = 0) {
            const modal = new bootstrap.Modal(document.getElementById('calendrierModal'));
            const content = $('#calendrierContent');

            content.html(`
        <div class="text-center py-5">
            <div class="spinner-border text-success" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2 text-muted">Chargement du calendrier...</p>
        </div>
    `);

            modal.show();

            // Construire les paramètres
            const params = new URLSearchParams({
                offset: offset,
                ajax: 1
            });

            $.ajax({
                url: '{{ route('admin.cours.calendrier') }}?' + params.toString(),
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        content.html(response.html);
                        semaineOffset = offset;

                        // Réinitialiser les tooltips
                        $('[data-bs-toggle="tooltip"]').tooltip();
                    } else {
                        content.html(`
                    <div class="alert alert-danger m-3">
                        <i class="feather-alert-triangle me-2"></i>
                        Erreur lors du chargement du calendrier
                    </div>
                `);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Erreur AJAX:', error);
                    content.html(`
                <div class="alert alert-danger m-3">
                    <i class="feather-alert-triangle me-2"></i>
                    Erreur lors du chargement du calendrier
                </div>
            `);
                }
            });
        }
        // Fonction pour changer de semaine
        function changerSemaine(direction) {
            semaineOffset += direction;
            loadCalendrier(semaineOffset);
        }
    </script>
@endpush
