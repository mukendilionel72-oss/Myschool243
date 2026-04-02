@extends('base-super-admin')

@section('title')
    Gestion des paiements - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des paiements</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('dashboard.super-admin.paiements-souscriptions.index') }}">Souscriptions</a>
                        </li>
                        <li class="breadcrumb-item active">Paiements</li>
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
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-credit-card fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">
                                            {{ number_format($stats['montant_total'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Montant total</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-dollar-sign me-1"></i>
                                        Tous paiements confondus
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                                        <span class="text-muted">Total paiements</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-success text-success">
                                        <i class="feather-check me-1"></i>{{ $stats['reussis'] ?? 0 }} réussis
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-2 col-md-4 mb-4">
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
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-hourglass me-1"></i>
                                        À valider
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-x-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['echoues'] ?? 0 }}</h2>
                                        <span class="text-muted">Échoués</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-alert-circle me-1"></i>
                                        À traiter
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-repeat fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['rembourses'] ?? 0 }}</h2>
                                        <span class="text-muted">Remboursés</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-arrow-left-circle me-1"></i>
                                        Transactions remboursées
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['taux_succes'] ?? 0 }}%</h2>
                                        <span class="text-muted">Taux succès</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $stats['taux_succes'] ?? 0 }}%"></div>
                                    </div>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert"
                                aria-label="Close"></button>
                        </div>
                    @endif
                    <!-- [ Filtres et Recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Filtres des paiements
                                </h5>
                                <div class="card-header-action text-info">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="javascript:void(0);" class="avatar-text avatar-xs bg-warning"
                                                id="refreshPageBtn">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Exporter CSV">
                                            <a href="{{ route('dashboard.super-admin.paiements.export', 'csv') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-file-text"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Exporter PDF">
                                            <a href="{{ route('dashboard.super-admin.paiements.export', 'pdf') }}{{ request()->getQueryString() ? '?' . request()->getQueryString() : '' }}"
                                                class="avatar-text avatar-xs bg-danger">
                                                <i class="feather-download"></i>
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
                                <div class="row g-3 align-items-end">
                                    <!-- Recherche -->
                                    <div class="col-lg-5">
                                        <label class="form-label fw-semibold mb-1">Rechercher</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchInput"
                                                class="form-control border-start-0 ps-0"
                                                placeholder="Établissement, n° souscription..."
                                                value="{{ request('search') ?? '' }}" autocomplete="off">
                                        </div>

                                    </div>

                                    <!-- Filtre statut -->
                                    <div class="col-lg-4">
                                        <label class="form-label fw-semibold mb-1">Statut paiement</label>
                                        <select id="statutFilter" class="form-select">
                                            <option value="">Tous les statuts</option>
                                            <option value="reussi" {{ request('statut') == 'reussi' ? 'selected' : '' }}>✅
                                                Réussi</option>
                                            <option value="en_attente"
                                                {{ request('statut') == 'en_attente' ? 'selected' : '' }}>⏳ En attente
                                            </option>
                                            <option value="echoue" {{ request('statut') == 'echoue' ? 'selected' : '' }}>❌
                                                Échoué</option>
                                            <option value="rembourse"
                                                {{ request('statut') == 'rembourse' ? 'selected' : '' }}>🔄 Remboursé
                                            </option>
                                        </select>
                                    </div>

                                    <!-- Boutons actions -->
                                    <div class="col-lg-3">
                                        <div class="d-flex gap-2 justify-content-end">
                                            <button id="applyFilters" class="btn btn-primary w-100">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                            <button id="resetFilters" class="btn btn-soft-secondary text-dark w-100">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                <div id="activeFiltersContainer" class="mt-3 pt-3 border-top">
                                    @if (request('search') ||
                                            request('statut') ||
                                            request('souscription_id') ||
                                            request('date_debut') ||
                                            request('date_fin'))
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="javascript:void(0);" class="ms-2 text-primary remove-filter"
                                                        data-filter="search">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut:
                                                    @switch(request('statut'))
                                                        @case('reussi')
                                                            Réussi
                                                        @break

                                                        @case('en_attente')
                                                            En attente
                                                        @break

                                                        @case('echoue')
                                                            Échoué
                                                        @break

                                                        @case('rembourse')
                                                            Remboursé
                                                        @break

                                                        @default
                                                            {{ request('statut') }}
                                                    @endswitch
                                                    <a href="javascript:void(0);" class="ms-2 text-info remove-filter"
                                                        data-filter="statut">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('souscription_id'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-file-text me-1"></i>
                                                    Souscription: #{{ request('souscription_id') }}
                                                    <a href="javascript:void(0);" class="ms-2 text-success remove-filter"
                                                        data-filter="souscription_id">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('date_debut'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    À partir du:
                                                    {{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}
                                                    <a href="javascript:void(0);" class="ms-2 text-warning remove-filter"
                                                        data-filter="date_debut">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('date_fin'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    Jusqu'au:
                                                    {{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}
                                                    <a href="javascript:void(0);" class="ms-2 text-warning remove-filter"
                                                        data-filter="date_fin">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                        </div>
                                    @endif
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
                                    <i class="feather-credit-card me-2"></i>
                                    Historique des paiements
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="javascript:void(0);" id="refreshPageBtn" class="dropdown-item">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
                                            </a>
                                            <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                                <i class="feather-printer me-2"></i>Imprimer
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
                                                <th scope="col">Référence</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">N° Souscription</th>
                                                <th scope="col">Montant</th>
                                                <th scope="col">Mode</th>
                                                <th scope="col">Date paiement</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="paiementsTableBody">
                                            @forelse($paiements as $paiement)
                                                @php
                                                    $statutColors = [
                                                        'reussi' => ['class' => 'success', 'icon' => 'check-circle'],
                                                        'en_attente' => ['class' => 'warning', 'icon' => 'clock'],
                                                        'echoue' => ['class' => 'danger', 'icon' => 'x-circle'],
                                                        'rembourse' => ['class' => 'secondary', 'icon' => 'repeat'],
                                                    ];
                                                    $statut = $statutColors[$paiement->statut] ?? [
                                                        'class' => 'secondary',
                                                        'icon' => 'help-circle',
                                                    ];

                                                    $modeIcons = [
                                                        'carte_bancaire' => 'credit-card',
                                                        'virement' => 'send',
                                                        'mobile_money' => 'smartphone',
                                                        'cash' => 'dollar-sign',
                                                        'prelevement' => 'repeat',
                                                    ];
                                                    $modeIcon = $modeIcons[$paiement->mode_paiement] ?? 'credit-card';
                                                @endphp
                                                <tr id="paiement-row-{{ $paiement->id }}">
                                                <tr>
                                                    <div class="form-check">
                                                        <input class="form-check-input paiement-checkbox" type="checkbox"
                                                            value="{{ $paiement->id }}"
                                                            data-statut="{{ $paiement->statut }}">
                                                    </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-semibold text-primary">{{ $paiement->reference_paiement ?? $paiement->id }}</span>
                                                        @if ($paiement->facture)
                                                            <br><small class="text-muted">Facture:
                                                                {{ $paiement->facture->numero_facture ?? 'N/A' }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div
                                                                class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                                <i class="feather-building"></i>
                                                            </div>
                                                            <div>
                                                                <span
                                                                    class="d-block fw-medium">{{ $paiement->souscription->etablissement->nom ?? 'N/A' }}</span>
                                                                @if (isset($paiement->souscription->etablissement->sigle))
                                                                    <span
                                                                        class="fs-12 text-muted">{{ $paiement->souscription->etablissement->sigle }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-secondary">
                                                            {{ $paiement->souscription->numero_souscription ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">
                                                            {{ number_format($paiement->montant, 0, ',', ' ') }}
                                                            <small
                                                                class="text-muted">{{ $paiement->devise->code ?? 'CDF' }}</small>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-secondary">
                                                            <i class="feather-{{ $modeIcon }} me-1"></i>
                                                            {{ $paiement->mode_paiement }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-normal">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                                            <i class="feather-{{ $statut['icon'] }} me-1"></i>
                                                            {{ ucfirst($paiement->statut) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <a href="javascript:void(0);"
                                                                    class="dropdown-item view-details"
                                                                    data-id="{{ $paiement->id }}"
                                                                    data-reference="{{ $paiement->reference_paiement ?? $paiement->id }}"
                                                                    data-etablissement="{{ $paiement->souscription->etablissement->nom ?? 'N/A' }}"
                                                                    data-numero-souscription="{{ $paiement->souscription->numero_souscription ?? 'N/A' }}"
                                                                    data-montant="{{ number_format($paiement->montant, 0, ',', ' ') }}"
                                                                    data-devise="{{ $paiement->devise->code ?? 'CDF' }}"
                                                                    data-mode="{{ $paiement->mode_paiement }}"
                                                                    data-date="{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}"
                                                                    data-statut="{{ $paiement->statut }}"
                                                                    data-facture="{{ $paiement->facture->numero_facture ?? 'N/A' }}"
                                                                    data-details="{{ json_encode($paiement->details ?? []) }}">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </a>
                                                                @if ($paiement->statut == 'en_attente')
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-success valider-paiement"
                                                                        data-id="{{ $paiement->id }}"
                                                                        data-etablissement="{{ $paiement->souscription->etablissement->nom ?? 'N/A' }}"
                                                                        data-montant="{{ number_format($paiement->montant, 0, ',', ' ') }}">
                                                                        <i class="feather-check-circle me-2"></i>Valider
                                                                    </a>
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-danger annuler-paiement"
                                                                        data-id="{{ $paiement->id }}"
                                                                        data-etablissement="{{ $paiement->souscription->etablissement->nom ?? 'N/A' }}">
                                                                        <i class="feather-x-circle me-2"></i>Annuler
                                                                    </a>
                                                                @endif
                                                                @if ($paiement->statut == 'reussi')
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item download-recu"
                                                                        data-id="{{ $paiement->id }}">
                                                                        <i class="feather-download me-2"></i>Télécharger
                                                                        reçu
                                                                    </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-credit-card fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun paiement trouvé</p>
                                                            <p class="fs-13 mb-3">Aucun paiement ne correspond à vos
                                                                critères de recherche.</p>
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
                                            Affichage de {{ $paiements->firstItem() }} à {{ $paiements->lastItem() }} sur
                                            {{ $paiements->total() }} paiements
                                        </div>
                                        <div id="paginationLinks">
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
            @include('Home/home-page/Super-admin/footer/Footer-page')
            <!-- [ Footer ] end -->

        </div>
    </main>

    <!-- MODAL DÉTAILS PAIEMENT -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="feather-info me-2"></i>Détails du paiement
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Référence</label>
                                <p class="fw-bold mb-0" id="details_reference">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Établissement</label>
                                <p class="fw-bold mb-0" id="details_etablissement">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">N° Souscription</label>
                                <p class="fw-bold mb-0" id="details_numero_souscription">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Facture associée</label>
                                <p class="fw-bold mb-0" id="details_facture">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="text-muted small">Montant</label>
                                <p class="fw-bold mb-0" id="details_montant">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Mode de paiement</label>
                                <p class="fw-bold mb-0" id="details_mode">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Date du paiement</label>
                                <p class="fw-bold mb-0" id="details_date">-</p>
                            </div>
                            <div class="mb-3">
                                <label class="text-muted small">Statut</label>
                                <p class="mb-0" id="details_statut">-</p>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3" id="details_details_container" style="display: none;">
                        <label class="text-muted small">Détails supplémentaires</label>
                        <pre id="details_details" class="bg-light p-2 rounded" style="font-size: 12px;"></pre>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CONFIRMATION -->
    <div class="modal fade" id="confirmationModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" id="confirmationModalHeader">
                    <h5 class="modal-title" id="confirmationModalTitle">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmationModalBody">
                    <p>Êtes-vous sûr de vouloir effectuer cette action ?</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmationModalConfirm">Confirmer</button>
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

        .fs-12,
        .fs-24,
        .fs-40 {
            font-size: 12px;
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

        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            z-index: 1050 !important;
            overflow: auto !important;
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

        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }

        .progress-bar {
            border-radius: 10px;
        }
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            function refreshTable() {
                let url = '{{ route('dashboard.super-admin.paiements.index') }}';
                let params = [];

                const search = $('#searchInput').val().trim();
                if (search) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const souscription = $('#souscriptionFilter').val();
                if (souscription) params.push('souscription_id=' + encodeURIComponent(souscription));

                const dateDebut = $('#dateDebutFilter').val();
                if (dateDebut) params.push('date_debut=' + encodeURIComponent(dateDebut));

                const dateFin = $('#dateFinFilter').val();
                if (dateFin) params.push('date_fin=' + encodeURIComponent(dateFin));

                if (params.length > 0) url += '?' + params.join('&');
                window.location.href = url;
            }

            $('#applyFilters').on('click', function() {
                refreshTable();
            });
            $('#resetFilters').on('click', function() {
                window.location.href = '{{ route('dashboard.super-admin.paiements.index') }}';
            });
            $('#refreshPageBtn').on('click', function() {
                refreshTable();
            });

            // MODAL DÉTAILS
            $(document).on('click', '.view-details', function() {
                $('#details_reference').text($(this).data('reference') || '-');
                $('#details_etablissement').text($(this).data('etablissement') || '-');
                $('#details_numero_souscription').text($(this).data('numero-souscription') || '-');
                $('#details_montant').text($(this).data('montant') + ' ' + ($(this).data('devise') ||
                    'CDF'));
                $('#details_mode').text($(this).data('mode') || '-');
                $('#details_date').text($(this).data('date') || '-');
                $('#details_facture').text($(this).data('facture') || '-');

                let statut = $(this).data('statut');
                let statutClass = statut == 'reussi' ? 'success' : (statut == 'en_attente' ? 'warning' : (
                    statut == 'echoue' ? 'danger' : 'secondary'));
                $('#details_statut').html('<span class="badge bg-soft-' + statutClass + ' text-' +
                    statutClass + '">' + statut + '</span>');

                let details = $(this).data('details');
                if (details && Object.keys(details).length > 0) {
                    $('#details_details').text(JSON.stringify(details, null, 2));
                    $('#details_details_container').show();
                } else {
                    $('#details_details_container').hide();
                }

                new bootstrap.Modal(document.getElementById('detailsModal')).show();
            });

            // Valider paiement
            $(document).on('click', '.valider-paiement', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');
                const montant = $(this).data('montant');

                Swal.fire({
                    title: 'Valider le paiement',
                    html: `<div class="text-start">
                        <p>Êtes-vous sûr de vouloir valider ce paiement de <strong>${montant}</strong> pour <strong>${etablissement}</strong> ?</p>
                        <textarea id="motifValidation" class="form-control mt-3" placeholder="Motif (optionnel)" rows="2"></textarea>
                    </div>`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider',
                    confirmButtonColor: '#28a745',
                    preConfirm: () => document.getElementById('motifValidation')?.value || ''
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Validation en cours...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                        $.ajax({
                            url: '{{ route('dashboard.super-admin.paiements.valider', ':id') }}'
                                .replace(':id', id),
                            method: 'PUT',
                            data: {
                                _token: '{{ csrf_token() }}',
                                motif: result.value
                            },
                            success: function() {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Paiement validé !'
                                }).then(() => refreshTable());
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: xhr.responseJSON?.message ||
                                        'Erreur lors de la validation'
                                });
                            }
                        });
                    }
                });
            });

            // Annuler paiement
            $(document).on('click', '.annuler-paiement', function() {
                const id = $(this).data('id');
                const etablissement = $(this).data('etablissement');

                Swal.fire({
                    title: 'Annuler le paiement',
                    html: `<div class="text-start">
                        <p class="text-danger">Cette action est IRRÉVERSIBLE !</p>
                        <p>Êtes-vous sûr de vouloir annuler ce paiement pour <strong>${etablissement}</strong> ?</p>
                        <textarea id="motifAnnulation" class="form-control mt-3" placeholder="Motif (obligatoire)" rows="3" required></textarea>
                    </div>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, annuler',
                    confirmButtonColor: '#dc3545',
                    preConfirm: () => {
                        const motif = document.getElementById('motifAnnulation')?.value;
                        if (!motif || motif.length < 10) {
                            Swal.showValidationMessage('Motif requis (10 caractères minimum)');
                            return false;
                        }
                        return motif;
                    }
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({
                            title: 'Annulation en cours...',
                            allowOutsideClick: false,
                            didOpen: () => Swal.showLoading()
                        });
                        $.ajax({
                            url: '{{ route('dashboard.super-admin.paiements.annuler', ':id') }}'
                                .replace(':id', id),
                            method: 'PUT',
                            data: {
                                _token: '{{ csrf_token() }}',
                                motif: result.value
                            },
                            success: function() {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Paiement annulé !'
                                }).then(() => refreshTable());
                            },
                            error: function(xhr) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Erreur',
                                    text: xhr.responseJSON?.message ||
                                        'Erreur lors de l\'annulation'
                                });
                            }
                        });
                    }
                });
            });



            // Sélection de masse
            $('#selectAll').on('change', function() {
                $('.paiement-checkbox').prop('checked', $(this).prop('checked'));
                $('tr').removeClass('table-active');
                if ($(this).prop('checked')) $('.paiement-checkbox').each(function() {
                    $(this).closest('tr').addClass('table-active');
                });
            });
            $(document).on('change', '.paiement-checkbox', function() {
                $('#selectAll').prop('checked', $('.paiement-checkbox:checked').length === $(
                    '.paiement-checkbox').length);
                $(this).prop('checked') ? $(this).closest('tr').addClass('table-active') : $(this).closest(
                    'tr').removeClass('table-active');
            });
        });
    </script>
@endpush
