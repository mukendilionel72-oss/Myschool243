@extends('base')

@section('title')
    Messages reçus - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Messages reçus</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Administration</li>
                        <li class="breadcrumb-item active">Messages reçus</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" id="refreshBtn">
                                <i class="feather-refresh-cw me-1"></i> Actualiser
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-info" id="exportBtn">
                                <i class="feather-download me-1"></i> Exporter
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

                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-inbox fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                                        <span class="text-muted">Total reçus</span>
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
                                        <i class="feather-alert-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['nouveaux'] ?? 0 }}</h2>
                                        <span class="text-muted">Nouveaux</span>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['en_cours'] ?? 0 }}</h2>
                                        <span class="text-muted">En cours</span>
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
                </div>

                <div class="row mb-4">
                    <div class="col-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-filter me-2"></i>
                                    Filtrer les messages
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.messages.index') }}" class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Agrandir/Réduire">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success" data-bs-toggle="expand">
                                                <i class="feather-maximize-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-3 align-items-end">
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold">Rechercher</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchInput" class="form-control border-start-0 ps-0"
                                                placeholder="Objet, contenu, expéditeur..."
                                                value="{{ request('search') ?? '' }}" autocomplete="off">
                                            @if (request('search'))
                                                <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">
                                                    <i class="feather-x"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Expéditeur</label>
                                        <select name="type" id="typeFilter" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="parent" {{ request('type') == 'parent' ? 'selected' : '' }}>Parent</option>
                                            <option value="eleve" {{ request('type') == 'eleve' ? 'selected' : '' }}>Élève</option>
                                            <option value="enseignant" {{ request('type') == 'enseignant' ? 'selected' : '' }}>Enseignant</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select name="statut" id="statutFilter" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="nouveau" {{ request('statut') == 'nouveau' ? 'selected' : '' }}>Nouveau</option>
                                            <option value="en_cours" {{ request('statut') == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                            <option value="traite" {{ request('statut') == 'traite' ? 'selected' : '' }}>Traité</option>
                                            <option value="ferme" {{ request('statut') == 'ferme' ? 'selected' : '' }}>Fermé</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <label class="form-label fw-semibold">Priorité</label>
                                        <select name="priorite" id="prioriteFilter" class="form-select">
                                            <option value="">Toutes</option>
                                            <option value="urgente" {{ request('priorite') == 'urgente' ? 'selected' : '' }}>Urgente</option>
                                            <option value="haute" {{ request('priorite') == 'haute' ? 'selected' : '' }}>Haute</option>
                                            <option value="normale" {{ request('priorite') == 'normale' ? 'selected' : '' }}>Normale</option>
                                            <option value="basse" {{ request('priorite') == 'basse' ? 'selected' : '' }}>Basse</option>
                                        </select>
                                    </div>

                                    <div class="col-md-2">
                                        <div class="d-flex gap-2">
                                            <button id="applyFilters" class="btn btn-primary w-100">
                                                <i class="feather-filter me-2"></i>Filtrer
                                            </button>
                                            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline-secondary">
                                                <i class="feather-rotate-ccw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                @if(request('search') || request('type') || request('statut') || request('priorite'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if(request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    "{{ request('search') }}"
                                                    <a href="{{ route('admin.messages.index', array_merge(request()->except(['search', 'page']))) }}" class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if(request('type'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ request('type') == 'parent' ? 'Parent' : (request('type') == 'eleve' ? 'Élève' : 'Enseignant') }}
                                                    <a href="{{ route('admin.messages.index', array_merge(request()->except(['type', 'page']))) }}" class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if(request('statut'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    {{ ucfirst(request('statut')) }}
                                                    <a href="{{ route('admin.messages.index', array_merge(request()->except(['statut', 'page']))) }}" class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if(request('priorite'))
                                                <span class="badge bg-soft-danger text-danger p-2">
                                                    <i class="feather-flag me-1"></i>
                                                    {{ ucfirst(request('priorite')) }}
                                                    <a href="{{ route('admin.messages.index', array_merge(request()->except(['priorite', 'page']))) }}" class="ms-2 text-danger">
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

                <div class="row">
                    <div class="col-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-message-square me-2"></i>
                                    Messages reçus
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="javascript:void(0);" id="markAllReadBtn" class="dropdown-item">
                                                <i class="feather-check-circle me-2"></i>Marquer tout comme lu
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.messages.index') }}" class="dropdown-item text-warning">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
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
                                                <th scope="col" width="50">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                                    </div>
                                                </th>
                                                <th scope="col">Priorité</th>
                                                <th scope="col">Expéditeur</th>
                                                <th scope="col">Objet / Message</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($messages as $message)
                                                @php
                                                    $prioriteColors = [
                                                        'urgente' => ['class' => 'danger', 'icon' => 'alert-triangle'],
                                                        'haute' => ['class' => 'warning', 'icon' => 'flag'],
                                                        'normale' => ['class' => 'info', 'icon' => 'flag'],
                                                        'basse' => ['class' => 'secondary', 'icon' => 'flag']
                                                    ];
                                                    $priorite = $prioriteColors[$message->priorite] ?? $prioriteColors['normale'];
                                                    
                                                    $statutColors = [
                                                        'nouveau' => ['class' => 'danger', 'label' => 'Nouveau', 'icon' => 'mail'],
                                                        'en_cours' => ['class' => 'warning', 'label' => 'En cours', 'icon' => 'clock'],
                                                        'traite' => ['class' => 'success', 'label' => 'Traité', 'icon' => 'check-circle'],
                                                        'ferme' => ['class' => 'secondary', 'label' => 'Fermé', 'icon' => 'x-circle']
                                                    ];
                                                    $statut = $statutColors[$message->statut] ?? $statutColors['nouveau'];
                                                    
                                                    $expediteurNom = '';
                                                    $expediteurType = $message->expediteur_type;
                                                    
                                                    if ($message->expediteur_type === 'parent' && $message->expediteur) {
                                                        $expediteurNom = $message->expediteur->personne->nom_complet ?? 'Parent';
                                                    } elseif ($message->expediteur_type === 'eleve' && $message->expediteur) {
                                                        $expediteurNom = $message->expediteur->personne->nom_complet ?? 'Élève';
                                                    } elseif ($message->expediteur_type === 'enseignant' && $message->expediteur) {
                                                        $expediteurNom = $message->expediteur->nom_complet ?? 'Enseignant';
                                                    } else {
                                                        $expediteurNom = ucfirst($message->expediteur_type);
                                                    }
                                                @endphp
                                                <tr id="message-row-{{ $message->id }}" class="message-row {{ $message->statut == 'nouveau' ? 'table-active' : '' }}" data-id="{{ $message->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input message-checkbox" type="checkbox"
                                                                value="{{ $message->id }}" data-statut="{{ $message->statut }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-{{ $priorite['class'] }} text-{{ $priorite['class'] }}">
                                                            <i class="feather-{{ $priorite['icon'] }} me-1"></i>
                                                            {{ ucfirst($message->priorite) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-text avatar-sm rounded-circle me-2"
                                                                style="background-color: {{ $message->expediteur_type == 'parent' ? '#28a745' : ($message->expediteur_type == 'eleve' ? '#17a2b8' : '#ffc107') }}; color: white;">
                                                                {{ strtoupper(substr($expediteurNom, 0, 1)) }}
                                                            </div>
                                                            <div>
                                                                <span class="fw-semibold">{{ $expediteurNom }}</span>
                                                                <br>
                                                                <small class="text-muted">{{ ucfirst($expediteurType) }}</small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <div class="fw-semibold">{{ $message->objet }}</div>
                                                            <small class="text-muted">{{ Str::limit($message->contenu, 80) }}</small>
                                                            @if($message->pieces_jointes)
                                                                <span class="badge bg-soft-secondary text-secondary ms-2">
                                                                    <i class="feather-paperclip me-1"></i>
                                                                    {{ count($message->pieces_jointes) }}
                                                                </span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ $message->created_at->format('d/m/Y H:i') }}
                                                            <br>
                                                            <span class="fs-12">{{ $message->created_at->diffForHumans() }}</span>
                                                        </small>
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
                                                                <a href="javascript:void(0);" class="dropdown-item voir-details"
                                                                   data-id="{{ $message->id }}"
                                                                   data-objet="{{ $message->objet }}"
                                                                   data-contenu="{{ $message->contenu }}"
                                                                   data-expediteur="{{ $expediteurNom }}"
                                                                   data-expediteur-type="{{ $expediteurType }}"
                                                                   data-date="{{ $message->created_at->format('d/m/Y H:i') }}"
                                                                   data-statut="{{ $message->statut }}"
                                                                   data-priorite="{{ $message->priorite }}"
                                                                   data-pieces="{{ count($message->pieces_jointes ?? []) }}">
                                                                    <i class="feather-eye me-2"></i>Voir détails
                                                                </a>
                                                                @if($message->statut != 'ferme')
                                                                    <a href="{{ route('admin.messages.conversation', $message->id) }}" class="dropdown-item">
                                                                        <i class="feather-message-circle me-2"></i>Répondre
                                                                    </a>
                                                                @endif
                                                                <div class="dropdown-divider"></div>
                                                                @if($message->statut == 'nouveau')
                                                                    <a href="javascript:void(0);" class="dropdown-item text-success marquer-lu"
                                                                       data-id="{{ $message->id }}">
                                                                        <i class="feather-check-circle me-2"></i>Marquer comme lu
                                                                    </a>
                                                                @endif
                                                                @if($message->statut != 'ferme')
                                                                    <a href="javascript:void(0);" class="dropdown-item text-danger fermer-conversation"
                                                                       data-id="{{ $message->id }}" data-objet="{{ $message->objet }}">
                                                                        <i class="feather-lock me-2"></i>Fermer conversation
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-inbox fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun message reçu</p>
                                                            <p class="fs-13 mb-0">Aucun message ne correspond à vos critères de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($messages->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $messages->firstItem() }} à {{ $messages->lastItem() }} sur {{ $messages->total() }} messages
                                        </div>
                                        <div>
                                            {{ $messages->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>

    <!-- Modal Détails Message -->
    <div class="modal fade" id="messageDetailsModal" tabindex="-1" aria-labelledby="messageDetailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="messageDetailsModalLabel">
                        <i class="feather-mail me-2"></i>Détails du message
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text rounded-circle me-2" id="modalAvatar" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; color: white;">
                                    <i class="feather-user"></i>
                                </div>
                                <div>
                                    <strong id="modalExpediteur"></strong>
                                    <br>
                                    <small class="text-muted" id="modalExpediteurType"></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <span class="badge" id="modalStatut"></span>
                            <span class="badge ms-2" id="modalPriorite"></span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold text-muted small">Date d'envoi</label>
                        <div id="modalDate" class="mt-1"></div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold text-muted small">Objet</label>
                        <div id="modalObjet" class="mt-1 fw-semibold fs-5"></div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold text-muted small">Contenu</label>
                        <div id="modalContenu" class="mt-2 p-3 bg-light rounded" style="white-space: pre-wrap;"></div>
                    </div>
                    <div class="mb-3" id="modalPiecesContainer" style="display: none;">
                        <label class="fw-semibold text-muted small">
                            <i class="feather-paperclip me-1"></i>Pièces jointes
                        </label>
                        <div id="modalPieces" class="mt-2 d-flex flex-wrap gap-2"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i>Fermer
                    </button>
                    <a href="#" id="modalRepondreBtn" class="btn btn-primary">
                        <i class="feather-message-circle me-1"></i>Répondre
                    </a>
                </div>
            </div>
        </div>
    </div>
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

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1);
            color: #3454d1;
        }

        .bg-soft-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .bg-soft-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #dc3545;
        }

        .bg-soft-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1);
            color: #17a2b8;
        }

        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1);
            color: #6c757d;
        }

        .text-success {
            color: #28a745 !important;
        }

        .text-danger {
            color: #dc3545 !important;
        }

        .text-warning {
            color: #ffc107 !important;
        }

        .text-primary {
            color: #3454d1 !important;
        }

        [data-bs-toggle="tooltip"] {
            cursor: pointer;
        }

        .table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }

        .card.expanded {
            position: fixed !important;
            top: 20px;
            left: 20px;
            right: 20px;
            bottom: 20px;
            z-index: 1050;
            overflow: auto;
        }

        .card.expanded .table-responsive {
            height: calc(100vh - 200px);
            overflow-y: auto;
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

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        .modal-dialog {
            max-width: 800px;
        }
        
        .avatar-text {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: bold;
            border-radius: 50%;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            $('#refreshBtn').on('click', function() {
                location.reload();
            });

            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            $('#applyFilters').on('click', function() {
                let url = '{{ route('admin.messages.index') }}?';
                const params = [];

                const search = $('#searchInput').val().trim();
                if (search.length >= 2) params.push('search=' + encodeURIComponent(search));

                const type = $('#typeFilter').val();
                if (type) params.push('type=' + encodeURIComponent(type));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const priorite = $('#prioriteFilter').val();
                if (priorite) params.push('priorite=' + encodeURIComponent(priorite));

                window.location.href = params.length > 0 ? url + params.join('&') : '{{ route('admin.messages.index') }}';
            });

            const selectAllCheckbox = $('#selectAll');

            selectAllCheckbox.on('change', function() {
                $('.message-checkbox').prop('checked', $(this).prop('checked'));
                if ($(this).prop('checked')) {
                    $('.message-row').addClass('table-active');
                } else {
                    $('.message-row').removeClass('table-active');
                }
            });

            $(document).on('change', '.message-checkbox', function() {
                const allChecked = $('.message-checkbox:checked').length === $('.message-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);

                if ($(this).prop('checked')) {
                    $(this).closest('tr').addClass('table-active');
                } else {
                    $(this).closest('tr').removeClass('table-active');
                }
            });

            $('#markAllReadBtn').on('click', function() {
                const ids = [];
                $('.message-checkbox:checked').each(function() {
                    ids.push($(this).val());
                });

                if (ids.length === 0) {
                    Swal.fire('Information', 'Veuillez sélectionner au moins un message', 'info');
                    return;
                }

                Swal.fire({
                    title: 'Confirmation',
                    text: `Marquer ${ids.length} message(s) comme lu(s) ?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/messages/mark-all-read',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                ids: ids
                            },
                            success: function(response) {
                                if (response.success) {
                                    location.reload();
                                }
                            }
                        });
                    }
                });
            });

            $(document).on('click', '.marquer-lu', function(e) {
                e.preventDefault();
                const id = $(this).data('id');

                Swal.fire({
                    title: 'Confirmation',
                    text: 'Marquer ce message comme lu ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/messages/' + id + '/marquer-lu',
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

            $(document).on('click', '.fermer-conversation', function(e) {
                e.preventDefault();
                const id = $(this).data('id');
                const objet = $(this).data('objet');

                Swal.fire({
                    title: 'Fermer la conversation',
                    html: `<p>Êtes-vous sûr de vouloir fermer la conversation <strong>${objet}</strong> ?</p>
                           <p class="text-warning"><small>Une fois fermée, le parent ne pourra plus répondre.</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, fermer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '/admin/messages/' + id + '/fermer',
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

            // ============ MODAL DÉTAILS ============
            $(document).on('click', '.voir-details', function() {
                const id = $(this).data('id');
                const objet = $(this).data('objet');
                const contenu = $(this).data('contenu');
                const expediteur = $(this).data('expediteur');
                const expediteurType = $(this).data('expediteur-type');
                const date = $(this).data('date');
                const statut = $(this).data('statut');
                const priorite = $(this).data('priorite');
                const nbPieces = $(this).data('pieces');

                let bgColor = '';
                let avatarLetter = expediteur ? expediteur.charAt(0).toUpperCase() : 'E';
                
                if (expediteurType === 'parent') {
                    bgColor = '#28a745';
                } else if (expediteurType === 'eleve') {
                    bgColor = '#17a2b8';
                } else {
                    bgColor = '#ffc107';
                }

                let statutClass = '';
                let statutLabel = '';
                if (statut === 'nouveau') {
                    statutClass = 'bg-danger text-white';
                    statutLabel = 'Nouveau';
                } else if (statut === 'en_cours') {
                    statutClass = 'bg-warning text-dark';
                    statutLabel = 'En cours';
                } else if (statut === 'traite') {
                    statutClass = 'bg-success text-white';
                    statutLabel = 'Traité';
                } else {
                    statutClass = 'bg-secondary text-white';
                    statutLabel = 'Fermé';
                }

                let prioriteClass = '';
                let prioriteLabel = '';
                if (priorite === 'urgente') {
                    prioriteClass = 'bg-danger text-white';
                    prioriteLabel = 'Urgente';
                } else if (priorite === 'haute') {
                    prioriteClass = 'bg-warning text-dark';
                    prioriteLabel = 'Haute';
                } else if (priorite === 'normale') {
                    prioriteClass = 'bg-info text-dark';
                    prioriteLabel = 'Normale';
                } else {
                    prioriteClass = 'bg-secondary text-white';
                    prioriteLabel = 'Basse';
                }

                $('#modalAvatar').css('background-color', bgColor).html(avatarLetter);
                $('#modalExpediteur').text(expediteur);
                $('#modalExpediteurType').text(expediteurType === 'parent' ? 'Parent' : (expediteurType === 'eleve' ? 'Élève' : 'Enseignant'));
                $('#modalDate').text(date);
                $('#modalObjet').text(objet);
                $('#modalContenu').text(contenu);
                $('#modalStatut').removeClass().addClass('badge ' + statutClass).text(statutLabel);
                $('#modalPriorite').removeClass().addClass('badge ms-2 ' + prioriteClass).text(prioriteLabel);
                $('#modalRepondreBtn').attr('href', '/admin/messages/' + id + '/conversation');

                if (nbPieces > 0) {
                    $('#modalPiecesContainer').show();
                    $('#modalPieces').html('<span class="text-muted">Chargement des pièces jointes...</span>');
                    
                    $.ajax({
                        url: '/admin/messages/' + id + '/pieces',
                        method: 'GET',
                        success: function(response) {
                            if (response.pieces && response.pieces.length > 0) {
                                let html = '';
                                response.pieces.forEach(function(piece, idx) {
                                    html += `
                                        <a href="/admin/messages/download/${id}/${idx}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                            <i class="feather-file me-1"></i>
                                            ${piece.nom}
                                            <span class="small text-muted">(${Math.round(piece.size / 1024)} KB)</span>
                                        </a>
                                    `;
                                });
                                $('#modalPieces').html(html);
                            } else {
                                $('#modalPieces').html('<span class="text-muted">Aucune pièce jointe</span>');
                            }
                        },
                        error: function() {
                            $('#modalPieces').html('<span class="text-danger">Impossible de charger les pièces jointes</span>');
                        }
                    });
                } else {
                    $('#modalPiecesContainer').hide();
                }

                $('#messageDetailsModal').modal('show');
            });
        });
    </script>
@endpush