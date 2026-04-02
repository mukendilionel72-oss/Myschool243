<div class="card stretch stretch-full">
    <div class="card-header">
        <h5 class="card-title">Derniers paiements</h5>
    </div>
    <div class="card-body custom-card-action p-0">
        <div wire:loading class="text-center py-5">
            <div class="spinner-border text-primary"></div>
            <p class="text-muted mt-2">Chargement...</p>
        </div>
        
        <div wire:loading.remove>
            @if($paiements->isEmpty())
                <div class="text-center py-5">
                    <i class="feather-credit-card fs-40 text-muted mb-3"></i>
                    <h6 class="text-muted">Aucun paiement</h6>
                    <p class="text-muted small">Les paiements apparaîtront quand ils seront effectués</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr class="border-b">
                                <th scope="row">Établissement</th>
                                <th>Montant</th>
                                <th>Date</th>
                                <th>Mode</th>
                                <th>Statut</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paiements as $paiement)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <a href="javascript:void(0);">
                                            <span class="d-block">{{ $paiement['etablissement'] }}</span>
                                            <span class="fs-12 d-block fw-normal text-muted">{{ $paiement['reference'] }}</span>
                                        </a>
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $paiement['montant'] }}</span>
                                </td>
                                <td>{{ $paiement['date'] }}</td>
                                <td>
                                    <span class="text-uppercase">{{ $paiement['mode'] }}</span>
                                </td>
                                <td>
                                    <span class="badge {{ $paiement['badge_class'] }}">{{ $paiement['statut'] }}</span>
                                </td>
                                <td class="text-end">
                                    <a href="javascript:void(0);"><i class="feather-more-vertical"></i></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
    
    @if($pagination->hasPages())
    <div class="card-footer">
        {{ $pagination->links() }}
    </div>
    @endif
</div>