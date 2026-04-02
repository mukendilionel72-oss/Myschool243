@extends('base-eleve')

@section('title')
    Relevé de notes - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Relevé de notes</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.notes') }}">Mes notes</a></li>
                    <li class="breadcrumb-item active">Relevé de notes</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex d-md-none">
                        <a href="javascript:void(0)" class="page-header-right-close-toggle">
                            <i class="feather-arrow-left me-2"></i>
                            <span>Retour</span>
                        </a>
                    </div>
                </div>
                <div class="d-md-none d-flex align-items-center">
                    <a href="javascript:void(0)" class="page-header-right-open-toggle">
                        <i class="feather-align-right fs-20"></i>
                    </a>
                </div>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- [ En-tête ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="text-white mb-2">Relevé de notes</h2>
                                    <p class="text-white mb-0 opacity-75">
                                        <i class="feather-user me-2"></i>{{ $eleve->personne->nom_complet }} 
                                        <span class="mx-2">|</span>
                                        <i class="feather-hash me-2"></i>{{ $eleve->matricule }}
                                        <span class="mx-2">|</span>
                                        <i class="feather-book-open me-2"></i>{{ $classe->nom ?? 'Classe non définie' }}
                                    </p>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('dashboard.eleve.releve-notes.pdf') }}" class="btn btn-light" target="_blank">
                                        <i class="feather-download me-2"></i>PDF
                                    </a>
                                    <a href="{{ route('dashboard.eleve.releve-notes.export') }}" class="btn btn-light">
                                        <i class="feather-printer me-2"></i>Imprimer
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ En-tête ] end -->

                <!-- [ Statistiques ] start -->
                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-bar-chart-2 fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['moyenne_generale'] }}/20</h2>
                                    <span class="text-muted">Moyenne générale</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-star fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['meilleure_note'] }}/20</h2>
                                    <span class="text-muted">Meilleure note</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                    <i class="feather-trending-down fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['moins_bonne_note'] }}/20</h2>
                                    <span class="text-muted">Moins bonne note</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                    <i class="feather-layers fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['nb_matieres'] }}</h2>
                                    <span class="text-muted">Matières</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques ] end -->

                <!-- [ Graphique des moyennes par matière ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Moyennes par matière
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="matieresChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
                <!-- [ Graphique des moyennes par matière ] end -->

                <!-- [ Relevé détaillé ] start -->
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-bar-chart-2 me-2"></i>
                                Détail par matière
                            </h5>
                            <div class="card-header-action">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                        data-bs-toggle="dropdown">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="{{ route('dashboard.eleve.releve-notes.pdf') }}" class="dropdown-item" target="_blank">
                                            <i class="feather-download me-2"></i>Télécharger PDF
                                        </a>
                                        <a href="{{ route('dashboard.eleve.releve-notes.export') }}" class="dropdown-item">
                                            <i class="feather-printer me-2"></i>Imprimer
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a href="{{ route('dashboard.eleve.notes') }}" class="dropdown-item">
                                            <i class="feather-arrow-left me-2"></i>Toutes mes notes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @forelse($releveParMatiere as $matiereData)
                                <div class="mb-4 border rounded-3 overflow-hidden">
                                    <div class="bg-light p-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-0 fw-bold">
                                                {{ $matiereData['matiere_nom'] }}
                                                @if($matiereData['matiere_code'])
                                                    <span class="badge bg-soft-secondary text-secondary ms-2">
                                                        {{ $matiereData['matiere_code'] }}
                                                    </span>
                                                @endif
                                            </h6>
                                            <small class="text-muted">
                                                Coefficient {{ $matiereData['coefficient'] }} · 
                                                {{ $matiereData['nombre_evaluations'] }} évaluation(s)
                                            </small>
                                        </div>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="text-end">
                                                <span class="fw-bold fs-5">{{ $matiereData['moyenne'] }}/20</span>
                                                <br>
                                                <small class="text-muted">Moyenne</small>
                                            </div>
                                            <div style="width: 80px;">
                                                <div class="progress" style="height: 8px;">
                                                    @php
                                                        $pourcentageMatiere = ($matiereData['moyenne'] / 20) * 100;
                                                        $progressClass = 'bg-success';
                                                        if ($pourcentageMatiere < 50) $progressClass = 'bg-danger';
                                                        elseif ($pourcentageMatiere < 60) $progressClass = 'bg-warning';
                                                        elseif ($pourcentageMatiere < 70) $progressClass = 'bg-info';
                                                    @endphp
                                                    <div class="progress-bar {{ $progressClass }}" 
                                                         style="width: {{ $pourcentageMatiere }}%"></div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="table-responsive">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Date</th>
                                                    <th>Évaluation</th>
                                                    <th>Type</th>
                                                    <th>Note</th>
                                                    <th>Appréciation</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($matiereData['notes'] as $note)
                                                    @php
                                                        $pourcentageNote = ($note->cote_obtenue / $note->evaluation->note_max) * 100;
                                                        $badgeClass = 'bg-soft-warning text-warning';
                                                        if ($pourcentageNote >= 80) $badgeClass = 'bg-soft-success text-success';
                                                        elseif ($pourcentageNote >= 60) $badgeClass = 'bg-soft-primary text-primary';
                                                        elseif ($pourcentageNote >= 50) $badgeClass = 'bg-soft-info text-info';
                                                        else $badgeClass = 'bg-soft-danger text-danger';
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $note->evaluation->date_evaluation ? \Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y') : '-' }}</td>
                                                        <td>{{ $note->evaluation->titre ?? 'Évaluation' }}</td>
                                                        <td>
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                {{ $note->evaluation->type_evaluation->nom ?? 'N/A' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="d-flex align-items-center gap-2">
                                                                <span class="fw-semibold">{{ $note->cote_obtenue }}/{{ $note->evaluation->note_max }}</span>
                                                                <span class="badge {{ $badgeClass }}">{{ round($pourcentageNote, 1) }}%</span>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            @if($note->mention)
                                                                <span class="badge bg-soft-success text-success">{{ $note->mention }}</span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                <tr class="table-active">
                                                    <td colspan="3" class="text-end fw-bold">Moyenne de la matière :</td>
                                                    <td>
                                                        <span class="fw-bold fs-6">{{ $matiereData['moyenne'] }}/20</span>
                                                        <small class="text-muted ms-2">(Coef {{ $matiereData['coefficient'] }})</small>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $mentionMatiere = '';
                                                            if ($matiereData['moyenne'] >= 16) $mentionMatiere = 'Excellence';
                                                            elseif ($matiereData['moyenne'] >= 14) $mentionMatiere = 'Très bien';
                                                            elseif ($matiereData['moyenne'] >= 12) $mentionMatiere = 'Bien';
                                                            elseif ($matiereData['moyenne'] >= 10) $mentionMatiere = 'Passable';
                                                            else $mentionMatiere = 'Insuffisant';
                                                        @endphp
                                                        <span class="badge bg-soft-info text-info">{{ $mentionMatiere }}</span>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-5">
                                    <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                                    <p class="text-muted">Aucune note disponible pour générer un relevé</p>
                                    <a href="{{ route('dashboard.eleve.notes') }}" class="btn btn-primary mt-2">
                                        <i class="feather-arrow-left me-2"></i>Voir mes notes
                                    </a>
                                </div>
                            @endforelse

                            <!-- Récapitulatif général -->
                            @if($releveParMatiere->isNotEmpty())
                                <div class="mt-4 p-4 bg-light rounded-3">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <span class="text-muted d-block">Moyenne générale</span>
                                                <span class="fw-bold fs-3">{{ $stats['moyenne_generale'] }}/20</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <span class="text-muted d-block">Moyenne pondérée</span>
                                                <span class="fw-bold fs-3">{{ $stats['moyenne_ponderee'] }}/20</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <span class="text-muted d-block">Total coefficients</span>
                                                <span class="fw-bold fs-3">{{ $stats['total_coefficients'] }}</span>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <span class="text-muted d-block">Total évaluations</span>
                                                <span class="fw-bold fs-3">{{ $stats['total_notes'] }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- [ Relevé détaillé ] end -->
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
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        .fs-10 {
            font-size: 10px;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
        }

        .fs-16 {
            font-size: 16px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .fs-40 {
            font-size: 40px;
        }

        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .fw-bold {
            font-weight: 600;
        }

        .fw-semibold {
            font-weight: 500;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-sm {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        td {
            vertical-align: middle;
        }

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .badge.bg-soft-primary a,
        .badge.bg-soft-info a,
        .badge.bg-soft-success a,
        .badge.bg-soft-warning a {
            text-decoration: none;
        }

        .badge.bg-soft-primary a:hover,
        .badge.bg-soft-info a:hover,
        .badge.bg-soft-success a:hover,
        .badge.bg-soft-warning a:hover {
            opacity: 0.8;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .btn-outline-primary {
            border-color: #3454d1;
            color: #3454d1;
        }
        
        .btn-outline-primary:hover {
            background-color: #3454d1;
            color: white;
        }
        
        .avatar-text.bg-primary {
            background-color: #3454d1 !important;
        }
        
        .avatar-text.bg-info {
            background-color: #17a2b8 !important;
        }
        
        .avatar-text.bg-success {
            background-color: #28a745 !important;
        }
        
        .avatar-text.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        
        .avatar-text.bg-danger {
            background-color: #dc3545 !important;
        }
        
        .bg-light {
            background-color: #f8f9fa !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        $(document).ready(function() {
            // ============ GRAPHIQUE DES MOYENNES PAR MATIÈRE ============
            var graphiqueData = @json($graphiqueData ?? []);
            
            if (graphiqueData && graphiqueData.length > 0) {
                var matieres = graphiqueData.map(item => item.matiere);
                var moyennes = graphiqueData.map(item => item.moyenne);
                
                var options = {
                    series: [{
                        name: 'Moyenne (/20)',
                        data: moyennes
                    }],
                    chart: {
                        height: 350,
                        type: 'bar',
                        toolbar: { show: true }
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            horizontal: false,
                            columnWidth: '55%',
                        }
                    },
                    dataLabels: { enabled: false },
                    colors: ['#3454d1'],
                    grid: { borderColor: '#e7e7e7' },
                    xaxis: {
                        categories: matieres,
                        title: { text: 'Matières' },
                        labels: { rotate: -45, style: { fontSize: '11px' } }
                    },
                    yaxis: {
                        title: { text: 'Note /20' },
                        min: 0,
                        max: 20,
                        labels: { formatter: function(val) { return val + '/20'; } }
                    },
                    tooltip: {
                        y: { formatter: function(val) { return val + '/20'; } }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#matieresChart"), options);
                chart.render();
            } else {
                $('#matieresChart').html(`
                    <div class="text-center py-5">
                        <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">Aucune donnée disponible pour le graphique</p>
                    </div>
                `);
            }
        });
    </script>
@endpush