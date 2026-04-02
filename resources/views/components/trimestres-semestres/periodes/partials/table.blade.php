<!-- [ Tableau des périodes ] start -->
<div class="col-xxl-12">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-clock me-2"></i>
                Liste des périodes scolaires
            </h5>
            <div class="card-header-action">
                <div class="card-header-btn">
                    <!-- BOUTON CRÉATION MULTIPLE -->
                    <div data-bs-toggle="tooltip" title="Création multiple">
                        <a href="{{ route('admin.periodes-scolaires.create-multiple') }}"
                            class="avatar-text avatar-xs bg-success">
                            <i class="feather-plus-circle"></i>
                        </a>
                    </div>
                </div>
                <div class="dropdown">
                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                        <i class="feather-more-vertical"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end">
                        <a href="{{ route('admin.periodes-scolaires.create-multiple') }}" class="dropdown-item">
                            <i class="feather-plus-circle me-2"></i>Création multiple
                        </a>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.periodes-scolaires.index') }}" class="dropdown-item text-warning">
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
                            <th scope="col" width="50">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="selectAllPeriodes">
                                </div>
                            </th>
                            <th scope="col">#</th>
                            <th scope="col">Période</th>
                            <th scope="col">Année scolaire</th>
                            <th scope="col">Semestre</th>
                            <th scope="col">Trimestre</th>
                            <th scope="col">Date début</th>
                            <th scope="col">Date fin</th>
                            <th scope="col">Limite notes</th>
                            <th scope="col">Limite bulletins</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Avancement</th>
                            <th scope="col" class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($periodes as $periode)
                            <tr id="periode-row-{{ $periode->id }}">
                                <td>
                                    <div class="form-check">
                                        <input class="form-check-input periode-checkbox" type="checkbox"
                                            value="{{ $periode->id }}" data-periode="{{ $periode->periode }}"
                                            data-statut="{{ $periode->statut }}">
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary">{{ $loop->iteration }}</span>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $periode->periode }}</span>
                                </td>
                                <td>{{ $periode->anneeScolaire->annee ?? 'N/A' }}</td>
                                <td>{{ $periode->semestre?->libelle_court ?? 'N/A' }}</td>
                                <td>{{ $periode->trimestre?->nom ?? 'N/A' }}</td>
                                <td>{{ $periode->date_debut ? $periode->date_debut->format('d/m/Y') : '-' }}</td>
                                <td>{{ $periode->date_fin ? $periode->date_fin->format('d/m/Y') : '-' }}</td>
                                <td>{{ $periode->date_limit_notes ? $periode->date_limit_notes->format('d/m/Y') : '-' }}
                                </td>
                                <td>{{ $periode->date_limit_bulletin ? $periode->date_limit_bulletin->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <span
                                        class="badge bg-soft-{{ $periode->statut_color }} text-{{ $periode->statut_color }}">
                                        <i class="{{ $periode->statut_icon }} me-1"></i>
                                        {{ $periode->statut_libelle }}
                                    </span>
                                </td>
                                <td>
                                    @if ($periode->date_debut && $periode->date_fin)
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="progress flex-grow-1" style="height: 6px; width: 60px;">
                                                <div class="progress-bar bg-{{ $periode->statut_color }}"
                                                    style="width: {{ $periode->avancement }}%">
                                                </div>
                                            </div>
                                            <small class="text-muted">{{ $periode->avancement }}%</small>
                                        </div>
                                        @if ($periode->jours_restants > 0)
                                            <small class="text-muted d-block">{{ $periode->jours_restants }}j
                                                restants</small>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <!-- Détails (modal) -->
                                            <button type="button" class="dropdown-item"
                                                onclick="showPeriodeDetailsModal({{ $periode->id }})">
                                                <i class="feather-eye me-2"></i>Détails
                                            </button>

                                            <!-- ✅ Modifier - REDIRECTION VERS LE FORMULAIRE D'ÉDITION MULTIPLE -->
                                            @if ($periode->statut !== 'archived')
                                                <button type="button" class="dropdown-item"
                                                    onclick="window.location.href='{{ route('admin.periodes-scolaires.edit-multiple') }}?ids=' + selectedIds.join(',')">
                                                    <i class="feather-edit me-2"></i>Modifier (<span
                                                        id="editCount">0</span>)
                                                </button>
                                            @endif

                                            <div class="dropdown-divider"></div>

                                            <!-- Actions selon statut -->
                                            @if ($periode->statut === 'planifie')
                                                <button type="button" class="dropdown-item text-success"
                                                    onclick="activerPeriode({{ $periode->id }}, '{{ $periode->periode }}')">
                                                    <i class="feather-play-circle me-2"></i>Activer
                                                </button>
                                            @endif

                                            @if ($periode->statut === 'en_cours')
                                                <button type="button" class="dropdown-item text-warning"
                                                    onclick="cloturerPeriode({{ $periode->id }}, '{{ $periode->periode }}')">
                                                    <i class="feather-check-circle me-2"></i>Clôturer
                                                </button>
                                            @endif

                                            @if ($periode->statut !== 'archived' && $periode->statut !== 'en_cours')
                                                <button type="button" class="dropdown-item text-secondary"
                                                    onclick="archiverPeriode({{ $periode->id }}, '{{ $periode->periode }}')">
                                                    <i class="feather-archive me-2"></i>Archiver
                                                </button>
                                            @endif

                                            @if ($periode->statut === 'archived')
                                                <button type="button" class="dropdown-item text-info"
                                                    onclick="restaurerPeriode({{ $periode->id }}, '{{ $periode->periode }}')">
                                                    <i class="feather-refresh-cw me-2"></i>Restaurer
                                                </button>
                                            @endif

                                            <div class="dropdown-divider"></div>

                                            @if ($periode->statut !== 'en_cours')
                                                <button type="button" class="dropdown-item text-danger"
                                                    onclick="deletePeriode({{ $periode->id }}, '{{ $periode->periode }}')">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer
                                                </button>
                                            @else
                                                <span class="dropdown-item text-muted" data-bs-toggle="tooltip"
                                                    title="Impossible de supprimer une période en cours">
                                                    <i class="feather-trash-2 me-2"></i>Supprimer (indisponible)
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="13" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="feather-clock fs-40 mb-3 d-block"></i>
                                        <p class="mb-2 fw-semibold">Aucune période trouvée</p>
                                        <p class="fs-13 mb-3">Aucune période ne correspond à vos critères.</p>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('admin.periodes-scolaires.create-multiple') }}"
                                                class="btn btn-success btn-sm mt-2">
                                                <i class="feather-plus-circle me-1"></i>Création multiple
                                            </a>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($periodes->hasPages())
            <div class="card-footer">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-muted">
                        Affichage de {{ $periodes->firstItem() }} à {{ $periodes->lastItem() }}
                        sur {{ $periodes->total() }} périodes
                    </div>
                    <div>
                        {{ $periodes->appends(request()->query())->links('pagination::bootstrap-5') }}
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
<!-- [ Tableau des périodes ] end -->

