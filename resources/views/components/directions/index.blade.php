@extends('base')

@section('title')
    Gestion des directions - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des directions</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Administration</li>
                        <li class="breadcrumb-item active">Directions</li>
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
                                        <i class="feather-layers fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $directions->total() }}</h2>
                                        <span class="text-muted">Total directions</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>+{{ $stats['actives'] ?? 0 }} active(s)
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
                                        <span class="text-muted">Directions actives</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @php
                                        $actives = $stats['actives'] ?? 0;
                                        $total = $stats['total'] ?? 1;
                                        $pourcentage = $total > 0 ? ($actives / $total) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: {{ $pourcentage }}%"></div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ number_format($pourcentage, 1) }}% du total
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
                                        <i class="feather-message-square fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['messages']['total'] ?? 0 }}</h2>
                                        <span class="text-muted">Messages reçus</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-clock me-1"></i>
                                        {{ $stats['messages']['en_attente'] ?? 0 }} en attente
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['inactives'] ?? 0 }}</h2>
                                        <span class="text-muted">Inactives</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $directions->currentPage() }} / {{ $directions->lastPage() }}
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
                                            <a href="{{ route('admin.directions.index') }}" class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Agrandir/Réduire">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand">
                                                <i class="feather-maximize-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3 align-items-end">
                                    <!-- Recherche -->
                                    <div class="col-md-5">
                                        <label class="form-label fw-semibold">Rechercher</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchInput" class="form-control border-start-0 ps-0"
                                                placeholder="Nom, code, type..." value="{{ request('search') ?? '' }}" autocomplete="off">
                                            @if (request('search'))
                                                <a href="{{ route('admin.directions.index') }}" class="btn btn-outline-secondary">
                                                    <i class="feather-x"></i>
                                                </a>
                                            @endif
                                        </div>
                                        <div id="autocompleteResults" class="list-group position-absolute w-100 shadow"
                                            style="z-index: 1000; max-height: 400px; overflow-y: auto; display: none; border-radius: 8px;">
                                        </div>
                                    </div>

                                    <!-- Filtre Type -->
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Type</label>
                                        <select id="typeFilter" class="form-select">
                                            <option value="">Tous les types</option>
                                            @foreach ($types as $typeKey => $typeLabel)
                                                <option value="{{ $typeKey }}" {{ request('type') == $typeKey ? 'selected' : '' }}>
                                                    {{ $typeLabel }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Filtre Statut -->
                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select id="activeFilter" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="true" {{ request('active') === 'true' ? 'selected' : '' }}>Actives</option>
                                            <option value="false" {{ request('active') === 'false' ? 'selected' : '' }}>Inactives</option>
                                        </select>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="col-md-2">
                                        <div class="d-flex gap-2">
                                            <button id="applyFilters" class="btn btn-primary w-100">
                                                <i class="feather-filter me-2"></i>Filtrer
                                            </button>
                                            <a href="{{ route('admin.directions.index') }}" class="btn btn-outline-secondary">
                                                <i class="feather-rotate-ccw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('type') || request('active'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    "{{ request('search') }}"
                                                    <a href="{{ route('admin.directions.index', array_merge(request()->except(['search', 'page']))) }}" class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('type'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ $types[request('type')] ?? request('type') }}
                                                    <a href="{{ route('admin.directions.index', array_merge(request()->except(['type', 'page']))) }}" class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('active') !== null)
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-check-circle me-1"></i>
                                                    {{ request('active') === 'true' ? 'Actives' : 'Inactives' }}
                                                    <a href="{{ route('admin.directions.index', array_merge(request()->except(['active', 'page']))) }}" class="ms-2 text-success">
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
<!-- [ Tableau des directions ] start -->
<div class="col-xxl-12">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-layers me-2"></i>
                Liste des directions
            </h5>
            <div class="card-header-action">
                <div class="dropdown">
                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                        <i class="feather-more-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="javascript:void(0);" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#createDirectionModal">
                            <i class="feather-plus me-2"></i>Nouvelle direction
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                            <i class="feather-printer me-2"></i>Imprimer cette page
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.directions.index') }}" class="dropdown-item text-warning">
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
                            <th scope="col">Direction</th>
                            <th scope="col">Type</th>
                            <th scope="col">Code</th>
                            <th scope="col">Responsable</th>
                            <th scope="col">Messages</th>
                            <th scope="col">Statut</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($directions as $direction)
                            @php
                                $statutColors = [
                                    'active' => ['class' => 'success', 'label' => 'Active', 'icon' => 'check-circle'],
                                    'inactive' => ['class' => 'secondary', 'label' => 'Inactive', 'icon' => 'x-circle'],
                                ];
                                $statut = $direction->active ? $statutColors['active'] : $statutColors['inactive'];
                            @endphp
                            <tr id="direction-row-{{ $direction->id }}" class="direction-row" data-id="{{ $direction->id }}">
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input direction-checkbox" type="checkbox"
                                            value="{{ $direction->id }}" data-active="{{ $direction->active }}"
                                            data-type="{{ $direction->type }}">
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-text avatar-sm rounded-circle me-2"
                                            style="background-color: {{ $direction->couleur_code ?? '#3498db' }}; color: white;">
                                            {{ strtoupper(substr($direction->nom_direction, 0, 1)) }}
                                        </div>
                                        <div>
                                            <span class="fw-semibold">{{ $direction->nom_direction }}</span>
                                            @if($direction->description)
                                                <br>
                                                <small class="text-muted">{{ Str::limit($direction->description, 40) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-soft-primary text-primary">
                                        <i class="feather-tag me-1"></i>
                                        {{ $direction->type_libelle }}
                                    </span>
                                </td>
                                <td>
                                    <code class="small">{{ $direction->code_direction }}</code>
                                </td>
                                <td>
                                    @if($direction->responsable)
                                        @if($direction->responsable_type === 'enseignant')
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-text avatar-xs bg-soft-success rounded-circle me-2">
                                                    <i class="feather-user"></i>
                                                </div>
                                                <div>
                                                    <span class="small">{{ $direction->responsable->nom_complet ?? $direction->responsable->matricule ?? 'Enseignant' }}</span>
                                                    <br>
                                                    <small class="text-muted">Enseignant</small>
                                                </div>
                                            </div>
                                        @elseif($direction->responsable_type === 'utilisateur')
                                            @php
                                                $user = $direction->responsable;
                                                // Charger la relation personne si nécessaire
                                                if (!$user->relationLoaded('personne')) {
                                                    $user->load('personne');
                                                }
                                                $nomResponsable = $user->personne->nom_complet ?? $user->username ?? 'Utilisateur';
                                            @endphp
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-text avatar-xs bg-soft-primary rounded-circle me-2">
                                                    <i class="feather-user-check"></i>
                                                </div>
                                                <div>
                                                    <span class="small">{{ $nomResponsable }}</span>
                                                    <br>
                                                    <small class="text-muted">Administrateur</small>
                                                </div>
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">Non assigné</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-soft-info text-info">
                                        <i class="feather-message-square me-1"></i>
                                        {{ $direction->messages_count ?? 0 }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                        <i class="feather-{{ $statut['icon'] }} me-1"></i>
                                        {{ $statut['label'] }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <!-- ✅ BOUTON DÉTAILS -->
                                            <a href="javascript:void(0);" class="dropdown-item view-direction"
                                               data-id="{{ $direction->id }}"
                                               data-nom="{{ $direction->nom_direction }}"
                                               data-description="{{ $direction->description }}"
                                               data-type="{{ $direction->type }}"
                                               data-type-label="{{ $direction->type_libelle }}"
                                               data-code="{{ $direction->code_direction }}"
                                               data-couleur="{{ $direction->couleur_code ?? '#3498db' }}"
                                               data-telephone="{{ $direction->telephone }}"
                                               data-email="{{ $direction->email }}"
                                               data-localisation="{{ $direction->localisation }}"
                                               data-responsable="{{ $direction->responsable_nom ?? 'Non assigné' }}"
                                               data-responsable-type="{{ $direction->responsable_type ?? '' }}"
                                               data-messages-count="{{ $direction->messages_count ?? 0 }}"
                                               data-active="{{ $direction->active }}">
                                                <i class="feather-eye me-2"></i>Détails
                                            </a>
                                            
                                            <!-- ✅ BOUTON MODIFIER -->
                                            <a href="javascript:void(0);" class="dropdown-item edit-direction"
                                               data-id="{{ $direction->id }}"
                                               data-nom="{{ $direction->nom_direction }}"
                                               data-description="{{ $direction->description }}"
                                               data-type="{{ $direction->type }}"
                                               data-couleur="{{ $direction->couleur_code ?? '#3498db' }}"
                                               data-telephone="{{ $direction->telephone }}"
                                               data-email="{{ $direction->email }}"
                                               data-localisation="{{ $direction->localisation }}"
                                               data-active="{{ $direction->active }}">
                                                <i class="feather-edit me-2"></i>Modifier
                                            </a>
                                            
                                            <!-- ✅ BOUTON ASSIGNER RESPONSABLE -->
                                            <a href="javascript:void(0);" class="dropdown-item assigner-responsable"
                                               data-id="{{ $direction->id }}"
                                               data-nom="{{ $direction->nom_direction }}">
                                                <i class="feather-user-plus me-2"></i>Assigner responsable
                                            </a>
                                            
                                            <div class="dropdown-divider"></div>
                                            
                                            <!-- ✅ BOUTON ACTIVER/DÉSACTIVER -->
                                            @if($direction->active)
                                                <a href="javascript:void(0);" class="dropdown-item text-warning desactiver-direction"
                                                   data-id="{{ $direction->id }}" data-nom="{{ $direction->nom_direction }}">
                                                    <i class="feather-x-circle me-2"></i>Désactiver
                                                </a>
                                                <form id="desactiver-form-{{ $direction->id }}" action="{{ route('admin.directions.desactiver', $direction->id) }}" method="POST" style="display: none;">
                                                    @csrf @method('PUT')
                                                </form>
                                            @else
                                                <a href="javascript:void(0);" class="dropdown-item text-success activer-direction"
                                                   data-id="{{ $direction->id }}" data-nom="{{ $direction->nom_direction }}">
                                                    <i class="feather-check-circle me-2"></i>Activer
                                                </a>
                                                <form id="activer-form-{{ $direction->id }}" action="{{ route('admin.directions.activer', $direction->id) }}" method="POST" style="display: none;">
                                                    @csrf @method('PUT')
                                                </form>
                                            @endif
                                            
                                            <!-- ✅ BOUTON RETIRER RESPONSABLE (si responsable assigné) -->
                                            @if($direction->responsable)
                                                <a href="javascript:void(0);" class="dropdown-item text-danger retirer-responsable"
                                                   data-id="{{ $direction->id }}" data-nom="{{ $direction->nom_direction }}">
                                                    <i class="feather-user-x me-2"></i>Retirer responsable
                                                </a>
                                            @endif
                                            
                                            <div class="dropdown-divider"></div>
                                            
                                            <!-- ✅ BOUTON SUPPRIMER -->
                                            @if($direction->messages_count == 0)
                                                <button type="button" class="dropdown-item text-danger" 
                                                        onclick="confirmDelete({{ $direction->id }}, '{{ $direction->nom_direction }}')">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer
                                                </button>
                                                <form id="delete-form-{{ $direction->id }}" action="{{ route('admin.directions.delete', $direction->id) }}" method="POST" style="display: none;">
                                                    @csrf @method('DELETE')
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather-layers fs-40 mb-3 d-block"></i>
                                        <p class="mb-2 fw-semibold">Aucune direction trouvée</p>
                                        <p class="fs-13 mb-3">Aucune direction ne correspond à vos critères de recherche.</p>
                                        <button type="button" class="btn btn-primary btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#createDirectionModal">
                                            <i class="feather-plus me-1"></i>Créer une direction
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($directions->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Affichage de {{ $directions->firstItem() }} à {{ $directions->lastItem() }} sur {{ $directions->total() }} directions
                    </div>
                    <div>
                        {{ $directions->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- [ Tableau des directions ] end -->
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

    <!-- ============ MODAL DE CRÉATION ============ -->
    <div class="modal fade" id="createDirectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-light py-2">
                    <h5 class="modal-title fs-6">
                        <i class="feather-plus-circle me-2"></i>
                        Nouvelle direction
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('admin.directions.store') }}" method="POST">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row g-2">
                            <div class="col-7">
                                <label class="form-label small">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom_direction" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label small">Code</label>
                                <input type="text" name="code_direction" class="form-control form-control-sm" placeholder="Auto">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select form-select-sm" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($types as $typeKey => $typeLabel)
                                        <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Couleur</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="color" name="couleur_code" class="form-control form-control-sm" style="width: 60px; padding: 2px;" value="#3498db">
                                    <span id="colorPreview" class="small">#3498db</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Description</label>
                                <textarea name="description" class="form-control form-control-sm" rows="2" placeholder="Description optionnelle"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Téléphone</label>
                                <input type="text" name="telephone" class="form-control form-control-sm">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Email</label>
                                <input type="email" name="email" class="form-control form-control-sm" value="{{ $etablissement->email ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Localisation</label>
                                <input type="text" name="localisation" class="form-control form-control-sm" placeholder="Bureau, bâtiment...">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="active" class="form-check-input" value="1" checked>
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-sm btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE MODIFICATION ============ -->
    <div class="modal fade" id="editDirectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-light py-2">
                    <h5 class="modal-title fs-6">
                        <i class="feather-edit me-2"></i>
                        Modifier direction
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editDirectionForm" method="POST" action="">
                    @csrf
                    @method('PUT')
                    <div class="modal-body py-2">
                        <div class="row g-2">
                            <div class="col-7">
                                <label class="form-label small">Nom <span class="text-danger">*</span></label>
                                <input type="text" name="nom_direction" id="edit_nom" class="form-control form-control-sm" required>
                            </div>
                            <div class="col-5">
                                <label class="form-label small">Code</label>
                                <input type="text" name="code_direction" id="edit_code" class="form-control form-control-sm" readonly>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Type <span class="text-danger">*</span></label>
                                <select name="type" id="edit_type" class="form-select form-select-sm" required>
                                    <option value="">Sélectionner</option>
                                    @foreach($types as $typeKey => $typeLabel)
                                        <option value="{{ $typeKey }}">{{ $typeLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Couleur</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="color" name="couleur_code" id="edit_couleur" class="form-control form-control-sm" style="width: 60px; padding: 2px;" value="#3498db">
                                    <span id="editColorPreview" class="small">#3498db</span>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Description</label>
                                <textarea name="description" id="edit_description" class="form-control form-control-sm" rows="2"></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Téléphone</label>
                                <input type="text" name="telephone" id="edit_telephone" class="form-control form-control-sm">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Email</label>
                                <input type="email" name="email" id="edit_email" class="form-control form-control-sm" value="{{ $etablissement->email ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Localisation</label>
                                <input type="text" name="localisation" id="edit_localisation" class="form-control form-control-sm">
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input type="checkbox" name="active" id="edit_active" class="form-check-input" value="1">
                                    <label class="form-check-label small">Active</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-sm btn-primary">Mettre à jour</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE VISUALISATION ============ -->
    <div class="modal fade" id="viewDirectionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 550px;">
            <div class="modal-content">
                <div class="modal-header py-2" style="background-color: #f5f5f5;">
                    <h5 class="modal-title fs-6">
                        <i class="feather-layers me-2"></i>
                        Détails de la direction
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-2">
                    <div class="row g-2">
                        <div class="col-12">
                            <div class="d-flex align-items-center justify-content-between" style="background-color: white; padding: 8px 12px; border-radius: 6px; border: 1px solid #eaeaea;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="avatar-text avatar-sm rounded-circle" id="view_avatar" style="width: 35px; height: 35px; color: white;"></div>
                                    <div>
                                        <h6 class="mb-0" id="view_nom"></h6>
                                        <small class="text-muted" id="view_description"></small>
                                    </div>
                                </div>
                                <span class="badge" id="view_statut_badge"></span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Type</small>
                                <div id="view_type" class="mt-1"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Code</small>
                                <div id="view_code" class="mt-1"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Téléphone</small>
                                <div id="view_telephone" class="mt-1"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Email</small>
                                <div id="view_email" class="mt-1"></div>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Localisation</small>
                                <div id="view_localisation" class="mt-1"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Responsable</small>
                                <div id="view_responsable" class="mt-1"></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="border rounded p-2 bg-white">
                                <small class="fw-semibold text-muted">Messages reçus</small>
                                <div id="view_messages_count" class="mt-1"></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-sm btn-primary" id="view_edit_button">Modifier</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL D'ASSIGNATION RESPONSABLE ============ -->
    <div class="modal fade" id="assignResponsableModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content">
                <div class="modal-header bg-light py-2">
                    <h5 class="modal-title fs-6">
                        <i class="feather-user-plus me-2"></i>
                        Assigner un responsable
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
                </div>
                <form id="assignResponsableForm" method="POST">
                    @csrf
                    <div class="modal-body py-2">
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label small">Direction</label>
                                <input type="text" id="direction_nom" class="form-control form-control-sm" readonly disabled>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Type de responsable <span class="text-danger">*</span></label>
                                <select name="responsable_type" id="responsable_type" class="form-select form-select-sm" required>
                                    <option value="">Sélectionner</option>
                                    <option value="enseignant">Enseignant</option>
                                    <option value="utilisateur">Utilisateur (Admin)</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label small">Responsable <span class="text-danger">*</span></label>
                                <select name="responsable_id" id="responsable_id" class="form-select form-select-sm" required>
                                    <option value="">Sélectionner d'abord le type</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light py-2">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-sm btn-primary">Assigner</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .avatar-text.avatar-sm { width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; font-size: 14px; font-weight: bold; border-radius: 50%; }
        .avatar-text.avatar-xs { width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; }
        .avatar-text.avatar-lg { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; }
        .badge { font-size: 0.75rem; font-weight: 500; padding: 0.35rem 0.65rem; }
        .table-hover tbody tr:hover { background-color: rgba(52, 84, 209, 0.05); }
        .card.expanded { position: fixed !important; top: 20px; left: 20px; right: 20px; bottom: 20px; z-index: 1050; overflow: auto; }
        .card.expanded .table-responsive { height: calc(100vh - 200px); overflow-y: auto; }
        .pagination { margin-bottom: 0; gap: 5px; }
        .page-item .page-link { color: #3454d1; border-radius: 6px; margin: 0 2px; border: 1px solid #dee2e6; padding: 0.5rem 0.85rem; }
        .page-item.active .page-link { background-color: #3454d1; border-color: #3454d1; color: white; }
        #autocompleteResults .list-group-item { cursor: pointer; transition: all 0.2s; border-bottom: 1px solid #e9ecef; padding: 12px 16px; }
        #autocompleteResults .list-group-item:hover { background-color: #f8f9fc; transform: translateX(5px); }
        .progress { background-color: rgba(52, 84, 209, 0.1); border-radius: 10px; }
        tr.table-active { background-color: rgba(52, 84, 209, 0.05) !important; }
        code { background-color: #f5f5f5; padding: 2px 6px; border-radius: 4px; font-size: 0.8rem; }
        .modal-sm { max-width: 480px; }
        .bg-soft-primary { background-color: rgba(52, 84, 209, 0.1); color: #3454d1; }
        .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); color: #28a745; }
        .bg-soft-info { background-color: rgba(23, 162, 184, 0.1); color: #17a2b8; }
        .bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); color: #6c757d; }
        .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
        .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="expand"]').on('click', function() { $(this).closest('.card').toggleClass('expanded'); });

            // Prévisualisation couleur
            $('input[name="couleur_code"]').on('input', function() { $('#colorPreview').text($(this).val()); });
            $('#edit_couleur').on('input', function() { $('#editColorPreview').text($(this).val()); });

            // ============ AUTOCOMPLÉTION ============
            let searchTimeout;
            const searchInput = $('#searchInput');
            const autocompleteResults = $('#autocompleteResults');

            searchInput.on('input', function() {
                const term = $(this).val().trim();
                clearTimeout(searchTimeout);
                if (term.length < 2) { autocompleteResults.hide(); return; }
                searchTimeout = setTimeout(function() {
                    $.ajax({ url: '{{ route('admin.directions.search') }}', method: 'GET', data: { q: term },
                        success: function(data) { displayAutocompleteResults(data); },
                        error: function() { autocompleteResults.hide(); }
                    });
                }, 300);
            });

            function displayAutocompleteResults(results) {
                if (results.length === 0) {
                    autocompleteResults.html('<div class="list-group-item text-center text-muted"><i class="feather-search me-2"></i>Aucun résultat</div>').show();
                    return;
                }
                let html = '';
                results.forEach(function(d) {
                    html += `<a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" data-id="${d.id}" data-nom="${d.nom}">
                        <div class="flex-shrink-0"><div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">${d.nom ? d.nom.charAt(0) : 'D'}</div></div>
                        <div class="flex-grow-1 ms-3"><strong>${d.nom}</strong><div class="small text-muted">${d.code || ''} · ${d.type || ''}</div></div>
                    </a>`;
                });
                autocompleteResults.html(html).show();
            }

            $(document).on('click', function(e) { if (!$(e.target).closest('#searchInput, #autocompleteResults').length) autocompleteResults.hide(); });
            $(document).on('click', '.search-result', function(e) {
                e.preventDefault();
                searchInput.val($(this).data('nom'));
                autocompleteResults.hide();
                window.location.href = '{{ route('admin.directions.index') }}?search=' + encodeURIComponent($(this).data('nom'));
            });

            // ============ FILTRES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.directions.index') }}?';
                const params = [];
                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));
                const type = $('#typeFilter').val(); if (type) params.push('type=' + encodeURIComponent(type));
                const active = $('#activeFilter').val(); if (active !== '') params.push('active=' + encodeURIComponent(active));
                window.location.href = params.length > 0 ? url + params.join('&') : '{{ route('admin.directions.index') }}';
            });

            // ============ SÉLECTION DE MASSE ============
            const selectAllCheckbox = $('#selectAll');
            selectAllCheckbox.on('change', function() {
                $('.direction-checkbox').prop('checked', $(this).prop('checked'));
                $('tr').toggleClass('table-active', $(this).prop('checked'));
            });
            $(document).on('change', '.direction-checkbox', function() {
                selectAllCheckbox.prop('checked', $('.direction-checkbox:checked').length === $('.direction-checkbox').length);
                $(this).closest('tr').toggleClass('table-active', $(this).prop('checked'));
            });

            // ============ MODAL DE CRÉATION ============
            $('#createDirectionModal form').on('submit', function() { 
                $(this).find('button[type="submit"]').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Création...'); 
            });

            // ============ MODAL DE MODIFICATION ============
            $(document).on('click', '.edit-direction', function() {
                const id = $(this).data('id');
                $('#edit_nom').val($(this).data('nom'));
                $('#edit_code').val($(this).data('code') || '');
                $('#edit_description').val($(this).data('description') || '');
                $('#edit_type').val($(this).data('type'));
                $('#edit_couleur').val($(this).data('couleur') || '#3498db');
                $('#editColorPreview').text($(this).data('couleur') || '#3498db');
                $('#edit_telephone').val($(this).data('telephone') || '');
                $('#edit_email').val($(this).data('email') || '{{ $etablissement->email ?? '' }}');
                $('#edit_localisation').val($(this).data('localisation') || '');
                $('#edit_active').prop('checked', $(this).data('active') == 1);
                $('#editDirectionForm').attr('action', '/admin/directions/update/' + id);
                new bootstrap.Modal(document.getElementById('editDirectionModal')).show();
            });

            // ============ MODAL DE VISUALISATION ============
            let currentViewId = null;
            $(document).on('click', '.view-direction', function() {
                currentViewId = $(this).data('id');
                const couleur = $(this).data('couleur') || '#3498db';
                $('#view_nom').text($(this).data('nom'));
                $('#view_description').text($(this).data('description') || 'Aucune description');
                $('#view_type').html(`<span class="badge bg-soft-primary text-primary">${$(this).data('type-label')}</span>`);
                $('#view_code').html(`<code>${$(this).data('code') || '-'}</code>`);
                $('#view_telephone').text($(this).data('telephone') || '-');
                $('#view_email').text($(this).data('email') || '-');
                $('#view_localisation').text($(this).data('localisation') || '-');
                $('#view_responsable').text($(this).data('responsable') || 'Non assigné');
                $('#view_messages_count').text($(this).data('messages-count') || 0);
                $('#view_avatar').css('background-color', couleur).text($(this).data('nom').charAt(0).toUpperCase());
                
                const isActive = $(this).data('active') == 1;
                const badgeClass = isActive ? 'success' : 'secondary';
                const badgeIcon = isActive ? 'check-circle' : 'x-circle';
                const badgeText = isActive ? 'Active' : 'Inactive';
                $('#view_statut_badge').removeClass().addClass(`badge bg-soft-${badgeClass} text-${badgeClass}`).html(`<i class="feather-${badgeIcon} me-1"></i>${badgeText}`);
                
                new bootstrap.Modal(document.getElementById('viewDirectionModal')).show();
            });

            $('#view_edit_button').on('click', function() {
                if (currentViewId) {
                    $('#viewDirectionModal').modal('hide');
                    setTimeout(() => {
                        $(`.edit-direction[data-id="${currentViewId}"]`).click();
                    }, 300);
                }
            });

            // ============ ACTIONS SWEETALERT ============
            $(document).on('click', '.activer-direction', function(e) {
                e.preventDefault();
                Swal.fire({ title: 'Confirmer l\'activation', html: `<p>Activer <strong>${$(this).data('nom')}</strong> ?</p>`, icon: 'question', showCancelButton: true, confirmButtonText: 'Oui', confirmButtonColor: '#28a745' })
                    .then(r => r.isConfirmed && document.getElementById('activer-form-' + $(this).data('id')).submit());
            });
            $(document).on('click', '.desactiver-direction', function(e) {
                e.preventDefault();
                Swal.fire({ title: 'Confirmer la désactivation', html: `<p>Désactiver <strong>${$(this).data('nom')}</strong> ?<br><small class="text-warning">Les messages ne seront plus reçus.</small></p>`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Oui', confirmButtonColor: '#ffc107' })
                    .then(r => r.isConfirmed && document.getElementById('desactiver-form-' + $(this).data('id')).submit());
            });
            window.confirmDelete = function(id, nom) {
                Swal.fire({ title: 'Confirmer la suppression', html: `<p>Supprimer <strong>${nom}</strong> ?<br><small class="text-danger">Action irréversible.</small></p>`, icon: 'warning', showCancelButton: true, confirmButtonText: 'Oui', confirmButtonColor: '#dc3545' })
                    .then(r => r.isConfirmed && document.getElementById(`delete-form-${id}`).submit());
            };

            // ============ ASSIGNATION RESPONSABLE ============
            $(document).on('click', '.assigner-responsable', function(e) {
                e.preventDefault();
                $('#direction_nom').val($(this).data('nom'));
                $('#assignResponsableForm').attr('action', '/admin/directions/' + $(this).data('id') + '/assigner-responsable');
                $('#responsable_type').val('');
                $('#responsable_id').html('<option value="">Sélectionner d\'abord le type</option>');
                new bootstrap.Modal(document.getElementById('assignResponsableModal')).show();
            });

            $('#responsable_type').on('change', function() {
                const type = $(this).val();
                if (!type) { 
                    $('#responsable_id').html('<option value="">Sélectionner d\'abord le type</option>'); 
                    return; 
                }
                
                let url = '';
                if (type === 'enseignant') {
                    url = '{{ route('admin.enseignants.liste') }}';
                } else if (type === 'utilisateur') {
                    url = '{{ route('admin.utilisateurs.liste') }}';
                }
                
                $.ajax({ url: url, method: 'GET',
                    success: function(data) {
                        let options = '<option value="">Sélectionner un ' + (type === 'enseignant' ? 'enseignant' : 'utilisateur') + '</option>';
                        if (data && data.length) {
                            data.forEach(item => {
                                const nom = item.nom_complet || item.username || item.name;
                                options += `<option value="${item.id}">${nom}</option>`;
                            });
                        }
                        $('#responsable_id').html(options);
                    },
                    error: function() { 
                        $('#responsable_id').html('<option value="">Erreur de chargement</option>'); 
                    }
                });
            });

            // ============ RETRAIT RESPONSABLE ============
            $(document).on('click', '.retirer-responsable', function(e) {
                e.preventDefault();
                Swal.fire({ title: 'Confirmer le retrait', html: `<p>Retirer le responsable de <strong>${$(this).data('nom')}</strong> ?</p>`, icon: 'question', showCancelButton: true, confirmButtonText: 'Oui', confirmButtonColor: '#dc3545' })
                    .then(r => r.isConfirmed && $.ajax({ url: '/admin/directions/' + $(this).data('id') + '/retirer-responsable', method: 'DELETE', data: { _token: '{{ csrf_token() }}' }, success: r => r.success && location.reload() }));
            });
        });
    </script>
@endpush