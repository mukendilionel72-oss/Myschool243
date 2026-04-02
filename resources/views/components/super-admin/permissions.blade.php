{{-- resources/views/super-admin/permissions/index.blade.php --}}
@extends('base-super-admin')

@section('title', 'Gestion des permissions - Super Admin')

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Gestion des permissions</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item">Super Admin</li>
                    <li class="breadcrumb-item active">Permissions</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <button type="button" class="btn btn-primary" id="btnSeedPermissions">
                        <i class="feather-plus-circle me-2"></i>Créer les permissions
                    </button>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- Statistiques -->
                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-key fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $permissions->total() }}</h2>
                                    <span class="text-muted">Total permissions</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-users fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $admins->total() }}</h2>
                                    <span class="text-muted">Admins école</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                    <i class="feather-shield fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $permissions->where('guard_name', 'web')->count() }}</h2>
                                    <span class="text-muted">Guard Web</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                    <i class="feather-smartphone fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $permissions->where('guard_name', 'api')->count() }}</h2>
                                    <span class="text-muted">Guard API</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Alertes -->
                @if (session('success'))
                    <div class="col-12 mb-4">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    </div>
                @endif
            </div>

            <div class="row">
                <!-- Liste des admins école -->
                <div class="col-md-5 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-users me-2"></i>Admins École
                            </h5>
                            <div class="card-header-action">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="{{ route('dashboard.super-admin.permissions-utilisateurs.index') }}" 
                                           class="dropdown-item">
                                            <i class="feather-refresh-cw me-2"></i>Actualiser
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0" id="admins-list-container">
                            @include('components/super-admin/partials/admins-list', ['admins' => $admins])
                        </div>
                    </div>
                </div>

                <!-- Liste des permissions -->
                <div class="col-md-7 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-key me-2"></i>Liste des permissions
                            </h5>
                            <div class="card-header-action">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="javascript:void(0);" class="dropdown-item" id="btnSeedPermissions">
                                            <i class="feather-plus-circle me-2"></i>Créer les permissions
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a href="{{ route('dashboard.super-admin.permissions-utilisateurs.index') }}"
                                           class="dropdown-item">
                                            <i class="feather-refresh-cw me-2"></i>Actualiser
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0" id="permissions-list-container">
                            @include('components/super-admin/partials/permissions-list', ['permissions' => $permissions])
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>
</main>

<!-- ============ MODAL D'ASSIGNATION AVEC CARTES PAR CATÉGORIE ============ -->
<div class="modal fade" id="assignPermissionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="feather-edit-2 me-2"></i>
                    Assigner des permissions
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="assignModalBody" style="max-height: 70vh; overflow-y: auto;">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement...</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="savePermissionsBtn" disabled>
                    <i class="feather-save me-2"></i>Enregistrer
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ MODAL DE VISUALISATION ============ -->
<div class="modal fade" id="viewPermissionsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="feather-eye me-2"></i>
                    Permissions de l'admin
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="viewModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement...</p>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="assignFromViewBtn" style="display: none;">
                    <i class="feather-edit-2 me-2"></i>Assigner des permissions
                </button>
            </div>
        </div>
    </div>
</div>

