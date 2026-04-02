<div class="card stretch stretch-full">
    <div class="card-header py-2 px-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <h6 class="card-title mb-0" style="font-size: 13px; font-weight: 600;">
                <i class="feather-trending-up me-1" style="font-size: 14px;"></i>
                Évolution des paiements
            </h6>
            
            <button wire:click="toggleMode" class="btn btn-sm btn-outline-secondary" style="font-size: 10px; padding: 2px 8px;">
                @if($modeAffichage == 'par_devise')
                    📈 Voir évolution
                @else
                    📊 Voir par devise
                @endif
            </button>
            
            @if($modeAffichage == 'par_devise')
            <select wire:model.live="typeGraphique" class="form-select form-select-sm" style="width: 110px; font-size: 11px; padding: 4px 20px 4px 8px; height: 28px;">
                <option value="barres">📊 Barres</option>
                <option value="radial">🕸️ Radial</option>
                <option value="doughnut">🍩 Anneau</option>
            </select>
            @else
            <select wire:model.live="typeGraphique" class="form-select form-select-sm" style="width: 110px; font-size: 11px; padding: 4px 20px 4px 8px; height: 28px;">
                <option value="lignes">📈 Lignes</option>
                <option value="courbes">🌊 Courbes</option>
            </select>
            @endif
        </div>
        
        <div class="d-flex gap-2">
            <select wire:model.live="periode" class="form-select form-select-sm" style="width: 130px; font-size: 11px; padding: 4px 20px 4px 8px; height: 28px;">
                <option value="7d">7 derniers jours</option>
                <option value="30d">30 derniers jours</option>
                <option value="90d">3 derniers mois</option>
                <option value="180d">6 derniers mois</option>
                <option value="1y">12 derniers mois</option>
                <option value="all">Tous</option>
            </select>
            <button wire:click="loadData" class="btn btn-sm btn-light p-1 px-2" wire:loading.attr="disabled" style="height: 28px; width: 32px;">
                <i class="feather-refresh-cw" style="font-size: 12px;"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body p-3">
        <div wire:loading class="text-center py-4">
            <div class="spinner-border text-primary" style="width: 30px; height: 30px;"></div>
            <p class="text-muted mt-2" style="font-size: 12px;">Chargement...</p>
        </div>
        
        <div wire:loading.remove>
            <div style="position: relative; height: 280px; width: 100%;">
                <canvas id="evolutionChartCanvas" style="width: 100%; height: 100%;"></canvas>
            </div>
        </div>
        
        {{-- Légende --}}
        <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
            @foreach($devises as $devise)
                @php
                    $total = $totauxParDevise[$devise->code] ?? 0;
                    $couleur = $this->getCouleurDevise($devise->code);
                @endphp
                @if($total > 0)
                <div class="d-flex align-items-center" style="font-size: 11px;">
                    <div class="rounded-circle me-2" style="width: 10px; height: 10px; background-color: {{ $couleur }};"></div>
                    <span class="fw-bold me-1" style="font-size: 11px;">{{ $devise->code }}</span>
                    <span class="text-muted" style="font-size: 11px;">{{ number_format($total, 0, ',', ' ') }}</span>
                </div>
                @endif
            @endforeach
        </div>
        
        {{-- Info --}}
        <div class="text-center mt-2">
            <small class="text-muted" style="font-size: 10px;">
                <i class="feather-calendar me-1" style="font-size: 10px;"></i>
                @if($modeAffichage == 'par_periode')
                    📈 Évolution sur {{ count($periodes) }} période(s)
                @else
                    📊 Répartition par devise ({{ count($labels) }} devise(s))
                @endif
            </small>
        </div>
    </div>
</div>

