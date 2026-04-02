<!-- [ Tableau des trimestres ] start -->
<div class="col-xxl-12">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-layers me-2"></i>
                Liste des trimestres
            </h5>
            <div class="card-header-action">
                <div class="card-header-btn">
                    <!-- BOUTON AJOUTER -->
                    <div data-bs-toggle="tooltip" title="Nouveau trimestre">
                        <button type="button" class="avatar-text avatar-xs bg-success" data-bs-toggle="modal" data-bs-target="#createTrimestreModal">
                            <i class="feather-plus"></i>
                        </button>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                        <i class="feather-more-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <button type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#createTrimestreModal">
                            <i class="feather-plus me-2"></i>Nouveau trimestre
                        </button>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.trimestres.index') }}" class="dropdown-item text-warning">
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
                                <a href="{{ route('admin.trimestres.index', array_merge(request()->query(), ['sort_by' => 'nom', 'sort_dir' => $sortBy == 'nom' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                    class="text-decoration-none text-dark d-flex align-items-center">
                                    Trimestre
                                    @if ($sortBy == 'nom')
                                        <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                    @else
                                        <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                    @endif
                                </a>
                            </th>
                            <th scope="col">Année scolaire</th>
                            <th scope="col">Numéro</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Périodes</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($trimestres as $trimestre)
                            @php
                                $statsPeriode = $trimestre->getUtilisationStats();
                            @endphp
                            <tr id="trimestre-row-{{ $trimestre->id }}">
                                <td>
                                    <span class="badge bg-primary">{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $trimestre->nom }}</span>
                                </td>
                                <td>
                                    {{ $trimestre->anneeScolaire->annee ?? 'N/A' }}
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $trimestre->numero }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-soft-{{ $trimestre->statut_color }} text-{{ $trimestre->statut_color }}">
                                        <i class="{{ $trimestre->statut_icon }} me-1"></i>
                                        {{ $trimestre->statut_libelle }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-soft-info text-info" 
                                          data-bs-toggle="tooltip" 
                                          title="Enseignement: {{ $statsPeriode['periodes_enseignement'] }}, Examens: {{ $statsPeriode['periodes_examen'] }}">
                                        {{ $statsPeriode['total_periodes'] }} périodes
                                    </span>
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <!-- Détails -->
                                            <button type="button" class="dropdown-item" onclick="showTrimestreDetails({{ $trimestre->id }})">
                                                <i class="feather-eye me-2"></i>Détails
                                            </button>

                                            <!-- Modifier -->
                                            <button type="button" class="dropdown-item" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editTrimestreModal"
                                                    data-id="{{ $trimestre->id }}"
                                                    data-annee-scolaire-id="{{ $trimestre->annee_scolaire_id }}"
                                                    data-nom="{{ $trimestre->nom }}"
                                                    data-statut="{{ $trimestre->statut }}">
                                                <i class="feather-edit me-2"></i>Modifier
                                            </button>

                                            <div class="dropdown-divider"></div>

                                            <!-- Activation manuelle -->
                                            @if($trimestre->statut === 'planifie')
                                                <button type="button" class="dropdown-item text-success" 
                                                        onclick="activerTrimestre({{ $trimestre->id }}, '{{ $trimestre->nom }}')">
                                                    <i class="feather-play-circle me-2"></i>Activer
                                                </button>
                                            @endif

                                            <div class="dropdown-divider"></div>

                                            <!-- Supprimer -->
                                            @if($trimestre->periodesScolaires()->count() == 0)
                                                <button type="button" class="dropdown-item text-danger" 
                                                        onclick="deleteTrimestre({{ $trimestre->id }}, '{{ $trimestre->nom }}')">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer
                                                </button>
                                            @else
                                                <span class="dropdown-item text-muted" data-bs-toggle="tooltip" title="Ce trimestre est lié à des périodes">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer (indisponible)
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather-layers fs-40 mb-3 d-block"></i>
                                        <p class="mb-2 fw-semibold">Aucun trimestre trouvé</p>
                                        <p class="fs-13 mb-3">Aucun trimestre ne correspond à vos critères.</p>
                                        <div class="d-flex justify-content-center gap-2">
                                            <button type="button" class="btn btn-success btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#createTrimestreModal">
                                                <i class="feather-plus me-1"></i>Nouveau trimestre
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
        @if ($trimestres->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Affichage de {{ $trimestres->firstItem() }} à {{ $trimestres->lastItem() }}
                        sur {{ $trimestres->total() }} trimestres
                    </div>
                    <div>
                        {{ $trimestres->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- [ Tableau des trimestres ] end -->