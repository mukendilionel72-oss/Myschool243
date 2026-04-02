<!-- [ Tableau des semestres ] start -->
<div class="col-xxl-12">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-calendar me-2"></i>
                Liste des semestres
            </h5>
            <div class="card-header-action">
                <div class="card-header-btn">
                    <!-- BOUTON AJOUTER -->
                    <div data-bs-toggle="tooltip" title="Nouveau semestre">
                        <button type="button" class="avatar-text avatar-xs bg-success" data-bs-toggle="modal" data-bs-target="#createSemestreModal">
                            <i class="feather-plus"></i>
                        </button>
                    </div>
                 
                </div>
                <div class="dropdown">
                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                        <i class="feather-more-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#createSemestreModal">
                            <i class="feather-plus me-2"></i>Nouveau semestre
                        </button>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.semestres.index') }}" class="dropdown-item text-warning">
                            <i class="feather-refresh-cw me-2"></i>Actualiser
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
                            <th scope="col" width="50">#</th>
                            <th scope="col">
                                <a href="{{ route('admin.semestres.index', array_merge(request()->query(), ['sort_by' => 'id', 'sort_dir' => $sortBy == 'id' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-dark d-flex align-items-center">
                                    ID
                                    @if ($sortBy == 'id')
                                        <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @else
                                        <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th scope="col">
                                <a href="{{ route('admin.semestres.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-dark d-flex align-items-center">
                                    Semestre
                                    @if ($sortBy == 'nom')
                                        <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @else
                                        <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th scope="col">Numéro</th>
                            <th scope="col">Libellé court</th>
                            <th scope="col">Périodes</th>
                            <th scope="col">Total périodes</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($semestres as $semestre)
                            <tr id="semestre-row-{{ $semestre->id }}">
                                <td>
                                    <span class="badge bg-primary">{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $semestre->id }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $semestre->nom }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-info">{{ $semestre->numero }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-secondary">{{ $semestre->libelle_court }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-soft-info text-info" 
                                          data-bs-toggle="tooltip" 
                                          title="{{ implode(', ', $semestre->periodes_list) }}">
                                        {{ implode(', ', $semestre->periodes_list) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $semestre->total_periodes }}</span>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <!-- Détails -->
                                            <button type="button" class="dropdown-item" onclick="showSemestreDetails({{ $semestre->id }})">
                                                <i class="feather-eye me-2"></i>Détails
                                            </button>

                                            <!-- Modifier -->
                                            <button type="button" class="dropdown-item" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editSemestreModal"
                                                    data-id="{{ $semestre->id }}"
                                                    data-nom="{{ $semestre->nom }}">
                                                <i class="feather-edit me-2"></i>Modifier
                                            </button>

                                            <div class="dropdown-divider"></div>

                                            <!-- Supprimer - CORRECTION : on ne vérifie que les périodes -->
                                            @if($semestre->periodesScolaires()->count() == 0)
                                                <button type="button" class="dropdown-item text-danger" 
                                                        onclick="deleteSemestre({{ $semestre->id }}, '{{ $semestre->nom }}')">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer
                                                </button>
                                            @else
                                                <span class="dropdown-item text-muted" data-bs-toggle="tooltip" title="Ce semestre est lié à des périodes">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer (indisponible)
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                        <p class="mb-2 fw-semibold">Aucun semestre trouvé</p>
                                        <p class="fs-13 mb-3">Aucun semestre ne correspond à vos critères.</p>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button type="button" class="btn btn-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#createSemestreModal">
                                                <i class="feather-plus me-1"></i>Nouveau semestre
                                            </button>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($semestres->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Affichage de {{ $semestres->firstItem() }} à {{ $semestres->lastItem() }}
                        sur {{ $semestres->total() }} semestres
                    </div>
                    <div>
                        {{ $semestres->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- [ Tableau des semestres ] end -->