@extends('base-eleve')

@section('title')
    Notes par matière - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Notes par matière</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.notes') }}">Mes notes</a></li>
                    <li class="breadcrumb-item active">{{ $matiere->nom ?? 'Matière' }}</li>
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
                <!-- [ En-tête matière ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-xl bg-white text-primary rounded-circle me-4">
                                    {{ substr($matiere->nom, 0, 1) }}
                                </div>
                                <div>
                                    <h2 class="text-white mb-2">{{ $matiere->nom }}</h2>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-white text-primary px-3 py-2">
                                            <i class="feather-hash me-1"></i> {{ $matiere->code }}
                                        </span>
                                        <span class="badge bg-white text-primary px-3 py-2">
                                            <i class="feather-bar-chart-2 me-1"></i> Coefficient {{ $matiere->coefficient }}
                                        </span>
                                        <span class="badge bg-white text-primary px-3 py-2">
                                            <i class="feather-clock me-1"></i> {{ $stats['total_notes'] ?? 0 }} évaluation(s)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ En-tête matière ] end -->

                <!-- [ Statistiques de la matière ] start -->
                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-bar-chart-2 fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ number_format($stats['moyenne'], 2) }}/20</h2>
                                    <span class="text-muted">Moyenne</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ ($stats['moyenne'] / 20) * 100 }}%">
                                    </div>
                                </div>
                                <span class="text-muted fs-12 mt-1 d-block">
                                    {{ round(($stats['moyenne'] / 20) * 100, 1) }}% de réussite
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                    <i class="feather-star fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ number_format($stats['meilleure'], 2) }}/20</h2>
                                    <span class="text-muted">Meilleure note</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted fs-12">
                                    <i class="feather-award me-1"></i>
                                    @php
                                        $pourcentageMeilleure = ($stats['meilleure'] / 20) * 100;
                                    @endphp
                                    @if($pourcentageMeilleure >= 80)
                                        Excellence
                                    @elseif($pourcentageMeilleure >= 60)
                                        Très bien
                                    @else
                                        À améliorer
                                    @endif
                                </span>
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
                                    <h2 class="fw-bold mb-0">{{ number_format($stats['moins_bonne'], 2) }}/20</h2>
                                    <span class="text-muted">Moins bonne note</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted fs-12">
                                    <i class="feather-alert-circle me-1"></i>
                                    Point à améliorer
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-trending-up fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['evolution'] }}%</h2>
                                    <span class="text-muted">Évolution</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="badge bg-{{ $stats['evolution'] >= 0 ? 'success' : 'danger' }} text-white">
                                    <i class="feather-{{ $stats['evolution'] >= 0 ? 'trending-up' : 'trending-down' }} me-1"></i>
                                    {{ $stats['evolution'] >= 0 ? '+' : '' }}{{ $stats['evolution'] }}%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques de la matière ] end -->

                <!-- [ Graphique d'évolution ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution des notes - {{ $matiere->nom }}
                            </h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Actualiser">
                                        <a href="{{ route('dashboard.eleve.notes.matiere', $matiere->id) }}"
                                            class="avatar-text avatar-xs bg-warning">
                                            <i class="feather-refresh-cw"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="matiereNotesChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
                <!-- [ Graphique d'évolution ] end -->

                <!-- [ Tableau des notes de la matière ] start -->
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-bar-chart-2 me-2"></i>
                                Liste des évaluations - {{ $matiere->nom }}
                            </h5>
                            <div class="card-header-action">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                        data-bs-toggle="dropdown">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="{{ route('dashboard.eleve.notes') }}" class="dropdown-item">
                                            <i class="feather-arrow-left me-2"></i>Toutes les notes
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="col">Évaluation</th>
                                            <th scope="col">Type</th>
                                            <th scope="col">Note</th>
                                            <th scope="col">Appréciation</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Période</th>
                                            <th scope="col" class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($notes as $note)
                                            @php
                                                $pourcentage = ($note->cote_obtenue / $note->evaluation->note_max) * 100;
                                                $badgeClass = 'bg-soft-warning text-warning';
                                                if ($pourcentage >= 80) $badgeClass = 'bg-soft-success text-success';
                                                elseif ($pourcentage >= 60) $badgeClass = 'bg-soft-primary text-primary';
                                                elseif ($pourcentage >= 50) $badgeClass = 'bg-soft-info text-info';
                                                else $badgeClass = 'bg-soft-danger text-danger';
                                            @endphp
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold">{{ $note->evaluation->titre ?? 'Évaluation' }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-secondary text-secondary">
                                                        {{ $note->evaluation->type_evaluation->nom ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="fw-bold fs-16 me-2">{{ $note->cote_obtenue }}/{{ $note->evaluation->note_max }}</span>
                                                        <span class="badge {{ $badgeClass }}">{{ round($pourcentage, 1) }}%</span>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($note->mention)
                                                        <span class="badge bg-soft-success text-success">{{ $note->mention }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>{{ $note->evaluation->date_evaluation ? \Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y') : '-' }}</td>
                                                <td>
                                                    <span class="badge bg-soft-info text-info">
                                                        S{{ $note->evaluation->semestre ?? '1' }} - P{{ $note->evaluation->periode ?? '1' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" onclick="showNoteDetails({{ $note->id }})">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="feather-bar-chart-2 fs-40 mb-3 d-block"></i>
                                                        <p class="mb-2 fw-semibold">Aucune note pour cette matière</p>
                                                        <p class="fs-13 mb-3">Aucune évaluation n'a encore été enregistrée.</p>
                                                        <a href="{{ route('dashboard.eleve.notes') }}" class="btn btn-primary btn-sm mt-2">
                                                            <i class="feather-arrow-left me-1"></i>Retour aux notes
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Tableau des notes de la matière ] end -->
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

<!-- Modal des détails de note -->
<div class="modal fade" id="noteDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails de la note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="noteDetailsContent">
                <!-- Contenu chargé dynamiquement -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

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
            padding: 0.25rem 0.5rem;
        }

        .fs-12 {
            font-size: 12px;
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

        .avatar-text.avatar-xl {
            width: 80px;
            height: 80px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: 600;
        }

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        $(document).ready(function() {
            // ============ GRAPHIQUE D'ÉVOLUTION ============
            var evolutionData = @json($evolutionNotes ?? []);
            var periodesData = @json($periodesNotes ?? []);

            if (evolutionData.length > 0 && evolutionData[0] !== 0) {
                var options = {
                    series: [{
                        name: 'Moyenne',
                        data: evolutionData
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        zoom: { enabled: false },
                        toolbar: { show: true }
                    },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: 3 },
                    colors: ['#3454d1'],
                    grid: { borderColor: '#e7e7e7' },
                    markers: { size: 4, colors: ['#3454d1'] },
                    xaxis: {
                        categories: periodesData,
                        title: { text: 'Évaluations' }
                    },
                    yaxis: {
                        title: { text: 'Note /20' },
                        min: 0,
                        max: 20,
                        labels: { formatter: function(val) { return val + '/20' } }
                    },
                    tooltip: {
                        y: { formatter: function(val) { return val + '/20' } }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#matiereNotesChart"), options);
                chart.render();
            } else {
                $('#matiereNotesChart').html(`
                    <div class="text-center py-5">
                        <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                        <p class="text-muted">Aucune donnée disponible pour le graphique</p>
                    </div>
                `);
            }

            // ============ FONCTIONS DES MODALES ============
            window.showNoteDetails = function(noteId) {
                $('#noteDetailsContent').html('<p class="text-center">Chargement...</p>');
                $('#noteDetailsModal').modal('show');
                
                setTimeout(function() {
                    $('#noteDetailsContent').html(`
                        <p><strong>Note détaillée</strong></p>
                        <p>Fonctionnalité à développer</p>
                    `);
                }, 500);
            };
        });
    </script>
@endpush