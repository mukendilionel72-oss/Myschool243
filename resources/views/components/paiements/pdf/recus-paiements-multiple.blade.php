@php
    use Carbon\Carbon;
    use chillerlan\QRCode\QRCode;
    use chillerlan\QRCode\QROptions;
    
    // ✅ Les paiements sont déjà triés par date_paiement et id dans le contrôleur
    $paiementsTries = $paiements;
@endphp

<style>
    /* Styles pour l'aperçu dans le modal */
    .recus-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 20px;
        padding: 10px;
    }
    
    .recu-preview-card {
        font-family: 'Arial', 'Helvetica', sans-serif;
        background: white;
        border: 1px solid #333;
        border-radius: 6px;
        padding: 12px;
        margin-bottom: 15px;
        width: 100%;
        max-width: 80mm;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        page-break-after: always;
        page-break-inside: avoid;
        overflow: visible;
    }
    
    /* EN-TÊTE AVEC INFOS ÉTABLISSEMENT */
    .recu-header {
        text-align: center;
        margin-bottom: 8px;
        padding-bottom: 5px;
        border-bottom: 2px solid #000;
    }
    
    .recu-header h3 {
        font-size: 14px;
        font-weight: bold;
        margin: 0 0 3px 0;
        text-transform: uppercase;
    }
    
    .recu-header .agrement {
        font-weight: bold;
        font-size: 10px;
        margin: 2px 0;
    }
    
    .recu-header .adresse {
        font-size: 9px;
        margin: 1px 0;
    }
    
    .recu-header .telephone {
        font-size: 9px;
        margin: 1px 0;
    }
    
    .recu-header .percepteur {
        font-size: 9px;
        margin: 2px 0;
        font-style: italic;
        font-weight: bold;
        background-color: #f0f0f0;
        padding: 2px 5px;
        border-radius: 3px;
    }
    
    .recu-mention {
        text-align: center;
        font-size: 8px;
        margin: 5px 0;
        font-style: italic;
        border-bottom: 1px dashed #000;
        padding-bottom: 3px;
        font-weight: 500;
    }
    
    .recu-date-info {
        display: flex;
        justify-content: space-between;
        margin: 8px 0;
        font-size: 10px;
        font-weight: bold;
        background-color: #f2f2f2;
        padding: 4px 6px;
        border-radius: 4px;
    }
    
    /* Styles des sections */
    .section-title {
        font-weight: bold;
        font-size: 11px;
        margin: 8px 0 4px 0;
        text-align: center;
        text-transform: uppercase;
        border-bottom: 2px solid #000;
        padding-bottom: 2px;
        background-color: #f0f0f0;
        padding: 3px;
    }
    
    .info-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 3px;
    }
    
    .info-item {
        width: 48%;
        margin-bottom: 4px;
        display: flex;
        flex-direction: column;
    }
    
    .info-item-full {
        width: 100%;
        margin-bottom: 4px;
        display: flex;
        flex-direction: column;
    }
    
    .info-label {
        font-weight: bold;
        font-size: 8px;
        color: #333;
        text-transform: uppercase;
    }
    
    .info-value {
        border-bottom: 1px solid #999;
        padding: 2px 0;
        font-size: 9px;
        min-height: 16px;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    
    .separator-line {
        border-top: 1px dashed #666;
        margin: 5px 0;
    }
    
    .recu-operation {
        margin: 8px 0;
        border: 1px solid #000;
        background-color: #fff;
    }
    
    .recu-operation-header {
        background-color: #000;
        color: white;
        text-align: center;
        font-weight: bold;
        padding: 4px;
        font-size: 11px;
        text-transform: uppercase;
    }
    
    .recu-operation-row {
        display: flex;
        border-bottom: 1px dotted #000;
    }
    
    .recu-operation-row:last-child {
        border-bottom: none;
    }
    
    .recu-operation-label {
        width: 40%;
        padding: 4px 4px;
        font-weight: bold;
        font-size: 10px;
        background-color: #f0f0f0;
    }
    
    .recu-operation-value {
        width: 60%;
        padding: 4px 4px;
        text-align: right;
        font-size: 11px;
        font-weight: bold;
    }
    
    .recu-table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0;
        font-size: 8px;
        border: 1px solid #000;
        table-layout: fixed;
    }
    
    .recu-table th {
        background-color: #000;
        color: white;
        padding: 4px 2px;
        text-align: center;
        font-size: 7px;
        text-transform: uppercase;
        border: 1px solid #000;
    }
    
    .recu-table td {
        border: 1px solid #000;
        padding: 4px 2px;
        text-align: center;
        font-size: 8px;
        background-color: #fff;
        font-weight: 500;
        word-wrap: break-word;
    }
    
    .recu-table .montant {
        text-align: right;
        font-weight: bold;
        padding-right: 4px;
    }
    
    .recu-signatures {
        display: flex;
        justify-content: space-between;
        margin: 12px 0 8px 0;
    }
    
    .recu-signature-box {
        width: 45%;
        text-align: center;
    }
    
    .recu-signature-line {
        border-top: 1px solid #000;
        margin-top: 18px;
        padding-top: 3px;
        font-size: 8px;
        font-weight: bold;
    }
    
    /* Style pour le QR Code */
    .recu-qrcode {
        text-align: center;
        margin: 6px 0 3px 0;
        border-top: 1px dashed #000;
        border-bottom: 1px dashed #000;
        padding: 6px 0;
        background-color: #f9f9f9;
    }
    
    .recu-qrcode img {
        display: block;
        margin: 0 auto;
        max-width: 40%;
        height: auto;
    }
    
    .recu-qrcode .qrcode-hint {
        font-size: 6px;
        margin-top: 3px;
        color: #444;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .recu-qrcode .qrcode-validite {
        font-size: 5px;
        color: #666;
        margin-top: 2px;
        font-style: italic;
    }
    
    .non-remboursable {
        text-align: center;
        font-size: 8px;
        font-weight: bold;
        margin: 6px 0;
        font-style: italic;
        background-color: #f2f2f2;
        padding: 2px;
        border-radius: 3px;
    }
    
    /* Style pour la signature du concepteur */
    .concepteur-credit {
        text-align: center;
        font-size: 7px;
        margin-top: 5px;
        padding: 3px 0 2px 0;
        border-top: 1px solid #333;
        color: #000;
        font-weight: 500;
        background-color: #f9f9f9;
        border-radius: 3px;
    }
    
    .concepteur-credit strong {
        color: #000;
        font-weight: bold;
        font-size: 8px;
    }
    
    /* Empêcher la coupure des tableaux */
    .recu-table {
        page-break-inside: avoid;
    }
    
    /* Assurer que le contenu reste dans les limites */
    * {
        box-sizing: border-box;
    }
    
    /* ===== STYLES D'IMPRESSION POUR LA QUALITÉ ===== */
    @media print {
        body {
            margin: 0;
            padding: 0;
            background: white;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .recu-preview-card {
            box-shadow: none;
            border: 1px solid #000;
            margin: 0 auto;
            page-break-after: always;
            page-break-inside: avoid;
        }
        
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            text-rendering: optimizeLegibility;
        }
        
        img, svg {
            max-width: 100% !important;
            height: auto !important;
        }
    }
