@extends('base-eleve')

@section('title')
    Espace Élève - {{ $inscription->nom_complet_eleve ?? 'Tableau de bord' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Mon espace élèves</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Tableau de bord élève</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-primary">Année:
                                {{ $inscription->annees_scolaire->annee ?? '2024-2025' }}</span>
                            <span class="badge bg-info">Matricule: {{ $eleve->matricule ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <!-- [ STATISTIQUES RAPIDES ] start -->
                <div class="row">
                    <!-- [Total notes] -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-book-open"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ $stats['total_notes'] ?? 0 }}</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Évaluations</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('dashboard.eleve.notes') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Moyenne générale</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $stats['moyenne_generale'] ?? 0 }}%</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-primary" role="progressbar"
                                            style="width: {{ $stats['moyenne_generale'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- [Absences] -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-calendar"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ $stats['total_absences'] ?? 0 }}</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Absences</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('dashboard.eleve.absences') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Justifiées</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $stats['absences_justifiees'] ?? 0 }}</span>
                                            <span
                                                class="fs-11 text-muted">({{ $stats['pourcentage_absences_justifiees'] ?? 0 }}%)</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-warning" role="progressbar"
                                            style="width: {{ $stats['pourcentage_absences_justifiees'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- [Bulletins] -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-file-text"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">{{ $stats['total_bulletins'] ?? 0 }}</div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Bulletins</h3>
                                        </div>
                                    </div>
                                    <a href="{{ route('dashboard.eleve.bulletins') }}" class="">
                                        <i class="feather-arrow-right"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Dernier bulletin</a>
                                        <div class="w-100 text-end">
                                            <span
                                                class="fs-12 text-dark">{{ $stats['dernier_bulletin']->pourcentage ?? 0 }}%</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-success" role="progressbar"
                                            style="width: {{ $stats['dernier_bulletin']->pourcentage ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- [Rang] -->
                    <div class="col-xxl-3 col-md-6">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-start justify-content-between mb-4">
                                    <div class="d-flex gap-4 align-items-center">
                                        <div class="avatar-text avatar-lg bg-gray-200">
                                            <i class="feather-award"></i>
                                        </div>
                                        <div>
                                            <div class="fs-4 fw-bold text-dark">
                                                @if ($stats['rang_classe'])
                                                    {{ $stats['rang_classe'] }}/{{ $stats['effectif_classe'] ?? 0 }}
                                                @else
                                                    N/A
                                                @endif
                                            </div>
                                            <h3 class="fs-13 fw-semibold text-truncate-1-line">Rang classe</h3>
                                        </div>
                                    </div>
                                    <a href="javascript:void(0);" class="">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                </div>
                                <div class="pt-4">
                                    <div class="d-flex align-items-center justify-content-between">
                                        <a href="javascript:void(0);"
                                            class="fs-12 fw-medium text-muted text-truncate-1-line">Progression année</a>
                                        <div class="w-100 text-end">
                                            <span class="fs-12 text-dark">{{ $stats['progression_annee'] ?? 0 }}%</span>
                                        </div>
                                    </div>
                                    <div class="progress mt-2 ht-3">
                                        <div class="progress-bar bg-danger" role="progressbar"
                                            style="width: {{ $stats['progression_annee'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- [GRAPHIQUE ÉVOLUTION NOTES] start -->
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Évolution des notes par période</h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning"
                                                data-bs-toggle="refresh"> </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                @php
                                    $hasData =
                                        !empty($evolutionNotes) &&
                                        !(count($evolutionNotes) == 1 && $evolutionNotes[0] == 0);
                                @endphp

                                @if ($hasData)
                                    <div id="evolution-notes-chart" style="height: 350px;"></div>
                                @else
                                    <div class="text-center py-5"
                                        style="min-height: 350px; display: flex; flex-direction: column; justify-content: center; align-items: center; background: #f8f9fa;">
                                        <div class="avatar-text avatar-xl bg-soft-info text-info mb-3"
                                            style="width: 80px; height: 80px; border-radius: 50%;">
                                            <i class="feather-bar-chart-2" style="font-size: 2.5rem;"></i>
                                        </div>
                                        <h5 class="text-muted mb-2">Aucune donnée pour le moment</h5>
                                        <p class="text-muted mb-3">Les notes que vous obtiendrez apparaîtront ici.</p>
                                        <div class="d-flex gap-2">
                                            <a href="{{ route('dashboard.eleve.notes') }}"
                                                class="btn btn-outline-primary">
                                                <i class="feather-eye me-1"></i> Voir mes notes
                                            </a>
                                            <a href="javascript:void(0);" class="btn btn-outline-secondary"
                                                onclick="window.location.reload()">
                                                <i class="feather-refresh-cw me-1"></i> Actualiser
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [INFORMATIONS PERSONNELLES ET DERNIÈRES NOTES] start -->
                <div class="row">
                    <!-- [Carte informations personnelles] -->
                    <div class="col-xxl-4">
                        <div class="card stretch stretch-full overflow-hidden">
                            <div class="bg-primary text-white">
                                <div class="p-4">
                                    <div class="text-start">
                                        <h4 class="text-reset">{{ $inscription->nom_complet_eleve }}</h4>
                                        <p class="text-reset m-0">{{ $classe->nom ?? 'Classe non assignée' }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <div class="hstack gap-3">
                                        <div class="avatar-text avatar-lg bg-info text-white p-2 rounded">
                                            <i class="feather-user"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="d-block fw-bold">{{ $inscription->date_naissance_eleve ? Carbon\Carbon::parse($inscription->date_naissance_eleve)->format('d/m/Y') : 'N/A' }}</span>
                                            <span class="fs-12 text-muted">Date naissance</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ $inscription->lieu_naissance_eleve ?? 'N/A' }}
                                        </div>
                                        <div class="fs-12 text-end">Lieu</div>
                                    </div>
                                </div>
                                <hr class="border-dashed my-3" />
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="hstack gap-3">
                                        <div class="avatar-text avatar-lg bg-success text-white p-2 rounded">
                                            <i class="feather-phone"></i>
                                        </div>
                                        <div>
                                            <span
                                                class="d-block fw-bold">{{ $inscription->telephone_urgence ?? ($eleve->tel_urgence ?? 'N/A') }}</span>
                                            <span class="fs-12 text-muted">Téléphone urgence</span>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark">{{ ucfirst($inscription->sexe_eleve ?? 'N/A') }}
                                        </div>
                                        <div class="fs-12 text-end">Sexe</div>
                                    </div>
                                </div>
                                @if ($inscription->informations_sante || $inscription->informations_alimentation)
                                    <hr class="border-dashed my-3" />
                                    <div class="mt-3">
                                        @if ($inscription->informations_sante)
                                            <div class="alert alert-warning py-2 mb-2">
                                                <i class="feather-alert-triangle me-1"></i>
                                                {{ $inscription->informations_sante }}
                                            </div>
                                        @endif
                                        @if ($inscription->informations_alimentation)
                                            <div class="alert alert-info py-2">
                                                <i class="feather-coffee me-1"></i>
                                                {{ $inscription->informations_alimentation }}
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- [Dernières notes] -->
                    <div class="col-xxl-8">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">Dernières notes</h5>
                                <div class="card-header-action">
                                    <a href="{{ route('dashboard.eleve.notes') }}" class="btn btn-sm btn-primary">
                                        Voir tout <i class="feather-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th>Matière</th>
                                                <th>Note</th>
                                                <th>Appréciation</th>
                                                <th>Date</th>
                                                <th class="text-end">Détails</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($dernieresNotes as $note)
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-3">
                                                            <div class="avatar-text bg-soft-primary text-primary">
                                                                <i class="feather-book"></i>
                                                            </div>
                                                            <div>
                                                                <span
                                                                    class="d-block fw-semibold">{{ $note->evaluation->matiere->nom ?? 'N/A' }}</span>
                                                                <span
                                                                    class="fs-12 text-muted">{{ $note->evaluation->type_evaluation->nom ?? '' }}</span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-bold fs-14">{{ $note->cote_obtenue }}/{{ $note->evaluation->note_max ?? 20 }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($note->mention)
                                                            <span
                                                                class="badge bg-soft-success text-success">{{ $note->mention }}</span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $note->evaluation->date_evaluation ? Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                            data-bs-toggle="tooltip" title="Voir détails">
                                                            <i class="feather-eye"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4">
                                                        <i class="feather-info text-muted fa-2x mb-2"></i>
                                                        <p class="text-muted mb-0">Aucune note pour le moment</p>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- [ACCÈS RAPIDES] start -->
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Accès rapides</h5>
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <a href="{{ route('dashboard.eleve.notes') }}" class="btn btn-outline-primary px-4">
                                        <i class="feather-bar-chart-2 me-1"></i> Mes notes
                                    </a>
                                    <a href="{{ route('dashboard.eleve.absences') }}"
                                        class="btn btn-outline-warning px-4">
                                        <i class="feather-calendar me-1"></i> Mes absences
                                    </a>
                                    <a href="{{ route('dashboard.eleve.bulletins') }}"
                                        class="btn btn-outline-success px-4">
                                        <i class="feather-file-text me-1"></i> Mes bulletins
                                    </a>
                                    <a href="{{ route('dashboard.eleve.paiements') }}" class="btn btn-outline-info px-4">
                                        <i class="feather-dollar-sign me-1"></i> Mes paiements
                                    </a>
                                    <a href="{{ route('dashboard.eleve.emploi-du-temps') }}"
                                        class="btn btn-outline-secondary px-4">
                                        <i class="feather-clock me-1"></i> Emploi du temps
                                    </a>
                                    <a href="{{ route('dashboard.eleve.profil') }}" class="btn btn-outline-dark px-4">
                                        <i class="feather-user me-1"></i> Mon profil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>

        <!-- [ Footer ] start -->
        @include('Home/container/Footer-page')
        <!-- [ Footer ] end -->

        <!-- [Theme Customizer] start -->
        @include('Home/container/Theme-Customizer')
        <!-- [Theme Customizer] end -->
    </main>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Données pour le graphique d'évolution des notes
                var evolutionNotes = @json($evolutionNotes ?? []);
                var periodesNotes = @json($periodesNotes ?? []);

                var options = {
                    series: [{
                        name: 'Moyenne',
                        data: evolutionNotes
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        zoom: {
                            enabled: false
                        },
                        toolbar: {
                            show: true
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    colors: ['#3454d1'],
                    title: {
                        text: 'Évolution de vos notes',
                        align: 'left',
                        style: {
                            fontSize: '14px',
                            fontWeight: '600'
                        }
                    },
                    grid: {
                        borderColor: '#e7e7e7',
                        row: {
                            colors: ['#f3f3f3', 'transparent'],
                            opacity: 0.5
                        }
                    },
                    markers: {
                        size: 4,
                        colors: ['#3454d1']
                    },
                    xaxis: {
                        categories: periodesNotes,
                        title: {
                            text: 'Périodes',
                            style: {
                                fontSize: '12px'
                            }
                        },
                        labels: {
                            style: {
                                fontSize: '11px'
                            }
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Moyenne (%)',
                            style: {
                                fontSize: '12px'
                            }
                        },
                        min: 0,
                        max: 100,
                        labels: {
                            formatter: function(val) {
                                return val + '%';
                            },
                            style: {
                                fontSize: '11px'
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + '%'
                            }
                        }
                    }
                };

                // Si pas de données, afficher un message
                if (evolutionNotes.length === 0 || (evolutionNotes.length === 1 && evolutionNotes[0] === 0)) {
                    options.series[0].data = [0];
                    options.xaxis.categories = ['Aucune donnée'];
                }

                var chart = new ApexCharts(document.querySelector("#evolution-notes-chart"), options);
                chart.render();

                // Initialisation des tooltips
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            });
        </script>
    @endpush
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Vérifier si l'élément du graphique existe
            const chartElement = document.querySelector("#evolution-notes-chart");
            
            if (chartElement) {
                // Données pour le graphique d'évolution des notes
                var evolutionNotes = @json($evolutionNotes ?? []);
                var periodesNotes = @json($periodesNotes ?? []);
                
                // Vérifier s'il y a des données valides
                var hasValidData = evolutionNotes && 
                                  evolutionNotes.length > 0 && 
                                  !(evolutionNotes.length === 1 && evolutionNotes[0] === 0);
                
                if (hasValidData) {
                    var options = {
                        series: [{
                            name: 'Moyenne',
                            data: evolutionNotes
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
                        title: {
                            text: 'Évolution de vos notes',
                            align: 'left',
                            style: { fontSize: '14px', fontWeight: '600' }
                        },
                        grid: {
                            borderColor: '#e7e7e7',
                            row: { colors: ['#f3f3f3', 'transparent'], opacity: 0.5 }
                        },
                        markers: { size: 4, colors: ['#3454d1'] },
                        xaxis: {
                            categories: periodesNotes,
                            title: { text: 'Périodes', style: { fontSize: '12px' } },
                            labels: { style: { fontSize: '11px' } }
                        },
                        yaxis: {
                            title: { text: 'Moyenne (%)', style: { fontSize: '12px' } },
                            min: 0, max: 100,
                            labels: { 
                                formatter: function(val) { return val + '%'; },
                                style: { fontSize: '11px' }
                            }
                        },
                        tooltip: {
                            y: { formatter: function(val) { return val + '%'; } }
                        }
                    };
                    
                    var chart = new ApexCharts(chartElement, options);
                    chart.render();
                    console.log('✅ Graphique chargé avec succès');
                } else {
                    console.log('ℹ️ Aucune donnée pour le graphique');
                    // Optionnel: cacher l'élément ou afficher un message
                    if (chartElement) {
                        chartElement.style.display = 'none';
                    }
                }
            } else {
                console.log('ℹ️ Élément graphique non trouvé');
            }

            // Initialisation des tooltips (indépendant du graphique)
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            if (tooltipTriggerList.length > 0) {
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl);
                });
            }
        });
    </script>
@endpush
