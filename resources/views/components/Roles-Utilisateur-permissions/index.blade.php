@extends('base')

@section('title')
    Gestion des accès - Rôles, Utilisateurs & Permissions - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des accès</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Administration</li>
                        <li class="breadcrumb-item active">Gestion des accès</li>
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
                        <div class="d-flex align-items-center gap-2">
                            <button type="button" class="btn btn-primary" id="btnAjouter" data-bs-toggle="modal"
                                data-bs-target="#addModal">
                                <i class="feather-plus me-2"></i>
                                <span>Ajouter</span>
                            </button>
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
                    <!-- Onglets -->
                    <div class="col-xxl-12 mb-4">
                        <ul class="nav nav-tabs" id="gestionAccesTabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab == 'roles' ? 'active' : '' }}" id="roles-tab"
                                    data-bs-toggle="tab" data-bs-target="#roles" type="button" role="tab"
                                    data-tab="roles">
                                    <i class="feather-layers me-2"></i>Rôles
                                    <span class="badge bg-primary ms-2">{{ $roles->count() }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab == 'utilisateurs' ? 'active' : '' }}"
                                    id="utilisateurs-tab" data-bs-toggle="tab" data-bs-target="#utilisateurs" type="button"
                                    role="tab" data-tab="utilisateurs">
                                    <i class="feather-users me-2"></i>Utilisateurs
                                    <span class="badge bg-primary ms-2">{{ $utilisateurs->total() }}</span>
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $activeTab == 'permissions' ? 'active' : '' }}"
                                    id="permissions-tab" data-bs-toggle="tab" data-bs-target="#permissions" type="button"
                                    role="tab" data-tab="permissions">
                                    <i class="feather-key me-2"></i>Permissions
                                    <span class="badge bg-primary ms-2">{{ $permissions->total() }}</span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="gestionAccesTabsContent">
                        <!-- ============ ONGLET RÔLES ============ -->
                        <div class="tab-pane fade {{ $activeTab == 'roles' ? 'show active' : '' }}" id="roles"
                            role="tabpanel" data-tab="roles">
                            @include(
                                'components/Roles-Utilisateur-permissions/agestion-acces.partials.roles-table',
                                [
                                    'roles' => $roles,
                                ]
                            )
                        </div>

                        <!-- ============ ONGLET UTILISATEURS ============ -->
                        <div class="tab-pane fade {{ $activeTab == 'utilisateurs' ? 'show active' : '' }}" id="utilisateurs"
                            role="tabpanel" data-tab="utilisateurs">
                            @include(
                                'components/Roles-Utilisateur-permissions/agestion-acces.partials/utilisateurs-table',
                                [
                                    'utilisateurs' => $utilisateurs,
                                ]
                            )
                        </div>

                        <!-- ============ ONGLET PERMISSIONS ============ -->
                        <div class="tab-pane fade {{ $activeTab == 'permissions' ? 'show active' : '' }}" id="permissions"
                            role="tabpanel" data-tab="permissions">
                            @include(
                                'components/Roles-Utilisateur-permissions/agestion-acces.partials/permissions-table',
                                [
                                    'permissions' => $permissions,
                                    'permissionsByModule' => $permissionsByModule,
                                    'categories' => $categories,
                                    'permissionsPerPage' => $permissionsPerPage,
                                    'permissionsPerPageOptions' => $permissionsPerPageOptions,
                                ]
                            )
                        </div>
                    </div>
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

    <!-- ============ MODAL AJOUT ============ -->
    @include('components/Roles-Utilisateur-permissions/agestion-acces.partials/add-modal', [
        'rolesList' => $rolesList,
        'permissionsByModule' => $permissionsByModule,
        'categories' => $categories,
    ])

    <!-- ============ MODAL ÉDITION UTILISATEUR ============ -->
    @include('components/Roles-Utilisateur-permissions/agestion-acces.partials/edit-utilisateur-modal', [
        'rolesList' => $rolesList,
        'permissionsByModule' => $permissionsByModule,
        'categories' => $categories,
    ])

    <!-- ============ MODAL DÉTAILS UTILISATEUR ============ -->
    @include('components/Roles-Utilisateur-permissions/agestion-acces.partials/utilisateur-details-modal', [
        'categories' => $categories,
    ])

    <!-- ========================================== -->
    <!-- MODAL D'ÉDITION DE RÔLE (CORRIGÉ) -->
    <!-- ========================================== -->
    @php
        use App\Helpers\PermissionHelper;
        use App\Models\Permission;

        // ============ Récupérer TOUTES les permissions ============
        $allPermissions = Permission::orderBy('name')->get();

        // Regrouper les permissions par catégorie pour le modal
        $permissionsByCategory = [];

        foreach ($allPermissions as $permission) {
            $category = 'AUTRES';
            foreach ($categories as $cat => $config) {
                foreach ($config['keywords'] as $keyword) {
                    if (strpos(strtolower($permission->name), $keyword) !== false) {
                        $category = $cat;
                        break 2;
                    }
                }
            }
            if (!isset($permissionsByCategory[$category])) {
                $permissionsByCategory[$category] = [];
            }
            $permissionsByCategory[$category][] = $permission;
        }

        // Trier les catégories
        uksort($permissionsByCategory, function ($a, $b) use ($categories) {
            $order = array_keys($categories);
            $posA = array_search($a, $order);
            $posB = array_search($b, $order);
            if ($posA === false) {
                $posA = 999;
            }
            if ($posB === false) {
                $posB = 999;
            }
            return $posA - $posB;
        });
    @endphp

    <div class="modal fade" id="editRoleModal" tabindex="-1" aria-labelledby="editRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editRoleModalLabel">
                        <i class="feather-edit-2 me-2"></i>Modifier le rôle
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <form id="editRoleForm" method="POST" action="">
                    @csrf
                    @method('PUT')

                    <!-- Champs cachés -->
                    <input type="hidden" id="edit_code_role" name="code_role" value="">
                    <input type="hidden" id="edit_niveau_hierarchique" name="niveau_hierarchique" value="10">

                    <div class="modal-body" style="padding: 1.5rem;">
                        <!-- INFORMATIONS DU RÔLE -->
                        <div class="row">
                            <div class="col-12 mb-3">
                                <label for="edit_nom_role" class="form-label">
                                    Nom du rôle <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control" id="edit_nom_role" name="nom_role" required>
                            </div>

                            <div class="col-12 mb-3">
                                <label for="edit_description" class="form-label">Description</label>
                                <textarea class="form-control" id="edit_description" name="description" rows="2"></textarea>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- PERMISSIONS -->
                        <div class="mb-3">
                            <h6 class="mb-2">Permissions</h6>
                            <small class="text-muted d-block mb-3">
                                <i class="feather-info me-1"></i>
                                Sélectionnez les permissions à attribuer à ce rôle.
                            </small>

                            <!-- Barre de recherche et boutons -->
                            <div
                                class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                                <div class="w-100 w-md-auto" style="min-width: 250px;">
                                    <input type="text" class="form-control form-control-sm" id="edit_role_search"
                                        placeholder="Rechercher une permission...">
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="edit_select_all">
                                        <i class="feather-check-square me-1"></i>Tout cocher
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-secondary"
                                        id="edit_deselect_all">
                                        <i class="feather-square me-1"></i>Tout décocher
                                    </button>
                                </div>
                            </div>

                            <!-- RÉSUMÉ DES CATÉGORIES -->
                            <div class="row g-2 mb-4" id="categorySummary">
                                @foreach (array_keys($permissionsByCategory) as $category)
                                    @php
                                        $catConfig = $categories[$category] ?? [
                                            'icon' => 'feather-folder',
                                            'color' => 'secondary',
                                        ];
                                        $safeCategoryId = Str::slug($category);
                                        $count = count($permissionsByCategory[$category]);
                                    @endphp
                                    <div class="col-6 col-md-4 col-lg-3">
                                        <div class="card bg-light border-0 category-filter h-100"
                                            data-category="{{ $category }}"
                                            style="cursor: pointer; transition: all 0.2s;">
                                            <div class="card-body py-2 px-3">
                                                <div class="d-flex align-items-center">
                                                    <div
                                                        class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2">
                                                        <i
                                                            class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <small
                                                            class="text-muted d-block text-truncate">{{ $category }}</small>
                                                        <strong
                                                            id="category_count_{{ $safeCategoryId }}">{{ $count }}</strong>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Message aucun résultat -->
                            <div id="edit_no_results" class="alert alert-info text-center" style="display: none;">
                                <i class="feather-info me-2"></i>Aucune permission trouvée
                            </div>

                            <!-- PERMISSIONS PAR CATÉGORIE -->
                            <div id="edit_permissions_container">
                                @foreach ($permissionsByCategory as $category => $categoryPermissions)
                                    @php
                                        $catConfig = $categories[$category] ?? [
                                            'icon' => 'feather-folder',
                                            'color' => 'secondary',
                                        ];
                                        $safeCategoryId = Str::slug($category);
                                        $catColor = $catConfig['color'];
                                    @endphp

                                    <div class="category-section mb-4" data-category="{{ $category }}"
                                        id="category_{{ $safeCategoryId }}">

                                        <!-- En-tête de catégorie -->
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-{{ $catColor }} bg-opacity-10 p-2 me-2">
                                                    <i class="{{ $catConfig['icon'] }} text-{{ $catColor }}"></i>
                                                </div>
                                                <h5 class="mb-0 me-3">{{ $category }}</h5>
                                                <span class="badge bg-{{ $catColor }}"
                                                    id="badge_{{ $safeCategoryId }}">
                                                    {{ count($categoryPermissions) }}
                                                </span>
                                            </div>
                                            <div class="d-flex gap-2">
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-{{ $catColor }} select-category"
                                                    data-category="{{ $category }}">
                                                    <i class="feather-check-square me-1"></i>Tout cocher
                                                </button>
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-secondary deselect-category"
                                                    data-category="{{ $category }}">
                                                    <i class="feather-square me-1"></i>Tout décocher
                                                </button>
                                            </div>
                                        </div>

                                        <!-- Cartes des permissions -->
                                        <div class="row g-2">
                                            @foreach ($categoryPermissions as $permission)
                                                @php
                                                    $formatted = PermissionHelper::formatPermissionName(
                                                        $permission->name,
                                                    );
                                                    $bgColorClass = explode(' ', $formatted['class'])[1] ?? 'secondary';
                                                    $parts = explode('_', $permission->name);
                                                    $module = strtoupper($parts[0] ?? 'AUTRES');
                                                    $entityShort = Str::limit($formatted['entity'], 18, '...');
                                                    $actionShort = Str::limit($formatted['action'], 10, '');
                                                    $nameShort = Str::limit($permission->name, 20, '...');
                                                @endphp

                                                <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-2 permission-card-wrapper"
                                                    data-permission-id="{{ $permission->id }}"
                                                    data-permission-name="{{ strtolower($permission->name) }}"
                                                    data-permission-category="{{ $category }}">

                                                    <div class="card h-100 border-0 shadow-sm permission-card"
                                                        style="cursor: pointer;"
                                                        onclick="toggleEditPermission({{ $permission->id }})"
                                                        data-bs-toggle="tooltip" data-bs-placement="top"
                                                        title="{{ $permission->description ?? $formatted['action'] }}">

                                                        <div class="card-body p-2">
                                                            <!-- Checkbox -->
                                                            <div class="form-check mb-1">
                                                                <input type="checkbox"
                                                                    class="form-check-input permission-checkbox edit-permission-checkbox"
                                                                    name="permissions[]"
                                                                    id="edit_perm_{{ $permission->id }}"
                                                                    value="{{ $permission->id }}"
                                                                    onclick="event.stopPropagation()">
                                                            </div>

                                                            <!-- En-tête -->
                                                            <div class="d-flex align-items-center mb-1">
                                                                <div class="rounded-circle bg-{{ $bgColorClass }} bg-opacity-10 p-1 me-1"
                                                                    style="width: 24px; height: 24px;">
                                                                    <i
                                                                        class="fas {{ $formatted['icon'] }} fa-xs text-{{ $bgColorClass }}"></i>
                                                                </div>
                                                                <div class="flex-grow-1">
                                                                    <span
                                                                        class="badge {{ $formatted['class'] }} d-block text-truncate"
                                                                        style="max-width: 100%;"
                                                                        title="{{ $formatted['action'] }}">
                                                                        {{ $actionShort }}
                                                                    </span>
                                                                </div>
                                                            </div>

                                                            <!-- Titre -->
                                                            <h6 class="card-title mb-1 small fw-bold text-truncate"
                                                                title="{{ $formatted['entity'] }}">
                                                                {{ $entityShort }}
                                                            </h6>

                                                            <!-- Nom technique -->
                                                            <p class="card-text mb-1">
                                                                <small class="text-muted">
                                                                    <code class="text-muted small text-truncate d-block"
                                                                        title="{{ $permission->name }}">
                                                                        {{ $nameShort }}
                                                                    </code>
                                                                </small>
                                                            </p>

                                                            <!-- Badges -->
                                                            <div
                                                                class="d-flex justify-content-between align-items-center mt-1 gap-1">
                                                                <span class="badge bg-{{ $catColor }}"
                                                                    style="font-size: 0.55rem; padding: 0.15rem 0.3rem;">
                                                                    {{ Str::limit($category, 8) }}
                                                                </span>
                                                                <span class="badge bg-light text-dark"
                                                                    style="font-size: 0.55rem; padding: 0.15rem 0.3rem;">
                                                                    {{ Str::limit($module, 4) }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        @if (!$loop->last)
                                            <hr class="my-4">
                                        @endif
                                    </div>
                                @endforeach
                            </div>

                            <!-- Résumé des sélections -->
                            <div class="alert alert-info mt-3" id="edit_selection_summary" style="display: none;">
                                <div class="d-flex align-items-center">
                                    <i class="feather-check-circle me-2"></i>
                                    <span id="edit_selected_count">0</span> permission(s) sélectionnée(s)
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="modal-footer"
                        style="position: sticky; bottom: 0; background: white; border-top: 1px solid #dee2e6;">
                        <div class="d-flex gap-2 w-100 justify-content-end">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                <i class="feather-x me-1"></i>Annuler
                            </button>
                            <button type="submit" class="btn btn-primary" id="editRoleSubmitBtn">
                                <i class="feather-save me-1"></i>Mettre à jour
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DES RÔLES SUPPRIMÉS ============ -->
    <div class="modal fade" id="deletedRolesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title">
                        <i class="feather-archive me-2"></i>
                        Rôles supprimés
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" id="deletedRolesContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-3 text-muted">Chargement des rôles supprimés...</p>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" onclick="refreshRolesTable()">Actualiser</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('styles')
    <style>
        .permissions-container {
            max-height: 400px;
            overflow-y: auto;
            padding: 10px;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            background-color: #f8f9fa;
        }

        .permissions-container .badge {
            font-size: 0.85rem;
            padding: 0.5rem;
            white-space: normal;
            text-align: left;
        }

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

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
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

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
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

        .modal-content {
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-body {
            max-height: calc(100vh - 250px);
            overflow-y: auto;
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

        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
            margin-bottom: 20px;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            padding: 10px 20px;
            margin-right: 10px;
            border-radius: 0;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-tabs .nav-link:hover {
            color: #3454d1;
            background-color: rgba(52, 84, 209, 0.05);
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 3px solid #3454d1;
        }

        .nav-tabs .nav-link i {
            margin-right: 8px;
        }

        /* Animation pour les onglets */
        .tab-pane {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .permissions-group {
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
        }

        .permissions-group h6 {
            color: #3454d1;
            border-bottom: 1px solid #e9ecef;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }

        .role-badge {
            font-size: 0.8rem;
            padding: 5px 10px;
            border-radius: 20px;
        }

        /* Styles des cartes de permission pour le modal */
        .permission-card {
            transition: all 0.2s ease;
            border: 1px solid rgba(0, 0, 0, 0.05) !important;
            position: relative;
        }

        .permission-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
            border-color: var(--bs-primary) !important;
        }

        .permission-card .form-check {
            position: absolute;
            top: 5px;
            right: 5px;
            z-index: 2;
        }

        .permission-card .form-check-input {
            cursor: pointer;
        }

        .permission-card .rounded-circle {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .permission-card .rounded-circle i {
            font-size: 12px;
        }

        .permission-card .card-title {
            font-size: 0.8rem;
            line-height: 1.2;
            margin-bottom: 0.25rem;
            padding-right: 20px;
        }

        .permission-card .badge {
            font-size: 0.65rem;
            padding: 0.25rem 0.4rem;
        }

        .permission-card code {
            font-size: 0.6rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .bg-opacity-10 {
            --bs-bg-opacity: 0.1;
        }

        .permission-card-wrapper {
            transition: opacity 0.2s ease, transform 0.2s ease;
        }

        .permission-card-wrapper.filtered-out {
            opacity: 0.3;
            transform: scale(0.95);
            pointer-events: none;
        }

        .category-filter:hover {
            background-color: var(--bs-primary) !important;
            color: white;
        }

        .category-filter:hover small,
        .category-filter:hover strong {
            color: white !important;
        }

        .category-filter.active {
            background-color: var(--bs-primary) !important;
            color: white;
        }

        .category-filter.active small,
        .category-filter.active strong {
            color: white !important;
        }

        /* Grille à 5 colonnes */
        @media (min-width: 1200px) {
            .col-lg-2 {
                flex: 0 0 20%;
                max-width: 20%;
            }
        }

        /* Pour les très petits écrans */
        @media (max-width: 575px) {
            .col-sm-6 {
                flex: 0 0 50%;
                max-width: 50%;
            }
        }

        [title] {
            cursor: help;
        }

        .modal-dialog.modal-xl {
            max-width: 95%;
            margin: 1.75rem auto;
        }

        @media (min-width: 1600px) {
            .modal-dialog.modal-xl {
                max-width: 1500px;
            }
        }

        .min-width-0 {
            min-width: 0;
        }

        /* ==========================================
           STYLES DES MODALS - VERSION CORRIGÉE
           ========================================== */

        /* ✅ Empêcher le décalage de la page */
        .modal-open {
            overflow: auto !important;
            padding-right: 0 !important;
        }

        .modal-open .modal {
            overflow-x: hidden !important;
            overflow-y: auto !important;
        }

        /* ✅ Style de base des modals */
        .modal {
            overflow-y: auto !important;
            padding-right: 0 !important;
        }

        .modal.fade .modal-dialog {
            transition: transform 0.2s ease-out !important;
            transform: translate(0, -20px) !important;
        }

        .modal.show .modal-dialog {
            transform: translate(0, 0) !important;
        }

        /* ✅ Fix pour les scrollbars */
        .modal-content {
            border: none !important;
            border-radius: 8px !important;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2) !important;
        }

        /* ==========================================
           MODAL DES RÔLES SUPPRIMÉS - VERSION FIXE
           Le modal reste fixe, seul le contenu défile
           ========================================== */

        /* ✅ DÉSACTIVER LES ANIMATIONS DE MOUVEMENT */
        #deletedRolesModal.fade .modal-dialog {
            transition: none;
            transform: none;
        }

        #deletedRolesModal.show .modal-dialog {
            transform: none;
        }

        /* ✅ CONTENEUR PRINCIPAL - FIXE */
        #deletedRolesModal .modal-dialog {
            position: relative;
            width: auto;
            max-width: 800px;
            margin: 1.75rem auto;
            pointer-events: none;
        }

        /* ✅ CONTENU DU MODAL - HAUTEUR FIXE AVEC COLONNE FLEX */
        #deletedRolesModal .modal-content {
            max-height: 90vh;
            min-height: 200px;
            display: flex;
            flex-direction: column;
            border: none;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            pointer-events: auto;
            background-color: #fff;
        }

        /* ✅ EN-TÊTE - FIXE */
        #deletedRolesModal .modal-header {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.5rem;
            background-color: #f8f9fa;
            border-bottom: 1px solid #dee2e6;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }

        #deletedRolesModal .modal-header h5 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
            color: #333;
        }

        #deletedRolesModal .modal-header .btn-close {
            padding: 0.5rem;
            margin: -0.5rem -0.5rem -0.5rem auto;
        }

        /* ✅ CORPS DU MODAL - SCROLLABLE */
        #deletedRolesModal .modal-body {
            flex: 1 1 auto;
            overflow-y: auto;
            overflow-x: hidden;
            padding: 0;
            background-color: #fff;
            scrollbar-width: thin;
            scrollbar-color: #c1c1c1 #f1f1f1;
        }

        /* Personnalisation de la scrollbar */
        #deletedRolesModal .modal-body::-webkit-scrollbar {
            width: 8px;
        }

        #deletedRolesModal .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        #deletedRolesModal .modal-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        #deletedRolesModal .modal-body::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* ✅ PIED DU MODAL - FIXE */
        #deletedRolesModal .modal-footer {
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding: 1rem 1.5rem;
            background-color: #f8f9fa;
            border-top: 1px solid #dee2e6;
            border-bottom-left-radius: 12px;
            border-bottom-right-radius: 12px;
            gap: 0.5rem;
        }

        #deletedRolesModal .modal-footer .btn {
            min-width: 100px;
        }

        #deletedRolesModal .modal-footer .btn-secondary {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }

        #deletedRolesModal .modal-footer .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        /* ✅ TABLEAU DANS LE MODAL - ADAPTATIF */
        #deletedRolesModal .table-responsive {
            width: 100%;
            overflow-x: auto;
            border: none;
            margin: 0;
        }

        #deletedRolesModal .table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        #deletedRolesModal .table th {
            position: sticky;
            top: 0;
            background-color: #f8f9fa;
            color: #495057;
            font-weight: 600;
            padding: 0.75rem 1rem;
            border-bottom: 2px solid #dee2e6;
            white-space: nowrap;
            z-index: 10;
        }

        #deletedRolesModal .table td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #dee2e6;
            background-color: #fff;
        }

        #deletedRolesModal .table tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        #deletedRolesModal .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ✅ BADGES DANS LE TABLEAU */
        #deletedRolesModal .badge {
            display: inline-block;
            padding: 0.35rem 0.65rem;
            font-size: 0.75rem;
            font-weight: 500;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.375rem;
        }

        #deletedRolesModal .badge.bg-light {
            background-color: #f8f9fa;
            color: #212529;
            border: 1px solid #dee2e6;
        }

        #deletedRolesModal .badge.bg-warning {
            background-color: #ffc107;
            color: #212529;
        }

        /* ✅ BOUTON DE RESTAURATION */
        #deletedRolesModal .btn-success {
            background-color: #28a745;
            border-color: #28a745;
            color: white;
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            line-height: 1.5;
            border-radius: 0.375rem;
            transition: all 0.15s ease-in-out;
            white-space: nowrap;
        }

        #deletedRolesModal .btn-success:hover {
            background-color: #218838;
            border-color: #1e7e34;
        }

        #deletedRolesModal .btn-success i {
            margin-right: 0.25rem;
        }

        /* ✅ MESSAGE "AUCUN RÔLE" */
        #deletedRolesModal .text-center.py-5 {
            padding: 3rem 1rem;
        }

        #deletedRolesModal .text-center.py-5 i {
            display: block;
            margin-bottom: 1rem;
            color: #6c757d;
        }

        #deletedRolesModal .text-center.py-5 p {
            margin-bottom: 0;
            color: #6c757d;
            font-size: 0.95rem;
        }

        /* ✅ RESPONSIVE - ADAPTATION SELON L'ÉCRAN */
        @media (max-width: 992px) {
            #deletedRolesModal .modal-dialog {
                max-width: 90%;
            }
        }

        @media (max-width: 768px) {
            #deletedRolesModal .modal-dialog {
                max-width: 95%;
                margin: 1rem auto;
            }
            
            #deletedRolesModal .modal-header,
            #deletedRolesModal .modal-footer {
                padding: 0.75rem 1rem;
            }
            
            #deletedRolesModal .modal-header h5 {
                font-size: 1.1rem;
            }
            
            #deletedRolesModal .table th,
            #deletedRolesModal .table td {
                padding: 0.5rem 0.75rem;
                font-size: 0.85rem;
            }
            
            #deletedRolesModal .btn-success {
                padding: 0.25rem 0.5rem;
                font-size: 0.8rem;
            }
            
            #deletedRolesModal .modal-footer .btn {
                min-width: 80px;
            }
        }

        @media (max-width: 576px) {
            #deletedRolesModal .modal-dialog {
                max-width: 98%;
                margin: 0.5rem auto;
            }
            
            #deletedRolesModal .modal-content {
                border-radius: 8px;
            }
            
            #deletedRolesModal .modal-header h5 {
                font-size: 1rem;
            }
            
            #deletedRolesModal .table th,
            #deletedRolesModal .table td {
                padding: 0.4rem 0.5rem;
                font-size: 0.8rem;
            }
            
            #deletedRolesModal .badge {
                font-size: 0.65rem;
                padding: 0.25rem 0.4rem;
            }
            
            #deletedRolesModal .modal-footer .btn {
                min-width: auto;
                font-size: 0.85rem;
            }
        }

        /* ✅ POUR LES TRÈS PETITS ÉCRANS */
        @media (max-width: 400px) {
            #deletedRolesModal .table th,
            #deletedRolesModal .table td {
                padding: 0.3rem 0.4rem;
                font-size: 0.7rem;
            }
            
            #deletedRolesModal .btn-success {
                padding: 0.2rem 0.4rem;
                font-size: 0.7rem;
            }
            
            #deletedRolesModal .btn-success i {
                display: none; /* Cache l'icône sur très petit écran */
            }
        }

        /* ✅ FIX POUR LE BODY QUAND LE MODAL EST OUVERT */
        body.modal-open {
            overflow: auto !important;
            position: static !important;
            width: 100% !important;
            padding-right: 0 !important;
        }

        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5) !important;
        }
    </style>
