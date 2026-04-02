{{-- resources/views/components/Roles-Utilisateur-permissions/agestion-acces/partials/edit-utilisateur-modal.blade.php --}}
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

<div class="modal fade" id="editUtilisateurModal" tabindex="-1" aria-labelledby="editUtilisateurModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editUtilisateurModalLabel">
                    <i class="feather-edit-2 me-2"></i>Modifier l'utilisateur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editUtilisateurForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body" style="padding: 1.5rem;">
                    <!-- ========================================== -->

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="edit_nom_complet" class="form-label">
                                Nom complet <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="edit_nom_complet" name="nom_complet"
                                placeholder="Ex: Jean Dupont" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="edit_email" name="email"
                                placeholder="exemple@email.com">
                            <small class="text-muted">Optionnel - Laissez vide si pas d'email</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_telephone" class="form-label">Téléphone</label>
                            <input type="text" class="form-control" id="edit_telephone" name="telephone"
                                placeholder="+243 XXX XXX XXX">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_username" class="form-label">
                                Nom d'utilisateur <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="edit_username" name="username"
                                placeholder="jean.dupont" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_password" class="form-label">Nouveau mot de passe</label>
                            <input type="password" class="form-control" id="edit_password" name="password"
                                placeholder="••••••••">
                            <small class="text-muted">Laisser vide pour conserver le mot de passe actuel</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="edit_role_id" class="form-label">
                                Rôle <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="edit_role_id" name="role_id" required>
                                <option value="">Sélectionner un rôle</option>
                                @foreach ($rolesList as $role)
                                    <option value="{{ $role->id }}">
                                        {{ $role->nom_role }}
                                        @if (!$role->etablissement_id)
                                            (Global)
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch">
                                <input type="checkbox" class="form-check-input" id="edit_actif" name="actif"
                                    value="1" checked>
                                <label class="form-check-label" for="edit_actif">
                                    <strong>Compte actif</strong>
                                </label>
                                <small class="text-muted d-block">
                                    Si désactivé, l'utilisateur ne pourra plus se connecter
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- ========================================== -->
                    <!-- INFORMATIONS SUR LE RÔLE ACTUEL -->
                    <!-- ========================================== -->
                    <div class="alert alert-info mb-4" id="edit_role_info" style="display: none;">
                        <div class="d-flex">
                            <i class="feather-info fs-4 me-2"></i>
                            <div>
                                <strong>Rôle actuel :</strong> <span id="edit_current_role_name"></span><br>
                                <small id="edit_role_description" class="text-muted"></small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- ========================================== -->
                    <!-- PERMISSIONS SUPPLÉMENTAIRES PAR CATÉGORIE -->
                    <!-- ========================================== -->
                    <div class="mb-3">
                        <h6 class="mb-2">Permissions supplémentaires</h6>
                        <small class="text-muted d-block mb-3">
                            <i class="feather-info me-1"></i>
                            Ces permissions s'ajoutent à celles du rôle sélectionné.
                        </small>

                        <!-- Barre de recherche et boutons -->
                        <div
                            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
                            <div class="w-100 w-md-auto" style="min-width: 250px; max-width: 100%;">
                                <input type="text" class="form-control form-control-sm" id="edit_user_search"
                                    placeholder="Rechercher une permission...">
                            </div>
                            <div class="d-flex gap-2 order-1 order-md-2">
                                <button type="button" class="btn btn-sm btn-outline-primary"
                                    id="edit_user_select_all">
                                    <i class="feather-check-square me-1"></i>Tout cocher
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                    id="edit_user_deselect_all">
                                    <i class="feather-square me-1"></i>Tout décocher
                                </button>
                            </div>
                        </div>

                        <!-- Résumé des catégories avec tooltips -->
                        <div class="row g-2 mb-4">
                            @foreach (array_keys($permissionsByCategory) as $category)
                                @php
                                    $catConfig = $categories[$category] ?? [
                                        'icon' => 'feather-folder',
                                        'color' => 'secondary',
                                        'description' => 'Autres permissions diverses',
                                    ];
                                    $safeCategoryId = preg_replace('/[^a-zA-Z0-9]/', '', $category);
                                @endphp
                                <div class="col-6 col-md-4 col-lg-3">
                                    <div class="card bg-light border-0 category-filter h-100 edit-category-filter"
                                        data-category="{{ $category }}" data-bs-toggle="tooltip"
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
                                                        id="edit_category_count_{{ $safeCategoryId }}">{{ count($permissionsByCategory[$category]) }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Message quand aucun résultat -->
                        <div id="edit_user_no_results" class="alert alert-info text-center" style="display: none;">
                            <i class="feather-info me-2"></i>
                            Aucune permission trouvée
                        </div>

                        <!-- Permissions par catégorie (en cartes) -->
                        <div id="edit_user_permissions_container">
                            @foreach ($permissionsByCategory as $category => $categoryPermissions)
                                @php
                                    $catConfig = $categories[$category] ?? [
                                        'icon' => 'feather-folder',
                                        'color' => 'secondary',
                                    ];
                                    $safeCategoryId = preg_replace('/[^a-zA-Z0-9]/', '', $category);
                                @endphp
                                <div class="category-section mb-4" data-category="{{ $category }}"
                                    id="edit_category_{{ $safeCategoryId }}">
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
                                                id="edit_badge_{{ $safeCategoryId }}">{{ count($categoryPermissions) }}</span>
                                        </div>
                                        <div class="d-flex gap-2 w-100 w-md-auto justify-content-end">
                                            <button type="button"
                                                class="btn btn-sm btn-outline-{{ $catConfig['color'] }} flex-fill flex-md-grow-0 edit-select-category"
                                                data-category="{{ $category }}">
                                                <i class="feather-check-square me-1"></i>Tout cocher
                                            </button>
                                            <button type="button"
                                                class="btn btn-sm btn-outline-secondary flex-fill flex-md-grow-0 edit-deselect-category"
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
                                                    onclick="toggleEditUserPermission({{ $permission->id }})"
                                                    data-bs-toggle="tooltip" data-bs-placement="top"
                                                    title="{{ $permission->description ?? $formatted['action'] }}">
                                                    <div class="card-body p-2">
                                                        <div class="form-check mb-1">
                                                            <input type="checkbox"
                                                                class="form-check-input permission-checkbox edit_user_permission_checkbox"
                                                                name="permissions[]"
                                                                id="edit_user_perm_{{ $permission->id }}"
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
                        <div class="alert alert-info mt-3" id="edit_user_selection_summary" style="display: none;">
                            <div class="d-flex align-items-center">
                                <i class="feather-check-circle me-2"></i>
                                <span id="edit_user_selected_count">0</span> permission(s) sélectionnée(s)
                            </div>
                        </div>
                    </div>

                </div>

                <div class="modal-footer"
                    style="position: sticky; bottom: 0; background-color: white; border-top: 1px solid #dee2e6; z-index: 1050; padding: 1rem 1.5rem;">
                    <div class="d-flex gap-2 w-100 justify-content-end">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="feather-x me-1"></i>Annuler
                        </button>
                        <button type="submit" class="btn btn-primary" id="editUserSubmitBtn">
                            <i class="feather-save me-1"></i>Mettre à jour
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
 <script>
    $(document).ready(function() {
        // ==========================================
        // VARIABLES
        // ==========================================
        let editUserCurrentCategoryFilter = '';

        // ==========================================
        // INITIALISATION DES TOOLTIPS
        // ==========================================
        $('[data-bs-toggle="tooltip"]').tooltip();

        // ==========================================
        // INITIALISATION DES COMPTEURS
        // ==========================================
        function initEditUserCounters() {
            $('.category-section').each(function() {
                const $section = $(this);
                const category = $section.data('category');
                const safeCategoryId = category.replace(/[^a-zA-Z0-9]/g, '');
                const totalCards = $section.find('.permission-card-wrapper').length;

                $(`#edit_badge_${safeCategoryId}`).text(totalCards);
                $(`#edit_category_count_${safeCategoryId}`).text(totalCards);
            });
        }
        initEditUserCounters();

        // ==========================================
        // FONCTIONS DE SÉLECTION
        // ==========================================
        function updateEditUserSelectionCounter() {
            const count = $('.edit_user_permission_checkbox:checked').length;
            $('#edit_user_selected_count').text(count);
            $('#edit_user_selection_summary').toggle(count > 0);
        }

        // Tout cocher
        $('#edit_user_select_all').on('click', function() {
            if (editUserCurrentCategoryFilter) {
                $(`.category-section[data-category="${editUserCurrentCategoryFilter}"] .edit_user_permission_checkbox`)
                    .prop('checked', true);
            } else {
                $('.edit_user_permission_checkbox').prop('checked', true);
            }
            updateEditUserSelectionCounter();
        });

        // Tout décocher
        $('#edit_user_deselect_all').on('click', function() {
            if (editUserCurrentCategoryFilter) {
                $(`.category-section[data-category="${editUserCurrentCategoryFilter}"] .edit_user_permission_checkbox`)
                    .prop('checked', false);
            } else {
                $('.edit_user_permission_checkbox').prop('checked', false);
            }
            updateEditUserSelectionCounter();
        });

        // Sélectionner une catégorie entière
        $('.edit-select-category').on('click', function() {
            const category = $(this).data('category');
            $(`.category-section[data-category="${category}"] .edit_user_permission_checkbox`).prop('checked', true);
            updateEditUserSelectionCounter();
        });

        // Désélectionner une catégorie entière
        $('.edit-deselect-category').on('click', function() {
            const category = $(this).data('category');
            $(`.category-section[data-category="${category}"] .edit_user_permission_checkbox`).prop('checked', false);
            updateEditUserSelectionCounter();
        });

        // Mettre à jour le compteur quand une checkbox change
        $(document).on('change', '.edit_user_permission_checkbox', updateEditUserSelectionCounter);

        // ==========================================
        // FONCTION DE FILTRAGE
        // ==========================================
        function filterEditUserPermissions() {
            const searchTerm = $('#edit_user_search').val().toLowerCase().trim();
            let hasVisible = false;

            $('.category-section').hide();
            let sectionsToShow = $('.category-section');

            if (editUserCurrentCategoryFilter) {
                sectionsToShow = $(`.category-section[data-category="${editUserCurrentCategoryFilter}"]`);
            }

            sectionsToShow.each(function() {
                const $section = $(this);
                const category = $section.data('category');
                const safeCategoryId = category.replace(/[^a-zA-Z0-9]/g, '');
                let sectionHasVisible = false;
                let visibleCount = 0;

                $section.find('.permission-card-wrapper').each(function() {
                    const $card = $(this);
                    const permName = $card.data('permission-name');
                    const matchesSearch = searchTerm === '' || permName.indexOf(searchTerm) > -1;

                    if (matchesSearch) {
                        $card.show();
                        $card.removeClass('filtered-out');
                        sectionHasVisible = true;
                        hasVisible = true;
                        visibleCount++;
                    } else {
                        $card.hide();
                        $card.addClass('filtered-out');
                    }
                });

                if (sectionHasVisible) {
                    $section.show();
                    $(`#edit_badge_${safeCategoryId}`).text(visibleCount);
                } else {
                    $section.hide();
                    $(`#edit_badge_${safeCategoryId}`).text(0);
                }
            });

            if (!hasVisible) {
                $('#edit_user_no_results').show();
                $('#edit_user_permissions_container').hide();
            } else {
                $('#edit_user_no_results').hide();
                $('#edit_user_permissions_container').show();
            }
        }

        $('#edit_user_search').on('keyup', filterEditUserPermissions);

        $('.edit-category-filter').on('click', function() {
            const category = $(this).data('category');
            $('.edit-category-filter').removeClass('active');
            $(this).addClass('active');

            if (editUserCurrentCategoryFilter === category) {
                editUserCurrentCategoryFilter = '';
                $('.edit-category-filter').removeClass('active');
            } else {
                editUserCurrentCategoryFilter = category;
            }

            filterEditUserPermissions();
        });

        updateEditUserSelectionCounter();

        // ==========================================
        // FONCTION PRINCIPALE DE CHARGEMENT
        // ==========================================
        window.loadEditUserData = function(userId) {
            console.log('🚀 CHARGEMENT UTILISATEUR ID:', userId);

            // ✅ STOCKER L'ID GLOBALEMENT POUR LA SAUVEGARDE
            window.currentEditUserId = userId;

            $('#edit_avatar_preview').css('opacity', '0.5');

            $.ajax({
                url: `/admin/gestion-acces/utilisateurs/${userId}/edit`,
                method: 'GET',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function(data) {
                    console.log('✅ DONNÉES REÇUES:', data);

                    if (data.success) {
                        // Remplir le formulaire
                        $('#edit_nom_complet').val(data.utilisateur.personne?.nom_complet || '');
                        $('#edit_email').val(data.utilisateur.email || '');
                        $('#edit_telephone').val(data.utilisateur.telephone || '');
                        $('#edit_username').val(data.utilisateur.username || '');
                        $('#edit_role_id').val(data.utilisateur.role_id || '');
                        $('#edit_actif').prop('checked', data.utilisateur.actif == 1);

                        if (data.utilisateur.photo_utilisateur) {
                            $('#edit_avatar_preview').attr('src', data.utilisateur.photo_utilisateur);
                        }

                        // ✅ RÉINITIALISER
                        $('.edit_user_permission_checkbox').prop('checked', false);

                        // ✅ COCHER LES PERMISSIONS
                        if (data.permissions && data.permissions.length > 0) {
                            console.log('🔑 Permissions à cocher:', data.permissions);

                            let foundCount = 0;

                            data.permissions.forEach(function(permId) {
                                const $checkbox = $(`#edit_user_perm_${permId}`);

                                if ($checkbox.length > 0) {
                                    $checkbox.prop('checked', true);
                                    foundCount++;
                                    console.log(`✅ Permission ${permId} cochée`);
                                } else {
                                    console.warn(`⚠️ Checkbox #edit_user_perm_${permId} non trouvée`);
                                }
                            });

                            console.log(`📊 ${foundCount}/${data.permissions.length} permissions cochées`);
                            updateEditUserSelectionCounter();
                        } else {
                            console.log('ℹ️ Aucune permission à cocher');
                        }

                        // Afficher les infos du rôle
                        if (data.utilisateur.role) {
                            $('#edit_current_role_name').text(data.utilisateur.role.nom_role);
                            $('#edit_role_info').show();
                        }

                        // Mettre à jour le résumé
                        if (data.permissions && data.permissions.length > 0) {
                            const samplePermissions = data.permissions.slice(0, 10);
                            let html = `
                                <div class="mb-2">
                                    <strong>Permissions individuelles :</strong> 
                                    <span class="badge bg-primary">${data.permissions.length}</span>
                                </div>
                                <div class="mb-3">
                                    ${samplePermissions.map(id => 
                                        `<span class="badge bg-light text-dark me-1 mb-1">#${id}</span>`
                                    ).join('')}
                                    ${data.permissions.length > 10 ? 
                                        `<span class="badge bg-light text-dark">+${data.permissions.length - 10}</span>` : ''}
                                </div>
                                <div class="alert alert-info mb-0">
                                    <i class="feather-info me-1"></i>
                                    <strong>${data.permissions.length} permissions</strong>
                                </div>
                            `;
                            $('#edit_permissions_summary').html(html);
                        } else {
                            $('#edit_permissions_summary').html(`
                                <div class="alert alert-info mb-0">
                                    <i class="feather-info me-1"></i>
                                    Aucune permission individuelle
                                </div>
                            `);
                        }

                        $('#edit_avatar_preview').css('opacity', '1');
                    }
                },
                error: function(xhr) {
                    console.error('❌ ERREUR AJAX:', xhr);
                    $('#edit_avatar_preview').css('opacity', '1');
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Erreur lors du chargement des données'
                    });
                }
            });
        };

        // ==========================================
        // GESTIONNAIRE DE SOUMISSION DU FORMULAIRE (SIMPLIFIÉ)
        // ==========================================
        $('#editUtilisateurForm').on('submit', function(e) {
            e.preventDefault();
            
            console.log('🔵 FORMULAIRE SOUMIS');
            
            // Récupérer l'ID utilisateur stocké
            const userId = window.currentEditUserId;
            
            if (!userId) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'ID utilisateur manquant'
                });
                return false;
            }
            
            // ✅ CONSTRUIRE LA BONNE URL
            const url = `/admin/gestion-acces/utilisateurs/${userId}`;
            
            console.log('URL:', url);
            
            const formData = new FormData(this);
            formData.append('_method', 'PUT');
            
            // Afficher les permissions pour vérifier
            const checkedPermissions = $('.edit_user_permission_checkbox:checked').map(function() {
                return $(this).val();
            }).get();
            console.log('📊 Permissions à sauvegarder:', checkedPermissions.length);
            
            // Désactiver le bouton
            $('#editUserSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Enregistrement...');
            
            $.ajax({
                url: url,
                method: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    'Accept': 'application/json'
                },
                success: function(response) {
                    console.log('✅ SUCCÈS:', response);
                    
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès !',
                            text: response.message || 'Utilisateur mis à jour avec succès',
                            timer: 2000,
                            showConfirmButton: false,
                            timerProgressBar: true
                        });
                        
                        // Fermer le modal
                        const modal = bootstrap.Modal.getInstance(document.getElementById('editUtilisateurModal'));
                        if (modal) {
                            modal.hide();
                        }
                        
                        // Nettoyer l'arrière-plan du modal
                        setTimeout(() => {
                            $('body').removeClass('modal-open');
                            $('.modal-backdrop').remove();
                        }, 100);
                        
                        // Recharger la page après 500ms
                        setTimeout(() => {
                            window.location.reload();
                        }, 500);
                    }
                },
                error: function(xhr) {
                    console.error('❌ ERREUR:', xhr);
                    
                    let errorMessage = 'Erreur lors de la mise à jour';
                    if (xhr.status === 405) {
                        errorMessage = 'Méthode non autorisée. Vérifiez que vous utilisez la bonne URL.';
                    } else if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    }
                    
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        html: errorMessage,
                        confirmButtonColor: '#dc3545'
                    });
                    
                    // Réactiver le bouton
                    $('#editUserSubmitBtn').prop('disabled', false).html('<i class="feather-save me-1"></i>Mettre à jour');
                }
            });
            
            // ✅ IMPORTANT: return false pour éviter toute soumission supplémentaire
            return false;
        });

        // ==========================================
        // UTILISATEUR MANAGER
        // ==========================================
        window.UtilisateurManager = window.UtilisateurManager || {};
        
        window.UtilisateurManager.edit = function(userId) {
            console.log('🟢🟢🟢 UtilisateurManager.edit APPELÉ pour ID:', userId);
            
            // Ouvrir le modal
            const modal = new bootstrap.Modal(document.getElementById('editUtilisateurModal'));
            modal.show();
            
            // Charger les données
            if (typeof window.loadEditUserData === 'function') {
                window.loadEditUserData(userId);
            }
        };

        // Mettre à jour le résumé quand le rôle change
        $('#edit_role_id').on('change', function() {
            const roleId = $(this).val();
            if (roleId) {
                const roleName = $(this).find('option:selected').text();
                $('#edit_current_role_name').text(roleName);
                $('#edit_role_info').show();
            } else {
                $('#edit_role_info').hide();
            }
        });
    });

    // ==========================================
    // FONCTIONS GLOBALES
    // ==========================================
    window.toggleEditUserPermission = function(permissionId) {
        const checkbox = $(`#edit_user_perm_${permissionId}`);
        checkbox.prop('checked', !checkbox.prop('checked')).trigger('change');
    };
</script>
@endpush
