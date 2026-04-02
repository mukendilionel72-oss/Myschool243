@extends('base-parent')

@section('title')
    Mes notifications - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Mes notifications</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Notifications</li>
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
                                        <i class="feather-bell fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? $notifications->total() }}</h2>
                                        <span class="text-muted">Total notifications</span>
                                    </div>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['lues'] ?? $notificationsLues }}</h2>
                                        <span class="text-muted">Notifications lues</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['lues'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        {{ $stats['total'] > 0 ? round(($stats['lues'] / $stats['total']) * 100, 1) : 0 }}%
                                        lues
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['non_lues'] ?? $notificationsNonLues }}</h2>
                                        <span class="text-muted">Non lues</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-warning"
                                            style="width: {{ ($stats['total'] ?? 0) > 0 ? (($stats['non_lues'] ?? 0) / ($stats['total'] ?? 1)) * 100 : 0 }}%">
                                        </div>
                                    </div>
                                    <span class="text-muted fs-12 mt-1 d-block">
                                        À lire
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
                                        <i class="feather-layers fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $notifications->total() }}</h2>
                                        <span class="text-muted">Sur cette page</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-chevrons-right me-1"></i>
                                        Page {{ $notifications->currentPage() }} / {{ $notifications->lastPage() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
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
                                    <i class="feather-filter me-2"></i>
                                    Filtrer les notifications
                                </h5>
                                <div class="card-header-action text-info">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('accueil.notifications') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Agrandir/Réduire">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-success"
                                                data-bs-toggle="expand">
                                                <i class="feather-maximize-2"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <!-- Filtres rapides -->
                                    <div class="col-lg-12">
                                        <div class="d-flex gap-2 flex-wrap">
                                            <select id="typeFilter" class="form-select"
                                                style="width: auto; min-width: 180px;">
                                                <option value="">Tous les types</option>
                                                @foreach ($types ?? [] as $type)
                                                    <option value="{{ $type }}"
                                                        {{ request('type') == $type ? 'selected' : '' }}>
                                                        {{ ucfirst(str_replace('_', ' ', $type)) }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select id="statutFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Tous les statuts</option>
                                                <option value="unread"
                                                    {{ request('filter') == 'unread' ? 'selected' : '' }}>
                                                    Non lues
                                                </option>
                                                <option value="read"
                                                    {{ request('filter') == 'read' ? 'selected' : '' }}>
                                                    Lues
                                                </option>
                                            </select>

                                            <select id="dateFilter" class="form-select"
                                                style="width: auto; min-width: 150px;">
                                                <option value="">Toutes les dates</option>
                                                <option value="today" {{ request('date') == 'today' ? 'selected' : '' }}>
                                                    Aujourd'hui
                                                </option>
                                                <option value="week" {{ request('date') == 'week' ? 'selected' : '' }}>
                                                    Cette semaine
                                                </option>
                                                <option value="month" {{ request('date') == 'month' ? 'selected' : '' }}>
                                                    Ce mois
                                                </option>
                                            </select>

                                            <button id="applyFilters" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>

                                            @if (auth()->user()->unread_notifications_count > 0)
                                                <form action="{{ route('accueil.notifications.read-all') }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-success">
                                                        <i class="feather-check-circle me-2"></i>Tout marquer comme lu
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('accueil.notifications') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('type') || request('filter') || request('date'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('type'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Type: {{ ucfirst(str_replace('_', ' ', request('type'))) }}
                                                    <a href="{{ route('accueil.notifications', array_merge(request()->except(['type', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('filter'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-eye me-1"></i>
                                                    Statut: {{ request('filter') == 'unread' ? 'Non lues' : 'Lues' }}
                                                    <a href="{{ route('accueil.notifications', array_merge(request()->except(['filter', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('date'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    Date:
                                                    @if (request('date') == 'today')
                                                        Aujourd'hui
                                                    @elseif(request('date') == 'week')
                                                        Cette semaine
                                                    @elseif(request('date') == 'month')
                                                        Ce mois
                                                    @endif
                                                    <a href="{{ route('accueil.notifications', array_merge(request()->except(['date', 'page']))) }}"
                                                        class="ms-2 text-success">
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
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des notifications ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-bell me-2"></i>
                                    Liste des notifications
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Tout marquer comme lu">
                                            @if (auth()->user()->unread_notifications_count > 0)
                                                <form action="{{ route('accueil.notifications.read-all') }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="avatar-text avatar-xs bg-success border-0">
                                                        <i class="feather-check-circle"></i>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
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
                                                <th scope="col" width="60">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                                    </div>
                                                </th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Notification</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                function getIconForType($type)
                                                {
                                                    switch ($type) {
                                                        case 'periode_activee':
                                                        case 'periode_cloturee':
                                                            return 'calendar';
                                                        case 'paiement':
                                                        case 'paiement_recu':
                                                            return 'dollar-sign';
                                                        case 'absence':
                                                        case 'absence_eleve':
                                                            return 'user-x';
                                                        case 'test':
                                                            return 'bell';
                                                        default:
                                                            return 'bell';
                                                    }
                                                }

                                                function getColorForType($type)
                                                {
                                                    switch ($type) {
                                                        case 'periode_activee':
                                                            return 'success';
                                                        case 'periode_cloturee':
                                                            return 'warning';
                                                        case 'paiement':
                                                        case 'paiement_recu':
                                                            return 'info';
                                                        case 'absence':
                                                        case 'absence_eleve':
                                                            return 'danger';
                                                        case 'test':
                                                            return 'primary';
                                                        default:
                                                            return 'primary';
                                                    }
                                                }
                                            @endphp

                                            @forelse($notifications as $notification)
                                                @php
                                                    $data = $notification->data;
                                                    $type = $data['type'] ?? 'default';
                                                    $title = $data['title'] ?? 'Notification';
                                                    $message = $data['message'] ?? '';
                                                    $icon = $data['icon'] ?? getIconForType($type);
                                                    $color = $data['color'] ?? getColorForType($type);

                                                    $bgColors = [
                                                        'primary' => 'bg-soft-primary text-primary',
                                                        'success' => 'bg-soft-success text-success',
                                                        'info' => 'bg-soft-info text-info',
                                                        'warning' => 'bg-soft-warning text-warning',
                                                        'danger' => 'bg-soft-danger text-danger',
                                                    ];
                                                    $bgClass = $bgColors[$color] ?? 'bg-soft-primary text-primary';
                                                @endphp
                                                <tr id="notification-row-{{ $notification->id }}"
                                                    class="{{ is_null($notification->read_at) ? 'table-active' : '' }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input notification-checkbox"
                                                                type="checkbox" value="{{ $notification->id }}"
                                                                data-statut="{{ is_null($notification->read_at) ? 'non_lue' : 'lue' }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div
                                                                class="avatar-text avatar-sm {{ $bgClass }} rounded-circle me-2">
                                                                <i class="feather-{{ $icon }}"></i>
                                                            </div>
                                                            <span
                                                                class="badge bg-{{ $color }} bg-opacity-10 text-{{ $color }}">
                                                                {{ ucfirst(str_replace('_', ' ', $type)) }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span class="fw-bold d-block">{{ $title }}</span>
                                                            <span class="text-muted small">{{ $message }}</span>
                                                            @if (isset($data['periode']) || isset($data['montant']) || isset($data['eleve']))
                                                                <div class="mt-1">
                                                                    @if (isset($data['periode']))
                                                                        <span class="badge bg-soft-info text-info me-1">
                                                                            <i
                                                                                class="feather-calendar me-1"></i>{{ $data['periode'] }}
                                                                        </span>
                                                                    @endif
                                                                    @if (isset($data['montant']))
                                                                        <span
                                                                            class="badge bg-soft-success text-success me-1">
                                                                            <i
                                                                                class="feather-dollar-sign me-1"></i>{{ number_format($data['montant'], 0, ',', ' ') }}
                                                                            {{ $data['devise'] ?? 'CDF' }}
                                                                        </span>
                                                                    @endif
                                                                    @if (isset($data['eleve']))
                                                                        <span class="badge bg-soft-warning text-warning">
                                                                            <i
                                                                                class="feather-user me-1"></i>{{ $data['eleve'] }}
                                                                        </span>
                                                                    @endif
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex flex-column">
                                                            <span
                                                                class="fw-normal">{{ $notification->created_at->format('d/m/Y') }}</span>
                                                            <span
                                                                class="text-muted small">{{ $notification->created_at->format('H:i') }}</span>
                                                            <span class="badge bg-soft-secondary text-secondary mt-1"
                                                                style="font-size: 10px;">
                                                                {{ $notification->created_at->diffForHumans() }}
                                                            </span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if (is_null($notification->read_at))
                                                            <span class="badge bg-soft-warning text-warning">
                                                                <i class="feather-eye-off me-1"></i>Non lue
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-success text-success">
                                                                <i class="feather-eye me-1"></i>Lue
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                @if (is_null($notification->read_at))
                                                                    <form
                                                                        action="{{ route('accueil.notifications.read', $notification->id) }}"
                                                                        method="POST" class="d-inline mark-read-form">
                                                                        @csrf
                                                                        <button type="submit"
                                                                            class="dropdown-item text-success">
                                                                            <i class="feather-eye me-2"></i>Marquer comme
                                                                            lu
                                                                        </button>
                                                                    </form>
                                                                @endif

                                                                @if (isset($data['url']) && $data['url'] !== '#')
                                                                    <a href="{{ $data['url'] }}"
                                                                        class="dropdown-item text-info">
                                                                        <i class="feather-external-link me-2"></i>Voir les
                                                                        détails
                                                                    </a>
                                                                @endif

                                                                <div class="dropdown-divider"></div>

                                                                <form
                                                                    action="{{ route('accueil.notifications.destroy', $notification->id) }}"
                                                                    method="POST"
                                                                    class="d-inline delete-notification-form">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="dropdown-item text-danger">
                                                                        <i class="feather-trash-2 me-2"></i>Supprimer
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="6" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-bell-off fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune notification trouvée</p>
                                                            <p class="fs-13 mb-3">Vous n'avez aucune notification pour le
                                                                moment.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            @if ($notifications->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $notifications->firstItem() }} à
                                            {{ $notifications->lastItem() }} sur
                                            {{ $notifications->total() }} notifications
                                        </div>
                                        <div>
                                            {{ $notifications->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des notifications ] end -->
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

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0"
            style="border-radius: 16px; background: white; min-width: 320px; animation: slideIn 0.3s ease;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 notification(s) sélectionnée(s)</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massMarkReadBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-eye me-2"></i>Marquer comme lu (<span id="markReadCount">0</span>)
                    </button>

                    <button type="button" id="massDeleteBtn" class="btn btn-danger flex-fill" style="display: none;">
                        <i class="feather-trash-2 me-2"></i>Supprimer (<span id="deleteCount">0</span>)
                    </button>

                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SUPPRIME LES DEUX MODALS : massMarkReadModal et massDeleteModal -->
    <!-- On utilisera SweetAlert à la place -->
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

        .table-active {
            background-color: rgba(52, 84, 209, 0.08) !important;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        .fs-10 {
            font-size: 10px;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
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

        .avatar-text.avatar-sm {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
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

        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            max-width: none !important;
            z-index: 1050 !important;
            margin: 0 !important;
            overflow: auto !important;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.2) !important;
        }

        .card.expanded .table-responsive {
            height: calc(100vh - 200px) !important;
            overflow-y: auto !important;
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

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            color: #1e2125;
            background-color: #f8f9fa;
        }

        .dropdown-menu button.dropdown-item.text-success:hover {
            color: #fff !important;
            background-color: #198754 !important;
        }

        .dropdown-menu button.dropdown-item.text-danger:hover {
            color: #fff !important;
            background-color: #dc3545 !important;
        }

        .dropdown-menu button.dropdown-item i {
            margin-right: 0.5rem;
        }

        @keyframes slideIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Toggle expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ============ FILTRES RAPIDES ============
            $('#applyFilters').on('click', function() {
                let url = '{{ route('accueil.notifications') }}?';
                const params = [];

                const type = $('#typeFilter').val();
                if (type) params.push('type=' + encodeURIComponent(type));

                const statut = $('#statutFilter').val();
                if (statut) params.push('filter=' + encodeURIComponent(statut));

                const date = $('#dateFilter').val();
                if (date) params.push('date=' + encodeURIComponent(date));

                if (params.length > 0) {
                    window.location.href = url + params.join('&');
                } else {
                    window.location.href = '{{ route('accueil.notifications') }}';
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            const selectedCountBadge = $('#selectedCountBadge');
            const massMarkReadBtn = $('#massMarkReadBtn');
            const massDeleteBtn = $('#massDeleteBtn');
            const markReadCount = $('#markReadCount');
            const deleteCount = $('#deleteCount');
            const clearSelectionBtn = $('#clearSelectionBtn');
            const closeMassActionsFab = $('#closeMassActionsFab');

            function updateMassActions() {
                const checkedCheckboxes = $('.notification-checkbox:checked');
                const count = checkedCheckboxes.length;

                if (count > 0) {
                    let nonLues = 0;

                    checkedCheckboxes.each(function() {
                        if ($(this).data('statut') === 'non_lue') {
                            nonLues++;
                        }
                    });

                    selectedCountBadge.text(`${count} notification(s) sélectionnée(s)`);

                    if (nonLues > 0) {
                        massMarkReadBtn.show();
                        markReadCount.text(nonLues);
                    } else {
                        massMarkReadBtn.hide();
                    }

                    massDeleteBtn.show();
                    deleteCount.text(count);

                    massActionsFab.show();

                    $('tr').removeClass('table-active');
                    checkedCheckboxes.each(function() {
                        $(this).closest('tr').addClass('table-active');
                    });

                } else {
                    massActionsFab.hide();
                    $('tr').removeClass('table-active');
                }
            }

            // Sélectionner tout
            selectAllCheckbox.on('change', function() {
                const isChecked = $(this).prop('checked');
                $('.notification-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            // Sélection individuelle
            $(document).on('change', '.notification-checkbox', function() {
                const allChecked = $('.notification-checkbox:checked').length === $(
                    '.notification-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            // Effacer la sélection
            clearSelectionBtn.on('click', function() {
                $('.notification-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            // Fermer le FAB
            closeMassActionsFab.on('click', function() {
                massActionsFab.hide();
            });

            // ============ MARQUER COMME LU EN MASSE (SweetAlert) ============
            massMarkReadBtn.on('click', function() {
                const selectedIds = [];
                $('.notification-checkbox:checked').each(function() {
                    if ($(this).data('statut') === 'non_lue') {
                        selectedIds.push($(this).val());
                    }
                });
                
                console.log('🔍 Marquer comme lu - IDs sélectionnés:', selectedIds);

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Aucune notification non lue sélectionnée'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Confirmer',
                    text: `Voulez-vous marquer ${selectedIds.length} notification(s) comme lues ?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, marquer comme lu',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Afficher le chargement
                        Swal.fire({
                            title: 'Traitement en cours...',
                            text: 'Veuillez patienter',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Envoyer la requête AJAX
                        $.ajax({
                            url: '{{ route('accueil.notifications.mass-read') }}',
                            type: 'POST',
                            data: {
                                notification_ids: selectedIds.join(','),
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                console.log('✅ Réponse succès:', response);
                                
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Succès',
                                        text: response.message || 'Notifications marquées comme lues',
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erreur',
                                        text: response.message || 'Erreur lors du marquage'
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.error('❌ Erreur AJAX:', xhr);
                                
                                let message = 'Erreur lors du marquage';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: message
                                });
                            }
                        });
                    }
                });
            });

            // ============ SUPPRIMER EN MASSE (SweetAlert) ============
            massDeleteBtn.on('click', function() {
                const selectedIds = [];
                $('.notification-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });
                
                console.log('🔍 Supprimer - IDs sélectionnés:', selectedIds);

                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Attention',
                        text: 'Aucune notification sélectionnée'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Confirmer la suppression',
                    html: `<p>Voulez-vous supprimer <strong>${selectedIds.length}</strong> notification(s) ?</p>
                           <p class="text-danger"><small>Cette action est irréversible.</small></p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Afficher le chargement
                        Swal.fire({
                            title: 'Suppression en cours...',
                            text: 'Veuillez patienter',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                            }
                        });

                        // Envoyer la requête AJAX
                        $.ajax({
                            url: '{{ route('accueil.notifications.mass-delete') }}',
                            type: 'POST',
                            data: {
                                notification_ids: selectedIds.join(','),
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                console.log('✅ Réponse succès:', response);
                                
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Succès',
                                        text: response.message || 'Notifications supprimées',
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(() => {
                                        location.reload();
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Erreur',
                                        text: response.message || 'Erreur lors de la suppression'
                                    });
                                }
                            },
                            error: function(xhr) {
                                console.error('❌ Erreur AJAX:', xhr);
                                
                                let message = 'Erreur lors de la suppression';
                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                    message = xhr.responseJSON.message;
                                }
                                
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: message
                                });
                            }
                        });
                    }
                });
            });

            // ============ SUPPRESSION INDIVIDUELLE ============
            $('.delete-notification-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Confirmer la suppression',
                    text: 'Cette action est irréversible.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, supprimer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // ============ MARQUER COMME LU INDIVIDUEL ============
            $('.mark-read-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;

                Swal.fire({
                    title: 'Marquer comme lu',
                    text: 'Voulez-vous marquer cette notification comme lue ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });
    </script>
@endpush