@endpush

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ============ CONFIGURATION CSRF ============
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        const getCsrfToken = () => {
            return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        };

        (function verifyCsrfToken() {
            const token = getCsrfToken();
            if (!token) {
                console.error('❌ Meta tag CSRF manquant');
                const meta = document.createElement('meta');
                meta.name = 'csrf-token';
                meta.content = '{{ csrf_token() }}';
                document.head.appendChild(meta);
                console.log('✅ Meta tag CSRF créé');
            }
        })();

        // ============ GESTION DES ONGLETS ============
        $(document).ready(function() {
            // Sauvegarder l'onglet actif dans l'URL
            $('#gestionAccesTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
                const tab = $(e.target).data('tab');
                const url = new URL(window.location);
                url.searchParams.set('tab', tab);
                window.history.pushState({}, '', url);

                // Mettre à jour le bouton Ajouter selon l'onglet
                updateAddButton(tab);
            });

            function updateAddButton(tab) {
                const btnAjouter = $('#btnAjouter');
                btnAjouter.removeData('bs.modal');

                switch (tab) {
                    case 'roles':
                        btnAjouter.text('Ajouter un rôle');
                        btnAjouter.attr('data-bs-target', '#addRoleModal');
                        break;
                    case 'utilisateurs':
                        btnAjouter.text('Ajouter un utilisateur');
                        btnAjouter.attr('data-bs-target', '#addUtilisateurModal');
                        break;
                    case 'permissions':
                        btnAjouter.hide();
                        return;
                }
                btnAjouter.show();
            }

            // Initialiser le bouton Ajouter
            updateAddButton('{{ $activeTab }}');

            console.log('✅ jQuery chargé');
            console.log('🟢 Application SchoolApp RDC initialisée');
        });

        // ============ CLASSE API SERVICE ============
        class ApiService {
            static async request(url, method = 'POST', data = null) {
                const options = {
                    method: method,
                    headers: {
                        'X-CSRF-TOKEN': getCsrfToken(),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                };

                if (data) {
                    if (data instanceof FormData) {
                        options.body = data;
                    } else {
                        options.headers['Content-Type'] = 'application/json';
                        options.body = JSON.stringify(data);
                    }
                }

                try {
                    const response = await fetch(url, options);

                    if (response.status === 419) {
                        throw new Error('Session expirée. Rafraîchissez la page.');
                    }

                    if (!response.ok) {
                        const errorData = await response.json().catch(() => ({}));
                        throw new Error(errorData.message || `Erreur ${response.status}`);
                    }

                    return await response.json();
                } catch (error) {
                    console.error('❌ Erreur API:', error);
                    throw error;
                }
            }

            static async get(url) {
                return this.request(url, 'GET');
            }

            static async post(url, data = null) {
                return this.request(url, 'POST', data);
            }

            static async put(url, data = null) {
                return this.request(url, 'PUT', data);
            }

            static async delete(url) {
                return this.request(url, 'DELETE');
            }
        }

        // ============ CLASSE CONFIRMATION ============
        class ConfirmationDialog {
            static async confirm(options) {
                const result = await Swal.fire({
                    title: options.title || 'Confirmer',
                    html: options.html || '<p>Confirmer cette action ?</p>',
                    icon: options.icon || 'question',
                    showCancelButton: true,
                    confirmButtonText: options.confirmText || 'Oui',
                    cancelButtonText: options.cancelText || 'Annuler',
                    confirmButtonColor: options.confirmColor || '#3454d1',
                    reverseButtons: true,
                    allowOutsideClick: false,
                    showLoaderOnConfirm: options.showLoader || false,
                    preConfirm: options.preConfirm || null
                });

                return result;
            }

            static async success(message, title = 'Succès !', timer = 2000) {
                await Swal.fire({
                    icon: 'success',
                    title: title,
                    text: message,
                    timer: timer,
                    showConfirmButton: false,
                    timerProgressBar: true
                });
            }

            static async error(message, title = 'Erreur') {
                await Swal.fire({
                    icon: 'error',
                    title: title,
                    text: message,
                    confirmButtonColor: '#dc3545'
                });
            }
        }

        // ============ GESTION DES RÔLES ============
        class RoleManager {
            static async delete(id, nom) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Supprimer le rôle',
                        html: `
                            <p>Supprimer le rôle <strong>${nom}</strong> ?</p>
                            <div class="alert alert-danger mt-3">
                                <i class="feather-alert-triangle me-1"></i>
                                <small>Cette action est réversible (soft delete).</small>
                            </div>
                        `,
                        icon: 'warning',
                        confirmText: 'Oui, supprimer',
                        confirmColor: '#dc3545'
                    });

                    if (result.isConfirmed) {
                        const response = await ApiService.delete(`/admin/gestion-acces/roles/${id}`);

                        if (response.success) {
                            await ConfirmationDialog.success('Rôle supprimé avec succès');
                            $('#roles').html(response.html);
                        }
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }
        }

        // ============ GESTION DES UTILISATEURS ============
        class UtilisateurManager {
            static async edit(id) {
                console.log('🟢 UtilisateurManager.edit appelé pour ID:', id);

                // Ouvrir le modal
                const modal = new bootstrap.Modal(document.getElementById('editUtilisateurModal'));
                modal.show();

                // Charger les données avec la fonction du modal
                if (typeof window.loadEditUserData === 'function') {
                    window.loadEditUserData(id);
                } else {
                    console.error('❌ loadEditUserData non trouvée');
                    try {
                        const result = await ApiService.get(`/admin/gestion-acces/utilisateurs/${id}/edit`);
                        if (result.success) {
                            $('#edit_nom_complet').val(result.utilisateur.personne.nom_complet);
                            $('#edit_email').val(result.utilisateur.email);
                            $('#edit_telephone').val(result.utilisateur.telephone);
                            $('#edit_username').val(result.utilisateur.username);
                            $('#edit_role_id').val(result.utilisateur.role_id);
                            $('#edit_actif').prop('checked', result.utilisateur.actif == 1);

                            $('.edit_user_permission_checkbox').prop('checked', false);

                            if (result.permissions && result.permissions.length) {
                                result.permissions.forEach(permId => {
                                    $(`#edit_user_perm_${permId}`).prop('checked', true);
                                });
                            }
                        }
                    } catch (error) {
                        await ConfirmationDialog.error(error.message);
                    }
                }
            }

            static async delete(id, nom) {
                try {
                    const result = await ConfirmationDialog.confirm({
                        title: 'Supprimer l\'utilisateur',
                        html: `
                            <p>Supprimer l'utilisateur <strong>${nom}</strong> ?</p>
                            <div class="alert alert-danger mt-3">
                                <i class="feather-alert-triangle me-1"></i>
                                <small>Cette action est irréversible.</small>
                            </div>
                        `,
                        icon: 'warning',
                        confirmText: 'Oui, supprimer',
                        confirmColor: '#dc3545'
                    });

                    if (result.isConfirmed) {
                        const response = await ApiService.delete(`/admin/gestion-acces/utilisateurs/${id}`);

                        if (response.success) {
                            await ConfirmationDialog.success('Utilisateur supprimé avec succès');
                            $('#utilisateurs').html(response.html);
                        }
                    }
                } catch (error) {
                    await ConfirmationDialog.error(error.message);
                }
            }
        }

        // ============ GESTION DES PERMISSIONS ============
        class PermissionManager {
            static refresh() {
                window.location.reload();
            }
        }

        // ============ FONCTIONS DU MODAL D'ÉDITION DE RÔLE (CORRIGÉES) ============
        let currentCategoryFilter = '';

        function updateSelectionCounter() {
            const count = $('.edit-permission-checkbox:checked').length;
            $('#edit_selected_count').text(count);
            $('#edit_selection_summary').toggle(count > 0);
        }

        $('#edit_select_all').on('click', function() {
            if (currentCategoryFilter) {
                $(`.category-section[data-category="${currentCategoryFilter}"] .edit-permission-checkbox`).prop('checked', true);
            } else {
                $('.edit-permission-checkbox').prop('checked', true);
            }
            updateSelectionCounter();
        });

        $('#edit_deselect_all').on('click', function() {
            if (currentCategoryFilter) {
                $(`.category-section[data-category="${currentCategoryFilter}"] .edit-permission-checkbox`).prop('checked', false);
            } else {
                $('.edit-permission-checkbox').prop('checked', false);
            }
            updateSelectionCounter();
        });

        $('.select-category').on('click', function() {
            const category = $(this).data('category');
            $(`.category-section[data-category="${category}"] .edit-permission-checkbox`).prop('checked', true);
            updateSelectionCounter();
        });

        $('.deselect-category').on('click', function() {
            const category = $(this).data('category');
            $(`.category-section[data-category="${category}"] .edit-permission-checkbox`).prop('checked', false);
            updateSelectionCounter();
        });

        $(document).on('change', '.edit-permission-checkbox', updateSelectionCounter);

        // ✅ FONCTION DE FILTRAGE CORRIGÉE
        function filterPermissions() {
            const searchTerm = $('#edit_role_search').val().toLowerCase().trim();
            let hasVisible = false;

            // 1. Masquer toutes les sections
            $('.category-section').hide();

            // 2. Déterminer les sections à afficher
            let sectionsToShow = $('.category-section');
            if (currentCategoryFilter) {
                sectionsToShow = $(`.category-section[data-category="${currentCategoryFilter}"]`);
            }

            // 3. Pour chaque section à afficher
            sectionsToShow.each(function() {
                const $section = $(this);
                const category = $section.data('category');
                const safeCategoryId = category.replace(/[^a-zA-Z0-9]/g, '-').toLowerCase();
                let sectionHasVisible = false;
                let visibleCount = 0;

                // 4. Filtrer les cartes dans cette section
                $section.find('.permission-card-wrapper').each(function() {
                    const $card = $(this);
                    const permName = $card.data('permission-name') || '';
                    const matchesSearch = searchTerm === '' || permName.indexOf(searchTerm) > -1;

                    if (matchesSearch) {
                        $card.removeClass('filtered-out').show();
                        sectionHasVisible = true;
                        hasVisible = true;
                        visibleCount++;
                    } else {
                        $card.addClass('filtered-out').hide();
                    }
                });

                // 5. Afficher ou masquer la section
                if (sectionHasVisible) {
                    $section.show();
                    $(`#badge_${safeCategoryId}`).text(visibleCount);
                } else {
                    $section.hide();
                    $(`#badge_${safeCategoryId}`).text(0);
                }
            });

            // 6. Gérer le message "aucun résultat"
            if (!hasVisible) {
                $('#edit_no_results').show();
                $('#edit_permissions_container').hide();
            } else {
                $('#edit_no_results').hide();
                $('#edit_permissions_container').show();
            }
        }

        $('#edit_role_search').on('keyup', filterPermissions);

        // ✅ FILTRE PAR CATÉGORIE CORRIGÉ
        $('.category-filter').on('click', function() {
            const category = $(this).data('category');
            
            // Gérer l'activation visuelle
            $('.category-filter').removeClass('active border-primary');
            
            if (currentCategoryFilter === category) {
                // Désactiver le filtre
                currentCategoryFilter = '';
                $(this).removeClass('active border-primary');
                console.log('🔽 Filtre désactivé');
            } else {
                // Activer le filtre
                currentCategoryFilter = category;
                $(this).addClass('active border-primary');
                console.log('🔼 Filtre activé pour:', category);
            }
            
            // Appliquer le filtre
            filterPermissions();
        });

        async function openEditRoleModal(roleId) {
            console.log('🟢 Tentative d\'ouverture du modal pour le rôle ID:', roleId);

            try {
                const response = await fetch(`/admin/gestion-acces/roles/${roleId}/edit`, {
                    method: 'GET',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                if (!response.ok) throw new Error(`Erreur HTTP ${response.status}`);

                const result = await response.json();
                console.log('🟢 Données reçues:', result);

                if (result.success) {
                    const form = $('#editRoleForm');
                    form.attr('action', `/admin/gestion-acces/roles/${roleId}`);

                    $('#edit_code_role').val(result.role.code_role);
                    $('#edit_nom_role').val(result.role.nom_role);
                    $('#edit_description').val(result.role.description);
                    $('#edit_niveau_hierarchique').val(result.role.niveau_hierarchique || 10);

                    // ✅ OUVRIR LE MODAL D'ABORD
                    const modalElement = document.getElementById('editRoleModal');
                    const modal = new bootstrap.Modal(modalElement);
                    modal.show();
                    
                    // ✅ ATTENDRE QUE LE MODAL SOIT COMPLÈTEMENT CHARGÉ
                    setTimeout(() => {
                        // DÉCOCHER TOUTES LES CHECKBOXES D'ABORD
                        $('.edit-permission-checkbox').prop('checked', false);

                        // COCHER LES PERMISSIONS DU RÔLE
                        if (result.permissions && result.permissions.length) {
                            console.log('🔑 Permissions à cocher:', result.permissions);
                            
                            let foundCount = 0;
                            
                            // PREMIÈRE MÉTHODE: par ID
                            result.permissions.forEach(permId => {
                                const $checkbox = $(`#edit_perm_${permId}`);
                                if ($checkbox.length) {
                                    $checkbox.prop('checked', true);
                                    foundCount++;
                                    console.log(`✅ Permission ${permId} cochée par ID`);
                                }
                            });
                            
                            // DEUXIÈME MÉTHODE: par data-permission-id (fallback)
                            if (foundCount === 0) {
                                console.log('⚠️ Tentative par data-permission-id...');
                                result.permissions.forEach(permId => {
                                    const $card = $(`.permission-card-wrapper[data-permission-id="${permId}"]`);
                                    if ($card.length) {
                                        const $checkbox = $card.find('.edit-permission-checkbox');
                                        $checkbox.prop('checked', true);
                                        foundCount++;
                                        console.log(`✅ Permission ${permId} cochée par data-permission-id`);
                                    }
                                });
                            }
                            
                            console.log(`📊 ${foundCount}/${result.permissions.length} permissions cochées`);
                        } else {
                            console.log('ℹ️ Aucune permission à cocher pour ce rôle');
                        }

                        // Réinitialiser les filtres
                        $('#edit_role_search').val('');
                        $('.category-filter').removeClass('active border-primary');
                        currentCategoryFilter = '';
                        
                        // Réinitialiser l'affichage
                        $('.category-section').show();
                        $('.permission-card-wrapper').removeClass('filtered-out').show();

                        // Réinitialiser les badges
                        $('.category-section').each(function() {
                            const $section = $(this);
                            const category = $section.data('category');
                            const safeCategoryId = category.replace(/[^a-zA-Z0-9]/g, '-').toLowerCase();
                            const totalCards = $section.find('.permission-card-wrapper').length;
                            $(`#badge_${safeCategoryId}`).text(totalCards);
                        });

                        updateSelectionCounter();
                        
                        console.log('🟢 Modal ouvert avec succès');
                    }, 300); // Délai pour laisser le modal se charger
                }
            } catch (error) {
                console.error('🔴 Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: error.message
                });
            }
        }

        window.toggleEditPermission = function(permissionId) {
            const checkbox = $(`#edit_perm_${permissionId}`);
            checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
        };

        // ==========================================
        // GESTIONNAIRE DE SOUMISSION ÉDITION RÔLE
        // ==========================================
        $('#editRoleForm').on('submit', async function(e) {
            e.preventDefault();
            const url = $(this).attr('action');
            const formData = new FormData(this);
            formData.append('_method', 'PUT');

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                if (!response.ok) throw new Error(`Erreur HTTP ${response.status}`);

                const data = await response.json();

                if (data.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        text: 'Rôle mis à jour avec succès',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });

                    const modalElement = document.getElementById('editRoleModal');
                    if (modalElement) {
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) modal.hide();
                    }

                    setTimeout(() => {
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                    }, 100);

                    $('#roles').html(data.html);
                }
            } catch (error) {
                console.error('Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: error.message
                });
            }
        });

        // ==========================================
        // GESTIONNAIRE DE SOUMISSION AJOUT RÔLE
        // ==========================================
        $('#addRoleForm').on('submit', async function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            console.log('🟢=== SOUMISSION AJOUT RÔLE ===');
            console.log('📋 Données:', Object.fromEntries(formData));

            try {
                const response = await fetch('/admin/gestion-acces/roles', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                if (!response.ok) {
                    const errorData = await response.json();
                    console.error('❌ Erreur validation:', errorData);
                    throw new Error(errorData.message || `Erreur ${response.status}`);
                }

                const data = await response.json();

                if (data.success) {
                    await Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        text: 'Rôle créé avec succès',
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });

                    const modalElement = document.getElementById('addRoleModal');
                    if (modalElement) {
                        const modal = bootstrap.Modal.getInstance(modalElement);
                        if (modal) modal.hide();
                    }

                    setTimeout(() => {
                        $('body').removeClass('modal-open');
                        $('.modal-backdrop').remove();
                    }, 100);

                    $('#roles').html(data.html);
                    $(this)[0].reset();
                }
            } catch (error) {
                console.error('❌ Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: error.message
                });
            }
        });

        // ==========================================
        // NOTE: LE GESTIONNAIRE AJOUT UTILISATEUR EST DANS add-modal.blade.php
        // ==========================================

        // Boutons "Tout cocher / Tout décocher"
        $('.select-all-permissions').on('click', function() {
            const target = $(this).data('target');
            $(target + ' .permission-checkbox').prop('checked', true);
        });

        $('.deselect-all-permissions').on('click', function() {
            const target = $(this).data('target');
            $(target + ' .permission-checkbox').prop('checked', false);
        });

