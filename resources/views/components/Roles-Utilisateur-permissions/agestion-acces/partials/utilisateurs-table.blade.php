{{-- resources/views/components/Roles-Utilisateur-permissions/agestion-acces/partials/utilisateurs-table.blade.php --}}
<div class="card">
    <div class="card-header">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h5 class="mb-0">
                    <i class="feather-users me-2"></i>Liste des utilisateurs
                </h5>
                <small class="text-muted">Total: {{ $utilisateurs->total() }} utilisateurs</small>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    <!-- Selecteur de nombre d'éléments par page -->
                    <select class="form-select form-select-sm me-2" id="perPageSelect" style="width: auto;">
                        @foreach($perPageOptions as $option)
                            <option value="{{ $option }}" {{ $perPage == $option ? 'selected' : '' }}>
                                {{ $option }} par page
                            </option>
                        @endforeach
                    </select>
                    
                    <div class="search-container" style="width: 250px;">
                        <input type="text" 
                               class="form-control form-control-sm" 
                               id="searchUtilisateurs" 
                               placeholder="Rechercher un utilisateur..."
                               autocomplete="off">
                    </div>
                    <!-- BOUTON RAFRAÎCHIR SUPPRIMÉ - PLUS DE RECHARGEMENT INTEMPESTIF -->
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
                        <th>Utilisateur</th>
                        <th>Contact</th>
                        <th>Rôle</th>
                        <th>Statut</th>
                        <th>Dernière connexion</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody id="utilisateursTableBody">
                    @forelse($utilisateurs as $index => $utilisateur)
                        <tr>
                            <td>
                                <span class="badge bg-light text-dark">{{ $utilisateurs->firstItem() + $index }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <!-- ===== AVATAR AVEC PHOTO SI EXISTE, SINON ICÔNE BARRÉE ===== -->
                                    @if(!empty($utilisateur->photo_url))
                                        <!-- Tentative d'afficher la photo -->
                                        <div class="avatar-image me-2" id="avatar-container-{{ $utilisateur->id }}">
                                            <img src="{{ $utilisateur->photo_url }}" 
                                                 class="rounded-circle" 
                                                 width="40" 
                                                 height="40"
                                                 alt="Avatar"
                                                 style="object-fit: cover;"
                                                 onerror="this.style.display='none'; 
                                                          this.parentElement.innerHTML = '<div class=\'avatar-placeholder bg-light rounded-circle d-flex align-items-center justify-content-center\' style=\'width:40px; height:40px; border:2px solid #f0f0f0;\'><i class=\'feather-user-off text-muted\' style=\'font-size:1.2rem;\'></i></div>';">
                                        </div>
                                    @else
                                        <!-- Pas de photo du tout : icône directement -->
                                        <div class="avatar-placeholder me-2 bg-light rounded-circle d-flex align-items-center justify-content-center" 
                                             style="width:40px; height:40px; border: 2px solid #f0f0f0;">
                                            <i class="feather-user-off text-muted" style="font-size: 1.2rem;"></i>
                                        </div>
                                    @endif
                                    
                                    <div>
                                        <div class="fw-bold">{{ $utilisateur->personne->nom_complet ?? $utilisateur->username }}</div>
                                        <small class="text-muted">
                                            <i class="feather-user me-1"></i>@<span>{{ $utilisateur->username }}</span>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-column">
                                    @if($utilisateur->email)
                                        <span>
                                            <i class="feather-mail me-1 text-muted" style="font-size: 0.7rem;"></i>
                                            {{ $utilisateur->email }}
                                        </span>
                                    @else
                                        <span class="text-muted">
                                            <i class="feather-mail me-1"></i>Non renseigné
                                        </span>
                                    @endif
                                    @if($utilisateur->telephone)
                                        <small class="text-muted">
                                            <i class="feather-phone me-1"></i>
                                            {{ $utilisateur->telephone }}
                                        </small>
                                    @else
                                        <small class="text-muted">
                                            <i class="feather-phone me-1"></i>Non renseigné
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @php
                                    $roleColor = 'primary';
                                    $roleIcon = 'feather-briefcase';
                                    
                                    if ($utilisateur->role) {
                                        switch($utilisateur->role->code_role) {
                                            case 'SUPER_ADMIN':
                                                $roleColor = 'danger';
                                                break;
                                            case 'ADMIN_ECOLE':
                                                $roleColor = 'warning';
                                                break;
                                            case 'DIRECTEUR':
                                                $roleColor = 'info';
                                                break;
                                            case 'ENSEIGNANT':
                                                $roleColor = 'success';
                                                break;
                                            case 'PARENT':
                                                $roleColor = 'purple';
                                                break;
                                            case 'ELEVE':
                                                $roleColor = 'secondary';
                                                break;
                                        }
                                    }
                                @endphp
                                <span class="badge bg-{{ $roleColor }}">
                                    <i class="{{ $roleIcon }} me-1"></i>
                                    {{ $utilisateur->role->nom_role ?? 'Non défini' }}
                                </span>
                            </td>
                            <td>
                                @if($utilisateur->actif)
                                    <span class="badge bg-success">
                                        <i class="feather-check-circle me-1"></i>Actif
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="feather-x-circle me-1"></i>Inactif
                                    </span>
                                @endif
                            </td>
                            <td>
                                @if($utilisateur->derniere_connexion)
                                    <span data-bs-toggle="tooltip" 
                                          title="{{ \Carbon\Carbon::parse($utilisateur->derniere_connexion)->format('d/m/Y H:i:s') }}">
                                        <i class="feather-clock me-1 text-muted"></i>
                                        {{ \Carbon\Carbon::parse($utilisateur->derniere_connexion)->diffForHumans() }}
                                    </span>
                                @else
                                    <span class="text-muted">
                                        <i class="feather-clock me-1"></i>Jamais
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-icon btn-soft-secondary" type="button" 
                                            data-bs-toggle="dropdown" 
                                            aria-expanded="false"
                                            title="Actions">
                                        <i class="feather-more-vertical"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button type="button" class="dropdown-item" 
                                                    onclick="window.showUtilisateurDetails({{ $utilisateur->id }})">
                                                <i class="feather-eye me-2 text-info"></i>
                                                <span>Détails</span>
                                            </button>
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item" 
                                                    onclick="UtilisateurManager.edit({{ $utilisateur->id }})">
                                                <i class="feather-edit-2 me-2 text-primary"></i>
                                                <span>Modifier</span>
                                            </button>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li>
                                            <button type="button" class="dropdown-item text-danger" 
                                                    onclick="UtilisateurManager.delete({{ $utilisateur->id }}, '{{ addslashes($utilisateur->personne->nom_complet ?? $utilisateur->username) }}')">
                                                <i class="feather-trash-2 me-2"></i>
                                                <span>Supprimer</span>
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="feather-users fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucun utilisateur trouvé</p>
                                    <p class="fs-13 mb-3">Commencez par ajouter un utilisateur.</p>
                                    <button type="button" class="btn btn-primary btn-sm" 
                                            onclick="$('#btnAjouter').click()">
                                        <i class="feather-plus-circle me-1"></i>
                                        Ajouter un utilisateur
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <!-- Pied de carte avec pagination -->
    @if($utilisateurs->hasPages())
    <div class="card-footer bg-transparent py-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <small class="text-muted">
                    <i class="feather-list me-1"></i>
                    Affichage de <span class="fw-bold">{{ $utilisateurs->firstItem() ?? 0 }}</span> 
                    à <span class="fw-bold">{{ $utilisateurs->lastItem() ?? 0 }}</span> 
                    sur <span class="fw-bold">{{ $utilisateurs->total() }}</span> utilisateurs
                </small>
            </div>
            <div class="col-md-6">
                <div class="d-flex justify-content-end">
                    {{ $utilisateurs->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    .avatar-image img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .avatar-placeholder {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        transition: all 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
    }
    
    .avatar-placeholder:hover {
        background-color: #e9ecef !important;
        transform: scale(1.05);
    }
    
    .avatar-placeholder:hover i {
        color: #dc3545 !important;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(52, 84, 209, 0.05);
    }
    
    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.35rem 0.65rem;
    }
    
    .dropdown-menu button.dropdown-item {
        width: 100%;
        text-align: left;
        border: none;
        background: none;
        padding: 0.5rem 1rem;
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .dropdown-menu button.dropdown-item:hover {
        background-color: #f8f9fa;
    }
    
    .dropdown-menu button.dropdown-item.text-danger:hover {
        background-color: #dc3545;
        color: white !important;
    }
    
    .dropdown-menu button.dropdown-item.text-danger:hover i {
        color: white !important;
    }
    
    /* Style pour la pagination */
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
        font-size: 0.875rem;
        transition: all 0.2s;
    }
    
    .page-item .page-link:hover {
        background-color: #e9ecef;
        border-color: #3454d1;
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
    
    /* Style pour les icônes dans les badges */
    .badge i {
        font-size: 0.7rem;
        margin-right: 0.25rem;
    }
    
    /* Tooltips personnalisés */
    [data-bs-toggle="tooltip"] {
        cursor: help;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.85rem;
        }
        
        .badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
        }
        
        .avatar-placeholder,
        .avatar-image img {
            width: 32px;
            height: 32px;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialiser les tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Changer le nombre d'éléments par page - UN SEUL RECHARGEMENT CONTRÔLÉ
        $('#perPageSelect').on('change', function() {
            const perPage = $(this).val();
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            url.searchParams.set('tab', 'utilisateurs');
            window.location.href = url.toString(); // Rechargement UNIQUE
        });

        // Recherche en temps réel (filtrage côté client) - SANS RECHARGEMENT
        $('#searchUtilisateurs').on('keyup', function() {
            const searchTerm = $(this).val().toLowerCase().trim();
            let visibleCount = 0;
            
            $('#utilisateursTableBody tr').each(function() {
                const $row = $(this);
                // Ignorer la ligne "aucun résultat"
                if ($row.find('td[colspan]').length) return;
                
                const text = $row.text().toLowerCase();
                
                if (searchTerm === '' || text.indexOf(searchTerm) > -1) {
                    $row.show();
                    visibleCount++;
                } else {
                    $row.hide();
                }
            });

            // Afficher un message si aucun résultat
            const $noResultsRow = $('#utilisateursTableBody tr.no-results-row');
            if (visibleCount === 0 && $('#utilisateursTableBody tr').length > 1) {
                if ($noResultsRow.length === 0) {
                    $('#utilisateursTableBody').append(`
                        <tr class="no-results-row">
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="feather-search fs-40 mb-3 d-block"></i>
                                    <p class="mb-0">Aucun résultat pour "<span class="search-term-display">${searchTerm}</span>"</p>
                                </div>
                            </td>
                        </tr>
                    `);
                } else {
                    $noResultsRow.find('.search-term-display').text(searchTerm);
                }
            } else {
                $noResultsRow.remove();
            }
        });

        // Effacer la recherche avec la touche Echap
        $('#searchUtilisateurs').on('keydown', function(e) {
            if (e.key === 'Escape') {
                $(this).val('').trigger('keyup');
            }
        });

        // Gestionnaire global pour toutes les images en erreur - SANS RECHARGEMENT
        $('img').on('error', function() {
            const $img = $(this);
            const $container = $img.closest('.avatar-image');
            
            if ($container.length) {
                // Remplacer par l'icône - PAS DE RECHARGEMENT
                $container.html(`
                    <div class="avatar-placeholder bg-light rounded-circle d-flex align-items-center justify-content-center" 
                         style="width:40px; height:40px; border:2px solid #f0f0f0;">
                        <i class="feather-user-off text-muted" style="font-size:1.2rem;"></i>
                    </div>
                `);
            }
            
            // Empêcher toute autre action
            return false;
        });

        // ✅ RESTRICTION : Empêcher les rechargements intempestifs
        window.addEventListener('beforeunload', function(e) {
            // Ne pas afficher de confirmation, mais on peut logger
            console.log('Tentative de rechargement détectée');
        });
    });
</script>
@endpush