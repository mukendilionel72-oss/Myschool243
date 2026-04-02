<div class="card stretch stretch-full">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
            <i class="feather-layers me-2" style="font-size: 16px;"></i>
            Statuts des souscriptions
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
                    <p class="text-muted small" style="font-size: 12px;">Les statuts apparaîtront quand des écoles souscriront</p>
                </div>
            @else
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="statutsChart" style="display: block; width: 100%; height: 100%;"></canvas>
                </div>
            @endif
        </div>
        
        @if($hasData)
        <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
            @foreach($statuts as $statut)
            <div class="d-flex align-items-center" style="font-size: 12px;">
                <div class="rounded-circle me-2" style="width: 12px; height: 12px; background-color: {{ $statut['color'] }};"></div>
                <span class="me-1 fw-medium">{{ $statut['label'] }}</span>
                <span class="text-muted">{{ $statut['total'] }}</span>
            </div>
            @endforeach
        </div>
        
        <div class="text-center pt-3 pb-1">
            <small class="text-muted" style="font-size: 12px; background: #f8f9fa; padding: 4px 12px; border-radius: 20px;">
                <i class="feather-pie-chart me-1"></i>
                Total: <strong class="text-dark">{{ $total }}</strong> souscription(s)
            </small>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let statutsChart = null;
    
    function initStatutsChart() {
        const canvas = document.getElementById('statutsChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (typeof Chart === 'undefined') {
            console.log('Chart.js non chargé');
            return;
        }
        
        const statuts = @json($statuts);
        
        if (statuts.length === 0) return;
        
        if (statutsChart) {
            statutsChart.destroy();
            statutsChart = null;
        }
        
        const labels = statuts.map(s => s.label);
        const data = statuts.map(s => s.total);
        const colors = statuts.map(s => s.color);
        
        statutsChart = new Chart(ctx, {
            type: 'polarArea',
            data: {
                labels: labels,
                datasets: [{
                    data: data,
                    backgroundColor: colors,
                    borderWidth: 0,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            font: { size: 11 },
                            boxWidth: 12,
                            padding: 10
                        }
                    },
                    tooltip: {
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                const value = context.raw;
                                const total = data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return context.label + ': ' + value + ' (' + percentage + '%)';
                            }
                        }
                    }
                },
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
        
        // Animation
        animatePolar();
        
        function animatePolar() {
            const dataset = statutsChart.data.datasets[0];
            const originalData = [...dataset.data];
            let step = 0;
            const steps = 25;
            
            dataset.data = dataset.data.map(() => 0);
            statutsChart.update();
            
            function animate() {
                step++;
                const progress = Math.min(1, step / steps);
                dataset.data = originalData.map(v => v * progress);
                statutsChart.update();
                if (step < steps) requestAnimationFrame(animate);
            }
            requestAnimationFrame(animate);
        }
    }
    
    function updateStatutsChart() {
        const canvas = document.getElementById('statutsChart');
        if (!canvas) return;
        
        if (statutsChart) {
            statutsChart.destroy();
            statutsChart = null;
        }
        
        setTimeout(initStatutsChart, 150);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initStatutsChart, 500);
    });
    
    document.addEventListener('livewire:init', function() {
        Livewire.on('statuts-updated', () => {
            updateStatutsChart();
        });
    });
    
    document.addEventListener('livewire:load', function() {
        setTimeout(initStatutsChart, 500);
    });
    
    document.addEventListener('livewire:navigated', function() {
        setTimeout(initStatutsChart, 300);
    });
    
    window.addEventListener('resize', () => {
        if (statutsChart) setTimeout(() => statutsChart.resize(), 150);
    });
</script>
@endpush