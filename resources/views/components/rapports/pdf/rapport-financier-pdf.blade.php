<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aperçu du rapport financier</title>
    <style>
        /* Reset des styles Bootstrap pour le modal */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #1e293b;
            background: #ffffff;
            padding: 0;
        }
        
        /* Style minimaliste beige/noir */
        .rapport-container {
            max-width: 100%;
            padding: 20px;
        }
        
        /* En-tête selon le modèle */
        .modele-header {
            margin-bottom: 40px;
            border-bottom: 2px solid #8b5e3c;
            padding-bottom: 25px;
        }
        
        .modele-title {
            font-size: 22px;
            font-weight: 700;
            text-align: center;
            text-transform: uppercase;
            color: #1e1e1e;
            letter-spacing: 1.5px;
            margin-bottom: 35px;
            font-family: 'Helvetica', 'Arial', sans-serif;
        }
        
        .info-champ {
            display: flex;
            margin-bottom: 15px;
            border-bottom: 1px dashed #c0a080;
            padding-bottom: 8px;
        }
        
        .info-champ-label {
            width: 180px;
            font-weight: 600;
            color: #5d3a1a;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .info-champ-valeur {
            flex: 1;
            color: #2c2c2c;
            font-size: 12px;
            font-weight: 500;
            padding-left: 10px;
        }
        
        .info-champ-valeur.points {
            letter-spacing: 2px;
            color: #8b5e3c;
        }
        
        /* Informations complémentaires */
        .meta-section {
            margin: 30px 0;
            padding: 15px;
            background: #faf7f2;
            border-left: 4px solid #8b5e3c;
            border-radius: 0 8px 8px 0;
            font-size: 10px;
        }
        
        .meta-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .meta-item {
            flex: 1;
            min-width: 200px;
        }
        
        .meta-label {
            font-weight: 600;
            color: #5d3a1a;
            display: block;
            margin-bottom: 3px;
            font-size: 9px;
            text-transform: uppercase;
        }
        
        .meta-value {
            color: #1e293b;
            font-size: 10px;
        }
        
        /* Section des totaux */
        .totaux-section {
            margin: 30px 0;
            padding: 20px;
            background: #f5efe8;
            border-radius: 8px;
        }
        
        .totaux-title {
            font-weight: 700;
            font-size: 14px;
            margin-bottom: 15px;
            color: #5d3a1a;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #c0a080;
            padding-bottom: 8px;
        }
        
        .totaux-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 30px;
        }
        
        .totaux-item {
            flex: 1;
            min-width: 150px;
        }
        
        .totaux-valeur {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            display: block;
        }
        
        .totaux-devise {
            font-size: 12px;
            color: #8b5e3c;
            margin-left: 5px;
        }
        
        .totaux-label {
            font-size: 10px;
            color: #64748b;
            text-transform: uppercase;
            margin-top: 5px;
            display: block;
        }
        
        /* Tableau */
        .table-container {
            margin: 35px 0;
            border: 1px solid #e2d6cc;
            border-radius: 8px;
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 9px;
        }
        
        th {
            background: #8b5e3c;
            color: white;
            font-weight: 600;
            padding: 10px 6px;
            text-align: left;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        td {
            padding: 8px 6px;
            border-bottom: 1px solid #e2d6cc;
            color: #1e293b;
        }
        
        tr:last-child td {
            border-bottom: none;
        }
        
        tr:nth-child(even) {
            background: #faf7f2;
        }
        
        /* Badges de statut */
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 8px;
            text-transform: uppercase;
        }
        
        .badge-success {
            background: #e6f7e6;
            color: #2e7d32;
            border: 1px solid #a5d6a5;
        }
        
        .badge-warning {
            background: #fff4e5;
            color: #b85e00;
            border: 1px solid #ffc085;
        }
        
        .badge-danger {
            background: #fee9e9;
            color: #b71c1c;
            border: 1px solid #f5b5b5;
        }
        
        .badge-secondary {
            background: #e9e9e9;
            color: #5f5f5f;
            border: 1px solid #c5c5c5;
        }
        
        .badge-info {
            background: #e1f0fa;
            color: #0a5e8a;
            border: 1px solid #9ac9e8;
        }
        
        /* Montants */
        .montant {
            font-weight: 600;
            color: #2e7d32;
        }
        
        .reste {
            color: #b71c1c;
            font-weight: 600;
        }
        
        /* Pied de page */
        .footer {
            margin-top: 50px;
            padding-top: 20px;
            border-top: 1px solid #e2d6cc;
            font-size: 8px;
            color: #8b5e3c;
        }
        
        .footer-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Signature */
        .signature-section {
            margin-top: 60px;
            page-break-inside: avoid;
        }
        
        .signature-grid {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }
        
        .signature-block {
            width: 45%;
        }
        
        .signature-line {
            border-bottom: 1px solid #8b5e3c;
            margin: 10px 0 5px;
            height: 30px;
        }
        
        .signature-label {
            font-size: 9px;
            color: #5d3a1a;
            text-transform: uppercase;
        }
        
        /* Utilitaires */
        .text-muted {
            color: #64748b;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-4 {
            margin-top: 30px;
        }
        
        .mb-2 {
            margin-bottom: 15px;
        }
        
        /* Points de suspension pour les champs vides */
        .points-suspension {
            color: #8b5e3c;
            font-weight: 400;
            letter-spacing: 2px;
        }
    </style>
