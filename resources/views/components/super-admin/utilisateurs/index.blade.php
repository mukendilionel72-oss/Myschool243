@extends('base-super-admin')

@section('title')
    Gestion des super administrateurs - SchoolPro RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des super administrateurs</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.utilisateurs.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Super Administrateurs</li>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $superAdmins->total() }}</h2>
                                        <span class="text-muted">Total super admins</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>
                                        +{{ $stats['nouveaux_mois'] ?? 0 }} ce mois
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
                                        <i class="feather-shield fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['super_admins'] ?? 0 }}</h2>
                                        <span class="text-muted">Super admins</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-globe me-1"></i>
                                        Plateforme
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
                                        <i class="feather-user-check fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['actifs'] ?? 0 }}</h2>
                                        <span class="text-muted">Actifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @php
                                        $actifs = $stats['actifs'] ?? 0;
                                        $total = $stats['total'] ?? 1;
                                        $pourcentage = $total > 0 ? ($actifs / $total) * 100 : 0;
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
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-user-x fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ ($stats['total'] ?? 0) - ($stats['actifs'] ?? 0) }}</h2>
                                        <span class="text-muted">Inactifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-alert-circle me-1"></i>
                                        Comptes désactivés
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
                                            <a href="{{ route('dashboard.super-admin.utilisateurs.index') }}"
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
                                    <!-- Recherche -->
                                    <div class="col-lg-5">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher un super admin</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, email, username..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                                @if (request('search'))
                                                    <a href="{{ route('dashboard.super-admin.utilisateurs.index') }}"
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

                                    <!-- Filtres -->
                                    <div class="col-lg-7">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <select id="actifFilter" class="form-select"
                                                style="width: auto; min-width: 120px;">
                                                <option value="">Statut</option>
                                                <option value="1" {{ request('actif') === '1' ? 'selected' : '' }}>Actif</option>
                                                <option value="0" {{ request('actif') === '0' ? 'selected' : '' }}>Inactif</option>
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('dashboard.super-admin.utilisateurs.index') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('actif') !== null)
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('dashboard.super-admin.utilisateurs.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request()->has('actif') && request('actif') !== '')
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-user-check me-1"></i>
                                                    {{ request('actif') == '1' ? 'Actif' : 'Inactif' }}
                                                    <a href="{{ route('dashboard.super-admin.utilisateurs.index', array_merge(request()->except(['actif', 'page']))) }}"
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

                    <!-- [ Liste des Super Admins ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-shield me-2"></i>
                                    Liste des Super Administrateurs
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Nouveau super admin">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" 
                                               data-bs-toggle="modal" data-bs-target="#createSuperAdminModal">
                                                <i class="feather-plus"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer cette page
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('dashboard.super-admin.utilisateurs.index') }}"
                                                class="dropdown-item text-warning">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                @include('components.super-admin.utilisateurs.partials.super-admins-table', ['superAdmins' => $superAdmins])
                            </div>
                            @if ($superAdmins->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $superAdmins->firstItem() }} à {{ $superAdmins->lastItem() }} sur {{ $superAdmins->total() }} super administrateurs
                                        </div>
                                        <div id="paginationLinks">
                                            {{ $superAdmins->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Liste des Super Admins ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/home-page/Super-admin/footer/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>

    <!-- ============ MODAL DE CRÉATION SUPER ADMIN ============ -->
    <div class="modal fade" id="createSuperAdminModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-plus-circle me-2"></i>
                        Nouveau Super Administrateur
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createSuperAdminForm" method="POST">
                    @csrf
                    <input type="hidden" name="role_id" value="{{ $superAdminRoleId }}">
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nom complet <span class="text-danger">*</span></label>
                                <input type="text" name="nom_complet" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username <span class="text-danger">*</span></label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="text" name="telephone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Confirmation <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <div class="alert alert-info mb-0">
                                    <i class="feather-info me-2"></i>
                                    Les super administrateurs ont accès à toute la plateforme.
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="actif" id="actifCheckbox" checked>
                                    <label class="form-check-label" for="actifCheckbox">
                                        Actif
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-primary">Créer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL D'ÉDITION (DYNAMIQUE) ============ -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-edit me-2"></i>
                        Modifier le super administrateur
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div id="editModalContent">
                    <!-- Le contenu sera chargé dynamiquement via AJAX -->
                    <div class="modal-body text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-3">Chargement des données...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE VISUALISATION ============ -->
    <div class="modal fade" id="viewUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h5 class="modal-title fs-6">
                        <i class="feather-user me-2"></i>
                        Détails du super administrateur
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3">
                    <div class="row g-3">
                        <!-- En-tête avec photo et nom -->
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 bg-light rounded">
                                <div class="avatar-image" id="view_photo_container">
                                    <img id="view_photo" src="" alt="Photo" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover; display: none;">
                                    <div id="view_avatar_placeholder" class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle" style="width: 80px; height: 80px; font-size: 32px; display: flex;">
                                        <span id="view_initials"></span>
                                    </div>
                                </div>
                                <div>
                                    <h5 class="mb-1" id="view_nom"></h5>
                                    <span class="badge bg-danger" id="view_role_badge">
                                        <i class="feather-shield me-1"></i>Super Admin
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Informations personnelles -->
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="mb-3 fw-semibold">
                                    <i class="feather-info me-2"></i>Informations
                                </h6>
                                <table style="width: 100%; font-size: 0.9rem;">
                                    <tr>
                                        <td class="text-muted py-1" style="width: 40%;">Username:</td>
                                        <td class="py-1 fw-medium" id="view_username"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted py-1">Email:</td>
                                        <td class="py-1 fw-medium" id="view_email"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted py-1">Téléphone:</td>
                                        <td class="py-1 fw-medium" id="view_telephone"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted py-1">Statut:</td>
                                        <td class="py-1" id="view_statut"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Informations de connexion -->
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="mb-3 fw-semibold">
                                    <i class="feather-clock me-2"></i>Connexion
                                </h6>
                                <table style="width: 100%; font-size: 0.9rem;">
                                    <tr>
                                        <td class="text-muted py-1" style="width: 40%;">Date création:</td>
                                        <td class="py-1 fw-medium" id="view_date_creation"></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted py-1">Dernière connexion:</td>
                                        <td class="py-1 fw-medium" id="view_derniere_connexion"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" id="view_edit_button" class="btn btn-sm btn-primary">
                        <i class="feather-edit me-1"></i>Modifier
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE CHANGEMENT DE MOT DE PASSE ============ -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-key me-2"></i>
                        Changer le mot de passe
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="changePasswordForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p class="mb-3">Utilisateur: <strong id="password_user_name"></strong></p>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Nouveau mot de passe <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required minlength="6">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required minlength="6">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-warning">Changer le mot de passe</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFabSuper" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0" style="border-radius: 16px; background: white; min-width: 380px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadgeSuper">0 super admin(s) sélectionné(s)</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFabSuper"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massActivateBtnSuper" class="btn btn-success flex-fill" style="display: none;">
                        <i class="feather-user-check me-2"></i>
                        Activer (<span id="activateCountSuper">0</span>)
                    </button>
                    <button type="button" id="massDeactivateBtnSuper" class="btn btn-danger flex-fill" style="display: none;">
                        <i class="feather-user-x me-2"></i>
                        Désactiver (<span id="deactivateCountSuper">0</span>)
                    </button>
                    <button type="button" id="clearSelectionBtnSuper" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Formulaire caché pour actions de masse -->
    <form id="massActionForm" method="POST" action="" style="display: none;">
        @csrf
        @method('PUT')
        <input type="hidden" name="user_ids" id="massActionIds">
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
            padding: 0.35rem 0.65rem;
        }

        .fs-10 { font-size: 10px; }
        .fs-12 { font-size: 12px; }
        .fs-13 { font-size: 13px; }
        .fs-24 { font-size: 24px; }
        .fs-40 { font-size: 40px; }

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

        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }

        @keyframes slideIn {
            from { transform: translateY(100%); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }

        #massActionsFabSuper .card {
            animation: slideIn 0.3s ease;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // Initialisation des tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Expand card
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
                        url: '{{ route("dashboard.super-admin.utilisateurs.search") }}',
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
                results.forEach(function(user) {
                    html += `
                        <a href="#" class="list-group-item list-group-item-action d-flex align-items-center search-result" 
                           data-id="${user.id}" data-nom="${user.nom}">
                            <div class="flex-shrink-0">
                                <div class="avatar-text avatar-md bg-soft-danger text-danger rounded-circle">
                                    ${user.initials || 'U'}
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${user.nom}</strong>
                                    <small class="text-muted">
                                        <span class="badge bg-danger">
                                            <i class="feather-shield me-1"></i>Super Admin
                                        </span>
                                    </small>
                                </div>
                                <div class="d-flex align-items-center mt-1">
                                    <small class="text-muted">
                                        <i class="feather-mail me-1"></i>${user.email}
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
                const nom = $(this).data('nom');
                searchInput.val(nom);
                autocompleteResults.hide();
                window.location.href = '{{ route("dashboard.super-admin.utilisateurs.index") }}?search=' + encodeURIComponent(nom);
            });

            searchInput.on('keypress', function(e) {
                if (e.which === 13) {
                    const searchTerm = $(this).val().trim();
                    if (searchTerm.length >= 2) {
                        window.location.href = '{{ route("dashboard.super-admin.utilisateurs.index") }}?search=' + encodeURIComponent(searchTerm);
                    }
                }
            });

            // ============ FILTRES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route("dashboard.super-admin.utilisateurs.index") }}?';
                const params = [];

                const search = searchInput.val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const actif = $('#actifFilter').val();
                if (actif !== '') params.push('actif=' + encodeURIComponent(actif));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route("dashboard.super-admin.utilisateurs.index") }}';
                }
            });

            // ============ CRÉATION SUPER ADMIN (AJAX) ============
            $('#createSuperAdminForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = $(this).serialize();
                
                Swal.fire({
                    title: 'Création en cours...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: '{{ route("dashboard.super-admin.utilisateurs.store") }}',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.close();
                        $('#createSuperAdminModal').modal('hide');
                        $('#createSuperAdminForm')[0].reset();
                        
                        if (response.success) {
                            $('#super-admins .card-body').html(response.html);
                            reinitializeCheckboxes();
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let message = 'Une erreur est survenue';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: message
                        });
                    }
                });
            });

            // ============ MODAL D'ÉDITION ============
            $(document).on('click', '.edit-user', function(e) {
                e.preventDefault();
                
                const userId = $(this).data('id');
                
                $('#editModalContent').html(`
                    <div class="modal-body text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-3">Chargement des données...</p>
                    </div>
                `);
                
                $('#editUserModal').modal('show');
                
                $.ajax({
                    url: '{{ route("dashboard.super-admin.utilisateurs.edit-user", ["id" => ":id"]) }}'.replace(':id', userId),
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#editModalContent').html(response.html);
                        } else {
                            $('#editModalContent').html(`
                                <div class="modal-body text-center py-5">
                                    <div class="text-danger">
                                        <i class="feather-alert-triangle fs-40 mb-3"></i>
                                        <p>Erreur lors du chargement des données</p>
                                    </div>
                                </div>
                            `);
                        }
                    },
                    error: function() {
                        $('#editModalContent').html(`
                            <div class="modal-body text-center py-5">
                                <div class="text-danger">
                                    <i class="feather-alert-triangle fs-40 mb-3"></i>
                                    <p>Erreur lors du chargement des données</p>
                                </div>
                            </div>
                        `);
                    }
                });
            });

            // ============ MODAL DE VISUALISATION ============
            $(document).on('click', '.view-user-details', function(e) {
                e.preventDefault();
                
                const userId = $(this).data('id');
                
                Swal.fire({
                    title: 'Chargement...',
                    text: 'Récupération des données',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: '{{ route("dashboard.super-admin.utilisateurs.get-user", ["id" => ":id"]) }}'.replace(':id', userId),
                    method: 'GET',
                    success: function(response) {
                        Swal.close();
                        
                        if (response.success) {
                            const data = response.data;
                            
                            $('#view_nom').text(data.nom);
                            $('#view_username').text(data.username);
                            $('#view_email').text(data.email);
                            $('#view_telephone').text(data.telephone);
                            $('#view_date_creation').text(data.date_creation);
                            $('#view_derniere_connexion').text(data.derniere_connexion);
                            
                            if (data.actif) {
                                $('#view_statut').html('<span class="badge bg-success">Actif</span>');
                            } else {
                                $('#view_statut').html('<span class="badge bg-danger">Inactif</span>');
                            }
                            
                            if (data.photo) {
                                $('#view_photo').attr('src', data.photo).show();
                                $('#view_avatar_placeholder').hide();
                            } else {
                                $('#view_photo').hide();
                                $('#view_avatar_placeholder').show();
                                $('#view_initials').text(data.initiales);
                            }
                            
                            $('#view_edit_button').data('id', data.id);
                            
                            $('#viewUserModal').modal('show');
                        }
                    },
                    error: function(xhr, status, error) {
                        Swal.close();
                        console.error('Erreur AJAX:', error);
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Impossible de charger les détails'
                        });
                    }
                });
            });

            // ============ MODAL DE CHANGEMENT DE MOT DE PASSE ============
            $(document).on('click', '.change-password', function(e) {
                e.preventDefault();
                
                const id = $(this).data('id');
                const nom = $(this).data('nom');
                
                $('#password_user_name').text(nom);
                
                $('#changePasswordForm').attr('action', '{{ route("dashboard.super-admin.utilisateurs.update-password-ajax", ["id" => ":id"]) }}'.replace(':id', id));
                
                $('#changePasswordModal').modal('show');
            });

            $('#changePasswordForm').on('submit', function(e) {
                e.preventDefault();
                
                const formData = $(this).serialize();
                const actionUrl = $(this).attr('action');
                
                Swal.fire({
                    title: 'Mise à jour...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: actionUrl,
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.close();
                        $('#changePasswordModal').modal('hide');
                        $('#changePasswordForm')[0].reset();
                        
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let message = 'Une erreur est survenue';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: message
                        });
                    }
                });
            });

            // ============ SOUMISSION DU FORMULAIRE D'ÉDITION ============
            $(document).on('submit', '#editUserForm', function(e) {
                e.preventDefault();
                
                const formData = $(this).serialize();
                const userId = $(this).find('input[name="user_id"]').val();
                
                const actionUrl = '{{ route("dashboard.super-admin.utilisateurs.update-user", ["id" => ":id"]) }}'.replace(':id', userId);
                
                Swal.fire({
                    title: 'Mise à jour...',
                    text: 'Veuillez patienter',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });
                
                $.ajax({
                    url: actionUrl,
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.close();
                        $('#editUserModal').modal('hide');
                        
                        if (response.success) {
                            $('#super-admins .card-body').html(response.html);
                            reinitializeCheckboxes();
                            
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: response.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.close();
                        let message = 'Une erreur est survenue';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: message
                        });
                    }
                });
            });

            // ============ ACTIONS INDIVIDUELLES ============
            $(document).on('click', '.toggle-status', function(e) {
                e.preventDefault();
                
                const id = $(this).data('id');
                const nom = $(this).data('nom');
                const action = $(this).data('action');
                
                const title = action === 'activer' ? 'Activer' : 'Désactiver';
                const message = action === 'activer' 
                    ? `Êtes-vous sûr de vouloir activer <strong>${nom}</strong> ?`
                    : `Êtes-vous sûr de vouloir désactiver <strong>${nom}</strong> ?`;
                const icon = action === 'activer' ? 'question' : 'warning';
                const confirmButtonColor = action === 'activer' ? '#28a745' : '#dc3545';
                
                Swal.fire({
                    title: `Confirmer ${title}`,
                    html: message,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonText: `Oui, ${action}`,
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: confirmButtonColor
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = action === 'activer' 
                            ? '{{ route("dashboard.super-admin.utilisateurs.activer-ajax", ["id" => ":id"]) }}'.replace(':id', id)
                            : '{{ route("dashboard.super-admin.utilisateurs.desactiver-ajax", ["id" => ":id"]) }}'.replace(':id', id);
                        
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                _method: 'PUT'
                            },
                            success: function(response) {
                                if (response.success) {
                                    refreshCurrentTable();
                                    
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Succès',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    });
                                }
                            },
                            error: function(xhr) {
                                let message = 'Une erreur est survenue';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: message
                                });
                            }
                        });
                    }
                });
            });

            // ============ ACTIONS DE MASSE ============
            const massActionsFabSuper = $('#massActionsFabSuper');
            const selectAllSuper = $('#selectAllSuper');
            const selectedCountBadgeSuper = $('#selectedCountBadgeSuper');
            const massActivateBtnSuper = $('#massActivateBtnSuper');
            const massDeactivateBtnSuper = $('#massDeactivateBtnSuper');
            const activateCountSuper = $('#activateCountSuper');
            const deactivateCountSuper = $('#deactivateCountSuper');
            const clearSelectionBtnSuper = $('#clearSelectionBtnSuper');
            const closeMassActionsFabSuper = $('#closeMassActionsFabSuper');

            function updateMassActionsSuper() {
                const checkedCheckboxes = $('.super-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let actifs = 0;
                    let inactifs = 0;

                    checkedCheckboxes.each(function() {
                        if ($(this).data('actif')) actifs++; else inactifs++;
                    });

                    selectedCountBadgeSuper.text(`${count} super admin(s) sélectionné(s)`);

                    massActivateBtnSuper.hide();
                    massDeactivateBtnSuper.hide();

                    if (inactifs === count && count > 0) {
                        massActivateBtnSuper.show();
                        activateCountSuper.text(count);
                    }
                    
                    if (actifs === count && count > 0) {
                        massDeactivateBtnSuper.show();
                        deactivateCountSuper.text(count);
                    }

                    massActionsFabSuper.show();
                    $('tr').removeClass('table-active');
                    checkedCheckboxes.each(function() {
                        $(this).closest('tr').addClass('table-active');
                    });
                    
                } else {
                    massActionsFabSuper.hide();
                }
            }

            $(document).on('change', '.super-checkbox', function() {
                const allChecked = $('.super-checkbox:checked').length === $('.super-checkbox').length;
                selectAllSuper.prop('checked', allChecked);
                updateMassActionsSuper();
            });

            selectAllSuper.on('change', function() {
                $('.super-checkbox').prop('checked', $(this).prop('checked'));
                updateMassActionsSuper();
            });

            clearSelectionBtnSuper.on('click', function() {
                $('.super-checkbox').prop('checked', false);
                selectAllSuper.prop('checked', false);
                updateMassActionsSuper();
            });

            closeMassActionsFabSuper.on('click', function() {
                massActionsFabSuper.hide();
            });

            massActivateBtnSuper.on('click', function() {
                executeMassAction('activer');
            });

            massDeactivateBtnSuper.on('click', function() {
                executeMassAction('desactiver');
            });

            function executeMassAction(action) {
                const checkboxes = $('.super-checkbox:checked');
                const selectedIds = [];
                checkboxes.each(function() {
                    selectedIds.push($(this).val());
                });

                const actionText = action === 'activer' ? 'activer' : 'désactiver';
                const title = action === 'activer' ? 'Activation multiple' : 'Désactivation multiple';
                const icon = action === 'activer' ? 'question' : 'warning';
                const confirmColor = action === 'activer' ? '#28a745' : '#dc3545';
                
                Swal.fire({
                    title: `Confirmer ${title}`,
                    html: `<p>Êtes-vous sûr de vouloir ${actionText} <strong>${selectedIds.length}</strong> super administrateur(s) ?</p>`,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonText: `Oui, ${actionText}`,
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: confirmColor
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#massActionIds').val(selectedIds.join(','));
                        
                        const url = action === 'activer' 
                            ? '{{ route("dashboard.super-admin.utilisateurs.mass-activate") }}'
                            : '{{ route("dashboard.super-admin.utilisateurs.mass-deactivate") }}';
                        
                        $('#massActionForm').attr('action', url).submit();
                    }
                });
            }

            function refreshCurrentTable() {
                $.ajax({
                    url: '{{ route("dashboard.super-admin.utilisateurs.refresh-table") }}',
                    method: 'GET',
                    data: { tab: 'super-admins' },
                    success: function(response) {
                        if (response.success) {
                            $('#super-admins .card-body').html(response.html);
                            reinitializeCheckboxes();
                        }
                    }
                });
            }

            function reinitializeCheckboxes() {
                selectAllSuper.prop('checked', false);
                massActionsFabSuper.hide();
            }

            // ============ BOUTON ÉDITER DEPUIS LE MODAL DE VISUALISATION ============
            $('#view_edit_button').on('click', function() {
                const userId = $(this).data('id');
                $('#viewUserModal').modal('hide');
                
                setTimeout(function() {
                    $('.edit-user[data-id="' + userId + '"]').trigger('click');
                }, 500);
            });
        });
    </script>
@endpush