@extends('base-super-admin')

@section('title')
    Vérification de facture - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Vérification de facture</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.factures.index') }}">Factures</a></li>
                        <li class="breadcrumb-item active">Vérification</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Retour</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row justify-content-center">
                    <div class="col-xxl-10">
                        <!-- [ Carte de vérification ] start -->
                        <div class="card stretch stretch-full">
                            <div class="card-header bg-primary text-white">
                                <h5 class="card-title mb-0">
                                    <i class="feather-check-circle me-2"></i>
                                    Vérification d'authenticité de facture
                                </h5>
                            </div>
                            <div class="card-body">
                                @php
                                    $estPayee = $facture->statut_paiement == 'payee';
                                    $estImpayee = $facture->statut_paiement == 'impayee';
                                    $estAnnulee = $facture->statut_paiement == 'annulee';
                                    $estEnRetard = $estImpayee && \Carbon\Carbon::parse($facture->date_echeance)->isPast();
                                @endphp

                                <!-- STATUT DE LA FACTURE -->
                                <div class="text-center mb-4">
                                    @if($estPayee)
                                        <div class="alert alert-success border-0 shadow-sm">
                                            <i class="feather-check-circle fs-40 d-block mb-2"></i>
                                            <h4 class="fw-bold mb-0">✓ FACTURE VALIDE ET PAYÉE</h4>
                                            <p class="mb-0">Cette facture a été réglée et est authentique.</p>
                                        </div>
                                    @elseif($estAnnulee)
                                        <div class="alert alert-secondary border-0 shadow-sm">
                                            <i class="feather-x-circle fs-40 d-block mb-2"></i>
                                            <h4 class="fw-bold mb-0">✗ FACTURE ANNULÉE</h4>
                                            <p class="mb-0">Cette facture a été annulée et n'est plus valable.</p>
                                        </div>
                                    @elseif($estEnRetard)
                                        <div class="alert alert-warning border-0 shadow-sm">
                                            <i class="feather-alert-triangle fs-40 d-block mb-2"></i>
                                            <h4 class="fw-bold mb-0">⚠ FACTURE EN RETARD</h4>
                                            <p class="mb-0">Cette facture est impayée et en retard de paiement.</p>
                                        </div>
                                    @else
                                        <div class="alert alert-danger border-0 shadow-sm">
                                            <i class="feather-alert-circle fs-40 d-block mb-2"></i>
                                            <h4 class="fw-bold mb-0">⏳ FACTURE IMPAYÉE</h4>
                                            <p class="mb-0">Cette facture n'a pas encore été réglée.</p>
                                        </div>
                                    @endif
                                </div>

                                <!-- INFORMATIONS DE VÉRIFICATION -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="card bg-light mb-3">
                                            <div class="card-body">
                                                <h6 class="fw-bold mb-3">
                                                    <i class="feather-info me-2 text-primary"></i>
                                                    Informations générales
                                                </h6>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">N° Facture :</div>
                                                    <div class="col-7 fw-bold">{{ $facture->numero_facture }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Date d'émission :</div>
                                                    <div class="col-7">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Date d'échéance :</div>
                                                    <div class="col-7">
                                                        {{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}
                                                        @if($estEnRetard)
                                                            <span class="badge bg-danger ms-2">En retard</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Statut :</div>
                                                    <div class="col-7">
                                                        @if($estPayee)
                                                            <span class="badge bg-success">Payée</span>
                                                        @elseif($estAnnulee)
                                                            <span class="badge bg-secondary">Annulée</span>
                                                        @elseif($estEnRetard)
                                                            <span class="badge bg-warning text-dark">En retard</span>
                                                        @else
                                                            <span class="badge bg-danger">Impayée</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="card bg-light mb-3">
                                            <div class="card-body">
                                                <h6 class="fw-bold mb-3">
                                                    <i class="feather-dollar-sign me-2 text-primary"></i>
                                                    Informations financières
                                                </h6>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Montant HT :</div>
                                                    <div class="col-7">{{ number_format($facture->montant_ht, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</div>
                                                </div>
                                                @if($facture->montant_tva > 0)
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">TVA ({{ $facture->taux_tva ?? 18 }}%) :</div>
                                                    <div class="col-7">{{ number_format($facture->montant_tva, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</div>
                                                </div>
                                                @endif
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted fw-bold">Total TTC :</div>
                                                    <div class="col-7 fw-bold text-primary">{{ number_format($facture->montant_ttc, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</div>
                                                </div>
                                                @if($estPayee && $facture->date_paiement)
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Date de paiement :</div>
                                                    <div class="col-7">{{ \Carbon\Carbon::parse($facture->date_paiement)->format('d/m/Y H:i') }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Mode de paiement :</div>
                                                    <div class="col-7">
                                                        @php
                                                            $modes = [
                                                                'carte_bancaire' => 'Carte bancaire',
                                                                'virement' => 'Virement bancaire',
                                                                'mobile_money' => 'Mobile Money',
                                                                'cash' => 'Espèces',
                                                                'prelevement' => 'Prélèvement automatique'
                                                            ];
                                                        @endphp
                                                        {{ $modes[$facture->mode_paiement] ?? $facture->mode_paiement }}
                                                    </div>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- INFORMATIONS ÉTABLISSEMENT -->
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="fw-bold mb-0">
                                            <i class="feather-building me-2 text-primary"></i>
                                            Établissement concerné
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Nom :</div>
                                                    <div class="col-8 fw-bold">{{ $facture->etablissement->nom ?? 'N/A' }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Sigle :</div>
                                                    <div class="col-8">{{ $facture->etablissement->sigle ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Téléphone :</div>
                                                    <div class="col-8">{{ $facture->etablissement->telephone ?? 'N/A' }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Email :</div>
                                                    <div class="col-8">{{ $facture->etablissement->email ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <div class="row mb-2">
                                                    <div class="col-2 text-muted">Adresse :</div>
                                                    <div class="col-10">
                                                        {{ $facture->etablissement->adresse ?? '' }}
                                                        @if($facture->etablissement->quartier), Quartier {{ $facture->etablissement->quartier }}@endif
                                                        @if($facture->etablissement->commune), Commune {{ $facture->etablissement->commune }}@endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- INFORMATIONS SOUSCRIPTION -->
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="fw-bold mb-0">
                                            <i class="feather-file-text me-2 text-primary"></i>
                                            Détails de l'abonnement
                                        </h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">N° Souscription :</div>
                                                    <div class="col-7">{{ $facture->souscription->numero_souscription ?? 'N/A' }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Plan :</div>
                                                    <div class="col-7">{{ $facture->souscription->plan->nom_plan ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Fréquence :</div>
                                                    <div class="col-7">{{ $facture->souscription->mode_paiement == 'annuel' ? 'Annuel' : 'Mensuel' }}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-5 text-muted">Auto-renouvellement :</div>
                                                    <div class="col-7">
                                                        @if($facture->souscription->auto_renouvellement)
                                                            <span class="badge bg-success">Actif</span>
                                                        @else
                                                            <span class="badge bg-secondary">Inactif</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @if($facture->periode_debut && $facture->periode_fin)
                                        <div class="row mt-2">
                                            <div class="col-12">
                                                <div class="row mb-2">
                                                    <div class="col-3 text-muted">Période facturée :</div>
                                                    <div class="col-9">
                                                        {{ \Carbon\Carbon::parse($facture->periode_debut)->format('d/m/Y') }} - 
                                                        {{ \Carbon\Carbon::parse($facture->periode_fin)->format('d/m/Y') }}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- MENTIONS LÉGALES DE VÉRIFICATION -->
                                <div class="alert alert-info mt-3">
                                    <div class="d-flex align-items-start">
                                        <i class="feather-shield fs-24 me-3"></i>
                                        <div>
                                            <strong>Document authentique</strong><br>
                                            <small>
                                                Cette facture a été générée par le système {{ $plateforme->nom ?? 'SchoolApp RDC' }}. 
                                                Toute modification ou falsification rend ce document nul et non valable.
                                                En cas de doute, veuillez contacter le support à l'adresse 
                                                <a href="mailto:{{ $plateforme->email_support ?? 'support@schoolapp.cd' }}" class="text-info">
                                                    {{ $plateforme->email_support ?? 'support@schoolapp.cd' }}
                                                </a>
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <!-- BOUTONS D'ACTION -->
                                <div class="text-center mt-4">
                                    <a href="{{ route('dashboard.super-admin.factures.pdf', $facture->id) }}" target="_blank" class="btn btn-primary me-2">
                                        <i class="feather-download me-2"></i>Télécharger PDF
                                    </a>
                                    <a href="{{ route('dashboard.super-admin.factures.index') }}" class="btn btn-secondary">
                                        <i class="feather-arrow-left me-2"></i>Retour à la liste
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer text-muted text-center">
                                <small>
                                    <i class="feather-calendar me-1"></i>
                                    Document vérifié le {{ now()->format('d/m/Y à H:i:s') }} · 
                                    Signature numérique : {{ substr(md5($facture->id . $facture->numero_facture), 0, 16) }}
                                </small>
                            </div>
                        </div>
                        <!-- [ Carte de vérification ] end -->
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/home-page/Super-admin/footer/Footer-page')
            <!-- [ Footer ] end -->
        </div>
    </main>
@endsection

@push('styles')
    <style>
        .card {
            border-radius: 12px;
            overflow: hidden;
        }
        .alert {
            border-radius: 12px;
        }
        .bg-light {
            background-color: #f8f9fa !important;
        }
        .card-header {
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .feather-shield {
            color: #17a2b8;
        }
    </style>
@endpush