</style>

<div class="recus-container">
    @foreach($paiementsTries as $index => $paiement)
        @php
            // ✅ LOG AU TOUT DÉBUT - POUR VOIR CE QUE LA VUE REÇOIT
            \Log::info('📄 VUE REÇU - Paiement #' . $paiement->id, [
                'reste_calcule' => $paiement->reste_calcule ?? 'NON DÉFINI',
                'reste_a_payer' => $paiement->reste_a_payer,
                'montant' => $paiement->montant_paye,
                'total_frais' => $paiement->montant_total_frais ?? 'NON DÉFINI'
            ]);
            
            // ===== PERCEPTEUR - RÉCUPÉRATION DEPUIS LA PERSONNE =====
            $percepteurNom = $percepteurNom ?? 'Administrateur';
            
            // Données de l'élève - Construction de la classe avec option + section
            $classeBase = $paiement->eleve->classe->nom ?? '__________';
            $optionNom = $paiement->eleve->classe->option->nom_option ?? '';
            $sectionNom = $paiement->eleve->classe->section->nom_section ?? $paiement->eleve->classe->section->nom ?? '';
            
            // Construction du nom complet de la classe: Classe - Option (Section)
            $classeComplet = $classeBase;
            if ($optionNom) {
                $classeComplet .= ' - ' . $optionNom;
            }
            if ($sectionNom) {
                $classeComplet .= ' (' . $sectionNom . ')';
            }
            
            $numeroRecu = $paiement->numero_recu ?? '__________';
            $anneeScolaire = $paiement->annees_scolaire->annee ?? $paiement->annees_scolaire->code ?? '__________';
            $nomComplet = $paiement->eleve->inscription->nom_complet_eleve ?? $paiement->eleve->nom ?? '__________';
            $codeEleve = $paiement->eleve->matricule ?? '__________';
            $genre = $paiement->eleve->inscription->sexe_eleve ?? '';
            
            // Données de l'établissement (pour l'en-tête)
            $nomEtablissement = $etablissement->nom ?? 'COMPLEXE SCOLAIRE EXCELLENCE';
            $agrement = $etablissement->numero_agrement ?? 'N44-02-K15-2027';
            $adresse = $etablissement->adresse ?? '123 Avenue de l\'Éducation';
            $commune = $etablissement->commune ?? 'Kinshasa';
            $quartier = $etablissement->quartier ?? 'Mont-ngafula';
            $telephone = $etablissement->telephone ?? '+243 81 123 4567';
            $email = $etablissement->email ?? 'info@ecole.cd';
            $sigle = $etablissement->sigle ?? '';
            
            // Adresse complète
            $adresseComplete = $adresse;
            if ($quartier) {
                $adresseComplete .= ', Quartier ' . $quartier;
            }
            if ($commune) {
                $adresseComplete .= ', Commune ' . $commune;
            }
            
            // ✅ Données de paiement avec valeurs recalculées depuis le contrôleur
            $montant = $paiement->montant_paye;
            $reste = $paiement->reste_calcule ?? $paiement->reste_a_payer ?? 0;
            $devise = $paiement->devise->code ?? 'USD';
            $statutReel = $paiement->statut_reel ?? $paiement->statut ?? 'complet';
            $montantTotalFrais = $paiement->montant_total_frais ?? ($montant + $reste);
            
            // Récupération du motif et de la tranche
            $motif = '';
            $tranche = '';
            
            if ($paiement->frscolaire) {
                // Motif = désignation du frais
                $motif = $paiement->frscolaire->designation ?? 'Frais Scolaire';
                
                // Récupérer le type_tranche depuis la table frscolaire
                $type_tranche = $paiement->frscolaire->type_tranche ?? '';
                
                // Formater l'affichage de la tranche
                switch($type_tranche) {
                    case 'tranche1': $tranche = 'Tranche 1'; break;
                    case 'tranche2': $tranche = 'Tranche 2'; break;
                    case 'tranche3': $tranche = 'Tranche 3'; break;
                    case 'tranche4': $tranche = 'Tranche 4'; break;
                    case 'tranche5': $tranche = 'Tranche 5'; break;
                    case 'tranche6': $tranche = 'Tranche 6'; break;
                    case 'tranche7': $tranche = 'Tranche 7'; break;
                    case 'tranche8': $tranche = 'Tranche 8'; break;
                    case 'tranche9': $tranche = 'Tranche 9'; break;
                    case 'tranche10': $tranche = 'Tranche 10'; break;
                    case 'unique': $tranche = 'Frais Unique'; break;
                    default: $tranche = '';
                }
            } else {
                $motif = $paiement->motif ?? 'Frais';
                $tranche = '';
            }
            
            // Heure d'impression (actuelle)
            $heureImpression = now()->format('H:i:s');
            $dateImpression = now()->format('Y-m-d');
            
            // Format du numéro pour l'affichage (avec espaces)
            $numeroRecuDisplay = implode(' ', str_split($numeroRecu));
            
            // ===== CRÉATION DU QR CODE AVEC URL DE VÉRIFICATION =====
            // Générer l'URL de vérification
            $urlVerification = route('admin.paiements.verifier', $paiement->id);
            
            // Version 1: URL simple (plus fiable)
            $qrTexte = $urlVerification;
            
            // Générer le QR code
            try {
                $options = new QROptions([
                    'version' => 7,
                    'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                    'eccLevel' => QRCode::ECC_M,
                    'scale' => 3,
                    'imageBase64' => true,
                    'imageTransparent' => false,
                    'addQuietzone' => true,
                ]);
                
                $qrcode = new QRCode($options);
                $qrImage = $qrcode->render($qrTexte);
                $qrType = 'url';
            } catch (\Exception $e) {
                try {
                    // Fallback avec données minimales
                    $fallbackData = [
                        'url' => $urlVerification,
                        'ref' => $numeroRecu
                    ];
                    $options = new QROptions([
                        'version' => 5,
                        'outputType' => QRCode::OUTPUT_IMAGE_PNG,
                        'eccLevel' => QRCode::ECC_L,
                        'scale' => 3,
                        'imageBase64' => true,
                    ]);
                    $qrcode = new QRCode($options);
                    $qrImage = $qrcode->render(json_encode($fallbackData));
                    $qrType = 'data';
                } catch (\Exception $e) {
                    $qrImage = null;
                    $qrType = 'none';
                    \Log::error('Erreur QR Code: ' . $e->getMessage());
                }
            }
        @endphp
        
        <div class="recu-preview-card">
            <!-- ===== EN-TÊTE AVEC INFORMATIONS ÉTABLISSEMENT ===== -->
            <div class="recu-header">
                <h3>{{ $nomEtablissement }} @if($sigle) ({{ $sigle }}) @endif</h3>
                <div class="agrement">N° Agr: {{ $agrement }}</div>
                <div class="adresse">{{ $adresseComplete }}</div>
                <div class="telephone">Tél: {{ $telephone }} | Email: {{ $email }}</div>
                <div class="percepteur">Percepteur: {{ $percepteurNom }}</div>
            </div>
            
            <!-- MENTION LÉGALE -->
            <div class="recu-mention">
                - TOUT REÇU RATURÉ OU FALSIFIÉ EST SANS VALEUR -
            </div>
            
            <!-- ===== SECTION 1: ÉLÈVE ===== -->
            <div class="section-title">INFORMATIONS DE L'ÉLÈVE</div>
            <div class="info-grid">
                <!-- Classe complète avec option et section -->
                <div class="info-item-full">
                    <span class="info-label">CLASSE :</span>
                    <span class="info-value" style="font-size: 9px;">{{ $classeComplet }}</span>
                </div>
                
                <!-- Nom complet -->
                <div class="info-item-full">
                    <span class="info-label">NOM COMPLET :</span>
                    <span class="info-value" style="font-size: 9px;">{{ $nomComplet }}</span>
                </div>
                
                <!-- Code Élève -->
                <div class="info-item">
                    <span class="info-label">CODE ÉLÈVE :</span>
                    <span class="info-value" style="font-size: 9px;">{{ $codeEleve }}</span>
                </div>
                
                @if($genre)
                <!-- Genre -->
                <div class="info-item">
                    <span class="info-label">GENRE :</span>
                    <span class="info-value" style="font-size: 9px;">{{ $genre }}</span>
                </div>
                @endif
            </div>
            
            <div class="separator-line"></div>
            
            <!-- ===== SECTION 2: PAIEMENT ===== -->
            <div class="section-title">INFORMATIONS DE PAIEMENT</div>
            
            <!-- N° Reçu et Année scolaire -->
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">N° REÇU :</span>
                    <span class="info-value" style="font-weight: bold; color: #000; font-size: 8px; letter-spacing: 0.3px; border-bottom: 1px solid #000; white-space: nowrap;">{{ $numeroRecuDisplay }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">ANNÉE SCOLAIRE :</span>
                    <span class="info-value" style="font-weight: bold; font-size: 8px; white-space: nowrap;">{{ $anneeScolaire }}</span>
                </div>
            </div>
            
            <!-- Date et Heure -->
            <div class="recu-date-info" style="font-size: 9px; padding: 3px 4px;">
                <span>Date: <strong>{{ isset($paiement->date_paiement) ? $paiement->date_paiement->format('d/m/Y') : now()->format('d/m/Y') }}</strong></span>
                <span>Heure: <strong>{{ $heureImpression }}</strong></span>
            </div>
            
            <!-- Tableau des frais avec MOTIF -->
            <table class="recu-table" style="font-size: 7px;">
                <thead>
                    <tr>
                        <th style="width: 30%; font-size: 7px;">MOTIF</th>
                        <th style="width: 25%; font-size: 7px;">TRANCHE</th>
                        <th style="width: 22%; font-size: 7px;">MONTANT</th>
                        <th style="width: 23%; font-size: 7px;">RESTE</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-size: 7px;">{{ $motif }}</td>
                        <td style="font-size: 7px;">{{ $tranche }}</td>
                        <td class="montant" style="font-size: 7px;">{{ number_format($montant, 0, ',', ' ') }} {{ $devise }}</td>
                        <td class="montant" style="font-size: 7px;">
                            @if($reste <= 0)
                                <span style="color: #28a745; font-weight: bold;">COMPLET</span>
                            @else
                                {{ number_format($reste, 0, ',', ' ') }} {{ $devise }}
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
            
            <!-- Opération avec toutes les informations -->
            <div class="recu-operation" style="margin: 6px 0;">
                <div class="recu-operation-header" style="font-size: 10px; padding: 3px;">OPÉRATION</div>
                <div class="recu-operation-row">
                    <div class="recu-operation-label" style="font-size: 9px; padding: 3px;">Montant versé :</div>
                    <div class="recu-operation-value" style="font-size: 9px; padding: 3px;">{{ number_format($montant, 0, ',', ' ') }} {{ $devise }}</div>
                </div>
                <div class="recu-operation-row">
                    <div class="recu-operation-label" style="font-size: 9px; padding: 3px;">Total du frais :</div>
                    <div class="recu-operation-value" style="font-size: 9px; padding: 3px;">{{ number_format($montantTotalFrais, 0, ',', ' ') }} {{ $devise }}</div>
                </div>
                <div class="recu-operation-row">
                    <div class="recu-operation-label" style="font-size: 9px; padding: 3px;">Reste à payer :</div>
                    <div class="recu-operation-value" style="font-size: 9px; padding: 3px;">
                        @if($reste <= 0)
                            <span style="color: #28a745; font-weight: bold;">COMPLET</span>
                        @else
                            {{ number_format($reste, 0, ',', ' ') }} {{ $devise }}
                        @endif
                    </div>
                </div>
                @if(isset($paiement->total_paye_avant) && $paiement->total_paye_avant > 0)
                <div class="recu-operation-row">
                    <div class="recu-operation-label" style="font-size: 9px; padding: 3px;">Déjà payé avant :</div>
                    <div class="recu-operation-value" style="font-size: 9px; padding: 3px;">{{ number_format($paiement->total_paye_avant, 0, ',', ' ') }} {{ $devise }}</div>
                </div>
                @endif
            </div>
            
            <!-- MENTION NON REMBOURSABLE -->
            <div class="non-remboursable" style="font-size: 7px; margin: 4px 0;">
                NB: LES FRAIS DE SCOLARITÉ NE SONT PAS REMBOURSABLES
            </div>
            
            <!-- Signatures -->
            <div class="recu-signatures" style="margin: 8px 0 5px 0;">
                <div class="recu-signature-box">
                    <div class="recu-signature-line" style="font-size: 7px; margin-top: 15px;">Signature percepteur</div>
                </div>
                <div class="recu-signature-box">
                    <div class="recu-signature-line" style="font-size: 7px; margin-top: 15px;">Signature parent/élève</div>
                </div>
            </div>
            
            <!-- QR CODE PROFESSIONNEL AVEC URL -->
            @if($qrImage)
            <div class="recu-qrcode">
                <img src="{{ $qrImage }}" alt="QR Code" style="max-width: 40%;">
                <div class="qrcode-hint">🔍 SCANNEZ POUR VÉRIFIER</div>
                <div class="qrcode-validite">
                    @if($qrType == 'url')
                        ↪ Lien de vérification officiel
                    @else
                        Document authentique - {{ now()->format('d/m/Y H:i') }}
                    @endif
                </div>
            </div>
            @else
            <!-- Fallback si QR code non disponible -->
            <div class="recu-barcode" style="text-align: center; font-family: 'Courier New', monospace; font-size: 11px; font-weight: bold; letter-spacing: 2px; padding: 3px; border: 1px dashed #000; background-color: #f9f9f9; margin: 5px 0;">
                {{ $numeroRecuDisplay }}
            </div>
            @endif
            
            <!-- CRÉDIT DU CONCEPTEUR -->
            <div class="concepteur-credit">
                © <strong>SMARTCONCEPTION</strong> · Solution de gestion scolaire · {{ now()->format('Y') }}
            </div>
            
            <!-- Séparateur entre les reçus (sauf pour le dernier) -->
            @if(!$loop->last)
                <div style="text-align: center; margin: 8px 0; font-size: 10px; font-weight: bold; letter-spacing: 4px; color: #333; page-break-after: always;">
                    * * * * * * * * * *
                </div>
            @endif
        </div>
    @endforeach
    
    @if($paiements->count() > 0)
    <div style="text-align: center; font-size: 7px; margin-top: 10px; color: #333; border-top: 1px solid #999; padding-top: 5px; width: 100%; max-width: 80mm;">
        Total: {{ $paiements->count() }} reçu(s) · Généré le {{ now()->format('d/m/Y à H:i:s') }}
    </div>
    @endif
</div>