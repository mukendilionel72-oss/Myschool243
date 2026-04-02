@extends('base-super-admin')

@section('title')
    Détails du paiement - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Détails du paiement</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.souscriptions.index') }}">Souscriptions</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.paiements.index') }}">Paiements</a></li>
                        <li class="breadcrumb-item active">Détails #{{ $paiement->id }}</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="btn-group">
                        <a href="{{ route('dashboard.super-admin.paiements.index') }}" class="btn btn-secondary">
                            <i class="feather-arrow-left me-2"></i>Retour
                        </a>
                        @if($paiement->statut == 'reussi')
                            <a href="{{ route('dashboard.super-admin.paiements.download-receipt', $paiement->id) }}" class="btn btn-success">
                                <i class="feather-download me-2"></i>Télécharger reçu
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="main-content">
                <div class="row">
                    <div class="col-lg-8 mx-auto">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="feather-credit-card me-2"></i>Paiement #{{ $paiement->id }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Référence</label>
                                            <p class="fw-bold mb-0">{{ $paiement->reference_paiement ?? $paiement->id }}</p>
                                        </div>
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Établissement</label>
                                            <p class="fw-bold mb-0">{{ $paiement->souscription->etablissement->nom ?? 'N/A' }}</p>
                                        </div>
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">N° Souscription</label>
                                            <p class="fw-bold mb-0">{{ $paiement->souscription->numero_souscription ?? 'N/A' }}</p>
                                        </div>
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Plan</label>
                                            <p class="fw-bold mb-0">{{ $paiement->souscription->plan->nom_plan ?? 'N/A' }}</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Montant</label>
                                            <p class="fw-bold mb-0">{{ number_format($paiement->montant, 0, ',', ' ') }} {{ $paiement->devise->code ?? 'CDF' }}</p>
                                        </div>
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Mode de paiement</label>
                                            <p class="fw-bold mb-0">{{ $paiement->mode_paiement }}</p>
                                        </div>
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Date du paiement</label>
                                            <p class="fw-bold mb-0">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}</p>
                                        </div>
                                        <div class="info-group mb-4">
                                            <label class="text-muted small d-block">Statut</label>
                                            @php
                                                $statutColors = [
                                                    'reussi' => 'success',
                                                    'en_attente' => 'warning',
                                                    'echoue' => 'danger',
                                                    'rembourse' => 'secondary',
                                                ];
                                                $statutClass = $statutColors[$paiement->statut] ?? 'secondary';
                                            @endphp
                                            <p class="mb-0">
                                                <span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">
                                                    {{ ucfirst($paiement->statut) }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                @if($paiement->facture)
                                    <div class="border-top pt-3 mt-3">
                                        <h6 class="fw-bold">
                                            <i class="feather-file-text me-2"></i>Facture associée
                                        </h6>
                                        <div class="row mt-2">
                                            <div class="col-md-6">
                                                <div class="info-group mb-3">
                                                    <label class="text-muted small d-block">N° Facture</label>
                                                    <p class="fw-bold mb-0">{{ $paiement->facture->numero_facture }}</p>
                                                </div>
                                                <div class="info-group mb-3">
                                                    <label class="text-muted small d-block">Date facture</label>
                                                    <p class="fw-bold mb-0">{{ \Carbon\Carbon::parse($paiement->facture->date_facture)->format('d/m/Y') }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="info-group mb-3">
                                                    <label class="text-muted small d-block">Période facturée</label>
                                                    <p class="fw-bold mb-0">
                                                        {{ \Carbon\Carbon::parse($paiement->facture->periode_debut)->format('d/m/Y') }} - 
                                                        {{ \Carbon\Carbon::parse($paiement->facture->periode_fin)->format('d/m/Y') }}
                                                    </p>
                                                </div>
                                                <div class="info-group mb-3">
                                                    <label class="text-muted small d-block">Échéance</label>
                                                    <p class="fw-bold mb-0">{{ \Carbon\Carbon::parse($paiement->facture->date_echeance)->format('d/m/Y') }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                @if($paiement->details && count($paiement->details) > 0)
                                    <div class="border-top pt-3 mt-3">
                                        <h6 class="fw-bold">
                                            <i class="feather-info me-2"></i>Détails supplémentaires
                                        </h6>
                                        <pre class="bg-light p-3 rounded mt-2" style="font-size: 12px;">{{ json_encode($paiement->details, JSON_PRETTY_PRINT) }}</pre>
                                    </div>
                                @endif
                            </div>
                            <div class="card-footer text-end">
                                @if($paiement->statut == 'en_attente')
                                    <button type="button" class="btn btn-success valider-paiement me-2" data-id="{{ $paiement->id }}">
                                        <i class="feather-check-circle me-2"></i>Valider le paiement
                                    </button>
                                    <button type="button" class="btn btn-danger annuler-paiement" data-id="{{ $paiement->id }}">
                                        <i class="feather-x-circle me-2"></i>Annuler
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('.valider-paiement').on('click', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Valider le paiement',
                    html: `<textarea id="motifValidation" class="form-control" placeholder="Motif (optionnel)" rows="2"></textarea>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider',
                    confirmButtonColor: '#28a745',
                    preConfirm: () => document.getElementById('motifValidation')?.value || ''
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Validation...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements.valider", ":id") }}'.replace(':id', id),
                            method: 'PUT',
                            data: { _token: '{{ csrf_token() }}', motif: result.value },
                            success: function() {
                                Swal.fire({ icon: 'success', title: 'Paiement validé !' }).then(() => window.location.reload());
                            },
                            error: function(xhr) {
                                Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Erreur lors de la validation' });
                            }
                        });
                    }
                });
            });

            $('.annuler-paiement').on('click', function() {
                const id = $(this).data('id');
                Swal.fire({
                    title: 'Annuler le paiement',
                    html: `<textarea id="motifAnnulation" class="form-control" placeholder="Motif (obligatoire)" rows="3" required></textarea>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, annuler',
                    confirmButtonColor: '#dc3545',
                    preConfirm: () => {
                        const motif = document.getElementById('motifAnnulation')?.value;
                        if (!motif || motif.length < 10) {
                            Swal.showValidationMessage('Motif requis (10 caractères minimum)');
                            return false;
                        }
                        return motif;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Annulation...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        $.ajax({
                            url: '{{ route("dashboard.super-admin.paiements.annuler", ":id") }}'.replace(':id', id),
                            method: 'PUT',
                            data: { _token: '{{ csrf_token() }}', motif: result.value },
                            success: function() {
                                Swal.fire({ icon: 'success', title: 'Paiement annulé !' }).then(() => window.location.reload());
                            },
                            error: function(xhr) {
                                Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Erreur lors de l\'annulation' });
                            }
                        });
                    }
                });
            });
        });
    </script>
@endpush