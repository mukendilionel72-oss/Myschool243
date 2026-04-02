{{-- resources/views/components/etablissements/factures/partials/facture-preview.blade.php --}}

@php
    use Carbon\Carbon;
    use chillerlan\QRCode\QRCode;
    use chillerlan\QRCode\QROptions;
    
    // Formatage de la date
    $dateFacture = isset($facture->date_facture) ? Carbon::parse($facture->date_facture) : now();
    $dateEcheance = isset($facture->date_echeance) ? Carbon::parse($facture->date_echeance) : now()->addDays(15);
    $datePaiement = isset($facture->date_paiement) ? Carbon::parse($facture->date_paiement) : null;
    
    // Calcul du statut
    $estPayee = $facture->statut_paiement == 'payee';
    $estImpayee = $facture->statut_paiement == 'impayee';
    $estEnRetard = $estImpayee && $dateEcheance->isPast();
    
    // Récupération des informations de l'établissement
    $etablissement = $facture->etablissement;
    $souscription = $facture->souscription;
    $plan = $souscription?->plan;
    $devise = $facture->devise->code ?? 'CDF';
    
    // Informations établissement
    $nomEtablissement = $etablissement->nom ?? 'Établissement';
    $sigle = $etablissement->sigle ?? '';
    $agrement = $etablissement->numero_agrement ?? 'N° Agrément non renseigné';
    $adresse = $etablissement->adresse ?? 'Adresse non renseignée';
    $commune = $etablissement->commune ?? '';
    $quartier = $etablissement->quartier ?? '';
    $telephone = $etablissement->telephone ?? 'Téléphone non renseigné';
    $email = $etablissement->email ?? 'Email non renseigné';
    
    // Adresse complète pour l'en-tête
    $adresseComplete = $adresse;
    if ($quartier) $adresseComplete .= ', Quartier ' . $quartier;
    if ($commune) $adresseComplete .= ', Commune ' . $commune;
    
    // Montants
    $montantHT = $facture->montant_ht ?? $facture->montant_ttc;
    $montantTVA = $facture->montant_tva ?? 0;
    $montantTTC = $facture->montant_ttc;
    $tauxTVA = $facture->taux_tva ?? 18;
    
    // Période
    $periodeDebut = isset($facture->periode_debut) ? Carbon::parse($facture->periode_debut) : null;
    $periodeFin = isset($facture->periode_fin) ? Carbon::parse($facture->periode_fin) : null;
    
    // Informations de paiement
    $modePaiement = $facture->mode_paiement ?? '';
    $transactionId = $facture->transaction_id ?? '';
    
    // Mode de paiement en français
    $modePaiementFr = [
        'carte_bancaire' => 'CARTE BANCAIRE',
        'virement' => 'VIREMENT',
        'mobile_money' => 'MOBILE MONEY',
        'cash' => 'ESPÈCES',
        'prelevement' => 'PRÉLÈVEMENT'
    ][$modePaiement] ?? strtoupper($modePaiement);
    
    // QR Code pour vérification (route admin école)
    $urlVerification = route('admin.factures-souscription.verifier', $facture->id);
    
    $qrImage = null;
    try {
        $options = new QROptions([
            'version' => 5,
            'outputType' => QRCode::OUTPUT_IMAGE_PNG,
            'eccLevel' => QRCode::ECC_M,
            'scale' => 3,
            'imageBase64' => true,
            'addQuietzone' => true,
        ]);
        
        $qrcode = new QRCode($options);
        $qrImage = $qrcode->render($urlVerification);
    } catch (\Exception $e) {
        $qrImage = null;
    }
    
    $heureImpression = now()->format('H:i:s');
    
    // Filigrane
    $filigraneTexte = $nomEtablissement;
    if ($sigle) {
        $filigraneTexte = $sigle . ' - ' . $nomEtablissement;
    }
@endphp

