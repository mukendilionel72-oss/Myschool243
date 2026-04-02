{{-- resources/views/super-admin/permissions/partials/permissions-list.blade.php --}}
<div class="table-responsive">
    <table class="table table-hover mb-0">
        <thead>
            <tr class="border-b">
                <th scope="col" width="60">ID</th>
                <th scope="col">Permission</th>
                <th scope="col" width="150">Description</th>
                <th scope="col" width="120">Module</th>
                <th scope="col" width="100">Guard</th>
                <th scope="col" width="120">Date création</th>
            </tr>
        </thead>
        <tbody>
            @forelse($permissions as $perm)
                <tr>
                    <td>
                        <span class="badge bg-light text-dark">{{ $perm->id }}</span>
                    </td>
                    <td>
                        <div class="d-flex flex-column">
                            <span class="fw-bold">{{ $perm->name }}</span>
                            @if($perm->description)
                                <small class="text-muted">{{ Str::limit($perm->description, 50) }}</small>
                            @endif
                        </div>
                    </td>
                    <td>
                        @if($perm->description)
                            <span class="text-muted small" data-bs-toggle="tooltip" title="{{ $perm->description }}">
                                {{ Str::limit($perm->description, 30) }}
                            </span>
                        @else
                            <span class="badge bg-soft-secondary text-secondary">Non définie</span>
                        @endif
                    </td>
                    <td>
                        @if($perm->module)
                            <span class="badge bg-soft-primary text-primary">{{ $perm->module }}</span>
                        @else
                            @php
                                $module = strtoupper(explode('-', $perm->name)[0] ?? 'AUTRES');
                            @endphp
                            <span class="badge bg-soft-secondary text-secondary">{{ $module }}</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-soft-{{ $perm->guard_name == 'web' ? 'success' : 'info' }} text-{{ $perm->guard_name == 'web' ? 'success' : 'info' }}">
                            {{ $perm->guard_name }}
                        </span>
                    </td>
                    <td>
                        <span class="fw-normal">{{ $perm->created_at->format('d/m/Y') }}</span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted">
                            <i class="feather-key fs-40 mb-3 d-block"></i>
                            <p class="mb-2 fw-semibold">Aucune permission trouvée</p>
                            <p class="fs-13 mb-3">Aucune permission n'existe dans le système.</p>
                           
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@if($permissions->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-between align-items-center">
            <div class="text-muted small">
                Affichage de {{ $permissions->firstItem() }} à {{ $permissions->lastItem() }} sur {{ $permissions->total() }} permissions
            </div>
            <div class="permissions-pagination">
                {{ $permissions->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
@endif