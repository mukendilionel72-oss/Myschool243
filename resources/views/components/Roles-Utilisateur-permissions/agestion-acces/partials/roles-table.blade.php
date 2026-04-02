{{-- resources/views/components/Roles-Utilisateur-permissions/agestion-acces/partials/roles-table.blade.php --}}
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">Liste des rôles</h5>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <div class="search-container me-2" style="width: 250px;">
                        <input type="text" 
                               class="form-control form-control-sm" 
                               id="searchRoles" 
                               placeholder="Rechercher un rôle...">
                    </div>
                    
                    <!-- ✅ NOUVEAU BOUTON VOIR LES RÔLES SUPPRIMÉS -->
                    <button class="btn btn-sm btn-outline-warning me-2" type="button" id="viewDeletedRolesBtn">
                        <i class="feather-archive me-1"></i>Rôles supprimés
                    </button>
                    
                    <button class="btn btn-sm btn-outline-primary" type="button" data-bs-toggle="dropdown">
                        <i class="feather-filter me-1"></i>Filtrer
                    </button>
                </div>
            </div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th width="50">#</th>
                        <th>Code</th>
                        <th>Nom du rôle</th>
                        <th>Description</th>
                        <th class="text-center">Niveau</th>
                        <th class="text-center">Utilisateurs</th>
                        <th class="text-center">Type</th>
                        <th class="text-center">Statut</th>
                        <th class="text-center">Activation</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="rolesTableBody">
                    @forelse($roles as $index => $role)
                        <tr id="role-row-{{ $role->id }}" class="{{ !$role->actif ? 'text-muted' : '' }}">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $role->code_role }}</span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $role->nom_role }}</div>
                            </td>
                            <td>
                                <small class="text-muted">{{ Str::limit($role->description, 50) }}</small>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-info">{{ $role->niveau_hierarchique }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-primary">{{ $role->utilisateurs_count }}</span>
                            </td>
                            <td class="text-center">
                                @if(!$role->etablissement_id)
                                    <span class="badge bg-warning">Global</span>
                                @else
                                    <span class="badge bg-success">Établissement</span>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($role->actif)
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-secondary">Inactif</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="form-check form-switch d-inline-block">
                                    <input type="checkbox" 
                                           class="form-check-input role-activation-switch" 
                                           id="switch-{{ $role->id }}" 
                                           data-role-id="{{ $role->id }}"
                                           data-role-name="{{ $role->nom_role }}"
                                           {{ $role->actif ? 'checked' : '' }}
                                           style="cursor: pointer;">
                                </div>
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-icon btn-soft-secondary" type="button" 
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="feather-more-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button type="button" class="dropdown-item" 
                                                    onclick="openEditRoleModal({{ $role->id }})">
                                                <i class="feather-edit-2 me-2"></i>Modifier
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item text-danger" 
                                                    onclick="RoleManager.delete({{ $role->id }}, '{{ addslashes($role->nom_role) }}')">
                                                <i class="feather-trash-2 me-2"></i>Supprimer
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-4">
                                <img src="{{ asset('assets/images/no-data.svg') }}" alt="Aucune donnée" width="120">
                                <p class="mt-3 text-muted">Aucun rôle trouvé</p>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                                    <i class="feather-plus me-1"></i>Ajouter un rôle
                                </button>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


@push('scripts')
<script>
    $(document).ready(function() {
        // Recherche dans le tableau
        $('#searchRoles').on('keyup', function() {
            const value = $(this).val().toLowerCase().trim();
            
            if (value === '') {
                $('#rolesTableBody tr').show();
            } else {
                $('#rolesTableBody tr').each(function() {
                    const $row = $(this);
                    const text = $row.text().toLowerCase();
                    
                    if (text.indexOf(value) > -1) {
                        $row.show();
                    } else {
                        $row.hide();
                    }
                });
            }
        });

        // Initialisation des tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // ==========================================
        // GESTION DES SWITCHES D'ACTIVATION
        // ==========================================
        
        // Surveiller les changements sur les switches
        $('.role-activation-switch').on('change', function() {
            const $switch = $(this);
            const roleId = $switch.data('role-id');
            const roleName = $switch.data('role-name');
            const newState = $switch.is(':checked');
            const action = newState ? 'activer' : 'désactiver';
            
            Swal.fire({
                title: `Confirmation`,
                html: `<p>Voulez-vous <strong>${action}</strong> le rôle <strong>${roleName}</strong> ?</p>
                       <div class="alert alert-${newState ? 'success' : 'warning'} mt-3">
                           <i class="feather-${newState ? 'check-circle' : 'alert-triangle'} me-1"></i>
                           <small>Cette action modifiera le statut du rôle.</small>
                       </div>`,
                icon: newState ? 'success' : 'warning',
                showCancelButton: true,
                confirmButtonText: `Oui, ${action}`,
                cancelButtonText: 'Annuler',
                confirmButtonColor: newState ? '#28a745' : '#dc3545',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`/admin/gestion-acces/roles/${roleId}/toggle-status`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: JSON.stringify({ actif: newState })
                    })
                    .then(response => {
                        if (!response.ok) throw new Error(response.statusText);
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(`Request failed: ${error}`);
                    });
                }
            }).then((result) => {
                if (result.isConfirmed && result.value && result.value.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        text: `Le rôle ${roleName} a été ${action} avec succès.`,
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                    
                    const $row = $(`#role-row-${roleId}`);
                    const $badge = $row.find('td:nth-child(8) .badge');
                    
                    if (newState) {
                        $badge.removeClass('bg-secondary').addClass('bg-success').text('Actif');
                        $row.removeClass('text-muted');
                    } else {
                        $badge.removeClass('bg-success').addClass('bg-secondary').text('Inactif');
                        $row.addClass('text-muted');
                    }
                    
                    $switch.prop('checked', newState);
                    
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    $switch.prop('checked', !newState);
                }
            }).catch(error => {
                console.error('Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur est survenue. Veuillez réessayer.'
                });
                $switch.prop('checked', !newState);
            });
        });
        
        // ==========================================
        // BOUTON VOIR LES RÔLES SUPPRIMÉS
        // ==========================================
        $('#viewDeletedRolesBtn').on('click', function() {
            // Ouvrir le modal
            $('#deletedRolesModal').modal('show');
            
            // Réinitialiser le contenu avec loader
            $('#deletedRolesContent').html(`
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-3 text-muted">Chargement des rôles supprimés...</p>
                </div>
            `);
            
            // Charger les rôles supprimés via AJAX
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
        });
    });

    // ==========================================
    // FONCTIONS GLOBALES
    // ==========================================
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

    window.RoleManager = {
        delete: function(id, name) {
            Swal.fire({
                title: 'Confirmer la suppression',
                html: `<p>Supprimer le rôle <strong>${name}</strong> ?</p>
                       <div class="alert alert-warning mt-3">
                           <i class="feather-alert-triangle me-1"></i>
                           <small>Cette action est réversible (soft delete).</small>
                       </div>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`/admin/gestion-acces/roles/${id}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => {
                        if (!response.ok) throw new Error('Erreur lors de la suppression');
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
                        text: result.value.message || `Le rôle ${name} a été supprimé.`,
                        timer: 2000,
                        showConfirmButton: false,
                        timerProgressBar: true
                    }).then(() => refreshRolesTable());
                }
            });
        }
    };
</script>
@endpush