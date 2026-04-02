{{-- resources/views/components/Roles-Utilisateur-permissions/agestion-acces/partials/permissions-table.blade.php --}}
@php
use App\Helpers\PermissionHelper;

// Vérifier que $permissions existe et n'est pas null
$permissions = $permissions ?? collect([]);
$permissionsByModule = $permissionsByModule ?? [];

// Les catégories sont maintenant passées depuis le contrôleur
$categories = $categories ?? [];

// Fonction pour catégoriser une permission (avec passage de $categories en paramètre)
function getPermissionCategory($permissionName, $categories) {
    $name = strtolower($permissionName);
    
    foreach ($categories as $category => $config) {
        foreach ($config['keywords'] as $keyword) {
            if (strpos($name, $keyword) !== false) {
                return $category;
            }
        }
    }
    
    return 'AUTRES';
}

// Regrouper les permissions par catégorie (avec vérification)
$permissionsByCategory = [];
if ($permissions && count($permissions) > 0) {
    foreach ($permissions as $permission) {
        if ($permission && isset($permission->name)) {
            $category = getPermissionCategory($permission->name, $categories);
            if (!isset($permissionsByCategory[$category])) {
                $permissionsByCategory[$category] = [];
            }
            $permissionsByCategory[$category][] = $permission;
        }
    }
}

// Trier les catégories
if (!empty($permissionsByCategory)) {
    uksort($permissionsByCategory, function($a, $b) use ($categories) {
        $order = array_keys($categories);
        $posA = array_search($a, $order);
        $posB = array_search($b, $order);
        if ($posA === false) $posA = 999;
        if ($posB === false) $posB = 999;
        return $posA - $posB;
    });
}

// Compter le nombre total de permissions
$totalPermissions = $permissions->total();
@endphp

<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="feather-key me-2"></i>Liste des permissions
                </h5>
                <small class="text-muted">Total: {{ $totalPermissions }} permissions</small>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <!-- Selecteur de nombre d'éléments par page -->
                    <select class="form-select form-select-sm me-2" id="permissionsPerPageSelect" style="width: auto;">
                        @foreach($permissionsPerPageOptions as $option)
                            <option value="{{ $option }}" {{ $permissionsPerPage == $option ? 'selected' : '' }}>
                                {{ $option }} par page
                            </option>
                        @endforeach
                    </select>
                    
                    <div class="search-container me-2" style="width: 250px;">
                        <input type="text" 
                               class="form-control form-control-sm" 
                               id="searchPermissions" 
                               placeholder="Rechercher une permission...">
                    </div>
                    <select class="form-select form-select-sm me-2" id="categoryFilter" style="width: 180px;">
                        <option value="">Toutes les catégories</option>
                        @if(!empty($categories))
                            @foreach(array_keys($categories) as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        @endif
                        <option value="AUTRES">Autres</option>
                    </select>
                    <button class="btn btn-sm btn-outline-primary" type="button" id="refreshPermissions">
                        <i class="feather-refresh-cw"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body">
        @if($totalPermissions > 0)
            <!-- Résumé des catégories -->
            @if(!empty($permissionsByCategory))
            <div class="row g-2 mb-4">
                @foreach($permissionsByCategory as $category => $categoryPermissions)
                    @php
                        $catConfig = $categories[$category] ?? ['icon' => 'feather-folder', 'color' => 'secondary'];
                    @endphp
                    <div class="col-md-3 col-sm-6">
                        <div class="card bg-light border-0 category-summary" 
                             data-category="{{ $category }}"
                             style="cursor: pointer; transition: all 0.2s;">
                            <div class="card-body py-2 px-3">
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2">
                                        <i class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <small class="text-muted d-block">{{ $category }}</small>
                                        <strong>{{ count($categoryPermissions) }} permissions</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            @endif

            <!-- Message quand aucun résultat -->
            <div id="noResultsMessage" class="alert alert-info text-center" style="display: none;">
                <i class="feather-info me-2"></i>
                Aucune permission trouvée
            </div>

            <!-- ========================================== -->
            <!-- PERMISSIONS PAR CATÉGORIE -->
            <!-- ========================================== -->
            <div id="permissionsByCategory">
                @forelse($permissionsByCategory as $category => $categoryPermissions)
                    @php
                        $catConfig = $categories[$category] ?? ['icon' => 'feather-folder', 'color' => 'secondary', 'keywords' => []];
                    @endphp
                    <div class="category-section mb-4" data-category="{{ $category }}">
                        <div class="d-flex align-items-center mb-3">
                            <div class="rounded-circle bg-{{ $catConfig['color'] }} bg-opacity-10 p-2 me-2">
                                <i class="{{ $catConfig['icon'] }} text-{{ $catConfig['color'] }}"></i>
                            </div>
                            <h5 class="mb-0 me-3">{{ $category }}</h5>
                            <span class="badge bg-{{ $catConfig['color'] }}">{{ count($categoryPermissions) }}</span>
                        </div>
                        
                        <!-- Cartes des permissions (5 par ligne) -->
                        <div class="row g-2 category-permissions">
                            @foreach($categoryPermissions as $permission)
                                @if($permission && isset($permission->name))
                                    @php
                                        $formatted = PermissionHelper::formatPermissionName($permission->name);
                                        $bgColorClass = explode(' ', $formatted['class'])[1] ?? 'secondary';
                                        
                                        // ✅ Utiliser le module de la BD s'il existe
                                        $module = $permission->module ?? strtoupper(explode('_', $permission->name)[0] ?? 'AUTRES');
                                        
                                        // ✅ Utiliser la description de la BD si elle existe
                                        $description = $permission->description ?? 'Aucune description';
                                        
                                        // Tronquer les textes
                                        $entityShort = Str::limit($formatted['entity'], 18, '...');
                                        $actionShort = Str::limit($formatted['action'], 10, '');
                                        $nameShort = Str::limit($permission->name, 20, '...');
                                    @endphp
                                    <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-2 permission-card-wrapper" 
                                         data-permission-id="{{ $permission->id }}"
                                         data-permission-name="{{ strtolower($permission->name) }}"
                                         data-permission-action="{{ strtolower($formatted['action']) }}"
                                         data-permission-entity="{{ strtolower($formatted['entity']) }}"
                                         data-permission-module="{{ strtolower($module) }}"
                                         data-permission-category="{{ $category }}">
                                        <div class="card h-100 border-0 shadow-sm permission-card"
                                             data-bs-toggle="tooltip"
                                             data-bs-placement="top"
                                             title="{{ $description }}">
                                            <div class="card-body p-2">
                                                <!-- En-tête avec icône et badge -->
                                                <div class="d-flex align-items-center mb-1">
                                                    <div class="rounded-circle bg-{{ $bgColorClass }} bg-opacity-10 p-1 me-1" style="width: 24px; height: 24px;">
                                                        <i class="fas {{ $formatted['icon'] }} fa-xs text-{{ $bgColorClass }}"></i>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <span class="badge {{ $formatted['class'] }} text-truncate" style="max-width: 100px;" 
                                                              title="{{ $formatted['action'] }}">
                                                            {{ $actionShort }}
                                                        </span>
                                                    </div>
                                                </div>
                                                
                                                <!-- Titre de l'entité -->
                                                <h6 class="card-title mb-1 small fw-bold text-truncate" title="{{ $formatted['entity'] }}">
                                                    {{ $entityShort }}
                                                </h6>
                                                
                                                <!-- Nom technique -->
                                                <p class="card-text mb-1">
                                                    <small class="text-muted" style="font-size: 0.6rem;">
                                                        <code class="text-muted text-truncate d-block" title="{{ $permission->name }}">
                                                            {{ $nameShort }}
                                                        </code>
                                                    </small>
                                                </p>
                                                
                                                <!-- Badges -->
                                                <div class="d-flex justify-content-between align-items-center mt-1">
                                                    <span class="badge bg-{{ $catConfig['color'] }}" style="font-size: 0.55rem; padding: 0.15rem 0.3rem;">
                                                        {{ Str::limit($category, 10) }}
                                                    </span>
                                                    <span class="badge bg-light text-dark" style="font-size: 0.55rem; padding: 0.15rem 0.3rem;">
                                                        {{ Str::limit($module, 5) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                        
                        @if(!$loop->last)
                            <hr class="my-4">
                        @endif
                    </div>
                @empty
                    <div class="alert alert-warning text-center">
                        <i class="feather-alert-circle me-2"></i>
                        Aucune permission trouvée
                    </div>
                @endforelse
            </div>

            <!-- ========================================== -->
            <!-- MODE TABLEAU (alternative) -->
            <!-- ========================================== -->
            <div id="tableView" style="display: none;">
                <div class="table-responsive">
                    <table class="table table-hover table-sm">
                        <thead class="table-light">
                            <tr>
                                <th width="40">#</th>
                                <th>Permission</th>
                                <th>Description</th>
                                <th>Action</th>
                                <th>Entité</th>
                                <th>Module</th>
                                <th>Catégorie</th>
                                <th>Nom technique</th>
                            </tr>
                        </thead>
                        <tbody id="tableViewBody">
                            @forelse($permissions as $index => $permission)
                                @if($permission && isset($permission->name))
                                    @php
                                        $formatted = PermissionHelper::formatPermissionName($permission->name);
                                        $parts = explode('_', $permission->name);
                                        $module = $permission->module ?? strtoupper($parts[0] ?? 'AUTRES');
                                        $category = getPermissionCategory($permission->name, $categories);
                                        $catConfig = $categories[$category] ?? ['color' => 'secondary'];
                                        $description = $permission->description ?? 'Aucune description';
                                    @endphp
                                    <tr data-permission-id="{{ $permission->id }}"
                                        data-permission-name="{{ strtolower($permission->name) }}"
                                        data-permission-category="{{ $category }}">
                                        <td>{{ $permissions->firstItem() + $index }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="fas {{ $formatted['icon'] }} me-2 text-primary fa-sm"></i>
                                                <span class="small">{{ Str::limit($formatted['display'], 30) }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="small text-muted" data-bs-toggle="tooltip" title="{{ $description }}">
                                                {{ Str::limit($description, 30) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge {{ $formatted['class'] }}">{{ Str::limit($formatted['action'], 10) }}</span>
                                        </td>
                                        <td class="small">{{ Str::limit($formatted['entity'], 15) }}</td>
                                        <td>
                                            <span class="badge bg-secondary">{{ Str::limit($module, 8) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-{{ $catConfig['color'] }}">{{ Str::limit($category, 12) }}</span>
                                        </td>
                                        <td><code class="small">{{ Str::limit($permission->name, 20) }}</code></td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <i class="feather-info me-2"></i>
                                        Aucune permission trouvée
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="alert alert-info text-center py-4">
                <i class="feather-info fs-40 mb-3 d-block"></i>
                <h5>Aucune permission</h5>
                <p class="mb-0">Aucune permission n'est disponible pour le moment.</p>
            </div>
        @endif
    </div>
    
    @if($totalPermissions > 0)
    <!-- Pied de carte avec statistiques et pagination -->
    <div class="card-footer bg-transparent py-2">
        <div class="row align-items-center">
            <div class="col-md-4">
                <small class="text-muted">
                    <i class="feather-layers me-1"></i>
                    <span id="visibleCount">{{ $permissions->count() }}</span> / {{ $totalPermissions }} permissions affichées
                    | <span id="visibleCategories">{{ count($permissionsByCategory) }}</span> catégories
                </small>
            </div>
            <div class="col-md-4 text-center">
                <small class="text-muted">
                    Affichage de {{ $permissions->firstItem() ?? 0 }} à {{ $permissions->lastItem() ?? 0 }} 
                    sur {{ $totalPermissions }} permissions
                </small>
            </div>
            <div class="col-md-4 text-end">
                <div class="d-flex justify-content-end align-items-center">
                    <button class="btn btn-sm btn-outline-secondary btn-sm me-2" type="button" id="toggleViewModeText">
                        <i class="feather-{{ session('view_mode', 'cards') == 'cards' ? 'list' : 'grid' }} me-1"></i>
                        <span class="small">Mode {{ session('view_mode', 'cards') == 'cards' ? 'tableau' : 'cartes' }}</span>
                    </button>
                    
                    <!-- Liens de pagination Bootstrap -->
                    {{ $permissions->appends(request()->query())->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    .permission-card {
        transition: all 0.2s ease;
        border: 1px solid rgba(0,0,0,0.05) !important;
        cursor: help;
    }
    
    .permission-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important;
        border-color: var(--bs-primary) !important;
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
    
    .category-summary:hover {
        background-color: var(--bs-primary) !important;
        color: white;
    }
    
    .category-summary:hover small,
    .category-summary:hover strong {
        color: white !important;
    }
    
    .category-summary:hover .rounded-circle {
        background-color: rgba(255, 255, 255, 0.2) !important;
    }
    
    .category-summary:hover i {
        color: white !important;
    }
    
    /* Grille à 5 colonnes */
    @media (min-width: 1200px) {
        .col-xl-2 {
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
    
    /* Style pour la pagination Bootstrap */
    .pagination {
        margin-bottom: 0;
        gap: 5px;
    }
    
    .page-item .page-link {
        color: #3454d1;
        border-radius: 6px !important;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        padding: 0.3rem 0.7rem;
        font-size: 0.85rem;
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
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        @if($totalPermissions > 0)
        let currentViewMode = localStorage.getItem('permissionViewMode') || 'cards';
        
        // Initialiser la vue
        function setViewMode(mode) {
            if (mode === 'cards') {
                $('#permissionsByCategory').show();
                $('#tableView').hide();
                $('#viewModeIcon').removeClass('feather-list').addClass('feather-grid');
                $('#toggleViewModeText').html('<i class="feather-list me-1"></i><span class="small">Mode tableau</span>');
            } else {
                $('#permissionsByCategory').hide();
                $('#tableView').show();
                $('#viewModeIcon').removeClass('feather-grid').addClass('feather-list');
                $('#toggleViewModeText').html('<i class="feather-grid me-1"></i><span class="small">Mode cartes</span>');
            }
            localStorage.setItem('permissionViewMode', mode);
        }
        
        setViewMode(currentViewMode);
        
        // Changer le nombre d'éléments par page
        $('#permissionsPerPageSelect').on('change', function() {
            const perPage = $(this).val();
            const url = new URL(window.location.href);
            url.searchParams.set('permissions_per_page', perPage);
            url.searchParams.set('tab', 'permissions');
            window.location.href = url.toString();
        });
        
        // Basculer entre les vues
        $('#toggleViewMode, #toggleViewModeText').on('click', function() {
            const newMode = currentViewMode === 'cards' ? 'table' : 'cards';
            currentViewMode = newMode;
            setViewMode(newMode);
            filterPermissions();
        });
        
        // Fonction de filtrage améliorée
        function filterPermissions() {
            const searchTerm = $('#searchPermissions').val().toLowerCase().trim();
            const categoryFilter = $('#categoryFilter').val();
            let visibleCount = 0;
            let visibleCategories = 0;
            
            if (currentViewMode === 'cards') {
                // Mode cartes par catégorie
                $('.category-section').each(function() {
                    const $section = $(this);
                    const sectionCategory = $section.data('category');
                    let sectionHasVisible = false;
                    
                    // Appliquer le filtre de catégorie
                    if (categoryFilter && sectionCategory !== categoryFilter) {
                        $section.hide();
                        return;
                    }
                    
                    $section.find('.permission-card-wrapper').each(function() {
                        const $card = $(this);
                        const permName = $card.data('permission-name');
                        const permAction = $card.data('permission-action');
                        const permEntity = $card.data('permission-entity');
                        const permModule = $card.data('permission-module');
                        
                        const matchesSearch = searchTerm === '' || 
                                             (permName && permName.indexOf(searchTerm) > -1) ||
                                             (permAction && permAction.indexOf(searchTerm) > -1) ||
                                             (permEntity && permEntity.indexOf(searchTerm) > -1) ||
                                             (permModule && permModule.indexOf(searchTerm) > -1);
                        
                        if (matchesSearch) {
                            $card.removeClass('filtered-out');
                            sectionHasVisible = true;
                            visibleCount++;
                        } else {
                            $card.addClass('filtered-out');
                        }
                    });
                    
                    if (sectionHasVisible) {
                        $section.show();
                        visibleCategories++;
                        
                        // Compter les cartes visibles dans cette section
                        const visibleCards = $section.find('.permission-card-wrapper:not(.filtered-out)').length;
                        $section.find('.badge.bg-' + ($section.find('.badge').first().data('color') || 'primary')).text(visibleCards);
                    } else {
                        $section.hide();
                    }
                });
                
                // Mettre à jour le compteur de catégories
                $('#visibleCategories').text(visibleCategories);
                
            } else {
                // Mode tableau
                $('#tableViewBody tr').each(function() {
                    const $row = $(this);
                    const rowCategory = $row.data('permission-category');
                    const text = $row.text().toLowerCase();
                    
                    const matchesCategory = !categoryFilter || rowCategory === categoryFilter;
                    const matchesSearch = searchTerm === '' || text.indexOf(searchTerm) > -1;
                    
                    if (matchesCategory && matchesSearch) {
                        $row.show();
                        visibleCount++;
                    } else {
                        $row.hide();
                    }
                });
            }
            
            // Mettre à jour le compteur
            $('#visibleCount').text(visibleCount);
            
            // Afficher/masquer le message "aucun résultat"
            if (visibleCount === 0) {
                $('#noResultsMessage').show();
                if (currentViewMode === 'cards') {
                    $('#permissionsByCategory').hide();
                } else {
                    $('#tableView').hide();
                }
            } else {
                $('#noResultsMessage').hide();
                if (currentViewMode === 'cards') {
                    $('#permissionsByCategory').show();
                } else {
                    $('#tableView').show();
                }
            }
        }
        
        // Événements de filtrage
        $('#searchPermissions').on('keyup', filterPermissions);
        $('#categoryFilter').on('change', filterPermissions);
        
        // Clic sur les résumés de catégorie
        $('.category-summary').on('click', function() {
            const category = $(this).data('category');
            $('#categoryFilter').val(category).trigger('change');
            
            // Scroll vers la section
            $('html, body').animate({
                scrollTop: $(`[data-category="${category}"]`).offset().top - 100
            }, 500);
        });
        
        // Rafraîchir
        $('#refreshPermissions').on('click', function() {
            $('#searchPermissions').val('');
            $('#categoryFilter').val('');
            filterPermissions();
        });
        
        // Initialiser tous les tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Initial filter
        filterPermissions();
        @endif
    });
</script>
@endpush