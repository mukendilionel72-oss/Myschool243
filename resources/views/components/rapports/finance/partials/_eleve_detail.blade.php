<div class="row" id="eleve-detail-content">
    @if(isset($eleveDetail))
        <!-- En-tête avec informations de l'élève -->
        <div class="col-xxl-12 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                            {{ substr($eleveDetail->nom, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="mb-1">{{ $eleveDetail->nom }}</h4>
                            <div class="d-flex gap-3 flex-wrap">
                                <span class="badge bg-primary">{{ $eleveDetail->matricule ?? 'N/A' }}</span>
                                <span class="text-muted">
                                    <i class="feather-book me-1"></i>{{ $eleveDetail->classe->nom ?? 'N/A' }}
                                </span>
                                <span class="text-muted">
                                    <i class="feather-layers me-1"></i>{{ $eleveDetail->classe->section->nom_section ?? $eleveDetail->classe->section->code_section ?? 'N/A' }}
                                </span>
                                @if($eleveDetail->genre)
                                    <span class="text-muted">
                                        <i class="feather-{{ $eleveDetail->genre == 'F' ? 'female' : 'male' }} me-1"></i>
                                        {{ $eleveDetail->genre == 'F' ? 'Fille' : 'Garçon' }}
                                    </span>
                                @endif
                                @if($eleveDetail->date_naissance)
                                    <span class="text-muted">
                                        <i class="feather-calendar me-1"></i>
                                        {{ \Carbon\Carbon::parse($eleveDetail->date_naissance)->age }} ans
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="card-header-action">
                        <button type="button" class="btn btn-soft-secondary" onclick="window.hideEleveDetail()">
                            <i class="feather-arrow-left me-2"></i>Retour à la liste
                        </button>
                        <a href="{{ route('admin.eleves.show', $eleveDetail->id) }}" class="btn btn-primary" target="_blank">
                            <i class="feather-external-link me-2"></i>Fiche complète
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Cartes de statistiques -->
        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                            <i class="feather-dollar-sign fs-24"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-0">{{ number_format($eleveStats['total_paye'] ?? 0, 0, ',', ' ') }}</h2>
                            <span class="text-muted">Total payé</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                            <i class="feather-clock fs-24"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-0">{{ number_format($eleveStats['total_attendu'] ?? 0, 0, ',', ' ') }}</h2>
                            <span class="text-muted">Total attendu</span>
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
                            <i class="feather-pie-chart fs-24"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-0">{{ $eleveStats['taux_recouvrement'] ?? 0 }}%</h2>
                            <span class="text-muted">Taux de recouvrement</span>
                        </div>
                    </div>
                    <div class="mt-3">
                        @php
                            $taux = $eleveStats['taux_recouvrement'] ?? 0;
                            $progressColor = $taux >= 75 ? 'success' : ($taux >= 50 ? 'warning' : 'danger');
                        @endphp
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-{{ $progressColor }}" 
                                 style="width: {{ $taux }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xxl-3 col-md-6 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                            <i class="feather-calendar fs-24"></i>
                        </div>
                        <div>
                            <h2 class="fw-bold mb-0">{{ $eleveStats['nb_paiements'] ?? 0 }}</h2>
                            <span class="text-muted">Paiements effectués</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Détail des frais par tranche -->
        <div class="col-xxl-12 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="feather-book me-2"></i>
                        Détail des frais par tranche
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Frais</th>
                                    <th>Tranche</th>
                                    <th>Montant total</th>
                                    <th>Montant payé</th>
                                    <th>Reste à payer</th>
                                    <th>Période</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($eleveFraisDetails ?? [] as $detail)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ $detail['frais']->designation }}</span>
                                            @if($detail['frais']->description)
                                                <small class="text-muted d-block">{{ Str::limit($detail['frais']->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            @if($detail['frais']->type_tranche)
                                                <span class="badge bg-soft-info text-info">
                                                    {{ $detail['frais']->type_tranche_libelle ?? $detail['frais']->type_tranche }}
                                                </span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="fw-bold">
                                            {{ number_format($detail['total_attendu'], 0, ',', ' ') }} 
                                            <small class="text-muted">{{ $detail['frais']->devise->code ?? 'FC' }}</small>
                                        </td>
                                        <td class="fw-bold text-success">
                                            {{ number_format($detail['total_paye'], 0, ',', ' ') }} 
                                            <small class="text-muted">{{ $detail['frais']->devise->code ?? 'FC' }}</small>
                                        </td>
                                        <td class="fw-bold text-{{ $detail['reste'] > 0 ? 'warning' : 'success' }}">
                                            {{ number_format($detail['reste'], 0, ',', ' ') }} 
                                            <small class="text-muted">{{ $detail['frais']->devise->code ?? 'FC' }}</small>
                                        </td>
                                        <td>
                                            @if($detail['frais']->date_debut_tranche && $detail['frais']->date_fin_tranche)
                                                <small>
                                                    {{ $detail['frais']->date_debut_tranche->format('d/m/Y') }}<br>
                                                    {{ $detail['frais']->date_fin_tranche->format('d/m/Y') }}
                                                </small>
                                                @if($detail['frais']->joursRestants() !== null)
                                                    <br>
                                                    <span class="badge bg-soft-{{ $detail['frais']->joursRestants() <= 7 ? 'warning' : 'secondary' }} fs-10">
                                                        {{ $detail['frais']->joursRestants() }} jours restants
                                                    </span>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statutColor = match($detail['statut']) {
                                                    'Complet' => 'success',
                                                    'Partiel' => 'warning',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                {{ $detail['statut'] }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <button type="button" class="btn btn-sm btn-soft-primary voir-paiements-frais" 
                                                    data-eleve-id="{{ $eleveDetail->id }}" 
                                                    data-frais-id="{{ $detail['frais']->id }}"
                                                    data-frais-name="{{ $detail['frais']->designation }}">
                                                <i class="feather-eye me-1"></i>Voir paiements
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="feather-book fs-40 mb-3 d-block"></i>
                                                <p class="mb-2">Aucun frais trouvé pour cet élève</p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Historique des paiements -->
        <div class="col-xxl-12 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="feather-clock me-2"></i>
                        Historique des paiements
                    </h5>
                    <div class="card-header-action">
                        <a href="{{ route('admin.paiements.create') }}?eleve_id={{ $eleveDetail->id }}" class="btn btn-sm btn-success">
                            <i class="feather-plus me-2"></i>Nouveau paiement
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>N° Reçu</th>
                                    <th>Motif</th>
                                    <th>Frais</th>
                                    <th>Montant</th>
                                    <th>Devise</th>
                                    <th>Reste</th>
                                    <th>Statut</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($elevePaiements ?? [] as $paiement)
                                    <tr>
                                        <td>{{ $paiement->date_paiement->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $paiement->numero_recu ?? 'N/A' }}</span>
                                        </td>
                                        <td>{{ $paiement->motif ?? '-' }}</td>
                                        <td>{{ $paiement->frscolaire->designation ?? 'Paiement libre' }}</td>
                                        <td class="fw-bold text-success">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</td>
                                        <td>{{ $paiement->devise->code ?? 'FC' }}</td>
                                        <td class="fw-bold text-{{ $paiement->reste_a_payer > 0 ? 'warning' : 'success' }}">
                                            {{ number_format($paiement->reste_a_payer ?? 0, 0, ',', ' ') }}
                                        </td>
                                        <td>
                                            @php
                                                $statutColor = match($paiement->statut) {
                                                    'complet' => 'success',
                                                    'partiel' => 'warning',
                                                    'annule' => 'danger',
                                                    'en_retard' => 'secondary',
                                                    default => 'info'
                                                };
                                                $statutLibelle = match($paiement->statut) {
                                                    'complet' => 'Complet',
                                                    'partiel' => 'Partiel',
                                                    'annule' => 'Annulé',
                                                    'en_retard' => 'En retard',
                                                    default => ucfirst($paiement->statut)
                                                };
                                            @endphp
                                            <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                {{ $statutLibelle }}
                                            </span>
                                        </td>
                                        <td class="text-end">
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                                    <i class="feather-more-vertical"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a href="{{ route('admin.paiements.show', $paiement->id) }}" class="dropdown-item">
                                                        <i class="feather-eye me-2"></i>Voir
                                                    </a>
                                                    <a href="{{ route('admin.paiements.edit', $paiement->id) }}" class="dropdown-item">
                                                        <i class="feather-edit me-2"></i>Modifier
                                                    </a>
                                                    <a href="{{ route('admin.paiements.imprimer.recu', $paiement->id) }}" class="dropdown-item" target="_blank">
                                                        <i class="feather-printer me-2"></i>Imprimer reçu
                                                    </a>
                                                    @if($paiement->statut !== 'annule')
                                                        <div class="dropdown-divider"></div>
                                                        <button type="button" class="dropdown-item text-warning annuler-paiement-detail" 
                                                                data-id="{{ $paiement->id }}">
                                                            <i class="feather-x-circle me-2"></i>Annuler
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="feather-dollar-sign fs-40 mb-3 d-block"></i>
                                                <p class="mb-2">Aucun paiement trouvé pour cet élève</p>
                                                <a href="{{ route('admin.paiements.create') }}?eleve_id={{ $eleveDetail->id }}" class="btn btn-primary btn-sm mt-2">
                                                    <i class="feather-plus me-1"></i>Enregistrer un paiement
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Synthèse par devise -->
        <div class="col-xxl-12 mb-4">
            <div class="card stretch stretch-full">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="feather-pie-chart me-2"></i>
                        Synthèse par devise
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @forelse($eleveStats['par_devise'] ?? [] as $devise => $data)
                            <div class="col-md-4 mb-3">
                                <div class="border rounded p-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="badge bg-soft-primary text-primary fs-14">{{ $devise }}</span>
                                        <span class="fw-bold">{{ $data['nombre'] }} paiement(s)</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted">Total payé:</span>
                                        <span class="fw-bold text-success">{{ number_format($data['montant'], 0, ',', ' ') }} {{ $devise }}</span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-3">
                                <p class="text-muted mb-0">Aucune donnée par devise</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Message si aucun élève sélectionné -->
        <div class="col-xxl-12">
            <div class="card stretch stretch-full">
                <div class="card-body text-center py-5">
                    <div class="text-muted">
                        <i class="feather-user fs-60 mb-4 d-block"></i>
                        <h5 class="mb-3">Aucun élève sélectionné</h5>
                        <p class="mb-4">Veuillez sélectionner un élève depuis la liste pour voir ses détails.</p>
                        <button type="button" class="btn btn-primary" onclick="window.hideEleveDetail()">
                            <i class="feather-arrow-left me-2"></i>Retour à la liste
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<!-- Modal pour voir les paiements d'un frais spécifique -->
<div class="modal fade" id="paiementsFraisModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="feather-eye me-2"></i>
                    Paiements pour <span id="fraisNameModal"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="paiementsFraisContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des paiements...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Voir les paiements d'un frais spécifique
        $(document).on('click', '.voir-paiements-frais', function() {
            const eleveId = $(this).data('eleve-id');
            const fraisId = $(this).data('frais-id');
            const fraisName = $(this).data('frais-name');

            $('#fraisNameModal').text(fraisName);
            $('#paiementsFraisModal').modal('show');
            $('#paiementsFraisContent').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2">Chargement des paiements...</p>
                </div>
            `);

            // Charger les paiements via AJAX
            $.ajax({
                url: '/admin/rapports/finance/eleve/' + eleveId + '/frais/' + fraisId + '/paiements',
                method: 'GET',
                success: function(data) {
                    $('#paiementsFraisContent').html(data);
                },
                error: function() {
                    $('#paiementsFraisContent').html(`
                        <div class="alert alert-danger">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur lors du chargement des paiements
                        </div>
                    `);
                }
            });
        });

        // Annuler un paiement depuis le détail
        $(document).on('click', '.annuler-paiement-detail', function() {
            const paiementId = $(this).data('id');

            Swal.fire({
                title: 'Annuler le paiement',
                text: 'Êtes-vous sûr de vouloir annuler ce paiement ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, annuler',
                cancelButtonText: 'Non, garder'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/admin/paiements/annuler/' + paiementId;
                }
            });
        });
    });
</script>