<style>
    /* Styles pour la facture thermique - avec filigrane centré */
    .facture-thermique-wrapper {
        background: white;
        padding: 0;
        margin: 0;
        width: 100%;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        min-height: 100vh;
    }
    
    /* Filigrane - CORRIGÉ POUR ÊTRE PARFAITEMENT CENTRÉ */
    .facture-watermark {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        pointer-events: none;
        z-index: 1000;
        overflow: hidden;
    }
    
    .watermark-text {
        font-size: 42px;
        font-weight: 900;
        color: rgba(200, 200, 200, 0.2);
        text-transform: uppercase;
        font-family: 'Arial', 'Helvetica', sans-serif;
        letter-spacing: 3px;
        white-space: nowrap;
        text-align: center;
        transform: rotate(-45deg);
        width: 200%;
        margin-left: -50%;
        line-height: 1.2;
    }
    
    .facture-thermique-card {
        font-family: 'Arial', 'Helvetica', sans-serif;
        background: white;
        border: 2px solid #000;
        padding: 12px;
        width: 80mm;
        margin: 0 auto;
        page-break-after: avoid;
        page-break-inside: avoid;
        break-inside: avoid;
        box-shadow: none;
        position: relative;
        z-index: 1;
        background-color: white;
    }
    
    /* EN-TÊTE */
    .facture-header {
        text-align: center;
        margin-bottom: 10px;
        padding-bottom: 6px;
        border-bottom: 2px solid #000;
    }
    
    .facture-header h3 {
        font-size: 16px;
        font-weight: 900;
        margin: 0 0 4px 0;
        text-transform: uppercase;
        color: #000;
        letter-spacing: 0.5px;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-header .agrement {
        font-weight: 900;
        font-size: 10px;
        margin: 3px 0;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-header .adresse {
        font-size: 9px;
        margin: 3px 0;
        line-height: 1.4;
        color: #000;
        font-weight: 700;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-header .contact {
        font-size: 9px;
        margin: 3px 0;
        color: #000;
        font-weight: 700;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* MENTION */
    .facture-mention {
        text-align: center;
        font-size: 8px;
        margin: 5px 0;
        font-style: italic;
        border-bottom: 1px dashed #000;
        padding-bottom: 4px;
        font-weight: 900;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* STATUT */
    .facture-statut {
        text-align: center;
        margin: 6px 0;
    }
    
    .facture-badge {
        display: inline-block;
        padding: 4px 12px;
        font-size: 11px;
        font-weight: 900;
        border-radius: 3px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .badge-payee {
        background-color: #000;
        color: white;
        border: 1px solid #000;
    }
    
    .badge-impayee {
        background-color: #000;
        color: white;
        border: 1px solid #000;
    }
    
    .badge-retard {
        background-color: #000;
        color: white;
        border: 1px solid #000;
    }
    
    /* DATE INFO */
    .facture-date-info {
        display: flex;
        justify-content: space-between;
        margin: 6px 0;
        font-size: 9px;
        font-weight: 900;
        background-color: #f0f0f0;
        padding: 4px 6px;
        border-radius: 2px;
        color: #000;
        border: 1px solid #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* SECTION TITRE */
    .section-title {
        font-weight: 900;
        font-size: 10px;
        margin: 8px 0 5px 0;
        text-align: center;
        text-transform: uppercase;
        border-bottom: 2px solid #000;
        padding-bottom: 2px;
        background-color: #f0f0f0;
        padding: 4px;
        color: #000;
        letter-spacing: 0.5px;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* GRILLE INFOS */
    .info-grid {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        margin-bottom: 4px;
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
        font-weight: 900;
        font-size: 8px;
        color: #000;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 1px;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .info-value {
        border-bottom: 1px solid #000;
        padding: 3px 0;
        font-size: 9px;
        min-height: 16px;
        font-weight: 800;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .separator-line {
        border-top: 1px dashed #000;
        margin: 5px 0;
    }
    
    /* BLOC OPÉRATION */
    .facture-operation {
        margin: 8px 0;
        border: 1px solid #000;
        background-color: #fff;
    }
    
    .facture-operation-header {
        background-color: #000;
        color: white;
        text-align: center;
        font-weight: 900;
        padding: 4px;
        font-size: 10px;
        text-transform: uppercase;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-operation-row {
        display: flex;
        border-bottom: 1px dotted #000;
    }
    
    .facture-operation-row:last-child {
        border-bottom: none;
    }
    
    .facture-operation-label {
        width: 45%;
        padding: 4px 5px;
        font-weight: 900;
        font-size: 9px;
        background-color: #f5f5f5;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-operation-value {
        width: 55%;
        padding: 4px 5px;
        text-align: right;
        font-size: 10px;
        font-weight: 900;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* TABLEAU */
    .facture-table {
        width: 100%;
        border-collapse: collapse;
        margin: 8px 0;
        font-size: 8px;
        border: 1px solid #000;
    }
    
    .facture-table th {
        background-color: #000;
        color: white;
        padding: 4px 2px;
        text-align: center;
        font-size: 7px;
        text-transform: uppercase;
        border: 1px solid #000;
        font-weight: 900;
        letter-spacing: 0.3px;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-table td {
        border: 1px solid #000;
        padding: 4px 2px;
        text-align: center;
        font-size: 8px;
        background-color: #fff;
        font-weight: 800;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .facture-table .text-left {
        text-align: left;
        font-weight: 900;
    }
    
    .facture-table .montant {
        text-align: right;
        font-weight: 900;
        padding-right: 4px;
    }
    
    /* SIGNATURES */
    .facture-signatures {
        display: flex;
        justify-content: space-between;
        margin: 10px 0 6px 0;
    }
    
    .facture-signature-box {
        width: 45%;
        text-align: center;
    }
    
    .facture-signature-line {
        border-top: 1px solid #000;
        margin-top: 18px;
        padding-top: 4px;
        font-size: 8px;
        font-weight: 900;
        color: #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* QR CODE */
    .facture-qrcode {
        text-align: center;
        margin: 6px 0;
        border-top: 1px dashed #000;
        border-bottom: 1px dashed #000;
        padding: 6px 0;
        background-color: #fff;
    }
    
    .facture-qrcode img {
        display: block;
        margin: 0 auto;
        max-width: 60px;
        height: auto;
    }
    
    .qrcode-hint {
        font-size: 7px;
        margin-top: 4px;
        color: #000;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* NON REMBOURSABLE */
    .non-remboursable {
        text-align: center;
        font-size: 8px;
        font-weight: 900;
        margin: 6px 0;
        font-style: italic;
        background-color: #f0f0f0;
        padding: 4px;
        color: #000;
        border: 1px solid #000;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    /* CRÉDIT */
    .concepteur-credit {
        text-align: center;
        font-size: 7px;
        margin-top: 6px;
        padding: 4px 0;
        border-top: 1px solid #000;
        color: #000;
        font-weight: 800;
        font-family: 'Arial', 'Helvetica', sans-serif;
    }
    
    .concepteur-credit strong {
        color: #000;
        font-weight: 900;
    }
    
    /* IMPRESSION - FILIGRANE PARFAITEMENT CENTRÉ */
    @media print {
        @page {
            size: 80mm auto;
            margin: 0;
        }
        
        body {
            margin: 0;
            padding: 0;
            background: white;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        
        .facture-watermark {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            pointer-events: none;
            z-index: 1000;
            margin: 0;
            padding: 0;
        }
        
        .watermark-text {
            font-size: 42px;
            font-weight: 900;
            color: rgba(0, 0, 0, 0.08);
            text-transform: uppercase;
            font-family: 'Arial', 'Helvetica', sans-serif;
            letter-spacing: 3px;
            white-space: nowrap;
            text-align: center;
            transform: rotate(-45deg);
            width: 100%;
            margin: 0;
            padding: 0;
            line-height: 1;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
        }
        
        .facture-thermique-wrapper {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: auto;
        }
        
        .facture-thermique-card {
            border: 1px solid #000;
            padding: 8px;
            margin: 0;
            page-break-after: avoid;
            page-break-inside: avoid;
            break-inside: avoid;
            width: 80mm;
            position: relative;
            z-index: 2;
            background: white;
        }
        
        .facture-header,
        .facture-mention,
        .facture-statut,
        .facture-date-info,
        .section-title,
        .info-grid,
        .separator-line,
        .facture-table,
        .facture-operation,
        .facture-signatures,
        .facture-qrcode,
        .non-remboursable,
        .concepteur-credit {
            page-break-inside: avoid;
            break-inside: avoid;
            page-break-after: avoid;
            page-break-before: avoid;
        }
    }
</style>

<div class="facture-thermique-wrapper">
    <!-- FILIGRANE -->
    <div class="facture-watermark">
        <div class="watermark-text">
            {{ strtoupper($filigraneTexte) }}
        </div>
    </div>
    
    <div class="facture-thermique-card">
        <!-- EN-TÊTE -->
        <div class="facture-header">
            <h3>{{ strtoupper($nomEtablissement) }} @if($sigle) ({{ $sigle }}) @endif</h3>
            <div class="agrement">N° Agr: {{ $agrement }}</div>
            <div class="adresse">{{ $adresseComplete }}</div>
            <div class="contact">Tél: {{ $telephone }}</div>
        </div>
        
        <!-- MENTION -->
        <div class="facture-mention">- FACTURE OFFICIELLE -</div>
        
        <!-- STATUT -->
        <div class="facture-statut">
            <span class="facture-badge 
                @if($estPayee) badge-payee
                @elseif($estEnRetard) badge-retard
                @else badge-impayee
                @endif">
                @if($estPayee) ✓ FACTURE PAYÉE
                @elseif($estEnRetard) ⚠ FACTURE EN RETARD
                @else ✗ FACTURE IMPAYÉE
                @endif
            </span>
        </div>
        
        <!-- INFOS FACTURE -->
        <div class="section-title">FACTURE</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">N° FACTURE</span>
                <span class="info-value">{{ $facture->numero_facture }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">DATE ÉMISSION</span>
                <span class="info-value">{{ $dateFacture->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">ÉCHÉANCE</span>
                <span class="info-value">{{ $dateEcheance->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">STATUT</span>
                <span class="info-value">
                    @if($estPayee) PAYÉE
                    @elseif($estEnRetard) EN RETARD
                    @else IMPAYÉE
                    @endif
                </span>
            </div>
        </div>
        
        <div class="separator-line"></div>
        
        <!-- CLIENT (simplifié : uniquement le nom de l'établissement) -->
        <div class="section-title">CLIENT</div>
        <div class="info-grid">
            <div class="info-item-full">
                <span class="info-label">ÉTABLISSEMENT</span>
                <span class="info-value">{{ $nomEtablissement }} @if($sigle) ({{ $sigle }}) @endif</span>
            </div>
        </div>
        
        <div class="separator-line"></div>
        
        <!-- ABONNEMENT -->
        <div class="section-title">ABONNEMENT</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">PLAN</span>
                <span class="info-value">{{ $plan?->nom_plan ?? 'N/A' }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">FRÉQUENCE</span>
                <span class="info-value">{{ $souscription?->mode_paiement == 'annuel' ? 'ANNUELLE' : 'MENSUELLE' }}</span>
            </div>
            @if($periodeDebut && $periodeFin)
            <div class="info-item-full">
                <span class="info-label">PÉRIODE</span>
                <span class="info-value">{{ $periodeDebut->format('d/m/Y') }} - {{ $periodeFin->format('d/m/Y') }}</span>
            </div>
            @endif
        </div>
        
        <div class="separator-line"></div>
        
        <!-- DÉTAIL -->
        <div class="section-title">DÉTAIL</div>
        <table class="facture-table">
            <thead>
                <tr>
                    <th style="width: 50%;">DÉSIGNATION</th>
                    <th style="width: 25%;">HT</th>
                    <th style="width: 25%;">TTC</th>
                 </tr>
            </thead>
            <tbody>
                 <tr>
                    <td class="text-left">{{ $plan?->nom_plan ?? 'ABONNEMENT' }}</td>
                    <td class="montant">{{ number_format($montantHT, 0, ',', ' ') }}</td>
                    <td class="montant">{{ number_format($montantTTC, 0, ',', ' ') }}</td>
                 </tr>
            </tbody>
         </table>
        
        <!-- TOTAL -->
        <div class="facture-operation">
            <div class="facture-operation-header">TOTAL</div>
            <div class="facture-operation-row">
                <div class="facture-operation-label">MONTANT HT :</div>
                <div class="facture-operation-value">{{ number_format($montantHT, 0, ',', ' ') }} {{ $devise }}</div>
            </div>
            @if($montantTVA > 0)
            <div class="facture-operation-row">
                <div class="facture-operation-label">TVA ({{ $tauxTVA }}%) :</div>
                <div class="facture-operation-value">{{ number_format($montantTVA, 0, ',', ' ') }} {{ $devise }}</div>
            </div>
            @endif
            <div class="facture-operation-row">
                <div class="facture-operation-label">TOTAL TTC :</div>
                <div class="facture-operation-value" style="font-weight: 900; font-size: 11px;">{{ number_format($montantTTC, 0, ',', ' ') }} {{ $devise }}</div>
            </div>
        </div>
        
        <!-- PAIEMENT -->
        @if($estPayee && $datePaiement)
        <div class="section-title">PAIEMENT</div>
        <div class="info-grid">
            <div class="info-item">
                <span class="info-label">DATE</span>
                <span class="info-value">{{ $datePaiement->format('d/m/Y') }}</span>
            </div>
            <div class="info-item">
                <span class="info-label">MODE</span>
                <span class="info-value">{{ $modePaiementFr ?: 'NON RENSEIGNÉ' }}</span>
            </div>
        </div>
        @endif
        
        <!-- DATE IMPRESSION -->
        <div class="facture-date-info">
            <span>Impression: {{ now()->format('d/m/Y') }}</span>
            <span>Heure: {{ $heureImpression }}</span>
        </div>
        
        <!-- NON REMBOURSABLE -->
        <div class="non-remboursable">
            ⚠️ FACTURES PAYÉES NON REMBOURSABLES ⚠️
        </div>
        
        <!-- QR CODE -->
        @if($qrImage)
        <div class="facture-qrcode">
            <img src="{{ $qrImage }}" alt="QR Code">
            <div class="qrcode-hint">🔍 SCANNEZ POUR VÉRIFIER</div>
        </div>
        @endif
        
        <!-- CRÉDIT -->
        <div class="concepteur-credit">
            © <strong>SMARTCONCEPTION</strong> · {{ now()->format('Y') }}
        </div>
    </div>
</div>