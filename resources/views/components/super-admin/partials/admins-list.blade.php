{{-- resources/views/super-admin/permissions/partials/admins-list.blade.php --}}
<div class="list-group list-group-flush">
    @forelse($admins as $admin)
        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
            <div>
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                        {{ strtoupper(substr($admin->full_name, 0, 2)) }}
                    </div>
                    <div>
                        <strong>{{ $admin->full_name }}</strong>
                        <br>
                        <small class="text-muted">
                            <i class="feather-mail me-1"></i>{{ $admin->email }}
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="feather-home me-1"></i>
                            {{ $admin->personne->etablissement->nom ?? 'N/A' }}
                        </small>
                    </div>
                </div>
            </div>
            <div>
                <button type="button" 
                        class="btn btn-sm btn-outline-primary me-1 assign-permissions"
                        data-user-id="{{ $admin->id }}"
                        data-bs-toggle="tooltip"
                        title="Assigner des permissions">
                    <i class="feather-edit-2"></i>
                </button>
                <button type="button" 
                        class="btn btn-sm btn-outline-info view-permissions"
                        data-user-id="{{ $admin->id }}"
                        data-user-name="{{ $admin->full_name }}"
                        data-user-email="{{ $admin->email }}"
                        data-user-etablissement="{{ $admin->personne->etablissement->nom ?? 'N/A' }}"
                        data-bs-toggle="tooltip"
                        title="Voir les permissions">
                    <i class="feather-eye"></i>
                </button>
            </div>
        </div>
    @empty
        <div class="list-group-item text-center text-muted py-5">
            <i class="feather-users fs-40 mb-3 d-block"></i>
            <p class="mb-2 fw-semibold">Aucun admin école trouvé</p>
        </div>
    @endforelse
</div>

@if($admins->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-center">
            {{ $admins->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endif