@php
    use Carbon\Carbon;
    
    // Définir les jours de la semaine
    $joursSemaine = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
    
    // Récupérer les filtres pour l'affichage avec section pour les classes
    $filtresTexte = [];
    if (!empty($classeId)) {
        $classe = App\Models\Classe::with('section', 'option')->find($classeId);
        $classeComplet = $classe->nom ?? 'N/A';
        if ($classe && $classe->option) {
            $classeComplet .= ' - ' . $classe->option->nom_option;
        }
        if ($classe && $classe->section) {
            $classeComplet .= ' (' . ($classe->section->nom_section ?? $classe->section->nom) . ')';
        }
        $filtresTexte[] = 'Classe : ' . $classeComplet;
    }
    if (!empty($enseignantId)) {
        $enseignant = App\Models\Enseignant::find($enseignantId);
        $filtresTexte[] = 'Enseignant : ' . ($enseignant->nom_complet ?? 'N/A');
    }
    if (!empty($salle)) {
        $filtresTexte[] = 'Salle : ' . $salle;
    }
    
    // Récupérer le nom de l'utilisateur connecté
    $user = auth()->user();
    $userName = 'Administrateur';
    
    if ($user) {
        if (!empty($user->name)) {
            $userName = $user->name;
        } elseif (!empty($user->nom) && !empty($user->prenom)) {
            $userName = $user->prenom . ' ' . $user->nom;
        } elseif (!empty($user->nom)) {
            $userName = $user->nom;
        } elseif (!empty($user->username)) {
            $userName = $user->username;
        } elseif (!empty($user->email)) {
            $userName = explode('@', $user->email)[0];
        }
    }
    
    // Récupérer le nom de l'établissement
    $etablissementNom = 'Complexe Scolaire';
    
    if (isset($etablissement) && $etablissement) {
        $etablissementNom = $etablissement->nom;
    } elseif ($user && $user->personne && $user->personne->etablissement) {
        $etablissementNom = $user->personne->etablissement->nom;
    } elseif ($user && $user->enseignant && $user->enseignant->etablissement) {
        $etablissementNom = $user->enseignant->etablissement->nom;
    } elseif ($user && $user->eleve && $user->eleve->inscription && $user->eleve->inscription->etablissement) {
        $etablissementNom = $user->eleve->inscription->etablissement->nom;
    } elseif (session('etablissement_id')) {
        $etablissement = App\Models\Etablissement::find(session('etablissement_id'));
        $etablissementNom = $etablissement->nom ?? 'Complexe Scolaire';
    }
