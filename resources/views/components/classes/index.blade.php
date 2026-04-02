@extends('base')

@section('title')
    Liste des classes - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- page-header -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des classes</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Classes</li>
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

            <!-- Main Content -->
            <div class="main-content">
                <div class="row">
                    <!-- Statistiques Cards -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-layers fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $listeClasses->total() }}</h2>
                                        <span class="text-muted">Total classes</span>
                                    </div>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['actives'] ?? $classesActives }}</h2>
                                        <span class="text-muted">Classes actives</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['actives'] ?? 0) > 0 ? (($stats['actives'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-users fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['effectif_total'] ?? 0 }}</h2>
                                        <span class="text-muted">Capacité totale</span>
                                    </div>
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
                                        <h2 class="fw-bold mb-0">{{ $listeClasses->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $listeClasses->currentPage() }} / {{ $listeClasses->lastPage() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="feather-info me-2"></i> {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif
                    
                  <!-- Filtres et Recherche -->
<div class="col-xxl-12 mb-4">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-search me-2"></i> Recherche et filtres
            </h5>
            <div class="card-header-action">
                <div class="card-header-btn">
                    <div data-bs-toggle="tooltip" title="Actualiser">
                        <a href="{{ route('admin.classes.index') }}"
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
            <div class="row g-3">
                <!-- TOUS LES FILTRES SUR UNE SEULE LIGNE -->
                <div class="col-12">
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <!-- Recherche -->
                        <div class="position-relative flex-grow-1" style="min-width: 250px;">
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="feather-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput"
                                    class="form-control border-start-0"
                                    placeholder="Rechercher (code, nom, option...)"
                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                @if (request('search'))
                                    <a href="{{ route('admin.classes.index') }}"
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

                        <!-- Filtre Statut -->
                        <select id="statutFilter" class="form-select" style="width: auto; min-width: 130px;">
                            <option value="">Statut</option>
                            <option value="1" {{ request('active') == '1' ? 'selected' : '' }}>Actives</option>
                            <option value="0" {{ request('active') == '0' ? 'selected' : '' }}>Inactives</option>
                        </select>

                        <!-- Filtre Niveau -->
                        <select id="niveauFilter" class="form-select" style="width: auto; min-width: 150px;">
                            <option value="">Niveau</option>
                            @foreach ($niveaux ?? [] as $niveau)
                                <option value="{{ $niveau->id }}"
                                    {{ request('niveau_id') == $niveau->id ? 'selected' : '' }}>
                                    {{ $niveau->nom }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Filtre Option -->
                        <select id="optionFilter" class="form-select" style="width: auto; min-width: 200px;">
                            <option value="">Option</option>
                            @foreach ($options ?? [] as $option)
                                <option value="{{ $option->id }}"
                                    {{ request('option_id') == $option->id ? 'selected' : '' }}>
                                    {{ $option->nom_option }} : {{ $option->nom_section ?? '' }}
                                </option>
                            @endforeach
                        </select>

                        <!-- Boutons d'action -->
                        <button id="applyFilters" class="btn btn-primary">
                            <i class="feather-filter me-2"></i>Filtrer
                        </button>
                        <a href="{{ route('admin.classes.index') }}"
                            class="btn btn-soft-secondary">
                            <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                        </a>
                    </div>
                </div>
            </div>

            <!-- Filtres actifs -->
            @if (request('search') || request('active') !== null || request('niveau_id') || request('option_id'))
                <div class="mt-3 pt-3 border-top">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="fw-semibold me-2">Filtres actifs:</span>
                        
                        @if (request('search'))
                            <span class="badge bg-soft-primary text-primary p-2">
                                <i class="feather-search me-1"></i> "{{ request('search') }}"
                                <a href="{{ route('admin.classes.index', array_merge(request()->except(['search', 'page']))) }}"
                                    class="ms-2 text-primary"><i class="feather-x"></i></a>
                            </span>
                        @endif
                        
                        @if (request('active') !== null)
                            <span class="badge bg-soft-info text-info p-2">
                                <i class="feather-tag me-1"></i> {{ request('active') == '1' ? 'Actives' : 'Inactives' }}
                                <a href="{{ route('admin.classes.index', array_merge(request()->except(['active', 'page']))) }}"
                                    class="ms-2 text-info"><i class="feather-x"></i></a>
                            </span>
                        @endif
                        
                        @if (request('niveau_id'))
                            <span class="badge bg-soft-warning text-warning p-2">
                                <i class="feather-bar-chart-2 me-1"></i> {{ $niveaux->find(request('niveau_id'))->nom ?? request('niveau_id') }}
                                <a href="{{ route('admin.classes.index', array_merge(request()->except(['niveau_id', 'page']))) }}"
                                    class="ms-2 text-warning"><i class="feather-x"></i></a>
                            </span>
                        @endif
                        
                        @if (request('option_id') && isset($options))
                            @php
                                $selectedOption = collect($options)->firstWhere('id', request('option_id'));
                            @endphp
                            <span class="badge bg-soft-info text-info p-2">
                                <i class="feather-layers me-1"></i> {{ $selectedOption['nom_option'] ?? '' }} : {{ $selectedOption['nom_section'] ?? '' }}
                                <a href="{{ route('admin.classes.index', array_merge(request()->except(['option_id', 'page']))) }}"
                                    class="ms-2 text-info"><i class="feather-x"></i></a>
                            </span>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
                    <!-- Tableau des classes -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-layers me-2"></i> Liste des classes
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Historique">
                                            <a href="{{ route('admin.classes.historique') }}"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-archive"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Création multiple">
                                            <a href="{{ route('admin.classes.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.classes.export') }}" class="avatar-text avatar-xs bg-primary">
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
                                            <a href="{{ route('admin.classes.create') }}" class="dropdown-item">
                                                <i class="feather-plus me-2"></i>Nouvelle classe
                                            </a>
                                            <a href="{{ route('admin.classes.create.multiple') }}" class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.classes.historique') }}" class="dropdown-item">
                                                <i class="feather-archive me-2"></i>Historique
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.classes.export') }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.classes.index') }}"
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
                                                    <a href="{{ route('admin.classes.index', array_merge(request()->query(), ['sort_by' => 'code', 'sort_dir' => $sortBy == 'code' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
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
                                                    <a href="{{ route('admin.classes.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Classe
                                                        @if ($sortBy == 'nom')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Salle</th>
                                                {{-- 👈 COLONNE OPTION AU LIEU DE SECTION --}}
                                                <th scope="col">Option</th>
                                                <th scope="col">Section</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Capacité</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col">Année scolaire</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($listeClasses as $classe)
                                                @php
                                                    $elevesCount = $classe->eleves_count ?? $classe->eleves()->count();
                                                @endphp
                                                <tr id="class-row-{{ $classe->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input class-checkbox" type="checkbox"
                                                                value="{{ $classe->id }}"
                                                                data-statut="{{ $classe->active ? 'actif' : 'inactif' }}"
                                                                data-code="{{ $classe->code_classe }}"
                                                                data-nom="{{ $classe->nom }}"
                                                                data-eleves="{{ $elevesCount }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-primary">{{ $classe->code_classe ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">
                                                            {{ $classe->nom ?? 'Sans nom' }}
                                                            @if ($classe->section_lettre)
                                                                <span class="badge bg-dark text-white ms-1">{{ $classe->section_lettre }}</span>
                                                            @endif
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($classe->salle)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                <i class="feather-map-pin me-1"></i> {{ $classe->salle }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    {{-- 👈 AFFICHAGE OPTION --}}
                                                    <td>
                                                        @if ($classe->option)
                                                            <span class="badge bg-soft-info text-info">
                                                                <i class="feather-layers me-1"></i>
                                                                {{ $classe->option->nom_option }}
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">-</span>
                                                        @endif
                                                    </td>
                                                    {{-- 👈 AFFICHAGE SECTION DE L'OPTION --}}
                                                    <td>
                                                        @if ($classe->option && $classe->option->section)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                <i class="feather-grid me-1"></i>
                                                                {{ $classe->option->section->nom_section }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($classe->etablissement)
                                                            <span>{{ $classe->etablissement->nom ?? 'N/A' }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="text-center">
                                                            <span class="fw-bold">{{ $classe->effectif_max ?? '∞' }}</span>
                                                            @if($elevesCount > 0)
                                                                <span class="badge bg-soft-info text-info fs-10 ms-1">{{ $elevesCount }}</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statutColors = [
                                                                1 => ['class' => 'success', 'label' => 'Active'],
                                                                0 => ['class' => 'danger', 'label' => 'Inactive'],
                                                            ];
                                                            $active = $classe->active ?? 1;
                                                            $statut = $statutColors[$active] ?? ['class' => 'secondary', 'label' => 'Inconnu'];
                                                        @endphp
                                                        <span class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                                            {{ $statut['label'] }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($classe->annees_scolaire)
                                                            <span>{{ $classe->annees_scolaire->annee ?? ($classe->annees_scolaire->code ?? 'N/A') }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a href="{{ route('admin.classes.edit', $classe->id) }}"
                                                                    class="dropdown-item">
                                                                    <i class="feather-edit me-2"></i>Modifier
                                                                </a>
                                                                
                                                                @if($elevesCount > 0)
                                                                    <div class="dropdown-divider"></div>
                                                                    <button type="button"
                                                                        class="dropdown-item text-info transfer-class"
                                                                        data-id="{{ $classe->id }}"
                                                                        data-name="{{ $classe->nom }}"
                                                                        data-eleves="{{ $elevesCount }}">
                                                                        <i class="feather-users me-2"></i> Transférer ({{ $elevesCount }})
                                                                    </button>
                                                                @endif
                                                                
                                                                <div class="dropdown-divider"></div>
                                                                
                                                                @if ($classe->active)
                                                                    <button type="button"
                                                                        class="dropdown-item text-warning archive-class"
                                                                        data-id="{{ $classe->id }}"
                                                                        data-name="{{ $classe->nom }}"
                                                                        data-eleves="{{ $elevesCount }}">
                                                                        <i class="feather-eye-off me-2"></i>
                                                                        @if($elevesCount > 0)
                                                                            Désactiver
                                                                        @else
                                                                            Désactiver
                                                                        @endif
                                                                    </button>
                                                                @else
                                                                    <button type="button"
                                                                        class="dropdown-item text-success activate-class"
                                                                        data-id="{{ $classe->id }}"
                                                                        data-name="{{ $classe->nom }}">
                                                                        <i class="feather-eye me-2"></i>Activer
                                                                    </button>
                                                                @endif
                                                                
                                                                @if($elevesCount === 0)
                                                                    <form
                                                                        action="{{ route('admin.classes.delete', $classe) }}"
                                                                        method="POST" class="d-inline delete-class-form">
                                                                        @csrf
                                                                        @method('DELETE')
                                                                        <button type="submit"
                                                                            class="dropdown-item text-danger">
                                                                            <i class="feather-trash-2 me-2"></i>Supprimer
                                                                        </button>
                                                                    </form>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-layers fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune classe trouvée</p>
                                                            <div class="d-flex justify-content-center gap-2">
                                                                <a href="{{ route('admin.classes.create') }}"
                                                                    class="btn btn-primary btn-sm mt-2">
                                                                    <i class="feather-plus me-1"></i>Nouvelle classe
                                                                </a>
                                                                <a href="{{ route('admin.classes.create.multiple') }}"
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
                            @if ($listeClasses->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            {{ $listeClasses->firstItem() }} - {{ $listeClasses->lastItem() }} sur {{ $listeClasses->total() }}
                                        </div>
                                        <div>
                                            {{ $listeClasses->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>

    <!-- Actions de masse -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0" style="border-radius: 16px; background: white; min-width: 380px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 sélectionnée(s)</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massTransferBtn" class="btn btn-info flex-fill" style="display: none;">
                        <i class="feather-users me-2"></i>
                        <span id="massTransferText">Transférer</span>
                    </button>
                    
                    <button type="button" id="massActivateBtn" class="btn btn-success flex-fill" style="display: none;">
                        <i class="feather-eye me-2"></i>Activer <span id="activateCount"></span>
                    </button>
                    
                    <button type="button" id="massDeactivateBtn" class="btn btn-warning flex-fill" style="display: none;">
                        <i class="feather-eye-off me-2"></i>Désactiver <span id="deactivateCount"></span>
                    </button>

                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                        <i class="feather-edit me-2"></i>Modifier <span id="editCount"></span>
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals de confirmation -->
    <div class="modal fade" id="massActivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Activer <strong id="massActivateCount">0</strong> classe(s) ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massActivateForm" method="POST" action="{{ route('admin.classes.mass.activate') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="class_ids" id="massActivateIds">
                        <button type="submit" class="btn btn-success">Activer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="massDeactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Désactiver <strong id="massDeactivateCount">0</strong> classe(s) ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeactivateForm" method="POST" action="{{ route('admin.classes.mass.deactivate') }}">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="class_ids" id="massDeactivateIds">
                        <button type="submit" class="btn btn-warning">Désactiver</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="activateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Activer la classe <strong id="activateClassName"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="activateForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">Activer</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deactivateModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-warning">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Désactiver la classe <strong id="deactivateClassName"></strong> ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deactivateForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-warning">Désactiver</button>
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

        .fs-10 { font-size: 10px; }
        .fs-12 { font-size: 12px; }
        .fs-13 { font-size: 13px; }
        .fs-24 { font-size: 24px; }
        .fs-40 { font-size: 40px; }

        .btn-primary { background-color: #3454d1; border-color: #3454d1; }
        td { vertical-align: middle; }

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

        .pagination { margin-bottom: 0; gap: 5px; }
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
        .progress-bar { border-radius: 10px; }

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            color: #212529;
            font-size: 0.875rem;
        }
        .dropdown-menu button.dropdown-item:hover {
            color: #1e2125;
            background-color: #f8f9fa;
        }

        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // Autocomplétion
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
                        url: '{{ route('admin.classes.search') }}',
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
                            <i class="feather-search me-2"></i>Aucun résultat
                        </div>
                    `).show();
                    return;
                }

                let html = '';
                results.forEach(function(classe) {
                    const statutBadgeClass = classe.active ?
                        'badge bg-soft-success text-success ms-2' :
                        'badge bg-soft-danger text-danger ms-2';
                    const statutLibelle = classe.active ? 'Active' : 'Inactive';

                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${classe.id}" 
                           data-nom="${classe.nom}"
                           data-code="${classe.code}">
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${classe.nom} ${classe.section_lettre ? ' - ' + classe.section_lettre : ''}</strong>
                                    <small><span class="badge bg-soft-primary text-primary">${classe.code || ''}</span></small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">${classe.niveau || ''}</small>
                                    <span class="${statutBadgeClass}">${statutLibelle}</span>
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
                const searchTerm = $(this).data('nom');
                searchInput.val(searchTerm);
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.classes.index') }}?search=' + encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.classes.index') }}?search=' + encodeURIComponent(searchTerm);
                    }
                }
            });

            // Filtres
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.classes.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut !== '') params.push('active=' + encodeURIComponent(statut));

                const etablissement = $('#etablissementFilter').val();
                if (etablissement) params.push('etablissement_id=' + encodeURIComponent(etablissement));

                const niveau = $('#niveauFilter').val();
                if (niveau) params.push('niveau_id=' + encodeURIComponent(niveau));

                // 👈 AJOUT DU FILTRE OPTION
                const option = $('#optionFilter').val();
                if (option) params.push('option_id=' + encodeURIComponent(option));

                window.location.href = params.length > 0 ? url + params.join('&') : '{{ route('admin.classes.index') }}';
            });

            // Sélection de masse
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const massActivateBtn = $('#massActivateBtn');
            const massDeactivateBtn = $('#massDeactivateBtn');
            const massEditBtn = $('#massEditBtn');
            const massTransferBtn = $('#massTransferBtn');
            const massTransferText = $('#massTransferText');
            const activateCount = $('#activateCount');
            const deactivateCount = $('#deactivateCount');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');

            function updateMassActions() {
                const checkedCheckboxes = $('.class-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actives = 0;
                    let inactives = 0;
                    let firstActiveClass = null;
                    let firstActiveClassName = '';

                    checkedCheckboxes.each(function() {
                        const statut = $(this).data('statut');
                        const className = $(this).data('nom');
                        const classId = $(this).val();
                        
                        if (statut === 'actif') {
                            actives++;
                            if (!firstActiveClass) {
                                firstActiveClass = classId;
                                firstActiveClassName = className;
                            }
                        } else {
                            inactives++;
                        }
                    });

                    selectedCountBadge.text(`${count} sélectionnée(s)`);

                    if (actives > 0 && inactives > 0) {
                        massActivateBtn.hide();
                        massDeactivateBtn.hide();
                        massEditBtn.hide();
                        massTransferBtn.hide();
                    } else if (actives > 0) {
                        massActivateBtn.hide();
                        massDeactivateBtn.show();
                        deactivateCount.text(actives);
                        massEditBtn.show();
                        editCount.text(count);
                        
                        if (firstActiveClass) {
                            massTransferBtn.show();
                            massTransferText.text(`Transférer (${firstActiveClassName})`);
                            massTransferBtn.data('class-id', firstActiveClass);
                            massTransferBtn.data('class-name', firstActiveClassName);
                        }
                    } else if (inactives > 0) {
                        massActivateBtn.show();
                        activateCount.text(inactives);
                        massDeactivateBtn.hide();
                        massEditBtn.show();
                        editCount.text(count);
                        massTransferBtn.hide();
                    }

                    massActionsFab.show();
                    $('tr').removeClass('table-active');
                    checkedCheckboxes.closest('tr').addClass('table-active');
                } else {
                    massActionsFab.hide();
                    $('tr').removeClass('table-active');
                }
            }

            selectAllCheckbox.on('change', function() {
                $('.class-checkbox').prop('checked', $(this).prop('checked'));
                updateMassActions();
            });

            $(document).on('change', '.class-checkbox', function() {
                const allChecked = $('.class-checkbox:checked').length === $('.class-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.class-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // Transfert
            massTransferBtn.on('click', function() {
                const classId = $(this).data('class-id');
                const className = $(this).data('class-name');

                if (!classId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Sélectionnez une classe active'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Transfert',
                    html: `<p>Transférer les élèves de <strong>${className}</strong> ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Transférer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/admin/classes/transfer-form/' + classId;
                    }
                });
            });

            $(document).on('click', '.transfer-class', function(e) {
                e.preventDefault();
                const classId = $(this).data('id');
                const className = $(this).data('name');
                const elevesCount = $(this).data('eleves');

                Swal.fire({
                    title: 'Transfert',
                    html: `<p>Transférer les <strong>${elevesCount} élève(s)</strong> de <strong>${className}</strong> ?</p>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Transférer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '/admin/classes/transfer-form/' + classId;
                    }
                });
            });

            // Activation/Désactivation multiple
            massActivateBtn.on('click', function() {
                const selectedIds = [];
                $('.class-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                $('#massActivateCount').text(selectedIds.length);
                $('#massActivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massActivateModal')).show();
            });

            massDeactivateBtn.on('click', function() {
                const selectedIds = [];
                let hasStudents = false;
                
                $('.class-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                    if (parseInt($(this).data('eleves') || 0) > 0) {
                        hasStudents = true;
                    }
                });

                if (hasStudents) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Impossible',
                        text: 'Certaines classes contiennent des élèves'
                    });
                    return;
                }

                $('#massDeactivateCount').text(selectedIds.length);
                $('#massDeactivateIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDeactivateModal')).show();
            });

            // Modification multiple
            massEditBtn.on('click', function(e) {
                e.preventDefault();
                const selectedIds = [];
                $('.class-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Sélectionnez au moins une classe'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Chargement...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                window.location.href = '/admin/classes/edit-multiple?ids=' + selectedIds.join(',');
            });

            // Activation individuelle
            $(document).on('click', '.activate-class', function(e) {
                e.preventDefault();
                const classId = $(this).data('id');
                const className = $(this).data('name');

                $('#activateClassName').text(className);
                $('#activateForm').attr('action', '/admin/classes/activer/' + classId);
                new bootstrap.Modal(document.getElementById('activateModal')).show();
            });

            // Désactivation individuelle
            $(document).on('click', '.archive-class', function(e) {
                e.preventDefault();
                const classId = $(this).data('id');
                const className = $(this).data('name');
                const elevesCount = $(this).data('eleves') || 0;

                if (elevesCount > 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Impossible',
                        html: `Cette classe contient ${elevesCount} élève(s)`,
                        confirmButtonText: 'Transférer',
                        showCancelButton: true,
                        cancelButtonText: 'Annuler'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/admin/classes/transfer-form/' + classId;
                        }
                    });
                    return;
                }

                $('#deactivateClassName').text(className);
                $('#deactivateForm').attr('action', '/admin/classes/desactiver/' + classId);
                new bootstrap.Modal(document.getElementById('deactivateModal')).show();
            });

            // Suppression
            $('.delete-class-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Confirmation',
                    html: '<p>Supprimer cette classe ?</p><p class="text-danger"><small>Action irréversible</small></p>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Supprimer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush