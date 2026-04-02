<div class="card stretch stretch-full">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="card-title mb-0" style="font-size: 15px; font-weight: 600;">
            <i class="feather-grid me-2" style="font-size: 16px;"></i>
            Types d'établissements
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
                    <i class="feather-building fs-50 text-muted mb-3"></i>
                    <h6 class="text-muted" style="font-size: 15px;">Aucun établissement</h6>
                    <p class="text-muted small" style="font-size: 12px;">Les types apparaîtront quand des écoles seront créées</p>
                </div>
            @else
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="typesChart" style="display: block; width: 100%; height: 100%;"></canvas>
                </div>
            @endif
        </div>
        
        @if($hasData)
        <div class="d-flex justify-content-center gap-4 mt-3 flex-wrap">
            @foreach($types as $type)
            <div class="d-flex align-items-center" style="font-size: 12px;">
                <div class="rounded-circle me-2" style="width: 12px; height: 12px; background-color: {{ $type['couleur'] }};"></div>
                <span class="me-1 fw-medium">{{ $type['libelle'] }}</span>
                <span class="text-muted">{{ $type['total'] }} école(s)</span>
            </div>
            @endforeach
        </div>
        
        <div class="text-center pt-3 pb-1">
            <small class="text-muted" style="font-size: 12px; background: #f8f9fa; padding: 4px 12px; border-radius: 20px;">
                <i class="feather-pie-chart me-1"></i>
                Total: {{ array_sum(array_column($types, 'total')) }} établissement(s)
            </small>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    let typesChart = null;
    
    function initTypesChart() {
        const canvas = document.getElementById('typesChart');
        if (!canvas) return;
        
        const ctx = canvas.getContext('2d');
        if (typeof Chart === 'undefined') {
            console.log('Chart.js non chargé');
            return;
        }
        
        const types = @json($types);
        
        if (types.length === 0) return;
        
        if (typesChart) {
            typesChart.destroy();
            typesChart = null;
        }
        
        const labels = types.map(t => t.libelle);
        const data = types.map(t => t.total);
        const colors = types.map(t => t.couleur);
        
        typesChart = new Chart(ctx, {
            type: 'radar',
            data: {
                labels: labels,
                datasets: [{
                    label: "Nombre d'établissements",
                    data: data,
                    backgroundColor: colors[0] + '20',
                    borderColor: colors[0],
                    borderWidth: 2,
                    pointBackgroundColor: colors,
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 5,
                    pointHoverRadius: 7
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
                        bodyFont: { size: 12 },
                        callbacks: {
                            label: function(context) {
                                return context.label + ': ' + context.raw + ' établissement(s)';
                            }
                        }
                    }
                },
                scales: {
                    r: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: { size: 10 },
                            backdropColor: 'transparent'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.1)'
                        },
                        pointLabels: {
                            font: { size: 11, weight: 'bold' }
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
        animateRadar();
        
        function animateRadar() {
            const dataset = typesChart.data.datasets[0];
            const originalData = [...dataset.data];
            let step = 0;
            const steps = 25;
            
            dataset.data = dataset.data.map(() => 0);
            typesChart.update();
            
            function animate() {
                step++;
                const progress = Math.min(1, step / steps);
                dataset.data = originalData.map(v => v * progress);
                typesChart.update();
                if (step < steps) requestAnimationFrame(animate);
            }
            requestAnimationFrame(animate);
        }
    }
    
    function updateTypesChart() {
        const canvas = document.getElementById('typesChart');
        if (!canvas) return;
        
        if (typesChart) {
            typesChart.destroy();
            typesChart = null;
        }
        
        setTimeout(initTypesChart, 150);
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        setTimeout(initTypesChart, 500);
    });
    
    document.addEventListener('livewire:init', function() {
        Livewire.on('types-updated', () => {
            updateTypesChart();
        });
    });
    
    document.addEventListener('livewire:load', function() {
        setTimeout(initTypesChart, 500);
    });
    
    document.addEventListener('livewire:navigated', function() {
        setTimeout(initTypesChart, 300);
    });
    
    window.addEventListener('resize', () => {
        if (typesChart) setTimeout(() => typesChart.resize(), 150);
    });
</script>
@endpush