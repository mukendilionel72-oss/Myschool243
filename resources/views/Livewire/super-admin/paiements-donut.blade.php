<div class="card stretch stretch-full">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
            <i class="feather-pie-chart me-2" style="font-size: 16px;"></i>
            Répartition des paiements
        </h6>
        
        <button wire:click="loadData" class="btn btn-sm btn-light p-2 px-3" wire:loading.attr="disabled" style="height: 32px;">
            <i class="feather-refresh-cw" style="font-size: 14px;"></i>
        </button>
    </div>
    
    <div class="card-body" style="padding: 0 20px 20px 20px;">
        <div wire:loading class="text-center py-5">
            <div class="spinner-border text-primary" style="width: 40px; height: 40px;"></div>
            <p class="text-muted mt-3" style="font-size: 13px;">Chargement...</p>
        </div>
        
        <div wire:loading.remove>
            @if(!$hasData)
                <div class="text-center py-5">
                    <i class="feather-pie-chart fs-50 text-muted mb-3"></i>
                    <h6 class="text-muted" style="font-size: 15px;">Aucun paiement</h6>
                    <p class="text-muted small" style="font-size: 12px;">Les statistiques apparaîtront quand des paiements seront effectués</p>
                </div>
            @else
                <div style="position: relative; height: 280px; width: 100%; display: flex; justify-content: center; align-items: center;">
                    <canvas id="donutChart" style="display: block; width: 100%; height: 100%; max-width: 280px; max-height: 280px;"></canvas>
                </div>
            @endif
        </div>
        
        @if($hasData)
        <div class="d-flex justify-content-center gap-4 mt-3 flex-wrap">
            @php
                $colors = [
                    'reussis' => '#28a745',
                    'en_attente' => '#ffc107',
                    'echoues' => '#dc3545',
                    'rembourses' => '#6c757d'
                ];
                $labels = [
                    'reussis' => 'Réussis',
                    'en_attente' => 'En attente',
                    'echoues' => 'Échoués',
                    'rembourses' => 'Remboursés'
                ];
            @endphp
            @foreach($repartition as $key => $value)
                @if($value > 0)
                <div class="d-flex align-items-center" style="font-size: 12px;">
                    <div class="rounded-circle me-2" style="width: 12px; height: 12px; background-color: {{ $colors[$key] }};"></div>
                    <span class="me-1 fw-medium">{{ $labels[$key] }}</span>
                    <span class="text-muted">{{ number_format($value, 0, ',', ' ') }}</span>
                </div>
                @endif
            @endforeach
        </div>
        
        <div class="text-center pt-3 pb-1">
            <small class="text-muted" style="font-size: 12px; background: #f8f9fa; padding: 4px 12px; border-radius: 20px;">
                <i class="feather-credit-card me-1"></i>
                Total: <strong class="text-dark">{{ number_format($total, 0, ',', ' ') }}</strong> {{ $deviseCode }}
            </small>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let donutChart = null;
    
    function initDonutChart() {
        const canvas = document.getElementById('donutChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (typeof Chart === 'undefined') {
            console.log('Chart.js non chargé');
            return;
        }
        
        const repartition = @json($repartition);
        const deviseCode = @json($deviseCode);
        
        const dataValues = [];
        const dataLabels = [];
        const dataColors = [];
        
        const config = {
            'reussis': { label: 'Réussis', color: '#28a745' },
            'en_attente': { label: 'En attente', color: '#ffc107' },
            'echoues': { label: 'Échoués', color: '#dc3545' },
            'rembourses': { label: 'Remboursés', color: '#6c757d' }
        };
        
        for (const [key, value] of Object.entries(repartition)) {
            if (value > 0 && config[key]) {
                dataValues.push(value);
                dataLabels.push(config[key].label);
                dataColors.push(config[key].color);
            }
        }
        
        if (dataValues.length === 0) return;
        
        if (donutChart) {
            donutChart.destroy();
            donutChart = null;
        }
        
        donutChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: dataLabels,
                datasets: [{
                    data: dataValues,
                    backgroundColor: dataColors,
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                const value = context.raw;
                                const total = dataValues.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return context.label + ': ' + new Intl.NumberFormat('fr-CD').format(value) + ' ' + deviseCode + ' (' + percentage + '%)';
                            }
                        }
                    }
                },
                cutout: '65%',
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                }
            }
        });
    }
    
    function updateDonutChart() {
        const canvas = document.getElementById('donutChart');
        if (!canvas) return;
        
        if (donutChart) {
            donutChart.destroy();
            donutChart = null;
        }
        
        setTimeout(initDonutChart, 150);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initDonutChart, 500);
    });
    
    document.addEventListener('livewire:init', function() {
        Livewire.on('donut-updated', () => {
            updateDonutChart();
        });
    });
    
    document.addEventListener('livewire:load', function() {
        setTimeout(initDonutChart, 500);
    });
    
    document.addEventListener('livewire:navigated', function() {
        setTimeout(initDonutChart, 300);
    });
    
    window.addEventListener('resize', () => {
        if (donutChart) setTimeout(() => donutChart.resize(), 150);
    });
</script>
@endpush