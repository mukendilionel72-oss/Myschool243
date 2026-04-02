<div class="card stretch stretch-full">
    <div class="card-header">
        <h5 class="card-title">Derniers établissements</h5>
    </div>
    <div class="card-body custom-card-action p-0">
        <div wire:loading class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-2">Chargement...</p>
        </div>
        
        <div wire:loading.remove>
            @if($etablissements->isEmpty())
                <div class="text-center py-5">
                    <i class="feather-building fs-40 text-muted mb-3"></i>
                    <h6 class="text-muted">Aucun établissement</h6>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Établissement</th>
                                <th>Plan</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($etablissements as $etablissement)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @php
                                            $logoUrl = $etablissement->logo_url ?? null;
                                            $nomEtablissement = $etablissement->nom;
                                            $sigleEtablissement = $etablissement->sigle ?? substr($etablissement->nom, 0, 2);
                                        @endphp
                                        
                                        @if(!empty($logoUrl) && Storage::disk('public')->exists($logoUrl))
                                            <img src="{{ Storage::url($logoUrl) }}" 
                                                 alt="{{ $sigleEtablissement }}" 
                                                 style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;" />
                                        @else
                                            <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle"
                                                style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 14px;">
                                                {{ strtoupper(substr($sigleEtablissement, 0, 2)) }}
                                            </div>
                                        @endif
                                        
                                        <div>
                                            <div class="fw-semibold">{{ $nomEtablissement }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-semibold">{{ $etablissement->souscription?->plan?->nom_plan ?? 'Aucun plan' }}</span>
                                </td>
                                <td>
                                    @php
                                        $statut = $etablissement->souscription?->statut ?? 'actif';
                                        $badgeClass = match ($statut) {
                                            'active' => 'bg-success',
                                            'en_attente' => 'bg-warning',
                                            'expiree' => 'bg-danger',
                                            'suspendue' => 'bg-secondary',
                                            'periode_essai' => 'bg-info',
                                            default => 'bg-secondary',
                                        };
                                        $statutTexte = match ($statut) {
                                            'active' => 'Actif',
                                            'en_attente' => 'En attente',
                                            'expiree' => 'Expiré',
                                            'suspendue' => 'Suspendu',
                                            'periode_essai' => 'Essai',
                                            default => $statut,
                                        };
                                    @endphp
                                    <span class="badge {{ $badgeClass }} px-3 py-2">{{ $statutTexte }}</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    
    @if($etablissements->hasPages())
    <div class="card-footer">
        <div class="d-flex justify-content-center">
            {{ $etablissements->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>