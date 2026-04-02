@extends('base-super-admin')

@section('title')
    Gestion des factures - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des factures</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Factures</li>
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
                                        <i class="feather-file-text fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['total'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Total factures</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-info text-info">
                                        <i class="feather-calendar me-1"></i>{{ $stats['nb_factures_emis'] ?? 0 }} ce mois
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
                                        <h2 class="fw-bold mb-0">
                                            {{ number_format($stats['total_payees'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Factures payées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="text-muted fs-12">
                                        <i class="feather-trending-up me-1"></i>
                                        +{{ number_format($stats['total_payees_mois'] ?? 0, 0, ',', ' ') }} ce mois
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-alert-triangle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">
                                            {{ number_format($stats['total_impayees'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Factures impayées</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-warning text-warning">
                                        <i class="feather-clock me-1"></i>{{ $stats['nb_impayees'] ?? 0 }} en attente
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
                                        <i class="feather-percent fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['taux_recouvrement'] ?? 0 }}%</h2>
                                        <span class="text-muted">Taux recouvrement</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $stats['taux_recouvrement'] ?? 0 }}%"></div>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- [ Filtres et Recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Filtres et recherche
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
                                            <a href="javascript:void(0);" id="exportCsvBtn"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-file-text"></i>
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
                                    <!-- Recherche -->
                                    <div class="col-lg-4">
                                        <label class="form-label fw-semibold">Rechercher</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchInput"
                                                class="form-control border-start-0 ps-0"
                                                placeholder="Établissement, n° facture..."
                                                value="{{ request('search') ?? '' }}" autocomplete="off">
                                        </div>
                                    </div>

                                    <!-- Filtre statut -->
                                    <div class="col-lg-2">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select id="statutFilter" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="impayee"
                                                {{ request('statut') == 'impayee' ? 'selected' : '' }}>Impayée</option>
                                            <option value="payee" {{ request('statut') == 'payee' ? 'selected' : '' }}>
                                                Payée</option>
                                            <option value="annulee"
                                                {{ request('statut') == 'annulee' ? 'selected' : '' }}>Annulée</option>
                                        </select>
                                    </div>

                                    <!-- Filtre mois -->
                                    <div class="col-lg-2">
                                        <label class="form-label fw-semibold">Mois</label>
                                        <select id="moisFilter" class="form-select">
                                            <option value="">Tous</option>
                                            @for ($i = 1; $i <= 12; $i++)
                                                <option value="{{ $i }}"
                                                    {{ request('mois') == $i ? 'selected' : '' }}>
                                                    {{ \Carbon\Carbon::create()->month($i)->format('F') }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <!-- Filtre année -->
                                    <div class="col-lg-2">
                                        <label class="form-label fw-semibold">Année</label>
                                        <select id="anneeFilter" class="form-select">
                                            <option value="">Toutes</option>
                                            @for ($i = now()->year; $i >= now()->year - 3; $i--)
                                                <option value="{{ $i }}"
                                                    {{ request('annee') == $i ? 'selected' : '' }}>{{ $i }}
                                                </option>
                                            @endfor
                                        </select>
                                    </div>

                                    <!-- Boutons -->
                                    <div class="col-lg-2">
                                        <label class="form-label fw-semibold">&nbsp;</label>
                                        <div class="d-flex gap-2">
                                            <button id="applyFilters" class="btn btn-primary w-100">
                                                <i class="feather-filter me-2"></i>Appliquer
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if (request('search') || request('statut') || request('mois') || request('annee'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('dashboard.super-admin.factures.index', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('statut'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Statut: {{ ucfirst(request('statut')) }}
                                                    <a href="{{ route('dashboard.super-admin.factures.index', array_merge(request()->except(['statut', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('mois'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    Mois:
                                                    {{ \Carbon\Carbon::create()->month(request('mois'))->format('F') }}
                                                    <a href="{{ route('dashboard.super-admin.factures.index', array_merge(request()->except(['mois', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('annee'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    Année: {{ request('annee') }}
                                                    <a href="{{ route('dashboard.super-admin.factures.index', array_merge(request()->except(['annee', 'page']))) }}"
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

                    <!-- [ Tableau des factures ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-file-text me-2"></i>
                                    Liste des factures
                                </h5>
                               
                            </div>
                            <div class="card-body custom-card-action p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th scope="col">N° Facture</th>
                                                <th scope="col">Établissement</th>
                                                <th scope="col">Montant</th>
                                                <th scope="col">Date facture</th>
                                                <th scope="col">Échéance</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody id="facturesTableBody">
                                            @forelse($factures as $facture)
                                                @php
                                                    $statutColors = [
                                                        'payee' => [
                                                            'class' => 'success',
                                                            'icon' => 'check-circle',
                                                            'label' => 'Payée',
                                                        ],
                                                        'impayee' => [
                                                            'class' => 'danger',
                                                            'icon' => 'alert-circle',
                                                            'label' => 'Impayée',
                                                        ],
                                                        'annulee' => [
                                                            'class' => 'secondary',
                                                            'icon' => 'x-circle',
                                                            'label' => 'Annulée',
                                                        ],
                                                    ];
                                                    $statut = $statutColors[$facture->statut_paiement] ?? [
                                                        'class' => 'secondary',
                                                        'icon' => 'help-circle',
                                                        'label' => $facture->statut_paiement,
                                                    ];

                                                    $estEnRetard =
                                                        $facture->statut_paiement == 'impayee' &&
                                                        \Carbon\Carbon::parse($facture->date_echeance)->isPast();
                                                @endphp
                                                <tr id="facture-row-{{ $facture->id }}"
                                                    class="{{ $estEnRetard ? 'table-warning' : '' }}">
                                                    <td>
                                                        <span
                                                            class="fw-semibold text-primary">{{ $facture->numero_facture }}</span>
                                                        @if ($estEnRetard)
                                                            <span class="badge bg-danger ms-1">En retard</span>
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
                                                                    class="d-block fw-medium">{{ $facture->etablissement->nom ?? 'N/A' }}</span>
                                                                @if ($facture->etablissement && $facture->etablissement->sigle)
                                                                    <span
                                                                        class="fs-12 text-muted">{{ $facture->etablissement->sigle }}</span>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="fw-semibold">
                                                            {{ number_format($facture->montant_ttc, 0, ',', ' ') }}
                                                            <small
                                                                class="text-muted">{{ $facture->devise->code ?? 'CDF' }}</small>
                                                        </div>
                                                        @if ($facture->souscription)
                                                            <small
                                                                class="text-muted">{{ $facture->souscription->plan->nom_plan ?? '' }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-normal">{{ \Carbon\Carbon::parse($facture->date_facture)->format('d/m/Y') }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-normal {{ $estEnRetard ? 'text-danger fw-bold' : '' }}">
                                                            {{ \Carbon\Carbon::parse($facture->date_echeance)->format('d/m/Y') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $statut['class'] }} text-{{ $statut['class'] }}">
                                                            <i class="feather-{{ $statut['icon'] }} me-1"></i>
                                                            {{ $statut['label'] }}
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
                                                                    class="dropdown-item view-facture"
                                                                    data-id="{{ $facture->id }}"
                                                                    data-numero="{{ $facture->numero_facture }}">
                                                                    <i class="feather-eye me-2"></i>Détails
                                                                </a>
                                                                <a href="javascript:void(0);"
                                                                    class="dropdown-item preview-facture"
                                                                    data-id="{{ $facture->id }}"
                                                                    data-numero="{{ $facture->numero_facture }}">
                                                                    <i class="feather-printer me-2"></i>Aperçu
                                                                </a>
                                                               
                                                                @if ($facture->statut_paiement == 'impayee')
                                                                    <div class="dropdown-divider"></div>
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-success marquer-payee"
                                                                        data-id="{{ $facture->id }}"
                                                                        data-numero="{{ $facture->numero_facture }}">
                                                                        <i class="feather-check-circle me-2"></i>Marquer
                                                                        comme payée
                                                                    </a>
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item text-danger annuler-facture"
                                                                        data-id="{{ $facture->id }}"
                                                                        data-numero="{{ $facture->numero_facture }}">
                                                                        <i class="feather-x-circle me-2"></i>Annuler
                                                                    </a>
                                                                    <div class="dropdown-divider"></div>
                                                                  
                                                                @endif
                                                                @if ($facture->statut_paiement == 'payee')
                                                                    <a href="javascript:void(0);"
                                                                        class="dropdown-item marquer-impayee"
                                                                        data-id="{{ $facture->id }}"
                                                                        data-numero="{{ $facture->numero_facture }}">
                                                                        <i class="feather-rotate-ccw me-2"></i>Marquer
                                                                        comme impayée
                                                                    </a>
                                                                @endif
                                                                <div class="dropdown-divider"></div>
                                                               
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-file-text fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune facture trouvée</p>
                                                            <p class="fs-13 mb-3">Aucune facture ne correspond à vos
                                                                critères de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($factures->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $factures->firstItem() }} à {{ $factures->lastItem() }} sur
                                            {{ $factures->total() }} factures
                                        </div>
                                        <div id="paginationLinks">
                                            {{ $factures->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des factures ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

           <!-- [ Footer ] start -->
            @include('Home/home-page/Super-admin/footer/Footer-page')
            <!-- [ Footer ] end -->
        </div>
    </main>

<!-- ============ MODAL DÉTAILS FACTURE ============ -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 800px;">
        <div class="modal-content" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-light py-2 border-bottom">
                <h5 class="modal-title">
                    <i class="feather-file-text me-2 text-secondary"></i>
                    Détails de la facture
                    <span id="details_numero" class="badge bg-secondary text-white ms-2"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="details_content" style="background: #f8f9fa; max-height: 65vh; overflow-y: auto;">
                <div class="text-center py-3">
                    <div class="spinner-border text-secondary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement...</p>
                </div>
            </div>
            <div class="modal-footer py-2 bg-light">
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

    <!-- ============ MODAL APERÇU FACTURE ============ -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 750px;">
            <div class="modal-content">
                <div class="modal-header bg-light py-2 border-bottom">
                    <h5 class="modal-title">
                        <i class="feather-printer me-2 text-secondary"></i>
                        Aperçu de la facture
                        <span id="preview_numero" class="badge bg-secondary text-white ms-2"></span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" id="preview_content" style="background: #f5f5f5;">
                    <div class="text-center py-5">
                        <div class="spinner-border text-secondary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement de l'aperçu...</p>
                    </div>
                </div>
                <div class="modal-footer py-2 bg-light">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="printPreviewBtn">
                        <i class="feather-printer me-1"></i>Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL MARQUER PAYÉE ============ -->
    <div class="modal fade" id="marquerPayeeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-light py-2 border-bottom">
                    <h5 class="modal-title">
                        <i class="feather-check-circle me-2 text-success"></i>
                        Marquer comme payée
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="marquerPayeeForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <p>Facture: <strong id="payee_facture_numero"></strong></p>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Mode de paiement <span class="text-danger">*</span></label>
                                <select name="mode_paiement" class="form-select" required>
                                    <option value="">Sélectionner</option>
                                    <option value="carte_bancaire">Carte bancaire</option>
                                    <option value="virement">Virement bancaire</option>
                                    <option value="mobile_money">Mobile Money</option>
                                    <option value="cash">Espèces</option>
                                    <option value="prelevement">Prélèvement automatique</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Référence de paiement</label>
                                <input type="text" name="reference_paiement" class="form-control"
                                    placeholder="Optionnel">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Date de paiement <span class="text-danger">*</span></label>
                                <input type="date" name="date_paiement" class="form-control"
                                    value="{{ now()->format('Y-m-d') }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer py-2 bg-light">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-sm btn-success">Valider</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============ MODAL ANNULATION ============ -->
    <div class="modal fade" id="annulerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-light py-2 border-bottom">
                    <h5 class="modal-title">
                        <i class="feather-x-circle me-2 text-danger"></i>
                        Annuler la facture
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="annulerForm">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <p>Facture: <strong id="annuler_facture_numero"></strong></p>
                        <div class="mb-3">
                            <label class="form-label">Motif d'annulation <span class="text-danger">*</span></label>
                            <textarea name="motif" class="form-control" rows="3" placeholder="Expliquez le motif de l'annulation..."
                                required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer py-2 bg-light">
                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Retour</button>
                        <button type="submit" class="btn btn-sm btn-danger">Confirmer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        /* Styles pour uniformiser les cartes dans la modal */
#details_content .card {
    margin-bottom: 12px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
    transition: all 0.2s ease;
}

#details_content .card:last-child {
    margin-bottom: 0;
}

#details_content .card-header {
    background-color: #f8f9fa;
    padding: 10px 15px;
    border-bottom: 1px solid #e9ecef;
}

#details_content .card-body {
    padding: 12px 15px;
}

#details_content .card-footer {
    background-color: #f8f9fa;
    padding: 8px 15px;
    border-top: 1px solid #e9ecef;
}

/* Uniformiser les hauteurs des cartes */
#details_content .card {
    min-height: auto;
    height: auto;
}

/* Style pour les grilles d'informations */
#details_content .info-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
}

#details_content .info-item {
    flex: 1;
    min-width: calc(50% - 12px);
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 10px 12px;
    margin-bottom: 12px;
}

#details_content .info-item-full {
    width: 100%;
    background: #fff;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 10px 12px;
    margin-bottom: 12px;
}
        .table-hover tbody tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        .fs-12, .fs-24, .fs-40 {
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

        .fw-bold {
            font-weight: 600;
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
            color: #6c757d;
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.85rem;
        }

        .page-item.active .page-link {
            background-color: #6c757d;
            border-color: #6c757d;
            color: white;
        }

        tr.table-warning {
            background-color: rgba(255, 193, 7, 0.05) !important;
        }

        .progress {
            background-color: #e9ecef;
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

            // Rafraîchissement
            function refreshTable() {
                let url = '{{ route('dashboard.super-admin.factures.index') }}';
                let params = [];

                const search = $('#searchInput').val().trim();
                if (search) params.push('search=' + encodeURIComponent(search));

                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));

                const mois = $('#moisFilter').val();
                if (mois) params.push('mois=' + encodeURIComponent(mois));

                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee=' + encodeURIComponent(annee));

                if (params.length > 0) window.location.href = url + '?' + params.join('&');
                else window.location.href = url;
            }

            $('#applyFilters').on('click', function() { refreshTable(); });
            $('#refreshPageBtn').on('click', function() { refreshTable(); });

            // MODAL DÉTAILS
            $(document).on('click', '.view-facture', function() {
                const id = $(this).data('id');
                const numero = $(this).data('numero');

                $('#details_numero').text(numero);
                $('#details_content').html('<div class="text-center py-5"><div class="spinner-border text-secondary"></div><p class="mt-2 text-muted">Chargement...</p></div>');

                $.ajax({
                    url: '{{ route('dashboard.super-admin.factures.show', ':id') }}'.replace(':id', id),
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#details_content').html(response.html);
                        } else {
                            $('#details_content').html('<div class="text-center text-danger py-5">Erreur de chargement</div>');
                        }
                    },
                    error: function() {
                        $('#details_content').html('<div class="text-center text-danger py-5">Erreur de chargement</div>');
                    }
                });

                new bootstrap.Modal(document.getElementById('detailsModal')).show();
            });

            // MODAL APERÇU FACTURE
            let currentPreviewId = null;
            $(document).on('click', '.preview-facture', function() {
                const id = $(this).data('id');
                const numero = $(this).data('numero');
                currentPreviewId = id;

                $('#preview_numero').text(numero);
                $('#preview_content').html('<div class="text-center py-5"><div class="spinner-border text-secondary"></div><p class="mt-2 text-muted">Chargement de l\'aperçu...</p></div>');

                $.ajax({
                    url: '{{ route('dashboard.super-admin.factures.preview', ':id') }}'.replace(':id', id),
                    method: 'GET',
                    success: function(response) {
                        if (response.success) {
                            $('#preview_content').html(response.html);
                        } else {
                            $('#preview_content').html('<div class="text-center text-danger py-5">Erreur de chargement de l\'aperçu</div>');
                        }
                    },
                    error: function() {
                        $('#preview_content').html('<div class="text-center text-danger py-5">Erreur de chargement de l\'aperçu</div>');
                    }
                });

                new bootstrap.Modal(document.getElementById('previewModal')).show();
            });

            // Imprimer l'aperçu
            $('#printPreviewBtn').on('click', function() {
                const printContent = $('#preview_content').html();
                const numeroFacture = $('#preview_numero').text();
                
                let styles = '';
                $('#preview_content style').each(function() {
                    styles += $(this).html();
                });
                
                const printWindow = window.open('', '_blank');
                
                printWindow.document.write(`
                    <!DOCTYPE html>
                    <html>
                    <head>
                        <title>Facture ${numeroFacture}</title>
                        <meta charset="UTF-8">
                        <style>
                            * {
                                margin: 0;
                                padding: 0;
                                box-sizing: border-box;
                            }
                            body {
                                margin: 0;
                                padding: 0;
                                background: white;
                                display: flex;
                                justify-content: center;
                                align-items: center;
                                min-height: 100vh;
                            }
                            @page {
                                size: auto;
                                margin: 10mm;
                            }
                            ${styles}
                        </style>
                    </head>
                    <body>
                        ${printContent}
                    </body>
                    </html>
                `);
                
                printWindow.document.close();
                printWindow.focus();
                
                setTimeout(function() {
                    printWindow.print();
                    printWindow.onafterprint = function() {
                        printWindow.close();
                    };
                }, 500);
            });

            // MODAL MARQUER PAYÉE
            let currentFactureId = null;
            $(document).on('click', '.marquer-payee', function() {
                currentFactureId = $(this).data('id');
                $('#payee_facture_numero').text($(this).data('numero'));
                $('#marquerPayeeModal').modal('show');
            });

            $('#marquerPayeeForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                Swal.fire({ title: 'Traitement...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                $.ajax({
                    url: '{{ route('dashboard.super-admin.factures.marquer-payee', ':id') }}'.replace(':id', currentFactureId),
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.close();
                        $('#marquerPayeeModal').modal('hide');
                        $('#marquerPayeeForm')[0].reset();
                        Swal.fire({ icon: 'success', title: 'Succès', text: response.message, timer: 2000, showConfirmButton: false }).then(() => refreshTable());
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Une erreur est survenue' });
                    }
                });
            });

            // MODAL ANNULATION
            $(document).on('click', '.annuler-facture', function() {
                currentFactureId = $(this).data('id');
                $('#annuler_facture_numero').text($(this).data('numero'));
                $('#annulerModal').modal('show');
            });

            $('#annulerForm').on('submit', function(e) {
                e.preventDefault();
                const formData = $(this).serialize();

                Swal.fire({ title: 'Traitement...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                $.ajax({
                    url: '{{ route('dashboard.super-admin.factures.annuler', ':id') }}'.replace(':id', currentFactureId),
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        Swal.close();
                        $('#annulerModal').modal('hide');
                        $('#annulerForm')[0].reset();
                        Swal.fire({ icon: 'success', title: 'Succès', text: response.message, timer: 2000, showConfirmButton: false }).then(() => refreshTable());
                    },
                    error: function(xhr) {
                        Swal.close();
                        Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Une erreur est survenue' });
                    }
                });
            });

            // Marquer impayée
            $(document).on('click', '.marquer-impayee', function() {
                const id = $(this).data('id');
                const numero = $(this).data('numero');

                Swal.fire({
                    title: 'Confirmation',
                    html: `<p>Êtes-vous sûr de vouloir marquer la facture <strong>${numero}</strong> comme impayée ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, marquer comme impayée',
                    confirmButtonColor: '#dc3545'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Traitement...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        $.ajax({
                            url: '{{ route('dashboard.super-admin.factures.marquer-impayee', ':id') }}'.replace(':id', id),
                            method: 'POST',
                            data: { _token: '{{ csrf_token() }}', _method: 'PUT' },
                            success: function(response) {
                                Swal.close();
                                Swal.fire({ icon: 'success', title: 'Succès', text: response.message, timer: 2000, showConfirmButton: false }).then(() => refreshTable());
                            },
                            error: function(xhr) {
                                Swal.close();
                                Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Une erreur est survenue' });
                            }
                        });
                    }
                });
            });

            // Relancer facture
            $(document).on('click', '.relancer-facture', function() {
                const id = $(this).data('id');
                const numero = $(this).data('numero');
                const etablissement = $(this).data('etablissement');

                Swal.fire({
                    title: 'Envoyer une relance',
                    html: `<p>Confirmez-vous l'envoi d'une relance de paiement pour la facture <strong>${numero}</strong> à <strong>${etablissement}</strong> ?</p>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, envoyer',
                    confirmButtonColor: '#ffc107'
                }).then((result) => {
                    if (result.isConfirmed) {
                        Swal.fire({ title: 'Envoi en cours...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                        $.ajax({
                            url: '{{ route('dashboard.super-admin.factures.relancer', ':id') }}'.replace(':id', id),
                            method: 'POST',
                            data: { _token: '{{ csrf_token() }}' },
                            success: function(response) {
                                Swal.close();
                                Swal.fire({ icon: 'success', title: 'Succès', text: response.message, timer: 2000, showConfirmButton: false });
                            },
                            error: function(xhr) {
                                Swal.close();
                                Swal.fire({ icon: 'error', title: 'Erreur', text: xhr.responseJSON?.message || 'Une erreur est survenue' });
                            }
                        });
                    }
                });
            });

            // Export CSV
            $('#exportCsvBtn').on('click', function() {
                let url = '{{ route('dashboard.super-admin.factures.export', 'csv') }}';
                let params = [];

                const search = $('#searchInput').val().trim();
                if (search) params.push('search=' + encodeURIComponent(search));
                const statut = $('#statutFilter').val();
                if (statut) params.push('statut=' + encodeURIComponent(statut));
                const mois = $('#moisFilter').val();
                if (mois) params.push('mois=' + encodeURIComponent(mois));
                const annee = $('#anneeFilter').val();
                if (annee) params.push('annee=' + encodeURIComponent(annee));

                if (params.length > 0) url += '?' + params.join('&');
                window.open(url, '_blank');
            });
        });
    </script>
@endpush