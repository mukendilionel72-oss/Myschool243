@extends('base')

@section('title')
    Liste des élèves - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des élèves</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Élèves</li>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                                        <span class="text-muted">Total élèves</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+12%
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
                                        <span class="text-muted">Élèves actifs</span>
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

                    <!-- Carte : Élèves archivés -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['archives'] ?? 0 }}</h2>
                                        <span class="text-muted">Élèves archivés</span>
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
                                        <h2 class="fw-bold mb-0">{{ $eleves->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $eleves->currentPage() }} / {{ $eleves->lastPage() }}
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
                                            <a href="{{ route('admin.eleves.index') }}"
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
                                            <label class="form-label fw-semibold">Rechercher un élève</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, matricule, classe..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.eleves.index') }}"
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
                                                @foreach (App\Models\Eleve::STATUTS as $key => $libelle)
                                                    <option value="{{ $key }}"
                                                        {{ request('statut') == $key ? 'selected' : '' }}>
                                                        {{ $libelle }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select id="regimeFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les régimes</option>
                                                @foreach (App\Models\Eleve::REGIMES as $key => $libelle)
                                                    <option value="{{ $key }}"
                                                        {{ request('regime') == $key ? 'selected' : '' }}>
                                                        {{ $libelle }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select id="classeFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Toutes les classes</option>
                                                @foreach ($stats['classes'] as $id => $nom)
                                                    <option value="{{ $id }}"
                                                        {{ request('classe_id') == $id ? 'selected' : '' }}>
                                                        {{ $nom }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('admin.eleves.index') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('statut') || request('regime') || request('classe_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut:
                                                    {{ App\Models\Eleve::STATUTS[request('statut')] ?? request('statut') }}
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('regime'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-sun me-1"></i>
                                                    Régime:
                                                    {{ App\Models\Eleve::REGIMES[request('regime')] ?? request('regime') }}
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->except(['regime', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('classe_id'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-layers me-1"></i>
                                                    Classe:
                                                    {{ $stats['classes'][request('classe_id')] ?? request('classe_id') }}
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->except(['classe_id', 'page']))) }}"
                                                        class="ms-2 text-warning">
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

                    <!-- [ Tableau des élèves ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-users me-2"></i>
                                    Liste des élèves
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-info">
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
                                            <a href="{{ route('admin.inscription.multiple') }}" class="dropdown-item">
                                                <i class="feather-plus me-2"></i>Nouvel élève
                                            </a>
                                            <a href="javascript:void(0);" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <a href="javascript:void(0);" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.eleves.index') }}"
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
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->query(), ['sort_by' => 'nom_eleve', 'sort_dir' => $sortBy == 'nom_eleve' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Élève
                                                        @if ($sortBy == 'nom_eleve')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->query(), ['sort_by' => 'matricule', 'sort_dir' => $sortBy == 'matricule' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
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
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->query(), ['sort_by' => 'classe_nom', 'sort_dir' => $sortBy == 'classe_nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Classe
                                                        @if ($sortBy == 'classe_nom')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->query(), ['sort_by' => 'regime', 'sort_dir' => $sortBy == 'regime' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Régime
                                                        @if ($sortBy == 'regime')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->query(), ['sort_by' => 'statut', 'sort_dir' => $sortBy == 'statut' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Statut
                                                        @if ($sortBy == 'statut')
                                                            <i
                                                                class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">
                                                    <a href="{{ route('admin.eleves.index', array_merge(request()->query(), ['sort_by' => 'date_inscription', 'sort_dir' => $sortBy == 'date_inscription' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Date inscription
                                                        @if ($sortBy == 'date_inscription')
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
                                            @forelse($eleves as $eleve)
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input student-checkbox"
                                                                type="checkbox" value="{{ $eleve->id }}"
                                                                data-statut="{{ $eleve->statut }}"
                                                                data-inscription-id="{{ $eleve->inscription_id ?? '' }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-image me-3">
                                                                @if ($eleve->photo)
                                                                    <img src="{{ Storage::url($eleve->photo) }}"
                                                                        alt="{{ $eleve->nom_complet }}"
                                                                        style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                                                @else
                                                                    <div
                                                                        class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                                        {{ $eleve->initiale }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <span class="fw-bold text-dark">
                                                                    {{ $eleve->nom_complet }}
                                                                </span>
                                                                @if ($eleve->personne && $eleve->personne->email)
                                                                    <span class="fs-12 d-block text-muted">
                                                                        <i
                                                                            class="feather-mail me-1"></i>{{ $eleve->personne->email }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary">
                                                            {{ $eleve->matricule }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">{{ $eleve->classe_formatee }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $regimeColors = [
                                                                'interne' => 'success',
                                                                'demi_pension' => 'warning',
                                                                'externe' => 'info',
                                                            ];
                                                            $regimeColor = $regimeColors[$eleve->regime] ?? 'secondary';
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $regimeColor }} text-{{ $regimeColor }}">
                                                            {{ $eleve->regime_libelle }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statutColors = [
                                                                'actif' => 'success',
                                                                'archive' => 'secondary',
                                                                'abandon' => 'danger',
                                                                'transfere' => 'warning',
                                                                'exclu' => 'danger',
                                                                'diplome' => 'primary',
                                                                'redouble' => 'warning',
                                                                'passe' => 'info',
                                                            ];
                                                            $statutColor = $statutColors[$eleve->statut] ?? 'secondary';
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                            {{ $eleve->statut_libelle }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted">
                                                            <i class="feather-calendar me-1"></i>
                                                            {{ $eleve->date_inscription->format('d/m/Y') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">

                                                                <button type="button" class="dropdown-item view-details"
                                                                    data-id="{{ $eleve->id }}">
                                                                    <i class="feather-info me-2"></i>Détails complets
                                                                </button>
                                                                <div class="dropdown-divider"></div>

                                                                @if ($eleve->statut === 'archive')
                                                                    <button type="button"
                                                                        class="dropdown-item text-success reactivate-student"
                                                                        data-id="{{ $eleve->id }}"
                                                                        data-name="{{ $eleve->nom_complet }}">
                                                                        <i class="feather-refresh-cw me-2"></i>Réactiver
                                                                    </button>
                                                                @else
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning archive-student"
                                                                        data-id="{{ $eleve->id }}"
                                                                        data-name="{{ $eleve->nom_complet }}">
                                                                        <i class="feather-archive me-2"></i>Archiver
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
                                                            <i class="feather-users fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun élève trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun élève ne correspond à vos critères
                                                                de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($eleves->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $eleves->firstItem() }} à {{ $eleves->lastItem() }} sur
                                            {{ $eleves->total() }} élèves
                                        </div>
                                        <div>
                                            {{ $eleves->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des élèves ] end -->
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
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 élève(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 actif · 0
                            archivé</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massArchiveBtn" class="btn btn-warning flex-fill" style="display: none;">
                        <i class="feather-archive me-2"></i>Archiver (<span id="archiveCount">0</span>)
                    </button>
                    <button type="button" id="massReactivateBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-refresh-cw me-2"></i>Réactiver (<span id="reactivateCount">0</span>)
                    </button>

                    <!-- BOUTON MODIFICATION - NE PREND QUE LE PREMIER ÉLÈVE -->
                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                        <i class="feather-edit me-2"></i>Modifier (<span id="editCount">1</span>)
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
                            Modification: 1 élève à la fois (premier sélectionné)
                        </span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour les détails de l'élève -->
    <div class="modal fade" id="studentDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de l'élève</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="studentDetailsContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation d'archivage individuel -->
    <div class="modal fade" id="archiveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver l'élève <strong id="archiveStudentName"></strong> ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'élève sera désactivé mais toutes ses données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="archiveForm" method="POST">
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

    <!-- Modal de confirmation de réactivation individuelle -->
    <div class="modal fade" id="reactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver l'élève <strong id="reactivateStudentName"></strong> ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'élève sera à nouveau actif dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="reactivateForm" method="POST">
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

    <!-- Modal de confirmation d'archivage multiple -->
    <div class="modal fade" id="massArchiveModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmer l'archivage multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir archiver <strong id="massArchiveCount">0</strong> élève(s) ?</p>
                    <p class="text-warning mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les élèves seront désactivés mais toutes leurs données seront conservées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massArchiveForm" method="POST" action="{{ route('admin.eleves.mass.archive') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="student_ids" id="massArchiveIds">
                        <button type="submit" class="btn btn-warning">
                            <i class="feather-archive me-2"></i>Archiver
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de confirmation de réactivation multiple -->
    <div class="modal fade" id="massReactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmer la réactivation multiple</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir réactiver <strong id="massReactivateCount">0</strong> élève(s) ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>Les élèves seront à nouveau actifs dans le système.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massReactivateForm" method="POST" action="{{ route('admin.eleves.mass.reactivate') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="student_ids" id="massReactivateIds">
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
                        url: '{{ route('admin.eleves.autocomplete') }}',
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
                results.forEach(function(student) {
                    const statutBadgeClass =
                        `badge bg-soft-${student.statut_couleur} text-${student.statut_couleur} ms-2`;

                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${student.id}" 
                           data-nom="${student.nom}"
                           data-matricule="${student.matricule}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                    ${student.initiale}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${student.nom}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${student.matricule}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-layers me-1"></i>${student.classe}
                                    </small>
                                    <span class="${statutBadgeClass}">${student.statut_libelle}</span>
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

                window.location.href = '{{ route('admin.eleves.index') }}?search=' + encodeURIComponent(
                    searchTerm);
            });

            // Soumettre la recherche avec Enter
            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.eleves.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.eleves.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const regime = $('#regimeFilter').val();
                if (regime) params.push('regime=' + encodeURIComponent(regime));

                const classe = $('#classeFilter').val();
                if (classe) params.push('classe_id=' + encodeURIComponent(classe));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.eleves.index') }}';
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

            // Fonction pour mettre à jour l'état du bouton flottant
            function updateMassActions() {
                const checkedCheckboxes = $('.student-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let archives = 0;

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        if (statut === 'actif') actifs++;
                        else if (statut === 'archive') archives++;
                    });

                    selectedCountBadge.text(`${count} élève(s) sélectionné(s)`);

                    if (actifs > 0 && archives > 0) {
                        selectedStatsBadge.text(`${actifs} actif · ${archives} archivé`).show();
                        massArchiveBtn.hide();
                        massReactivateBtn.hide();
                        massEditBtn.hide();
                        massEditHint.html('Sélectionnez des élèves du même type');
                    } else {
                        selectedStatsBadge.hide();

                        if (actifs > 0) {
                            massArchiveBtn.show();
                            massReactivateBtn.hide();
                            archiveCount.text(actifs);

                            // BOUTON MODIFICATION - TOUJOURS 1 SEUL ÉLÈVE
                            massEditBtn.show();
                            editCount.text('1');
                            massEditHint.html(
                                '<span class="badge bg-soft-warning text-warning me-1">⚠️</span> Modification: 1 élève à la fois (premier sélectionné)'
                                );
                        } else if (archives > 0) {
                            massArchiveBtn.hide();
                            massReactivateBtn.show();
                            reactivateCount.text(archives);
                            massEditBtn.hide();
                            massEditHint.html('Réactiver les élèves archivés');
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
                $('.student-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            // Sélection individuelle
            $(document).on('change', '.student-checkbox', function() {
                const allChecked = $('.student-checkbox:checked').length === $('.student-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            // Effacer la sélection
            clearSelectionBtn.on('click', function() {
                $('.student-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            // Fermer le FAB
            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ ARCHIVAGE DE MASSE ============
            massArchiveBtn.on('click', function() {
                const selectedIds = [];
                $('.student-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massArchiveCount').text(selectedIds.length);
                $('#massArchiveIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massArchiveModal')).show();
            });

            // ============ RÉACTIVATION DE MASSE ============
            massReactivateBtn.on('click', function() {
                const selectedIds = [];
                $('.student-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massReactivateCount').text(selectedIds.length);
                $('#massReactivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massReactivateModal')).show();
            });

            // ============ MODIFICATION - UTILISATION DE LA ROUTE DU CONTROLLER INSCRIPTION ============
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const firstChecked = $('.student-checkbox:checked').first();
                const eleveId = firstChecked.val();
                const inscriptionId = firstChecked.data('inscription-id');

                if (!eleveId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner un élève'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Chargement...',
                    text: 'Préparation du formulaire de modification',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                if (inscriptionId) {
                    Swal.close();
                    window.location.href = '/admin/inscriptions/edit-multiple?ids=' + inscriptionId;
                    return;
                }

                $.ajax({
                    url: '/admin/eleves/' + eleveId + '/details',
                    method: 'GET',
                    success: function(response) {
                        Swal.close();

                        let foundInscriptionId = null;

                        if (typeof response === 'string') {
                            const $html = $(response);
                            foundInscriptionId = $html.find('[data-inscription-id]').data(
                                    'inscription-id') ||
                                $html.find('#inscription_id').val() ||
                                $html.find('input[name="inscription_id"]').val();
                        }

                        if (typeof response === 'object') {
                            foundInscriptionId = response.inscription_id ||
                                (response.eleve && response.eleve.inscription_id) ||
                                (response.inscription && response.inscription.id);
                        }

                        if (foundInscriptionId) {
                            window.location.href = '/admin/inscriptions/edit-multiple?ids=' +
                                foundInscriptionId;
                        } else {
                            console.warn('Inscription ID non trouvé, tentative avec eleve_id =',
                                eleveId);

                            Swal.fire({
                                icon: 'question',
                                title: 'ID d\'inscription non trouvé',
                                text: 'Voulez-vous essayer avec l\'ID élève ?',
                                showCancelButton: true,
                                confirmButtonText: 'Oui, essayer',
                                cancelButtonText: 'Annuler'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    window.location.href =
                                        '/admin/inscriptions/edit-multiple?ids=' +
                                        eleveId;
                                }
                            });
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.close();
                        console.error('Erreur AJAX:', error);

                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Impossible de récupérer les données de l\'élève. Erreur: ' +
                                error
                        });
                    }
                });
            });

            // ============ ✅ DÉTAILS DE L'ÉLÈVE - URL CORRIGÉE ============
            $('.view-details').on('click', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const studentId = $(this).data('id');
                const modal = new bootstrap.Modal(document.getElementById('studentDetailsModal'));

                $('#studentDetailsContent').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Chargement...</span>
            </div>
        </div>
    `);

                modal.show();

                // ✅ BONNE URL - /admin/eleves/details/ID
                $.ajax({
                    url: '/admin/eleves/details/' + studentId,
                    method: 'GET',
                    success: function(data) {
                        $('#studentDetailsContent').html(data);
                    },
                    error: function(xhr) {
                        console.error('Erreur AJAX:', {
                            url: '/admin/eleves/details/' + studentId,
                            status: xhr.status,
                            statusText: xhr.statusText
                        });

                        $('#studentDetailsContent').html(`
                <div class="alert alert-danger m-4 text-center">
                    <i class="feather-alert-triangle fs-24 mb-3 d-block"></i>
                    <h6 class="alert-heading fw-bold mb-2">Erreur ${xhr.status}</h6>
                    <p class="mb-2">Impossible de charger les détails de l'élève.</p>
                    <p class="mb-0 small text-muted">
                        URL: /admin/eleves/details/${studentId}
                    </p>
                    <hr class="my-3">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="location.reload()">
                        <i class="feather-refresh-cw me-1"></i>Réessayer
                    </button>
                </div>
            `);
                    }
                });
            });
            // ============ ✅ ARCHIVAGE INDIVIDUEL - CORRIGÉ ============
            $(document).on('click', '.archive-student', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const studentId = $(this).data('id');
                const studentName = $(this).data('name');

                $('#archiveStudentName').text(studentName);
                $('#archiveForm').attr('action', '/admin/eleves/archiver/' + studentId);

                new bootstrap.Modal(document.getElementById('archiveModal')).show();
            });

            // ============ ✅ RÉACTIVATION INDIVIDUELLE - CORRIGÉ ============
            $(document).on('click', '.reactivate-student', function(e) {
                e.preventDefault();
                e.stopPropagation();

                const studentId = $(this).data('id');
                const studentName = $(this).data('name');

                $('#reactivateStudentName').text(studentName);
                $('#reactivateForm').attr('action', '/admin/eleves/reactiver/' + studentId);

                new bootstrap.Modal(document.getElementById('reactivateModal')).show();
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
        });
    </script>
@endpush
