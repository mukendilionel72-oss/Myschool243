<div class="card stretch stretch-full">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
            <i class="feather-crown me-2" style="font-size: 16px;"></i>
            Top plans d'abonnement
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
                    <i class="feather-cube fs-50 text-muted mb-3"></i>
                    <h6 class="text-muted" style="font-size: 15px;">Aucune souscription</h6>
                    <p class="text-muted small" style="font-size: 12px;">Les plans apparaîtront quand des écoles souscriront</p>
                </div>
            @else
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="topPlansChart" style="display: block; width: 100%; height: 100%;"></canvas>
                </div>
            @endif
        </div>
        
        @if($hasData)
        <div class="text-center pt-3 pb-1">
            <small class="text-muted" style="font-size: 12px; background: #f8f9fa; padding: 4px 12px; border-radius: 20px;">
                <i class="feather-trending-up me-1"></i>
                Top {{ count($plans) }} plan(s) le(s) plus souscrit(s)
            </small>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let topPlansChart = null;
    
    function initTopPlansChart() {
        const canvas = document.getElementById('topPlansChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (typeof Chart === 'undefined') {
            console.log('Chart.js non chargé');
            return;
        }
        
        const plans = @json($plans);
        
        if (plans.length === 0) return;
        
        if (topPlansChart) {
            topPlansChart.destroy();
            topPlansChart = null;
        }
        
        const planNames = plans.map(p => p.nom);
        const planCounts = plans.map(p => p.total);
        const planColors = plans.map(p => p.couleur);
        
        topPlansChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: planNames,
                datasets: [{
                    label: 'Nombre de souscriptions',
                    data: planCounts,
                    backgroundColor: planColors,
                    borderRadius: 6,
                    barPercentage: 0.7,
                    categoryPercentage: 0.85
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                return context.raw + ' souscription(s)';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { size: 11 }
                        },
                        title: {
                            display: true,
                            text: 'Nombre de souscriptions',
                            font: { size: 11, weight: 'bold' },
                            color: '#6c757d'
                        },
                        grid: {
                            display: true
                        }
                    },
                    y: {
                        ticks: {
                            font: { size: 11, weight: '500' }
                        },
                        title: {
                            display: true,
                            text: 'Plans',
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
        
        // Animation
        animateBars();
        
        function animateBars() {
            const datasets = topPlansChart.data.datasets;
            const originalData = [...datasets[0].data];
            let step = 0;
            const steps = 25;
            
            datasets[0].data = datasets[0].data.map(() => 0);
            topPlansChart.update();
            
            function animate() {
                step++;
                const progress = Math.min(1, step / steps);
                datasets[0].data = originalData.map(v => v * progress);
                topPlansChart.update();
                if (step < steps) requestAnimationFrame(animate);
            }
            requestAnimationFrame(animate);
        }
    }
    
    function updateTopPlansChart() {
        const canvas = document.getElementById('topPlansChart');
        if (!canvas) return;
        
        if (topPlansChart) {
            topPlansChart.destroy();
            topPlansChart = null;
        }
        
        setTimeout(initTopPlansChart, 150);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initTopPlansChart, 500);
    });
    
    document.addEventListener('livewire:init', function() {
        Livewire.on('top-plans-updated', () => {
            updateTopPlansChart();
        });
    });
    
    document.addEventListener('livewire:load', function() {
        setTimeout(initTopPlansChart, 500);
    });
    
    document.addEventListener('livewire:navigated', function() {
        setTimeout(initTopPlansChart, 300);
    });
    
    window.addEventListener('resize', () => {
        if (topPlansChart) setTimeout(() => topPlansChart.resize(), 150);
    });
</script>
@endpush