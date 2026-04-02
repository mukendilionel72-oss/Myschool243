{{-- resources/views/components/etablissements/factures/verification.blade.php --}}

@extends('base')

@section('title')
    Vérification de facture - {{ $facture->numero_facture }} | {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('styles')
    <style>
        .verification-card {
            max-width: 500px;
            margin: 50px auto;
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        
        .verification-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a2a3a 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .verification-header .icon {
            font-size: 64px;
            margin-bottom: 15px;
        }
        
        .verification-header h2 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .verification-header p {
            margin: 10px 0 0;
            opacity: 0.9;
            font-size: 14px;
        }
        
        .verification-body {
            padding: 30px;
            background: white;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e9ecef;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #6c757d;
            font-size: 14px;
        }
        
        .info-value {
            font-weight: 600;
            color: #2c3e50;
            font-size: 14px;
            text-align: right;
        }
        
        .badge-status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-payee {
            background-color: #d4edda;
            color: #155724;
        }
        
        .badge-impayee {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .badge-retard {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .signature-block {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #e9ecef;
            text-align: center;
        }
        
        .signature-line {
            width: 200px;
            border-top: 1px solid #000;
            margin: 10px auto 5px;
        }
        
        .footer-note {
            background-color: #f8f9fa;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #6c757d;
        }
        
        .btn-back {
            background-color: #2c3e50;
            color: white;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            display: inline-block;
            margin-top: 15px;
        }
        
        .btn-back:hover {
            background-color: #1a2a3a;
            color: white;
        }
        
        .qr-code-section {
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 12px;
        }
        
        .qr-code-section img {
            max-width: 120px;
            height: auto;
            margin-bottom: 10px;
        }
        
        .security-stamp {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #28a745;
        }
        
        @media print {
            .no-print {
                display: none;
            }
            
            .verification-card {
                box-shadow: none;
                margin: 0;
            }
            
            .verification-header {
                background: #2c3e50;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <div class="verification-card">
            <!-- En-tête -->
            <div class="verification-header">
                <div class="icon">
                    @php
                        $estPayee = $facture->statut_paiement == 'payee';
                        $estImpayee = $facture->statut_paiement == 'impayee';
                        $estEnRetard = $estImpayee && \Carbon\Carbon::parse($facture->date_echeance)->isPast();
                    @endphp
                    
                    @if($estPayee)
                        <i class="feather-check-circle"></i>
                    @elseif($estEnRetard)
                        <i class="feather-alert-triangle"></i>
                    @else
                        <i class="feather-clock"></i>
                    @endif
                </div>
                <h2>Vérification de facture</h2>
                <p>{{ $plateforme->nom ?? 'SchoolApp RDC' }} - Document officiel</p>
            </div>
            
            <!-- Corps -->
            <div class="verification-body">
                <!-- Informations principales -->
                <div class="info-row">
                    <span class="info-label">Numéro de facture</span>
                    <span class="info-value">{{ $facture->numero_facture }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Statut</span>
                    <span class="info-value">
                        <span class="badge-status 
                            @if($estPayee) badge-payee
                            @elseif($estEnRetard) badge-retard
                            @else badge-impayee
                            @endif">
                            @if($estPayee) ✓ Payée
                            @elseif($estEnRetard) ⚠ En retard
                            @else ✗ Impayée
                            @endif
                        </span>
                    </span>
                </div>
                
                <!-- Montant -->
                <div class="info-row">
                    <span class="info-label">Montant</span>
                    <span class="info-value">
                        <strong>{{ number_format($facture->montant_ttc, 0, ',', ' ') }} {{ $facture->devise->code ?? 'CDF' }}</strong>
                    </span>
                </div>
                
                <!-- Dates -->
                <div class="info-row">
                    <span class="info-label">Date d'émission</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</span>
                </div>
                
                <div class="info-row">
                    <span class="info-label">Date d'échéance</span>
                    <span class="info-value">
                        {{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}
                        @if($estEnRetard)
                            <span class="text-danger ms-2">(En retard)</span>
                        @endif
                    </span>
                </div>
                
                <!-- Période -->
                <div class="info-row">
                    <span class="info-label">Période facturée</span>
                    <span class="info-value">
                        {{ \Carbon\Carbon::parse($facture->periode_debut)->format('d/m/Y') }} - 
                        {{ \Carbon\Carbon::parse($facture->periode_fin)->format('d/m/Y') }}
                    </span>
                </div>
                
                <!-- Établissement -->
                <div class="info-row">
                    <span class="info-label">Établissement</span>
                    <span class="info-value">
                        {{ $facture->etablissement->nom ?? 'N/A' }}
                        @if($facture->etablissement && $facture->etablissement->sigle)
                            <br><small class="text-muted">{{ $facture->etablissement->sigle }}</small>
                        @endif
                    </span>
                </div>
                
                <!-- Plan -->
                <div class="info-row">
                    <span class="info-label">Plan souscrit</span>
                    <span class="info-value">{{ $facture->souscription->plan->nom_plan ?? 'N/A' }}</span>
                </div>
                
                <!-- Paiement si payée -->
                @if($estPayee && $facture->date_paiement)
                <div class="info-row">
                    <span class="info-label">Date de paiement</span>
                    <span class="info-value">{{ \Carbon\Carbon::parse($facture->date_paiement)->format('d/m/Y H:i') }}</span>
                </div>
                
                @if($facture->mode_paiement)
                <div class="info-row">
                    <span class="info-label">Mode de paiement</span>
                    <span class="info-value">
                        @php
                            $modeLabels = [
                                'carte_bancaire' => 'Carte bancaire',
                                'virement' => 'Virement',
                                'mobile_money' => 'Mobile Money',
                                'cash' => 'Espèces',
                                'prelevement' => 'Prélèvement'
                            ];
                        @endphp
                        {{ $modeLabels[$facture->mode_paiement] ?? $facture->mode_paiement }}
                    </span>
                </div>
                @endif
                
                @if($facture->transaction_id)
                <div class="info-row">
                    <span class="info-label">Référence transaction</span>
                    <span class="info-value">{{ $facture->transaction_id }}</span>
                </div>
                @endif
                @endif
                
                <!-- QR Code -->
                @php
                    use chillerlan\QRCode\QRCode;
                    use chillerlan\QRCode\QROptions;
                    
                    $urlVerification = route('admin.factures-souscription.verifier', $facture->id);
                    $qrImage = null;
                    try {
                        $options = new QROptions([
                            'version' => 5,
                            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                            'eccLevel' => QRCode::ECC_M,
                            'scale' => 4,
                            'imageBase64' => true,
                            'addQuietzone' => true,
                        ]);
                        $qrcode = new QRCode($options);
                        $qrImage = $qrcode->render($urlVerification);
                    } catch (\Exception $e) {
                        $qrImage = null;
                    }
                @endphp
                
                @if($qrImage)
                <div class="qr-code-section">
                    <img src="{{ $qrImage }}" alt="QR Code de vérification">
                    <div class="security-stamp">
                        <i class="feather-shield"></i> Document authentifié
                    </div>
                </div>
                @endif
                
                <!-- Signature électronique -->
                <div class="signature-block">
                    <div class="signature-line"></div>
                    <small>Signature électronique valide</small>
                    <div class="mt-2">
                        <small class="text-muted">Date de vérification: {{ now()->format('d/m/Y H:i:s') }}</small>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="footer-note">
                <i class="feather-lock me-1"></i>
                Ce document est une preuve de paiement officielle.<br>
                En cas de litige, veuillez conserver cette facture.
            </div>
            
            <!-- Bouton retour -->
            <div class="text-center p-4 no-print">
                <a href="{{ route('admin.factures-souscription.index') }}" class="btn-back">
                    <i class="feather-arrow-left me-2"></i>Retour à mes factures
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Option d'impression
        $(document).ready(function() {
            // Ajouter un bouton d'impression si nécessaire
            $('.verification-card').append(`
                <div class="text-center pb-3 no-print">
                    <button onclick="window.print();" class="btn btn-outline-secondary btn-sm">
                        <i class="feather-printer me-1"></i>Imprimer
                    </button>
                </div>
            `);
        });
    </script>
@endpush