</head>
<body>
    <div class="rapport-container">
        <!-- EN-TÊTE EXACTEMENT COMME DANS LE MODÈLE -->
        <div class="modele-header">
            <h1 class="modele-title">RAPPORT FINANCIER DES PAIEMENTS FRAIS-SCOLAIRE</h1>
            
            <div class="info-champ">
                <span class="info-champ-label">N° RAPPORT :</span>
                <span class="info-champ-valeur {{ empty($numeroRapport) ? 'points' : '' }}">
                    {{ $numeroRapport ?? '....................................................' }}
                </span>
            </div>
            
            <div class="info-champ">
                <span class="info-champ-label">ANNÉE SCOLAIRE :</span>
                <span class="info-champ-valeur {{ empty($anneeScolaire) ? 'points' : '' }}">
                    {{ $anneeScolaire->annee ?? $filters['annee_scolaire'] ?? '....................' }}
                </span>
            </div>
            
            <div class="info-champ">
                <span class="info-champ-label">RESPONSABLE :</span>
                <span class="info-champ-valeur {{ empty($responsable) ? 'points' : '' }}">
                    {{ $responsable ?? ($user ? (is_object($user) ? $user->name : 'Utilisateur #' . $user) : '....................................................') }}
                </span>
            </div>
            
            <div class="info-champ">
                <span class="info-champ-label">ÉTABLISSEMENT :</span>
                <span class="info-champ-valeur {{ empty($etablissement) ? 'points' : '' }}">
                    {{ $etablissement->nom ?? $filters['etablissement_nom'] ?? '....................................................' }}
                </span>
            </div>
        </div>

        <!-- Informations sur les filtres -->
        @if(!empty($filters) && count(array_filter($filters)) > 0)
        <div class="meta-section">
            <div class="meta-grid">
                @if(!empty($filters['statut']))
                <div class="meta-item">
                    <span class="meta-label">Statut</span>
                    <span class="meta-value">{{ ucfirst($filters['statut']) }}</span>
                </div>
                @endif
                
                @if(!empty($filters['classe_id']))
                <div class="meta-item">
                    <span class="meta-label">Classe</span>
                    <span class="meta-value">ID: {{ $filters['classe_id'] }}</span>
                </div>
                @endif
                
                @if(!empty($filters['devise_id']))
                <div class="meta-item">
                    <span class="meta-label">Devise</span>
                    <span class="meta-value">ID: {{ $filters['devise_id'] }}</span>
                </div>
                @endif
                
                @if(!empty($filters['date_debut']) || !empty($filters['date_fin']))
                <div class="meta-item">
                    <span class="meta-label">Période</span>
                    <span class="meta-value">
                        @if(!empty($filters['date_debut'])) Du {{ date('d/m/Y', strtotime($filters['date_debut'])) }} @endif
                        @if(!empty($filters['date_fin'])) Au {{ date('d/m/Y', strtotime($filters['date_fin'])) }} @endif
                    </span>
                </div>
                @endif
                
                <div class="meta-item">
                    <span class="meta-label">Date d'édition</span>
                    <span class="meta-value">{{ $date ?? now()->format('d/m/Y H:i') }}</span>
                </div>
            </div>
        </div>
        @endif

        <!-- Statistiques globales -->
        @if(!empty($stats))
        <div class="totaux-section">
            <div class="totaux-title">RÉCAPITULATIF GLOBAL</div>
            <div class="totaux-grid">
                <div class="totaux-item">
                    <span class="totaux-valeur">{{ $stats['total'] ?? 0 }}</span>
                    <span class="totaux-label">TRANSACTIONS</span>
                </div>
                <div class="totaux-item">
                    <span class="totaux-valeur">{{ number_format($stats['montant_total'] ?? 0, 0, ',', ' ') }}</span>
                    <span class="totaux-label">MONTANT TOTAL</span>
                </div>
                @if(!empty($stats['par_devise']))
                    @foreach($stats['par_devise'] as $devise => $data)
                    <div class="totaux-item">
                        <span class="totaux-valeur">{{ number_format($data['montant'], 0, ',', ' ') }}</span>
                        <span class="totaux-devise">{{ $devise }}</span>
                        <span class="totaux-label">{{ $data['nombre'] }} TRANSACTION(S)</span>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
        @endif

        <!-- Tableau des paiements -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Élève</th>
                        <th>Matricule</th>
                        <th>Classe</th>
                        <th>Frais</th>
                        <th>Montant</th>
                        <th>Devise</th>
                        <th>Reste</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($paiements ?? [] as $paiement)
                    <tr>
                        <td>{{ $paiement->date_paiement instanceof \Carbon\Carbon ? $paiement->date_paiement->format('d/m/Y') : date('d/m/Y', strtotime($paiement->date_paiement)) }}</td>
                        <td>
                            @if($paiement->eleve)
                                {{ $paiement->eleve->inscription->nom_complet_eleve ?? $paiement->eleve->nom_complet ?? 'N/A' }}
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $paiement->eleve->matricule ?? 'N/A' }}</td>
                        <td>
                            @if($paiement->eleve && $paiement->eleve->classe)
                                {{ $paiement->eleve->classe->nom ?? '' }}
                                @if($paiement->eleve->classe->section)
                                    ({{ $paiement->eleve->classe->section->nom_section ?? '' }})
                                @endif
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $paiement->frscolaire->designation ?? 'Paiement libre' }}</td>
                        <td class="montant">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</td>
                        <td>
                            <span class="badge" style="background: {{ ($paiement->devise->code ?? 'CDF') == 'USD' ? '#e1f0fa' : '#e6f7e6' }}; color: {{ ($paiement->devise->code ?? 'CDF') == 'USD' ? '#0a5e8a' : '#2e7d32' }};">
                                {{ $paiement->devise->code ?? 'CDF' }}
                            </span>
                        </td>
                        <td class="reste">{{ ($paiement->reste_a_payer ?? 0) > 0 ? number_format($paiement->reste_a_payer, 0, ',', ' ') : '-' }}</td>
                        <td>
                            @php
                                $statut = $paiement->statut ?? 'inconnu';
                                $badgeClass = match($statut) {
                                    'complet' => 'badge-success',
                                    'partiel' => 'badge-warning',
                                    'annule' => 'badge-danger',
                                    'en_retard' => 'badge-secondary',
                                    default => 'badge-info'
                                };
                            @endphp
                            <span class="badge {{ $badgeClass }}">{{ ucfirst($statut) }}</span>
                            @if(($paiement->nombre_paiements ?? 1) > 1)
                                <br><small class="text-muted">({{ $paiement->nombre_paiements }} paiements)</small>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center" style="padding: 40px; color: #8b5e3c;">
                            Aucun paiement trouvé pour cette sélection
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Section signature -->
        <div class="signature-section">
            <div class="signature-grid">
                <div class="signature-block">
                    <div class="signature-line"></div>
                    <div class="signature-label">SIGNATURE DU RESPONSABLE</div>
                </div>
                <div class="signature-block" style="text-align: right;">
                    <div class="signature-line"></div>
                    <div class="signature-label">CACHET DE L'ÉTABLISSEMENT</div>
                </div>
            </div>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <div class="footer-content">
                <div>Rapport généré le {{ date('d/m/Y à H:i') }}</div>
                <div>Page {PAGE_NUM} / {PAGE_COUNT}</div>
            </div>
        </div>
    </div>
</body>
</html>