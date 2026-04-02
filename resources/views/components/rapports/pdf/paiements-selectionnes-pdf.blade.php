@php
    use Carbon\Carbon;
@endphp

<style>
    /* Styles pour le rapport financier */
    .rapport-container {
        font-family: 'Arial', 'Helvetica', sans-serif;
        background: white;
        padding: 15px;
        max-width: 210mm;
        margin: 0 auto;
    }
    
    .rapport-header {
        text-align: center;
        margin-bottom: 20px;
        border: 2px solid #000;
        padding: 15px;
        background-color: #f9f9f9;
    }
    
    .rapport-header h1 {
        font-size: 18px;
        font-weight: bold;
        margin: 5px 0;
        text-transform: uppercase;
        letter-spacing: 2px;
    }
    
    .rapport-header h2 {
        font-size: 14px;
        margin: 3px 0;
        color: #333;
    }
    
    .rapport-header .numero {
        font-size: 12px;
        font-weight: bold;
        color: #3454d1;
        margin-top: 5px;
    }
    
    .section-title {
        font-weight: bold;
        font-size: 14px;
        margin: 15px 0 10px 0;
        text-align: left;
        text-transform: uppercase;
        border-left: 6px solid #3454d1;
        padding: 5px 0 5px 10px;
        background-color: #f0f0f0;
        border-bottom: 1px solid #000;
    }
    
    .info-grid {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
        border: 1px solid #000;
    }
    
    .info-grid td {
        padding: 8px 10px;
        border: 1px solid #000;
        font-size: 11px;
    }
    
    .info-grid td.label {
        font-weight: bold;
        background-color: #f0f0f0;
        width: 200px;
    }
    
    .data-table {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0;
        border: 2px solid #000;
    }
    
    .data-table th {
        background-color: #3454d1;
        color: white;
        padding: 10px;
        text-align: left;
        font-size: 11px;
        text-transform: uppercase;
        border: 1px solid #000;
    }
    
    .data-table td {
        padding: 8px 10px;
        border: 1px solid #000;
        font-size: 11px;
    }
    
    .data-table .total-row {
        background-color: #f0f0f0;
        font-weight: bold;
    }
    
    .statut-badge {
        padding: 3px 8px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: bold;
    }
    
    .statut-partiel {
        background-color: #fff3cd;
        color: #856404;
        border: 1px solid #856404;
    }
    
    .statut-complet {
        background-color: #d4edda;
        color: #155724;
        border: 1px solid #155724;
    }
    
    .statut-retard {
        background-color: #f8d7da;
        color: #721c24;
        border: 1px solid #721c24;
    }
    
    .progress-bar {
        display: inline-block;
        font-family: 'Courier New', monospace;
        font-size: 14px;
        letter-spacing: 2px;
    }
    
    .separator {
        border-top: 2px dashed #666;
        margin: 20px 0;
    }
    
    .footer {
        margin-top: 30px;
        padding: 15px;
        border-top: 2px solid #000;
        text-align: right;
        font-size: 11px;
        background-color: #f9f9f9;
    }
    
    .footer .signature {
        margin-top: 20px;
        font-weight: bold;
    }
    
    .synthese-box {
        border: 2px solid #000;
        padding: 15px;
        margin: 15px 0;
        background-color: #f9f9f9;
    }
    
    .synthese-item {
        margin: 8px 0;
        font-size: 11px;
        line-height: 1.6;
    }
    
    .synthese-item strong {
        color: #3454d1;
        min-width: 150px;
        display: inline-block;
    }
    
    .total-impaye {
        font-size: 14px;
        font-weight: bold;
        color: #dc3545;
        background-color: #f8d7da;
        padding: 5px 10px;
        border-radius: 5px;
    }
</style>

