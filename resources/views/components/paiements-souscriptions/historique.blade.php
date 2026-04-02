@extends('base')

@section('title')
    Historique des paiements - {{ config('app.name') }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Historique des paiements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.souscriptions.index') }}">Mes souscriptions</a></li>
                        <li class="breadcrumb-item active">Historique des paiements</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex d-md-none">
                            <a href="javascript:void(0)" class="page-header-right-close-toggle">
                                <i class="feather-arrow-left me-2"></i>
                                <span>Retour</span>
                            </a>
                        </div>
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="feather-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <!-- [ Statistiques Cards ] start -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-credit-card fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['total'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Total payé</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-trending-up me-1"></i>{{ $stats['nombre'] ?? 0 }} paiement(s)
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['nombre'] ?? 0 }}</h2>
                                        <span class="text-muted">Paiements réussis</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: 100%"></div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        100% des paiements
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['dernier'] ? \Carbon\Carbon::parse($stats['dernier']->date_paiement)->format('d/m/Y') : '-' }}</h2>
                                        <span class="text-muted">Dernier paiement</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @if($stats['dernier'])
                                        <span class="text-muted fs-12">
                                            <i class="feather-info me-1"></i>
                                            {{ number_format($stats['dernier']->montant, 0, ',', ' ') }} {{ $stats['dernier']->devise->code ?? 'CDF' }}
                                        </span>
                                    @else
                                        <span class="text-muted fs-12">
                                            <i class="feather-info me-1"></i>
                                            Aucun paiement
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-pie-chart fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $paiements->total() }}</h2>
                                        <span class="text-muted">Total transactions</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $paiements->currentPage() }} / {{ $paiements->lastPage() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- [ Filtres et Recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Recherche et filtres
                                </h5>
                                <div class="card-header-action text-info">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.paiement-abonnement.historique') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <!-- Recherche -->
                                    <div class="col-lg-4">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher un paiement</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" id="searchInput"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Référence, facture..."
                                                    value="{{ request('search') ?? '' }}" autocomplete="off">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Filtres rapides -->
                                    <div class="col-lg-8">
                                        <label class="form-label fw-semibold">Filtres rapides</label>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <select id="statutFilter" class="form-select" style="width: auto; min-width: 150px;">
                                                <option value="">Tous les statuts</option>
                                                <option value="reussi" {{ request('statut') == 'reussi' ? 'selected' : '' }}>Réussi</option>
                                                <option value="en_attente" {{ request('statut') == 'en_attente' ? 'selected' : '' }}>En attente</option>
                                                <option value="echoue" {{ request('statut') == 'echoue' ? 'selected' : '' }}>Échoué</option>
                                                <option value="rembourse" {{ request('statut') == 'rembourse' ? 'selected' : '' }}>Remboursé</option>
                                            </select>

                                            <select id="modeFilter" class="form-select" style="width: auto; min-width: 150px;">
                                                <option value="">Tous les modes</option>
                                                <option value="mobile_money" {{ request('mode') == 'mobile_money' ? 'selected' : '' }}>Mobile Money</option>
                                                <option value="carte_bancaire" {{ request('mode') == 'carte_bancaire' ? 'selected' : '' }}>Carte Bancaire</option>
                                                <option value="transfert" {{ request('mode') == 'transfert' ? 'selected' : '' }}>Virement</option>
                                            </select>

                                            <input type="date" id="dateDebut" class="form-control" style="width: auto;" placeholder="Date début" value="{{ request('date_debut') }}">
                                            <input type="date" id="dateFin" class="form-control" style="width: auto;" placeholder="Date fin" value="{{ request('date_fin') }}">

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <a href="{{ route('admin.paiement-abonnement.historique') }}" class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des paiements ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-list me-2"></i>
                                    Liste des paiements
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter PDF">
                                            <a href="#" class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th scope="col">Référence</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Montant</th>
                                                <th scope="col">Mode</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($paiements as $paiement)
                                                @php
                                                    $statutColors = [
                                                        'reussi' => ['class' => 'success', 'label' => 'Réussi', 'icon' => 'check-circle'],
                                                        'en_attente' => ['class' => 'warning', 'label' => 'En attente', 'icon' => 'clock'],
                                                        'echoue' => ['class' => 'danger', 'label' => 'Échoué', 'icon' => 'x-circle'],
                                                        'rembourse' => ['class' => 'secondary', 'label' => 'Remboursé', 'icon' => 'rotate-ccw'],
                                                    ];
                                                    $statut = $statutColors[$paiement->statut] ?? ['class' => 'secondary', 'label' => 'Inconnu', 'icon' => 'help-circle'];
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <span class="fw-semibold">{{ $paiement->reference_paiement ?? $paiement->id }}</span>
                                                        @if($paiement->facture)
                                                            <br><small class="text-muted">Facture: {{ $paiement->facture->numero_facture ?? 'N/A' }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        {{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-primary">
                                                            {{ number_format($paiement->montant, 0, ',', ' ') }}
                                                        </span>
                                                        <small class="text-muted">{{ $paiement->devise->code ?? 'CDF' }}</small>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-info text-info">
                                                            <i class="feather-{{ $paiement->mode_paiement == 'mobile_money' ? 'smartphone' : ($paiement->mode_paiement == 'carte_bancaire' ? 'credit-card' : 'repeat') }} me-1"></i>
                                                            {{ $paiement->mode_paiement == 'mobile_money' ? 'Mobile Money' : ($paiement->mode_paiement == 'carte_bancaire' ? 'Carte Bancaire' : 'Virement') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                                            <i class="feather-{{ $statut['icon'] }} me-1"></i>
                                                            {{ $statut['label'] }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a href="{{ route('admin.paiement-abonnement.recu', $paiement->id) }}" class="dropdown-item">
                                                                    <i class="feather-download me-2"></i>Télécharger le reçu
                                                                </a>
                                                                @if($paiement->statut == 'reussi' && $paiement->details && isset($paiement->details['numero_transaction']))
                                                                    <a href="#" class="dropdown-item" onclick="copyToClipboard('{{ $paiement->details['numero_transaction'] }}')">
                                                                        <i class="feather-copy me-2"></i>Copier la transaction
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-credit-card fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun paiement trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun paiement ne correspond à vos critères de recherche.</p>
                                                            <a href="{{ route('admin.paiement-abonnement.index') }}" class="btn btn-primary btn-sm">
                                                                <i class="feather-credit-card me-1"></i>Effectuer un paiement
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($paiements->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $paiements->firstItem() }} à {{ $paiements->lastItem() }} sur {{ $paiements->total() }} paiements
                                        </div>
                                        <div>
                                            {{ $paiements->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des paiements ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/container/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>
@endsection

@push('styles')
<style>
    .avatar-image img {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        object-fit: cover;
    }

    .table-hover tbody tr:hover {
        background-color: rgba(52, 84, 209, 0.05);
    }

    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.25rem 0.5rem;
    }

    .fs-24 {
        font-size: 24px;
    }
    .fs-40 {
        font-size: 40px;
    }

    .card-footer {
        background-color: transparent;
        border-top: 1px solid #e9ecef;
    }

    .btn-primary {
        background-color: #3454d1;
        border-color: #3454d1;
    }

    .fw-bold {
        font-weight: 600;
    }

    .text-muted {
        color: #6c757d !important;
    }

    .avatar-text.avatar-xs {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .avatar-text.avatar-lg {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    td {
        vertical-align: middle;
    }

    .pagination {
        margin-bottom: 0;
        gap: 5px;
    }

    .page-item .page-link {
        color: #3454d1;
        border-radius: 6px !important;
        margin: 0 2px;
        border: 1px solid #dee2e6;
        padding: 0.5rem 0.85rem;
    }

    .page-item.active .page-link {
        background-color: #3454d1;
        border-color: #3454d1;
        color: white;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialisation des tooltips
    $('[data-bs-toggle="tooltip"]').tooltip();

    // Filtres
    $('#applyFilters').on('click', function() {
        let url = '{{ route("admin.paiement-abonnement.historique") }}?';
        const params = [];

        const search = $('#searchInput').val().trim();
        if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

        const statut = $('#statutFilter').val();
        if (statut) params.push('statut=' + encodeURIComponent(statut));

        const mode = $('#modeFilter').val();
        if (mode) params.push('mode=' + encodeURIComponent(mode));

        const dateDebut = $('#dateDebut').val();
        if (dateDebut) params.push('date_debut=' + encodeURIComponent(dateDebut));

        const dateFin = $('#dateFin').val();
        if (dateFin) params.push('date_fin=' + encodeURIComponent(dateFin));

        if (params.length > 0) {
            window.location.href = url + params.join('&');
        } else {
            window.location.href = '{{ route("admin.paiement-abonnement.historique") }}';
        }
    });

    // Recherche avec Entrée
    $('#searchInput').on('keypress', function(e) {
        if (e.which === 13) {
            $('#applyFilters').click();
        }
    });
});

// Fonction pour copier dans le presse-papiers
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        Swal.fire({
            icon: 'success',
            title: 'Copié !',
            text: 'Numéro de transaction copié',
            timer: 1500,
            showConfirmButton: false
        });
    });
}
</script>
@endpush