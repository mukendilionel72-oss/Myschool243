<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $titre }} - SchoolApp RDC</title>
    <style>
        /* ============ STYLES GÉNÉRAUX ============ */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', 'Courier New', monospace;
            background: white;
            color: #333;
            line-height: 1.4;
            font-size: 11px;
            margin: 0;
            padding: 15px;
        }
        
        .pdf-container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
        }
        
        /* ============ EN-TÊTE ============ */
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #3454d1;
        }
        
        .header h1 {
            font-size: 22px;
            font-weight: bold;
            color: #3454d1;
            margin: 0 0 5px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .header h2 {
            font-size: 16px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 5px 0;
        }
        
        .header h3 {
            font-size: 14px;
            font-weight: normal;
            color: #7f8c8d;
            margin: 0;
        }
        
        /* ============ INFORMATIONS ============ */
        .info-section {
            margin-bottom: 20px;
            padding: 12px;
            background-color: #f8f9fc;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            font-size: 11px;
        }
        
        .info-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .info-item {
            flex: 1;
            min-width: 200px;
        }
        
        .info-item strong {
            color: #3454d1;
            font-weight: 600;
            display: inline-block;
            min-width: 100px;
        }
        
        .info-item span {
            color: #2c3e50;
        }
        
        .filtres-actifs {
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px dashed #dee2e6;
        }
        
        .filtres-actifs .badge {
            display: inline-block;
            padding: 4px 10px;
            background-color: #e7f1ff;
            color: #3454d1;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 500;
            margin-right: 8px;
            margin-bottom: 5px;
        }
        
        /* Style pour le filtre spécifique */
        .filtre-specifique {
            background-color: #3454d1;
            color: white !important;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 5px;
        }
        
        /* ============ TABLEAU CALENDRIER ============ */
        .calendrier-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        
        .calendrier-table th {
            background-color: #3454d1;
            color: white;
            font-weight: 600;
            font-size: 12px;
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #2c3e50;
        }
        
        .calendrier-table th.jour-header {
            background-color: #2c3e50;
            font-size: 13px;
        }
        
        .calendrier-table th.jour-header small {
            font-size: 10px;
            font-weight: normal;
            display: block;
            color: #e9ecef;
            margin-top: 3px;
        }
        
        .calendrier-table td {
            border: 1px solid #dee2e6;
            padding: 8px 5px;
            vertical-align: top;
            height: 90px;
        }
        
        .calendrier-table td.heure-cell {
            background-color: #f8f9fa;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
            color: #2c3e50;
            width: 70px;
        }
        
        .cours-cell {
            background-color: #f0f4ff;
        }
        
        .cours-contenu {
            background-color: rgba(52, 84, 209, 0.08);
            border-left: 4px solid #3454d1;
            border-radius: 4px;
            padding: 6px 4px;
            height: 100%;
            line-height: 1.3;
        }
        
        .cours-matiere {
            font-weight: 600;
            font-size: 11px;
            color: #3454d1;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .cours-classe {
            font-weight: 500;
            font-size: 10px;
            color: #2c3e50;
            margin-bottom: 2px;
        }
        
        .cours-enseignant {
            font-size: 9px;
            color: #6c757d;
            margin-bottom: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .cours-salle {
            font-size: 9px;
            font-weight: 500;
            color: #28a745;
        }
        
        .cellule-vide {
            color: #ced4da;
            font-size: 11px;
            text-align: center;
            font-style: italic;
        }
        
        /* ============ LÉGENDE ============ */
        .legende {
            display: flex;
            gap: 25px;
            margin-bottom: 25px;
            padding: 10px 15px;
            background-color: #f8f9fa;
            border-radius: 6px;
            font-size: 10px;
        }
        
        .legende-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .legende-couleur {
            width: 18px;
            height: 18px;
            background-color: rgba(52, 84, 209, 0.1);
            border-left: 3px solid #3454d1;
            border-radius: 3px;
        }
        
        /* ============ RÉCAPITULATIF ============ */
        .recapitulatif {
            margin-top: 25px;
            padding: 15px;
            background-color: #f8f9fc;
            border: 1px solid #e9ecef;
            border-radius: 8px;
        }
        
        .recapitulatif h3 {
            font-size: 14px;
            font-weight: 600;
            color: #3454d1;
            margin: 0 0 12px 0;
            padding-bottom: 8px;
            border-bottom: 2px solid #3454d1;
        }
        
        .recapitulatif-grid {
            display: flex;
            gap: 25px;
        }
        
        .recapitulatif-col {
            flex: 1;
        }
        
        .recapitulatif-col h4 {
            font-size: 12px;
            font-weight: 600;
            color: #2c3e50;
            margin: 0 0 8px 0;
        }
        
        .recapitulatif-col ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .recapitulatif-col li {
            font-size: 10px;
            padding: 3px 0;
            border-bottom: 1px dotted #dee2e6;
        }
        
        .recapitulatif-col li:last-child {
            border-bottom: none;
        }
        
        .stats-globales {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .stat-badge {
            background-color: white;
            border: 1px solid #3454d1;
            border-radius: 20px;
            padding: 5px 12px;
            font-size: 10px;
            font-weight: 500;
        }
        
        .stat-badge strong {
            color: #3454d1;
            margin-right: 5px;
        }
        
        /* ============ PIED DE PAGE ============ */
        .footer {
            margin-top: 25px;
            padding-top: 12px;
            border-top: 2px solid #3454d1;
            text-align: center;
            font-size: 9px;
            color: #6c757d;
        }
        
        .footer p {
            margin: 3px 0;
        }
        
        /* ============ UTILITAIRES ============ */
        .text-center {
            text-align: center;
        }
        
        .text-muted {
            color: #6c757d;
        }
        
        .badge-info {
            background-color: #e7f1ff;
            color: #3454d1;
            padding: 3px 8px;
            border-radius: 4px;
            font-size: 9px;
        }
        
        /* ============ STYLES D'IMPRESSION ============ */
        @media print {
            body {
                padding: 0;
                background: white;
            }
            
            .header h1 {
                color: black;
            }
            
            .calendrier-table th {
                background-color: #2c3e50 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
            
            .cours-contenu {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="pdf-container">
        <!-- ============ EN-TÊTE ============ -->
        <div class="header">
            <h1>🏫 SCHOOLAPP RDC</h1>
            <h2>{{ $titre }}</h2>
            <h3>{{ $sousTitre }}</h3>
            
            <!-- 👇 Affichage du filtre spécifique (enseignant ou classe) -->
            @if(isset($filtreSpecifique))
                <div style="margin-top: 10px;">
                    <span class="filtre-specifique">{{ $filtreSpecifique }}</span>
                </div>
            @endif
        </div>

        <!-- ============ INFORMATIONS ============ -->
        <div class="info-section">
            <div class="info-grid">
                <div class="info-item">
                    <strong>Établissement :</strong> 
                    <span>{{ $etablissementNom ?? 'Complexe Scolaire' }}</span>  <!-- 👈 CORRIGÉ -->
                </div>
                <div class="info-item">
                    <strong>Année scolaire :</strong> 
                    <span>{{ $anneeScolaire->annee ?? $anneeScolaire->code ?? '2024-2025' }}</span>
                </div>
                <div class="info-item">
                    <strong>Imprimé le :</strong> 
                    <span>{{ $dateGeneration }}</span>
                </div>
                <div class="info-item">
                    <strong>Par :</strong> 
                    <span>{{ $userName ?? 'Administrateur' }}</span>  <!-- 👈 CORRIGÉ -->
                </div>
            </div>
            
            @if(!empty($filtresActifs))
            <div class="filtres-actifs">
                <span class="badge-info">Filtres actifs :</span>
                @foreach($filtresActifs as $filtre)
                    <span class="badge">{{ $filtre }}</span>
                @endforeach
            </div>
            @endif
        </div>

        <!-- ============ STATS GLOBALES ============ -->
        <div class="stats-globales">
            <span class="stat-badge"><strong>Total cours :</strong> {{ $totalCours }}</span>
            <span class="stat-badge"><strong>Jours :</strong> Lundi à Vendredi</span>
        </div>

        <!-- ============ TABLEAU CALENDRIER ============ -->
        <table class="calendrier-table">
            <thead>
                <tr>
                    <th>HEURE</th>
                    @foreach($joursSemaine as $jour)
                        <th class="jour-header">
                            {{ strtoupper($jour) }}<br>
                            <small>{{ $dates[$jour] }}</small>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @forelse($heures as $heure)
                    <tr>
                        <td class="heure-cell">{{ $heure }}</td>
                        
                        @foreach($joursSemaine as $jour)
                            @php
                                $coursCellule = collect($cours[$jour] ?? [])->filter(function($c) use ($heure) {
                                    $debut = Carbon\Carbon::parse($c->heure_debut)->format('H:i');
                                    $fin = Carbon\Carbon::parse($c->heure_fin)->format('H:i');
                                    return $debut <= $heure && $fin > $heure;
                                })->first();
                            @endphp
                            
                            <td class="{{ $coursCellule ? 'cours-cell' : '' }}">
                                @if($coursCellule)
                                    <div class="cours-contenu">
                                        <div class="cours-matiere">{{ \Illuminate\Support\Str::limit($coursCellule->matiere->nom ?? 'N/A', 20) }}</div>
                                        <div class="cours-classe">{{ $coursCellule->class->nom ?? 'N/A' }}</div>
                                        <div class="cours-enseignant">{{ \Illuminate\Support\Str::limit($coursCellule->enseignant->nom_complet ?? 'N/A', 18) }}</div>
                                        <div class="cours-salle">Salle {{ $coursCellule->class->salle ?? '?' }}</div>
                                    </div>
                                @else
                                    <div class="cellule-vide">—</div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding: 30px;">
                            Aucun cours programmé pour cette période
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- ============ LÉGENDE ============ -->
        <div class="legende">
            <div class="legende-item">
                <div class="legende-couleur"></div>
                <span>Cours programmé</span>
            </div>
            <div class="legende-item">
                <span class="badge-info">{{ $totalCours }} cours affichés</span>
            </div>
        </div>

        <!-- ============ RÉCAPITULATIF ============ -->
        @if($enseignantsListe->isNotEmpty() || $sallesListe->isNotEmpty())
        <div class="recapitulatif">
            <h3>📊 RÉCAPITULATIF</h3>
            
            <div class="recapitulatif-grid">
                @if($enseignantsListe->isNotEmpty())
                <div class="recapitulatif-col">
                    <h4>👨‍🏫 ENSEIGNANTS</h4>
                    <ul>
                        @foreach($enseignantsListe as $enseignant)
                            <li>
                                {{ $enseignant }} 
                                <span style="float: right; color: #3454d1; font-weight: 500;">
                                    ({{ $coursParEnseignant[$enseignant] ?? 0 }} cours)
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @if($sallesListe->isNotEmpty())
                <div class="recapitulatif-col">
                    <h4>🏢 SALLES UTILISÉES</h4>
                    <ul>
                        @foreach($sallesListe as $salleItem)
                            <li>
                                Salle {{ $salleItem }} 
                                <span style="float: right; color: #3454d1; font-weight: 500;">
                                    ({{ $coursParSalle[$salleItem] ?? 0 }} cours)
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- ============ PIED DE PAGE ============ -->
        <div class="footer">
            <p>📅 Document généré par SchoolApp RDC – {{ date('Y') }}</p>
            <p>🔒 Tous droits réservés – Ce document est confidentiels</p>
            <p class="text-muted">Page 1/1 • Généré le {{ $dateGeneration }}</p>
        </div>
    </div>
</body>
</html>