@endphp

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Horaire des cours - SchoolApp RDC</title>
    <style>
        /* ============ STYLES GÉNÉRAUX ============ */
        body {
            font-family: 'DejaVu Sans', 'Segoe UI', Roboto, Arial, sans-serif;
            margin: 20px;
            background: white;
            color: #333;
            font-size: 12px;
            line-height: 1.5;
        }
        
        .print-preview {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* ============ EN-TÊTE ============ */
        .preview-header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #888;
        }
        
        .preview-title {
            font-size: 26px;
            font-weight: bold;
            color: #555;
            margin: 0;
            text-transform: uppercase;
        }
        
        .preview-subtitle {
            font-size: 20px;
            font-weight: 600;
            color: #666;
            margin: 5px 0 0 0;
        }
        
        /* ============ INFORMATIONS ============ */
        .preview-info {
            margin-bottom: 20px;
            padding: 12px;
            background-color: #f5f5f5;
            border: 1px solid #ccc;
            border-radius: 8px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .info-left {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }
        
        .info-right {
            display: flex;
            gap: 20px;
            text-align: right;
        }
        
        .info-item {
            display: flex;
            align-items: center;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
            margin-right: 5px;
        }
        
        .info-value {
            color: #444;
        }
        
        /* ============ FILTRES ACTIFS ============ */
        .filtres-actifs {
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #f0f0f0;
            border-radius: 6px;
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }
        
        .filtres-label {
            font-weight: 600;
            color: #666;
        }
        
        .filtre-badge {
            background-color: #e0e0e0;
            color: #444;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
        }
        
        .stats-container {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            justify-content: flex-start;
        }
        
        .stat-badge {
            background-color: #f0f0f0;
            border-radius: 4px;
            padding: 6px 15px;
            font-size: 13px;
            color: #444;
        }
        
        .stat-badge strong {
            color: #555;
            margin-right: 5px;
            font-weight: 600;
        }
        
        /* ============ TABLEAU ============ */
        .preview-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            border: 2px solid #aaa;
            table-layout: fixed;
            background-color: #f5f5f5;
            font-size: 14px;
        }
        
        .preview-table th {
            background-color: #e0e0e0;
            color: #444;
            font-weight: 600;
            padding: 12px 8px;
            text-align: center;
            border: 1px solid #aaa;
            font-size: 15px;
        }
        
        .preview-table td {
            border: 1px solid #aaa;
            padding: 10px 5px;
            vertical-align: middle;
            height: 65px;
            text-align: center;
            background-color: #f5f5f5;
            color: #444;
        }
        
        .heure-cell {
            background-color: #e8e8e8;
            font-weight: 600;
            text-align: center;
            width: 70px;
            color: #444;
        }
        
        .cell-avec-cours {
            background-color: #e0e0e0;
        }
        
        .cours-nom {
            font-weight: 500;
            color: #444;
            font-size: 14px;
            padding: 5px 0;
            white-space: normal;
            word-wrap: break-word;
            text-align: center;
        }
        
        .cellule-vide {
            color: #999;
            text-align: center;
            font-style: italic;
            font-size: 14px;
        }
        
        /* ============ LÉGENDE ============ */
        .preview-legende {
            display: flex;
            gap: 25px;
            margin-bottom: 20px;
            padding: 8px 15px;
            background-color: #f0f0f0;
            border-radius: 6px;
        }
        
        .legende-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .legende-couleur {
            width: 20px;
            height: 20px;
            background-color: #e0e0e0;
            border-left: 3px solid #888;
            border-radius: 3px;
        }
        
        .legende-badge {
            background-color: #e8e8e8;
            color: #444;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 13px;
        }
        
        /* ============ RÉCAPITULATIF ============ */
        .recapitulatif {
            margin-top: 20px;
            padding: 15px;
            background-color: #f5f5f5;
            border: 1px solid #ccc;
            border-radius: 8px;
        }
        
        .recapitulatif-title {
            font-size: 16px;
            font-weight: 600;
            color: #555;
            margin: 0 0 10px 0;
            padding-bottom: 5px;
            border-bottom: 2px solid #888;
        }
        
        .recapitulatif-grid {
            display: flex;
            gap: 25px;
        }
        
        .recapitulatif-col {
            flex: 1;
        }
        
        .recapitulatif-subtitle {
            font-size: 14px;
            font-weight: 600;
            color: #555;
            margin: 0 0 8px 0;
        }
        
        .recapitulatif-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .recapitulatif-list li {
            font-size: 13px;
            padding: 4px 0;
            border-bottom: 1px dotted #aaa;
            display: flex;
            justify-content: space-between;
            color: #444;
        }
        
        /* ============ PIED DE PAGE ============ */
        .preview-footer {
            margin-top: 20px;
            padding-top: 10px;
            border-top: 2px solid #888;
            text-align: center;
            font-size: 11px;
            color: #666;
        }
        
        /* ============ STYLES D'IMPRESSION ============ */
        @media print {
            body { margin: 0; padding: 15px; }
            .preview-table th { background-color: #e0e0e0 !important; color: #444 !important; }
            .cell-avec-cours { background-color: #e0e0e0 !important; }
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    </style>
</head>
<body>
    <div class="print-preview">
        <!-- EN-TÊTE -->
        <div class="preview-header">
            <h1 class="preview-title"><strong class="text-uppercase">{{ $etablissementNom }}</strong></h1>
            <h2 class="preview-subtitle">HORAIRE DES COURS</h2>
        </div>

        <!-- INFORMATIONS -->
        <div class="preview-info">
            <div class="info-left">
                <div class="info-item">
                    <span class="info-label">Établissement :</span>
                    <span class="info-value">{{ $etablissementNom }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Imprimé le :</span>
                    <span class="info-value">{{ now()->format('d/m/Y à H:i') }}</span>
                </div>
            </div>
            
            <div class="info-right">
                <div class="info-item">
                    <span class="info-label">Année scolaire :</span>
                    <span class="info-value">{{ $anneeScolaire->annee ?? $anneeScolaire->code ?? '2024-2025' }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Par :</span>
                    <span class="info-value">{{ $userName }}</span>  <!-- 👈 NOM DE L'UTILISATEUR -->
                </div>
            </div>
        </div>

        <!-- FILTRES ACTIFS -->
        @if(!empty($filtresTexte))
        <div class="filtres-actifs">
            <span class="filtres-label">Filtres :</span>
            @foreach($filtresTexte as $filtre)
                <span class="filtre-badge">{{ $filtre }}</span>
            @endforeach
        </div>
        @endif

        <!-- STATS -->
        <div class="stats-container">
            <span class="stat-badge"><strong>Total cours :</strong> {{ $tousCours->count() }}</span>
            <span class="stat-badge"><strong>Jours :</strong> Lundi à Vendredi</span>
        </div>

        <!-- TABLEAU -->
        <table class="preview-table">
            <thead>
                <tr>
                    <th style="width: 70px;">HEURE</th>
                    @foreach($joursSemaine as $jour)
                        <th>{{ strtoupper($jour) }}</th>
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
                                    $debut = Carbon::parse($c->heure_debut)->format('H:i');
                                    $fin = Carbon::parse($c->heure_fin)->format('H:i');
                                    return $debut <= $heure && $fin > $heure;
                                })->first();
                            @endphp
                            
                            <td class="{{ $coursCellule ? 'cell-avec-cours' : '' }}">
                                @if($coursCellule)
                                    <div class="cours-nom">{{ $coursCellule->matiere->nom ?? 'N/A' }}</div>
                                @else
                                    <div class="cellule-vide">—</div>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 30px;">
                            Aucun cours programmé pour cette période
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- LÉGENDE -->
        <div class="preview-legende">
            <div class="legende-item">
                <div class="legende-couleur"></div>
                <span>Cours programmé</span>
            </div>
            <div class="legende-item">
                <span class="legende-badge">{{ $tousCours->count() }} cours</span>
            </div>
        </div>

        <!-- RÉCAPITULATIF -->
        @php
            $enseignantsListe = $tousCours->pluck('enseignant.nom_complet')->unique()->filter();
            $sallesListe = $tousCours->pluck('class.salle')->unique()->filter();
            
            $coursParEnseignant = [];
            foreach ($enseignantsListe as $enseignant) {
                $coursParEnseignant[$enseignant] = $tousCours->where('enseignant.nom_complet', $enseignant)->count();
            }
            
            $coursParSalle = [];
            foreach ($sallesListe as $salleItem) {
                $coursParSalle[$salleItem] = $tousCours->where('class.salle', $salleItem)->count();
            }
        @endphp

        @if($enseignantsListe->isNotEmpty() || $sallesListe->isNotEmpty())
        <div class="recapitulatif">
            <h3 class="recapitulatif-title">📊 RÉCAPITULATIF</h3>
            
            <div class="recapitulatif-grid">
                @if($enseignantsListe->isNotEmpty())
                <div class="recapitulatif-col">
                    <h4 class="recapitulatif-subtitle">ENSEIGNANTS</h4>
                    <ul class="recapitulatif-list">
                        @foreach($enseignantsListe as $enseignant)
                            <li>
                                {{ $enseignant }} 
                                <span>({{ $coursParEnseignant[$enseignant] ?? 0 }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
                
                @if($sallesListe->isNotEmpty())
                <div class="recapitulatif-col">
                    <h4 class="recapitulatif-subtitle">SALLES</h4>
                    <ul class="recapitulatif-list">
                        @foreach($sallesListe as $salleItem)
                            <li>
                                Salle {{ $salleItem }} 
                                <span>({{ $coursParSalle[$salleItem] ?? 0 }})</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
                @endif
            </div>
        </div>
        @endif

        <!-- PIED DE PAGE -->
        <div class="preview-footer">
            <p>Document développé par SmartConceptions – {{ date('Y') }}</p>
            <p>Généré le {{ now()->format('d/m/Y à H:i:s') }}</p>
        </div>
    </div>
</body>
</html>