<!-- ============ MODAL DE CRÉATION DES PERMISSIONS ============ -->
<div class="modal fade" id="seedModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="feather-plus-circle me-2"></i>
                    Créer les permissions
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <p>Voulez-vous créer toutes les permissions depuis le seeder ?</p>
                <p class="text-muted small">Cette action créera les permissions manquantes sans supprimer les existantes.</p>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="button" class="btn btn-primary" id="confirmSeedBtn">
                    <i class="feather-check-circle me-2"></i>Confirmer
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .permission-badge {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
        border-radius: 20px;
        padding: 6px 12px;
        margin: 4px;
        display: inline-block;
        font-size: 0.8rem;
        transition: all 0.2s;
    }
    
    .permission-badge:hover {
        background-color: #e9ecef;
        transform: translateY(-2px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .module-group {
        border: 1px solid #e9ecef;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        background: white;
    }
    
    .module-group h6 {
        color: #3454d1;
        border-bottom: 2px solid #e9ecef;
        padding-bottom: 12px;
        margin-bottom: 20px;
        font-weight: 600;
    }
    
    /* Styles pour les cartes de permission */
    .permission-card {
        transition: all 0.2s ease;
        border: 1px solid rgba(0,0,0,0.05) !important;
        cursor: pointer;
        height: 100%;
    }
    
    .permission-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
        border-color: #3454d1 !important;
    }
    
    .permission-card .form-check {
        margin-bottom: 0;
    }
    
    .permission-card .form-check-label {
        font-size: 0.75rem;
        font-weight: 500;
        cursor: pointer;
    }
    
    .form-check-input:checked {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    /* Couleurs personnalisées */
    .bg-purple {
        background-color: #6f42c1;
    }
    .bg-pink {
        background-color: #d63384;
    }
    .bg-teal {
        background-color: #20c997;
    }
    .bg-orange {
        background-color: #fd7e14;
    }
    .text-purple {
        color: #6f42c1;
    }
    .text-pink {
        color: #d63384;
    }
    .text-teal {
        color: #20c997;
    }
    .text-orange {
        color: #fd7e14;
    }
    .bg-soft-purple {
        background-color: rgba(111, 66, 193, 0.1);
    }
    .bg-soft-pink {
        background-color: rgba(214, 51, 132, 0.1);
    }
    .bg-soft-teal {
        background-color: rgba(32, 201, 151, 0.1);
    }
    .bg-soft-orange {
        background-color: rgba(253, 126, 20, 0.1);
    }
    
    .pagination {
        margin-bottom: 0;
        gap: 5px;
        justify-content: flex-end;
    }
    
    .page-item .page-link {
        color: #3454d1;
        border-radius: 6px !important;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        padding: 0.4rem 0.7rem;
        font-size: 0.85rem;
    }
    
    .page-item.active .page-link {
        background-color: #3454d1;
        border-color: #3454d1;
        color: white;
    }
    
    /* Grille 5 par ligne */
    @media (min-width: 1200px) {
        .col-permission {
            flex: 0 0 20%;
            max-width: 20%;
        }
    }
    @media (max-width: 1199px) and (min-width: 992px) {
        .col-permission {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }
    @media (max-width: 991px) and (min-width: 768px) {
        .col-permission {
            flex: 0 0 33.333%;
            max-width: 33.333%;
        }
    }
    @media (max-width: 767px) {
        .col-permission {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
    /* Grille 5 par ligne pour les permissions */
.permission-grid {
    display: flex;
    flex-wrap: wrap;
    margin: 0 -8px;
}

.permission-item {
    flex: 0 0 20%;
    max-width: 20%;
    padding: 0 8px;
    margin-bottom: 16px;
}

/* Responsive */
@media (max-width: 1200px) {
    .permission-item {
        flex: 0 0 25%;
        max-width: 25%;
    }
}

@media (max-width: 992px) {
    .permission-item {
        flex: 0 0 33.333%;
        max-width: 33.333%;
    }
}

@media (max-width: 768px) {
    .permission-item {
        flex: 0 0 50%;
        max-width: 50%;
    }
}

@media (max-width: 576px) {
    .permission-item {
        flex: 0 0 100%;
        max-width: 100%;
    }
}

.permission-card {
    transition: all 0.2s ease;
    border: 1px solid #e9ecef !important;
    cursor: pointer;
    height: 100%;
    background: white;
    border-radius: 8px;
}

.permission-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1) !important;
    border-color: #3454d1 !important;
}

.permission-card .form-check {
    margin-bottom: 0;
}

.permission-card .form-check-label {
    font-size: 0.75rem;
    font-weight: 500;
    cursor: pointer;
    line-height: 1.3;
}

.form-check-input:checked {
    background-color: #28a745;
    border-color: #28a745;
}

.module-group {
    border: 1px solid #e9ecef;
    border-radius: 12px;
    margin-bottom: 20px;
    background: white;
    overflow: hidden;
}

.module-group .card-header {
    border-bottom: 1px solid rgba(0,0,0,0.05);
}

.module-group .card-header h6 {
    margin: 0;
    font-weight: 600;
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        let currentUserId = null;

        // Couleurs par module
        const moduleColors = {
            'ADMINISTRATION': 'primary',
            'ÉTABLISSEMENT': 'info',
            'INSCRIPTIONS': 'success',
            'ENSEIGNEMENT': 'warning',
            'FINANCE': 'warning',
            'COMMUNICATION': 'purple',
            'VIE SCOLAIRE': 'pink',
            'ESPACE ÉLÈVE': 'teal',
            'ESPACE PARENT': 'orange',
        };

        // ============ CRÉER LES PERMISSIONS ============
        $('#btnSeedPermissions').on('click', function() {
            $('#seedModal').modal('show');
        });

        $('#confirmSeedBtn').on('click', function() {
            $('#seedModal').modal('hide');
            
            Swal.fire({
                title: 'Création en cours...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '{{ route("dashboard.super-admin.permissions-utilisateurs.seed") }}',
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        text: response.message,
                        timer: 2000
                    }).then(() => {
                        refreshPermissionsList();
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: xhr.responseJSON?.message || 'Une erreur est survenue'
                    });
                }
            });
        });

        // ============ OUVRIR LE MODAL D'ASSIGNATION ============
        $(document).on('click', '.assign-permissions', function() {
            const userId = $(this).data('user-id');
            currentUserId = userId;
            
            $('#assignModalBody').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des permissions...</p>
                </div>
            `);
            
            $('#assignPermissionsModal').modal('show');
            $('#savePermissionsBtn').prop('disabled', true);
            
            $.ajax({
                url: '{{ url("/dashboard/super-admin/permissions/get-assign-data") }}/' + userId,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        displayAssignForm(response);
                        $('#savePermissionsBtn').prop('disabled', false);
                    } else {
                        $('#assignModalBody').html(`
                            <div class="alert alert-danger text-center py-4">
                                <i class="feather-alert-triangle fs-40 mb-3 d-block"></i>
                                <p>${response.message}</p>
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#assignModalBody').html(`
                        <div class="alert alert-danger text-center py-4">
                            <i class="feather-alert-triangle fs-40 mb-3 d-block"></i>
                            <p>Erreur lors du chargement des données</p>
                        </div>
                    `);
                }
            });
        });

function displayAssignForm(data) {
    // Couleurs par module
    const moduleColors = {
        'ADMINISTRATION': 'primary',
        'ÉTABLISSEMENT': 'info',
        'INSCRIPTIONS': 'success',
        'ENSEIGNEMENT': 'warning',
        'FINANCE': 'warning',
        'COMMUNICATION': 'purple',
        'VIE SCOLAIRE': 'pink',
        'ESPACE ÉLÈVE': 'teal',
        'ESPACE PARENT': 'orange',
    };

    let html = `
        <div class="mb-4 p-3 bg-light rounded">
            <div class="d-flex align-items-center">
                <div class="avatar-text avatar-md bg-primary text-white rounded-circle me-3">
                    ${data.user.name.charAt(0)}
                </div>
                <div>
                    <h6 class="mb-1">${escapeHtml(data.user.name)}</h6>
                    <p class="mb-1 text-muted small">
                        <i class="feather-mail me-1"></i>${escapeHtml(data.user.email)}
                    </p>
                    <p class="mb-0 text-muted small">
                        <i class="feather-home me-1"></i>${escapeHtml(data.user.etablissement)}
                    </p>
                </div>
            </div>
            <div class="mt-3">
                <span class="badge bg-primary">Total permissions assignées : ${data.total}</span>
            </div>
        </div>
        <div class="mb-3">
            <button type="button" class="btn btn-sm btn-outline-primary me-2 select-all">
                <i class="feather-check-square me-1"></i>Tout cocher
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary deselect-all">
                <i class="feather-square me-1"></i>Tout décocher
            </button>
        </div>
    `;
    
    // Afficher les permissions par module en cartes (5 par ligne)
    for (const [module, permissions] of Object.entries(data.permissionsByModule)) {
        const color = moduleColors[module] || 'secondary';
        html += `
            <div class="card module-group mb-4">
                <div class="card-header bg-soft-${color} border-bottom-0 py-2">
                    <div class="d-flex align-items-center">
                        <i class="feather-folder me-2 fs-5 text-${color}"></i>
                        <h6 class="mb-0 fw-bold text-${color}">${module}</h6>
                        <span class="badge bg-${color} ms-2">${permissions.length}</span>
                    </div>
                </div>
                <div class="card-body py-3">
                    <div class="row">
        `;
        
        permissions.forEach(perm => {
            html += `
                <div class="col-md-6 col-lg-4 col-xl-2 mb-2">
                    <div class="card permission-card h-100 border-0 shadow-sm">
                        <div class="card-body p-2">
                            <div class="form-check">
                                <input type="checkbox" 
                                       class="form-check-input permission-checkbox" 
                                       value="${perm.id}"
                                       id="perm_${perm.id}"
                                       ${perm.checked ? 'checked' : ''}>
                                <label class="form-check-label small fw-medium" for="perm_${perm.id}" 
                                       style="cursor: pointer; word-break: break-word;">
                                    ${perm.name}
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });
        
        html += `
                    </div>
                </div>
            </div>
        `;
    }
    
    $('#assignModalBody').html(html);
}

        // ============ TOUT COCHER / DÉCOCHER ============
        $(document).on('click', '.select-all', function() {
            $('.permission-checkbox').prop('checked', true);
        });

        $(document).on('click', '.deselect-all', function() {
            $('.permission-checkbox').prop('checked', false);
        });

        // ============ ENREGISTRER LES PERMISSIONS ============
        $('#savePermissionsBtn').on('click', function() {
            const selectedPermissions = [];
            $('.permission-checkbox:checked').each(function() {
                selectedPermissions.push($(this).val());
            });

            Swal.fire({
                title: 'Enregistrement...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            $.ajax({
                url: '{{ url("/dashboard/super-admin/permissions/assign") }}/' + currentUserId,
                method: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    permissions: selectedPermissions
                },
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès !',
                            text: response.message,
                            timer: 2000
                        }).then(() => {
                            $('#assignPermissionsModal').modal('hide');
                            refreshAdminsList();
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: response.message
                        });
                    }
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: xhr.responseJSON?.message || 'Une erreur est survenue'
                    });
                }
            });
        });

        // ============ VOIR LES PERMISSIONS ============
        $(document).on('click', '.view-permissions', function() {
            const userId = $(this).data('user-id');
            const userName = $(this).data('user-name');
            const userEmail = $(this).data('user-email');
            const userEtablissement = $(this).data('user-etablissement');
            
            $('#viewModalBody').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des permissions...</p>
                </div>
            `);
            
            $('#viewPermissionsModal').modal('show');
            $('#assignFromViewBtn').hide();
            
            $.ajax({
                url: '{{ url("/dashboard/super-admin/permissions/user") }}/' + userId,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        let html = `
                            <div class="mb-4 p-3 bg-light rounded">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-md bg-primary text-white rounded-circle me-3">
                                        ${response.user.name.charAt(0)}
                                    </div>
                                    <div>
                                        <h6 class="mb-1">${escapeHtml(response.user.name)}</h6>
                                        <p class="mb-1 text-muted small">
                                            <i class="feather-mail me-1"></i>${escapeHtml(response.user.email)}
                                        </p>
                                        <p class="mb-0 text-muted small">
                                            <i class="feather-home me-1"></i>${escapeHtml(response.user.etablissement)}
                                        </p>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-primary">Total permissions : ${response.count}</span>
                                </div>
                            </div>
                            <div class="permissions-container">
                        `;
                        
                        if (response.permissions.length > 0) {
                            // Grouper les permissions par module
                            const groupedByModule = {};
                            response.permissions.forEach(perm => {
                                const module = perm.module || 'AUTRES';
                                if (!groupedByModule[module]) groupedByModule[module] = [];
                                groupedByModule[module].push(perm);
                            });
                            
                            for (const [module, perms] of Object.entries(groupedByModule)) {
                                const color = moduleColors[module] || 'secondary';
                                html += `
                                    <div class="card mb-3">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="feather-folder me-2 text-${color}"></i>
                                                ${module}
                                                <span class="badge bg-${color} ms-2">${perms.length}</span>
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="row">
                                `;
                                
                                perms.forEach(perm => {
                                    html += `
                                        <div class="col-permission mb-2">
                                            <span class="permission-badge d-block w-100 text-truncate" 
                                                  title="${escapeHtml(perm.name)}">
                                                <i class="feather-check-circle text-success me-1"></i>
                                                ${escapeHtml(perm.name)}
                                            </span>
                                        </div>
                                    `;
                                });
                                
                                html += `
                                            </div>
                                        </div>
                                    </div>
                                `;
                            }
                            
                            $('#assignFromViewBtn').show().data('user-id', userId);
                        } else {
                            html += `
                                <div class="text-center text-muted py-4">
                                    <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                                    <p>Aucune permission assignée à cet utilisateur</p>
                                </div>
                            `;
                            $('#assignFromViewBtn').show().data('user-id', userId);
                        }
                        
                        html += '</div>';
                        $('#viewModalBody').html(html);
                    }
                },
                error: function() {
                    $('#viewModalBody').html(`
                        <div class="alert alert-danger text-center py-4">
                            <i class="feather-alert-triangle fs-40 mb-3 d-block"></i>
                            <p>Erreur lors du chargement des permissions</p>
                        </div>
                    `);
                }
            });
        });

        // ============ ASSIGNER DEPUIS LE MODAL DE VISUALISATION ============
        $('#assignFromViewBtn').on('click', function() {
            const userId = $(this).data('user-id');
            $('#viewPermissionsModal').modal('hide');
            $('.assign-permissions[data-user-id="' + userId + '"]').trigger('click');
        });

        // ============ RAFRAÎCHIR LES LISTES ============
        function refreshAdminsList() {
            $.ajax({
                url: '{{ route("dashboard.super-admin.permissions-utilisateurs.refresh-admins") }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#admins-list-container').html(response.html);
                    }
                }
            });
        }

        function refreshPermissionsList() {
            $.ajax({
                url: '{{ route("dashboard.super-admin.permissions-utilisateurs.refresh-permissions") }}',
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#permissions-list-container').html(response.html);
                    }
                }
            });
        }

        // ============ GESTION DE LA PAGINATION ============
        $(document).on('click', '.admins-pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#admins-list-container').html(response.html);
                    }
                }
            });
        });

        $(document).on('click', '.permissions-pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            
            $.ajax({
                url: url,
                method: 'GET',
                success: function(response) {
                    if (response.success) {
                        $('#permissions-list-container').html(response.html);
                    }
                }
            });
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
    });
</script>
@endpush