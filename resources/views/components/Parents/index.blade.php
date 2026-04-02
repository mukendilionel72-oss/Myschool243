@extends('base')

@section('title')
    Liste des parents - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Liste des parents</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Parents</li>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['total_parents'] ?? 0 }}</h2>
                                        <span class="text-muted">Total parents</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-users me-1"></i>{{ $stats['total_enfants'] ?? 0 }} enfants actifs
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
                                        <i class="feather-user-check fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['par_lien']['pere'] ?? 0 }}</h2>
                                        <span class="text-muted">Pères</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-primary text-primary">
                                        <i class="feather-user me-1"></i>{{ $stats['par_lien']['mere'] ?? 0 }} mères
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
                                        <i class="feather-shield fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['par_lien']['mere'] ?? 0 }}</h2>
                                        <span class="text-muted">Mères</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-warning text-warning">
                                        <i class="feather-shield me-1"></i>{{ $stats['par_lien']['tuteur'] ?? 0 }} tuteurs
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
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $parents->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $parents->currentPage() }} / {{ $parents->lastPage() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    <!-- Messages d'alerte -->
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
                                            <a href="{{ route('admin.parents.index') }}"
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
                                            <label class="form-label fw-semibold">Rechercher un parent</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, téléphone, email..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('admin.parents.index') }}"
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
                                            <!-- FILTRE LIEN LEGAL -->
                                            <select id="lienLegalFilter" class="form-select" style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Lien</option>
                                                <option value="pere" {{ request('lien_legal') == 'pere' ? 'selected' : '' }}>Père</option>
                                                <option value="mere" {{ request('lien_legal') == 'mere' ? 'selected' : '' }}>Mère</option>
                                                <option value="tuteur" {{ request('lien_legal') == 'tuteur' ? 'selected' : '' }}>Tuteur</option>
                                            </select>

                                            <!-- FILTRE ÉTABLISSEMENT -->
                                            <select id="etablissementFilter" class="form-select" style="min-width: 110px; width: auto; flex: 1 1 0;">
                                                <option value="">Établissement</option>
                                                @foreach ($etablissements ?? [] as $etab)
                                                    <option value="{{ $etab->id }}" {{ request('etablissement_id') == $etab->id ? 'selected' : '' }}>
                                                        {{ $etab->sigle ?? $etab->nom }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- FILTRE ANNÉE SCOLAIRE -->
                                            <select id="anneeFilter" class="form-select" style="min-width: 100px; width: auto; flex: 1 1 0;">
                                                <option value="">Année</option>
                                                @foreach ($anneesScolaires ?? [] as $year)
                                                    <option value="{{ $year->id }}" {{ request('annee_scolaire_id') == $year->id ? 'selected' : '' }}>
                                                        {{ $year->annee }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <!-- BOUTONS -->
                                            <button id="applyFilters" class="btn btn-primary" style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-filter me-1"></i>OK
                                            </button>
                                            <a href="{{ route('admin.parents.index') }}" class="btn btn-soft-secondary text-dark" style="min-width: 80px; flex: 0 0 auto;">
                                                <i class="feather-rotate-ccw me-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('lien_legal') || request('etablissement_id') || request('annee_scolaire_id'))
                                    <div class="mt-3 pt-3 border-top">
                                        <span class="text-muted small me-2">Filtres actifs:</span>
                                        @if (request('search'))
                                            <span class="badge bg-soft-primary text-primary me-2">
                                                <i class="feather-search me-1"></i>{{ request('search') }}
                                            </span>
                                        @endif
                                        @if (request('lien_legal'))
                                            <span class="badge bg-soft-{{ request('lien_legal') == 'pere' ? 'primary' : (request('lien_legal') == 'mere' ? 'danger' : 'success') }} text-{{ request('lien_legal') == 'pere' ? 'primary' : (request('lien_legal') == 'mere' ? 'danger' : 'success') }} me-2">
                                                <i class="feather-{{ request('lien_legal') == 'pere' ? 'user' : (request('lien_legal') == 'mere' ? 'user-check' : 'shield') }} me-1"></i>
                                                {{ $lienLegalOptions[request('lien_legal')] ?? request('lien_legal') }}
                                            </span>
                                        @endif
                                        @if (request('etablissement_id'))
                                            <span class="badge bg-soft-info text-info me-2">
                                                <i class="feather-home me-1"></i>
                                                {{ $etablissements->firstWhere('id', request('etablissement_id'))->nom ?? '' }}
                                            </span>
                                        @endif
                                        @if (request('annee_scolaire_id'))
                                            <span class="badge bg-soft-secondary text-secondary me-2">
                                                <i class="feather-calendar me-1"></i>
                                                {{ $anneesScolaires->firstWhere('id', request('annee_scolaire_id'))->annee ?? '' }}
                                            </span>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des parents ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-users me-2"></i>
                                    Liste des parents
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <!-- BOUTON EXPORT -->
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.parents.export') }}"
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
                                            <a href="{{ route('admin.parents.export') }}" class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                           <!-- Lien vers la liste des parents archivés -->
<a href="{{ route('admin.parents.archives') }}" class="btn btn-secondary">
    <i class="feather-archive me-2"></i>Parents avec enfants archivés
</a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.parents.index') }}"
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
                                                    <a href="{{ route('admin.parents.index', array_merge(request()->query(), ['sort_by' => 'nom_parent', 'sort_dir' => $sortBy == 'nom_parent' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                        class="text-decoration-none text-dark d-flex align-items-center">
                                                        Parent
                                                        @if ($sortBy == 'nom_parent')
                                                            <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                        @else
                                                            <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                        @endif
                                                    </a>
                                                </th>
                                                <th scope="col">Contact</th>
                                                <th scope="col">Lien</th>
                                                <th scope="col">Enfants actifs</th>
                                                <th scope="col">Enfants archivés</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Année scolaire</th>
                                                <th scope="col" class="text-end" style="min-width: 120px;">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($parents as $parent)
                                                @php
                                                    $inscription = $parent->inscription;
                                                    $lienLegal = $inscription->lien_legal ?? 'tuteur';
                                                    $lienColor = $lienLegal == 'pere' ? 'primary' : ($lienLegal == 'mere' ? 'danger' : 'success');
                                                    $lienIcon = $lienLegal == 'pere' ? 'user' : ($lienLegal == 'mere' ? 'user-check' : 'shield');
                                                    
                                                    // Compter les enfants actifs et archivés
                                                    $enfantsActifs = $parent->eleves->where('statut', 'actif')->count();
                                                    $enfantsArchives = $parent->eleves->where('statut', 'archive')->count();
                                                @endphp
                                                <tr id="parent-row-{{ $parent->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input parent-checkbox"
                                                                type="checkbox" value="{{ $parent->id }}"
                                                                data-lien="{{ $lienLegal }}"
                                                                data-nom="{{ $inscription->nom_complet_parent ?? '' }}"
                                                                data-enfants="{{ $enfantsActifs }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if ($parent->personne && $parent->personne->photo_url)
                                                            <div class="avatar-image"
                                                                style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                                                                <img src="{{ Storage::url($parent->personne->photo_url) }}"
                                                                    alt="{{ $inscription->nom_complet_parent }}"
                                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                                            </div>
                                                        @else
                                                            <div class="avatar-text avatar-md bg-soft-{{ $lienColor }} text-{{ $lienColor }} rounded-circle">
                                                                {{ substr($inscription->nom_complet_parent ?? 'P', 0, 1) }}
                                                            </div>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold d-block">
                                                            {{ $inscription->nom_complet_parent ?? 'Non spécifié' }}
                                                        </span>
                                                        @if ($inscription->profession_parent)
                                                            <small class="text-muted">
                                                                <i class="feather-briefcase me-1"></i>
                                                                {{ $inscription->profession_parent }}
                                                            </small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div>
                                                            @if ($inscription->telephone_parent)
                                                                <span class="d-block">
                                                                    <i class="feather-phone me-1 text-muted"></i>
                                                                    {{ $inscription->telephone_parent }}
                                                                </span>
                                                            @endif
                                                            @if ($inscription->email_parent)
                                                                <small class="text-muted d-block">
                                                                    <i class="feather-mail me-1"></i>
                                                                    {{ Str::limit($inscription->email_parent, 20) }}
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $lienColor }} text-{{ $lienColor }}">
                                                            <i class="feather-{{ $lienIcon }} me-1"></i>
                                                            {{ $lienLegalOptions[$lienLegal] ?? ucfirst($lienLegal) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-success text-success">
                                                            <i class="feather-user-check me-1"></i>
                                                            {{ $enfantsActifs }} actif(s)
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($enfantsArchives > 0)
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                <i class="feather-archive me-1"></i>
                                                                {{ $enfantsArchives }} archivé(s)
                                                            </span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($inscription->etablissement)
                                                            <span class="d-block">{{ $inscription->etablissement->nom ?? 'N/A' }}</span>
                                                            @if ($inscription->etablissement->sigle)
                                                                <span class="fs-12 d-block fw-normal text-muted">
                                                                    ({{ $inscription->etablissement->sigle }})
                                                                </span>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-secondary text-secondary">
                                                            {{ $inscription->annees_scolaire->annee ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                  <!-- Dans le tableau, remplacez la colonne Actions par ceci : -->
<td class="text-end">
    <div class="d-flex gap-1 justify-content-end">
        <!-- BOUTON VOIR ENFANTS ACTIFS (toujours présent) -->
        <button type="button" class="btn btn-sm btn-success view-active-children-btn" 
                data-id="{{ $parent->id }}"
                data-nom="{{ $inscription->nom_complet_parent }}"
                data-bs-toggle="tooltip" title="Voir les enfants actifs">
            <i class="feather-user-check"></i>
            <span class="ms-1 d-none d-md-inline">Actifs</span>
        </button>
        
        <!-- BOUTON VOIR ENFANTS ARCHIVÉS (visible seulement si le parent a des enfants archivés) -->
        @if($parent->eleves_archives->count() > 0)
            <button type="button" class="btn btn-sm btn-secondary view-archived-children-btn" 
                    data-id="{{ $parent->id }}"
                    data-nom="{{ $inscription->nom_complet_parent }}"
                    data-bs-toggle="tooltip" title="Voir les enfants archivés">
                <i class="feather-archive"></i>
                <span class="ms-1 d-none d-md-inline">Archivés ({{ $parent->eleves_archives->count() }})</span>
            </button>
        @endif
    </div>
</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-users fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun parent trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun parent ne correspond à vos critères de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($parents->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $parents->firstItem() }} à {{ $parents->lastItem() }}
                                            sur {{ $parents->total() }} parents
                                        </div>
                                        <div>
                                            {{ $parents->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des parents ] end -->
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
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 parent(s) sélectionné(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;"></span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <!-- BOUTON EXPORT DE MASSE -->
                    <button type="button" id="massExportBtn" class="btn btn-primary flex-fill">
                        <i class="feather-download me-2"></i>Exporter (<span id="exportCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massHint">Sélectionnez des parents pour les exporter</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL ENFANTS ACTIFS DU PARENT -->
    <div class="modal fade" id="enfantsActifsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">
                        <i class="feather-user-check me-2"></i>Enfants actifs de <span id="parentNomActifs"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="enfantsActifsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-success" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement des enfants actifs...</p>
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

    <!-- MODAL ENFANTS ARCHIVÉS DU PARENT -->
    <div class="modal fade" id="enfantsArchivesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title">
                        <i class="feather-archive me-2"></i>Enfants archivés de <span id="parentNomArchives"></span>
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="enfantsArchivesContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-secondary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement des enfants archivés...</p>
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

        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            line-height: 1.5;
            border-radius: 0.2rem;
        }

        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }

        .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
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

        /* Styles pour les modals */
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

        .card-header .btn-sm {
            margin-left: 5px;
        }

        .modal-header.bg-success, .modal-header.bg-secondary {
            color: white;
        }

        .btn-close-white {
            filter: invert(1);
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();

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
                        url: '{{ route('admin.parents.autocomplete') }}',
                        method: 'GET',
                        data: {
                            q: term,
                            etablissement_id: $('#etablissementFilter').val(),
                            annee_scolaire_id: $('#anneeFilter').val()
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
                results.forEach(function(parent) {
                    const lienColor = parent.lien_legal === 'pere' ? 'primary' : (parent.lien_legal === 'mere' ? 'danger' : 'success');
                    
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${parent.id}" 
                           data-nom="${parent.nom}">
                            <div class="flex-shrink-0">
                                ${parent.photo_url ? 
                                    `<div class="avatar-image" style="width: 40px; height: 40px; border-radius: 50%; overflow: hidden;">
                                        <img src="${parent.photo_url}" alt="${parent.nom}" style="width: 100%; height: 100%; object-fit: cover;">
                                    </div>` : 
                                    `<div class="avatar-text avatar-md bg-soft-${lienColor} text-${lienColor} rounded-circle">
                                        ${parent.initiale}
                                    </div>`
                                }
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${parent.nom}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-soft-primary text-primary">${parent.telephone || 'N/A'}</span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-${parent.lien_legal === 'pere' ? 'user' : (parent.lien_legal === 'mere' ? 'user-check' : 'shield')} me-1"></i>
                                        ${parent.lien_legal_libelle}
                                    </small>
                                    <small class="text-muted ms-2">
                                        <i class="feather-users me-1"></i>${parent.enfants_count} enfant(s)
                                    </small>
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
                window.location.href = '{{ route('admin.parents.index') }}?search=' +
                    encodeURIComponent(searchTerm);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route('admin.parents.index') }}?search=' +
                            encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.parents.index') }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const lienLegal = $('#lienLegalFilter').val();
                if (lienLegal) params.push('lien_legal=' + encodeURIComponent(lienLegal));

                const etablissement = $('#etablissementFilter').val();
                if (etablissement) params.push('etablissement_id=' + encodeURIComponent(etablissement));

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee_scolaire_id=' + encodeURIComponent(annee));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('admin.parents.index') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const selectedStatsBadge = $('#selectedStatsBadge');
            const massExportBtn = $('#massExportBtn');
            const exportCount = $('#exportCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            const massHint = $('#massHint');

            function updateMassActions() {
                const checkedCheckboxes = $('.parent-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    selectedCountBadge.text(`${count} parent(s) sélectionné(s)`);
                    exportCount.text(count);
                    selectedStatsBadge.hide();
                    massExportBtn.show();
                    massHint.html('Sélectionnez des parents pour les exporter');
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
                $('.parent-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.parent-checkbox', function() {
                const allChecked = $('.parent-checkbox:checked').length === $('.parent-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.parent-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ EXPORT DE MASSE ============
            massExportBtn.on('click', function() {
                const selectedIds = [];
                $('.parent-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Veuillez sélectionner au moins un parent'
                    });
                    return;
                }

                window.location.href = '{{ route('admin.parents.export') }}?ids=' + selectedIds.join(',');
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

        // ===== VOIR LES ENFANTS ACTIFS D'UN PARENT =====
        $(document).on('click', '.view-active-children-btn', function() {
            const parentId = $(this).data('id');
            const parentNom = $(this).data('nom');
            const modal = new bootstrap.Modal(document.getElementById('enfantsActifsModal'));
            const contentDiv = document.getElementById('enfantsActifsContent');

            $('#parentNomActifs').text(parentNom);

            contentDiv.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-success" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des enfants actifs...</p>
                </div>
            `;

            modal.show();

            fetch('/admin/parents/' + parentId + '/enfants', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        let enfantsHtml = '<div class="row">';
                        data.forEach(enfant => {
                            enfantsHtml += `
                                <div class="col-md-6 mb-3">
                                    <div class="card border">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-text avatar-md bg-soft-success text-success rounded-circle me-3">
                                                    ${enfant.initiale}
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">${enfant.nom}</h6>
                                                    <small class="text-muted d-block">
                                                        <i class="feather-hash me-1"></i>${enfant.matricule}
                                                    </small>
                                                    <small class="text-muted d-block">
                                                        <i class="feather-book me-1"></i>${enfant.classe}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        enfantsHtml += '</div>';
                        contentDiv.innerHTML = enfantsHtml;
                    } else {
                        contentDiv.innerHTML = `
                            <div class="text-center py-5">
                                <i class="feather-users fs-40 text-muted mb-3 d-block"></i>
                                <p class="fw-semibold">Aucun enfant actif trouvé</p>
                                <p class="text-muted">Ce parent n'a pas d'enfants actifs.</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    contentDiv.innerHTML = `
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors du chargement des enfants
                        </div>
                    `;
                });
        });

        // ===== VOIR LES ENFANTS ARCHIVÉS D'UN PARENT =====
        $(document).on('click', '.view-archived-children-btn', function() {
            const parentId = $(this).data('id');
            const parentNom = $(this).data('nom');
            const modal = new bootstrap.Modal(document.getElementById('enfantsArchivesModal'));
            const contentDiv = document.getElementById('enfantsArchivesContent');

            $('#parentNomArchives').text(parentNom);

            contentDiv.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-secondary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des enfants archivés...</p>
                </div>
            `;

            modal.show();

            fetch('/admin/parents/' + parentId + '/enfants-archives', {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        let enfantsHtml = '<div class="row">';
                        data.forEach(enfant => {
                            enfantsHtml += `
                                <div class="col-md-6 mb-3">
                                    <div class="card border">
                                        <div class="card-body p-3">
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-text avatar-md bg-soft-secondary text-secondary rounded-circle me-3">
                                                    ${enfant.initiale}
                                                </div>
                                                <div>
                                                    <h6 class="mb-1">${enfant.nom}</h6>
                                                    <small class="text-muted d-block">
                                                        <i class="feather-hash me-1"></i>${enfant.matricule}
                                                    </small>
                                                    <small class="text-muted d-block">
                                                        <i class="feather-book me-1"></i>${enfant.classe}
                                                    </small>
                                                    <small class="text-danger d-block">
                                                        <i class="feather-archive me-1"></i>Archivé le ${enfant.date_archivage}
                                                    </small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        enfantsHtml += '</div>';
                        contentDiv.innerHTML = enfantsHtml;
                    } else {
                        contentDiv.innerHTML = `
                            <div class="text-center py-5">
                                <i class="feather-users fs-40 text-muted mb-3 d-block"></i>
                                <p class="fw-semibold">Aucun enfant archivé trouvé</p>
                                <p class="text-muted">Ce parent n'a pas d'enfants archivés.</p>
                            </div>
                        `;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    contentDiv.innerHTML = `
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors du chargement des enfants
                        </div>
                    `;
                });
        });
    </script>
@endpush