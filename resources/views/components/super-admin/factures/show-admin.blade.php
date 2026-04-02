@extends('base-super-admin')

@section('title')
    Détails de la facture - {{ $facture->numero_facture }} - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Détails de la facture</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.factures.index') }}">Factures</a></li>
                        <li class="breadcrumb-item active">{{ $facture->numero_facture }}</li>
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
                <div class="row">
                    <!-- [ Actions rapides ] start -->
                    <div class="col-12 mb-4">
                        <div class="d-flex gap-2 justify-content-end">
                            <a href="{{ route('dashboard.super-admin.factures.download', $facture->id) }}" 
                               class="btn btn-primary">
                                <i class="feather-download me-2"></i>Télécharger PDF
                            </a>
                            <a href="{{ route('dashboard.super-admin.factures.index') }}" 
                               class="btn btn-secondary">
                                <i class="feather-arrow-left me-2"></i>Retour
                            </a>
                        </div>
                    </div>
                    <!-- [ Actions rapides ] end -->

                    <!-- [ Carte Facture ] start -->
                    <div class="col-xxl-8 mx-auto">
                        <div class="card stretch stretch-full">
                            <!-- En-tête avec logo et informations -->
                            <div class="card-header bg-light py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        @php
                                            $plateforme = App\Models\Plateforme::first();
                                        @endphp
                                        @if($plateforme && $plateforme->logo_url)
                                            <img src="{{ asset('storage/' . $plateforme->logo_url) }}" 
                                                 alt="{{ $plateforme->nom }}" 
                                                 style="max-height: 50px;">
                                        @else
                                            <h4 class="mb-0 text-primary">{{ $plateforme->nom ?? 'SchoolApp RDC' }}</h4>
                                        @endif
                                        <p class="text-muted small mb-0">{{ $plateforme->adresse ?? '' }}</p>
                                        <p class="text-muted small mb-0">{{ $plateforme->telephone ?? '' }}</p>
                                    </div>
                                    <div class="text-end">
                                        <h5 class="mb-0">FACTURE</h5>
                                        <p class="text-muted small mb-0">N° {{ $facture->numero_facture }}</p>
                                        <p class="text-muted small mb-0">Date: {{ $facture->date_facture->format('d/m/Y') }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <!-- Informations établissement -->
                                <div class="row mb-4">
                                    <div class="col-6">
                                        <h6 class="fw-bold mb-2">Facturé à :</h6>
                                        <p class="mb-1 fw-semibold">{{ $facture->etablissement->nom ?? 'N/A' }}</p>
                                        <p class="mb-1 text-muted small">{{ $facture->etablissement->adresse ?? '' }}</p>
                                        <p class="mb-1 text-muted small">{{ $facture->etablissement->telephone ?? '' }}</p>
                                        <p class="mb-1 text-muted small">{{ $facture->etablissement->email ?? '' }}</p>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h6 class="fw-bold mb-2">Détails de la facture :</h6>
                                        <p class="mb-1">
                                            <span class="text-muted">N° Souscription :</span><br>
                                            <strong>{{ $facture->souscription->numero_souscription ?? 'N/A' }}</strong>
                                        </p>
                                        <p class="mb-1">
                                            <span class="text-muted">Date d'échéance :</span><br>
                                            <strong>{{ $facture->date_echeance->format('d/m/Y') }}</strong>
                                        </p>
                                        <p class="mb-1">
                                            <span class="text-muted">Statut :</span><br>
                                            @if($facture->statut_paiement == 'payee')
                                                <span class="badge bg-success">Payée</span>
                                            @elseif($facture->statut_paiement == 'impayee')
                                                <span class="badge bg-warning">Impayée</span>
                                            @elseif($facture->statut_paiement == 'partielle')
                                                <span class="badge bg-info">Partielle</span>
                                            @else
                                                <span class="badge bg-secondary">{{ $facture->statut_paiement }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>

                                <!-- Ligne de séparation -->
                                <hr>

                                <!-- Détails de la période -->
                                <div class="row mb-4">
                                    <div class="col-12">
                                        <h6 class="fw-bold mb-2">Période concernée :</h6>
                                        <p class="mb-1">
                                            Du <strong>{{ $facture->periode_debut->format('d/m/Y') }}</strong> 
                                            au <strong>{{ $facture->periode_fin->format('d/m/Y') }}</strong>
                                        </p>
                                    </div>
                                </div>

                                <!-- Tableau des articles -->
                                <div class="table-responsive mb-4">
                                    <table class="table table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Description</th>
                                                <th class="text-end">Quantité</th>
                                                <th class="text-end">Prix unitaire</th>
                                                <th class="text-end">Total</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>
                                                    <strong>{{ $facture->souscription->plan->nom_plan ?? 'Abonnement' }}</strong>
                                                    <br>
                                                    <small class="text-muted">{{ $facture->souscription->mode_paiement == 'annuel' ? 'Abonnement annuel' : 'Abonnement mensuel' }}</small>
                                                </td>
                                                <td class="text-end">1</td>
                                                <td class="text-end">
                                                    {{ number_format($facture->montant_ttc, 0, ',', ' ') }}
                                                    <small>{{ $facture->devise->code ?? 'CDF' }}</small>
                                                </td>
                                                <td class="text-end fw-bold">
                                                    {{ number_format($facture->montant_ttc, 0, ',', ' ') }}
                                                    <small>{{ $facture->devise->code ?? 'CDF' }}</small>
                                                </td>
                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-light">
                                                <th colspan="3" class="text-end">Sous-total :</th>
                                                <th class="text-end">{{ number_format($facture->montant_ht, 0, ',', ' ') }} <small>{{ $facture->devise->code ?? 'CDF' }}</small></th>
                                            </tr>
                                            <tr class="table-light">
                                                <th colspan="3" class="text-end">TVA (0%) :</th>
                                                <th class="text-end">0 <small>{{ $facture->devise->code ?? 'CDF' }}</small></th>
                                            </tr>
                                            <tr class="table-active">
                                                <th colspan="3" class="text-end fw-bold">TOTAL TTC :</th>
                                                <th class="text-end fw-bold text-primary">
                                                    {{ number_format($facture->montant_ttc, 0, ',', ' ') }}
                                                    <small>{{ $facture->devise->code ?? 'CDF' }}</small>
                                                </th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>

                                <!-- Informations de paiement -->
                                <div class="row">
                                    <div class="col-12">
                                        <div class="alert alert-info py-2">
                                            <i class="feather-info me-2"></i>
                                            <strong>Informations de paiement :</strong>
                                            <ul class="mb-0 mt-1 small">
                                                <li>Banque : {{ $plateforme->banque ?? 'Banque en ligne' }}</li>
                                                <li>Compte : {{ $plateforme->compte_bancaire ?? 'Veuillez nous contacter' }}</li>
                                                <li>Référence : {{ $facture->numero_facture }}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                                <!-- Message de bas de page -->
                                <div class="text-center mt-4 pt-3 border-top">
                                    <small class="text-muted">
                                        Merci de votre confiance. En cas de question, contactez-nous à 
                                        <strong>{{ $plateforme->email_support ?? config('mail.from.address') }}</strong>
                                    </small>
                                </div>
                            </div>

                            <!-- Footer de la carte -->
                            <div class="card-footer bg-light text-center py-2">
                                <small class="text-muted">
                                    &copy; {{ date('Y') }} {{ $plateforme->nom ?? config('app.name') }} - Tous droits réservés
                                </small>
                            </div>
                        </div>
                    </div>
                    <!-- [ Carte Facture ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/container/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>
@endsection

@push('styles')
    <style>
        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }
        .badge {
            font-size: 0.75rem;
            padding: 0.35rem 0.65rem;
        }
        .table th, .table td {
            vertical-align: middle;
        }
        .alert-info {
            background-color: #e7f3ff;
            border-color: #b8daff;
            color: #004085;
        }
        @media print {
            .page-header, .page-header-right, .card-header-action, .btn, .footer, .theme-customizer, .breadcrumb {
                display: none !important;
            }
            .card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            .btn-primary, .btn-secondary {
                display: none;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        // Ajouter un bouton d'impression
        $(document).ready(function() {
            $('.card-header-action').append(`
                <div data-bs-toggle="tooltip" title="Imprimer">
                    <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
                        <i class="feather-printer"></i>
                    </a>
                </div>
            `);
        });
    </script>
@endpush