<!-- ============ BOUTON FLOTTANT POUR ACTIONS DE MASSE ============ -->
<div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
    <div class="card shadow-lg border-0"
        style="border-radius: 16px; background: white; min-width: 380px; animation: slideIn 0.3s ease;">
        <div class="card-body p-3">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <span class="fw-bold fs-6" id="selectedCountBadge">0 période(s) sélectionnée(s)</span>
                    <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;"></span>
                </div>
                <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <button type="button" id="massEditBtn" class="btn btn-primary flex-fill" style="display: none;">
                    <i class="feather-edit me-2"></i>Modifier (<span id="editCount">0</span>)
                </button>
                <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                    <i class="feather-x"></i>
                </button>
            </div>

            <div class="mt-2 text-end">
                <small class="text-muted">
                    <i class="feather-info me-1"></i>
                    <span id="massEditHint">
                        <span class="badge bg-soft-warning text-warning me-1">⚠️</span>
                        Modification multiple des périodes sélectionnées
                    </span>
                </small>
            </div>
        </div>
    </div>
</div>

@push('styles')
    <style>
        .mass-actions-bar {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1050;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        tr.selected-row {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        // ============ FONCTION POUR AFFICHER LES DÉTAILS DANS UN MODAL ============
        function showPeriodeDetailsModal(id) {
            if (!id || isNaN(parseInt(id))) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'ID de période invalide'
                });
                return;
            }

            let modalElement = document.getElementById('periodeDetailsModal');
            if (!modalElement) {
                console.error('Modal periodeDetailsModal non trouvé');
                return;
            }

            const modal = new bootstrap.Modal(modalElement);
            const contentDiv = document.getElementById('periodeDetailsContent');

            contentDiv.innerHTML = `
            <div class="text-center py-4">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2 text-muted">Chargement des informations...</p>
            </div>
        `;
            modal.show();

            fetch('/admin/periodes-scolaires/' + id, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.periode) {
                        const p = data.periode;
                        contentDiv.innerHTML = `
                    <div class="container-fluid">
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div>
                                        <h4 class="mb-1">Période ${p.periode}</h4>
                                        <p class="text-muted mb-0">Année scolaire: ${p.annee_scolaire || 'N/A'}</p>
                                    </div>
                                    <div>
                                        <span class="badge bg-${p.statut_color} fs-6 p-2">
                                            <i class="${p.statut_icon} me-1"></i>${p.statut_libelle}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="card border-0 bg-light p-3">
                                    <h6 class="mb-3">Informations générales</h6>
                                    <table class="table table-sm">
                                        <tr><th>Semestre:</th><td>${p.semestre || 'N/A'}</td></tr>
                                        <tr><th>Trimestre:</th><td>${p.trimestre || 'N/A'}</td></tr>
                                        <tr><th>Date début:</th><td>${p.date_debut || 'Non définie'}</td></tr>
                                        <tr><th>Date fin:</th><td>${p.date_fin || 'Non définie'}</td></tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card border-0 bg-light p-3">
                                    <h6 class="mb-3">Dates limites</h6>
                                    <table class="table table-sm">
                                        <tr><th>Limite notes:</th><td>${p.date_limit_notes || 'Non définie'}</td></tr>
                                        <tr><th>Limite bulletins:</th><td>${p.date_limit_bulletin || 'Non définie'}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <div class="card border-0 bg-light p-3">
                                    <h6 class="mb-3">Informations système</h6>
                                    <table class="table table-sm">
                                        <tr><th>ID:</th><td>${p.id}</td></tr>
                                        <tr><th>Créé le:</th><td>${p.created_at || 'N/A'}</td></tr>
                                        <tr><th>Modifié le:</th><td>${p.updated_at || 'N/A'}</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                    } else {
                        contentDiv.innerHTML =
                            `<div class="alert alert-danger m-3">Erreur: ${data.message || 'Impossible de charger les détails'}</div>`;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    contentDiv.innerHTML =
                        `<div class="alert alert-danger m-3">Erreur lors du chargement des données</div>`;
                });
        }

        $(document).ready(function() {
            // ============ SÉLECTION DE MASSE ============
            const selectAllCheckbox = $('#selectAllPeriodes');
            const massActionsFab = $('#massActionsFab');
            const selectedCountBadge = $('#selectedCountBadge');
            const massEditBtn = $('#massEditBtn');
            const editCount = $('#editCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');
            let selectedIds = [];

            function updateMassActions() {
                selectedIds = [];
                $('.periode-checkbox:checked').each(function() {
                    const statut = $(this).data('statut');
                    if (statut !== 'archived') {
                        selectedIds.push($(this).val());
                    }
                });

                const count = selectedIds.length;

                if (count > 0) {
                    selectedCountBadge.text(count + ' période(s) sélectionnée(s)');
                    editCount.text(count);
                    massEditBtn.show();
                    massActionsFab.show();
                    $('tr').removeClass('selected-row');
                    $('.periode-checkbox:checked').each(function() {
                        $(this).closest('tr').addClass('selected-row');
                    });
                } else {
                    massActionsFab.hide();
                    $('tr').removeClass('selected-row');
                }
            }

            selectAllCheckbox.on('change', function() {
                $('.periode-checkbox').each(function() {
                    const statut = $(this).data('statut');
                    if (statut !== 'archived') {
                        $(this).prop('checked', selectAllCheckbox.prop('checked'));
                    }
                });
                updateMassActions();
            });

            $(document).on('change', '.periode-checkbox', function() {
                const allChecked = $('.periode-checkbox:checked').length === $('.periode-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.periode-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function() {
                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Aucune sélection',
                        text: 'Veuillez sélectionner au moins une période à modifier.'
                    });
                    return;
                }
                window.location.href = '{{ route('admin.periodes-scolaires.edit-multiple') }}?ids=' +
                    selectedIds.join(',');
            });
        });
    </script>
@endpush