// ==========================================
// BOUTON VOIR LES RÔLES SUPPRIMÉS - CORRIGÉ
// ==========================================
$(document).on('click', '#viewDeletedRolesBtn', function() {
    console.log('✅ Clic détecté sur le bouton rôles supprimés');
    
    // ✅ 1. Enlever le focus de l'élément actif
    if (document.activeElement) {
        document.activeElement.blur();
    }
    
    // ✅ 2. Fermer proprement les autres modals
    $('.modal').modal('hide');
    
    // ✅ 3. Attendre que les autres modals soient fermés
    setTimeout(function() {
        
        // ✅ 4. Réinitialiser le contenu avec loader
        $('#deletedRolesContent').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-3 text-muted">Chargement des rôles supprimés...</p>
            </div>
        `);
        
        // ✅ 5. Ouvrir le modal avec un léger délai
        $('#deletedRolesModal').modal('show');
        
        // ✅ 6. Charger les rôles supprimés via AJAX
        fetch('/admin/gestion-acces/roles/deleted', {
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Erreur réseau');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                $('#deletedRolesContent').html(data.html);
                
                // Attacher les événements aux boutons de restauration
                $('.restore-role-btn').on('click', function() {
                    const roleId = $(this).data('id');
                    const roleName = $(this).data('name');
                    
                    Swal.fire({
                        title: 'Confirmer la restauration',
                        html: `<p>Voulez-vous restaurer le rôle <strong>${roleName}</strong> ?</p>`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Oui, restaurer',
                        cancelButtonText: 'Annuler',
                        confirmButtonColor: '#28a745',
                        showLoaderOnConfirm: true,
                        preConfirm: () => {
                            return fetch(`/admin/gestion-acces/roles/${roleId}/restore`, {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                    'Accept': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                }
                            })
                            .then(response => {
                                if (!response.ok) throw new Error('Erreur lors de la restauration');
                                return response.json();
                            })
                            .catch(error => {
                                Swal.showValidationMessage(`Erreur: ${error.message}`);
                            });
                        }
                    }).then((result) => {
                        if (result.isConfirmed && result.value && result.value.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès !',
                                text: result.value.message || `Le rôle ${roleName} a été restauré.`,
                                timer: 2000,
                                showConfirmButton: false,
                                timerProgressBar: true
                            }).then(() => {
                                $('#deletedRolesModal').modal('hide');
                                refreshRolesTable();
                            });
                        }
                    });
                });
            } else {
                $('#deletedRolesContent').html(`
                    <div class="text-center py-5">
                        <i class="feather-alert-circle fs-40 text-danger mb-3"></i>
                        <p class="text-muted">Erreur lors du chargement des données</p>
                    </div>
                `);
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            $('#deletedRolesContent').html(`
                <div class="text-center py-5">
                    <i class="feather-alert-circle fs-40 text-danger mb-3"></i>
                    <p class="text-muted">Erreur de chargement</p>
                </div>
            `);
        });
    }, 300); // Délai de 300ms pour laisser le temps aux modals de se fermer
});

        // ============ FONCTIONS GLOBALES ============
        function refreshRolesTable() {
            fetch('/admin/gestion-acces/roles', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    $('#roles').html(data.html);
                }
            })
            .catch(error => console.error('Erreur:', error));
        }

        // ============ INITIALISATION ============
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            const token = getCsrfToken();
            if (token) $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': token
                }
            });

            if (typeof openEditRoleModal === 'function') {
                console.log('✅ openEditRoleModal est disponible');
            } else {
                console.error('❌ openEditRoleModal n\'est PAS disponible');
            }
        });

        // ============ EXPOSITION DES FONCTIONS ============
        window.RoleManager = RoleManager;
        window.UtilisateurManager = UtilisateurManager;
        window.PermissionManager = PermissionManager;
        window.openEditRoleModal = openEditRoleModal;
        window.deleteRole = (id, nom) => RoleManager.delete(id, nom);
        window.editUtilisateur = (id) => UtilisateurManager.edit(id);
        window.deleteUtilisateur = (id, nom) => UtilisateurManager.delete(id, nom);
        window.refreshRolesTable = refreshRolesTable;
    </script>
@endpush