<div class="rapport-container">
    <!-- ===== EN-TÊTE DU RAPPORT ===== -->
    <div class="rapport-header">
        <h1>RAPPORT FINANCIER</h1>
        <h2>PAIEMENTS DES FRAIS SCOLAIRES</h2>
        <div class="numero">NUMÉRO DU RAPPORT : RAPP-{{ date('Ymd') }}-{{ rand(100, 999) }}</div>
    </div>

    <!-- ===== PÉRIODE DE PAIEMENT ===== -->
    <table class="info-grid">
        <tr>
            <td class="label">PÉRIODE DE PAIEMENT</td>
            <td colspan="3">
                DU : {{ $date_debut ?? $filters['date_debut'] ?? date('d/m/Y', strtotime('-30 days')) }} 
                AU : {{ $date_fin ?? $filters['date_fin'] ?? date('d/m/Y') }}
            </td>
        </tr>
    </table>

    <!-- ===== ÉTABLISSEMENT ===== -->
    <div class="section-title">ÉTABLISSEMENT</div>
    <table class="info-grid">
        <tr>
            <td class="label">NOM</td>
            <td>: {{ $etablissement->nom ?? 'Complexe Scolaire La Réussite' }}</td>
            <td class="label">SIGLE</td>
            <td>: {{ $etablissement->sigle ?? 'CSLR' }}</td>
        </tr>
        <tr>
            <td class="label">ADRESSE</td>
            <td>: {{ $etablissement->adresse ?? '123, Avenue de l\'École, Kinshasa/Gombe' }}</td>
            <td class="label">ANNÉE SCOLAIRE</td>
            <td>: {{ $anneeScolaire->annee ?? $filters['annee_scolaire_id'] ?? '2025-2026' }}</td>
        </tr>
        <tr>
            <td class="label">CLASSE</td>
            <td>: {{ $classe->nom_complet ?? $filters['classe_id'] ?? 'Toutes classes' }}</td>
            <td class="label">DEVISE</td>
            <td>: {{ $devise->code ?? 'USD/FC' }}</td>
        </tr>
        <tr>
            <td class="label">RESPONSABLE</td>
            <td colspan="3">: Directeur Financier</td>
        </tr>
    </table>

    <!-- ===== RÉCAPITULATIF GÉNÉRAL ===== -->
    <div class="section-title">RÉCAPITULATIF GÉNÉRAL</div>
    <table class="data-table">
        <tr>
            <th>INDICATEUR</th>
            <th>VALEUR</th>
        </tr>
        <tr>
            <td>Total des paiements</td>
            <td><strong>{{ number_format($stats['montant_total'] ?? $paiementsStats['montant_total'] ?? 0, 0, ',', ' ') }} USD</strong></td>
        </tr>
        <tr>
            <td>Nombre de transactions</td>
            <td><strong>{{ $stats['total'] ?? $paiementsStats['total'] ?? 0 }}</strong></td>
        </tr>
        <tr>
            <td>Élèves concernés</td>
            <td><strong>{{ $paiements->groupBy('eleve_id')->count() }}</strong></td>
        </tr>
        <tr>
            <td>Types de frais</td>
            <td><strong>{{ $paiements->groupBy('frais_id')->count() }}</strong></td>
        </tr>
        <tr>
            <td>Paiements complets</td>
            <td><strong>{{ $paiements->where('statut', 'complet')->count() }}</strong></td>
        </tr>
        <tr>
            <td>Paiements partiels</td>
            <td><strong>{{ $paiements->where('statut', 'partiel')->count() }}</strong></td>
        </tr>
        <tr>
            <td>Paiements en retard</td>
            <td><strong>{{ $paiements->where('statut', 'en_retard')->count() }}</strong></td>
        </tr>
        <tr>
            <td>Moyenne par paiement</td>
            <td><strong>{{ $stats['total'] > 0 ? number_format($stats['montant_total'] / $stats['total'], 0, ',', ' ') : 0 }} USD</strong></td>
        </tr>
    </table>

    <!-- ===== RÉPARTITION PAR STATUT ===== -->
    <div class="section-title">RÉPARTITION PAR STATUT</div>
    <table class="data-table">
        @php
            $totalPaiements = $stats['total'] ?? $paiementsStats['total'] ?? 1;
            $complet = $paiements->where('statut', 'complet')->count();
            $partiel = $paiements->where('statut', 'partiel')->count();
            $enRetard = $paiements->where('statut', 'en_retard')->count();
            $completBar = round(($complet / $totalPaiements) * 10);
            $partielBar = round(($partiel / $totalPaiements) * 10);
            $enRetardBar = round(($enRetard / $totalPaiements) * 10);
        @endphp
        <tr>
            <th>STATUT</th>
            <th>BARRE</th>
            <th>NOMBRE</th>
            <th>POURCENTAGE</th>
        </tr>
        <tr>
            <td>✅ Complet</td>
            <td><span class="progress-bar">[{{ str_repeat('█', $completBar) }}{{ str_repeat('░', 10 - $completBar) }}]</span></td>
            <td>{{ $complet }}</td>
            <td>{{ $totalPaiements > 0 ? round(($complet / $totalPaiements) * 100) : 0 }}%</td>
        </tr>
        <tr>
            <td>⚠️ Partiel</td>
            <td><span class="progress-bar">[{{ str_repeat('█', $partielBar) }}{{ str_repeat('░', 10 - $partielBar) }}]</span></td>
            <td>{{ $partiel }}</td>
            <td>{{ $totalPaiements > 0 ? round(($partiel / $totalPaiements) * 100) : 0 }}%</td>
        </tr>
        <tr>
            <td>🔴 En retard</td>
            <td><span class="progress-bar">[{{ str_repeat('█', $enRetardBar) }}{{ str_repeat('░', 10 - $enRetardBar) }}]</span></td>
            <td>{{ $enRetard }}</td>
            <td>{{ $totalPaiements > 0 ? round(($enRetard / $totalPaiements) * 100) : 0 }}%</td>
        </tr>
    </table>

    <!-- ===== DÉTAIL PAR ÉLÈVE ===== -->
    <div class="section-title">DÉTAIL PAR ÉLÈVE</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>NOM DE L'ÉLÈVE</th>
                <th>MATRICULE</th>
                <th>CLASSE</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paiements->groupBy('eleve_id') as $eleveId => $paiementsEleve)
                @php
                    $eleve = $paiementsEleve->first()->eleve;
                    $totalEleve = $paiementsEleve->sum('montant_paye');
                @endphp
                <tr>
                    <td><strong>{{ $eleve->nom_complet ?? 'N/A' }}</strong></td>
                    <td>{{ $eleve->matricule ?? 'N/A' }}</td>
                    <td>{{ $eleve->classe_complete ?? 'N/A' }}</td>
                    <td><strong>{{ number_format($totalEleve, 0, ',', ' ') }} USD</strong></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ===== LISTE DES PAIEMENTS ===== -->
    <div class="section-title">LISTE DES PAIEMENTS</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>DATE</th>
                <th>FRAIS</th>
                <th>MONTANT</th>
                <th>RESTE DÛ</th>
                <th>STATUT</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paiements as $paiement)
                <tr>
                    <td>{{ $paiement->date_paiement->format('d/m/Y') }}</td>
                    <td>{{ $paiement->frscolaire->designation ?? $paiement->motif ?? 'N/A' }}</td>
                    <td><strong>{{ number_format($paiement->montant_paye, 0, ',', ' ') }} USD</strong></td>
                    <td>{{ number_format($paiement->reste_a_payer, 0, ',', ' ') }} USD</td>
                    <td>
                        @if($paiement->statut == 'partiel')
                            <span class="statut-badge statut-partiel">⚠️ Partiel</span>
                        @elseif($paiement->statut == 'complet')
                            <span class="statut-badge statut-complet">✅ Complet</span>
                        @elseif($paiement->statut == 'en_retard')
                            <span class="statut-badge statut-retard">🔴 En retard</span>
                        @else
                            <span>{{ ucfirst($paiement->statut) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- ===== RÉPARTITION PAR TYPE DE FRAIS ===== -->
    <div class="section-title">RÉPARTITION PAR TYPE DE FRAIS</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>TYPE DE FRAIS</th>
                <th>PAYÉ</th>
                <th>RESTANT</th>
                <th>TOTAL</th>
                <th>TAUX</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPayeGlobal = 0;
                $totalResteGlobal = 0;
            @endphp
            @foreach($paiements->groupBy('frais_id') as $fraisId => $paiementsFrais)
                @php
                    $frais = $paiementsFrais->first()->frscolaire;
                    $paye = $paiementsFrais->sum('montant_paye');
                    $reste = $paiementsFrais->first()->reste_a_payer ?? 0;
                    $totalFrais = $paye + $reste;
                    $taux = $totalFrais > 0 ? round(($paye / $totalFrais) * 100) : 0;
                    $barre = round($taux / 10);
                    $totalPayeGlobal += $paye;
                    $totalResteGlobal += $reste;
                @endphp
                <tr>
                    <td><strong>{{ $frais->designation ?? 'N/A' }}</strong></td>
                    <td>{{ number_format($paye, 0, ',', ' ') }} USD</td>
                    <td>{{ number_format($reste, 0, ',', ' ') }} USD</td>
                    <td>{{ number_format($totalFrais, 0, ',', ' ') }} USD</td>
                    <td>
                        {{ $taux }}% 
                        <span class="progress-bar">[{{ str_repeat('█', $barre) }}{{ str_repeat('░', 10 - $barre) }}]</span>
                    </td>
                </tr>
            @endforeach
            <tr class="total-row">
                <td><strong>TOTAL GÉNÉRAL</strong></td>
                <td><strong>{{ number_format($totalPayeGlobal, 0, ',', ' ') }} USD</strong></td>
                <td><strong>{{ number_format($totalResteGlobal, 0, ',', ' ') }} USD</strong></td>
                <td><strong>{{ number_format($totalPayeGlobal + $totalResteGlobal, 0, ',', ' ') }} USD</strong></td>
                <td><strong>{{ $totalPayeGlobal + $totalResteGlobal > 0 ? round(($totalPayeGlobal / ($totalPayeGlobal + $totalResteGlobal)) * 100) : 0 }}%</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- ===== SITUATION DES IMPAYÉS ===== -->
    <div class="section-title">SITUATION DES IMPAYÉS</div>
    <table class="data-table">
        <thead>
            <tr>
                <th>FRAIS</th>
                <th>MONTANT RESTANT</th>
                <th>ÉLÈVE</th>
            </tr>
        </thead>
        <tbody>
            @foreach($paiements->groupBy('frais_id') as $fraisId => $paiementsFrais)
                @if(($paiementsFrais->first()->reste_a_payer ?? 0) > 0)
                    <tr>
                        <td>{{ $paiementsFrais->first()->frscolaire->designation ?? 'N/A' }}</td>
                        <td><strong class="total-impaye">{{ number_format($paiementsFrais->first()->reste_a_payer, 0, ',', ' ') }} USD</strong></td>
                        <td>{{ $paiementsFrais->first()->eleve->nom_complet ?? 'N/A' }}</td>
                    </tr>
                @endif
            @endforeach
            <tr class="total-row">
                <td><strong>TOTAL IMPAYÉ</strong></td>
                <td><strong>{{ number_format($totalResteGlobal, 0, ',', ' ') }} USD</strong></td>
                <td><strong>{{ $paiements->groupBy('eleve_id')->count() }} élève(s) concerné(s)</strong></td>
            </tr>
        </tbody>
    </table>

    <!-- ===== SYNTHÈSE GÉNÉRALE ===== -->
    <div class="section-title">SYNTHÈSE GÉNÉRALE</div>
    <div class="synthese-box">
        <div class="synthese-item">
            <strong>📊 RÉSUMÉ DE LA SITUATION</strong>
        </div>
        <div class="synthese-item">
            ├── {{ $paiements->groupBy('eleve_id')->count() }} élève(s) ont effectué {{ $stats['total'] ?? $paiements->count() }} paiements
        </div>
        <div class="synthese-item">
            ├── Total collecté : <strong>{{ number_format($stats['montant_total'] ?? $paiements->sum('montant_paye'), 0, ',', ' ') }} USD</strong>
        </div>
        <div class="synthese-item">
            ├── Total impayé : <strong class="total-impaye">{{ number_format($totalResteGlobal, 0, ',', ' ') }} USD</strong>
        </div>
        <div class="synthese-item">
            ├── Taux de recouvrement global : <strong>{{ $totalPayeGlobal + $totalResteGlobal > 0 ? round(($totalPayeGlobal / ($totalPayeGlobal + $totalResteGlobal)) * 100) : 0 }}%</strong>
        </div>
        <div class="synthese-item">
            └── {{ $paiements->where('statut', 'complet')->count() }} paiements complets, {{ $paiements->where('statut', 'partiel')->count() }} partiels, {{ $paiements->where('statut', 'en_retard')->count() }} en retard
        </div>

        <div class="separator"></div>

        <div class="synthese-item">
            <strong>⚠️ POINTS D'ATTENTION</strong>
        </div>
        @foreach($paiements->groupBy('frais_id') as $fraisId => $paiementsFrais)
            @if(($paiementsFrais->first()->reste_a_payer ?? 0) > 10000)
            <div class="synthese-item">
                ├── {{ $paiementsFrais->first()->frscolaire->designation ?? 'Frais' }} : <strong>{{ number_format($paiementsFrais->first()->reste_a_payer, 0, ',', ' ') }} USD</strong> restants
            </div>
            @endif
        @endforeach

        <div class="separator"></div>

        <div class="synthese-item">
            <strong>🔍 RECOMMANDATIONS</strong>
        </div>
        <div class="synthese-item">
            ├── Contacter d'urgence les élèves avec impayés importants
        </div>
        <div class="synthese-item">
            ├── Mettre en place un échéancier de paiement
        </div>
        <div class="synthese-item">
            ├── Vérifier la situation scolaire des élèves concernés
        </div>
        <div class="synthese-item">
            └── Envisager une procédure de recouvrement si nécessaire
        </div>
    </div>

    <!-- ===== PIED DE PAGE ===== -->
    <div class="footer">
        <div>RAPPORT GÉNÉRÉ LE {{ now()->format('d/m/Y') }} À {{ now()->format('H:i:s') }}</div>
        <div class="signature">SIGNÉ : LE DIRECTEUR FINANCIER</div>
        <div style="margin-top: 10px; font-size: 9px; color: #666;">© SMARTCONCEPTION © {{ now()->format('Y') }}</div>
    </div>
</div>