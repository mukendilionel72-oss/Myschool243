<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification de reçu - SchoolApp RDC</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .verification-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            max-width: 600px;
            width: 100%;
            overflow: hidden;
            animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 600;
        }
        
        .header .subtitle {
            margin-top: 10px;
            font-size: 14px;
            opacity: 0.9;
        }
        
        .verified-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            margin-top: 15px;
        }
        
        .content {
            padding: 30px;
        }
        
        .section {
            margin-bottom: 25px;
            border-bottom: 1px solid #e0e0e0;
            padding-bottom: 20px;
        }
        
        .section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .section-title i {
            margin-right: 10px;
            color: #667eea;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }
        
        .info-item {
            background: #f8f9fa;
            padding: 12px;
            border-radius: 10px;
        }
        
        .info-label {
            font-size: 11px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            word-break: break-word;
        }
        
        .montant-valeur {
            color: #28a745;
            font-size: 20px;
        }
        
        .status-badge {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 14px;
        }
        
        .status-valide {
            background: #d4edda;
            color: #155724;
        }
        
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e0e0e0;
        }
        
        .footer small {
            color: #666;
            font-size: 11px;
        }
        
        .qr-info {
            text-align: center;
            margin-top: 20px;
            padding: 15px;
            background: #e3f2fd;
            border-radius: 10px;
        }
        
        .qr-info i {
            color: #2196f3;
            margin-right: 5px;
        }
        
        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .header h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="verification-card">
        <div class="header">
            <h1>🔍 VÉRIFICATION DE REÇU</h1>
            <div class="subtitle">Document authentique émis par SchoolApp RDC</div>
            <div class="verified-badge">
                ✓ CERTIFIÉ AUTHENTIQUE
            </div>
        </div>
        
        <div class="content">
            <!-- ÉTABLISSEMENT -->
            <div class="section">
                <div class="section-title">
                    <i>🏫</i> Établissement scolaire
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nom</div>
                        <div class="info-value">{{ $paiement->etablissement->nom ?? 'Complexe Scolaire Excellence' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">N° Agrément</div>
                        <div class="info-value">{{ $paiement->etablissement->numero_agrement ?? 'N44-02-K15-2027' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- ÉLÈVE -->
            <div class="section">
                <div class="section-title">
                    <i>👨‍🎓</i> Élève
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Nom complet</div>
                        <div class="info-value">{{ $paiement->eleve->inscription->nom_complet_eleve ?? 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Code élève</div>
                        <div class="info-value">{{ $paiement->eleve->matricule ?? 'N/A' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Classe</div>
                        <div class="info-value">
                            {{ $paiement->eleve->classe->nom ?? '' }}
                            @if($paiement->eleve->classe->option)
                                - {{ $paiement->eleve->classe->option->nom_option }}
                            @endif
                            @if($paiement->eleve->classe->section)
                                ({{ $paiement->eleve->classe->section->nom_section }})
                            @endif
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Genre</div>
                        <div class="info-value">{{ $paiement->eleve->inscription->sexe_eleve ?? 'N/A' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- PAIEMENT -->
            <div class="section">
                <div class="section-title">
                    <i>💰</i> Détails du paiement
                </div>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">N° Reçu</div>
                        <div class="info-value">{{ $paiement->numero_recu ?? 'R' . date('Ymd') . '-' . str_pad($paiement->id, 6, '0', STR_PAD_LEFT) }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date de paiement</div>
                        <div class="info-value">{{ $paiement->date_paiement->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Motif</div>
                        <div class="info-value">{{ $paiement->frscolaire->designation ?? $paiement->motif ?? 'Paiement scolaire' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Tranche</div>
                        <div class="info-value">
                            @php
                                $type_tranche = $paiement->frscolaire->type_tranche ?? '';
                                switch($type_tranche) {
                                    case 'tranche1': echo 'Tranche 1'; break;
                                    case 'tranche2': echo 'Tranche 2'; break;
                                    case 'tranche3': echo 'Tranche 3'; break;
                                    case 'unique': echo 'Frais unique'; break;
                                    default: echo '-';
                                }
                            @endphp
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Montant payé</div>
                        <div class="info-value montant-valeur">{{ number_format($paiement->montant_paye, 0, ',', ' ') }} {{ $paiement->devise->code ?? 'FC' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Reste à payer</div>
                        <div class="info-value">{{ number_format($paiement->reste_a_payer, 0, ',', ' ') }} {{ $paiement->devise->code ?? 'FC' }}</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Statut</div>
                        <div class="info-value">
                            @php
                                $statutColor = $paiement->statut == 'complet' ? 'status-valide' : 'bg-warning';
                            @endphp
                            <span class="status-badge {{ $statutColor }}">
                                {{ ucfirst($paiement->statut) }}
                            </span>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Année scolaire</div>
                        <div class="info-value">{{ $paiement->annees_scolaire->annee ?? '2026-2027' }}</div>
                    </div>
                </div>
            </div>
            
            <!-- PERCEPTEUR -->
            <div class="section">
                <div class="section-title">
                    <i>👤</i> Percepteur
                </div>
                <div class="info-item" style="grid-column: span 2;">
                    <div class="info-label">Agent ayant enregistré le paiement</div>
                    <div class="info-value">
                        @php
                            $percepteur = 'Administrateur';
                            if (isset($user) && $user) {
                                if ($user->personne && $user->personne->nom_complet) {
                                    $percepteur = $user->personne->nom_complet;
                                } elseif ($user->name) {
                                    $percepteur = $user->name;
                                }
                            }
                        @endphp
                        {{ $percepteur }}
                    </div>
                </div>
            </div>
            
            <div class="qr-info">
                <i>📱</i> Ce document a été vérifié électroniquement. 
                Scannez le QR code sur le reçu physique pour réafficher cette page.
            </div>
        </div>
        
        <div class="footer">
            <small>
                Document vérifié le {{ now()->format('d/m/Y à H:i:s') }} · 
                Référence unique: {{ $paiement->numero_recu ?? $paiement->id }}<br>
                © SmartConception - Solution de gestion scolaire
            </small>
        </div>
    </div>
</body>
</html>