@push('scripts')
<script>
    let evolutionChart = null;
    
    document.addEventListener('livewire:init', function() {
        setTimeout(initChart, 300);
        
        Livewire.on('update-chart', (data) => {
            updateChart(data);
        });
        
        Livewire.on('mode-changed', (data) => {
            if (evolutionChart) {
                evolutionChart.destroy();
                evolutionChart = null;
            }
            setTimeout(initChart, 100);
        });
    });
    
    function initChart() {
        const canvas = document.getElementById('evolutionChartCanvas');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (typeof Chart === 'undefined') {
            canvas.parentNode.innerHTML = '<div class="text-center py-5 text-danger">Chart.js non chargé</div>';
            return;
        }
        
        const mode = @json($modeAffichage);
        const type = @json($typeGraphique);
        
        let chartData = null;
        let chartOptions = null;
        
        // ============================================
        // MODE PAR DEVISE
        // ============================================
        if (mode === 'par_devise') {
            const barLabels = @json($labels);
            const barData = @json($donnees);
            const barColors = @json($couleurs);
            const radarLabels = @json($radarLabels);
            const radarDatasets = @json($radarDatasets);
            const doughnutLabels = @json($doughnutLabels);
            const doughnutData = @json($doughnutData);
            const doughnutColors = @json($doughnutColors);
            
            if (barData.length === 0) {
                canvas.parentNode.innerHTML = '<div class="text-center py-5 text-muted">Aucune donnée disponible</div>';
                return;
            }
            
            if (type === 'barres') {
                // ✅ Vérifier si les valeurs ont des écarts importants (> 100x)
                const maxValue = Math.max(...barData);
                const minValue = Math.min(...barData.filter(v => v > 0));
                const hasBigGap = minValue > 0 && (maxValue / minValue) > 100;
                
                if (hasBigGap) {
                    // ✅ Utiliser des datasets séparés avec axes Y différents
                    const datasets = [];
                    
                    barData.forEach((value, index) => {
                        // Déterminer si c'est une petite valeur (< 1% de la plus grande)
                        const isSmall = value > 0 && value < (maxValue * 0.01);
                        
                        datasets.push({
                            label: barLabels[index],
                            data: [value],
                            backgroundColor: barColors[index],
                            borderColor: barColors[index],
                            borderWidth: 1,
                            borderRadius: 6,
                            barPercentage: 0.7,
                            categoryPercentage: 0.85,
                            maxBarThickness: 60,
                            yAxisID: isSmall ? 'y-small' : 'y'
                        });
                    });
                    
                    chartData = { 
                        labels: ['Montant'],
                        datasets: datasets 
                    };
                    
                    chartOptions = {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { 
                                position: 'top', 
                                labels: { font: { size: 10 } } 
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' + formatNumber(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                type: 'linear',
                                position: 'left',
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Grandes valeurs',
                                    font: { size: 10 }
                                },
                                ticks: {
                                    callback: (v) => formatNumber(v),
                                    font: { size: 9 }
                                }
                            },
                            'y-small': {
                                type: 'linear',
                                position: 'right',
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Petites valeurs',
                                    font: { size: 10 },
                                    color: '#dc3545'
                                },
                                ticks: {
                                    callback: (v) => formatNumber(v),
                                    font: { size: 9 },
                                    color: '#dc3545'
                                },
                                grid: {
                                    drawOnChartArea: false
                                }
                            },
                            x: { 
                                ticks: { 
                                    font: { size: 10, weight: 'bold' } 
                                },
                                title: {
                                    display: true,
                                    text: 'Devises',
                                    font: { size: 10 }
                                }
                            }
                        }
                    };
                } else {
                    // ✅ Pas de grand écart, graphique normal
                    const datasets = [{
                        label: 'Montant',
                        data: barData,
                        backgroundColor: barColors,
                        borderColor: barColors,
                        borderWidth: 1,
                        borderRadius: 6,
                        barPercentage: 0.7,
                        categoryPercentage: 0.85,
                        maxBarThickness: 60
                    }];
                    
                    chartData = { 
                        labels: barLabels,
                        datasets: datasets 
                    };
                    
                    chartOptions = {
                        responsive: true,
                        maintainAspectRatio: true,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return 'Montant: ' + formatNumber(context.raw);
                                    }
                                }
                            }
                        },
                        scales: {
                            y: { 
                                beginAtZero: true, 
                                ticks: { 
                                    callback: (v) => formatNumber(v), 
                                    font: { size: 9 } 
                                },
                                title: {
                                    display: true,
                                    text: 'Montant',
                                    font: { size: 10 }
                                }
                            },
                            x: { 
                                ticks: { 
                                    font: { size: 10, weight: 'bold' } 
                                },
                                title: {
                                    display: true,
                                    text: 'Devises',
                                    font: { size: 10 }
                                }
                            }
                        }
                    };
                }
            }
            else if (type === 'radial') {
                if (radarDatasets.length === 0) {
                    canvas.parentNode.innerHTML = '<div class="text-center py-5 text-muted">Aucune donnée disponible</div>';
                    return;
                }
                chartData = { labels: radarLabels, datasets: radarDatasets };
                chartOptions = {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { 
                        legend: { 
                            position: 'top', 
                            labels: { font: { size: 10 } } 
                        } 
                    },
                    scales: { 
                        r: { 
                            ticks: { 
                                callback: (v) => formatNumber(v), 
                                font: { size: 8 } 
                            }
                        } 
                    }
                };
            }
            else if (type === 'doughnut') {
                if (doughnutData.length === 0) {
                    canvas.parentNode.innerHTML = '<div class="text-center py-5 text-muted">Aucune donnée disponible</div>';
                    return;
                }
                chartData = { 
                    labels: doughnutLabels, 
                    datasets: [{ 
                        data: doughnutData, 
                        backgroundColor: doughnutColors, 
                        borderWidth: 0,
                        hoverOffset: 10
                    }] 
                };
                chartOptions = {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: { 
                        legend: { 
                            position: 'right', 
                            labels: { font: { size: 10 } } 
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const value = context.raw;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((value / total) * 100).toFixed(1);
                                    return `${context.label}: ${formatNumber(value)} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    cutout: '60%'
                };
            }
        }
        // ============================================
        // MODE PAR PÉRIODE
        // ============================================
        else if (mode === 'par_periode') {
            const periodes = @json($periodes);
            const series = @json($seriesParDevise);
            const isCourbes = type === 'courbes';
            
            if (series.length === 0 || periodes.length === 0 || periodes[0] === 'Aucune donnée') {
                canvas.parentNode.innerHTML = '<div class="text-center py-5 text-muted">Aucune donnée temporelle disponible.<br>Enregistrez des paiements sur plusieurs dates.</div>';
                return;
            }
            
            chartData = { labels: periodes, datasets: series };
            chartOptions = {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: { 
                        position: 'top', 
                        labels: { 
                            font: { size: 10 },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        } 
                    },
                    tooltip: { 
                        callbacks: { 
                            label: (ctx) => `${ctx.dataset.label}: ${formatNumber(ctx.raw)}` 
                        } 
                    }
                },
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { 
                            callback: (v) => formatNumber(v), 
                            font: { size: 9 } 
                        }
                    },
                    x: { 
                        ticks: { 
                            font: { size: 9 }, 
                            maxRotation: 45, 
                            minRotation: 45 
                        }
                    }
                },
                elements: { 
                    line: { 
                        tension: 0.3, 
                        fill: isCourbes,
                        borderWidth: 2
                    },
                    point: {
                        radius: 3,
                        hoverRadius: 5
                    }
                }
            };
        }
        
        if (!chartData) {
            canvas.parentNode.innerHTML = '<div class="text-center py-5 text-muted">Type de graphique non supporté</div>';
            return;
        }
        
        if (evolutionChart) evolutionChart.destroy();
        evolutionChart = new Chart(ctx, { 
            type: getChartType(type, mode), 
            data: chartData, 
            options: { ...chartOptions, animation: { duration: 800, easing: 'easeOutCubic' } }
        });
        
        if (type === 'barres') animateRising();
    }
    
    function getChartType(type, mode) {
        if (mode === 'par_periode') return 'line';
        if (type === 'barres') return 'bar';
        if (type === 'radial') return 'radar';
        if (type === 'doughnut') return 'doughnut';
        return 'bar';
    }
    
    function formatNumber(value) {
        if (value >= 1000000) return (value/1000000).toFixed(1) + 'M';
        if (value >= 1000) return (value/1000).toFixed(0) + 'k';
        return value.toString();
    }
    
    function animateRising() {
        if (!evolutionChart || evolutionChart.config.type !== 'bar') return;
        
        const datasets = evolutionChart.data.datasets;
        const originalData = datasets.map(d => [...d.data]);
        let step = 0;
        const steps = 25;
        
        datasets.forEach(d => { d.data = d.data.map(() => 0); });
        evolutionChart.update();
        
        function animate() {
            step++;
            const progress = Math.min(1, step / steps);
            datasets.forEach((dataset, idx) => {
                dataset.data = originalData[idx].map(v => v * progress);
            });
            evolutionChart.update();
            if (step < steps) requestAnimationFrame(animate);
        }
        requestAnimationFrame(animate);
    }
    
    function updateChart(data) {
        const canvas = document.getElementById('evolutionChartCanvas');
        if (!canvas) return;
        
        if (evolutionChart) {
            evolutionChart.destroy();
            evolutionChart = null;
        }
        setTimeout(initChart, 100);
    }
    
    window.addEventListener('resize', () => { 
        if (evolutionChart) setTimeout(() => evolutionChart.resize(), 150); 
    });
</script>
@endpush

<style>
    .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.08);
        padding: 10px 16px !important;
    }
    .card-body {
        background: transparent;
        padding: 16px !important;
    }
    .form-select-sm {
        background-size: 12px;
        line-height: 1.4;
        border-radius: 6px;
    }
    .btn-light {
        background-color: #f8f9fa;
        border-color: #e9ecef;
        border-radius: 6px;
    }
    .btn-light:hover {
        background-color: #e9ecef;
    }
    canvas {
        display: block;
        width: 100% !important;
        height: 100% !important;
    }
    canvas#evolutionChartCanvas {
        max-height: 240px;
    }
</style>