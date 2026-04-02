@extends('base')

@section('title')
    Liste des établissements - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des établissements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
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
                                        <i class="feather-home fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $totalEtablissements = $stats['total'] ?? $etablissements->total();
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $totalEtablissements }}</h2>
                                        <span class="text-muted">Total établissements</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    @php
                                        $croissance = $totalEtablissements > 0 ? round($totalEtablissements * 0.05, 0) : 0;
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
                                        <span class="text-muted">Établissements actifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['actifs'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ ($stats['total'] ?? 0) > 0 ? round(($stats['actifs'] ?? 0) / ($stats['total'] ?? 1) * 100, 1) : 0 }}%
                                        du total
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- CARTE ÉTABLISSEMENTS INACTIFS -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['inactifs'] ?? 0 }}</h2>
                                        <span class="text-muted">Établissements inactifs</span>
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

                    <!-- CARTE TYPES D'ÉTABLISSEMENTS -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-pie-chart fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ count($stats['par_type'] ?? []) }}</h2>
                                        <span class="text-muted">Types d'établissements</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @foreach(($stats['par_type'] ?? []) as $type => $count)
                                        <span class="badge bg-soft-info text-info me-1">
                                            {{ ucfirst($type) }}: {{ $count }}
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
                                            <a href="{{ route('admin.etablissements.index') }}"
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
                                            <label class="form-label fw-semibold">Rechercher un établissement</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, sigle, commune..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.etablissements.index') }}"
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
                                            <!-- FILTRE ACTIF/INACTIF -->
                                            <select id="actifFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les statuts</option>
                                                <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>Actifs</option>
                                                <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>Inactifs</option>
                                            </select>

                                            <select id="typeFilter" class="form-select text-bg"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les types</option>
                                                <option value="etatique" {{ request('type') == 'etatique' ? 'selected' : '' }}>Étatique</option>
                                                <option value="conventionne" {{ request('type') == 'conventionne' ? 'selected' : '' }}>Conventionné</option>
                                                <option value="prive" {{ request('type') == 'prive' ? 'selected' : '' }}>Privé</option>
                                                <option value="confessionnel" {{ request('type') == 'confessionnel' ? 'selected' : '' }}>Confessionnel</option>
                                            </select>

                                        

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('admin.etablissements.index') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request()->has('active') || request('type') || request('commune') || request('devise_base_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request()->has('active'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut: {{ request('active') == '1' ? 'Actif' : 'Inactif' }}
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->except(['active', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('type'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Type: {{ ucfirst(request('type')) }}
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->except(['type', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('commune'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-map-pin me-1"></i>
                                                    Commune: {{ request('commune') }}
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->except(['commune', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('devise_base_id'))
                                                <span class="badge bg-soft-secondary text-secondary p-2">
                                                    <i class="feather-dollar-sign me-1"></i>
                                                    Devise: {{ $devises->find(request('devise_base_id'))->code ?? request('devise_base_id') }}
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->except(['devise_base_id', 'page']))) }}"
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

                    <!-- [ Tableau des établissements ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-home me-2"></i>
                                    Liste des établissements
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                       
                                        <!-- BOUTON CRÉATION MULTIPLE -->
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.etablissements.create-multiple') }}"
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
                                            <a href="{{ route('admin.etablissements.create-multiple') }}" class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                           
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.etablissements.index') }}"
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
                                                <th scope="col">Logo</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Nom
                                                        @if ($sortBy == 'nom')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->query(), ['sort_by' => 'type', 'sort_dir' => $sortBy == 'type' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Type
                                                        @if ($sortBy == 'type')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Adresse</th>
                                                <th scope="col">Commune</th>
                                                <th scope="col">Devise</th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.etablissements.index', array_merge(request()->query(), ['sort_by' => 'active', 'sort_dir' => $sortBy == 'active' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if ($sortBy == 'active')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($etablissements as $etablissement)
                                                @php
                                                    $typeColors = [
                                                        'etatique' => 'primary',
                                                        'conventionne' => 'info',
                                                        'prive' => 'warning',
                                                        'confessionnel' => 'success',
                                                    ];
                                                    $color = $typeColors[$etablissement->type] ?? 'secondary';
                                                @endphp
                                                <tr id="etablissement-row-{{ $etablissement->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input etablissement-checkbox"
                                                                type="checkbox" value="{{ $etablissement->id }}"
                                                                data-actif="{{ $etablissement->active ? '1' : '0' }}"
                                                                data-nom="{{ $etablissement->nom }}">
                                                        </div>
                                                    </td>
                                                    <td>
    @if ($etablissement->logo_url)
        @php
            // Utiliser l'accesseur pour avoir le chemin propre
            $logoPath = $etablissement->logo_url;
            $fullPath = storage_path('app/public/' . $logoPath);
            $fileExists = file_exists($fullPath);
        @endphp
        
        @if($fileExists)
            <div class="avatar-image" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                <img src="{{ Storage::url($logoPath) }}" 
                     alt="{{ $etablissement->nom ?? '' }}"
                     style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        @else
            <div class="avatar-text avatar-sm bg-soft-danger text-danger rounded-circle d-flex align-items-center justify-content-center"
                 style="width: 40px; height: 40px;" title="Fichier manquant">
                <i class="feather-alert-triangle"></i>
            </div>
        @endif
    @else
        <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center"
             style="width: 40px; height: 40px;">
            {{ $etablissement->nom ? substr($etablissement->nom, 0, 1) : 'E' }}
        </div>
    @endif
</td>
                                                    <td>
                                                        <span class="fw-bold d-block">{{ $etablissement->nom ?? 'N/A' }}</span>
                                                        @if ($etablissement->sigle)
                                                            <span class="fs-12 d-block fw-normal text-muted">
                                                                ({{ $etablissement->sigle }})
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $color }} text-{{ $color }}">
                                                            {{ ucfirst($etablissement->type) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $etablissement->adresse ?? 'N/A' }}
                                                    </td>
                                                    <td>
                                                        {{ $etablissement->commune ?? 'N/A' }}
                                                    </td>
                                                    <td>
                                                        @if ($etablissement->devise_base)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                {{ $etablissement->devise_base->code ?? 'FC' }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">FC</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($etablissement->active)
                                                            <span class="badge bg-soft-success text-success">Actif</span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">Inactif</span>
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
                                                                    onclick="loadEtablissementDetails({{ $etablissement->id }})">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </button>

                                                                @if ($etablissement->active)
                                                                    <!-- DÉSACTIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning desactiver-etablissement"
                                                                        data-id="{{ $etablissement->id }}"
                                                                        data-nom="{{ $etablissement->nom }}">
                                                                        <i class="feather-pause-circle me-2"></i>Désactiver
                                                                    </button>
                                                                @else
                                                                    <!-- RÉACTIVER -->
                                                                    <button type="button"
                                                                        class="dropdown-item text-success reactiver-etablissement"
                                                                        data-id="{{ $etablissement->id }}"
                                                                        data-nom="{{ $etablissement->nom }}">
                                                                        <i class="feather-play-circle me-2"></i>Réactiver
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-home fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun établissement trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun établissement ne correspond à vos critères de recherche.</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.etablissements.create-multiple') }}"
                                                                    class="btn btn-success btn-sm mt-2">
                                                                    <i class="feather-plus-circle me-1"></i>Création multiple
                                                                </a>
                                                                <a href="{{ route('admin.etablissements.create') }}"
                                                                    class="btn btn-primary btn-sm mt-2">
                                                                    <i class="feather-plus me-1"></i>Création simple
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
                            @if ($etablissements->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $etablissements->firstItem() }} à {{ $etablissements->lastItem() }} sur {{ $etablissements->total() }} établissements
                                        </div>
                                        <div>
                                            {{ $etablissements->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des établissements ] end -->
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
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 établissement(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 actif · 0 inactif</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- BOUTON DÉSACTIVATION DE MASSE -->
                    <button type="button" id="massDesactiverBtn" class="btn btn-warning flex-fill" style="display: none;">
                        <i class="feather-pause-circle me-2"></i>Désactiver (<span id="desactiverCount">0</span>)
                    </button>
                    
                    <!-- BOUTON RÉACTIVATION DE MASSE -->
                    <button type="button" id="massReactiverBtn" class="btn btn-success flex-fill" style="display: none;">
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
                        <span id="massEditHint">Sélectionnez des établissements pour les modifier en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION DÉSACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="desactiverEtablissementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer la désactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir désactiver l'établissement <strong id="desactiverEtablissementNom"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'établissement sera désactivé mais toutes ses données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="desactiverEtablissementForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-pause-circle me-2"></i>Désactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION RÉACTIVATION INDIVIDUELLE -->
    <div class="modal fade" id="reactiverEtablissementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver l'établissement <strong id="reactiverEtablissementNom"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'établissement sera à nouveau actif dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactiverEtablissementForm" method="POST" action="">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">
                            <i class="feather-play-circle me-2"></i>Réactiver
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
                    <p>Êtes-vous sûr de vouloir désactiver <strong id="massDesactiverCount">0</strong> établissement(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les établissements seront désactivés mais toutes leurs données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDesactiverForm" method="POST" action="{{ route('admin.etablissements.mass.desactiver') }}">
                        @csrf
                        <input type="hidden" name="etablissement_ids" id="massDesactiverIds">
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
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactiverCount">0</strong> établissement(s) ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les établissements seront à nouveau actifs dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactiverForm" method="POST" action="{{ route('admin.etablissements.mass.reactiver') }}">
                        @csrf
                        <input type="hidden" name="etablissement_ids" id="massReactiverIds">
                        <button type="submit" class="btn btn-success">
                            <i class="feather-play-circle me-2"></i>Réactiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

 <!-- MODAL DÉTAILS ÉTABLISSEMENT -->
<div class="modal fade" id="etablissementDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header py-2">
                <h5 class="modal-title fs-5">
                    <i class="feather-home me-2"></i>Détails de l'établissement
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="etablissementDetailsContent" style="max-height: 500px; overflow-y: auto;">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des informations...</p>
                </div>
            </div>
            <div class="modal-footer py-2">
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
            const searchUrl = '{{ route("admin.etablissements.search") }}';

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
                        url: searchUrl,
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
                            <i class="feather-search me-2"></i>Aucun établissement trouvé
                        </div>
                    `).show();
                    return;
                }

                let html = '';
                results.forEach(function(etablissement) {
                    const statutClass = etablissement.active ? 'success' : 'secondary';
                    const statutText = etablissement.active ? 'Actif' : 'Inactif';
                    
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${etablissement.id}" 
                           data-nom="${etablissement.nom || ''}">
                            <div class="flex-shrink-0">
                                ${etablissement.logo_url ? 
                                    `<div class="avatar-image" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                                        <img src="${etablissement.logo_url}" alt="${etablissement.nom}" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>` : 
                                    `<div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                        ${etablissement.nom ? etablissement.nom.charAt(0).toUpperCase() : 'E'}
                                    </div>`
                                }
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${etablissement.nom || 'Sans nom'}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${etablissement.sigle || 'N/A'}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1 flex-wrap gap-2">
                                    <small class="text-muted">
                                        <i class="feather-tag me-1"></i>${etablissement.type_libelle || etablissement.type || 'Non spécifié'}
                                    </small>
                                    <small class="text-muted">
                                        <i class="feather-map-pin me-1"></i>${etablissement.commune || 'N/A'}
                                    </small>
                                    <span class="badge bg-soft-${statutClass} text-${statutClass}">${statutText}</span>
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
                if (searchTerm) {
                    searchInput.val(searchTerm);
                    autocompleteResults.hide();
                    window.location.href = '{{ route('admin.etablissements.index') }}?search=' +
                        encodeURIComponent(searchTerm);
                }
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.etablissements.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.etablissements.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const actif = $('#actifFilter').val();
                if (actif !== '') params.push('active=' + encodeURIComponent(actif));

                const type = $('#typeFilter').val();
                if (type) params.push('type=' + encodeURIComponent(type));

                const commune = $('#communeFilter').val();
                if (commune) params.push('commune=' + encodeURIComponent(commune));

                const devise = $('#deviseFilter').val();
                if (devise) params.push('devise_base_id=' + encodeURIComponent(devise));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.etablissements.index') }}';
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
                const checkedCheckboxes = $('.etablissement-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let inactifs = 0;

                    checkedCheckboxes.each(function() {
                        const actif = $(this).data('actif') == '1';
                        if (actif) actifs++;
                        else inactifs++;
                    });

                    selectedCountBadge.text(`${count} établissement(s) sélectionné(s)`);

                    if (actifs > 0 && inactifs > 0) {
                        selectedStatsBadge.text(`${actifs} actif · ${inactifs} inactif`).show();
                        massDesactiverBtn.hide();
                        massReactiverBtn.hide();
                        massEditBtn.hide();
                        massEditHint.html('Sélectionnez des établissements du même statut');
                    } else {
                        selectedStatsBadge.hide();

                        if (actifs > 0) {
                            massDesactiverBtn.show();
                            massReactiverBtn.hide();
                            desactiverCount.text(actifs);
                            massEditBtn.show();
                            editCount.text(count);
                            massEditHint.html('Désactivation: ' + actifs + ' établissements · Modification: ' + count + ' établissements');
                        } else if (inactifs > 0) {
                            massDesactiverBtn.hide();
                            massReactiverBtn.show();
                            reactiverCount.text(inactifs);
                            massEditBtn.show();
                            editCount.text(count);
                            massEditHint.html('Réactivation: ' + inactifs + ' établissements · Modification: ' + count + ' établissements');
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

            // ============ DÉSACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.desactiver-etablissement', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const etablissementId = $(this).data('id');
                const etablissementNom = $(this).data('nom');

                $('#desactiverEtablissementNom').text(etablissementNom);
                $('#desactiverEtablissementForm').attr('action', '/admin/etablissements/desactiver/' + etablissementId);
                new bootstrap.Modal(document.getElementById('desactiverEtablissementModal')).show();
            });

            // ============ RÉACTIVATION INDIVIDUELLE ============
            $(document).on('click', '.reactiver-etablissement', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const etablissementId = $(this).data('id');
                const etablissementNom = $(this).data('nom');

                $('#reactiverEtablissementNom').text(etablissementNom);
                $('#reactiverEtablissementForm').attr('action', '/admin/etablissements/reactiver/' + etablissementId);
                new bootstrap.Modal(document.getElementById('reactiverEtablissementModal')).show();
            });

            // ============ DÉSACTIVATION DE MASSE ============
            massDesactiverBtn.on('click', function() {
                const selectedIds = [];
                $('.etablissement-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massDesactiverCount').text(selectedIds.length);
                $('#massDesactiverIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDesactiverModal')).show();
            });

            // ============ RÉACTIVATION DE MASSE ============
            massReactiverBtn.on('click', function() {
                const selectedIds = [];
                $('.etablissement-checkbox:checked').each(function() {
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
                $('.etablissement-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un établissement'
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

                window.location.href = '{{ route('admin.etablissements.edit-multiple') }}?ids=' + selectedIds.join(',');
            });
        });

        // ===== CHARGER LES DÉTAILS DE L'ÉTABLISSEMENT =====
        function loadEtablissementDetails(etablissementId) {
            console.log('Chargement des détails pour l\'établissement:', etablissementId);
            
            const modalElement = document.getElementById('etablissementDetailsModal');
            const contentDiv = document.getElementById('etablissementDetailsContent');
            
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

            fetch('/admin/etablissements/show/' + etablissementId, {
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
                    contentDiv.innerHTML = generateEtablissementDetailsHtml(data.etablissement);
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
        function generateEtablissementDetailsHtml(etablissement) {
            const typeColors = {
                'etatique': 'primary',
                'conventionne': 'info',
                'prive': 'warning',
                'confessionnel': 'success'
            };
            const color = typeColors[etablissement.type] || 'secondary';

            // Ajouter le logo dans les détails
            const logoHtml = etablissement.logo_url ? 
                `<div class="text-center mb-4">
                    <img src="${etablissement.logo_url}" alt="${etablissement.nom}" 
                         style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 2px solid #e5e7eb; padding: 4px; background: white;">
                </div>` : '';

            return `
                <div class="container-fluid p-3">
                    ${logoHtml}
                    <!-- En-tête -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <h4 class="mb-1">${etablissement.nom || 'Non spécifié'}</h4>
                                    <p class="text-muted mb-0">
                                        <strong>Sigle:</strong> ${etablissement.sigle || 'N/A'}
                                    </p>
                                    <p class="text-muted mb-0">
                                        <strong>Type:</strong> 
                                        <span class="badge bg-soft-${color} text-${color}">${etablissement.type_libelle || etablissement.type}</span>
                                    </p>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-soft-${etablissement.active ? 'success' : 'secondary'} text-${etablissement.active ? 'success' : 'secondary'} fs-6 p-2">
                                        <i class="feather-${etablissement.active ? 'check-circle' : 'x-circle'} me-1"></i>
                                        ${etablissement.active_libelle || (etablissement.active ? 'Actif' : 'Inactif')}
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
                                        <div class="col-md-4 border-end">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Téléphone</strong>
                                                <span class="fs-5 fw-bold">${etablissement.telephone || 'Non renseigné'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4 border-end">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Email</strong>
                                                <span class="fs-5 fw-bold">${etablissement.email || 'Non renseigné'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Devise</strong>
                                                <span class="fs-5 fw-bold">${etablissement.devise_base || 'FC'}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Adresse -->
                    <div class="row mb-3">
                        <div class="col-12">
                            <div class="card border-0">
                                <div class="card-body">
                                    <h6 class="mb-3">
                                        <i class="feather-map-pin me-2 text-primary"></i>Adresse
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <p class="mb-2">
                                                <strong class="text-muted">Adresse:</strong><br>
                                                <span class="fw-bold">${etablissement.adresse || 'Non renseignée'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-2">
                                                <strong class="text-muted">Commune:</strong><br>
                                                <span class="fw-bold">${etablissement.commune || 'Non renseignée'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-4">
                                            <p class="mb-2">
                                                <strong class="text-muted">Quartier:</strong><br>
                                                <span class="fw-bold">${etablissement.quartier || 'Non renseigné'}</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informations complémentaires -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card border-0 bg-light">
                                <div class="card-body">
                                    <h6 class="mb-3">
                                        <i class="feather-info me-2 text-primary"></i>Informations complémentaires
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong class="text-muted">N° Agrément:</strong> 
                                                <span class="fw-bold">${etablissement.numero_agrement || 'Non renseigné'}</span>
                                            </p>
                                            <p class="mb-2">
                                                <strong class="text-muted">Date création établissement:</strong> 
                                                <span class="fw-bold">${etablissement.date_creation_etablissement || 'Non renseignée'}</span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p class="mb-2">
                                                <strong class="text-muted">Créé le:</strong> 
                                                <span class="fw-bold">${etablissement.created_at || 'N/A'}</span>
                                            </p>
                                            <p class="mb-2">
                                                <strong class="text-muted">Dernière modification:</strong> 
                                                <span class="fw-bold">${etablissement.updated_at || 'N/A'}</span>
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