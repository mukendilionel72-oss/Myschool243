{{-- resources/views/components/Roles-Utilisateur-permissions/agestion-acces/partials/add-modal.blade.php --}}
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

<!-- ========================================== -->
<!-- MODAL AJOUT DE RÔLE -->
<!-- ========================================== -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addRoleModalLabel">
                    <i class="feather-plus me-2"></i>Ajouter un rôle
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addRoleForm" method="POST" action="{{ route('admin.gestion-acces.roles.store') }}">
                @csrf

                <!-- ✅ Champs cachés pour les valeurs auto-générées -->
                <input type="hidden" id="code_role" name="code_role" value="">
                <input type="hidden" id="niveau_hierarchique" name="niveau_hierarchique" value="10">
                <input type="hidden" id="name" name="name" value=""> <!-- ✅ Champ requis par Spatie -->

                <div class="modal-body" style="padding: 1.5rem;">
                    <!-- INFORMATIONS DU RÔLE -->
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="nom_role" class="form-label">
                                Nom du rôle <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nom_role" name="nom_role"
                                placeholder="Ex: Directeur des études" required>
                            <small class="text-muted">Le code du rôle sera généré automatiquement</small>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="2" placeholder="Description du rôle..."></textarea>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- PERMISSIONS PAR CATÉGORIE -->
                    <div class="mb-3">
                        <h6 class="mb-2">Permissions</h6>
                        <small class="text-muted d-block mb-3">
                            <i class="feather-info me-1"></i>
                            Sélectionnez les permissions à attribuer à ce rôle.
                        </small>

                        <!-- Barre de recherche et boutons à DROITE -->
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                            <div class="w-100 w-md-auto" style="min-width: 250px; max-width: 100%;">
                                <input type="text" class="form-control form-control-sm" id="add_role_search"
                                    placeholder="Rechercher une permission...">
                            </div>
                            <div class="d-flex gap-2 order-1 order-md-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="add_select_all">
                                    <i class="feather-check-square me-1"></i>Tout cocher
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="add_deselect_all">
                                    <i class="feather-square me-1"></i>Tout décocher
                                </button>
                            </div>
                        </div>

                        <!-- Résumé des catégories avec TOOLTIPS -->
                        <div class="row g-2 mb-4">
                            @foreach (array_keys($permissionsByCategory) as $category)
                                @php
                                    $catConfig = $categories[$category] ?? [
                                        'icon' => 'feather-folder',
                                        'color' => 'secondary',
                                        'description' => 'Autres permissions diverses'
                                    ];
                                    // ✅ ID sans caractères spéciaux
                                    $safeCategoryId = preg_replace('/[^a-zA-Z0-9]/', '', $category);
                                @endphp
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card bg-light border-0 category-filter h-100"
                                        data-category="{{ $category }}"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="{{ $catConfig['description'] ?? 'Cliquez pour filtrer cette catégorie' }}"
                                        style="cursor: pointer; transition: all 0.2s;">
                                        <div class="card-body py-2 px-3">
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2 flex-shrink-0">
                                                    <i
                                                        class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                                                </div>
                                                <div class="flex-grow-1 min-width-0">
                                                    <small
                                                        class="text-muted d-block text-truncate">{{ $category }}</small>
                                                    <strong
                                                        id="add_category_count_{{ $safeCategoryId }}">{{ count($permissionsByCategory[$category]) }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Message quand aucun résultat -->
                        <div id="add_no_results" class="alert alert-info text-center" style="display: none;">
                            <i class="feather-info me-2"></i>
                            Aucune permission trouvée
                        </div>

                        <!-- Permissions par catégorie (en cartes) -->
                        <div id="add_permissions_container">
                            @foreach ($permissionsByCategory as $category => $categoryPermissions)
                                @php
                                    $catConfig = $categories[$category] ?? [
                                        'icon' => 'feather-folder',
                                        'color' => 'secondary',
                                    ];
                                    // ✅ Utiliser la MÊME méthode que pour les badges de catégorie
                                    $safeCategoryId = preg_replace('/[^a-zA-Z0-9]/', '', $category);
                                @endphp
                                <div class="category-section mb-4" data-category="{{ $category }}"
                                    id="add_category_{{ $safeCategoryId }}">
                                    <div
                                        class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2 flex-shrink-0">
                                                <i
                                                    class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                                            </div>
                                            <h5 class="mb-0 me-3">{{ $category }}</h5>
                                            <span class="badge bg-{{ $catConfig['color'] }}"
                                                id="add_badge_{{ $safeCategoryId }}">{{ count($categoryPermissions) }}</span>
                                        </div>
                                        <div class="d-flex gap-2 w-100 w-md-auto justify-content-end">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-{{ $catConfig['color'] }} flex-fill flex-md-grow-0 add-select-category"
                                                data-category="{{ $category }}">
                                                <i class="feather-check-square me-1"></i>Tout cocher
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary flex-fill flex-md-grow-0 add-deselect-category"
                                                data-category="{{ $category }}">
                                                <i class="feather-square me-1"></i>Tout décocher
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Cartes des permissions -->
                                    <div class="row g-2">
                                        @foreach ($categoryPermissions as $permission)
                                            @php
                                                $formatted = PermissionHelper::formatPermissionName($permission->name);
                                                $bgColorClass = explode(' ', $formatted['class'])[1] ?? 'secondary';
                                                $parts = explode('_', $permission->name);
                                                $module = strtoupper($parts[0] ?? 'AUTRES');

                                                // Tronquer les textes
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
                                                    onclick="toggleAddPermission({{ $permission->id }})">
                                                    <div class="card-body p-2">
                                                        <div class="form-check mb-1">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox add-permission-checkbox"
                                                                name="permissions[]"
                                                                id="add_perm_{{ $permission->id }}"
                                                                value="{{ $permission->id }}"
                                                                onclick="event.stopPropagation()">
                                                        </div>

                                                        <!-- En-tête avec icône et badge -->
                                                        <div class="d-flex align-items-center mb-1">
                                                            <div class="rounded-circle bg-{{ $bgColorClass }} bg-opacity-10 p-1 me-1 flex-shrink-0"
                                                                style="width: 24px; height: 24px;">
                                                                <i
                                                                    class="fas {{ $formatted['icon'] }} fa-xs text-{{ $bgColorClass }}"></i>
                                                            </div>
                                                            <div class="flex-grow-1 min-width-0">
                                                                <span
                                                                    class="badge {{ $formatted['class'] }} text-truncate d-block"
                                                                    style="max-width: 100%;"
                                                                    title="{{ $formatted['action'] }}">
                                                                    {{ $actionShort }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Titre de l'entité -->
                                                        <h6 class="card-title mb-1 small fw-bold text-truncate"
                                                            title="{{ $formatted['entity'] }}">
                                                            {{ $entityShort }}
                                                        </h6>

                                                        <!-- Nom technique -->
                                                        <p class="card-text mb-1">
                                                            <small class="text-muted" style="font-size: 0.6rem;">
                                                                <code class="text-muted text-truncate d-block"
                                                                    title="{{ $permission->name }}">
                                                                    {{ $nameShort }}
                                                                </code>
                                                            </small>
                                                        </p>

                                                        <!-- Badges -->
                                                        <div
                                                            class="d-flex justify-content-between align-items-center mt-1 gap-1">
                                                            <span class="badge bg-{{ $catConfig['color'] }}"
                                                                style="font-size: 0.55rem; padding: 0.15rem 0.3rem; white-space: nowrap; max-width: 60%; overflow: hidden; text-overflow: ellipsis;">
                                                                {{ Str::limit($category, 8) }}
                                                            </span>
                                                            <span class="badge bg-light text-dark"
                                                                style="font-size: 0.55rem; padding: 0.15rem 0.3rem; white-space: nowrap;">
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
                        <div class="alert alert-info mt-3" id="add_selection_summary" style="display: none;">
                            <div class="d-flex align-items-center">
                                <i class="feather-check-circle me-2"></i>
                                <span id="add_selected_count">0</span> permission(s) sélectionnée(s)
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pied de modal fixe -->
                <div class="modal-footer"
                    style="position: sticky; bottom: 0; background-color: white; border-top: 1px solid #dee2e6; z-index: 1050; padding: 1rem 1.5rem;">
                    <div class="d-flex gap-2 w-100 justify-content-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="feather-x me-1"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-primary" id="addRoleSubmitBtn">
                            <i class="feather-save me-1"></i>Créer le rôle
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL AJOUT D'UTILISATEUR -->
<!-- ========================================== -->
<div class="modal fade" id="addUtilisateurModal" tabindex="-1" aria-labelledby="addUtilisateurModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addUtilisateurModalLabel">
                    <i class="feather-users me-2"></i>Ajouter un utilisateur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addUtilisateurForm" method="POST"
                action="{{ route('admin.gestion-acces.utilisateurs.store') }}">
                @csrf
                <div class="modal-body" style="padding: 1.5rem;">
                    <!-- INFORMATIONS DE L'UTILISATEUR -->
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nom_complet" class="form-label">
                                Nom complet <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nom_complet" name="nom_complet"
                                placeholder="Ex: Jean Dupont" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="exemple@email.com">
                            <small class="text-muted">Optionnel - À renseigner plus tard</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="text" class="form-control" id="telephone" name="telephone"
                                placeholder="+243 XXX XXX XXX">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="username" class="form-label">
                                Nom d'utilisateur <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="username" name="username"
                                placeholder="jean.dupont" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">
                                Mot de passe <span class="text-danger">*</span>
                            </label>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="••••••••" required>
                            <small class="text-muted">Minimum 6 caractères</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="role_id" class="form-label">
                                Rôle <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="role_id" name="role_id" required>
                                <option value="">Sélectionner un rôle</option>
                                @foreach ($rolesList as $role)
                                    <option value="{{ $role->id }}">{{ $role->nom_role }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- PERMISSIONS SUPPLÉMENTAIRES PAR CATÉGORIE -->
                    <div class="mb-3">
                        <h6 class="mb-2">Permissions supplémentaires</h6>
                        <small class="text-muted d-block mb-3">
                            <i class="feather-info me-1"></i>
                            Ces permissions s'ajoutent à celles du rôle sélectionné.
                        </small>

                        <!-- Barre de recherche et boutons à DROITE -->
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                            <div class="w-100 w-md-auto" style="min-width: 250px; max-width: 100%;">
                                <input type="text" class="form-control form-control-sm" id="add_user_search"
                                    placeholder="Rechercher une permission...">
                            </div>
                            <div class="d-flex gap-2 order-1 order-md-2">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                    id="add_user_select_all">
                                    <i class="feather-check-square me-1"></i>Tout cocher
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                    id="add_user_deselect_all">
                                    <i class="feather-square me-1"></i>Tout décocher
                                </button>
                            </div>
                        </div>

                        <!-- Résumé des catégories avec TOOLTIPS -->
                        <div class="row g-2 mb-4">
                            @foreach (array_keys($permissionsByCategory) as $category)
                                @php
                                    $catConfig = $categories[$category] ?? [
                                        'icon' => 'feather-folder',
                                        'color' => 'secondary',
                                        'description' => 'Autres permissions diverses'
                                    ];
                                    // ✅ ID sans caractères spéciaux
                                    $safeCategoryId = preg_replace('/[^a-zA-Z0-9]/', '', $category);
                                @endphp
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card bg-light border-0 category-filter h-100"
                                        data-category="{{ $category }}"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="{{ $catConfig['description'] ?? 'Cliquez pour filtrer cette catégorie' }}"
                                        style="cursor: pointer; transition: all 0.2s;">
                                        <div class="card-body py-2 px-3">
                                            <div class="d-flex align-items-center">
                                                <div
                                                    class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2 flex-shrink-0">
                                                    <i
                                                        class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                                                </div>
                                                <div class="flex-grow-1 min-width-0">
                                                    <small
                                                        class="text-muted d-block text-truncate">{{ $category }}</small>
                                                    <strong
                                                        id="add_user_category_count_{{ $safeCategoryId }}">{{ count($permissionsByCategory[$category]) }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Message quand aucun résultat -->
                        <div id="add_user_no_results" class="alert alert-info text-center" style="display: none;">
                            <i class="feather-info me-2"></i>
                            Aucune permission trouvée
                        </div>

                        <!-- Permissions par catégorie (en cartes) -->
                        <div id="add_user_permissions_container">
                            @foreach ($permissionsByCategory as $category => $categoryPermissions)
                                @php
                                    $catConfig = $categories[$category] ?? [
                                        'icon' => 'feather-folder',
                                        'color' => 'secondary',
                                    ];
                                    // ✅ Utiliser la MÊME méthode que pour les badges de catégorie
                                    $safeCategoryId = preg_replace('/[^a-zA-Z0-9]/', '', $category);
                                @endphp
                                <div class="category-section mb-4" data-category="{{ $category }}"
                                    id="add_user_category_{{ $safeCategoryId }}">
                                    <div
                                        class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between mb-3 gap-2">
                                        <div class="d-flex align-items-center">
                                            <div
                                                class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2 flex-shrink-0">
                                                <i
                                                    class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                                            </div>
                                            <h5 class="mb-0 me-3">{{ $category }}</h5>
                                            <span class="badge bg-{{ $catConfig['color'] }}"
                                                id="add_user_badge_{{ $safeCategoryId }}">{{ count($categoryPermissions) }}</span>
                                        </div>
                                        <div class="d-flex gap-2 w-100 w-md-auto justify-content-end">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-{{ $catConfig['color'] }} flex-fill flex-md-grow-0 add_user_select_category"
                                                data-category="{{ $category }}">
                                                <i class="feather-check-square me-1"></i>Tout cocher
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary flex-fill flex-md-grow-0 add_user_deselect_category"
                                                data-category="{{ $category }}">
                                                <i class="feather-square me-1"></i>Tout décocher
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Cartes des permissions -->
                                    <div class="row g-2">
                                        @foreach ($categoryPermissions as $permission)
                                            @php
                                                $formatted = PermissionHelper::formatPermissionName($permission->name);
                                                $bgColorClass = explode(' ', $formatted['class'])[1] ?? 'secondary';
                                                $parts = explode('_', $permission->name);
                                                $module = strtoupper($parts[0] ?? 'AUTRES');

                                                // Tronquer les textes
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
                                                    onclick="toggleAddUserPermission({{ $permission->id }})">
                                                    <div class="card-body p-2">
                                                        <div class="form-check mb-1">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox add_user_permission_checkbox"
                                                                name="permissions[]"
                                                                id="add_user_perm_{{ $permission->id }}"
                                                                value="{{ $permission->id }}"
                                                                onclick="event.stopPropagation()">
                                                        </div>

                                                        <!-- En-tête avec icône et badge -->
                                                        <div class="d-flex align-items-center mb-1">
                                                            <div class="rounded-circle bg-{{ $bgColorClass }} bg-opacity-10 p-1 me-1 flex-shrink-0"
                                                                style="width: 24px; height: 24px;">
                                                                <i
                                                                    class="fas {{ $formatted['icon'] }} fa-xs text-{{ $bgColorClass }}"></i>
                                                            </div>
                                                            <div class="flex-grow-1 min-width-0">
                                                                <span
                                                                    class="badge {{ $formatted['class'] }} text-truncate d-block"
                                                                    style="max-width: 100%;"
                                                                    title="{{ $formatted['action'] }}">
                                                                    {{ $actionShort }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <!-- Titre de l'entité -->
                                                        <h6 class="card-title mb-1 small fw-bold text-truncate"
                                                            title="{{ $formatted['entity'] }}">
                                                            {{ $entityShort }}
                                                        </h6>

                                                        <!-- Nom technique -->
                                                        <p class="card-text mb-1">
                                                            <small class="text-muted" style="font-size: 0.6rem;">
                                                                <code class="text-muted text-truncate d-block"
                                                                    title="{{ $permission->name }}">
                                                                    {{ $nameShort }}
                                                                </code>
                                                            </small>
                                                        </p>

                                                        <!-- Badges -->
                                                        <div
                                                            class="d-flex justify-content-between align-items-center mt-1 gap-1">
                                                            <span class="badge bg-{{ $catConfig['color'] }}"
                                                                style="font-size: 0.55rem; padding: 0.15rem 0.3rem; white-space: nowrap; max-width: 60%; overflow: hidden; text-overflow: ellipsis;">
                                                                {{ Str::limit($category, 8) }}
                                                            </span>
                                                            <span class="badge bg-light text-dark"
                                                                style="font-size: 0.55rem; padding: 0.15rem 0.3rem; white-space: nowrap;">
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
                        <div class="alert alert-info mt-3" id="add_user_selection_summary" style="display: none;">
                            <div class="d-flex align-items-center">
                                <i class="feather-check-circle me-2"></i>
                                <span id="add_user_selected_count">0</span> permission(s) sélectionnée(s)
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pied de modal fixe -->
                <div class="modal-footer"
                    style="position: sticky; bottom: 0; background-color: white; border-top: 1px solid #dee2e6; z-index: 1050; padding: 1rem 1.5rem;">
                    <div class="d-flex gap-2 w-100 justify-content-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="feather-x me-1"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-primary" id="addUserSubmitBtn">
                            <i class="feather-save me-1"></i>Créer l'utilisateur
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        // ==========================================
        // VARIABLE GLOBALE POUR PROTECTION ANTI-DOUBLE SOUMISSION
        // ==========================================
        let isSubmitting = false;

        $(document).ready(function() {
            console.log('🟢=== INITIALISATION DES MODALS AJOUT ===');

            // ==========================================
            // INITIALISATION DES TOOLTIPS BOOTSTRAP
            // ==========================================
            $('[data-bs-toggle="tooltip"]').tooltip();

            // ==========================================
            // INITIALISATION - Sans mise à jour des badges
            // ==========================================
            $('.category-section').each(function() {
                const $section = $(this);
                const category = $section.data('category');
                const totalCards = $section.find('.permission-card-wrapper').length;
                console.log(`📊 Catégorie ${category}: ${totalCards} permissions`);
                // ✅ NE RIEN FAIRE AVEC LES BADGES
            });

            // ==========================================
            // FONCTIONS POUR LE MODAL AJOUT RÔLE
            // ==========================================

            let addCurrentCategoryFilter = '';

            // Mettre à jour le compteur de sélections
            function updateAddSelectionCounter() {
                const count = $('.add-permission-checkbox:checked').length;
                $('#add_selected_count').text(count);

                if (count > 0) {
                    $('#add_selection_summary').show();
                    console.log('📊 Permissions sélectionnées (rôle):', count);
                } else {
                    $('#add_selection_summary').hide();
                    console.log('📊 Aucune permission sélectionnée (rôle)');
                }
            }

            // Tout cocher
            $('#add_select_all').on('click', function() {
                console.log('🟢 [RÔLE] Tout cocher cliqué');
                if (addCurrentCategoryFilter) {
                    $(`.category-section[data-category="${addCurrentCategoryFilter}"] .add-permission-checkbox`)
                        .prop('checked', true);
                    console.log('  → Catégorie filtrée:', addCurrentCategoryFilter);
                } else {
                    $('.add-permission-checkbox').prop('checked', true);
                    console.log('  → Toutes les catégories');
                }
                updateAddSelectionCounter();
            });

            // Tout décocher
            $('#add_deselect_all').on('click', function() {
                console.log('🔴 [RÔLE] Tout décocher cliqué');
                if (addCurrentCategoryFilter) {
                    $(`.category-section[data-category="${addCurrentCategoryFilter}"] .add-permission-checkbox`)
                        .prop('checked', false);
                    console.log('  → Catégorie filtrée:', addCurrentCategoryFilter);
                } else {
                    $('.add-permission-checkbox').prop('checked', false);
                    console.log('  → Toutes les catégories');
                }
                updateAddSelectionCounter();
            });

            // Sélectionner une catégorie entière
            $('.add-select-category').on('click', function() {
                const category = $(this).data('category');
                console.log('🟢 [RÔLE] Tout cocher catégorie:', category);
                $(`.category-section[data-category="${category}"] .add-permission-checkbox`).prop('checked',
                    true);
                updateAddSelectionCounter();
            });

            // Désélectionner une catégorie entière
            $('.add-deselect-category').on('click', function() {
                const category = $(this).data('category');
                console.log('🔴 [RÔLE] Tout décocher catégorie:', category);
                $(`.category-section[data-category="${category}"] .add-permission-checkbox`).prop('checked',
                    false);
                updateAddSelectionCounter();
            });

            // Mettre à jour le compteur quand une checkbox change
            $(document).on('change', '.add-permission-checkbox', function() {
                updateAddSelectionCounter();
            });

            // ==========================================
            // FONCTION DE FILTRAGE POUR RÔLE (SANS BADGES)
            // ==========================================
            function filterAddPermissions() {
                const searchTerm = $('#add_role_search').val().toLowerCase().trim();
                console.log('🔍 [RÔLE] Recherche:', searchTerm || '(vide)');
                let hasVisible = false;

                // Cacher toutes les sections d'abord
                $('.category-section').hide();

                // Déterminer quelles sections afficher
                let sectionsToShow = $('.category-section');

                if (addCurrentCategoryFilter) {
                    // Si un filtre de catégorie est actif, ne montrer que cette catégorie
                    sectionsToShow = $(`.category-section[data-category="${addCurrentCategoryFilter}"]`);
                }

                // Pour chaque section à afficher
                sectionsToShow.each(function() {
                    const $section = $(this);
                    let sectionHasVisible = false;

                    // Compter les cartes visibles dans cette section
                    $section.find('.permission-card-wrapper').each(function() {
                        const $card = $(this);
                        const permName = $card.data('permission-name');

                        // Vérifier si la carte correspond à la recherche
                        const matchesSearch = searchTerm === '' || permName.indexOf(searchTerm) > -1;

                        if (matchesSearch) {
                            $card.show(); // Montrer la carte
                            $card.removeClass('filtered-out');
                            sectionHasVisible = true;
                            hasVisible = true;
                        } else {
                            $card.hide(); // Cacher la carte
                            $card.addClass('filtered-out');
                        }
                    });

                    // Afficher ou cacher la section entière
                    if (sectionHasVisible) {
                        $section.show();
                        // ✅ NE PAS METTRE À JOUR LE BADGE
                    } else {
                        $section.hide();
                        // ✅ NE PAS METTRE À JOUR LE BADGE
                    }
                });

                // Gérer le message "Aucun résultat"
                if (!hasVisible) {
                    $('#add_no_results').show();
                    $('#add_permissions_container').hide();
                    console.log('❌ [RÔLE] Aucun résultat');
                } else {
                    $('#add_no_results').hide();
                    $('#add_permissions_container').show();
                }
            }

            // Recherche en temps réel
            $('#add_role_search').on('keyup', function() {
                filterAddPermissions();
            });

            // Filtre par catégorie
            $('.category-filter').on('click', function() {
                const category = $(this).data('category');
                console.log('🏷️ [RÔLE] Filtre catégorie:', category);

                $('.category-filter').removeClass('active');
                $(this).addClass('active');

                if (addCurrentCategoryFilter === category) {
                    addCurrentCategoryFilter = '';
                    $('.category-filter').removeClass('active');
                    console.log('  → Filtre désactivé');
                } else {
                    addCurrentCategoryFilter = category;
                    console.log('  → Filtre activé');
                }

                filterAddPermissions();
            });

            // Initialiser le compteur
            updateAddSelectionCounter();

            // ==========================================
            // GESTIONNAIRE DE SOUMISSION AJOUT RÔLE (AVEC ANTI-DOUBLE SOUMISSION)
            // ==========================================

            // ✅ Détacher d'abord pour éviter les doubles attachements
            $('#addRoleForm').off('submit').on('submit', async function(e) {
                e.preventDefault();

                // ✅ ANTI-DOUBLE SOUMISSION
                if (isSubmitting) {
                    console.log('⏳ Soumission rôle déjà en cours, ignorée');
                    return;
                }

                console.log('🟢=== SOUMISSION AJOUT RÔLE ===');

                isSubmitting = true;
                const submitBtn = $('#addRoleSubmitBtn');
                const originalText = submitBtn.html();
                submitBtn.html('<span class="spinner-border spinner-border-sm me-1"></span>Création...')
                    .prop('disabled', true);

                const formData = new FormData(this);
                console.log('📋 Données:', Object.fromEntries(formData));

                try {
                    const response = await fetch('/admin/gestion-acces/roles', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('❌ Erreur validation:', errorData);

                        // ✅ GESTION PROFESSIONNELLE DES ERREURS
                        if (errorData.errors) {
                            let errorTitle = 'Erreur de validation';
                            let errorMessage = '';

                            // Vérifier si c'est une erreur de code de rôle déjà existant
                            if (errorData.errors.code_role) {
                                errorTitle = 'Code de rôle déjà utilisé';
                                errorMessage = `
                                <div class="text-center">
                                    <i class="feather-layers fs-40 text-warning mb-3 d-block"></i>
                                    <h5 class="mb-3">Ce code de rôle existe déjà</h5>
                                    <p class="mb-2">Le code <strong>${formData.get('code_role')}</strong> est déjà utilisé.</p>
                                    <p class="text-muted">Le code est généré automatiquement à partir du nom. Veuillez modifier le nom du rôle.</p>
                                </div>
                            `;
                            }
                            // Erreur de nom de rôle déjà existant
                            else if (errorData.errors.nom_role && errorData.errors.nom_role[0].includes(
                                    'already taken')) {
                                errorTitle = 'Nom de rôle déjà utilisé';
                                errorMessage = `
                                <div class="text-center">
                                    <i class="feather-layers fs-40 text-warning mb-3 d-block"></i>
                                    <h5 class="mb-3">Ce nom de rôle existe déjà</h5>
                                    <p class="mb-2">Le rôle <strong>${formData.get('nom_role')}</strong> existe déjà.</p>
                                    <p class="text-muted">Veuillez choisir un autre nom ou modifier le rôle existant.</p>
                                </div>
                            `;
                            }
                            // Autres erreurs de validation
                            else {
                                errorMessage = '<div class="text-start"><ul class="mb-0">';
                                for (let field in errorData.errors) {
                                    errorMessage +=
                                        `<li class="mb-2">${errorData.errors[field].join(', ')}</li>`;
                                }
                                errorMessage += '</ul></div>';
                            }

                            await Swal.fire({
                                icon: 'error',
                                title: errorTitle,
                                html: errorMessage,
                                confirmButtonColor: '#3454d1',
                                confirmButtonText: 'J\'ai compris'
                            });
                        } else {
                            await Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: errorData.message || `Erreur ${response.status}`,
                                confirmButtonColor: '#3454d1'
                            });
                        }

                        // ✅ RÉACTIVER EN CAS D'ERREUR
                        submitBtn.html(originalText).prop('disabled', false);
                        isSubmitting = false;
                        return;
                    }

                    const data = await response.json();
                    console.log('✅ Succès:', data);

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
                        updateAddSelectionCounter();
                    }

                    // ✅ RÉINITIALISER APRÈS SUCCÈS
                    submitBtn.html(originalText).prop('disabled', false);
                    isSubmitting = false;

                } catch (error) {
                    console.error('❌ Erreur:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: error.message,
                        confirmButtonColor: '#3454d1'
                    });

                    // ✅ RÉACTIVER EN CAS D'ERREUR
                    submitBtn.html(originalText).prop('disabled', false);
                    isSubmitting = false;
                }
            });

            // ==========================================
            // FONCTIONS POUR LE MODAL AJOUT UTILISATEUR
            // ==========================================

            let addUserCurrentCategoryFilter = '';

            function updateAddUserSelectionCounter() {
                const count = $('.add_user_permission_checkbox:checked').length;
                $('#add_user_selected_count').text(count);
                $('#add_user_selection_summary').toggle(count > 0);
                if (count > 0) {
                    console.log('📊 Permissions sélectionnées (utilisateur):', count);
                }
            }

            $('#add_user_select_all').on('click', function() {
                console.log('🟢 [UTILISATEUR] Tout cocher cliqué');
                if (addUserCurrentCategoryFilter) {
                    $(`.category-section[data-category="${addUserCurrentCategoryFilter}"] .add_user_permission_checkbox`)
                        .prop('checked', true);
                } else {
                    $('.add_user_permission_checkbox').prop('checked', true);
                }
                updateAddUserSelectionCounter();
            });

            $('#add_user_deselect_all').on('click', function() {
                console.log('🔴 [UTILISATEUR] Tout décocher cliqué');
                if (addUserCurrentCategoryFilter) {
                    $(`.category-section[data-category="${addUserCurrentCategoryFilter}"] .add_user_permission_checkbox`)
                        .prop('checked', false);
                } else {
                    $('.add_user_permission_checkbox').prop('checked', false);
                }
                updateAddUserSelectionCounter();
            });

            $('.add_user_select_category').on('click', function() {
                const category = $(this).data('category');
                console.log('🟢 [UTILISATEUR] Tout cocher catégorie:', category);
                $(`.category-section[data-category="${category}"] .add_user_permission_checkbox`).prop(
                    'checked', true);
                updateAddUserSelectionCounter();
            });

            $('.add_user_deselect_category').on('click', function() {
                const category = $(this).data('category');
                console.log('🔴 [UTILISATEUR] Tout décocher catégorie:', category);
                $(`.category-section[data-category="${category}"] .add_user_permission_checkbox`).prop(
                    'checked', false);
                updateAddUserSelectionCounter();
            });

            $(document).on('change', '.add_user_permission_checkbox', updateAddUserSelectionCounter);

            // ==========================================
            // FONCTION DE FILTRAGE POUR UTILISATEUR (SANS BADGES)
            // ==========================================
            function filterAddUserPermissions() {
                const searchTerm = $('#add_user_search').val().toLowerCase().trim();
                let hasVisible = false;

                // Cacher toutes les sections d'abord
                $('.category-section').hide();

                // Déterminer quelles sections afficher
                let sectionsToShow = $('.category-section');

                if (addUserCurrentCategoryFilter) {
                    // Si un filtre de catégorie est actif, ne montrer que cette catégorie
                    sectionsToShow = $(`.category-section[data-category="${addUserCurrentCategoryFilter}"]`);
                }

                // Pour chaque section à afficher
                sectionsToShow.each(function() {
                    const $section = $(this);
                    let sectionHasVisible = false;

                    // Compter les cartes visibles dans cette section
                    $section.find('.permission-card-wrapper').each(function() {
                        const $card = $(this);
                        const permName = $card.data('permission-name');

                        // Vérifier si la carte correspond à la recherche
                        const matchesSearch = searchTerm === '' || permName.indexOf(searchTerm) > -1;

                        if (matchesSearch) {
                            $card.show(); // Montrer la carte
                            $card.removeClass('filtered-out');
                            sectionHasVisible = true;
                            hasVisible = true;
                        } else {
                            $card.hide(); // Cacher la carte
                            $card.addClass('filtered-out');
                        }
                    });

                    // Afficher ou cacher la section entière
                    if (sectionHasVisible) {
                        $section.show();
                        // ✅ NE PAS METTRE À JOUR LE BADGE
                    } else {
                        $section.hide();
                        // ✅ NE PAS METTRE À JOUR LE BADGE
                    }
                });

                // Gérer le message "Aucun résultat"
                if (!hasVisible) {
                    $('#add_user_no_results').show();
                    $('#add_user_permissions_container').hide();
                    console.log('❌ [UTILISATEUR] Aucun résultat');
                } else {
                    $('#add_user_no_results').hide();
                    $('#add_user_permissions_container').show();
                }
            }

            $('#add_user_search').on('keyup', filterAddUserPermissions);

            $('.category-filter').on('click', function() {
                const category = $(this).data('category');
                console.log('🏷️ [UTILISATEUR] Filtre catégorie:', category);

                $('.category-filter').removeClass('active');
                $(this).addClass('active');

                if (addUserCurrentCategoryFilter === category) {
                    addUserCurrentCategoryFilter = '';
                    $('.category-filter').removeClass('active');
                    console.log('  → Filtre désactivé');
                } else {
                    addUserCurrentCategoryFilter = category;
                    console.log('  → Filtre activé');
                }

                filterAddUserPermissions();
            });

            updateAddUserSelectionCounter();

            // ==========================================
            // GESTIONNAIRE DE SOUMISSION AJOUT UTILISATEUR (AVEC ANTI-DOUBLE SOUMISSION)
            // ==========================================

            // ✅ Détacher d'abord pour éviter les doubles attachements
            $('#addUtilisateurForm').off('submit').on('submit', async function(e) {
                e.preventDefault();

                // ✅ ANTI-DOUBLE SOUMISSION
                if (isSubmitting) {
                    console.log('⏳ Soumission utilisateur déjà en cours, ignorée');
                    return;
                }

                console.log('🟢=== SOUMISSION AJOUT UTILISATEUR ===');

                isSubmitting = true;
                const submitBtn = $('#addUserSubmitBtn');
                const originalText = submitBtn.html();
                submitBtn.html('<span class="spinner-border spinner-border-sm me-1"></span>Création...')
                    .prop('disabled', true);

                const formData = new FormData(this);

                // ✅ AFFICHER TOUTES LES DONNÉES POUR DEBUG
                console.log('📋 Données brutes:');
                for (let [key, value] of formData.entries()) {
                    console.log(`   ${key}: ${value}`);
                }

                try {
                    const response = await fetch('/admin/gestion-acces/utilisateurs', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: formData
                    });

                    if (!response.ok) {
                        const errorData = await response.json();
                        console.error('❌ Erreur validation:', errorData);

                        // ✅ GESTION PROFESSIONNELLE DES ERREURS
                        if (errorData.errors) {
                            let errorTitle = 'Erreur de validation';
                            let errorMessage = '';

                            // Email déjà utilisé
                            if (errorData.errors.email) {
                                errorTitle = 'Email déjà utilisé';
                                errorMessage = `
                                <div class="text-center">
                                    <i class="feather-mail fs-40 text-danger mb-3 d-block"></i>
                                    <h5 class="mb-3">Cet email est déjà utilisé</h5>
                                    <p class="mb-2">L'adresse email <strong>${formData.get('email')}</strong> existe déjà dans notre système.</p>
                                    <div class="alert alert-info mt-3 mb-0">
                                        <i class="feather-info me-1"></i>
                                        <small>Veuillez utiliser une autre adresse email.</small>
                                    </div>
                                </div>
                            `;
                            }
                            // Nom d'utilisateur déjà pris
                            else if (errorData.errors.username) {
                                errorTitle = 'Nom d\'utilisateur indisponible';
                                errorMessage = `
                                <div class="text-center">
                                    <i class="feather-user fs-40 text-warning mb-3 d-block"></i>
                                    <h5 class="mb-3">Nom d'utilisateur déjà pris</h5>
                                    <p class="mb-2">Le nom d'utilisateur <strong>${formData.get('username')}</strong> est déjà utilisé.</p>
                                    <p class="text-muted">Veuillez choisir un autre nom d'utilisateur.</p>
                                </div>
                            `;
                            }
                            // Mot de passe trop court
                            else if (errorData.errors.password) {
                                errorTitle = 'Mot de passe invalide';
                                errorMessage = `
                                <div class="text-center">
                                    <i class="feather-lock fs-40 text-warning mb-3 d-block"></i>
                                    <h5 class="mb-3">Mot de passe trop court</h5>
                                    <p class="mb-2">Le mot de passe doit contenir au moins 6 caractères.</p>
                                    <p class="text-muted">Utilisez un mot de passe plus sécurisé.</p>
                                </div>
                            `;
                            }
                            // Rôle invalide
                            else if (errorData.errors.role_id) {
                                errorTitle = 'Rôle invalide';
                                errorMessage = `
                                <div class="text-center">
                                    <i class="feather-briefcase fs-40 text-warning mb-3 d-block"></i>
                                    <h5 class="mb-3">Rôle sélectionné invalide</h5>
                                    <p class="mb-2">Le rôle sélectionné n'existe pas ou n'est pas accessible.</p>
                                    <p class="text-muted">Veuillez choisir un autre rôle.</p>
                                </div>
                            `;
                            }
                            // Autres erreurs de validation
                            else {
                                errorMessage = '<div class="text-start"><ul class="mb-0">';
                                for (let field in errorData.errors) {
                                    const fieldName = {
                                        'nom_complet': 'Nom complet',
                                        'email': 'Email',
                                        'username': 'Nom d\'utilisateur',
                                        'password': 'Mot de passe',
                                        'telephone': 'Téléphone',
                                        'role_id': 'Rôle'
                                    } [field] || field;
                                    errorMessage +=
                                        `<li class="mb-2"><strong>${fieldName}</strong> : ${errorData.errors[field].join(', ')}</li>`;
                                }
                                errorMessage += '</ul></div>';
                            }

                            await Swal.fire({
                                icon: 'error',
                                title: errorTitle,
                                html: errorMessage,
                                confirmButtonColor: '#3454d1',
                                confirmButtonText: 'J\'ai compris'
                            });
                        } else {
                            await Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: errorData.message || `Erreur ${response.status}`,
                                confirmButtonColor: '#3454d1'
                            });
                        }

                        // ✅ RÉACTIVER EN CAS D'ERREUR
                        submitBtn.html(originalText).prop('disabled', false);
                        isSubmitting = false;
                        return;
                    }

                    const data = await response.json();
                    console.log('✅ Succès:', data);

                    if (data.success) {
                        await Swal.fire({
                            icon: 'success',
                            title: 'Succès !',
                            text: 'Utilisateur créé avec succès',
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });

                        const modalElement = document.getElementById('addUtilisateurModal');
                        if (modalElement) {
                            const modal = bootstrap.Modal.getInstance(modalElement);
                            if (modal) modal.hide();
                        }

                        setTimeout(() => {
                            $('body').removeClass('modal-open');
                            $('.modal-backdrop').remove();
                        }, 100);

                        $('#utilisateurs').html(data.html);
                        $(this)[0].reset();
                        updateAddUserSelectionCounter();
                    }

                    // ✅ RÉINITIALISER APRÈS SUCCÈS
                    submitBtn.html(originalText).prop('disabled', false);
                    isSubmitting = false;

                } catch (error) {
                    console.error('❌ Erreur:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: error.message,
                        confirmButtonColor: '#3454d1'
                    });

                    // ✅ RÉACTIVER EN CAS D'ERREUR
                    submitBtn.html(originalText).prop('disabled', false);
                    isSubmitting = false;
                }
            });

            console.log('🟢=== INITIALISATION TERMINÉE ===');

        });

        // ==========================================
        // FONCTIONS GLOBALES
        // ==========================================

        window.toggleAddPermission = function(permissionId) {
            const checkbox = $(`#add_perm_${permissionId}`);
            checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
            console.log('👆 [RÔLE] Permission togglée:', permissionId, '→', checkbox.is(':checked'));
        };

        window.toggleAddUserPermission = function(permissionId) {
            const checkbox = $(`#add_user_perm_${permissionId}`);
            checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
            console.log('👆 [UTILISATEUR] Permission togglée:', permissionId, '→', checkbox.is(':checked'));
        };

        console.log('✅ Script chargé - Fonctions globales disponibles');
    </script>
@endpush