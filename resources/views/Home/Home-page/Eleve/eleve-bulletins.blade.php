@extends('base-eleve')

@section('title')
    Mes bulletins - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Mes bulletins</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Mes bulletins</li>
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
                    <!-- [ Statistiques des bulletins ] start -->
                    <div class="col-xxl-3 col-md-3 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-file-text fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $statsBulletins['total'] ?? 0 }}</h2>
                                        <span class="text-muted">Total bulletins</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-3 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $statsBulletins['valides'] ?? 0 }}</h2>
                                        <span class="text-muted">Bulletins validés</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-3 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-bar-chart-2 fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">
                                            {{ number_format($statsBulletins['moyenne_generale'] ?? 0, 1) }}%</h2>
                                        <span class="text-muted">Moyenne générale</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-3 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-trending-up fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($statsBulletins['meilleur'] ?? 0, 1) }}%
                                        </h2>
                                        <span class="text-muted">Meilleur bulletin</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques des bulletins ] end -->

                    @if (session('success'))
                        <div class="col-12 mb-4">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="feather-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="col-12 mb-4">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="feather-alert-triangle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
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
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('dashboard.eleve.bulletins') }}" id="filterForm">
                                    <div class="row g-4">
                                        <!-- Recherche -->
                                        <div class="col-lg-6">
                                            <label class="form-label fw-semibold">Rechercher</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" name="search"
                                                    class="form-control border-start-0 ps-0"
                                                    placeholder="Année scolaire, période, mention..."
                                                    value="{{ request('search') ?? '' }}">
                                            </div>
                                        </div>

                                        <!-- Filtre par statut -->
                                        <div class="col-lg-3">
                                            <label class="form-label fw-semibold">Statut</label>
                                            <select name="statut" class="form-select">
                                                <option value="">Tous</option>
                                                <option value="valide"
                                                    {{ request('statut') == 'valide' ? 'selected' : '' }}>Validés</option>
                                                <option value="brouillon"
                                                    {{ request('statut') == 'brouillon' ? 'selected' : '' }}>Brouillons
                                                </option>
                                                <option value="imprime"
                                                    {{ request('statut') == 'imprime' ? 'selected' : '' }}>Imprimés
                                                </option>
                                                <option value="remis"
                                                    {{ request('statut') == 'remis' ? 'selected' : '' }}>Remis</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-3 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="feather-filter me-2"></i>Filtrer
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                @if (request('search') || request('statut'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('dashboard.eleve.bulletins', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut: {{ ucfirst(request('statut')) }}
                                                    <a href="{{ route('dashboard.eleve.bulletins', array_merge(request()->except(['statut', 'page']))) }}"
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
                    <!-- [ Filtres et Recherche ] end -->
                    <!-- [ Graphique d'évolution ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-trending-up me-2"></i>
                                    Évolution de mes moyennes
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('dashboard.eleve.bulletins') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div id="bulletinsChart" style="height: 350px;"></div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Graphique d'évolution ] end -->

                    <!-- [ Liste des bulletins ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-file-text me-2"></i>
                                    Liste de mes bulletins
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Tout exporter">
                                            <a href="{{ route('dashboard.eleve.bulletins.export.all') }}"
                                                class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('dashboard.eleve.bulletins') }}" class="dropdown-item">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('dashboard.eleve.bulletins.export.all') }}"
                                                class="dropdown-item">
                                                <i class="feather-download me-2"></i>Télécharger tout (PDF)
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer la liste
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
                                                <th scope="col">Année scolaire</th>
                                                <th scope="col">Période</th>
                                                <th scope="col">Trimestre</th>
                                                <th scope="col">N° Bulletin</th>
                                                <th scope="col">Moyenne</th>
                                                <th scope="col">Mention</th>
                                                <th scope="col">Rang</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col">Date</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($bulletins as $bulletin)
                                                @php
                                                    $mentionClass = 'secondary';
                                                    $mentionTexte = 'Non défini';

                                                    if ($bulletin->mention) {
                                                        $mentionTexte = $bulletin->mention;
                                                        if (
                                                            str_contains(strtolower($bulletin->mention), 'excell') ||
                                                            str_contains(strtolower($bulletin->mention), 'élite')
                                                        ) {
                                                            $mentionClass = 'success';
                                                        } elseif (
                                                            str_contains(strtolower($bulletin->mention), 'grande')
                                                        ) {
                                                            $mentionClass = 'primary';
                                                        } elseif (
                                                            str_contains(strtolower($bulletin->mention), 'distinction')
                                                        ) {
                                                            $mentionClass = 'info';
                                                        } elseif (
                                                            str_contains(strtolower($bulletin->mention), 'satisfaction')
                                                        ) {
                                                            $mentionClass = 'warning';
                                                        } elseif (
                                                            str_contains(strtolower($bulletin->mention), 'passable')
                                                        ) {
                                                            $mentionClass = 'warning';
                                                        } else {
                                                            $mentionClass = 'danger';
                                                        }
                                                    } else {
                                                        if ($bulletin->pourcentage >= 85) {
                                                            $mentionTexte = 'Élite';
                                                            $mentionClass = 'success';
                                                        } elseif ($bulletin->pourcentage >= 80) {
                                                            $mentionTexte = 'Très Grande Distinction';
                                                            $mentionClass = 'primary';
                                                        } elseif ($bulletin->pourcentage >= 75) {
                                                            $mentionTexte = 'Grande Distinction';
                                                            $mentionClass = 'info';
                                                        } elseif ($bulletin->pourcentage >= 70) {
                                                            $mentionTexte = 'Distinction';
                                                            $mentionClass = 'info';
                                                        } elseif ($bulletin->pourcentage >= 60) {
                                                            $mentionTexte = 'Satisfaction';
                                                            $mentionClass = 'warning';
                                                        } elseif ($bulletin->pourcentage >= 50) {
                                                            $mentionTexte = 'Passable';
                                                            $mentionClass = 'warning';
                                                        } else {
                                                            $mentionTexte = 'Échec';
                                                            $mentionClass = 'danger';
                                                        }
                                                    }

                                                    $statutClass =
                                                        [
                                                            'brouillon' => 'secondary',
                                                            'edite' => 'info',
                                                            'valide' => 'success',
                                                            'imprime' => 'primary',
                                                            'remis' => 'success',
                                                            'archive' => 'dark',
                                                        ][$bulletin->statut] ?? 'secondary';
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <span
                                                            class="fw-semibold">{{ $bulletin->periode->anneeScolaire->annee ?? $bulletin->annee_scolaire_id }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-info text-info">
                                                            {{ $bulletin->periode->periode ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="text-muted">{{ $bulletin->periode->trimestre->nom ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="text-muted">{{ $bulletin->numero_bulletin ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <span
                                                                class="fw-bold fs-16 me-2">{{ number_format($bulletin->pourcentage, 1) }}%</span>
                                                            <div class="progress" style="width: 60px; height: 6px;">
                                                                <div class="progress-bar bg-{{ $mentionClass }}"
                                                                    style="width: {{ $bulletin->pourcentage }}%"></div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $mentionClass }} text-{{ $mentionClass }}">
                                                            {{ $mentionTexte }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($bulletin->place_classe)
                                                            <span class="fw-semibold">{{ $bulletin->place_classe }}<span
                                                                    class="text-muted">/{{ $statsBulletins['effectif_classe'] ?? '?' }}</span></span>
                                                        @else
                                                            <span class="text-muted">-</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">
                                                            {{ ucfirst($bulletin->statut) }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        {{ $bulletin->date_edition ? \Carbon\Carbon::parse($bulletin->date_edition)->format('d/m/Y') : '-' }}
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="d-flex justify-content-end gap-2">
                                                            <a href="{{ route('dashboard.eleve.bulletins.details', $bulletin->id) }}"
                                                                class="avatar-text avatar-sm" data-bs-toggle="tooltip"
                                                                title="Voir le bulletin">
                                                                <i class="feather-eye"></i>
                                                            </a>
                                                            <a href="{{ route('dashboard.eleve.bulletins.pdf', $bulletin->id) }}"
                                                                class="avatar-text avatar-sm bg-primary text-white"
                                                                data-bs-toggle="tooltip" title="Télécharger PDF">
                                                                <i class="feather-download"></i>
                                                            </a>
                                                            <a href="javascript:void(0);"
                                                                class="avatar-text avatar-sm bg-info text-white"
                                                                onclick="imprimerBulletin({{ $bulletin->id }})"
                                                                data-bs-toggle="tooltip" title="Imprimer">
                                                                <i class="feather-printer"></i>
                                                            </a>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-file-text fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun bulletin disponible</p>
                                                            <p class="fs-13 mb-3">Les bulletins apparaîtront ici une fois
                                                                publiés.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($bulletins->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $bulletins->firstItem() }} à {{ $bulletins->lastItem() }} sur
                                            {{ $bulletins->total() }} bulletins
                                        </div>
                                        <div>
                                            {{ $bulletins->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Liste des bulletins ] end -->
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

    <!-- Modal aperçu rapide du bulletin -->
    <div class="modal fade" id="bulletinPreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Aperçu du bulletin</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="bulletinPreviewContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="downloadFromPreview">
                        <i class="feather-download me-2"></i>Télécharger PDF
                    </button>
                </div>
            </div>
        </div>
    </div>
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

        .fs-16 {
            font-size: 16px;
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

        .fw-semibold {
            font-weight: 500;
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

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }

        .badge.bg-soft-primary a,
        .badge.bg-soft-info a,
        .badge.bg-soft-success a,
        .badge.bg-soft-warning a {
            text-decoration: none;
        }

        .badge.bg-soft-primary a:hover,
        .badge.bg-soft-info a:hover,
        .badge.bg-soft-success a:hover,
        .badge.bg-soft-warning a:hover {
            opacity: 0.8;
        }

        .table td {
            vertical-align: middle;
        }

        .btn-outline-primary {
            border-color: #3454d1;
            color: #3454d1;
        }

        .btn-outline-primary:hover {
            background-color: #3454d1;
            color: white;
        }

        .avatar-text.bg-primary {
            background-color: #3454d1 !important;
        }

        .avatar-text.bg-info {
            background-color: #17a2b8 !important;
        }

        .avatar-text.bg-success {
            background-color: #28a745 !important;
        }

        .avatar-text.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }

        .avatar-text.bg-danger {
            background-color: #dc3545 !important;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Graphique d'évolution
            var moyennesData = @json($evolutionMoyennes ?? []);
            var periodesData = @json($periodesBulletins ?? []);

            if (moyennesData && moyennesData.length > 0 && moyennesData.some(v => v > 0)) {
                var options = {
                    series: [{
                        name: 'Moyenne (%)',
                        data: moyennesData
                    }],
                    chart: {
                        height: 350,
                        type: 'line',
                        zoom: {
                            enabled: false
                        },
                        toolbar: {
                            show: true
                        }
                    },
                    dataLabels: {
                        enabled: false
                    },
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    colors: ['#3454d1'],
                    grid: {
                        borderColor: '#e7e7e7'
                    },
                    markers: {
                        size: 4,
                        colors: ['#3454d1']
                    },
                    xaxis: {
                        categories: periodesData,
                        title: {
                            text: 'Périodes'
                        }
                    },
                    yaxis: {
                        title: {
                            text: 'Moyenne (%)'
                        },
                        min: 0,
                        max: 100,
                        labels: {
                            formatter: function(val) {
                                return val + '%';
                            }
                        }
                    },
                    tooltip: {
                        y: {
                            formatter: function(val) {
                                return val + '%';
                            }
                        }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#bulletinsChart"), options);
                chart.render();
            } else {
                $('#bulletinsChart').html(`
                    <div class="text-center py-5">
                        <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">Aucune donnée disponible pour le graphique</p>
                    </div>
                `);
            }

            window.voirBulletin = function(bulletinId) {
                $('#bulletinPreviewContent').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                `);
                $('#bulletinPreviewModal').modal('show');

                setTimeout(function() {
                    $('#bulletinPreviewContent').html(`
                        <div class="text-center text-muted py-5">
                            <i class="feather-file-text fs-40 mb-3 d-block"></i>
                            <p class="mb-0">Aperçu du bulletin à développer</p>
                        </div>
                    `);

                    $('#downloadFromPreview').off('click').on('click', function() {
                        window.location.href = '/dashboard/eleve/bulletins/pdf/' + bulletinId;
                    });
                }, 500);
            };

            window.imprimerBulletin = function(bulletinId) {
                Swal.fire({
                    title: 'Préparation de l\'impression',
                    text: 'Génération du document en cours...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                setTimeout(function() {
                    window.open('/dashboard/eleve/bulletins/pdf/' + bulletinId + '?print=1', '_blank');
                    Swal.close();
                }, 1000);
            };

            $('#filterForm select').on('change', function() {
                $('#filterForm').submit();
            });
        });
    </script>
@endpush
