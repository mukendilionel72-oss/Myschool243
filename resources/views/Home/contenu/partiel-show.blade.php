<!-- ============ SECTION DÉTAILS DE LA FACTURE ============ -->
<section class="feature-area pt-5 pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10">
                <!-- Message de succès/erreur -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                        <i class="fa fa-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                        <i class="fa fa-exclamation-triangle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Carte de la facture -->
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    <!-- En-tête avec logo et informations -->
                    <div class="card-header bg-light py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="mb-2 mb-md-0">
                                @php
                                    $plateforme = App\Models\Plateforme::first();
                                    $logoPath = null;
                                    if ($plateforme && $plateforme->logo_url) {
                                        $logoPath = $plateforme->logo_url;
                                        if (!str_starts_with($logoPath, 'http') && !str_starts_with($logoPath, 'storage/') && !str_starts_with($logoPath, '/storage')) {
                                            $logoPath = 'storage/' . $logoPath;
                                        }
                                    }
                                @endphp
                                @if($plateforme && $plateforme->logo_url && $logoPath && file_exists(public_path($logoPath)))
                                    <img src="{{ asset($logoPath) }}" alt="{{ $plateforme->nom }}" style="max-height: 50px; width: auto;">
                                @else
                                    <h4 class="mb-0 text-primary">{{ $plateforme->nom ?? 'SchoolApp RDC' }}</h4>
                                @endif
                                <p class="text-muted small mb-0">{{ $plateforme->adresse ?? '' }}</p>
                                <p class="text-muted small mb-0">{{ $plateforme->telephone ?? '' }}</p>
                            </div>
                            <div class="text-end">
                                <h5 class="mb-0 text-primary">FACTURE</h5>
                                <p class="text-muted small mb-0">N° {{ $facture->numero_facture }}</p>
                                <p class="text-muted small mb-0">Date: {{ $facture->date_facture->format('d/m/Y') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <!-- Actions rapides -->
                        <div class="d-flex gap-2 justify-content-end mb-4">
                            <a href="{{ route('admin.factures.download', $facture->id) }}" class="btn btn-primary btn-sm">
                                <i class="fa fa-download me-1"></i> Télécharger PDF
                            </a>
                            <a href="{{ route('admin.factures.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fa fa-arrow-left me-1"></i> Retour
                            </a>
                            <button onclick="window.print()" class="btn btn-info btn-sm">
                                <i class="fa fa-print me-1"></i> Imprimer
                            </button>
                        </div>

                        <!-- Informations établissement -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3">
                                    <h6 class="fw-bold mb-2 text-primary">
                                        <i class="fa fa-building me-2"></i>Facturé à :
                                    </h6>
                                    <p class="mb-1 fw-semibold">{{ $facture->etablissement->nom ?? 'N/A' }}</p>
                                    <p class="mb-1 text-muted small">{{ $facture->etablissement->adresse ?? '' }}</p>
                                    <p class="mb-1 text-muted small">{{ $facture->etablissement->telephone ?? '' }}</p>
                                    <p class="mb-1 text-muted small">{{ $facture->etablissement->email ?? '' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="bg-light rounded-3 p-3">
                                    <h6 class="fw-bold mb-2 text-primary">
                                        <i class="fa fa-info-circle me-2"></i>Détails de la facture :
                                    </h6>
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
                                            <span class="badge bg-warning text-dark">Impayée</span>
                                        @elseif($facture->statut_paiement == 'partielle')
                                            <span class="badge bg-info">Partielle</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $facture->statut_paiement }}</span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <!-- Détails de la période -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="bg-light rounded-3 p-3">
                                    <h6 class="fw-bold mb-2 text-primary">
                                        <i class="fa fa-calendar me-2"></i>Période concernée :
                                    </h6>
                                    <p class="mb-0">
                                        Du <strong>{{ $facture->periode_debut->format('d/m/Y') }}</strong> 
                                        au <strong>{{ $facture->periode_fin->format('d/m/Y') }}</strong>
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Tableau des articles -->
                        <div class="table-responsive mb-4">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr class="text-center">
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
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="alert alert-info py-3">
                                    <i class="fa fa-info-circle me-2"></i>
                                    <strong>Informations de paiement :</strong>
                                    <ul class="mb-0 mt-2 small">
                                        <li>Banque : {{ $plateforme->banque ?? 'Banque en ligne' }}</li>
                                        <li>Compte : {{ $plateforme->compte_bancaire ?? 'Veuillez nous contacter' }}</li>
                                        <li>Référence : {{ $facture->numero_facture }}</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Message de bas de page -->
                        <div class="text-center mt-3 pt-3 border-top">
                            <small class="text-muted">
                                Merci de votre confiance. En cas de question, contactez-nous à 
                                <strong>{{ $plateforme->email_support ?? config('mail.from.address') }}</strong>
                            </small>
                        </div>
                    </div>

                    <div class="card-footer bg-light text-center py-2">
                        <small class="text-muted">
                            &copy; {{ date('Y') }} {{ $plateforme->nom ?? config('app.name') }} - Tous droits réservés
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
    /* Boutons */
    .btn-primary {
        background-color: #3454d1;
        border-color: #3454d1;
    }
    .btn-primary:hover {
        background-color: #1e3a8a;
        border-color: #1e3a8a;
    }
    .btn-secondary {
        background-color: #6c757d;
        border-color: #6c757d;
        color: white;
    }
    .btn-secondary:hover {
        background-color: #5a6268;
    }
    .btn-info {
        background-color: #17a2b8;
        border-color: #17a2b8;
        color: white;
    }
    .btn-info:hover {
        background-color: #138496;
    }
    
    /* Badges */
    .badge {
        font-size: 0.75rem;
        padding: 0.35rem 0.65rem;
    }
    .badge.bg-warning {
        background-color: #ffc107 !important;
        color: #212529;
    }
    .badge.bg-success {
        background-color: #28a745 !important;
    }
    .badge.bg-info {
        background-color: #17a2b8 !important;
    }
    .badge.bg-secondary {
        background-color: #6c757d !important;
    }
    
    /* Table */
    .table th, .table td {
        vertical-align: middle;
    }
    .table-light {
        background-color: #f8f9fa;
    }
    .table-active {
        background-color: #e9ecef;
    }
    
    /* Alert */
    .alert-info {
        background-color: #e7f3ff;
        border-color: #b8daff;
        color: #004085;
    }
    
    /* Rounded */
    .rounded-4 {
        border-radius: 1rem;
    }
    .rounded-3 {
        border-radius: 0.75rem;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .container {
            padding-left: 15px;
            padding-right: 15px;
        }
        .card-body {
            padding: 1.5rem;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
        }
        .table th, .table td {
            font-size: 0.8rem;
        }
        .bg-light.rounded-3.p-3 {
            padding: 1rem !important;
        }
        .d-flex.gap-2 {
            gap: 0.5rem !important;
        }
    }
    
    /* Impression */
    @media print {
        .btn, .header-top, .main-menu, .footer-area, .alert, .breadcrumb, .card-header-action, .card-footer {
            display: none !important;
        }
        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .card-header {
            background-color: white !important;
            border-bottom: 1px solid #ddd !important;
        }
        .card-body {
            padding: 1rem !important;
        }
        .btn-primary, .btn-secondary, .btn-info {
            display: none;
        }
        body {
            background-color: white !important;
            margin: 0 !important;
            padding: 0 !important;
        }
        .container {
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .feature-area {
            padding: 0 !important;
        }
    }
</style>