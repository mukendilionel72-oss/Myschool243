@extends('base')

@section('title', 'Aperçu du rapport financier - SchoolApp RDC')

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Aperçu du rapport financier</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.rapports-finance.index', ['tab' => 'paiements']) }}">Finance</a></li>
                    <li class="breadcrumb-item">Rapports</li>
                    <li class="breadcrumb-item active">Aperçu</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.rapports-finance.index', ['tab' => 'paiements']) }}" class="btn btn-soft-secondary">
                            <i class="feather-arrow-left me-2"></i>Retour
                        </a>
                        <button onclick="window.print()" class="btn btn-info">
                            <i class="feather-printer me-2"></i>Imprimer / PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body custom-card-action p-4">
                            
                            <!-- ===== CONTENU DU RAPPORT ===== -->
                            <div class="rapport-container">
                                <!-- EN-TÊTE DU RAPPORT -->
                                <div class="rapport-header" style="text-align: center; margin-bottom: 30px; border-bottom: 2px solid #3454d1; padding-bottom: 15px;">
                                    <h1 style="font-size: 24px; font-weight: bold; margin: 0; color: #3454d1;">RAPPORT FINANCIER</h1>
                                    <h2 style="font-size: 18px; margin: 5px 0; color: #333;">PAIEMENTS DES FRAIS SCOLAIRES</h2>
                                    <div style="font-size: 14px; font-weight: bold; color: #6c757d; margin-top: 5px;">
                                        NUMÉRO DU RAPPORT : RAPP-{{ date('Ymd') }}-{{ rand(100, 999) }}
                                    </div>
                                </div>

                                <!-- PÉRIODE DE PAIEMENT -->
                                <table class="table table-bordered mb-4">
                                    <tr>
                                        <th style="width: 200px; background-color: #f8f9fa;">PÉRIODE DE PAIEMENT</th>
                                        <td>
                                            DU : {{ $filters['date_debut'] ?? $paiements->min('date_paiement')?->format('d/m/Y') ?? date('d/m/Y', strtotime('-30 days')) }} 
                                            AU : {{ $filters['date_fin'] ?? $paiements->max('date_paiement')?->format('d/m/Y') ?? date('d/m/Y') }}
                                        </td>
                                    </tr>
                                </table>

                                <!-- ÉTABLISSEMENT -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">ÉTABLISSEMENT</h5>
                                <table class="table table-bordered">
                                    <tr>
                                        <th style="width: 200px; background-color: #f8f9fa;">NOM</th>
                                        <td>: {{ $etablissement->nom ?? 'Complexe Scolaire La Réussite' }}</td>
                                        <th style="width: 200px; background-color: #f8f9fa;">SIGLE</th>
                                        <td>: {{ $etablissement->sigle ?? 'CSLR' }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #f8f9fa;">ADRESSE</th>
                                        <td>: {{ $etablissement->adresse ?? 'Kinshasa/Gombe' }}</td>
                                        <th style="background-color: #f8f9fa;">ANNÉE SCOLAIRE</th>
                                        <td>: {{ $anneeScolaire->annee ?? $filters['annee_scolaire_id'] ?? '2025-2026' }}</td>
                                    </tr>
                                    <tr>
                                        <th style="background-color: #f8f9fa;">RESPONSABLE</th>
                                        <td colspan="3">: {{ $user->name ?? 'Directeur Financier' }}</td>
                                    </tr>
                                </table>

                                <!-- RÉCAPITULATIF GÉNÉRAL -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">RÉCAPITULATIF GÉNÉRAL</h5>
                                <table class="table table-bordered">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>INDICATEUR</th>
                                            <th>VALEUR</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Total des paiements</td>
                                            <td><strong>{{ number_format($stats['montant_total'] ?? 0, 0, ',', ' ') }} USD</strong></td>
                                        </tr>
                                        <tr>
                                            <td>Nombre de transactions</td>
                                            <td><strong>{{ $stats['total'] ?? 0 }}</strong></td>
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
                                    </tbody>
                                </table>

                                <!-- RÉPARTITION PAR STATUT -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">RÉPARTITION PAR STATUT</h5>
                                <table class="table table-bordered">
                                    <thead class="table-primary">
                                        <tr>
                                            <th>STATUT</th>
                                            <th>BARRE</th>
                                            <th>NOMBRE</th>
                                            <th>POURCENTAGE</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $totalPaiements = $stats['total'] ?? 1;
                                            $complet = $paiements->where('statut', 'complet')->count();
                                            $partiel = $paiements->where('statut', 'partiel')->count();
                                            $enRetard = $paiements->where('statut', 'en_retard')->count();
                                            $completBar = round(($complet / $totalPaiements) * 10);
                                            $partielBar = round(($partiel / $totalPaiements) * 10);
                                            $enRetardBar = round(($enRetard / $totalPaiements) * 10);
                                        @endphp
                                        <tr>
                                            <td>✅ Complet</td>
                                            <td><span style="font-family: monospace;">[{{ str_repeat('█', $completBar) }}{{ str_repeat('░', 10 - $completBar) }}]</span></td>
                                            <td>{{ $complet }}</td>
                                            <td>{{ $totalPaiements > 0 ? round(($complet / $totalPaiements) * 100) : 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td>⚠️ Partiel</td>
                                            <td><span style="font-family: monospace;">[{{ str_repeat('█', $partielBar) }}{{ str_repeat('░', 10 - $partielBar) }}]</span></td>
                                            <td>{{ $partiel }}</td>
                                            <td>{{ $totalPaiements > 0 ? round(($partiel / $totalPaiements) * 100) : 0 }}%</td>
                                        </tr>
                                        <tr>
                                            <td>🔴 En retard</td>
                                            <td><span style="font-family: monospace;">[{{ str_repeat('█', $enRetardBar) }}{{ str_repeat('░', 10 - $enRetardBar) }}]</span></td>
                                            <td>{{ $enRetard }}</td>
                                            <td>{{ $totalPaiements > 0 ? round(($enRetard / $totalPaiements) * 100) : 0 }}%</td>
                                        </tr>
                                    </tbody>
                                </table>

                                <!-- DÉTAIL PAR ÉLÈVE -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">DÉTAIL PAR ÉLÈVE</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-primary">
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
                                </div>

                                <!-- LISTE DES PAIEMENTS -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">LISTE DES PAIEMENTS</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-primary">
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
                                                            <span class="badge bg-soft-warning text-warning">⚠️ Partiel</span>
                                                        @elseif($paiement->statut == 'complet')
                                                            <span class="badge bg-soft-success text-success">✅ Complet</span>
                                                        @elseif($paiement->statut == 'en_retard')
                                                            <span class="badge bg-soft-danger text-danger">🔴 En retard</span>
                                                        @else
                                                            <span class="badge bg-soft-secondary text-secondary">{{ ucfirst($paiement->statut) }}</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <!-- RÉPARTITION PAR TYPE DE FRAIS -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">RÉPARTITION PAR TYPE DE FRAIS</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-primary">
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
                                                        <span style="font-family: monospace;">[{{ str_repeat('█', $barre) }}{{ str_repeat('░', 10 - $barre) }}]</span>
                                                    </td>
                                                </tr>
                                            @endforeach
                                            <tr class="table-secondary">
                                                <td><strong>TOTAL GÉNÉRAL</strong></td>
                                                <td><strong>{{ number_format($totalPayeGlobal, 0, ',', ' ') }} USD</strong></td>
                                                <td><strong>{{ number_format($totalResteGlobal, 0, ',', ' ') }} USD</strong></td>
                                                <td><strong>{{ number_format($totalPayeGlobal + $totalResteGlobal, 0, ',', ' ') }} USD</strong></td>
                                                <td><strong>{{ $totalPayeGlobal + $totalResteGlobal > 0 ? round(($totalPayeGlobal / ($totalPayeGlobal + $totalResteGlobal)) * 100) : 0 }}%</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- SITUATION DES IMPAYÉS -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">SITUATION DES IMPAYÉS</h5>
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-primary">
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
                                                        <td><span class="badge bg-soft-danger text-danger" style="font-size: 14px;">{{ number_format($paiementsFrais->first()->reste_a_payer, 0, ',', ' ') }} USD</span></td>
                                                        <td>{{ $paiementsFrais->first()->eleve->nom_complet ?? 'N/A' }}</td>
                                                    </tr>
                                                @endif
                                            @endforeach
                                            <tr class="table-secondary">
                                                <td><strong>TOTAL IMPAYÉ</strong></td>
                                                <td><strong>{{ number_format($totalResteGlobal, 0, ',', ' ') }} USD</strong></td>
                                                <td><strong>{{ $paiements->groupBy('eleve_id')->count() }} élève(s) concerné(s)</strong></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

                                <!-- SYNTHÈSE GÉNÉRALE -->
                                <h5 class="section-title" style="font-weight: bold; margin: 20px 0 10px; border-left: 4px solid #3454d1; padding-left: 10px;">SYNTHÈSE GÉNÉRALE</h5>
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <div class="mb-3">
                                            <strong style="color: #3454d1;">📊 RÉSUMÉ DE LA SITUATION</strong>
                                        </div>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">├── {{ $paiements->groupBy('eleve_id')->count() }} élève(s) ont effectué {{ $stats['total'] ?? $paiements->count() }} paiements</li>
                                            <li class="mb-2">├── Total collecté : <strong>{{ number_format($stats['montant_total'] ?? $paiements->sum('montant_paye'), 0, ',', ' ') }} USD</strong></li>
                                            <li class="mb-2">├── Total impayé : <strong class="text-danger">{{ number_format($totalResteGlobal, 0, ',', ' ') }} USD</strong></li>
                                            <li class="mb-2">├── Taux de recouvrement global : <strong>{{ $totalPayeGlobal + $totalResteGlobal > 0 ? round(($totalPayeGlobal / ($totalPayeGlobal + $totalResteGlobal)) * 100) : 0 }}%</strong></li>
                                            <li class="mb-2">└── {{ $paiements->where('statut', 'complet')->count() }} paiements complets, {{ $paiements->where('statut', 'partiel')->count() }} partiels, {{ $paiements->where('statut', 'en_retard')->count() }} en retard</li>
                                        </ul>

                                        <hr>

                                        <div class="mb-3">
                                            <strong style="color: #dc3545;">⚠️ POINTS D'ATTENTION</strong>
                                        </div>
                                        <ul class="list-unstyled">
                                            @forelse($paiements->groupBy('frais_id') as $fraisId => $paiementsFrais)
                                                @if(($paiementsFrais->first()->reste_a_payer ?? 0) > 10000)
                                                <li class="mb-2">├── {{ $paiementsFrais->first()->frscolaire->designation ?? 'Frais' }} : <strong>{{ number_format($paiementsFrais->first()->reste_a_payer, 0, ',', ' ') }} USD</strong> restants</li>
                                                @endif
                                            @empty
                                                <li class="mb-2">├── Aucun point d'attention majeur</li>
                                            @endforelse
                                        </ul>

                                        <hr>

                                        <div class="mb-3">
                                            <strong style="color: #0dcaf0;">🔍 RECOMMANDATIONS</strong>
                                        </div>
                                        <ul class="list-unstyled">
                                            <li class="mb-2">├── Contacter d'urgence les élèves avec impayés importants</li>
                                            <li class="mb-2">├── Mettre en place un échéancier de paiement</li>
                                            <li class="mb-2">├── Vérifier la situation scolaire des élèves concernés</li>
                                            <li class="mb-2">└── Envisager une procédure de recouvrement si nécessaire</li>
                                        </ul>
                                    </div>
                                </div>

                                <!-- PIED DE PAGE -->
                                <div class="footer" style="margin-top: 40px; text-align: right; border-top: 2px solid #3454d1; padding-top: 15px;">
                                    <div>RAPPORT GÉNÉRÉ LE {{ now()->format('d/m/Y') }} À {{ now()->format('H:i:s') }}</div>
                                    <div class="signature" style="margin-top: 10px; font-weight: bold;">SIGNÉ : {{ $user->name ?? 'LE DIRECTEUR FINANCIER' }}</div>
                                    <div style="margin-top: 10px; font-size: 11px; color: #6c757d;">© SMARTCONCEPTION © {{ now()->format('Y') }}</div>
                                </div>
                            </div>
                            <!-- ===== FIN CONTENU DU RAPPORT ===== -->

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->

        <!-- [ Footer ] start -->
        @include('Home/container/Footer-page')
        <!-- [ Footer ] end -->

        <!-- [Theme Customizer] start -->
        @include('Home/container/Theme-Customizer')
        <!-- [Theme Customizer] end -->
    </div>
</main>
@endsection

@push('styles')
<style>
    /* Styles pour l'impression */
    @media print {
        .page-header, .back-btn, .btn-info, .footer-page, .theme-customizer {
            display: none !important;
        }
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        .rapport-container {
            padding: 0 !important;
        }
        .table {
            border: 1px solid #000 !important;
        }
        .table th {
            background-color: #3454d1 !important;
            color: white !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .badge {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .bg-soft-success { background-color: #d4edda !important; }
        .bg-soft-warning { background-color: #fff3cd !important; }
        .bg-soft-danger { background-color: #f8d7da !important; }
    }

    /* Styles généraux */
    .section-title {
        font-size: 16px;
        font-weight: 600;
        margin: 25px 0 15px;
        border-left: 4px solid #3454d1;
        padding-left: 10px;
        color: #3454d1;
    }

    .table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }

    .table-primary th {
        background-color: #3454d1 !important;
        color: white !important;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.5rem 0.75rem;
    }

    .bg-soft-success {
        background-color: rgba(40, 167, 69, 0.1);
        color: #28a745;
    }

    .bg-soft-warning {
        background-color: rgba(255, 193, 7, 0.1);
        color: #ffc107;
    }

    .bg-soft-danger {
        background-color: rgba(220, 53, 69, 0.1);
        color: #dc3545;
    }
</style>
@endpush