<!-- [ Footer ] start -->
<footer class="footer py-3 border-top">
    <div class="container">
        <div class="d-flex flex-wrap align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <!-- Logo ou sigle de l'établissement - avec scope -->
                @php
                    use App\Models\Etablissement;
                    
                    // Récupérer l'utilisateur connecté
                    $user = Auth::user();
                    $etablissement = null;
                    
                    if ($user && method_exists($user, 'estSuperAdmin') && !$user->estSuperAdmin()) {
                        // ✅ CORRECTION : utiliser deLEtablissement() au lieu de forCurrentEtablissement()
                        $etablissement = Etablissement::deLEtablissement()->first();
                    }
                    
                    $nomEtablissement = $etablissement->nom ?? 'Complexe Scolaire la Renaissance';
                    $sigleEtablissement = $etablissement->sigle ?? 'CSR';
                    $logoUrl = $etablissement->logo_url ?? null;
                @endphp

                @if(!empty($logoUrl))
                    <img src="{{ Storage::url($logoUrl) }}" 
                         alt="{{ $sigleEtablissement }}" 
                         class="rounded-circle" 
                         style="width: 32px; height: 32px; object-fit: cover;">
                @else
                    <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" 
                         style="width: 32px; height: 32px;">
                        {{ substr($sigleEtablissement, 0, 2) }}
                    </div>
                @endif
                
                <p class="fs-12 text-muted mb-0">
                    <span class="fw-semibold text-dark">{{ $nomEtablissement }}</span>
                    <span class="mx-2">•</span>
                    <span>©</span>
                    <script>document.write(new Date().getFullYear());</script>
                </p>
            </div>
            
            <p class="fs-12 text-muted mb-0">
                <i class="feather-zap text-warning me-1"></i>
                Propulsé par <span class="fw-semibold text-primary">SmartDev</span>
            </p>
        </div>
    </div>
</footer>
<!-- [ Footer ] end -->