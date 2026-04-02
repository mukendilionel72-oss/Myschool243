<div class="row g-3">
    <!-- En-tête avec informations principales -->
    <div class="col-12">
        <div class="d-flex align-items-center justify-content-between p-3 bg-light rounded">
            <div>
                <h4 class="mb-1">{{ $facture->numero_facture }}</h4>
                <span class="badge bg-soft-{{ $facture->statut_paiement == 'payee' ? 'success' : ($facture->statut_paiement == 'impayee' ? 'danger' : 'secondary') }}">
                    <i class="feather-{{ $facture->statut_paiement == 'payee' ? 'check-circle' : ($facture->statut_paiement == 'impayee' ? 'alert-circle' : 'x-circle') }} me-1"></i>
                    {{ ucfirst($facture->statut_paiement) }}
                </span>
            </div>
            <div class="text-end">
                <small class="text-muted d-block">Date d'émission</small>
                <strong>{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</strong>
            </div>
        </div>
    </div>

    <!-- Informations établissement -->
    <div class="col-md-6">
        <div class="border rounded p-3 h-100">
            <h6 class="mb-3 fw-semibold">
                <i class="feather-building me-2 text-primary"></i>Établissement
            </h6>
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td class="text-muted" style="width: 40%;">Nom:</td>
                    <td class="fw-medium">{{ $facture->etablissement->nom ?? 'N/A' }}</td>
                </tr>
                @if($facture->etablissement && $facture->etablissement->sigle)
                <tr>
                    <td class="text-muted">Sigle:</td>
                    <td class="fw-medium">{{ $facture->etablissement->sigle }}</td>
                </tr>
                @endif
                @if($facture->etablissement && $facture->etablissement->email)
                <tr>
                    <td class="text-muted">Email:</td>
                    <td class="fw-medium">{{ $facture->etablissement->email }}</td>
                </tr>
                @endif
                @if($facture->etablissement && $facture->etablissement->telephone)
                <tr>
                    <td class="text-muted">Téléphone:</td>
                    <td class="fw-medium">{{ $facture->etablissement->telephone }}</td>
                </tr>
                @endif
            </table>
        </div>
    </div>

    <!-- Informations souscription -->
    <div class="col-md-6">
        <div class="border rounded p-3 h-100">
            <h6 class="mb-3 fw-semibold">
                <i class="feather-file-text me-2 text-primary"></i>Souscription
            </h6>
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td class="text-muted" style="width: 40%;">N° Souscription:</td>
                    <td class="fw-medium">{{ $facture->souscription->numero_souscription ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Plan:</td>
                    <td class="fw-medium">{{ $facture->souscription->plan->nom_plan ?? 'N/A' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Mode paiement:</td>
                    <td class="fw-medium">{{ $facture->souscription->mode_paiement == 'annuel' ? 'Annuel' : 'Mensuel' }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Auto-renouvellement:</td>
                    <td>
                        @if($facture->souscription->auto_renouvellement)
                            <span class="badge bg-success">Oui</span>
                        @else
                            <span class="badge bg-secondary">Non</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Période facturée -->
    <div class="col-md-6">
        <div class="border rounded p-3">
            <h6 class="mb-3 fw-semibold">
                <i class="feather-calendar me-2 text-primary"></i>Période facturée
            </h6>
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td class="text-muted" style="width: 40%;">Début:</td>
                    <td class="fw-medium">{{ \Carbon\Carbon::parse($facture->periode_debut)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Fin:</td>
                    <td class="fw-medium">{{ \Carbon\Carbon::parse($facture->periode_fin)->format('d/m/Y') }}</td>
                </tr>
                <tr>
                    <td class="text-muted">Échéance:</td>
                    <td class="fw-medium {{ \Carbon\Carbon::parse($facture->date_echeance)->isPast() && $facture->statut_paiement == 'impayee' ? 'text-danger fw-bold' : '' }}">
                        {{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}
                        @if(\Carbon\Carbon::parse($facture->date_echeance)->isPast() && $facture->statut_paiement == 'impayee')
                            <span class="badge bg-danger ms-2">En retard</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Détails financiers -->
    <div class="col-md-6">
        <div class="border rounded p-3">
            <h6 class="mb-3 fw-semibold">
                <i class="feather-dollar-sign me-2 text-primary"></i>Détails financiers
            </h6>
            <table class="table table-sm table-borderless mb-0">
                <tr>
                    <td class="text-muted" style="width: 40%;">Montant HT:</td>
                    <td class="fw-medium">{{ number_format($facture->montant_ht, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</td>
                </tr>
                @if($facture->montant_tva > 0)
                <tr>
                    <td class="text-muted">TVA ({{ $facture->taux_tva ?? 18 }}%):</td>
                    <td class="fw-medium">{{ number_format($facture->montant_tva, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</td>
                </tr>
                @endif
                <tr>
                    <td class="text-muted fw-bold">Total TTC:</td>
                    <td class="fw-bold text-primary">{{ number_format($facture->montant_ttc, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</td>
                </tr>
            </table>
        </div>
    </div>

    <!-- Informations de paiement (si payée) -->
    @if($facture->statut_paiement == 'payee')
    <div class="col-12">
        <div class="border rounded p-3 bg-soft-success">
            <h6 class="mb-3 fw-semibold text-success">
                <i class="feather-check-circle me-2"></i>Informations de paiement
            </h6>
            <div class="row">
                <div class="col-md-4">
                    <small class="text-muted d-block">Date de paiement</small>
                    <strong>{{ \Carbon\Carbon::parse($facture->date_paiement)->format('d/m/Y H:i') }}</strong>
                </div>
                <div class="col-md-4">
                    <small class="text-muted d-block">Mode de paiement</small>
                    <strong>
                        @php
                            $modeIcons = [
                                'carte_bancaire' => 'credit-card',
                                'virement' => 'send',
                                'mobile_money' => 'smartphone',
                                'cash' => 'dollar-sign',
                                'prelevement' => 'repeat',
                            ];
                            $modeIcon = $modeIcons[$facture->mode_paiement] ?? 'credit-card';
                        @endphp
                        <i class="feather-{{ $modeIcon }} me-1"></i>
                        {{ ucfirst(str_replace('_', ' ', $facture->mode_paiement)) }}
                    </strong>
                </div>
                @if($facture->transaction_id)
                <div class="col-md-4">
                    <small class="text-muted d-block">Référence transaction</small>
                    <strong>{{ $facture->transaction_id }}</strong>
                </div>
                @endif
            </div>
        </div>
    </div>
    @endif

    <!-- Notes (si existantes) -->
    @if($facture->notes)
    <div class="col-12">
        <div class="border rounded p-3 bg-light">
            <h6 class="mb-2 fw-semibold">
                <i class="feather-message-square me-2 text-primary"></i>Notes
            </h6>
            <p class="mb-0">{{ $facture->notes }}</p>
        </div>
    </div>
    @endif

    <!-- Historique des paiements associés -->
    @if($facture->paiements && $facture->paiements->count() > 0)
    <div class="col-12">
        <div class="border rounded p-3">
            <h6 class="mb-3 fw-semibold">
                <i class="feather-clock me-2 text-primary"></i>Historique des paiements
            </h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Montant</th>
                            <th>Mode</th>
                            <th>Référence</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($facture->paiements as $paiement)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}</td>
                            <td>{{ number_format($paiement->montant, 0, ',', ' ') }} {{ $paiement->devise->code ?? 'CDF' }}</td>
                            <td>{{ ucfirst(str_replace('_', ' ', $paiement->mode_paiement)) }}</td>
                            <td>{{ $paiement->reference_paiement ?? '-' }}</td>
                            <td>
                                <span class="badge bg-soft-{{ $paiement->statut == 'reussi' ? 'success' : 'danger' }}">
                                    {{ ucfirst($paiement->statut) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Actions rapides -->
    <div class="col-12 mt-2">
        <div class="d-flex gap-2 justify-content-end">
            <a href="{{ route('dashboard.super-admin.factures.pdf', $facture->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                <i class="feather-download me-1"></i>Télécharger PDF
            </a>
            @if($facture->statut_paiement == 'impayee')
                <button type="button" class="btn btn-sm btn-success marquer-payee-quick" data-id="{{ $facture->id }}" data-numero="{{ $facture->numero_facture }}">
                    <i class="feather-check-circle me-1"></i>Marquer payée
                </button>
                <button type="button" class="btn btn-sm btn-warning relancer-quick" data-id="{{ $facture->id }}" data-numero="{{ $facture->numero_facture }}" data-etablissement="{{ $facture->etablissement->nom ?? '' }}">
                    <i class="feather-bell me-1"></i>Relancer
                </button>
            @endif
            <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                <i class="feather-x me-1"></i>Fermer
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Actions rapides depuis le modal
        $('.marquer-payee-quick').on('click', function() {
            const id = $(this).data('id');
            const numero = $(this).data('numero');
            $('#detailsModal').modal('hide');
            
            setTimeout(function() {
                // Simuler un clic sur le bouton marquer payée
                $('.marquer-payee[data-id="' + id + '"]').trigger('click');
            }, 500);
        });
        
        $('.relancer-quick').on('click', function() {
            const id = $(this).data('id');
            const numero = $(this).data('numero');
            const etablissement = $(this).data('etablissement');
            $('#detailsModal').modal('hide');
            
            setTimeout(function() {
                Swal.fire({
                    title: 'Envoyer une relance',
                    html: `<p>Confirmez-vous l'envoi d'une relance de paiement pour la facture <strong>${numero}</strong> à <strong>${etablissement}</strong> ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, envoyer',
                    confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Envoi en cours...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.factures.relancer", ":id") }}'.replace(':id', id),
                            method: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function(response) {
                                Swal.close();
                                Swal.fire({ icon: 'success', title: 'Succès', text: response.message, timer: 2000, showConfirmButton: false });
                            },
                            error: function(xhr) {
                                Swal.close();
                                Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Une erreur est survenue' });
                            }
                        });
                    }
                });
            }, 500);
        });
    });
</script>
@endpush