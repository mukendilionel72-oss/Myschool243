<div class="card stretch stretch-full">
   
    <!-- Totaux généraux PAR DEVISE -->
    <div class="card-body bg-light border-bottom">
        <div class="row">
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle me-3">
                        <i class="feather-book"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block">Total attendu</span>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @foreach($totauxParDevise['attendu'] ?? [] as $devise => $montant)
                                <span class="badge bg-soft-primary text-primary p-2">
                                    {{ $devise }}: {{ number_format($montant, 0, ',', ' ') }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-md bg-soft-success text-success rounded-circle me-3">
                        <i class="feather-check-circle"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block">Total recouvré</span>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @foreach($totauxParDevise['paye'] ?? [] as $devise => $montant)
                                <span class="badge bg-soft-success text-success p-2">
                                    {{ $devise }}: {{ number_format($montant, 0, ',', ' ') }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="d-flex align-items-center">
                    <div class="avatar-text avatar-md bg-soft-warning text-warning rounded-circle me-3">
                        <i class="feather-clock"></i>
                    </div>
                    <div>
                        <span class="text-muted d-block">Reste à recouvrer</span>
                        <div class="d-flex flex-wrap gap-2 mt-1">
                            @foreach($totauxParDevise['reste'] ?? [] as $devise => $montant)
                                <span class="badge bg-soft-warning text-warning p-2">
                                    {{ $devise }}: {{ number_format($montant, 0, ',', ' ') }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
      
    </div>

    <!-- Tableau des taux de recouvrement -->
    <div class="card-body custom-card-action p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Frais</th>
                        <th>Classe</th>
                        <th>Montant unitaire</th>
                        <th>Devise</th>
                        <th>Élèves concernés</th>
                        <th>Total attendu</th>
                        <th>Total recouvré</th>
                        <th>Reste</th>
                        <th>Taux</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statsRecouvrement ?? [] as $stat)
                        @php
                            $taux = $stat['taux'] ?? 0;
                            $statutColor = $taux >= 75 ? 'success' : ($taux >= 50 ? 'warning' : 'danger');
                            $statutText = $taux >= 75 ? 'Bon' : ($taux >= 50 ? 'Moyen' : 'Faible');
                            $deviseCode = $stat['frais']->devise->code ?? 'FC';
                        @endphp
                        <tr>
                            <td>
                                <span class="fw-bold">{{ $stat['frais']->designation }}</span>
                                @if($stat['frais']->description)
                                    <small class="text-muted d-block">{{ Str::limit($stat['frais']->description, 50) }}</small>
                                @endif
                            </td>
                            <td>{{ $stat['frais']->classe->nom ?? 'Toutes' }}</td>
                            <td class="fw-bold">{{ number_format($stat['frais']->montant, 0, ',', ' ') }}</td>
                            <td>
                                <span class="badge bg-{{ $deviseCode == 'USD' ? 'primary' : 'success' }}">
                                    {{ $deviseCode }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-soft-primary text-primary">{{ $stat['total_eleves'] ?? 0 }}</span>
                            </td>
                            <td class="fw-bold">{{ number_format($stat['total_attendu'] ?? 0, 0, ',', ' ') }}</td>
                            <td class="fw-bold text-success">{{ number_format($stat['total_paye'] ?? 0, 0, ',', ' ') }}</td>
                            <td class="fw-bold text-warning">{{ number_format($stat['reste'] ?? 0, 0, ',', ' ') }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-bold">{{ $taux }}%</span>
                                    <div class="progress flex-grow-1" style="height: 8px; width: 80px;">
                                        <div class="progress-bar bg-{{ $statutColor }}" 
                                             style="width: {{ $taux }}%">
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                    {{ $statutText }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <div class="text-muted">
                                    <i class="feather-pie-chart fs-40 mb-3 d-block"></i>
                                    <p class="mb-2 fw-semibold">Aucune donnée de recouvrement</p>
                                    <p class="fs-13">Aucun frais trouvé pour la période sélectionnée.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Mise à jour des valeurs des sliders
        const tauxMinInput = $('#tauxMinFilter');
        const tauxMaxInput = $('#tauxMaxFilter');
        const tauxMinValue = $('#tauxMinValue');
        const tauxMaxValue = $('#tauxMaxValue');

        tauxMinInput.on('input', function() {
            tauxMinValue.text($(this).val() + '%');
        });

        tauxMaxInput.on('input', function() {
            tauxMaxValue.text($(this).val() + '%');
        });

        // Initialisation de Bootstrap tabs (si nécessaire)
        if (typeof bootstrap !== 'undefined') {
            var triggerTabList = [].slice.call(document.querySelectorAll('#recouvrementChartTab button'));
            triggerTabList.forEach(function (triggerEl) {
                var tabTrigger = new bootstrap.Tab(triggerEl);
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    tabTrigger.show();
                });
            });
        }

        // Graphique par frais
        @php
            $fraisLabels = [];
            $fraisTaux = [];
            $fraisCouleurs = [];
            
            foreach($statsRecouvrement ?? [] as $stat) {
                if(isset($stat['frais']) && isset($stat['taux'])) {
                    $fraisLabels[] = addslashes($stat['frais']->designation);
                    $fraisTaux[] = $stat['taux'];
                    $taux = $stat['taux'];
                    $fraisCouleurs[] = $taux >= 75 ? '#28a745' : ($taux >= 50 ? '#ffc107' : '#dc3545');
                }
            }
        @endphp

        if (document.getElementById('recouvrementParFraisChart')) {
            const fraisCtx = document.getElementById('recouvrementParFraisChart').getContext('2d');
            
            @if(!empty($fraisLabels))
                new Chart(fraisCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode($fraisLabels) !!},
                        datasets: [{
                            label: 'Taux de recouvrement (%)',
                            data: {!! json_encode($fraisTaux) !!},
                            backgroundColor: {!! json_encode($fraisCouleurs) !!},
                            borderRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.raw + '%';
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            @endif
        }

        // Graphique par classe
        @php
            $classeStats = [];
            foreach($statsRecouvrement ?? [] as $stat) {
                if(isset($stat['frais']) && isset($stat['taux'])) {
                    $classeNom = $stat['frais']->classe->nom ?? 'Toutes classes';
                    if (!isset($classeStats[$classeNom])) {
                        $classeStats[$classeNom] = [
                            'attendu' => 0,
                            'paye' => 0,
                            'taux' => 0
                        ];
                    }
                    $classeStats[$classeNom]['attendu'] += $stat['total_attendu'] ?? 0;
                    $classeStats[$classeNom]['paye'] += $stat['total_paye'] ?? 0;
                }
            }
            
            foreach($classeStats as &$stat) {
                $stat['taux'] = $stat['attendu'] > 0 
                    ? round(($stat['paye'] / $stat['attendu']) * 100, 2)
                    : 0;
            }
            
            $classeLabels = array_keys($classeStats);
            $classeTaux = array_column($classeStats, 'taux');
        @endphp

        if (document.getElementById('recouvrementParClasseChart')) {
            const classeCtx = document.getElementById('recouvrementParClasseChart').getContext('2d');
            
            @if(!empty($classeLabels))
                new Chart(classeCtx, {
                    type: 'doughnut',
                    data: {
                        labels: {!! json_encode($classeLabels) !!},
                        datasets: [{
                            data: {!! json_encode($classeTaux) !!},
                            backgroundColor: [
                                '#3454d1', '#28a745', '#ffc107', '#dc3545', '#17a2b8',
                                '#6c757d', '#fd7e14', '#6610f2', '#e83e8c', '#20c997'
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'right'
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.label + ': ' + context.raw + '%';
                                    }
                                }
                            }
                        },
                        cutout: '60%'
                    }
                });
            @endif
        }
    });
</script>