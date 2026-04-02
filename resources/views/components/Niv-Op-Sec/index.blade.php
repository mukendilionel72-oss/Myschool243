@extends('base')

@section('title')
    Structure pédagogique - Niveaux, Sections & Options - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Structure pédagogique</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Structure pédagogique</li>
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
                    <div class="col-xxl-4 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-layers fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['niveaux'] ?? 0 }}</h2>
                                        <span class="text-muted">Niveaux scolaires</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-primary text-primary">
                                        <i class="feather-tag me-1"></i>{{ count($stats['categories'] ?? []) }} catégorie(s)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-grid fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['sections'] ?? 0 }}</h2>
                                        <span class="text-muted">Sections</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-layers me-1"></i>
                                        Divisions pédagogiques
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-4 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-cpu fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['options'] ?? 0 }}</h2>
                                        <span class="text-muted">Options</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Spécialisations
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

                    <!-- [ Onglets ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <ul class="nav nav-tabs card-header-tabs" id="structureTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link {{ $activeTab == 'niveaux' ? 'active' : '' }}" id="niveaux-tab"
                                            data-bs-toggle="tab" href="#niveaux" role="tab">
                                            <i class="feather-layers me-2"></i>
                                            Niveaux scolaires
                                            <span class="badge bg-primary ms-2">{{ $niveaux->total() }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ $activeTab == 'sections' ? 'active' : '' }}" id="sections-tab"
                                            data-bs-toggle="tab" href="#sections" role="tab">
                                            <i class="feather-grid me-2"></i>
                                            Sections
                                            <span class="badge bg-primary ms-2">{{ $sections->total() }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link {{ $activeTab == 'options' ? 'active' : '' }}" id="options-tab"
                                            data-bs-toggle="tab" href="#options" role="tab">
                                            <i class="feather-cpu me-2"></i>
                                            Options
                                            <span class="badge bg-primary ms-2">{{ $options->total() }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <div class="card-body">
                                <div class="tab-content" id="structureTabsContent">

                                    <!-- ============ ONGLET 1: NIVEAUX SCOLAIRES ============ -->
                                    <div class="tab-pane fade {{ $activeTab == 'niveaux' ? 'show active' : '' }}"
                                        id="niveaux" role="tabpanel">

                                        <!-- Filtres pour les niveaux -->
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-5">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0">
                                                        <i class="feather-search text-muted"></i>
                                                    </span>
                                                    <input type="text" id="searchNiveaux"
                                                        class="form-control border-start-0"
                                                        placeholder="Rechercher un niveau..."
                                                        value="{{ request('search_niveaux') ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <select id="categorieFilter" class="form-select">
                                                    <option value="">Toutes catégories</option>
                                                    @foreach ($categories as $key => $categorie)
                                                        <option value="{{ $key }}"
                                                            {{ request('categorie') == $key ? 'selected' : '' }}>
                                                            {{ $categorie }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-2">
                                                <button id="applyNiveauxFilters" class="btn btn-primary w-100">
                                                    <i class="feather-filter me-2"></i>Filtrer
                                                </button>
                                            </div>
                                            <div class="col-md-2">
                                                <button id="resetNiveauxFilters" class="btn btn-secondary w-100">
                                                    <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                                </button>
                                            </div>
                                            <div class="col-md-12 text-end mt-3">
                                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createNiveauModal">
                                                    <i class="feather-plus me-2"></i>Nouveau niveau
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tableau des niveaux -->
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Code</th>
                                                        <th>Nom</th>
                                                        <th>Catégorie</th>
                                                        <th>Ordre</th>
                                                        <th class="text-center">Classes</th>
                                                        <th class="text-end">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($niveaux as $niveau)
                                                        <tr id="niveau-row-{{ $niveau->id }}">
                                                            <td>
                                                                <span class="badge bg-primary">{{ $niveau->code }}</span>
                                                            </td>
                                                            <td>{{ $niveau->nom }}</td>
                                                            <td>
                                                                @php
                                                                    $couleur = match ($niveau->categorie) {
                                                                        'Maternelle' => 'info',
                                                                        'Primaire' => 'success',
                                                                        'Secondaire' => 'primary',
                                                                        'Superieur' => 'warning',
                                                                        default => 'secondary',
                                                                    };
                                                                @endphp
                                                                <span
                                                                    class="badge bg-soft-{{ $couleur }} text-{{ $couleur }}">
                                                                    {{ $niveau->categorie_libelle ?? $niveau->categorie }}
                                                                </span>
                                                            </td>
                                                            <td>{{ $niveau->ordre }}</td>
                                                            <td class="text-center">
                                                                <span
                                                                    class="badge bg-info">{{ $niveau->classes_count }}</span>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="dropdown">
                                                                    <a href="javascript:void(0);"
                                                                        class="avatar-text avatar-sm"
                                                                        data-bs-toggle="dropdown">
                                                                        <i class="feather-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item view-niveau"
                                                                            data-id="{{ $niveau->id }}"
                                                                            data-code="{{ $niveau->code }}"
                                                                            data-nom="{{ $niveau->nom }}"
                                                                            data-categorie="{{ $niveau->categorie }}"
                                                                            data-ordre="{{ $niveau->ordre }}"
                                                                            data-classes-count="{{ $niveau->classes_count }}">
                                                                            <i class="feather-eye me-2"></i>Détails
                                                                        </a>
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item edit-niveau"
                                                                            data-id="{{ $niveau->id }}"
                                                                            data-code="{{ $niveau->code }}"
                                                                            data-nom="{{ $niveau->nom }}"
                                                                            data-categorie="{{ $niveau->categorie }}"
                                                                            data-ordre="{{ $niveau->ordre }}">
                                                                            <i class="feather-edit me-2"></i>Modifier
                                                                        </a>
                                                                        @if ($niveau->classes_count == 0)
                                                                            <div class="dropdown-divider"></div>
                                                                            <button type="button"
                                                                                class="dropdown-item text-danger delete-niveau"
                                                                                data-id="{{ $niveau->id }}"
                                                                                data-nom="{{ $niveau->nom }}">
                                                                                <i
                                                                                    class="feather-trash-2 me-2"></i>Supprimer
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center py-5">
                                                                <div class="text-muted">
                                                                    <i class="feather-layers fs-40 mb-3 d-block"></i>
                                                                    <p class="mb-2 fw-semibold">Aucun niveau scolaire trouvé</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination des niveaux -->
                                        @if (method_exists($niveaux, 'links'))
                                            <div class="mt-3">
                                                {{ $niveaux->appends(['tab' => 'niveaux'])->links('pagination::bootstrap-5') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- ============ ONGLET 2: SECTIONS ============ -->
                                    <div class="tab-pane fade {{ $activeTab == 'sections' ? 'show active' : '' }}"
                                        id="sections" role="tabpanel">

                                        <!-- Filtres pour les sections -->
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-8">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0">
                                                        <i class="feather-search text-muted"></i>
                                                    </span>
                                                    <input type="text" id="searchSections"
                                                        class="form-control border-start-0"
                                                        placeholder="Rechercher une section..."
                                                        value="{{ request('search_sections') ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-2">
                                                <button id="applySectionsFilters" class="btn btn-primary w-100">
                                                    <i class="feather-filter me-2"></i>Filtrer
                                                </button>
                                            </div>
                                            <div class="col-md-2">
                                                <button id="resetSectionsFilters" class="btn btn-secondary w-100">
                                                    <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                                </button>
                                            </div>
                                            <div class="col-md-12 text-end mt-3">
                                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createSectionModal">
                                                    <i class="feather-plus me-2"></i>Nouvelle section
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tableau des sections -->
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Code</th>
                                                        <th>Nom</th>
                                                        <th>Description</th>
                                                        <th class="text-center">Options</th>
                                                        <th class="text-end">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($sections as $section)
                                                        <tr id="section-row-{{ $section->id }}">
                                                            <td>
                                                                <span
                                                                    class="badge bg-info">{{ $section->code_section }}</span>
                                                            </td>
                                                            <td>{{ $section->nom_section }}</td>
                                                            <td>{{ Str::limit($section->description ?? '-', 30) }}</td>
                                                            <td class="text-center">
                                                                <span
                                                                    class="badge bg-primary">{{ $section->options_count }}</span>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="dropdown">
                                                                    <a href="javascript:void(0);"
                                                                        class="avatar-text avatar-sm"
                                                                        data-bs-toggle="dropdown">
                                                                        <i class="feather-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item view-section"
                                                                            data-id="{{ $section->id }}"
                                                                            data-code="{{ $section->code_section }}"
                                                                            data-nom="{{ $section->nom_section }}"
                                                                            data-description="{{ $section->description }}"
                                                                            data-options-count="{{ $section->options_count }}">
                                                                            <i class="feather-eye me-2"></i>Détails
                                                                        </a>
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item edit-section"
                                                                            data-id="{{ $section->id }}"
                                                                            data-code="{{ $section->code_section }}"
                                                                            data-nom="{{ $section->nom_section }}"
                                                                            data-description="{{ $section->description }}">
                                                                            <i class="feather-edit me-2"></i>Modifier
                                                                        </a>
                                                                        @if ($section->options_count == 0)
                                                                            <div class="dropdown-divider"></div>
                                                                            <button type="button"
                                                                                class="dropdown-item text-danger delete-section"
                                                                                data-id="{{ $section->id }}"
                                                                                data-nom="{{ $section->nom_section }}">
                                                                                <i
                                                                                    class="feather-trash-2 me-2"></i>Supprimer
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="5" class="text-center py-5">
                                                                <div class="text-muted">
                                                                    <i class="feather-grid fs-40 mb-3 d-block"></i>
                                                                    <p class="mb-2 fw-semibold">Aucune section trouvée</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination des sections -->
                                        @if (method_exists($sections, 'links'))
                                            <div class="mt-3">
                                                {{ $sections->appends(['tab' => 'sections'])->links('pagination::bootstrap-5') }}
                                            </div>
                                        @endif
                                    </div>

                                    <!-- ============ ONGLET 3: OPTIONS ============ -->
                                    <div class="tab-pane fade {{ $activeTab == 'options' ? 'show active' : '' }}"
                                        id="options" role="tabpanel">

                                        <!-- Filtres pour les options -->
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-4">
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0">
                                                        <i class="feather-search text-muted"></i>
                                                    </span>
                                                    <input type="text" id="searchOptions"
                                                        class="form-control border-start-0"
                                                        placeholder="Rechercher une option..."
                                                        value="{{ request('search_options') ?? '' }}">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <select id="sectionFilter" class="form-select">
                                                    <option value="">Toutes sections</option>
                                                    @foreach ($sectionsList as $section)
                                                        <option value="{{ $section->id }}"
                                                            {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                                            {{ $section->nom_section }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <button id="applyOptionsFilters" class="btn btn-primary w-100">
                                                    <i class="feather-filter me-2"></i>Filtrer
                                                </button>
                                            </div>
                                            <div class="col-md-2">
                                                <button id="resetOptionsFilters" class="btn btn-secondary w-100">
                                                    <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                                </button>
                                            </div>
                                            <div class="col-md-12 text-end mt-3">
                                                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#createOptionModal">
                                                    <i class="feather-plus me-2"></i>Nouvelle option
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Tableau des options -->
                                        <div class="table-responsive">
                                            <table class="table table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>Code</th>
                                                        <th>Nom</th>
                                                        <th>Section</th>
                                                        <th class="text-center">Classes</th>
                                                        <th class="text-center">Matières</th>
                                                        <th class="text-end">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @forelse($options as $option)
                                                        <tr id="option-row-{{ $option->id }}">
                                                            <td>
                                                                <span
                                                                    class="badge bg-warning">{{ $option->code_option }}</span>
                                                            </td>
                                                            <td>{{ $option->nom_option }}</td>
                                                            <td>{{ $option->section->nom_section ?? '-' }}</td>
                                                            <td class="text-center">
                                                                <span
                                                                    class="badge bg-success">{{ $option->classes_count }}</span>
                                                            </td>
                                                            <td class="text-center">
                                                                <span
                                                                    class="badge bg-info">{{ $option->matieres_count }}</span>
                                                            </td>
                                                            <td class="text-end">
                                                                <div class="dropdown">
                                                                    <a href="javascript:void(0);"
                                                                        class="avatar-text avatar-sm"
                                                                        data-bs-toggle="dropdown">
                                                                        <i class="feather-more-vertical"></i>
                                                                    </a>
                                                                    <div class="dropdown-menu dropdown-menu-end">
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item view-option"
                                                                            data-id="{{ $option->id }}"
                                                                            data-code="{{ $option->code_option }}"
                                                                            data-nom="{{ $option->nom_option }}"
                                                                            data-description="{{ $option->description }}"
                                                                            data-section="{{ $option->section->nom_section ?? '-' }}"
                                                                            data-classes-count="{{ $option->classes_count }}"
                                                                            data-matieres-count="{{ $option->matieres_count }}">
                                                                            <i class="feather-eye me-2"></i>Détails
                                                                        </a>
                                                                        <a href="javascript:void(0);"
                                                                            class="dropdown-item edit-option"
                                                                            data-id="{{ $option->id }}"
                                                                            data-code="{{ $option->code_option }}"
                                                                            data-nom="{{ $option->nom_option }}"
                                                                            data-description="{{ $option->description }}"
                                                                            data-section-id="{{ $option->section_id }}">
                                                                            <i class="feather-edit me-2"></i>Modifier
                                                                        </a>
                                                                        @if ($option->classes_count == 0 && $option->matieres_count == 0)
                                                                            <div class="dropdown-divider"></div>
                                                                            <button type="button"
                                                                                class="dropdown-item text-danger delete-option"
                                                                                data-id="{{ $option->id }}"
                                                                                data-nom="{{ $option->nom_option }}">
                                                                                <i
                                                                                    class="feather-trash-2 me-2"></i>Supprimer
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @empty
                                                        <tr>
                                                            <td colspan="6" class="text-center py-5">
                                                                <div class="text-muted">
                                                                    <i class="feather-cpu fs-40 mb-3 d-block"></i>
                                                                    <p class="mb-2 fw-semibold">Aucune option trouvée</p>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    @endforelse
                                                </tbody>
                                            </table>
                                        </div>

                                        <!-- Pagination des options -->
                                        @if (method_exists($options, 'links'))
                                            <div class="mt-3">
                                                {{ $options->appends(['tab' => 'options'])->links('pagination::bootstrap-5') }}
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Onglets ] end -->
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

    <!-- ============ MODAL CRÉATION NIVEAU ============ -->
    <div class="modal fade" id="createNiveauModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-plus-circle me-2"></i>
                        Nouveau niveau scolaire
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createNiveauForm" method="POST"
                    action="{{ route('admin.structure-pedagogique.niveaux.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- CODE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="text" name="code" id="niveau_code" class="form-control">
                            </div>
                            
                            <!-- ORDRE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="number" name="ordre" id="niveau_ordre" class="form-control">
                            </div>
                            
                            <!-- ÉTABLISSEMENT - Caché mais nécessaire -->
                            <div class="col-12 d-none" id="niveau_etablissement_container">
                                <select name="etablissement_id" id="niveau_etablissement_id" class="form-select">
                                    @foreach ($etablissements as $etab)
                                        <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- NOM - Visible pour l'utilisateur -->
                            <div class="col-12">
                                <label class="form-label">Nom du niveau <span class="text-danger">*</span></label>
                                <input type="text" name="nom" id="niveau_nom" class="form-control"
                                    placeholder="Ex: Première primaire" required>
                                <small class="text-muted">Le code sera généré automatiquement</small>
                            </div>
                            
                            <!-- CATÉGORIE - Visible pour l'utilisateur -->
                            <div class="col-12">
                                <label class="form-label">Catégorie <span class="text-danger">*</span></label>
                                <select name="categorie" id="niveau_categorie" class="form-select" required>
                                    <option value="">Sélectionner une catégorie</option>
                                    @foreach ($categories as $key => $categorie)
                                        <option value="{{ $key }}">{{ $categorie }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer le niveau</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL MODIFICATION NIVEAU ============ -->
    <div class="modal fade" id="editNiveauModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-edit me-2"></i>
                        Modifier niveau
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editNiveauForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- CODE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="text" name="code" id="edit_niveau_code" class="form-control" required>
                            </div>
                            
                            <!-- ORDRE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="number" name="ordre" id="edit_niveau_ordre" class="form-control" required>
                            </div>
                            
                            <!-- NOM - Visible -->
                            <div class="col-12">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom" id="edit_niveau_nom" class="form-control" required>
                            </div>
                            
                            <!-- CATÉGORIE - Visible -->
                            <div class="col-12">
                                <label class="form-label">Catégorie <span class="text-danger">*</span></label>
                                <select name="categorie" id="edit_niveau_categorie" class="form-select" required>
                                    @foreach ($categories as $key => $categorie)
                                        <option value="{{ $key }}">{{ $categorie }}</option>
                                    @endforeach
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

    <!-- ============ MODAL CRÉATION SECTION ============ -->
    <div class="modal fade" id="createSectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-plus-circle me-2"></i>
                        Nouvelle section
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createSectionForm" method="POST"
                    action="{{ route('admin.structure-pedagogique.sections.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- CODE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="text" name="code_section" id="section_code" class="form-control">
                            </div>
                            
                            <!-- ÉTABLISSEMENT - Caché mais nécessaire -->
                            <div class="col-12 d-none" id="section_etablissement_container">
                                <select name="etablissement_id" id="section_etablissement_id" class="form-select">
                                    @foreach ($etablissements as $etab)
                                        <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- NOM - Visible -->
                            <div class="col-12">
                                <label class="form-label">Nom de la section <span class="text-danger">*</span></label>
                                <input type="text" name="nom_section" id="section_nom" class="form-control"
                                    placeholder="Ex: Scientifique" required>
                                <small class="text-muted">Le code sera généré automatiquement</small>
                            </div>
                            
                            <!-- DESCRIPTION - Visible -->
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="section_description" class="form-control" rows="2"
                                    placeholder="Description de la section..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer la section</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL MODIFICATION SECTION ============ -->
    <div class="modal fade" id="editSectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-edit me-2"></i>
                        Modifier section
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editSectionForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- CODE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="text" name="code_section" id="edit_section_code" class="form-control" required>
                            </div>
                            
                            <!-- NOM - Visible -->
                            <div class="col-12">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom_section" id="edit_section_nom" class="form-control" required>
                            </div>
                            
                            <!-- DESCRIPTION - Visible -->
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="edit_section_description" class="form-control" rows="2"></textarea>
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

    <!-- ============ MODAL CRÉATION OPTION ============ -->
    <div class="modal fade" id="createOptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-plus-circle me-2"></i>
                        Nouvelle option
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createOptionForm" method="POST"
                    action="{{ route('admin.structure-pedagogique.options.store') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- CODE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="text" name="code_option" id="option_code" class="form-control">
                            </div>
                            
                            <!-- ÉTABLISSEMENT - Caché mais nécessaire -->
                            <div class="col-12 d-none" id="option_etablissement_container">
                                <select name="etablissement_id" id="option_etablissement_id" class="form-select">
                                    @foreach ($etablissements as $etab)
                                        <option value="{{ $etab->id }}">{{ $etab->nom }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- NOM - Visible -->
                            <div class="col-12">
                                <label class="form-label">Nom de l'option <span class="text-danger">*</span></label>
                                <input type="text" name="nom_option" id="option_nom" class="form-control"
                                    placeholder="Ex: Bio-Chimie" required>
                                <small class="text-muted">Le code sera généré automatiquement</small>
                            </div>
                            
                            <!-- SECTION - Visible -->
                            <div class="col-12">
                                <label class="form-label">Section <span class="text-danger">*</span></label>
                                <select name="section_id" id="option_section_id" class="form-select" required>
                                    <option value="">Sélectionner une section</option>
                                    @foreach ($sectionsList as $section)
                                        <option value="{{ $section->id }}">{{ $section->nom_section }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- DESCRIPTION - Visible -->
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="option_description" class="form-control" rows="2"
                                    placeholder="Description de l'option..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer l'option</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL MODIFICATION OPTION ============ -->
    <div class="modal fade" id="editOptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-edit me-2"></i>
                        Modifier option
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editOptionForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="row g-3">
                            <!-- CODE - Caché mais nécessaire -->
                            <div class="col-md-6 d-none">
                                <input type="text" name="code_option" id="edit_option_code" class="form-control" required>
                            </div>
                            
                            <!-- NOM - Visible -->
                            <div class="col-12">
                                <label class="form-label">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom_option" id="edit_option_nom" class="form-control" required>
                            </div>
                            
                            <!-- SECTION - Visible -->
                            <div class="col-12">
                                <label class="form-label">Section <span class="text-danger">*</span></label>
                                <select name="section_id" id="edit_option_section_id" class="form-select" required>
                                    @foreach ($sectionsList as $section)
                                        <option value="{{ $section->id }}">{{ $section->nom_section }}</option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- DESCRIPTION - Visible -->
                            <div class="col-12">
                                <label class="form-label">Description</label>
                                <textarea name="description" id="edit_option_description" class="form-control" rows="2"></textarea>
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

    <!-- ============ MODAL VISUALISATION NIVEAU ============ -->
    <div class="modal fade" id="viewNiveauModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h5 class="modal-title fs-6">
                        <i class="feather-layers me-2"></i>
                        Détails du niveau
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="text-center mb-3">
                        <span class="badge bg-primary" id="view_niveau_code"
                            style="font-size: 1.2rem; padding: 8px 15px;"></span>
                    </div>
                    <table class="table table-sm">
                        <tr>
                            <th style="width: 40%;">Nom :</th>
                            <td id="view_niveau_nom"></td>
                        </tr>
                        <tr>
                            <th>Catégorie :</th>
                            <td id="view_niveau_categorie"></td>
                        </tr>
                        <tr>
                            <th>Ordre :</th>
                            <td id="view_niveau_ordre"></td>
                        </tr>
                        <tr>
                            <th>Classes :</th>
                            <td id="view_niveau_classes"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-sm btn-primary" id="view_niveau_edit">Modifier</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL VISUALISATION SECTION ============ -->
    <div class="modal fade" id="viewSectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h5 class="modal-title fs-6">
                        <i class="feather-grid me-2"></i>
                        Détails de la section
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <table class="table table-sm">
                        <tr>
                            <th style="width: 40%;">Code :</th>
                            <td id="view_section_code"></td>
                        </tr>
                        <tr>
                            <th>Nom :</th>
                            <td id="view_section_nom"></td>
                        </tr>
                        <tr>
                            <th>Description :</th>
                            <td id="view_section_description"></td>
                        </tr>
                        <tr>
                            <th>Options :</th>
                            <td id="view_section_options"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-sm btn-primary" id="view_section_edit">Modifier</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL VISUALISATION OPTION ============ -->
    <div class="modal fade" id="viewOptionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 500px;">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h5 class="modal-title fs-6">
                        <i class="feather-cpu me-2"></i>
                        Détails de l'option
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <table class="table table-sm">
                        <tr>
                            <th style="width: 40%;">Code :</th>
                            <td id="view_option_code"></td>
                        </tr>
                        <tr>
                            <th>Nom :</th>
                            <td id="view_option_nom"></td>
                        </tr>
                        <tr>
                            <th>Section :</th>
                            <td id="view_option_section"></td>
                        </tr>
                        <tr>
                            <th>Description :</th>
                            <td id="view_option_description"></td>
                        </tr>
                        <tr>
                            <th>Classes :</th>
                            <td id="view_option_classes"></td>
                        </tr>
                        <tr>
                            <th>Matières :</th>
                            <td id="view_option_matieres"></td>
                        </tr>
                    </table>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-sm btn-primary" id="view_option_edit">Modifier</button>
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

        .fs-12 {
            font-size: 12px;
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

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1.5rem;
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

        .nav-tabs .nav-link .badge {
            font-size: 0.7rem;
        }

        td {
            vertical-align: middle;
        }

        /* Style pour les champs cachés */
        .d-none {
            display: none !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // ============================================
            // CONFIGURATION INITIALE SELON LE RÔLE
            // ============================================
            const estSuperAdmin = {{ Auth::user()->estSuperAdmin() ? 'true' : 'false' }};
            const etablissementId = {{ Auth::user()->estSuperAdmin() ? 'null' : Auth::user()->personne->etablissement_id }};

            // Configuration des champs d'établissement selon le rôle
            function configurerChampEtablissement(selectId) {
                if (!estSuperAdmin) {
                    // Admin école : forcer la valeur (le champ est déjà caché)
                    $(selectId).val(etablissementId);
                }
                // Super admin : le champ reste caché mais on le valorise avec le premier élément
                else {
                    const firstOption = $(selectId + ' option:first').val();
                    if (firstOption) {
                        $(selectId).val(firstOption);
                    }
                }
            }

            // Appliquer la configuration
            configurerChampEtablissement('#niveau_etablissement_id');
            configurerChampEtablissement('#section_etablissement_id');
            configurerChampEtablissement('#option_etablissement_id');

            // ============================================
            // FONCTION DE GÉNÉRATION DE CODE
            // ============================================
            function genererCode(nom) {
                if (!nom || nom.trim() === '') return '';

                nom = nom.trim();

                const accents = {
                    'é': 'e', 'è': 'e', 'ê': 'e', 'ë': 'e',
                    'à': 'a', 'â': 'a', 'ä': 'a',
                    'î': 'i', 'ï': 'i',
                    'ô': 'o', 'ö': 'o',
                    'ù': 'u', 'û': 'u', 'ü': 'u',
                    'ç': 'c'
                };

                let nomClean = nom.split('').map(c => accents[c] || c).join('');
                const mots = nomClean.split(' ');

                if (mots.length === 1) {
                    return mots[0].substring(0, 6).toLowerCase();
                }

                const premier = mots[0].substring(0, 4).toLowerCase();
                const deuxieme = mots[1].substring(0, 3).toLowerCase();

                return premier + '-' + deuxieme;
            }

            // ============================================
            // FONCTION POUR RÉCUPÉRER LE PROCHAIN ORDRE
            // ============================================
            function getProchainOrdre(etablissementId, categorie, callback) {
                let url = '{{ route("admin.structure-pedagogique.prochain-ordre") }}';
                let params = [];
                
                if (etablissementId) {
                    params.push('etablissement_id=' + etablissementId);
                }
                
                if (categorie) {
                    params.push('categorie=' + categorie);
                }
                
                if (params.length > 0) {
                    url += '?' + params.join('&');
                }
                
                $.get(url, function(data) {
                    callback(data.ordre);
                }).fail(function() {
                    callback(10);
                });
            }

            // ============================================
            // GÉNÉRATION AUTOMATIQUE POUR LES NIVEAUX
            // ============================================
            
            // Génération du code à partir du nom
            $('#niveau_nom').on('input', function() {
                const nom = $(this).val();
                const code = genererCode(nom);
                $('#niveau_code').val(code);
            });

            // Mise à jour de l'ordre quand la catégorie change
            $('#niveau_categorie').on('change', function() {
                const categorie = $(this).val();
                const etabId = $('#niveau_etablissement_id').val();
                
                if (etabId && categorie) {
                    getProchainOrdre(etabId, categorie, function(ordre) {
                        $('#niveau_ordre').val(ordre);
                    });
                }
            });

            // Initialisation quand le modal s'ouvre
            $('#createNiveauModal').on('show.bs.modal', function() {
                const etabId = $('#niveau_etablissement_id').val();
                
                $('#niveau_nom').val('');
                $('#niveau_code').val('');
                $('#niveau_categorie').val('');
                $('#niveau_ordre').val('');
                
                if (etabId) {
                    getProchainOrdre(etabId, null, function(ordre) {
                        $('#niveau_ordre').val(ordre);
                    });
                }
            });

            // ============================================
            // GÉNÉRATION AUTOMATIQUE POUR LES SECTIONS
            // ============================================
            $('#section_nom').on('input', function() {
                const nom = $(this).val();
                const code = genererCode(nom).toUpperCase();
                $('#section_code').val(code);
            });

            $('#createSectionModal').on('show.bs.modal', function() {
                $('#section_nom').val('');
                $('#section_code').val('');
                $('#section_description').val('');
            });

            // ============================================
            // GÉNÉRATION AUTOMATIQUE POUR LES OPTIONS
            // ============================================
            $('#option_nom').on('input', function() {
                const nom = $(this).val();
                const code = genererCode(nom).toUpperCase();
                $('#option_code').val(code);
            });

            $('#createOptionModal').on('show.bs.modal', function() {
                $('#option_nom').val('');
                $('#option_code').val('');
                $('#option_description').val('');
                $('#option_section_id').val('');
            });

            // ============================================
            // GESTION DES ONGLETS
            // ============================================
            @if (request('tab'))
                $('#structureTabs a[href="#{{ request('tab') }}"]').tab('show');
            @endif

            // ============================================
            // FILTRES NIVEAUX
            // ============================================
            $('#applyNiveauxFilters').on('click', function() {
                let url = '{{ route('admin.structure-pedagogique.index') }}?tab=niveaux';
                const params = [];

                const search = $('#searchNiveaux').val().trim();
                if (search) params.push('search_niveaux=' + encodeURIComponent(search));

                const categorie = $('#categorieFilter').val();
                if (categorie) params.push('categorie=' + encodeURIComponent(categorie));

                if (params.length > 0) {
                    window.location.href = url + '&' + params.join('&');
                } else {
                    window.location.href = url;
                }
            });

            $('#resetNiveauxFilters').on('click', function() {
                $('#searchNiveaux').val('');
                $('#categorieFilter').val('');
                window.location.href = '{{ route('admin.structure-pedagogique.index') }}?tab=niveaux';
            });

            // ============================================
            // FILTRES SECTIONS
            // ============================================
            $('#applySectionsFilters').on('click', function() {
                let url = '{{ route('admin.structure-pedagogique.index') }}?tab=sections';
                const params = [];

                const search = $('#searchSections').val().trim();
                if (search) params.push('search_sections=' + encodeURIComponent(search));

                if (params.length > 0) {
                    window.location.href = url + '&' + params.join('&');
                } else {
                    window.location.href = url;
                }
            });

            $('#resetSectionsFilters').on('click', function() {
                $('#searchSections').val('');
                window.location.href = '{{ route('admin.structure-pedagogique.index') }}?tab=sections';
            });

            // ============================================
            // FILTRES OPTIONS
            // ============================================
            $('#applyOptionsFilters').on('click', function() {
                let url = '{{ route('admin.structure-pedagogique.index') }}?tab=options';
                const params = [];

                const search = $('#searchOptions').val().trim();
                if (search) params.push('search_options=' + encodeURIComponent(search));

                const section = $('#sectionFilter').val();
                if (section) params.push('section_id=' + encodeURIComponent(section));

                if (params.length > 0) {
                    window.location.href = url + '&' + params.join('&');
                } else {
                    window.location.href = url;
                }
            });

            $('#resetOptionsFilters').on('click', function() {
                $('#searchOptions').val('');
                $('#sectionFilter').val('');
                window.location.href = '{{ route('admin.structure-pedagogique.index') }}?tab=options';
            });

            // ============================================
            // ENTREE RECHERCHE
            // ============================================
            $('#searchNiveaux, #searchSections, #searchOptions').on('keypress', function(e) {
                if (e.which === 13) {
                    if ($(this).is('#searchNiveaux')) $('#applyNiveauxFilters').click();
                    else if ($(this).is('#searchSections')) $('#applySectionsFilters').click();
                    else $('#applyOptionsFilters').click();
                }
            });

            // ============================================
            // MODAL VISUALISATION NIVEAU
            // ============================================
            $(document).on('click', '.view-niveau', function(e) {
                e.preventDefault();

                $('#view_niveau_code').text($(this).data('code'));
                $('#view_niveau_nom').text($(this).data('nom'));
                $('#view_niveau_categorie').text($(this).data('categorie'));
                $('#view_niveau_ordre').text($(this).data('ordre'));
                $('#view_niveau_classes').text($(this).data('classes-count') + ' classe(s)');

                $('#view_niveau_edit').data('id', $(this).data('id'));
                $('#view_niveau_edit').data('code', $(this).data('code'));
                $('#view_niveau_edit').data('nom', $(this).data('nom'));
                $('#view_niveau_edit').data('categorie', $(this).data('categorie'));
                $('#view_niveau_edit').data('ordre', $(this).data('ordre'));

                new bootstrap.Modal(document.getElementById('viewNiveauModal')).show();
            });

            // ============================================
            // MODAL VISUALISATION SECTION
            // ============================================
            $(document).on('click', '.view-section', function(e) {
                e.preventDefault();

                $('#view_section_code').text($(this).data('code'));
                $('#view_section_nom').text($(this).data('nom'));
                $('#view_section_description').text($(this).data('description') || '-');
                $('#view_section_options').text($(this).data('options-count') + ' option(s)');

                $('#view_section_edit').data('id', $(this).data('id'));
                $('#view_section_edit').data('code', $(this).data('code'));
                $('#view_section_edit').data('nom', $(this).data('nom'));
                $('#view_section_edit').data('description', $(this).data('description'));

                new bootstrap.Modal(document.getElementById('viewSectionModal')).show();
            });

            // ============================================
            // MODAL VISUALISATION OPTION
            // ============================================
            $(document).on('click', '.view-option', function(e) {
                e.preventDefault();

                $('#view_option_code').text($(this).data('code'));
                $('#view_option_nom').text($(this).data('nom'));
                $('#view_option_section').text($(this).data('section'));
                $('#view_option_description').text($(this).data('description') || '-');
                $('#view_option_classes').text($(this).data('classes-count') + ' classe(s)');
                $('#view_option_matieres').text($(this).data('matieres-count') + ' matière(s)');

                $('#view_option_edit').data('id', $(this).data('id'));
                $('#view_option_edit').data('code', $(this).data('code'));
                $('#view_option_edit').data('nom', $(this).data('nom'));
                $('#view_option_edit').data('section-id', $(this).data('section-id'));
                $('#view_option_edit').data('description', $(this).data('description'));

                new bootstrap.Modal(document.getElementById('viewOptionModal')).show();
            });

            // ============================================
            // ÉDITION DEPUIS MODAL VISUALISATION
            // ============================================
            $('#view_niveau_edit').on('click', function() {
                $('#viewNiveauModal').modal('hide');

                $('#edit_niveau_code').val($(this).data('code'));
                $('#edit_niveau_nom').val($(this).data('nom'));
                $('#edit_niveau_categorie').val($(this).data('categorie'));
                $('#edit_niveau_ordre').val($(this).data('ordre'));

                $('#editNiveauForm').attr('action', '{{ url('admin/structure-pedagogique/niveaux') }}/' +
                    $(this).data('id'));

                new bootstrap.Modal(document.getElementById('editNiveauModal')).show();
            });

            $('#view_section_edit').on('click', function() {
                $('#viewSectionModal').modal('hide');

                $('#edit_section_code').val($(this).data('code'));
                $('#edit_section_nom').val($(this).data('nom'));
                $('#edit_section_description').val($(this).data('description'));

                $('#editSectionForm').attr('action',
                    '{{ url('admin/structure-pedagogique/sections') }}/' + $(this).data('id'));

                new bootstrap.Modal(document.getElementById('editSectionModal')).show();
            });

            $('#view_option_edit').on('click', function() {
                $('#viewOptionModal').modal('hide');

                $('#edit_option_code').val($(this).data('code'));
                $('#edit_option_nom').val($(this).data('nom'));
                $('#edit_option_section_id').val($(this).data('section-id'));
                $('#edit_option_description').val($(this).data('description'));

                $('#editOptionForm').attr('action', '{{ url('admin/structure-pedagogique/options') }}/' +
                    $(this).data('id'));

                new bootstrap.Modal(document.getElementById('editOptionModal')).show();
            });

            // ============================================
            // MODAL MODIFICATION NIVEAU
            // ============================================
            $(document).on('click', '.edit-niveau', function(e) {
                e.preventDefault();

                $('#edit_niveau_code').val($(this).data('code'));
                $('#edit_niveau_nom').val($(this).data('nom'));
                $('#edit_niveau_categorie').val($(this).data('categorie'));
                $('#edit_niveau_ordre').val($(this).data('ordre'));

                $('#editNiveauForm').attr('action', '{{ url('admin/structure-pedagogique/niveaux') }}/' +
                    $(this).data('id'));

                new bootstrap.Modal(document.getElementById('editNiveauModal')).show();
            });

            // ============================================
            // MODAL MODIFICATION SECTION
            // ============================================
            $(document).on('click', '.edit-section', function(e) {
                e.preventDefault();

                $('#edit_section_code').val($(this).data('code'));
                $('#edit_section_nom').val($(this).data('nom'));
                $('#edit_section_description').val($(this).data('description'));

                $('#editSectionForm').attr('action',
                    '{{ url('admin/structure-pedagogique/sections') }}/' + $(this).data('id'));

                new bootstrap.Modal(document.getElementById('editSectionModal')).show();
            });

            // ============================================
            // MODAL MODIFICATION OPTION
            // ============================================
            $(document).on('click', '.edit-option', function(e) {
                e.preventDefault();

                $('#edit_option_code').val($(this).data('code'));
                $('#edit_option_nom').val($(this).data('nom'));
                $('#edit_option_section_id').val($(this).data('section-id'));
                $('#edit_option_description').val($(this).data('description'));

                $('#editOptionForm').attr('action', '{{ url('admin/structure-pedagogique/options') }}/' +
                    $(this).data('id'));

                new bootstrap.Modal(document.getElementById('editOptionModal')).show();
            });

            // ============================================
            // SUPPRESSION NIVEAU
            // ============================================
            $(document).on('click', '.delete-niveau', function() {
                const id = $(this).data('id');
                const nom = $(this).data('nom');

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `<p>Êtes-vous sûr de vouloir supprimer le niveau <strong>${nom}</strong> ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url('admin/structure-pedagogique/niveaux') }}/' + id,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#niveau-row-' + id).fadeOut(300, function() {
                                        $(this).remove();
                                    });
                                    Swal.fire('Supprimé !', response.message, 'success');
                                } else {
                                    Swal.fire('Erreur', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                            }
                        });
                    }
                });
            });

            // ============================================
            // SUPPRESSION SECTION
            // ============================================
            $(document).on('click', '.delete-section', function() {
                const id = $(this).data('id');
                const nom = $(this).data('nom');

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `<p>Êtes-vous sûr de vouloir supprimer la section <strong>${nom}</strong> ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url('admin/structure-pedagogique/sections') }}/' + id,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#section-row-' + id).fadeOut(300, function() {
                                        $(this).remove();
                                    });
                                    Swal.fire('Supprimée !', response.message, 'success');
                                } else {
                                    Swal.fire('Erreur', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                            }
                        });
                    }
                });
            });

            // ============================================
            // SUPPRESSION OPTION
            // ============================================
            $(document).on('click', '.delete-option', function() {
                const id = $(this).data('id');
                const nom = $(this).data('nom');

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `<p>Êtes-vous sûr de vouloir supprimer l'option <strong>${nom}</strong> ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ url('admin/structure-pedagogique/options') }}/' + id,
                            method: 'DELETE',
                            data: {
                                _token: '{{ csrf_token() }}'
                            },
                            success: function(response) {
                                if (response.success) {
                                    $('#option-row-' + id).fadeOut(300, function() {
                                        $(this).remove();
                                    });
                                    Swal.fire('Supprimée !', response.message, 'success');
                                } else {
                                    Swal.fire('Erreur', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                Swal.fire('Erreur', 'Une erreur est survenue', 'error');
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush