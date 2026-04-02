{{-- resources/views/components/Roles-Utilisateur-permissions/agestion-acces/partials/utilisateur-details-modal.blade.php --}}
@php
    use App\Helpers\PermissionHelper;

    // Les catégories sont maintenant passées depuis le contrôleur
    $categories = $categories ?? [];
@endphp

<div class="modal fade" id="utilisateurDetailsModal" tabindex="-1" aria-labelledby="utilisateurDetailsModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title" id="utilisateurDetailsModalLabel">
                    <i class="feather-eye me-2 text-primary"></i>Détails de l'utilisateur
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="utilisateurDetailsContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-3 text-muted">Chargement des informations...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Template pour le contenu (sera injecté par JavaScript) -->
<template id="utilisateurDetailsTemplate">
    <!-- ========================================== -->
    <!-- CARTE DE PROFIL MODERNE - SANS PHOTO -->
    <!-- ========================================== -->
    <div class="profile-header mb-4">
        <div class="row g-0">
            <!-- Colonne informations - Fond blanc avec icônes (prend toute la largeur) -->
            <div class="col-md-12 bg-white p-4 rounded">
                <div class="row g-4">
                    <!-- Email -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-primary bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-mail text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">EMAIL</small>
                                <div id="detail_email" class="fw-bold fs-6 text-break">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Téléphone -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-success bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-phone text-success"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">TÉLÉPHONE</small>
                                <div id="detail_telephone" class="fw-bold fs-6">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Nom complet -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-info bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-user text-info"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">NOM COMPLET</small>
                                <div id="detail_nom_complet" class="fw-bold fs-6">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Nom d'utilisateur -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-secondary bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-at-sign text-secondary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">NOM D'UTILISATEUR</small>
                                <div id="detail_username_display" class="fw-bold fs-6">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Rôle -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-warning bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-briefcase text-warning"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">RÔLE</small>
                                <div>
                                    <span id="detail_role" class="badge bg-warning fs-6 px-3 py-2">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statut -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-info bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-activity text-info"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">STATUT</small>
                                <div>
                                    <span id="detail_statut" class="badge bg-success fs-6 px-3 py-2">Actif</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Membre depuis -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-secondary bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-calendar text-secondary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">MEMBRE DEPUIS</small>
                                <div id="detail_date_creation" class="fw-bold">-</div>
                            </div>
                        </div>
                    </div>

                    <!-- Dernière connexion -->
                    <div class="col-md-6">
                        <div class="d-flex align-items-start">
                            <div class="icon-box bg-purple bg-opacity-10 p-3 rounded-circle me-3 flex-shrink-0">
                                <i class="feather-clock text-purple"></i>
                            </div>
                            <div class="flex-grow-1">
                                <small class="text-muted text-uppercase fw-semibold">DERNIÈRE CONNEXION</small>
                                <div id="detail_derniere_connexion" class="fw-bold">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ========================================== -->
    <!-- RÉSUMÉ DES CATÉGORIES DE PERMISSIONS -->
    <!-- ========================================== -->
    <div class="row g-3 mb-4" id="detail_categories_summary">
        <!-- Les résumés seront injectés ici -->
    </div>

    <!-- ========================================== -->
    <!-- PERMISSIONS DE L'UTILISATEUR (EN CARTES) -->
    <!-- ========================================== -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0 fw-bold">
                        <i class="feather-key me-2 text-primary"></i>Permissions individuelles
                    </h5>
                    <small class="text-muted">
                        <span id="detail_permissions_count">0</span> permission(s) au total
                    </small>
                </div>
                <div class="col-md-6">
                    <!-- ===== CHAMP RECHERCHE ÉLARGI À L'EXTRÊME DROITE ===== -->
                    <div class="d-flex justify-content-end gap-2">
                        <div class="search-container" style="width: 350px;">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-0">
                                    <i class="feather-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control bg-light border-0" 
                                       id="detail_searchPermissions" 
                                       placeholder="Rechercher une permission..."
                                       style="height: 40px; font-size: 0.95rem;">
                            </div>
                        </div>
                        <select class="form-select bg-light border-0" id="detail_categoryFilter" style="width: 200px; height: 40px;">
                            <option value="">Toutes catégories</option>
                            @foreach (array_keys($categories) as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                            <option value="AUTRES">Autres</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <!-- Message quand aucun résultat -->
            <div id="detail_noResultsMessage" class="alert alert-info text-center py-4" style="display: none;">
                <i class="feather-info fs-40 mb-3 d-block"></i>
                <h6 class="mb-0">Aucune permission trouvée</h6>
            </div>

            <!-- PERMISSIONS PAR CATÉGORIE (EN CARTES) -->
            <div id="detail_permissionsByCategory"></div>
        </div>

        <!-- Pied de carte avec statistiques -->
        <div class="card-footer bg-white py-2">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <small class="text-muted">
                        <i class="feather-layers me-1"></i>
                        <span id="detail_visibleCount">0</span> / <span id="detail_totalCount">0</span> affichées
                        | <span id="detail_visibleCategories">0</span> catégories
                    </small>
                </div>
            </div>
        </div>
    </div>
</template>

@push('scripts')
    <script>
        // Template pour une carte de permission (comme dans add-modal)
        function createPermissionCard(permission, category, categories) {
            const formatted = window.PermissionHelper ?
                window.PermissionHelper.formatPermissionName(permission.name) : {
                    action: permission.name,
                    entity: '',
                    icon: 'fa-key',
                    class: 'badge bg-secondary'
                };

            const bgColorClass = formatted.class.split(' ')[1] || 'secondary';
            const parts = permission.name.split('_');
            const module = parts[0]?.toUpperCase() || 'AUTRES';

            // Récupérer la config de la catégorie
            const catConfig = categories[category] || {
                color: 'secondary',
                icon: 'feather-folder'
            };

            // Tronquer les textes
            const entityShort = formatted.entity.length > 18 ?
                formatted.entity.substring(0, 15) + '...' :
                formatted.entity;
            const actionShort = formatted.action.length > 10 ?
                formatted.action.substring(0, 8) + '...' :
                formatted.action;
            const nameShort = permission.name.length > 20 ?
                permission.name.substring(0, 17) + '...' :
                permission.name;

            return `
            <div class="col-xl-2 col-lg-3 col-md-4 col-sm-6 mb-3 permission-card-wrapper" 
                 data-permission-id="${permission.id}"
                 data-permission-name="${permission.name.toLowerCase()}"
                 data-permission-action="${formatted.action.toLowerCase()}"
                 data-permission-entity="${formatted.entity.toLowerCase()}"
                 data-permission-module="${module.toLowerCase()}"
                 data-permission-category="${category}">
                <div class="card h-100 border-0 shadow-sm permission-card"
                     data-bs-toggle="tooltip"
                     data-bs-placement="top"
                     title="${permission.description || formatted.action}">
                    <div class="card-body p-3">
                        <!-- En-tête avec icône et badge -->
                        <div class="d-flex align-items-center mb-2">
                            <div class="rounded-circle bg-${bgColorClass} bg-opacity-10 p-2 me-2">
                                <i class="fas ${formatted.icon} fa-sm text-${bgColorClass}"></i>
                            </div>
                            <div class="flex-grow-1">
                                <span class="badge ${formatted.class}">${actionShort}</span>
                            </div>
                        </div>
                        
                        <!-- Titre de l'entité -->
                        <h6 class="card-title mb-2 small fw-bold" title="${formatted.entity}">
                            ${entityShort}
                        </h6>
                        
                        <!-- Nom technique -->
                        <p class="card-text mb-2">
                            <small class="text-muted">
                                <code class="text-muted small" title="${permission.name}">
                                    ${nameShort}
                                </code>
                            </small>
                        </p>
                        
                        <!-- Badges -->
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-${catConfig.color} bg-opacity-75" style="font-size: 0.65rem;">
                                <i class="${catConfig.icon} me-1"></i>
                                ${category.substring(0, 8)}
                            </span>
                            <span class="badge bg-light text-dark" style="font-size: 0.65rem;">
                                ${module.substring(0, 5)}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        `;
        }

        // Fonction pour catégoriser une permission
        function getPermissionCategory(permissionName, categories) {
            const name = permissionName.toLowerCase();

            for (const [category, config] of Object.entries(categories)) {
                for (const keyword of config.keywords) {
                    if (name.indexOf(keyword) !== -1) {
                        return category;
                    }
                }
            }

            return 'AUTRES';
        }

        // Fonction pour afficher les détails de l'utilisateur
        window.showUtilisateurDetails = function(userId) {
            const modal = $('#utilisateurDetailsModal');
            const content = $('#utilisateurDetailsContent');
            const template = $('#utilisateurDetailsTemplate').html();

            // Récupérer les catégories depuis PHP
            const categories = @json($categories);

            // Afficher le chargement
            content.html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-3 text-muted">Chargement des informations...</p>
                </div>
            `);

            modal.modal('show');

            // Charger les données
            $.get(`/admin/gestion-acces/utilisateurs/${userId}`, function(data) {
                if (data.success) {
                    const u = data.utilisateur;
                    const permissions = data.permissions || [];

                    // Injecter le template
                    content.html(template);

                    // ==========================================
                    // REMPLIR LES INFORMATIONS UTILISATEUR
                    // ==========================================

                    // Nom complet et username
                    $('#detail_nom_complet').text(u.personne?.nom_complet || u.username || '-');
                    $('#detail_username_display').text(u.username || '-');

                    // Contact
                    $('#detail_email').text(u.email || 'Non renseigné');
                    $('#detail_telephone').text(u.telephone || 'Non renseigné');

                    // Rôle
                    $('#detail_role').text(u.role?.nom_role || 'Non défini')
                        .removeClass('bg-primary bg-danger bg-warning text-dark')
                        .addClass(u.role?.code_role === 'SUPER_ADMIN' ? 'bg-danger' : 'bg-warning text-dark');

                    // Date de création
                    if (u.date_creation) {
                        const date = new Date(u.date_creation);
                        $('#detail_date_creation').text(date.toLocaleDateString('fr-FR', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric'
                        }) + ' ' + date.toLocaleTimeString('fr-FR', {
                            hour: '2-digit',
                            minute: '2-digit'
                        }));
                    } else {
                        $('#detail_date_creation').text('Non disponible');
                    }

                    // Statut
                    if (u.actif) {
                        $('#detail_statut').text('Actif')
                            .removeClass('bg-secondary bg-danger')
                            .addClass('bg-success');
                    } else {
                        $('#detail_statut').text('Inactif')
                            .removeClass('bg-success')
                            .addClass('bg-secondary');
                    }

                    // Dernière connexion
                    if (u.derniere_connexion) {
                        const date = new Date(u.derniere_connexion);
                        $('#detail_derniere_connexion').text(
                            date.toLocaleDateString('fr-FR', {
                                day: '2-digit',
                                month: '2-digit',
                                year: 'numeric'
                            }) + ' ' +
                            date.toLocaleTimeString('fr-FR', {
                                hour: '2-digit',
                                minute: '2-digit'
                            })
                        );
                    } else {
                        $('#detail_derniere_connexion').text('Jamais connecté');
                    }

                    // ==========================================
                    // ORGANISER LES PERMISSIONS PAR CATÉGORIE
                    // ==========================================

                    if (permissions.length > 0) {
                        // Regrouper les permissions par catégorie
                        const permissionsByCategory = {};

                        permissions.forEach(perm => {
                            const category = getPermissionCategory(perm.name, categories);
                            if (!permissionsByCategory[category]) {
                                permissionsByCategory[category] = [];
                            }
                            permissionsByCategory[category].push(perm);
                        });

                        // Trier les catégories
                        const sortedCategories = Object.keys(permissionsByCategory).sort((a, b) => {
                            const order = Object.keys(categories);
                            const posA = order.indexOf(a);
                            const posB = order.indexOf(b);
                            if (posA === -1) return 1;
                            if (posB === -1) return -1;
                            return posA - posB;
                        });

                        // Générer le résumé des catégories
                        let summaryHtml = '';
                        sortedCategories.forEach(category => {
                            const catPermissions = permissionsByCategory[category];
                            const catConfig = categories[category] || {
                                color: 'secondary',
                                icon: 'feather-folder'
                            };

                            summaryHtml += `
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-light border-0 category-summary h-100" 
                                         data-category="${category}"
                                         style="cursor: pointer; transition: all 0.2s;">
                                        <div class="card-body py-3 px-3">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-${catConfig.color} bg-opacity-10 p-2 me-2">
                                                    <i class="${catConfig.icon} text-${catConfig.color}"></i>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <small class="text-muted d-block">${category}</small>
                                                    <strong>${catPermissions.length}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                        $('#detail_categories_summary').html(summaryHtml);

                        // Générer les sections de catégories avec les cartes
                        let permissionsHtml = '';
                        sortedCategories.forEach(category => {
                            const catPermissions = permissionsByCategory[category];
                            const catConfig = categories[category] || {
                                color: 'secondary',
                                icon: 'feather-folder'
                            };

                            permissionsHtml += `
                                <div class="category-section mb-4" data-category="${category}">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="rounded-circle bg-${catConfig.color} bg-opacity-10 p-2 me-2">
                                            <i class="${catConfig.icon} text-${catConfig.color}"></i>
                                        </div>
                                        <h6 class="mb-0 me-3 fw-bold">${category}</h6>
                                        <span class="badge bg-${catConfig.color} permission-count">${catPermissions.length}</span>
                                    </div>
                                    <div class="row g-3 category-permissions" data-category="${category}">
                            `;

                            catPermissions.forEach(perm => {
                                permissionsHtml += createPermissionCard(perm, category, categories);
                            });

                            permissionsHtml += `
                                    </div>
                                </div>
                            `;
                        });

                        $('#detail_permissionsByCategory').html(permissionsHtml);

                        // Mettre à jour les compteurs
                        $('#detail_permissions_count').text(permissions.length);
                        $('#detail_totalCount').text(permissions.length);
                        $('#detail_visibleCount').text(permissions.length);
                        $('#detail_visibleCategories').text(sortedCategories.length);

                        // Initialiser les tooltips
                        $('[data-bs-toggle="tooltip"]').tooltip();

                        // ==========================================
                        // FONCTION DE FILTRAGE
                        // ==========================================
                        function filterPermissions() {
                            const searchTerm = $('#detail_searchPermissions').val().toLowerCase().trim();
                            const categoryFilter = $('#detail_categoryFilter').val();
                            let visibleCount = 0;
                            let visibleCategories = 0;

                            $('.category-section').each(function() {
                                const $section = $(this);
                                const sectionCategory = $section.data('category');
                                let sectionHasVisible = false;

                                // Vérifier si la section correspond au filtre de catégorie
                                const categoryMatch = !categoryFilter || sectionCategory === categoryFilter;

                                if (!categoryMatch) {
                                    $section.hide();
                                    return;
                                }

                                // La catégorie correspond, maintenant filtrer par recherche dans les cartes
                                const $cards = $section.find('.permission-card-wrapper');
                                let cardsInSection = 0;

                                $cards.each(function() {
                                    const $card = $(this);
                                    const permName = $card.data('permission-name') || '';
                                    const permAction = $card.data('permission-action') || '';
                                    const permEntity = $card.data('permission-entity') || '';
                                    const permModule = $card.data('permission-module') || '';

                                    // Vérifier si la carte correspond à la recherche
                                    const matchesSearch = searchTerm === '' ||
                                        permName.indexOf(searchTerm) > -1 ||
                                        permAction.indexOf(searchTerm) > -1 ||
                                        permEntity.indexOf(searchTerm) > -1 ||
                                        permModule.indexOf(searchTerm) > -1;

                                    if (matchesSearch) {
                                        $card.removeClass('filtered-out');
                                        sectionHasVisible = true;
                                        cardsInSection++;
                                        visibleCount++;
                                    } else {
                                        $card.addClass('filtered-out');
                                    }
                                });

                                if (sectionHasVisible) {
                                    $section.show();
                                    visibleCategories++;

                                    // Mettre à jour le compteur de la section
                                    const $badge = $section.find('.permission-count');
                                    if ($badge.length) {
                                        $badge.text(cardsInSection);
                                    }
                                } else {
                                    $section.hide();
                                }
                            });

                            // Mettre à jour les compteurs globaux
                            $('#detail_visibleCount').text(visibleCount);
                            $('#detail_visibleCategories').text(visibleCategories);

                            // Afficher/masquer le message "aucun résultat"
                            if (visibleCount === 0) {
                                $('#detail_noResultsMessage').show();
                                $('#detail_permissionsByCategory').hide();
                            } else {
                                $('#detail_noResultsMessage').hide();
                                $('#detail_permissionsByCategory').show();
                            }
                        }

                        // ==========================================
                        // ATTACHER LES ÉVÉNEMENTS
                        // ==========================================

                        $('#detail_searchPermissions').off('keyup').on('keyup', filterPermissions);
                        $('#detail_categoryFilter').off('change').on('change', filterPermissions);

                        // Clic sur les résumés de catégorie
                        $('.category-summary').off('click').on('click', function() {
                            const category = $(this).data('category');
                            $('#detail_categoryFilter').val(category).trigger('change');

                            setTimeout(function() {
                                const $targetSection = $(`[data-category="${category}"]`);
                                if ($targetSection.length && $targetSection.is(':visible')) {
                                    $('html, body').animate({
                                        scrollTop: $targetSection.offset().top - 100
                                    }, 500);
                                }
                            }, 100);
                        });

                        // Appliquer le filtre initial
                        filterPermissions();

                    } else {
                        // Aucune permission
                        $('#detail_categories_summary').html(`
                            <div class="col-12">
                                <div class="alert alert-info text-center py-4">
                                    <i class="feather-info fs-40 mb-3 d-block"></i>
                                    <h6 class="mb-0">Aucune permission individuelle</h6>
                                </div>
                            </div>
                        `);
                        $('#detail_permissionsByCategory').html('');
                        $('#detail_permissions_count').text('0');
                        $('#detail_totalCount').text('0');
                        $('#detail_visibleCount').text('0');
                        $('#detail_visibleCategories').text('0');
                    }
                }
            }).fail(function(error) {
                console.error('❌ Erreur API:', error);
                content.html(`
                    <div class="alert alert-danger text-center py-5">
                        <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                        <h5>Erreur de chargement</h5>
                        <p class="mb-3">Impossible de charger les informations.</p>
                        <button class="btn btn-primary" onclick="location.reload()">
                            <i class="feather-refresh-cw me-1"></i>Réessayer
                        </button>
                    </div>
                `);
            });
        };
    </script>

    <style>
        .permission-card {
            transition: all 0.2s ease;
            border: 1px solid rgba(0, 0, 0, 0.05) !important;
        }

        .permission-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1) !important;
            border-color: var(--bs-primary) !important;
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

        .icon-box {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .icon-box i {
            font-size: 1.2rem;
        }

        .bg-purple {
            background-color: #6f42c1 !important;
        }

        .bg-opacity-10 {
            --bs-bg-opacity: 0.1;
        }

        .text-purple {
            color: #6f42c1 !important;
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

        .rounded {
            border-radius: 0.5rem !important;
        }

        /* Pour les longs emails */
        .text-break {
            word-break: break-word;
        }

        /* ===== STYLES POUR LE CHAMP RECHERCHE ÉLARGI ===== */
        #detail_searchPermissions {
            border-radius: 0 0.25rem 0.25rem 0;
        }

        .input-group-text {
            border-radius: 0.25rem 0 0 0.25rem;
        }

        #detail_searchPermissions:focus {
            background-color: white !important;
            border-color: var(--bs-primary);
            box-shadow: none;
        }

        #detail_categoryFilter {
            border-radius: 0.25rem;
        }

        #detail_categoryFilter:focus {
            background-color: white !important;
            border-color: var(--bs-primary);
            box-shadow: none;
        }
    </style>
@endpush