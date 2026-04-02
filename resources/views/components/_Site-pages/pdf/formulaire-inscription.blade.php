{{-- resources/views/pdf/formulaire-inscription.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire d'inscription d'établissement - {{ $plateforme->nom ?? 'SchoolApp RDC' }}</title>
    <style>
        /* Styles pour format A4 - 2 PAGES MAXIMUM */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Arial', 'Helvetica', sans-serif;
            font-size: 10px;
            line-height: 1.3;
            color: #2c3e50;
            margin: 1cm 1cm 0.8cm 1cm;
            background: white;
        }

        /* En-tête compact collé en haut */
        .header {
            text-align: center;
            margin-bottom: 8px;
            padding-bottom: 4px;
            border-bottom: 2px solid #3498db;
        }

        .header h1 {
            color: #2c3e50;
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            line-height: 1.2;
        }

        .header h2 {
            color: #7f8c8d;
            font-size: 9px;
            font-weight: normal;
            margin: 2px 0;
        }

        .header .reference {
            font-size: 8px;
            color: #34495e;
            margin-top: 2px;
        }

        /* Sections */
        .section {
            margin-bottom: 8px;
            border: 1px solid #bdc3c7;
            border-radius: 4px;
            overflow: hidden;
            page-break-inside: avoid;
        }

        .section-title {
            background-color: #3498db;
            color: white;
            padding: 3px 6px;
            font-weight: bold;
            font-size: 9px;
            letter-spacing: 0.5px;
        }

        .section-content {
            padding: 5px;
            background-color: #fefefe;
        }

        /* Grilles */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin: 0 -2px;
        }

        .col-6 {
            flex: 0 0 50%;
            padding: 0 2px;
        }

        .col-4 {
            flex: 0 0 33.33%;
            padding: 0 2px;
        }

        .col-3 {
            flex: 0 0 25%;
            padding: 0 2px;
        }

        .col-2 {
            flex: 0 0 16.66%;
            padding: 0 2px;
        }

        /* Champs */
        .field-group {
            margin-bottom: 4px;
        }

        .field-label {
            font-weight: 600;
            color: #34495e;
            margin-bottom: 1px;
            font-size: 7px;
            text-transform: uppercase;
        }

        .field-line {
            border-bottom: 1px solid #7f8c8d;
            width: 100%;
            height: 14px;
            margin-top: 1px;
        }

        /* Options radio */
        .radio-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 5px;
            margin: 2px 0;
        }

        .radio-item {
            display: flex;
            align-items: center;
            font-size: 8px;
        }

        .radio-item input[type="radio"] {
            margin-right: 2px;
            transform: scale(0.8);
        }

        /* Checkbox */
        .checkbox-item {
            display: flex;
            align-items: center;
            margin: 2px 0;
            font-size: 8px;
        }

        .checkbox-item input[type="checkbox"] {
            margin-right: 3px;
            transform: scale(0.8);
        }

        /* Tableau des plans */
        .plans-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4px;
            margin: 3px 0;
        }

        .plan-cell {
            border: 1px solid #3498db;
            padding: 4px;
            border-radius: 3px;
        }

        .plan-cell.populaire {
            border: 2px solid #27ae60;
            background-color: #f0fff4;
        }

        .plan-header {
            display: flex;
            align-items: center;
            margin-bottom: 2px;
        }

        .plan-header input[type="radio"] {
            margin-right: 3px;
            transform: scale(0.8);
        }

        .plan-nom {
            font-weight: bold;
            font-size: 8px;
        }

        .plan-badge {
            background-color: #27ae60;
            color: white;
            padding: 1px 3px;
            border-radius: 8px;
            font-size: 5px;
            font-weight: bold;
            margin-left: 2px;
        }

        .plan-caracteristiques {
            font-size: 6px;
            line-height: 1.2;
        }

        .plan-prix {
            font-size: 6px;
            font-weight: bold;
            color: #2980b9;
            margin-top: 2px;
        }

        /* Signature */
        .signature-container {
            display: flex;
            justify-content: space-between;
            margin-top: 4px;
        }

        .signature-box {
            width: 48%;
        }

        .signature-line {
            border-bottom: 1px solid #2c3e50;
            height: 25px;
            margin-bottom: 2px;
        }

        .signature-label {
            font-size: 6px;
            color: #7f8c8d;
            text-align: center;
        }

        /* Séparateur */
        .separator {
            border-top: 1px dashed #bdc3c7;
            margin: 4px 0;
        }

        /* Pied de page */
        .footer-info {
            background-color: #ecf0f1;
            padding: 3px 5px;
            border-radius: 3px;
            margin-top: 5px;
            text-align: center;
            font-size: 7px;
            border-left: 3px solid #3498db;
        }

        .footer {
            margin-top: 4px;
            text-align: center;
            font-size: 6px;
            color: #95a5a6;
        }

        .page-break {
            page-break-before: always;
        }

        @page {
            size: A4;
            margin: 1cm;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <!-- PAGE 1 - En-tête + Sections 1, 2, 3 -->
        
        <!-- En-tête centré collé -->
        <div class="header">
            <h1>{{ strtoupper($plateforme->nom ?? 'SCHOOLAPP RDC') }}</h1>
            <h2>RÉPUBLIQUE DÉMOCRATIQUE DU CONGO</h2>
            <div class="reference">
                <strong>Réf:</strong> INS-{{ date('Ymd') }}-{{ strtoupper(Str::random(6)) }} | 
                <strong>Date:</strong> {{ date('d/m/Y') }}
            </div>
        </div>

        <!-- SECTION 1: SOUMETTEUR (pleine largeur) -->
        <div class="section">
            <div class="section-title">📌 SECTION 1: IDENTITÉ DU SOUMETTEUR</div>
            <div class="section-content">
                <div class="row">
                    <div class="col-6">
                        <div class="field-label">Nom complet *</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-6">
                        <div class="field-label">Fonction</div>
                        <div class="field-line"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="field-label">Email *</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-6">
                        <div class="field-label">Téléphone *</div>
                        <div class="field-line"></div>
                    </div>
                </div>
                <div class="field-group">
                    <div class="field-label">Lien avec l'école (Directeur, Fondateur, etc.)</div>
                    <div class="field-line"></div>
                </div>
            </div>
        </div>

        <!-- SECTION 2: ÉTABLISSEMENT -->
        <div class="section">
            <div class="section-title">📌 SECTION 2: INFORMATIONS DE L'ÉTABLISSEMENT</div>
            <div class="section-content">
                <div class="row">
                    <div class="col-6">
                        <div class="field-label">Nom de l'école *</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-3">
                        <div class="field-label">Sigle</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-3">
                        <div class="field-label">Tél. école</div>
                        <div class="field-line"></div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="field-label">Email école</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-6">
                        <div class="field-label">Site web</div>
                        <div class="field-line"></div>
                    </div>
                </div>
                
                <div class="field-group">
                    <div class="field-label">Adresse complète</div>
                    <div class="field-line"></div>
                    <div class="field-line"></div>
                </div>
                
                <div class="row">
                    <div class="col-4">
                        <div class="field-label">Commune</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-4">
                        <div class="field-label">Ville</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-4">
                        <div class="field-label">N° agrément</div>
                        <div class="field-line"></div>
                    </div>
                </div>
                
                <div class="field-group">
                    <div class="field-label">Type d'école</div>
                    <div class="radio-group">
                        <div class="radio-item"><input type="radio" name="type_ecole"> Privé</div>
                        <div class="radio-item"><input type="radio" name="type_ecole"> Étatique</div>
                        <div class="radio-item"><input type="radio" name="type_ecole"> Conventionné</div>
                        <div class="radio-item"><input type="radio" name="type_ecole"> Confessionnel</div>
                        <div class="radio-item"><input type="radio" name="type_ecole"> Autre:</div>
                    </div>
                    <div class="field-line" style="width: 50%; margin-left: auto;"></div>
                </div>
            </div>
        </div>

        <!-- SECTION 3: ADMINISTRATEUR & DOCUMENTS (fusionnée) -->
        <div class="section">
            <div class="section-title">📌 SECTION 3: ADMINISTRATEUR & DOCUMENTS</div>
            <div class="section-content">
                <div class="checkbox-item">
                    <input type="checkbox" id="admin_identique"> 
                    <label for="admin_identique"><strong>Même que le soumetteur</strong> (cocher si identique)</label>
                </div>
                
                <div class="row">
                    <div class="col-4">
                        <div class="field-label">Nom de l'administrateur</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-4">
                        <div class="field-label">Email admin</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-4">
                        <div class="field-label">Téléphone admin</div>
                        <div class="field-line"></div>
                    </div>
                </div>
                
                <div class="separator"></div>
                
                <div class="row">
                    <div class="col-6">
                        <div class="field-label">DOCUMENTS OBLIGATOIRES *</div>
                        <div class="checkbox-item"><input type="checkbox"> Formulaire d'inscription signé</div>
                        <div class="checkbox-item"><input type="checkbox"> Copie de l'agrément de l'école</div>
                        <div class="checkbox-item"><input type="checkbox"> Pièce d'identité du soumetteur</div>
                        <div class="checkbox-item"><input type="checkbox"> Pièce d'identité de l'administrateur</div>
                    </div>
                    <div class="col-6">
                        <div class="field-label">DOCUMENTS OPTIONNELS</div>
                        <div class="checkbox-item"><input type="checkbox"> Statuts de l'établissement</div>
                        <div class="checkbox-item"><input type="checkbox"> Photo de l'école</div>
                        <div class="checkbox-item"><input type="checkbox"> Logo de l'école</div>
                        <div class="field-label" style="margin-top: 2px;">Autres documents :</div>
                        <div class="field-line"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- PAGE 2 - Sections 4 et 5 -->
        <div class="page-break"></div>

        <!-- SECTION 4: CHOIX DU PLAN -->
        <div class="section">
            <div class="section-title">📌 SECTION 4: CHOIX DU PLAN D'ABONNEMENT (cochez une seule case)</div>
            <div class="section-content">
                <div class="plans-grid">
                    @foreach($plans as $plan)
                    <div class="plan-cell {{ $plan->est_populaire ? 'populaire' : '' }}">
                        <div class="plan-header">
                            <input type="radio" name="plan_id" value="{{ $plan->id }}">
                            <span class="plan-nom">{{ $plan->nom_plan }}</span>
                            @if($plan->est_populaire)
                                <span class="plan-badge">POPULAIRE</span>
                            @endif
                        </div>
                        <div class="plan-caracteristiques">
                            @if($plan->max_eleves)
                                <div>✓ {{ $plan->max_eleves }} élèves max</div>
                            @else
                                <div>✓ Élèves illimités</div>
                            @endif
                            @if($plan->max_enseignants)
                                <div>✓ {{ $plan->max_enseignants }} enseignants max</div>
                            @endif
                            @if($plan->max_classes)
                                <div>✓ {{ $plan->max_classes }} classes max</div>
                            @endif
                        </div>
                        <div class="plan-prix">
                            @if($plan->prix_mensuel > 0)
                                {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} {{ $plan->devise?->code ?? 'FC' }}/mois
                                @if($plan->prix_annuel)
                                    <br><small>Annuel: {{ number_format($plan->prix_annuel, 0, ',', ' ') }} {{ $plan->devise?->code ?? 'FC' }}</small>
                                @endif
                            @else
                                GRATUIT
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                
                <div class="row" style="margin-top: 4px;">
                    <div class="col-6">
                        <div class="field-label">Mode de paiement</div>
                        <div class="radio-group">
                            <div class="radio-item"><input type="radio" name="mode_paiement"> Mensuel</div>
                            <div class="radio-item"><input type="radio" name="mode_paiement"> Annuel</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- SECTION 5: DÉCLARATION ET SIGNATURE -->
        <div class="section">
            <div class="section-title">📌 SECTION 5: DÉCLARATION ET SIGNATURE</div>
            <div class="section-content">
                <div class="field-group">
                    <div class="field-label">Je soussigné(e),</div>
                    <div class="field-line"></div>
                </div>
                
                <p style="font-size: 7.5px; margin: 3px 0; text-align: justify;">
                    certifie l'exactitude des informations fournies dans ce formulaire et m'engage à respecter 
                    les conditions générales d'utilisation de la plateforme <strong>{{ $plateforme->nom ?? 'SchoolApp RDC' }}</strong>.
                </p>

                <div class="row">
                    <div class="col-6">
                        <div class="field-label">Fait à</div>
                        <div class="field-line"></div>
                    </div>
                    <div class="col-6">
                        <div class="field-label">le</div>
                        <div class="field-line"></div>
                    </div>
                </div>

                <div class="signature-container">
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Signature du soumetteur (précédée de la mention "Lu et approuvé")</div>
                    </div>
                    <div class="signature-box">
                        <div class="signature-line"></div>
                        <div class="signature-label">Cachet de l'établissement</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer">
            {{ $plateforme->nom ?? 'SchoolApp RDC' }} - Tous droits réservés - {{ date('Y') }}
        </div>
    </div>
</body>
</html>