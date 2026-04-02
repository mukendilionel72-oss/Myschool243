<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead>
            <tr class="border-b">
                <th scope="col" width="50">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="selectAllSuper">
                    </div>
                </th>
                <th scope="col">Utilisateur</th>
                <th scope="col">Contact</th>
                <th scope="col">Statut</th>
                <th scope="col">Dernière connexion</th>
                <th scope="col" class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($superAdmins as $utilisateur)
                @php
                    $nomComplet = $utilisateur->personne->nom_complet ?? $utilisateur->username;
                    $initiales = collect(explode(' ', $nomComplet))
                        ->map(fn($part) => strtoupper(substr($part, 0, 1)))
                        ->take(2)
                        ->join('');
                @endphp
                <tr id="super-row-{{ $utilisateur->id }}" class="user-row" data-id="{{ $utilisateur->id }}">
                    <td>
                        <div class="form-check">
                            <input class="form-check-input super-checkbox" type="checkbox"
                                   value="{{ $utilisateur->id }}"
                                   data-actif="{{ $utilisateur->actif }}">
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-image">
                                @if($utilisateur->photo_url)
                                    <img src="{{ $utilisateur->photo_url }}" alt="{{ $nomComplet }}" class="rounded-circle">
                                @else
                                    <div class="avatar-text avatar-sm bg-soft-danger text-danger rounded-circle">
                                        {{ $initiales }}
                                    </div>
                                @endif
                            </div>
                            <div>
                                <span class="fw-semibold d-block">{{ $nomComplet }}</span>
                                <span class="fs-12 text-muted">{{ $utilisateur->username }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="d-block">{{ $utilisateur->email }}</span>
                        <span class="fs-12 text-muted">{{ $utilisateur->telephone ?? 'Non renseigné' }}</span>
                    </td>
                    <td>
                        @if($utilisateur->actif)
                            <span class="badge bg-soft-success text-success">
                                <i class="feather-check-circle me-1"></i>Actif
                            </span>
                        @else
                            <span class="badge bg-soft-danger text-danger">
                                <i class="feather-x-circle me-1"></i>Inactif
                            </span>
                        @endif
                    </td>
                    <td>
                        @if($utilisateur->derniere_connexion)
                            <span class="d-block">{{ $utilisateur->derniere_connexion->format('d/m/Y') }}</span>
                            <span class="fs-12 text-muted">{{ $utilisateur->derniere_connexion->format('H:i') }}</span>
                        @else
                            <span class="text-muted">Jamais</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="dropdown">
                            <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                <i class="feather-more-vertical"></i>
                            </a>
                            <div class="dropdown-menu dropdown-menu-end">
                                <a href="javascript:void(0);" 
                                   class="dropdown-item view-user-details"
                                   data-id="{{ $utilisateur->id }}">
                                    <i class="feather-eye me-2"></i>Détails
                                </a>
                                <a href="javascript:void(0);" 
                                   class="dropdown-item edit-user"
                                   data-id="{{ $utilisateur->id }}">
                                    <i class="feather-edit me-2"></i>Modifier
                                </a>
                                <a href="javascript:void(0);" 
                                   class="dropdown-item change-password"
                                   data-id="{{ $utilisateur->id }}"
                                   data-nom="{{ $nomComplet }}">
                                    <i class="feather-key me-2"></i>Changer mot de passe
                                </a>
                                <div class="dropdown-divider"></div>
                                @if($utilisateur->actif)
                                    <a href="javascript:void(0);" 
                                       class="dropdown-item text-danger toggle-status"
                                       data-id="{{ $utilisateur->id }}"
                                       data-nom="{{ $nomComplet }}"
                                       data-action="desactiver">
                                        <i class="feather-user-x me-2"></i>Désactiver
                                    </a>
                                @else
                                    <a href="javascript:void(0);" 
                                       class="dropdown-item text-success toggle-status"
                                       data-id="{{ $utilisateur->id }}"
                                       data-nom="{{ $nomComplet }}"
                                       data-action="activer">
                                        <i class="feather-user-check me-2"></i>Activer
                                    </a>
                                @endif
                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                            <i class="feather-shield fs-40 mb-3 d-block"></i>
                            <p class="mb-2 fw-semibold">Aucun super admin trouvé</p>
                            <p class="fs-13 mb-3">Commencez par créer un super admin.</p>
                            <button type="button" class="btn btn-primary btn-sm mt-2" 
                                    data-bs-toggle="modal" data-bs-target="#createSuperAdminModal">
                                <i class="feather-plus me-1"></i>Créer un super admin
                            </button>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@if ($superAdmins->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted">
                Affichage de {{ $superAdmins->firstItem() }} à {{ $superAdmins->lastItem() }} sur {{ $superAdmins->total() }} super admins
            </div>
            <div>
                {{ $superAdmins->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endif