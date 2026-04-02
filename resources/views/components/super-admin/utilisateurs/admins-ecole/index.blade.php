@extends('base-super-admin')

@section('title')
    Gestion des administrateurs d'école - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des administrateurs d'école</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Administrateurs d'école</li>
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
                                        <h2 class="fw-bold mb-0" id="totalAdmins">0</h2>
                                        <span class="text-muted">Total administrateurs</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success" id="newAdminsThisMonth">
                                        <i class="feather-trending-up me-1"></i>0 ce mois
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
                                        <h2 class="fw-bold mb-0" id="actifCount">0</h2>
                                        <span class="text-muted">Actifs</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" id="actifProgress" style="width: 0%"></div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block" id="actifPercentage">0% du total</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-user-x fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0" id="inactifCount">0</h2>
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

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-building fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0" id="etablissementsCount">0</h2>
                                        <span class="text-muted">Établissements</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-home me-1"></i>
                                        Avec administrateurs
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
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning" id="refreshPageBtn">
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
                                            <label class="form-label fw-semibold">Rechercher un administrateur</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Nom, email, username, établissement..."
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Filtre établissement -->
                                    <div class="col-lg-4">
                                        <label class="form-label fw-semibold">Établissement</label>
                                        <select id="etablissementFilter" class="form-select">
                                            <option value="">Tous les établissements</option>
                                            @foreach($etablissements ?? [] as $etab)
                                                <option value="{{ $etab->id }}">{{ $etab->nom }} ({{ $etab->sigle ?? 'N/A' }})</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <!-- Filtre statut -->
                                    <div class="col-lg-3">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select id="statutFilter" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="1">Actif</option>
                                            <option value="0">Inactif</option>
                                        </select>
                                    </div>

                                    <!-- Boutons actions -->
                                    <div class="col-lg-12">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <button id="resetFilters" class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                <div id="activeFiltersContainer" class="mt-3 pt-3 border-top" style="display: none;">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="fw-semibold me-2">Filtres actifs:</span>
                                        <div id="activeFiltersList"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des administrateurs ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-home me-2"></i>
                                    Liste des administrateurs d'école
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="javascript:void(0);" id="refreshPageBtn" class="dropdown-item">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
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
                                                <th scope="col">Administrateur</th>
                                                <th scope="col">Username</th>
                                                <th scope="col">Email / Téléphone</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col">Dernière connexion</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="adminsTableBody">
                                            <tr>
                                                <td colspan="8" class="text-center py-5">
                                                    <div class="spinner-border text-primary" role="status">
                                                        <span class="visually-hidden">Chargement...</span>
                                                    </div>
                                                    <p class="mt-2 text-muted">Chargement des administrateurs...</p>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-footer" id="paginationContainer" style="display: none;">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted" id="paginationInfo"></div>
                                    <div id="paginationLinks"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Tableau des administrateurs ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/container/Footer-page')
            <!-- [ Footer ] end -->
        </div>
    </main>

    <!-- ============ MODAL DE VISUALISATION ============ -->
    <div class="modal fade" id="viewAdminModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 700px;">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h5 class="modal-title fs-6">
                        <i class="feather-user me-2"></i>
                        Détails de l'administrateur
                    </h5>
                    <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-3" id="viewAdminContent">
                    <!-- Contenu chargé dynamiquement -->
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE CONFIRMATION ============ -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" id="confirmationModalHeader">
                    <h5 class="modal-title" id="confirmationModalTitle">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmationModalBody">
                    <p>Êtes-vous sûr de vouloir effectuer cette action ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmationModalConfirm">Confirmer</button>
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
        .fs-12, .fs-24, .fs-40 { font-size: 12px; }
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
            z-index: 1050 !important;
            overflow: auto !important;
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

            let allAdmins = [];
            let currentFilters = {
                search: '',
                etablissement_id: '',
                actif: ''
            };

            // ============ CHARGEMENT DES DONNÉES ============
            function loadAdmins() {
                $('#adminsTableBody').html(`
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <div class="spinner-border text-primary" role="status">
                                <span class="visually-hidden">Chargement...</span>
                            </div>
                            <p class="mt-2 text-muted">Chargement des administrateurs...</p>
                        </td>
                    </tr>
                `);

                $.ajax({
                    url: '{{ route("dashboard.super-admin.admins-ecole.get-all") }}',
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            allAdmins = response.data;
                            applyFilters();
                            updateStats();
                        } else {
                            $('#adminsTableBody').html(`
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-danger">
                                        <i class="feather-alert-triangle fs-40 mb-3 d-block"></i>
                                        <p>Erreur: ${response.message}</p>
                                    </td>
                                </tr>
                            `);
                        }
                    },
                    error: function(xhr) {
                        console.error('Erreur:', xhr);
                        $('#adminsTableBody').html(`
                            <tr>
                                <td colspan="8" class="text-center py-5 text-danger">
                                    <i class="feather-alert-triangle fs-40 mb-3 d-block"></i>
                                    <p>Erreur lors du chargement des données</p>
                                </td>
                            </tr>
                        `);
                    }
                });
            }

            // ============ APPLICATION DES FILTRES ============
            function applyFilters() {
                let filteredAdmins = [...allAdmins];

                // Filtre recherche
                if (currentFilters.search) {
                    const searchTerm = currentFilters.search.toLowerCase();
                    filteredAdmins = filteredAdmins.filter(admin => 
                        admin.nom.toLowerCase().includes(searchTerm) ||
                        admin.username.toLowerCase().includes(searchTerm) ||
                        admin.email.toLowerCase().includes(searchTerm) ||
                        (admin.etablissement && admin.etablissement.toLowerCase().includes(searchTerm))
                    );
                }

                // Filtre établissement
                if (currentFilters.etablissement_id) {
                    filteredAdmins = filteredAdmins.filter(admin => 
                        admin.etablissement_id == currentFilters.etablissement_id
                    );
                }

                // Filtre statut
                if (currentFilters.actif !== '') {
                    const isActif = currentFilters.actif === '1';
                    filteredAdmins = filteredAdmins.filter(admin => 
                        admin.actif == isActif
                    );
                }

                renderTable(filteredAdmins);
                updateActiveFiltersDisplay();
            }

            // ============ AFFICHAGE DU TABLEAU ============
            function renderTable(admins) {
                if (admins.length === 0) {
                    $('#adminsTableBody').html(`
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="feather-users fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucun administrateur trouvé</p>
                                    <p class="fs-13">Aucun administrateur ne correspond à vos critères de recherche.</p>
                                </div>
                            </td>
                        </tr>
                    `);
                    $('#paginationContainer').hide();
                    return;
                }

                let html = '';
                admins.forEach(admin => {
                    const statusBadge = admin.actif 
                        ? '<span class="badge bg-success">Actif</span>'
                        : '<span class="badge bg-danger">Inactif</span>';
                    
                    const initials = admin.nom.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
                    
                    html += `
                        <tr id="admin-row-${admin.id}">
                            <td>
                                <div class="form-check">
                                    <input class="form-check-input admin-checkbox" type="checkbox"
                                        value="${admin.id}" data-actif="${admin.actif}">
                                </div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                        ${initials}
                                    </div>
                                    <div>
                                        <span class="d-block fw-medium">${escapeHtml(admin.nom)}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="fw-medium">${escapeHtml(admin.username)}</span>
                            </td>
                            <td>
                                <div><i class="feather-mail me-1 text-muted"></i> ${escapeHtml(admin.email)}</div>
                                <small class="text-muted"><i class="feather-phone me-1"></i> ${escapeHtml(admin.telephone || 'N/A')}</small>
                            </td>
                            <td>
                                <span class="badge bg-soft-info text-info">
                                    <i class="feather-building me-1"></i>${escapeHtml(admin.etablissement)}
                                </span>
                            </td>
                            <td>${statusBadge}</td>
                            <td>
                                <small class="text-muted">${admin.last_login || 'Jamais'}</small>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item view-admin"
                                           data-id="${admin.id}"
                                           data-nom="${escapeHtml(admin.nom)}"
                                           data-username="${escapeHtml(admin.username)}"
                                           data-email="${escapeHtml(admin.email)}"
                                           data-telephone="${escapeHtml(admin.telephone || 'N/A')}"
                                           data-etablissement="${escapeHtml(admin.etablissement)}"
                                           data-etablissement-id="${admin.etablissement_id}"
                                           data-actif="${admin.actif}"
                                           data-created-at="${admin.created_at}"
                                           data-last-login="${admin.last_login || 'Jamais'}">
                                            <i class="feather-eye me-2"></i>Détails
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        ${admin.actif 
                                            ? `<a href="javascript:void(0);" class="dropdown-item text-danger toggle-status"
                                                  data-id="${admin.id}"
                                                  data-nom="${escapeHtml(admin.nom)}"
                                                  data-action="desactiver">
                                                  <i class="feather-user-x me-2"></i>Désactiver
                                               </a>`
                                            : `<a href="javascript:void(0);" class="dropdown-item text-success toggle-status"
                                                  data-id="${admin.id}"
                                                  data-nom="${escapeHtml(admin.nom)}"
                                                  data-action="activer">
                                                  <i class="feather-user-check me-2"></i>Activer
                                               </a>`
                                        }
                                    </div>
                                </div>
                            </td>
                        </tr>
                    `;
                });

                $('#adminsTableBody').html(html);
                $('#paginationContainer').hide();
            }

            // ============ MISE À JOUR DES STATISTIQUES ============
            function updateStats() {
                const total = allAdmins.length;
                const actifs = allAdmins.filter(a => a.actif).length;
                const inactifs = total - actifs;
                const etablissements = [...new Set(allAdmins.map(a => a.etablissement_id))].length;
                
                // Compter les nouveaux du mois
                const currentMonth = new Date().getMonth();
                const currentYear = new Date().getFullYear();
                const nouveauxMois = allAdmins.filter(a => {
                    if (!a.created_at) return false;
                    const [day, month, year] = a.created_at.split('/');
                    return parseInt(month) - 1 === currentMonth && parseInt(year) === currentYear;
                }).length;
                
                const pourcentageActifs = total > 0 ? (actifs / total) * 100 : 0;
                
                $('#totalAdmins').text(total);
                $('#actifCount').text(actifs);
                $('#inactifCount').text(inactifs);
                $('#etablissementsCount').text(etablissements);
                $('#newAdminsThisMonth').html(`<i class="feather-trending-up me-1"></i>${nouveauxMois} ce mois`);
                $('#actifProgress').css('width', pourcentageActifs + '%');
                $('#actifPercentage').text(pourcentageActifs.toFixed(1) + '% du total');
            }

            // ============ AFFICHAGE DES FILTRES ACTIFS ============
            function updateActiveFiltersDisplay() {
                const hasFilters = currentFilters.search || currentFilters.etablissement_id || currentFilters.actif;
                
                if (!hasFilters) {
                    $('#activeFiltersContainer').hide();
                    return;
                }
                
                $('#activeFiltersContainer').show();
                let filtersHtml = '';
                
                if (currentFilters.search) {
                    filtersHtml += `
                        <span class="badge bg-soft-primary text-primary p-2">
                            <i class="feather-search me-1"></i>
                            Recherche: "${escapeHtml(currentFilters.search)}"
                            <a href="javascript:void(0);" class="ms-2 text-primary remove-filter" data-filter="search">
                                <i class="feather-x"></i>
                            </a>
                        </span>
                    `;
                }
                
                if (currentFilters.etablissement_id) {
                    const etabName = $('#etablissementFilter option:selected').text();
                    filtersHtml += `
                        <span class="badge bg-soft-info text-info p-2">
                            <i class="feather-building me-1"></i>
                            Établissement: ${escapeHtml(etabName)}
                            <a href="javascript:void(0);" class="ms-2 text-info remove-filter" data-filter="etablissement_id">
                                <i class="feather-x"></i>
                            </a>
                        </span>
                    `;
                }
                
                if (currentFilters.actif) {
                    const statutText = currentFilters.actif === '1' ? 'Actif' : 'Inactif';
                    filtersHtml += `
                        <span class="badge bg-soft-warning text-warning p-2">
                            <i class="feather-user-check me-1"></i>
                            Statut: ${statutText}
                            <a href="javascript:void(0);" class="ms-2 text-warning remove-filter" data-filter="actif">
                                <i class="feather-x"></i>
                            </a>
                        </span>
                    `;
                }
                
                $('#activeFiltersList').html(filtersHtml);
            }

            // ============ GESTION DES FILTRES ============
            $('#applyFilters').on('click', function() {
                currentFilters = {
                    search: $('#searchInput').val().trim(),
                    etablissement_id: $('#etablissementFilter').val(),
                    actif: $('#statutFilter').val()
                };
                applyFilters();
            });

            $('#resetFilters').on('click', function() {
                $('#searchInput').val('');
                $('#etablissementFilter').val('');
                $('#statutFilter').val('');
                currentFilters = { search: '', etablissement_id: '', actif: '' };
                applyFilters();
            });

            $('#refreshPageBtn').on('click', function() {
                loadAdmins();
            });

            $(document).on('click', '.remove-filter', function() {
                const filter = $(this).data('filter');
                if (filter === 'search') {
                    $('#searchInput').val('');
                    currentFilters.search = '';
                } else if (filter === 'etablissement_id') {
                    $('#etablissementFilter').val('');
                    currentFilters.etablissement_id = '';
                } else if (filter === 'actif') {
                    $('#statutFilter').val('');
                    currentFilters.actif = '';
                }
                applyFilters();
            });

            // ============ MODAL DÉTAILS ============
            $(document).on('click', '.view-admin', function() {
                const data = {
                    id: $(this).data('id'),
                    nom: $(this).data('nom'),
                    username: $(this).data('username'),
                    email: $(this).data('email'),
                    telephone: $(this).data('telephone'),
                    etablissement: $(this).data('etablissement'),
                    actif: $(this).data('actif'),
                    created_at: $(this).data('created-at'),
                    last_login: $(this).data('last-login')
                };
                
                const statusBadge = data.actif 
                    ? '<span class="badge bg-success">Actif</span>'
                    : '<span class="badge bg-danger">Inactif</span>';
                
                const initials = data.nom.split(' ').map(n => n[0]).join('').toUpperCase().slice(0, 2);
                
                const html = `
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex align-items-center gap-3 p-3 bg-light rounded">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle" style="width: 80px; height: 80px; font-size: 32px;">
                                    ${initials}
                                </div>
                                <div>
                                    <h5 class="mb-1">${escapeHtml(data.nom)}</h5>
                                    <span class="badge bg-primary">Administrateur d'école</span>
                                    ${statusBadge}
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="mb-3 fw-semibold"><i class="feather-info me-2"></i>Informations</h6>
                                <table style="width: 100%; font-size: 0.9rem;">
                                    <tr><td class="text-muted py-1" style="width: 40%;">Username:</td><td class="py-1 fw-medium">${escapeHtml(data.username)}</td></tr>
                                    <tr><td class="text-muted py-1">Email:</td><td class="py-1 fw-medium">${escapeHtml(data.email)}</td></tr>
                                    <tr><td class="text-muted py-1">Téléphone:</td><td class="py-1 fw-medium">${escapeHtml(data.telephone)}</td></tr>
                                    <tr><td class="text-muted py-1">Établissement:</td><td class="py-1 fw-medium">${escapeHtml(data.etablissement)}</td></tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3">
                                <h6 class="mb-3 fw-semibold"><i class="feather-clock me-2"></i>Connexion</h6>
                                <table style="width: 100%; font-size: 0.9rem;">
                                    <tr><td class="text-muted py-1" style="width: 40%;">Date création:</td><td class="py-1 fw-medium">${data.created_at || 'N/A'}</td></tr>
                                    <tr><td class="text-muted py-1">Dernière connexion:</td><td class="py-1 fw-medium">${data.last_login}</td></tr>
                                </table>
                            </div>
                        </div>
                    </div>
                `;
                
                $('#viewAdminContent').html(html);
                $('#viewAdminModal').modal('show');
            });

            // ============ ACTIONS INDIVIDUELLES ============
            $(document).on('click', '.toggle-status', function(e) {
                e.preventDefault();
                
                const id = $(this).data('id');
                const nom = $(this).data('nom');
                const action = $(this).data('action');
                
                const title = action === 'activer' ? 'Activer' : 'Désactiver';
                const message = action === 'activer' 
                    ? `Êtes-vous sûr de vouloir activer <strong>${escapeHtml(nom)}</strong> ?`
                    : `Êtes-vous sûr de vouloir désactiver <strong>${escapeHtml(nom)}</strong> ?`;
                const icon = action === 'activer' ? 'question' : 'warning';
                const confirmColor = action === 'activer' ? '#28a745' : '#dc3545';
                
                Swal.fire({
                    title: `Confirmer ${title}`,
                    html: message,
                    icon: icon,
                    showCancelButton: true,
                    confirmButtonText: `Oui, ${action}`,
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: confirmColor
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = action === 'activer' 
                            ? '{{ route("dashboard.super-admin.utilisateurs.activer-ajax", ":id") }}'.replace(':id', id)
                            : '{{ route("dashboard.super-admin.utilisateurs.desactiver-ajax", ":id") }}'.replace(':id', id);
                        
                        Swal.fire({ title: 'Traitement...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: { _token: '{{ csrf_token() }}', _method: 'PUT' },
                            success: function(response) {
                                Swal.close();
                                if (response.success) {
                                    Swal.fire({ icon: 'success', title: 'Succès', text: response.message, timer: 2000, showConfirmButton: false });
                                    loadAdmins();
                                }
                            },
                            error: function(xhr) {
                                Swal.close();
                                let message = 'Une erreur est survenue';
                                if (xhr.responseJSON && xhr.responseJSON.message) message = xhr.responseJSON.message;
                                Swal.fire({ icon: 'error', title: 'Erreur', text: message });
                            }
                        });
                    }
                });
            });

            // ============ SÉLECTION DE MASSE ============
            let massActionsFab = null;
            
            function updateMassActions() {
                const checkedCheckboxes = $('.admin-checkbox:checked');
                const count = checkedCheckboxes.length;
                
                if (count > 0) {
                    let actifs = 0;
                    let inactifs = 0;
                    
                    checkedCheckboxes.each(function() {
                        if ($(this).data('actif')) actifs++; else inactifs++;
                    });
                    
                    if (!massActionsFab) {
                        massActionsFab = $(`
                            <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
                                <div class="card shadow-lg border-0" style="border-radius: 16px; background: white; min-width: 380px;">
                                    <div class="card-body p-3">
                                        <div class="d-flex align-items-center justify-content-between mb-3">
                                            <div><span class="fw-bold fs-6" id="selectedCountBadge">0 admin(s) sélectionné(s)</span></div>
                                            <button type="button" class="btn-close" id="closeMassActionsFab"></button>
                                        </div>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <button type="button" id="massActivateBtn" class="btn btn-success flex-fill" style="display: none;">
                                                <i class="feather-user-check me-2"></i>Activer (<span id="activateCount">0</span>)
                                            </button>
                                            <button type="button" id="massDeactivateBtn" class="btn btn-danger flex-fill" style="display: none;">
                                                <i class="feather-user-x me-2"></i>Désactiver (<span id="deactivateCount">0</span>)
                                            </button>
                                            <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                                                <i class="feather-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `);
                        $('body').append(massActionsFab);
                        
                        $('#closeMassActionsFab').on('click', function() { massActionsFab.hide(); });
                        $('#clearSelectionBtn').on('click', function() {
                            $('.admin-checkbox').prop('checked', false);
                            $('#selectAll').prop('checked', false);
                            updateMassActions();
                        });
                        
                        $('#massActivateBtn').on('click', function() { executeMassAction('activer'); });
                        $('#massDeactivateBtn').on('click', function() { executeMassAction('desactiver'); });
                    }
                    
                    const selectedCountBadge = $('#selectedCountBadge');
                    const massActivateBtn = $('#massActivateBtn');
                    const massDeactivateBtn = $('#massDeactivateBtn');
                    const activateCount = $('#activateCount');
                    const deactivateCount = $('#deactivateCount');
                    
                    selectedCountBadge.text(`${count} admin(s) sélectionné(s)`);
                    massActivateBtn.hide();
                    massDeactivateBtn.hide();
                    
                    if (inactifs === count && count > 0) {
                        massActivateBtn.show();
                        activateCount.text(count);
                    }
                    if (actifs === count && count > 0) {
                        massDeactivateBtn.show();
                        deactivateCount.text(count);
                    }
                    
                    massActionsFab.show();
                    $('tr').removeClass('table-active');
                    checkedCheckboxes.each(function() { $(this).closest('tr').addClass('table-active'); });
                } else {
                    if (massActionsFab) massActionsFab.hide();
                }
            }
            
            function executeMassAction(action) {
                const checkedCheckboxes = $('.admin-checkbox:checked');
                const selectedIds = [];
                checkedCheckboxes.each(function() { selectedIds.push($(this).val()); });
                
                const actionText = action === 'activer' ? 'activer' : 'désactiver';
                Swal.fire({
                    title: `Confirmer ${action === 'activer' ? 'l\'activation' : 'la désactivation'} multiple`,
                    html: `<p>Êtes-vous sûr de vouloir ${actionText} <strong>${selectedIds.length}</strong> administrateur(s) ?</p>`,
                    icon: action === 'activer' ? 'question' : 'warning',
                    showCancelButton: true,
                    confirmButtonText: `Oui, ${actionText}`,
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: action === 'activer' ? '#28a745' : '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        const url = action === 'activer' 
                            ? '{{ route("dashboard.super-admin.utilisateurs.mass-activate") }}'
                            : '{{ route("dashboard.super-admin.utilisateurs.mass-deactivate") }}';
                        
                        Swal.fire({ title: 'Traitement...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        
                        $.ajax({
                            url: url,
                            method: 'POST',
                            data: { _token: '{{ csrf_token() }}', user_ids: selectedIds.join(',') },
                            success: function(response) {
                                Swal.close();
                                Swal.fire({ icon: 'success', title: 'Succès', text: response.message || 'Opération réussie', timer: 2000, showConfirmButton: false });
                                loadAdmins();
                            },
                            error: function(xhr) {
                                Swal.close();
                                Swal.fire({ icon: 'error', title: 'Erreur', text: 'Une erreur est survenue' });
                            }
                        });
                    }
                });
            }
            
            $('#selectAll').on('change', function() {
                $('.admin-checkbox').prop('checked', $(this).prop('checked'));
                updateMassActions();
            });
            
            $(document).on('change', '.admin-checkbox', function() {
                const allChecked = $('.admin-checkbox:checked').length === $('.admin-checkbox').length;
                $('#selectAll').prop('checked', allChecked);
                updateMassActions();
            });
            
            // ============ ESCAPE HTML ============
            function escapeHtml(str) {
                if (!str) return '';
                return str
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#39;');
            }
            
            // ============ CHARGEMENT INITIAL ============
            loadAdmins();
        });
    </script>
@endpush