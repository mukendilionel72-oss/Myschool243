@extends('base-eleve')

@section('title')
    Notes par période - {{ $libellePeriode }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Notes par période</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.notes') }}">Mes notes</a></li>
                    <li class="breadcrumb-item active">{{ $libellePeriode }}</li>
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
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="row">
                <!-- [ En-tête période ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-xl bg-white text-primary rounded-circle me-4">
                                    {{ substr($libellePeriode, 0, 1) }}
                                </div>
                                <div>
                                    <h2 class="text-white mb-2">{{ $libellePeriode }}</h2>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="badge bg-white text-primary px-3 py-2">
                                            <i class="feather-bar-chart-2 me-1"></i> {{ $stats['total'] ?? 0 }} évaluation(s)
                                        </span>
                                        <span class="badge bg-white text-primary px-3 py-2">
                                            <i class="feather-layers me-1"></i> {{ $stats['matieres'] ?? 0 }} matière(s)
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ En-tête période ] end -->

                <!-- [ Statistiques de la période ] start -->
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
                        </div>
                    </div>
                </div>

                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-layers fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['matieres'] }}</h2>
                                    <span class="text-muted">Matières évaluées</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques de la période ] end -->

                <!-- [ Graphique d'évolution ] start -->
                @if(!empty($evolutionNotes) && $evolutionNotes[0] != 0)
                <div class="col-xxl-12 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution des notes - {{ $libellePeriode }}
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="periodeNotesChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
                @endif
                <!-- [ Graphique d'évolution ] end -->

                <!-- [ Tableau des notes ] start -->
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-bar-chart-2 me-2"></i>
                                Liste des évaluations - {{ $libellePeriode }}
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
                                            <th scope="col">Matière</th>
                                            <th scope="col">Évaluation</th>
                                            <th scope="col">Note</th>
                                            <th scope="col">Appréciation</th>
                                            <th scope="col">Date</th>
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
                                                    <span class="fw-semibold">{{ $note->evaluation->matiere->nom ?? 'N/A' }}</span>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold d-block">{{ $note->evaluation->titre ?? 'Évaluation' }}</span>
                                                    <small class="text-muted">{{ $note->evaluation->type_evaluation->nom ?? '' }}</small>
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
                                                <td class="text-end">
                                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" onclick="showNoteDetails({{ $note->id }})">
                                                        <i class="feather-eye"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="feather-bar-chart-2 fs-40 mb-3 d-block"></i>
                                                        <p class="mb-2 fw-semibold">Aucune note pour cette période</p>
                                                        <p class="fs-13 mb-3">Aucune évaluation n'a encore été enregistrée pour {{ $libellePeriode }}.</p>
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
                        @if ($notes->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted">
                                        Affichage de {{ $notes->firstItem() }} à {{ $notes->lastItem() }} sur {{ $notes->total() }} notes
                                    </div>
                                    <div>
                                        {{ $notes->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- [ Tableau des notes ] end -->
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
        
        .fs-16 {
            font-size: 16px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        $(document).ready(function() {
            // Graphique d'évolution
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

                var chart = new ApexCharts(document.querySelector("#periodeNotesChart"), options);
                chart.render();
            }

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
@endsection