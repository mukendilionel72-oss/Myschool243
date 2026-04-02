{{-- resources/views/components/Roles-Utilisateur-permissions/partials/deleted-roles-table.blade.php --}}
<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead class="bg-light">
            <tr>
                <th>#</th>
                <th>Code</th>
                <th>Nom du rôle</th>
                <th>Description</th>
                <th>Supprimé le</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deletedRoles as $index => $role)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <span class="badge bg-light text-dark">{{ $role->code_role }}</span>
                    </td>
                    <td>
                        <div class="fw-bold">{{ $role->nom_role }}</div>
                    </td>
                    <td>
                        <small class="text-muted">{{ Str::limit($role->description ?? 'Aucune description', 50) }}</small>
                    </td>
                    <td>
                        <span class="badge bg-warning">
                            <i class="feather-calendar me-1"></i>
                            {{ $role->deleted_at ? $role->deleted_at->format('d/m/Y H:i') : 'N/A' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-success restore-role-btn" 
                                data-id="{{ $role->id }}" 
                                data-name="{{ $role->nom_role }}">
                            <i class="feather-refresh-cw me-1"></i>Restaurer
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <i class="feather-archive fs-40 text-muted mb-3 d-block"></i>
                        <p class="text-muted">Aucun rôle supprimé trouvé</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>