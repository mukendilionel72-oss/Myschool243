<!-- [ Footer ] start -->
<footer class="footer py-3 border-top">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <!-- Logo ou sigle de la plateforme -->
                @php
                    $plateforme = App\Models\Plateforme::first();
                    $nomPlateforme = $plateforme->nom ?? 'SchoolApp RDC';
                    $siglePlateforme = $plateforme->sigle ?? 'SA';
                    $logoUrl = $plateforme->logo_url ?? null;
                @endphp

                @if(!empty($logoUrl))
                    {{-- CORRECTION: Utilisation de asset() au lieu de Storage::url() --}}
                    <img src="{{ asset($logoUrl) }}" 
                         alt="{{ $siglePlateforme }}" 
                         class="rounded-circle" 
                         style="width: 32px; height: 32px; object-fit: cover;">
                @else
                    <div class="avatar-text avatar-sm bg-danger text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 32px; height: 32px; background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%);">
                        {{ substr($siglePlateforme, 0, 2) }}
                    </div>
                @endif
                
                <p class="fs-12 text-muted mb-0">
                    <span class="fw-semibold text-dark">{{ $nomPlateforme }}</span>
                    <span class="mx-2">•</span>
                    <span>©</span>
                    <script>document.write(new Date().getFullYear());</script>
                    <span class="mx-2">•</span>
                    <span class="badge bg-danger">Super Admin</span>
                </p>
            </div>
            
            <p class="fs-12 text-muted mb-0">
                <i class="feather-zap text-warning me-1"></i>
                Propulsé par <span class="fw-semibold" style="color: #dc3545;">SmartDev</span>
                <span class="mx-2">•</span>
                <span class="text-muted">v2.0.0</span>
            </p>
        </div>
    </div>
</footer>
<!-- [ Footer ] end -->

<style>
    /* Style supplémentaire pour le footer Super Admin */
    .bg-danger {
        background: linear-gradient(135deg, #dc3545 0%, #fd7e14 100%) !important;
    }
    
    .badge.bg-danger {
        background: #dc3545 !important;
        font-weight: 500;
        letter-spacing: 0.5px;
    }
</style>