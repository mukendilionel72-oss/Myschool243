@extends('base')

@section('title')
    Liste des matières - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des matières</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Matières</li>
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
                                        <i class="feather-book fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $totalMatieres = $stats['total'] ?? $matieres->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalMatieres }}</h2>
                                        <span class="text-muted">Total matières</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalMatieres > 0 ? round($totalMatieres * 0.05, 0) : 0;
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
                                        <h2 class="fw-bold mb-0">{{ $stats['actives'] ?? 0 }}</h2>
                                        <span class="text-muted">Matières actives</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['actives'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ ($stats['total'] ?? 0) > 0 ? round(($stats['actives'] ?? 0) / ($stats['total'] ?? 1) * 100, 1) : 0 }}%
                                        du total
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ✅ CARTE MATIÈRES ARCHIVÉES -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['archives'] ?? 0 }}</h2>
                                        <span class="text-muted">Matières archivées</span>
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
                                        <h2 class="fw-bold mb-0">{{ $matieres->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $matieres->currentPage() }} / {{ $matieres->lastPage() }}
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
                        <a href="{{ route('admin.matieres.index') }}"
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
            <!-- FILTRES HORIZONTAUX -->
            <div class="d-flex gap-3 align-items-end flex-wrap">
                <!-- Recherche -->
                <div style="flex: 2; min-width: 250px;">
                    <label class="form-label fw-semibold">Recherche</label>
                    <div class="position-relative">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0">
                                <i class="feather-search text-muted"></i>
                            </span>
                            <input type="text" id="searchInput"
                                class="form-control border-start-0 ps-0"
                                placeholder="Code, nom, type..."
                                value="{{ request('search') ?? '' }}" autocomplete="off">
                            @if (request('search'))
                                <a href="{{ route('admin.matieres.index') }}"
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
                <div style="min-width: 150px;">
                    <label class="form-label fw-semibold">Statut</label>
                    <select id="statutFilter" class="form-select">
                        <option value="">Tous</option>
                        @foreach (App\Models\Matiere::STATUTS as $key => $libelle)
                            <option value="{{ $key }}"
                                {{ request('statut') == $key ? 'selected' : '' }}>
                                {{ $libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Type -->
                <div style="min-width: 150px;">
                    <label class="form-label fw-semibold">Type</label>
                    <select id="typeFilter" class="form-select">
                        <option value="">Tous</option>
                        @foreach (App\Models\Matiere::TYPES as $key => $libelle)
                            <option value="{{ $key }}"
                                {{ request('type') == $key ? 'selected' : '' }}>
                                {{ $libelle }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Niveau -->
                <div style="min-width: 150px;">
                    <label class="form-label fw-semibold">Niveau</label>
                    <select id="niveauFilter" class="form-select">
                        <option value="">Tous</option>
                        @foreach ($niveaux ?? [] as $niveau)
                            <option value="{{ $niveau->id }}"
                                {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                {{ $niveau->nom }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Année scolaire -->
                <div style="min-width: 150px;">
                    <label class="form-label fw-semibold">Année</label>
                    <select id="anneeFilter" class="form-select">
                        <option value="">Toutes</option>
                        @foreach ($academicYears ?? [] as $year)
                            <option value="{{ $year->id }}"
                                {{ request('annee_scolaire_id') == $year->id ? 'selected' : '' }}>
                                {{ $year->annee_scolaire ?? $year->annee }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Boutons -->
                <div class="d-flex gap-2">
                    <button id="applyFilters" class="btn btn-primary">
                        <i class="feather-filter me-2"></i>Filtrer
                    </button>
                    <a href="{{ route('admin.matieres.index') }}"
                        class="btn btn-soft-secondary text-dark">
                        <i class="feather-rotate-ccw me-2"></i>
                    </a>
                </div>
            </div>

            <!-- Filtres actifs -->
            @if (request('search') || request('statut') || request('type') || request('niveau_id') || request('annee_scolaire_id'))
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="fw-semibold me-2">Filtres actifs:</span>
                        
                        @if (request('search'))
                            <span class="badge bg-soft-primary text-primary p-2">
                                <i class="feather-search me-1"></i>
                                "{{ request('search') }}"
                                <a href="{{ route('admin.matieres.index', array_merge(request()->except(['search', 'page']))) }}"
                                    class="ms-2 text-primary">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        
                        @if (request('statut'))
                            <span class="badge bg-soft-info text-info p-2">
                                <i class="feather-tag me-1"></i>
                                {{ App\Models\Matiere::STATUTS[request('statut')] ?? request('statut') }}
                                <a href="{{ route('admin.matieres.index', array_merge(request()->except(['statut', 'page']))) }}"
                                    class="ms-2 text-info">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        
                        @if (request('type'))
                            <span class="badge bg-soft-success text-success p-2">
                                <i class="feather-tag me-1"></i>
                                {{ App\Models\Matiere::TYPES[request('type')] ?? request('type') }}
                                <a href="{{ route('admin.matieres.index', array_merge(request()->except(['type', 'page']))) }}"
                                    class="ms-2 text-success">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        
                        @if (request('niveau_id'))
                            <span class="badge bg-soft-warning text-warning p-2">
                                <i class="feather-layers me-1"></i>
                                {{ $niveaux->find(request('niveau_id'))->nom ?? request('niveau_id') }}
                                <a href="{{ route('admin.matieres.index', array_merge(request()->except(['niveau_id', 'page']))) }}"
                                    class="ms-2 text-warning">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                        
                        @if (request('annee_scolaire_id'))
                            <span class="badge bg-soft-dark text-dark p-2">
                                <i class="feather-calendar me-1"></i>
                                {{ $academicYears->find(request('annee_scolaire_id'))->annee_scolaire ?? $academicYears->find(request('annee_scolaire_id'))->annee ?? request('annee_scolaire_id') }}
                                <a href="{{ route('admin.matieres.index', array_merge(request()->except(['annee_scolaire_id', 'page']))) }}"
                                    class="ms-2 text-dark">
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

                    <!-- [ Tableau des matières ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-book me-2"></i>
                                    Liste des matières
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <!-- ✅ BOUTON HISTORIQUE - COMME ÉLÈVES -->
                                        <div data-bs-toggle="tooltip" title="Historique des matières">
                                            <a href="{{ route('admin.matieres.historique') }}"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-archive"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.matieres.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.matieres.export') }}" class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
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
                                           
                                            <a href="{{ route('admin.matieres.create.multiple') }}" class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                          
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.matieres.export') }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.matieres.index') }}"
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
                                                    <a href="{{ route('admin.matieres.index', array_merge(request()->query(), ['sort_by' => 'code', 'sort_dir' => $sortBy == 'code' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Code
                                                        @if ($sortBy == 'code')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.matieres.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Matière
                                                        @if ($sortBy == 'nom')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.matieres.index', array_merge(request()->query(), ['sort_by' => 'coefficient', 'sort_dir' => $sortBy == 'coefficient' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Coef.
                                                        @if ($sortBy == 'coefficient')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.matieres.index', array_merge(request()->query(), ['sort_by' => 'volume_horaire', 'sort_dir' => $sortBy == 'volume_horaire' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Vol. horaire
                                                        @if ($sortBy == 'volume_horaire')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Niveau</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Année scolaire</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($matieres as $matiere)
                                                <tr id="matiere-row-{{ $matiere->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input matiere-checkbox"
                                                                type="checkbox" value="{{ $matiere->id }}"
                                                                data-statut="{{ $matiere->statut }}"
                                                                data-code="{{ $matiere->code }}"
                                                                data-nom="{{ $matiere->nom }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $matiere->code ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">
                                                            {{ $matiere->nom ?? 'Sans nom' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        <span class="badge bg-soft-info text-info fs-12">
                                                            {{ number_format($matiere->coefficient ?? 1, 2, ',', ' ') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($matiere->volume_horaire_semaine)
                                                            <span class="fw-semibold">{{ $matiere->volume_horaire_semaine }}h</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($matiere->type)
                                                            @php
                                                                $typeColor = $matiere->type_color ?? 'secondary';
                                                            @endphp
                                                            <span class="badge bg-soft-{{ $typeColor }} text-{{ $typeColor }}">
                                                                {{ $matiere->type_libelle }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">Non spécifié</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($matiere->niveau)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                {{ $matiere->niveau->nom }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">Tous niveaux</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($matiere->etablissement)
                                                            <span class="d-block">{{ $matiere->etablissement->nom ?? 'N/A' }}</span>
                                                            @if ($matiere->etablissement->sigle)
                                                                <span class="fs-12 d-block fw-normal text-muted">
                                                                    ({{ $matiere->etablissement->sigle }})
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($matiere->annees_scolaire)
                                                            <span class="fw-normal">{{ $matiere->annees_scolaire->annee ?? ($matiere->annees_scolaire->code ?? 'N/A') }}</span>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $matiere->statut_couleur }} text-{{ $matiere->statut_couleur }}">
                                                            {{ $matiere->statut_libelle }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                @if ($matiere->statut === 'actif')
                                                                    <a href="{{ route('admin.matieres.edit', $matiere->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="feather-edit me-2"></i>Modifier
                                                                    </a>
                                                                    
                                                                    <div class="dropdown-divider"></div>
                                                                    
                                                                    <!-- ✅ BOUTON ARCHIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning archive-matiere"
                                                                        data-id="{{ $matiere->id }}"
                                                                        data-nom="{{ $matiere->nom }}">
                                                                        <i class="feather-archive me-2"></i>Archiver
                                                                    </button>
                                                                @elseif ($matiere->statut === 'archive')
                                                                    <!-- ✅ BOUTON RÉACTIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-success reactivate-matiere"
                                                                        data-id="{{ $matiere->id }}"
                                                                        data-nom="{{ $matiere->nom }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Réactiver
                                                                    </button>
                                                                @else
                                                                    <span class="dropdown-item text-muted">Aucune action</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-book fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune matière trouvée</p>
                                                            <p class="fs-13 mb-3">Aucune matière ne correspond à vos critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.matieres.create') }}"
                                                                    class="btn btn-primary btn-sm mt-2">
                                                                    <i class="feather-plus me-1"></i>Créer une matière
                                                                </a>
                                                                <a href="{{ route('admin.matieres.create.multiple') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Création multiple
                                                                </a>
                                                                <a href="{{ route('admin.matieres.historique') }}"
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
                            @if ($matieres->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $matieres->firstItem() }} à {{ $matieres->lastItem() }} sur {{ $matieres->total() }} matières
                                        </div>
                                        <div>
                                            {{ $matieres->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des matières ] end -->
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
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 matière(s) sélectionnée(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 active · 0 archivée</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- ✅ BOUTON ARCHIVAGE DE MASSE -->
                    <button type="button" id="massArchiveBtn" class="btn btn-warning flex-fill" style="display: none;">
                        <i class="feather-archive me-2"></i>Archiver (<span id="archiveCount">0</span>)
                    </button>
                    
                    <!-- ✅ BOUTON RÉACTIVATION DE MASSE -->
                    <button type="button" id="massReactivateBtn" class="btn btn-success flex-fill" style="display: none;">
                        <i class="feather-refresh-cw me-2"></i>Réactiver (<span id="reactivateCount">0</span>)
                    </button>

                    <!-- 🔵 BOUTON MODIFICATION MULTIPLE -->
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
                        <span id="massEditHint">Sélectionnez des matières pour les modifier en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ MODAL CONFIRMATION ARCHIVAGE INDIVIDUEL -->
    <div class="modal fade" id="archiveMatiereModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver la matière <strong id="archiveMatiereName"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>La matière sera désactivée mais toutes ses données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="archiveMatiereForm" method="POST">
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

    <!-- ✅ MODAL CONFIRMATION RÉACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="reactivateMatiereModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver la matière <strong id="reactivateMatiereName"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>La matière sera à nouveau active dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactivateMatiereForm" method="POST">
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

    <!-- ✅ MODAL CONFIRMATION ARCHIVAGE MULTIPLE -->
    <div class="modal fade" id="massArchiveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver <strong id="massArchiveCount">0</strong> matière(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les matières seront désactivées mais toutes leurs données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massArchiveForm" method="POST" action="{{ route('admin.matieres.mass.archive') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="matiere_ids" id="massArchiveIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Archiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- ✅ MODAL CONFIRMATION RÉACTIVATION MULTIPLE -->
    <div class="modal fade" id="massReactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactivateCount">0</strong> matière(s) ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les matières seront à nouveau actives dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactivateForm" method="POST" action="{{ route('admin.matieres.mass.reactivate') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="matiere_ids" id="massReactivateIds">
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
                        url: '{{ route('admin.matieres.search') }}',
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
                results.forEach(function(matiere) {
                    const statutBadgeClass = `badge bg-soft-${matiere.statut_couleur} text-${matiere.statut_couleur} ms-2`;
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${matiere.id}" 
                           data-nom="${matiere.nom}"
                           data-code="${matiere.code}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${matiere.nom ? matiere.nom.charAt(0).toUpperCase() : 'M'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${matiere.nom}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${matiere.code || 'N/A'}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-bar-chart-2 me-1"></i>Coef: ${matiere.coefficient || '1'}
                                    </small>
                                    <small class="text-muted ms-2">
                                        <i class="feather-layers me-1"></i>${matiere.niveau || 'Tous niveaux'}
                                    </small>
                                    <span class="${statutBadgeClass}">${matiere.statut_libelle}</span>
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
                window.location.href = '{{ route('admin.matieres.index') }}?search=' + encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.matieres.index') }}?search=' + encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.matieres.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const type = $('#typeFilter').val();
                if (type) params.push('type=' + encodeURIComponent(type));

                const niveau = $('#niveauFilter').val();
                if (niveau) params.push('niveau_id=' + encodeURIComponent(niveau));

                const etablissement = $('#etablissementFilter').val();
                if (etablissement) params.push('etablissement_id=' + encodeURIComponent(etablissement));

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee_scolaire_id=' + encodeURIComponent(annee));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.matieres.index') }}';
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
            const archiveCount = $('#archiveCount');
            const reactivateCount = $('#reactivateCount');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.matiere-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actives = 0;
                    let archives = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        if (statut === 'actif') actives++;
                        else if (statut === 'archive') archives++;
                    });

                    selectedCountBadge.text(`${count} matière(s) sélectionnée(s)`);

                    if (actives > 0 && archives > 0) {
                        selectedStatsBadge.text(`${actives} active · ${archives} archivée`).show();
                        massArchiveBtn.hide();
                        massReactivateBtn.hide();
                        massEditBtn.hide();
                        massEditHint.html('Sélectionnez des matières du même type');
                    } else {
                        selectedStatsBadge.hide();

                        if (actives > 0) {
                            massArchiveBtn.show();
                            massReactivateBtn.hide();
                            archiveCount.text(actives);
                            massEditBtn.show();
                            editCount.text(count);
                            massEditHint.html('Archivage: ' + actives + ' matière(s) · Modification: ' + count + ' matière(s)');
                        } else if (archives > 0) {
                            massArchiveBtn.hide();
                            massReactivateBtn.show();
                            reactivateCount.text(archives);
                            massEditBtn.show();
                            editCount.text(count);
                            massEditHint.html('Réactivation: ' + archives + ' matière(s) · Modification: ' + count + ' matière(s)');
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
                $('.matiere-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.matiere-checkbox', function() {
                const allChecked = $('.matiere-checkbox:checked').length === $('.matiere-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.matiere-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ ✅ ARCHIVAGE INDIVIDUEL ============
            $(document).on('click', '.archive-matiere', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const matiereId = $(this).data('id');
                const matiereName = $(this).data('nom');

                $('#archiveMatiereName').text(matiereName);
                $('#archiveMatiereForm').attr('action', '/admin/matieres/archiver/' + matiereId);
                new bootstrap.Modal(document.getElementById('archiveMatiereModal')).show();
            });

            // ============ ✅ RÉACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.reactivate-matiere', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const matiereId = $(this).data('id');
                const matiereName = $(this).data('nom');

                $('#reactivateMatiereName').text(matiereName);
                $('#reactivateMatiereForm').attr('action', '/admin/matieres/reactiver/' + matiereId);
                new bootstrap.Modal(document.getElementById('reactivateMatiereModal')).show();
            });

            // ============ ✅ ARCHIVAGE DE MASSE ============
            massArchiveBtn.on('click', function() {
                const selectedIds = [];
                $('.matiere-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massArchiveCount').text(selectedIds.length);
                $('#massArchiveIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massArchiveModal')).show();
            });

            // ============ ✅ RÉACTIVATION DE MASSE ============
            massReactivateBtn.on('click', function() {
                const selectedIds = [];
                $('.matiere-checkbox:checked').each(function() {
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
    $('.matiere-checkbox:checked').each(function() {
        selectedIds.push($(this).val());
    });

    if (selectedIds.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Attention',
            text: 'Veuillez sélectionner au moins une matière'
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

    // ✅ CORRECTION - Utilisation de la route nommée
    window.location.href = '{{ route('admin.matieres.edit.multiple') }}?ids=' + selectedIds.join(',');
});
        });
    </script>
@endpush