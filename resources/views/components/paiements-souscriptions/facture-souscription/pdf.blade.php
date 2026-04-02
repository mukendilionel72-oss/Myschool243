@extends('base-super-admin')

@section('title')
    Facture {{ $facture->numero_facture }} - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Facture {{ $facture->numero_facture }}</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.factures.index') }}">Factures</a></li>
                        <li class="breadcrumb-item active">Facture {{ $facture->numero_facture }}</li>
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
                        <div class="card stretch stretch-full">
                            <div class="card-header bg-white border-bottom">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5 class="card-title mb-0">
                                        <i class="feather-file-text me-2 text-primary"></i>
                                        Facture {{ $facture->numero_facture }}
                                    </h5>
                                    <div>
                                        <a href="{{ route('dashboard.super-admin.factures.download', $facture->id) }}" 
                                           class="btn btn-sm btn-primary me-2">
                                            <i class="feather-download me-1"></i>Télécharger PDF
                                        </a>
                                        <a href="javascript:void(0);" onclick="window.print();" class="btn btn-sm btn-secondary">
                                            <i class="feather-printer me-1"></i>Imprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                @php
                                    use Carbon\Carbon;
                                    
                                    $dateFacture = isset($facture->date_facture) ? Carbon::parse($facture->date_facture) : now();
                                    $dateEcheance = isset($facture->date_echeance) ? Carbon::parse($facture->date_echeance) : now()->addDays(15);
                                    $datePaiement = isset($facture->date_paiement) ? Carbon::parse($facture->date_paiement) : null;
                                    
                                    $estPayee = $facture->statut_paiement == 'payee';
                                    $estImpayee = $facture->statut_paiement == 'impayee';
                                    $estAnnulee = $facture->statut_paiement == 'annulee';
                                    $estEnRetard = $estImpayee && $dateEcheance->isPast();
                                    
                                    $etablissement = $facture->etablissement;
                                    $souscription = $facture->souscription;
                                    $plan = $souscription?->plan;
                                    $devise = $facture->devise->code ?? 'CDF';
                                    
                                    // Informations établissement
                                    $nomEtablissement = $etablissement->nom ?? 'Établissement';
                                    $sigle = $etablissement->sigle ?? '';
                                    $agrement = $etablissement->numero_agrement ?? 'N° Agrément non renseigné';
                                    $adresse = $etablissement->adresse ?? '';
                                    $commune = $etablissement->commune ?? '';
                                    $quartier = $etablissement->quartier ?? '';
                                    $telephone = $etablissement->telephone ?? '';
                                    $email = $etablissement->email ?? '';
                                    
                                    // Adresse complète
                                    $adresseComplete = $adresse;
                                    if ($quartier && $adresse) $adresseComplete .= ', ' . $quartier;
                                    elseif ($quartier) $adresseComplete = $quartier;
                                    if ($commune && $adresseComplete) $adresseComplete .= ', ' . $commune;
                                    elseif ($commune) $adresseComplete = $commune;
                                    
                                    // Montants
                                    $montantHT = $facture->montant_ht ?? $facture->montant_ttc;
                                    $montantTVA = $facture->montant_tva ?? 0;
                                    $montantTTC = $facture->montant_ttc;
                                    $tauxTVA = $facture->taux_tva ?? 18;
                                    
                                    // Période
                                    $periodeDebut = isset($facture->periode_debut) ? Carbon::parse($facture->periode_debut) : null;
                                    $periodeFin = isset($facture->periode_fin) ? Carbon::parse($facture->periode_fin) : null;
                                    
                                    // Mode de paiement en français
                                    $modePaiementFr = [
                                        'carte_bancaire' => 'Carte bancaire',
                                        'virement' => 'Virement bancaire',
                                        'mobile_money' => 'Mobile Money',
                                        'cash' => 'Espèces',
                                        'prelevement' => 'Prélèvement automatique'
                                    ][$facture->mode_paiement] ?? $facture->mode_paiement;
                                @endphp

                                <!-- EN-TÊTE DE LA FACTURE -->
                                <div class="text-center mb-4 pb-3 border-bottom">
                                    <h2 class="fw-bold mb-1">{{ strtoupper($nomEtablissement) }}</h2>
                                    @if($sigle)
                                        <h4 class="text-muted mb-2">({{ $sigle }})</h4>
                                    @endif
                                    <div class="text-muted small">N° Agrément: {{ $agrement }}</div>
                                    <div class="text-muted small">{{ $adresseComplete ?: 'Adresse non renseignée' }}</div>
                                    @if($telephone || $email)
                                        <div class="text-muted small">
                                            @if($telephone)📞 {{ $telephone }} @endif
                                            @if($telephone && $email) | @endif
                                            @if($email)✉ {{ $email }} @endif
                                        </div>
                                    @endif
                                </div>

                                <!-- STATUT -->
                                <div class="text-center mb-4">
                                    @if($estPayee && $datePaiement)
                                        <div class="alert alert-success py-2">
                                            <i class="feather-check-circle me-2"></i>
                                            <strong>FACTURE PAYÉE</strong> - Régularisée le {{ $datePaiement->format('d/m/Y') }}
                                        </div>
                                    @elseif($estPayee)
                                        <div class="alert alert-success py-2">
                                            <i class="feather-check-circle me-2"></i>
                                            <strong>FACTURE PAYÉE</strong>
                                        </div>
                                    @elseif($estAnnulee)
                                        <div class="alert alert-secondary py-2">
                                            <i class="feather-x-circle me-2"></i>
                                            <strong>FACTURE ANNULÉE</strong>
                                        </div>
                                    @elseif($estEnRetard)
                                        <div class="alert alert-warning py-2">
                                            <i class="feather-alert-triangle me-2"></i>
                                            <strong>FACTURE EN RETARD</strong> - Échéance dépassée
                                        </div>
                                    @else
                                        <div class="alert alert-danger py-2">
                                            <i class="feather-alert-circle me-2"></i>
                                            <strong>FACTURE IMPAYÉE</strong> - À régler avant le {{ $dateEcheance->format('d/m/Y') }}
                                        </div>
                                    @endif
                                </div>

                                <!-- INFOS FACTURE -->
                                <div class="row mb-4">
                                    <div class="col-md-4">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted text-uppercase">N° Facture</div>
                                            <div class="fw-bold fs-5">{{ $facture->numero_facture }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted text-uppercase">Date d'émission</div>
                                            <div class="fw-bold">{{ $dateFacture->format('d/m/Y') }}</div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="border rounded p-3 bg-light">
                                            <div class="small text-muted text-uppercase">Date d'échéance</div>
                                            <div class="fw-bold {{ $estEnRetard ? 'text-danger' : '' }}">
                                                {{ $dateEcheance->format('d/m/Y') }}
                                                @if($estEnRetard)
                                                    <span class="badge bg-danger ms-1">En retard</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- INFORMATIONS CLIENT -->
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3 pb-2 border-bottom">
                                        <i class="feather-building me-2 text-primary"></i>INFORMATIONS CLIENT
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <span class="text-muted small">Établissement :</span>
                                                <div class="fw-bold">{{ $nomEtablissement }}</div>
                                            </div>
                                            @if($adresseComplete)
                                            <div class="mb-2">
                                                <span class="text-muted small">Adresse :</span>
                                                <div>{{ $adresseComplete }}</div>
                                            </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            @if($telephone)
                                            <div class="mb-2">
                                                <span class="text-muted small">Téléphone :</span>
                                                <div>{{ $telephone }}</div>
                                            </div>
                                            @endif
                                            @if($email)
                                            <div class="mb-2">
                                                <span class="text-muted small">Email :</span>
                                                <div>{{ $email }}</div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- DÉTAILS ABONNEMENT -->
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3 pb-2 border-bottom">
                                        <i class="feather-file-text me-2 text-primary"></i>DÉTAILS DE L'ABONNEMENT
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <span class="text-muted small">N° Souscription :</span>
                                                <div class="fw-bold">{{ $souscription?->numero_souscription ?? 'N/A' }}</div>
                                            </div>
                                            <div class="mb-2">
                                                <span class="text-muted small">Plan :</span>
                                                <div>{{ $plan?->nom_plan ?? 'N/A' }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-2">
                                                <span class="text-muted small">Fréquence :</span>
                                                <div>{{ $souscription?->mode_paiement == 'annuel' ? 'Annuel' : 'Mensuel' }}</div>
                                            </div>
                                            <div class="mb-2">
                                                <span class="text-muted small">Auto-renouvellement :</span>
                                                <div>
                                                    @if($souscription?->auto_renouvellement)
                                                        <span class="badge bg-success">Actif</span>
                                                    @else
                                                        <span class="badge bg-secondary">Inactif</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                        @if($periodeDebut && $periodeFin)
                                        <div class="col-12 mt-2">
                                            <div class="mb-2">
                                                <span class="text-muted small">Période facturée :</span>
                                                <div class="fw-bold">{{ $periodeDebut->format('d/m/Y') }} - {{ $periodeFin->format('d/m/Y') }}</div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- TABLEAU DES ARTICLES -->
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3 pb-2 border-bottom">
                                        <i class="feather-list me-2 text-primary"></i>DÉTAIL DE LA FACTURE
                                    </h6>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead class="table-light">
                                                <tr>
                                                    <th style="width: 60%;">Désignation</th>
                                                    <th class="text-end" style="width: 20%;">Montant HT</th>
                                                    <th class="text-end" style="width: 20%;">Montant TTC</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <strong>{{ $plan?->nom_plan ?? 'Abonnement' }}</strong><br>
                                                        @if($periodeDebut && $periodeFin)
                                                            <small class="text-muted">{{ $periodeDebut->format('d/m/Y') }} - {{ $periodeFin->format('d/m/Y') }}</small>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">{{ number_format($montantHT, 0, ',', ' ') }} {{ $devise }}</td>
                                                    <td class="text-end">{{ number_format($montantTTC, 0, ',', ' ') }} {{ $devise }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- TOTAUX -->
                                <div class="row justify-content-end mb-4">
                                    <div class="col-md-5">
                                        <table class="table table-sm">
                                            <tr>
                                                <td class="border-0 text-muted">Montant HT :</td>
                                                <td class="border-0 text-end">{{ number_format($montantHT, 0, ',', ' ') }} {{ $devise }}</td>
                                            </tr>
                                            @if($montantTVA > 0)
                                            <tr>
                                                <td class="border-0 text-muted">TVA ({{ $tauxTVA }}%) :</td>
                                                <td class="border-0 text-end">{{ number_format($montantTVA, 0, ',', ' ') }} {{ $devise }}</td>
                                            </tr>
                                            @endif
                                            <tr class="fw-bold">
                                                <td class="border-0">TOTAL TTC :</td>
                                                <td class="border-0 text-end text-primary fs-5">{{ number_format($montantTTC, 0, ',', ' ') }} {{ $devise }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                <!-- INFORMATIONS DE PAIEMENT -->
                                @if($estPayee && $datePaiement)
                                <div class="mb-4">
                                    <h6 class="fw-bold mb-3 pb-2 border-bottom">
                                        <i class="feather-credit-card me-2 text-primary"></i>INFORMATIONS DE PAIEMENT
                                    </h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-2">
                                                <span class="text-muted small">Date de paiement :</span>
                                                <div class="fw-bold">{{ $datePaiement->format('d/m/Y H:i') }}</div>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-2">
                                                <span class="text-muted small">Mode de paiement :</span>
                                                <div>{{ $modePaiementFr ?: 'Non renseigné' }}</div>
                                            </div>
                                        </div>
                                        @if($facture->transaction_id)
                                        <div class="col-md-4">
                                            <div class="mb-2">
                                                <span class="text-muted small">Référence transaction :</span>
                                                <div>{{ $facture->transaction_id }}</div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                @endif

                                <!-- MENTION NON REMBOURSABLE -->
                                <div class="alert alert-warning py-2 text-center mb-4">
                                    ⚠️ LES FACTURES PAYÉES NE SONT PAS REMBOURSABLES ⚠️
                                </div>

                                <!-- SIGNATURES -->
                                <div class="row mt-4 pt-3 border-top">
                                    <div class="col-md-6 text-center">
                                        <div class="border-top pt-2 d-inline-block" style="width: 80%;">
                                            <small class="text-muted">Signature du responsable</small>
                                        </div>
                                    </div>
                                    <div class="col-md-6 text-center">
                                        <div class="border-top pt-2 d-inline-block" style="width: 80%;">
                                            <small class="text-muted">Cachet de l'établissement</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- MENTIONS LÉGALES -->
                                <div class="small text-muted text-center mt-4 pt-3 border-top">
                                    <strong>MENTIONS LÉGALES</strong><br>
                                    Facture émise le {{ $dateFacture->format('d/m/Y à H:i') }}. Conformément aux conditions générales de vente, 
                                    tout paiement non effectué à la date d'échéance peut entraîner la suspension de l'accès aux services.
                                    En cas de litige, seul le tribunal compétent de Kinshasa est habilité à juger.
                                </div>

                                <!-- CRÉDIT -->
                                <div class="text-center small text-muted mt-3 pt-2 border-top">
                                    © <strong>SMARTCONCEPTION</strong> · Solution de gestion scolaire · {{ now()->format('Y') }}
                                </div>
                            </div>
                        </div>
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
        @media print {
            .page-header, .breadcrumb, .card-header .btn, .card-footer, .main-footer, .nxl-navigation, .page-header-right, .btn-close {
                display: none !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
            .card-body {
                padding: 0 !important;
            }
            body {
                background: white !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            .alert {
                border: 1px solid #ddd !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
        
        .table-bordered th, .table-bordered td {
            border: 1px solid #dee2e6;
        }
        
        .table-light th {
            background-color: #f8f9fa;
        }
        
        .bg-light {
            background-color: #f8f9fa !important;
        }
        
        .border-bottom {
            border-bottom: 1px solid #dee2e6 !important;
        }
        
        .border-top {
            border-top: 1px solid #dee2e6 !important;
        }
    </style>
@endpush