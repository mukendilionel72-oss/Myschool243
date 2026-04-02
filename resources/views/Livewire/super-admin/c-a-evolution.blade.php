<div class="card stretch stretch-full">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <h6 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
                <i class="feather-trending-up me-2" style="font-size: 16px;"></i>
                Évolution du chiffre d'affaires
            </h6>
            
            <select wire:model.live="typeGraphique" class="form-select form-select-sm" style="width: 110px; font-size: 12px; padding: 5px 25px 5px 10px;">
                <option value="line">📈 Lignes</option>
                <option value="bar">📊 Barres</option>
            </select>
        </div>
        
        <div class="d-flex gap-2">
            <select wire:model.live="periode" class="form-select form-select-sm" style="width: 140px; font-size: 12px; padding: 5px 25px 5px 10px;">
                <option value="6m">6 derniers mois</option>
                <option value="12m">12 derniers mois</option>
                <option value="24m">24 derniers mois</option>
                <option value="all">Tous</option>
            </select>
            <button wire:click="loadData" class="btn btn-sm btn-light p-2 px-3" wire:loading.attr="disabled" style="height: 32px;">
                <i class="feather-refresh-cw" style="font-size: 14px;"></i>
            </button>
        </div>
    </div>
    
    <div class="card-body" style="padding: 0 20px 20px 20px;">
        <div wire:loading class="text-center py-5">
            <div class="spinner-border text-primary" style="width: 40px; height: 40px;"></div>
            <p class="text-muted mt-3" style="font-size: 13px;">Chargement...</p>
        </div>
        
        <div wire:loading.remove>
            @if(!$hasData)
                <div class="text-center py-5">
                    <i class="feather-bar-chart-2 fs-50 text-muted mb-3"></i>
                    <h6 class="text-muted" style="font-size: 15px;">Aucune donnée disponible</h6>
                    <p class="text-muted small" style="font-size: 12px;">Les paiements apparaîtront ici quand ils seront effectués</p>
                </div>
            @else
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="caChart" style="display: block; width: 100%; height: 100%;"></canvas>
                </div>
            @endif
        </div>
        
        @if($hasData)
        <div class="text-center pt-3 pb-1">
            <small class="text-muted" style="font-size: 12px; background: #f8f9fa; padding: 4px 12px; border-radius: 20px;">
                <i class="feather-calendar me-1"></i>
                Total: <strong class="text-dark">{{ number_format($total, 0, ',', ' ') }}</strong> {{ $deviseCode }}
            </small>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let chart = null;
    
    function initChart() {
        const canvas = document.getElementById('caChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (typeof Chart === 'undefined') {
            console.log('Chart.js non chargé');
            return;
        }
        
        const labels = @json($labels);
        const data = @json($data);
        const type = @json($typeGraphique);
        const devise = @json($deviseCode);
        
        if (data.length === 0 || data.every(v => v === 0)) {
            return;
        }
        
        if (chart) {
            chart.destroy();
            chart = null;
        }
        
        chart = new Chart(ctx, {
            type: type,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Chiffre d\'affaires (' + devise + ')',
                    data: data,
                    borderColor: '#3454d1',
                    backgroundColor: 'rgba(52, 84, 209, 0.1)',
                    borderWidth: 2,
                    pointBackgroundColor: '#3454d1',
                    pointBorderColor: '#ffffff',
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.3,
                    fill: type === 'line'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                return new Intl.NumberFormat('fr-CD').format(context.raw) + ' ' + devise;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                                if (value >= 1000) return (value / 1000).toFixed(0) + 'k';
                                return value;
                            },
                            font: { size: 11, weight: '500' },
                            stepSize: function() {
                                const max = Math.max(...data);
                                if (max <= 10000) return 2000;
                                if (max <= 50000) return 10000;
                                if (max <= 200000) return 50000;
                                return 100000;
                            }()
                        },
                        title: {
                            display: true,
                            text: 'Montant',
                            font: { size: 11, weight: 'bold' },
                            color: '#6c757d'
                        }
                    },
                    x: {
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45,
                            font: { size: 10, weight: '500' }
                        },
                        title: {
                            display: true,
                            text: 'Période',
                            font: { size: 11, weight: 'bold' },
                            color: '#6c757d'
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                layout: {
                    padding: {
                        top: 15,
                        bottom: 15,
                        left: 10,
                        right: 15
                    }
                }
            }
        });
    }
    
    function updateChart() {
        const canvas = document.getElementById('caChart');
        if (!canvas) return;
        
        if (chart) {
            chart.destroy();
            chart = null;
        }
        
        setTimeout(initChart, 150);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initChart, 500);
    });
    
    document.addEventListener('livewire:init', function() {
        Livewire.on('chart-updated', () => {
            updateChart();
        });
    });
    
    document.addEventListener('livewire:load', function() {
        setTimeout(initChart, 500);
    });
    
    document.addEventListener('livewire:navigated', function() {
        setTimeout(initChart, 300);
    });
    
    window.addEventListener('resize', () => {
        if (chart) setTimeout(() => chart.resize(), 150);
    });
</script>
@endpush