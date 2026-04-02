@extends('base-parent')

@section('title')
    Mes messages - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Mes messages</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Messages</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <div class="d-flex gap-2">
                        <a href="{{ route('dashboard.parent.messages.create') }}" class="btn btn-sm btn-primary">
                            <i class="feather-edit me-1"></i> Nouveau message
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshBtn">
                            <i class="feather-refresh-cw me-1"></i> Actualiser
                        </button>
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
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="feather-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="feather-alert-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- ✅ NOUVEAU : Information sur la conservation des messages -->
            <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
                <div class="d-flex align-items-start">
                    <i class="feather-info fs-20 me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <strong class="d-block mb-1">📋 Politique de conservation des messages</strong>
                        <p class="mb-0 small">
                            Pour garantir des performances optimales et une gestion efficace du stockage, 
                            les messages fermés sont automatiquement supprimés après <strong>6 mois</strong>. 
                            Les messages traités sans activité depuis <strong>12 mois</strong> sont également supprimés.
                            Les pièces jointes sont conservées pendant la même durée.
                            <br>
                            <i class="feather-clock me-1"></i> 
                            <span class="text-muted">Cette mesure permet de maintenir un système rapide et fluide pour tous les utilisateurs.</span>
                        </p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>

            <!-- [ Statistiques Messages ] start -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-message-square fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                                    <span class="text-muted">Total messages</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                    <i class="feather-clock fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['en_attente'] ?? 0 }}</h2>
                                    <span class="text-muted">En attente</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-check-circle fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['traites'] ?? 0 }}</h2>
                                    <span class="text-muted">Traités</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                    <i class="feather-bell fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['non_lus'] ?? 0 }}</h2>
                                    <span class="text-muted">Non lus</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Statistiques Messages ] end -->

            <!-- [ Filtres et Recherche ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-filter me-2"></i>
                                Filtrer les messages
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="GET" action="{{ route('dashboard.parent.messages.index') }}" id="filterForm">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Rechercher</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                                placeholder="Objet, contenu..."
                                                value="{{ request('search') ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select name="statut" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="nouveau" {{ request('statut') == 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                                            <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                            <option value="traite" {{ request('statut') == 'traite' ? 'selected' : '' }}>Traité</option>
                                            <option value="ferme" {{ request('statut') == 'ferme' ? 'selected' : '' }}>Fermé</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label fw-semibold">Direction</label>
                                        <select name="direction" class="form-select">
                                            <option value="">Toutes</option>
                                            @foreach($directions as $direction)
                                                <option value="{{ $direction->id }}" {{ request('direction') == $direction->id ? 'selected' : '' }}>
                                                    {{ $direction->nom_direction }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="feather-filter me-2"></i>Filtrer
                                        </button>
                                    </div>
                                </div>
                            </form>

                            @if(request('search') || request('statut') || request('direction'))
                                <div class="mt-3 pt-3 border-top">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="fw-semibold me-2">Filtres actifs:</span>
                                        @if(request('search'))
                                            <span class="badge bg-soft-primary text-primary p-2">
                                                <i class="feather-search me-1"></i>
                                                "{{ request('search') }}"
                                                <a href="{{ route('dashboard.parent.messages.index', array_merge(request()->except(['search', 'page']))) }}"
                                                    class="ms-2 text-primary">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('statut'))
                                            <span class="badge bg-soft-info text-info p-2">
                                                <i class="feather-tag me-1"></i>
                                                {{ ucfirst(request('statut')) }}
                                                <a href="{{ route('dashboard.parent.messages.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                    class="ms-2 text-info">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('direction'))
                                            <span class="badge bg-soft-warning text-warning p-2">
                                                <i class="feather-book me-1"></i>
                                                {{ $directions->where('id', request('direction'))->first()->nom_direction ?? '' }}
                                                <a href="{{ route('dashboard.parent.messages.index', array_merge(request()->except(['direction', 'page']))) }}"
                                                    class="ms-2 text-warning">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Filtres et Recherche ] end -->

            <!-- [ Liste des conversations ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-message-square me-2"></i>
                                Conversations
                            </h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Marquer tout comme lu">
                                        <a href="javascript:void(0);" id="markAllReadBtn" class="avatar-text avatar-xs bg-success">
                                            <i class="feather-check"></i>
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
                                            <th scope="col" style="width: 5%">#</th>
                                            <th scope="col" style="width: 25%">Direction</th>
                                            <th scope="col" style="width: 35%">Objet / Dernier message</th>
                                            <th scope="col" style="width: 15%">Date</th>
                                            <th scope="col" style="width: 10%">Statut</th>
                                            <th scope="col" style="width: 10%" class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="conversationsList">
                                        @forelse($conversations as $index => $conv)
                                            @php
                                                $dernierMessage = $conv->echanges->first();
                                                $nonLusCount = $conv->echanges->where('lu', false)->where('expediteur_type', 'direction')->count();
                                                $rowClass = $nonLusCount > 0 ? 'fw-bold bg-light' : '';
                                            @endphp
                                            <tr class="{{ $rowClass }}" data-id="{{ $conv->id }}">
                                                <td class="text-center">{{ $index + 1 }}  </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-text avatar-sm rounded-circle me-2" 
                                                             style="background-color: {{ $conv->direction->couleur_code ?? '#3498db' }}; color: white;">
                                                            {{ strtoupper(substr($conv->direction->nom_direction ?? 'D', 0, 1)) }}
                                                        </div>
                                                        <div>
                                                            <span class="fw-semibold">{{ $conv->direction->nom_direction ?? 'Direction' }}</span>
                                                            @if($nonLusCount > 0)
                                                                <span class="badge bg-danger ms-2">{{ $nonLusCount }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <div>
                                                        <div class="fw-semibold">{{ $conv->objet }}</div>
                                                        <small class="text-muted">{{ Str::limit($dernierMessage->contenu ?? $conv->contenu, 60) }}</small>
                                                        @if($conv->priorite == 'urgente')
                                                            <span class="badge bg-danger ms-2">Urgent</span>
                                                        @endif
                                                    </div>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        {{ $dernierMessage ? $dernierMessage->created_at->diffForHumans() : $conv->created_at->diffForHumans() }}
                                                    </small>
                                                </td>
                                                <td>
                                                    @php
                                                        $statutClass = match($conv->statut) {
                                                            'nouveau' => 'warning',
                                                            'en_cours' => 'info',
                                                            'traite' => 'success',
                                                            'ferme' => 'secondary',
                                                            default => 'secondary'
                                                        };
                                                        $statutLibelle = match($conv->statut) {
                                                            'nouveau' => 'Nouveau',
                                                            'en_cours' => 'En cours',
                                                            'traite' => 'Traité',
                                                            'ferme' => 'Fermé',
                                                            default => ucfirst($conv->statut)
                                                        };
                                                    @endphp
                                                    <span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">
                                                        {{ $statutLibelle }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <a href="{{ route('dashboard.parent.messages.conversation', $conv->id) }}" 
                                                       class="avatar-text avatar-sm bg-primary text-white"
                                                       data-bs-toggle="tooltip" title="Voir la conversation">
                                                        <i class="feather-message-circle"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <i class="feather-inbox fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucune conversation</p>
                                                    <p class="text-muted small">Commencez par envoyer un message à la direction</p>
                                                    <a href="{{ route('dashboard.parent.messages.create') }}" class="btn btn-sm btn-primary mt-3">
                                                        <i class="feather-edit me-1"></i> Nouveau message
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($conversations->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="text-muted">
                                        Affichage de {{ $conversations->firstItem() }} à {{ $conversations->lastItem() }} sur {{ $conversations->total() }} conversations
                                    </div>
                                    <div>
                                        {{ $conversations->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- [ Liste des conversations ] end -->

            <!-- ✅ NOUVEAU : Informations complémentaires sur la conservation -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="card bg-light border-0">
                        <div class="card-body py-3">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                                <div class="d-flex align-items-center gap-3">
                                    <i class="feather-database fs-24 text-primary"></i>
                                    <div>
                                        <h6 class="mb-0 fw-semibold">Gestion du stockage</h6>
                                        <small class="text-muted">Conservation automatique des messages pour optimiser l'espace</small>
                                    </div>
                                </div>
                                <div class="d-flex gap-4">
                                    <div class="text-center">
                                        <i class="feather-check-circle text-success fs-20"></i>
                                        <div class="small text-muted">Messages fermés</div>
                                        <div class="fw-bold">6 mois</div>
                                    </div>
                                    <div class="text-center">
                                        <i class="feather-clock text-warning fs-20"></i>
                                        <div class="small text-muted">Messages traités</div>
                                        <div class="fw-bold">12 mois</div>
                                    </div>
                                    <div class="text-center">
                                        <i class="feather-paperclip text-info fs-20"></i>
                                        <div class="small text-muted">Pièces jointes</div>
                                        <div class="fw-bold">6 mois</div>
                                    </div>
                                </div>
                                <div class="text-muted small">
                                    <i class="feather-info me-1"></i>
                                    Suppression automatique programmée
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
    .avatar-text.avatar-sm {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        border-radius: 50%;
    }
    
    .avatar-text.avatar-lg {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        font-weight: bold;
        border-radius: 50%;
    }
    
    .card-footer {
        background-color: transparent;
        border-top: 1px solid #e9ecef;
    }
    
    .table td {
        vertical-align: middle;
    }
    
    .badge {
        font-size: 0.75rem;
        font-weight: 500;
        padding: 0.35rem 0.65rem;
    }
    
    .bg-soft-primary { background-color: rgba(52, 84, 209, 0.1); color: #3454d1; }
    .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); color: #28a745; }
    .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); color: #dc3545; }
    .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .bg-soft-info { background-color: rgba(23, 162, 184, 0.1); color: #17a2b8; }
    
    .text-success { color: #28a745 !important; }
    .text-danger { color: #dc3545 !important; }
    .text-warning { color: #ffc107 !important; }
    .text-primary { color: #3454d1 !important; }
    
    [data-bs-toggle="tooltip"] {
        cursor: pointer;
    }
    
    .bg-light {
        background-color: #f8f9fa;
    }
    
    tr.bg-light td {
        background-color: #f8f9fa;
    }
    
    /* Animation pour les nouveaux messages */
    @keyframes pulse {
        0% { background-color: rgba(52, 84, 209, 0.05); }
        50% { background-color: rgba(52, 84, 209, 0.15); }
        100% { background-color: rgba(52, 84, 209, 0.05); }
    }
    
    tr.bg-light {
        animation: pulse 1s ease-in-out 2;
    }
    
    /* Animation pour l'alerte info */
    .alert-info {
        border-left: 4px solid #0dcaf0;
    }
</style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
        
        // Actualiser la page
        $('#refreshBtn').on('click', function() {
            location.reload();
        });
        
        // Marquer tout comme lu
        $('#markAllReadBtn').on('click', function() {
            Swal.fire({
                title: 'Confirmation',
                text: 'Marquer toutes les conversations comme lues ?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route("dashboard.parent.messages.mark-all-read") }}',
                        method: 'POST',
                        data: { _token: '{{ csrf_token() }}' },
                        success: function(response) {
                            if (response.success) {
                                location.reload();
                            }
                        }
                    });
                }
            });
        });
        
        // Auto-refresh des stats toutes les 30 secondes
        setInterval(function() {
            $.ajax({
                url: '{{ route("dashboard.parent.messages.non-lus.count") }}',
                method: 'GET',
                success: function(count) {
                    if (count > 0) {
                        // Mettre à jour le badge
                        $('#nonLusBadge').text(count);
                        $('#nonLusBadge').show();
                    } else {
                        $('#nonLusBadge').hide();
                    }
                }
            });
        }, 30000);
    });
</script>
@endpush