@extends('base')

@section('title')
    Liste des types d'évaluation - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des types d'évaluation</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Types d'évaluation</li>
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
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $totalTypes = $stats['total'] ?? $typesEvaluation->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalTypes }}</h2>
                                        <span class="text-muted">Total types</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalTypes > 0 ? round($totalTypes * 0.05, 0) : 0;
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
                                        <span class="text-muted">Types actifs</span>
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

                    <!-- CARTE TYPES INACTIFS -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['inactifs'] ?? 0 }}</h2>
                                        <span class="text-muted">Types inactifs</span>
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
                                        <h2 class="fw-bold mb-0">{{ $typesEvaluation->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $typesEvaluation->currentPage() }} / {{ $typesEvaluation->lastPage() }}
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
                                            <a href="{{ route('admin.types-evaluation.index') }}"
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
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher un type d'évaluation</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0" placeholder="Code, nom..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.types-evaluation.index') }}"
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
                                    <div class="col-lg-8">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-nowrap overflow-auto pb-2">
                                            <!-- FILTRE STATUT -->
                                            <select id="activeFilter" class="form-select"
                                                style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Statut</option>
                                                <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>
                                                    Actif</option>
                                                <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>
                                                    Inactif</option>
                                            </select>

                                            <!-- FILTRE TJ -->
                                            <select id="estTjFilter" class="form-select"
                                                style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">TJ</option>
                                                <option value="1" {{ request('est_tj') == '1' ? 'selected' : '' }}>
                                                    Oui</option>
                                                <option value="0" {{ request('est_tj') == '0' ? 'selected' : '' }}>
                                                    Non</option>
                                            </select>

                                            <!-- FILTRE EXAMEN -->
                                            <select id="estExamenFilter" class="form-select"
                                                style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Examen</option>
                                                <option value="1"
                                                    {{ request('est_examen') == '1' ? 'selected' : '' }}>Oui</option>
                                                <option value="0"
                                                    {{ request('est_examen') == '0' ? 'selected' : '' }}>Non</option>
                                            </select>

                                            <!-- FILTRE ÉPREUVE NATIONALE -->
                                            <select id="estEpreuveNationaleFilter" class="form-select"
                                                style="min-width: 110px; width: auto; flex: 1 1 0;">
                                                <option value="">Épreuve nat.</option>
                                                <option value="1"
                                                    {{ request('est_epreuve_nationale') == '1' ? 'selected' : '' }}>Oui
                                                </option>
                                                <option value="0"
                                                    {{ request('est_epreuve_nationale') == '0' ? 'selected' : '' }}>Non
                                                </option>
                                            </select>

                                            <!-- BOUTONS -->
                                            <button id="applyFilters" class="btn btn-primary"
                                                style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-filter me-1"></i>OK
                                            </button>
                                            <a href="{{ route('admin.types-evaluation.index') }}"
                                                class="btn btn-soft-secondary text-dark"
                                                style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-rotate-ccw me-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') ||
                                        request('active') !== null ||
                                        request('est_tj') !== null ||
                                        request('est_examen') !== null ||
                                        request('est_epreuve_nationale') !== null)
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('active') !== null)
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut: {{ request('active') == '1' ? 'Actif' : 'Inactif' }}
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->except(['active', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('est_tj') !== null)
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-clock me-1"></i>
                                                    TJ: {{ request('est_tj') == '1' ? 'Oui' : 'Non' }}
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->except(['est_tj', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('est_examen') !== null)
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-award me-1"></i>
                                                    Examen: {{ request('est_examen') == '1' ? 'Oui' : 'Non' }}
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->except(['est_examen', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('est_epreuve_nationale') !== null)
                                                <span class="badge bg-soft-danger text-danger p-2">
                                                    <i class="feather-globe me-1"></i>
                                                    Épreuve nat.:
                                                    {{ request('est_epreuve_nationale') == '1' ? 'Oui' : 'Non' }}
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->except(['est_epreuve_nationale', 'page']))) }}"
                                                        class="ms-2 text-danger">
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

                    <!-- [ Tableau des types d'évaluation ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-check-circle me-2"></i>
                                    Liste des types d'évaluation
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                       
                                        <!-- BOUTON CRÉATION MULTIPLE -->
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.types-evaluation.create.multiple') }}"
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
                                            <a href="{{ route('admin.types-evaluation.create.multiple') }}"
                                                class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                        
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.types-evaluation.index') }}"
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
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->query(), ['sort_by_type' => 'code', 'sort_dir_type' => $sortByType == 'code' && $sortDirType == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Code
                                                        @if ($sortByType == 'code')
                                                            <i
                                                                class="feather-chevron-{{ $sortDirType == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->query(), ['sort_by_type' => 'nom', 'sort_dir_type' => $sortByType == 'nom' && $sortDirType == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Nom
                                                        @if ($sortByType == 'nom')
                                                            <i
                                                                class="feather-chevron-{{ $sortDirType == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Description</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->query(), ['sort_by_type' => 'valeur_sur_defaut', 'sort_dir_type' => $sortByType == 'valeur_sur_defaut' && $sortDirType == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Note sur
                                                        @if ($sortByType == 'valeur_sur_defaut')
                                                            <i
                                                                class="feather-chevron-{{ $sortDirType == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.types-evaluation.index', array_merge(request()->query(), ['sort_by_type' => 'coefficient_defaut', 'sort_dir_type' => $sortByType == 'coefficient_defaut' && $sortDirType == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Coef.
                                                        @if ($sortByType == 'coefficient_defaut')
                                                            <i
                                                                class="feather-chevron-{{ $sortDirType == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Catégorie</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($typesEvaluation as $type)
                                                @php
                                                    // Déterminer la catégorie
                                                    if ($type->est_tj) {
                                                        $categorie = 'TJ';
                                                        $categorieColor = 'info';
                                                        $categorieIcon = 'feather-clock';
                                                    } elseif ($type->est_examen) {
                                                        $categorie = 'Examen';
                                                        $categorieColor = 'success';
                                                        $categorieIcon = 'feather-award';
                                                    } elseif ($type->est_epreuve_nationale) {
                                                        $categorie = 'Épreuve nationale';
                                                        $categorieColor = 'danger';
                                                        $categorieIcon = 'feather-globe';
                                                    } else {
                                                        $categorie = 'Autre';
                                                        $categorieColor = 'secondary';
                                                        $categorieIcon = 'feather-check-circle';
                                                    }
                                                @endphp
                                                <tr id="type-row-{{ $type->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input type-checkbox" type="checkbox"
                                                                value="{{ $type->id }}"
                                                                data-active="{{ $type->active ? 'true' : 'false' }}"
                                                                data-code="{{ $type->code }}"
                                                                data-nom="{{ $type->nom }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $type->code }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">{{ $type->nom }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="text-muted">{{ Str::limit($type->description ?? 'Aucune description', 30) }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-info text-info">{{ number_format($type->valeur_sur_defaut, 0) }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-secondary text-secondary">{{ number_format($type->coefficient_defaut, 1) }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $categorieColor }} text-{{ $categorieColor }}">
                                                            <i class="{{ $categorieIcon }} me-1"></i>
                                                            {{ $categorie }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($type->active)
                                                            <span class="badge bg-soft-success text-success">
                                                                <i class="feather-check-circle me-1"></i>Actif
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-x-circle me-1"></i>Inactif
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <!-- VOIR DÉTAILS - UNIQUEMENT CE BOUTON -->
                                                                <button type="button" class="dropdown-item"
                                                                    onclick="loadTypeDetails({{ $type->id }})">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-check-circle fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun type d'évaluation trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun type d'évaluation ne correspond à
                                                                vos critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.types-evaluation.create.multiple') }}"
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
                            @if ($typesEvaluation->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $typesEvaluation->firstItem() }} à
                                            {{ $typesEvaluation->lastItem() }}
                                            sur {{ $typesEvaluation->total() }} types d'évaluation
                                        </div>
                                        <div>
                                            {{ $typesEvaluation->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des types d'évaluation ] end -->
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
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 type(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 actif · 0
                            inactif</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- BOUTON SUPPRESSION DE MASSE -->
                    <button type="button" id="massDeleteBtn" class="btn btn-danger flex-fill" style="display: none;">
                        <i class="feather-trash-2 me-2"></i>Supprimer (<span id="deleteCount">0</span>)
                    </button>

                    <!-- BOUTON DÉSACTIVATION DE MASSE -->
                    <button type="button" id="massDesactiverBtn" class="btn btn-warning flex-fill"
                        style="display: none;">
                        <i class="feather-pause-circle me-2"></i>Désactiver (<span id="desactiverCount">0</span>)
                    </button>

                    <!-- BOUTON RÉACTIVATION DE MASSE -->
                    <button type="button" id="massReactiverBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-play-circle me-2"></i>Réactiver (<span id="reactiverCount">0</span>)
                    </button>

                    <!-- BOUTON MODIFICATION MULTIPLE -->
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
                        <span id="massEditHint">Sélectionnez des types pour les actions en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION SUPPRESSION INDIVIDUELLE -->
    <div class="modal fade" id="deleteTypeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer le type <strong id="deleteTypeName"></strong> ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible. Toutes les données associées seront définitivement
                            supprimées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deleteTypeForm" method="POST">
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

    <!-- MODAL CONFIRMATION DÉSACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="desactiverTypeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer la désactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver le type <strong id="desactiverTypeName"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le type sera désactivé mais toutes ses données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="desactiverTypeForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-pause-circle me-2"></i>Désactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION RÉACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="reactiverTypeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver le type <strong id="reactiverTypeName"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Le type sera à nouveau actif dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactiverTypeForm" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">
                            <i class="feather-play-circle me-2"></i>Réactiver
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
                    <p>Êtes-vous sûr de vouloir supprimer <strong id="massDeleteCount">0</strong> type(s) ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible. Toutes les données associées seront définitivement
                            supprimées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeleteForm" method="POST" action="{{ route('admin.types-evaluation.mass-delete') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="type_ids" id="massDeleteIds">
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer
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
                    <p>Êtes-vous sûr de vouloir désactiver <strong id="massDesactiverCount">0</strong> type(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les types seront désactivés mais toutes leurs données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDesactiverForm" method="POST"
                        action="{{ route('admin.types-evaluation.mass-desactiver') }}">
                        @csrf
                        <input type="hidden" name="type_ids" id="massDesactiverIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-pause-circle me-2"></i>Désactiver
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
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactiverCount">0</strong> type(s) ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les types seront à nouveau actifs dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactiverForm" method="POST"
                        action="{{ route('admin.types-evaluation.mass-reactiver') }}">
                        @csrf
                        <input type="hidden" name="type_ids" id="massReactiverIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-play-circle me-2"></i>Réactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DÉTAILS TYPE -->
    <div class="modal fade" id="typeDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-check-circle me-2"></i>Détails du type d'évaluation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="typeDetailsContent">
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

    <!-- FORMULAIRE CACHÉ POUR CRÉATION TYPES PAR DÉFAUT -->
    <form id="createDefaultForm" action="{{ route('admin.types-evaluation.create-default') }}" method="POST"
        style="display: none;">
        @csrf
    </form>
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

        .dropdown-menu button.dropdown-item.text-danger:hover {
            background-color: #dc3545 !important;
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
                        url: '{{ route('admin.types-evaluation.search') }}',
                        method: 'GET',
                        data: {
                            q: term
                        },
                        dataType: 'json',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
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
                if (!results || results.length === 0) {
                    autocompleteResults.html(`
                        <div class="list-group-item text-center text-muted">
                            <i class="feather-search me-2"></i>Aucun résultat trouvé
                        </div>
                    `).show();
                    return;
                }

                let html = '';
                results.forEach(function(type) {
                    // Déterminer la catégorie
                    let categorie = 'Autre';
                    let categorieColor = 'secondary';
                    let categorieIcon = 'feather-check-circle';

                    if (type.est_tj) {
                        categorie = 'TJ';
                        categorieColor = 'info';
                        categorieIcon = 'feather-clock';
                    } else if (type.est_examen) {
                        categorie = 'Examen';
                        categorieColor = 'success';
                        categorieIcon = 'feather-award';
                    } else if (type.est_epreuve_nationale) {
                        categorie = 'Épreuve nationale';
                        categorieColor = 'danger';
                        categorieIcon = 'feather-globe';
                    }

                    const activeBadge = type.active ?
                        '<span class="badge bg-soft-success text-success ms-2"><i class="feather-check-circle"></i></span>' :
                        '<span class="badge bg-soft-secondary text-secondary ms-2"><i class="feather-x-circle"></i></span>';

                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${type.id}" 
                           data-code="${type.code || ''}"
                           data-nom="${type.nom || ''}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-${categorieColor} text-${categorieColor} rounded-circle">
                                    <i class="${categorieIcon}"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${type.nom || 'Sans nom'}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${type.code || 'N/A'}</span>
                                        ${activeBadge}
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1 flex-wrap gap-2">
                                    <small class="text-muted">
                                        <i class="feather-maximize me-1"></i>Note sur: ${type.valeur_sur_defaut || '10'}
                                    </small>
                                    <small class="text-muted">
                                        <i class="feather-sliders me-1"></i>Coef: ${type.coefficient_defaut || '1'}
                                    </small>
                                    <span class="badge bg-soft-${categorieColor} text-${categorieColor}">${categorie}</span>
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
                const searchTerm = $(this).data('nom') || $(this).data('code');
                if (searchTerm) {
                    searchInput.val(searchTerm);
                    autocompleteResults.hide();
                    window.location.href = '{{ route('admin.types-evaluation.index') }}?search=' +
                        encodeURIComponent(searchTerm);
                }
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.types-evaluation.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.types-evaluation.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const active = $('#activeFilter').val();
                if (active !== '') params.push('active=' + encodeURIComponent(active));

                const estTj = $('#estTjFilter').val();
                if (estTj !== '') params.push('est_tj=' + encodeURIComponent(estTj));

                const estExamen = $('#estExamenFilter').val();
                if (estExamen !== '') params.push('est_examen=' + encodeURIComponent(estExamen));

                const estEpreuveNationale = $('#estEpreuveNationaleFilter').val();
                if (estEpreuveNationale !== '') params.push('est_epreuve_nationale=' + encodeURIComponent(
                    estEpreuveNationale));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.types-evaluation.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massDeleteBtn = $('#massDeleteBtn');
            const massDesactiverBtn = $('#massDesactiverBtn');
            const massReactiverBtn = $('#massReactiverBtn');
            const massEditBtn = $('#massEditBtn');
            const deleteCount = $('#deleteCount');
            const desactiverCount = $('#desactiverCount');
            const reactiverCount = $('#reactiverCount');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massEditHint = $('#massEditHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.type-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let inactifs = 0;

                    checkedCheckboxes.each(function() {
                        const active = $(this).data('active') === 'true';
                        if (active) actifs++;
                        else inactifs++;
                    });

                    selectedCountBadge.text(`${count} type(s) sélectionné(s)`);

                    // Afficher tous les boutons avec les comptes appropriés
                    massDeleteBtn.show();
                    deleteCount.text(count);

                    massEditBtn.show();
                    editCount.text(count);

                    if (actifs > 0 && inactifs > 0) {
                        // Mélange d'actifs et d'inactifs - les deux actions possibles
                        selectedStatsBadge.text(`${actifs} actif · ${inactifs} inactif`).show();
                        massDesactiverBtn.show();
                        massDesactiverCount.text(actifs);
                        massReactiverBtn.show();
                        reactiverCount.text(inactifs);
                        massEditHint.html('Supprimer: ' + count + ' · Désactiver: ' + actifs + ' · Réactiver: ' +
                            inactifs + ' · Modifier: ' + count);
                    } else if (actifs > 0) {
                        // Uniquement des actifs
                        selectedStatsBadge.hide();
                        massDesactiverBtn.show();
                        desactiverCount.text(actifs);
                        massReactiverBtn.hide();
                        massEditHint.html('Supprimer: ' + count + ' · Désactiver: ' + actifs + ' · Modifier: ' +
                            count);
                    } else if (inactifs > 0) {
                        // Uniquement des inactifs
                        selectedStatsBadge.hide();
                        massDesactiverBtn.hide();
                        massReactiverBtn.show();
                        reactiverCount.text(inactifs);
                        massEditHint.html('Supprimer: ' + count + ' · Réactiver: ' + inactifs + ' · Modifier: ' +
                            count);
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
                $('.type-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.type-checkbox', function() {
                const allChecked = $('.type-checkbox:checked').length === $('.type-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.type-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ SUPPRESSION DE MASSE ============
            massDeleteBtn.on('click', function() {
                const selectedIds = [];
                $('.type-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDeleteCount').text(selectedIds.length);
                $('#massDeleteIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDeleteModal')).show();
            });

            // ============ DÉSACTIVATION DE MASSE ============
            massDesactiverBtn.on('click', function() {
                const selectedIds = [];
                $('.type-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDesactiverCount').text(selectedIds.length);
                $('#massDesactiverIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDesactiverModal')).show();
            });

            // ============ RÉACTIVATION DE MASSE ============
            massReactiverBtn.on('click', function() {
                const selectedIds = [];
                $('.type-checkbox:checked').each(function() {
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
                $('.type-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un type'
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

                // ✅ CORRECTION : Utiliser edit-multiple au lieu de show
                window.location.href = '/admin/types-evaluation/edit-multiple?ids=' + selectedIds.join(',');
            });
            // ============ EXPORT CSV ============
            window.exportToCSV = function() {
                const rows = [];

                // En-têtes
                rows.push([
                    'Code',
                    'Nom',
                    'Description',
                    'Note sur',
                    'Coefficient',
                    'Catégorie',
                    'Statut'
                ].join(','));

                // Données
                $('tbody tr').each(function() {
                    if ($(this).find('td').length > 1) {
                        const row = [];

                        const code = $(this).find('.badge.bg-primary').text().trim() || 'N/A';
                        row.push(`"${code}"`);

                        const nom = $(this).find('.fw-bold').first().text().trim() || 'N/A';
                        row.push(`"${nom}"`);

                        const description = $(this).find('td:eq(3) .text-muted').text().trim() || 'N/A';
                        row.push(`"${description}"`);

                        const noteSur = $(this).find('td:eq(4) .badge').text().trim() || '20';
                        row.push(`"${noteSur}"`);

                        const coeff = $(this).find('td:eq(5) .badge').text().trim() || '1';
                        row.push(`"${coeff}"`);

                        const categorie = $(this).find('td:eq(6) .badge').text().trim() || 'Autre';
                        row.push(`"${categorie}"`);

                        const statut = $(this).find('td:eq(7) .badge').text().trim() || 'N/A';
                        row.push(`"${statut}"`);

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
                link.setAttribute('download', 'types_evaluation_' + new Date().toISOString().slice(0, 10) +
                    '.csv');
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            };
        });

        // ===== CRÉER LES TYPES PAR DÉFAUT =====
        function createDefaultTypes() {
            Swal.fire({
                title: 'Confirmation',
                text: 'Voulez-vous créer les types d\'évaluation par défaut ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Oui, créer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#3454d1'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('createDefaultForm').submit();
                }
            });
        }

        // ===== CHARGER LES DÉTAILS DU TYPE =====
        function loadTypeDetails(typeId) {
            const modal = new bootstrap.Modal(document.getElementById('typeDetailsModal'));
            const contentDiv = document.getElementById('typeDetailsContent');

            contentDiv.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
            <p class="mt-2 text-muted">Chargement des informations...</p>
        </div>
    `;

            modal.show();

            // ✅ CORRECTION : 'types-evaluation' au lieu de 'type-evaluations'
            fetch('/admin/types-evaluation/' + typeId + '/details', {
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
                    if (data.success) {
                        contentDiv.innerHTML = generateTypeDetailsHtml(data.type);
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
                Erreur lors du chargement des données: ${error.message}
            </div>
        `;
                });
        }
        // ===== GÉNÉRER LE HTML DES DÉTAILS =====
        function generateTypeDetailsHtml(type) {
            // Déterminer la catégorie
            let categorie = 'Autre';
            let categorieColor = 'secondary';
            let categorieIcon = 'feather-check-circle';

            if (type.est_tj) {
                categorie = 'TJ';
                categorieColor = 'info';
                categorieIcon = 'feather-clock';
            } else if (type.est_examen) {
                categorie = 'Examen';
                categorieColor = 'success';
                categorieIcon = 'feather-award';
            } else if (type.est_epreuve_nationale) {
                categorie = 'Épreuve nationale';
                categorieColor = 'danger';
                categorieIcon = 'feather-globe';
            }

            const activeBadge = type.active ?
                '<span class="badge bg-success">Actif</span>' :
                '<span class="badge bg-secondary">Inactif</span>';

            const totalEvaluations = type.total_evaluations || 0;
            const derniereUtilisation = type.derniere_utilisation || 'Jamais';

            return `
                <div class="container-fluid">
                    <!-- En-tête -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="mb-1">${type.nom || 'Non spécifié'}</h4>
                                    <p class="text-muted mb-0">
                                        <strong>Code:</strong> ${type.code || 'N/A'}
                                    </p>
                                    <p class="text-muted mb-0">
                                        <strong>Catégorie:</strong> ${categorie}
                                    </p>
                                </div>
                                <div class="text-end">
                                    ${activeBadge}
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
                                        <div class="col-md-4 border-end">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Note sur</strong>
                                                <span class="fs-4 fw-bold text-primary">${type.valeur_sur_defaut}</span>
                                                <small class="text-muted">points</small>
                                            </p>
                                        </div>
                                        <div class="col-md-4 border-end">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Coefficient</strong>
                                                <span class="fs-4 fw-bold text-success">${type.coefficient_defaut}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Ordre d'affichage</strong>
                                                <span class="fs-4 fw-bold text-info">${type.ordre_affichage || 0}</span>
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
                                    <p class="mb-0">${type.description || 'Aucune description disponible.'}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques d'utilisation -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="mb-3">
                                        <i class="feather-bar-chart-2 me-2 text-primary"></i>Statistiques d'utilisation
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong class="text-muted">Total évaluations:</strong> 
                                                <span class="fw-bold">${totalEvaluations}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong class="text-muted">Dernière utilisation:</strong> 
                                                <span class="fw-bold">${derniereUtilisation}</span>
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
