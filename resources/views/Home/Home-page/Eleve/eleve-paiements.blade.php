@extends('base-eleve')

@section('title')
    Mes paiements - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Mes paiements</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Mes paiements</li>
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
                <!-- [ Statistiques des paiements ] start -->
                <div class="col-xxl-4 col-md-4 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-dollar-sign fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ number_format($totalPaye, 0, ',', ' ') }}</h2>
                                    <span class="text-muted">Total payé</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-4 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-check-circle fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $paiements->where('statut', 'complet')->count() }}</h2>
                                    <span class="text-muted">Paiements complets</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-4 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                    <i class="feather-clock fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $paiements->where('statut', 'en_retard')->count() }}</h2>
                                    <span class="text-muted">En retard</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques des paiements ] end -->

                @if (session('success'))
                    <div class="col-12 mb-4">
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @if (session('error'))
                    <div class="col-12 mb-4">
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <form method="GET" action="{{ route('dashboard.eleve.paiements') }}" id="filterForm">
                                <div class="row g-4">
                                    <!-- Recherche -->
                                    <div class="col-lg-3">
                                        <label class="form-label fw-semibold">Rechercher</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" name="search" class="form-control border-start-0 ps-0"
                                                placeholder="Frais, transaction..."
                                                value="{{ request('search') ?? '' }}">
                                        </div>
                                    </div>

                                    <!-- Filtre par statut -->
                                    <div class="col-lg-2">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select name="statut" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="complet" {{ request('statut') == 'complet' ? 'selected' : '' }}>Complet</option>
                                            <option value="partiel" {{ request('statut') == 'partiel' ? 'selected' : '' }}>Partiel</option>
                                            <option value="en_retard" {{ request('statut') == 'en_retard' ? 'selected' : '' }}>En retard</option>
                                            <option value="annule" {{ request('statut') == 'annule' ? 'selected' : '' }}>Annulé</option>
                                        </select>
                                    </div>

                                    <!-- Filtre par année -->
                                    <div class="col-lg-2">
                                        <label class="form-label fw-semibold">Année</label>
                                        <select name="annee" class="form-select">
                                            <option value="">Toutes</option>
                                            <option value="2024" {{ request('annee') == '2024' ? 'selected' : '' }}>2024</option>
                                            <option value="2025" {{ request('annee') == '2025' ? 'selected' : '' }}>2025</option>
                                            <option value="2026" {{ request('annee') == '2026' ? 'selected' : '' }}>2026</option>
                                        </select>
                                    </div>

                                    <!-- Filtre par mois -->
                                    <div class="col-lg-3">
                                        <label class="form-label fw-semibold">Mois</label>
                                        <select name="mois" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="01" {{ request('mois') == '01' ? 'selected' : '' }}>Janvier</option>
                                            <option value="02" {{ request('mois') == '02' ? 'selected' : '' }}>Février</option>
                                            <option value="03" {{ request('mois') == '03' ? 'selected' : '' }}>Mars</option>
                                            <option value="04" {{ request('mois') == '04' ? 'selected' : '' }}>Avril</option>
                                            <option value="05" {{ request('mois') == '05' ? 'selected' : '' }}>Mai</option>
                                            <option value="06" {{ request('mois') == '06' ? 'selected' : '' }}>Juin</option>
                                            <option value="07" {{ request('mois') == '07' ? 'selected' : '' }}>Juillet</option>
                                            <option value="08" {{ request('mois') == '08' ? 'selected' : '' }}>Août</option>
                                            <option value="09" {{ request('mois') == '09' ? 'selected' : '' }}>Septembre</option>
                                            <option value="10" {{ request('mois') == '10' ? 'selected' : '' }}>Octobre</option>
                                            <option value="11" {{ request('mois') == '11' ? 'selected' : '' }}>Novembre</option>
                                            <option value="12" {{ request('mois') == '12' ? 'selected' : '' }}>Décembre</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="feather-filter me-2"></i>Filtrer
                                        </button>
                                    </div>
                                </div>
                            </form>

                            <!-- Filtres actifs -->
                            @if(request('search') || request('statut') || request('annee') || request('mois'))
                                <div class="mt-3 pt-3 border-top">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="fw-semibold me-2">Filtres actifs:</span>
                                        @if(request('search'))
                                            <span class="badge bg-soft-primary text-primary p-2">
                                                <i class="feather-search me-1"></i>
                                                Recherche: "{{ request('search') }}"
                                                <a href="{{ route('dashboard.eleve.paiements', array_merge(request()->except(['search', 'page']))) }}"
                                                    class="ms-2 text-primary">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('statut'))
                                            <span class="badge bg-soft-info text-info p-2">
                                                <i class="feather-tag me-1"></i>
                                                {{ ucfirst(str_replace('_', ' ', request('statut'))) }}
                                                <a href="{{ route('dashboard.eleve.paiements', array_merge(request()->except(['statut', 'page']))) }}"
                                                    class="ms-2 text-info">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('annee'))
                                            <span class="badge bg-soft-success text-success p-2">
                                                <i class="feather-calendar me-1"></i>
                                                Année: {{ request('annee') }}
                                                <a href="{{ route('dashboard.eleve.paiements', array_merge(request()->except(['annee', 'page']))) }}"
                                                    class="ms-2 text-success">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('mois'))
                                            <span class="badge bg-soft-warning text-warning p-2">
                                                <i class="feather-calendar me-1"></i>
                                                Mois: {{ request('mois') }}
                                                <a href="{{ route('dashboard.eleve.paiements', array_merge(request()->except(['mois', 'page']))) }}"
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


                <!-- [ Tableau des paiements ] start -->
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-dollar-sign me-2"></i>
                                Historique des paiements
                            </h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Exporter">
                                        <a href="{{ route('dashboard.eleve.paiements.export') }}" class="avatar-text avatar-xs bg-primary">
                                            <i class="feather-download"></i>
                                        </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Imprimer">
                                        <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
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
                                        <a href="{{ route('dashboard.eleve.paiements') }}" class="dropdown-item">
                                            <i class="feather-refresh-cw me-2"></i>Actualiser
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a href="{{ route('dashboard.eleve.paiements.export') }}" class="dropdown-item">
                                            <i class="feather-download me-2"></i>Exporter CSV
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
                                            <th scope="col">Date</th>
                                            <th scope="col">Frais</th>
                                            <th scope="col">Montant</th>
                                            <th scope="col">Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($paiements as $paiement)
                                            @php
                                                $statutColor = match($paiement->statut) {
                                                    'complet' => 'success',
                                                    'partiel' => 'warning',
                                                    'en_retard' => 'danger',
                                                    'annule' => 'secondary',
                                                    default => 'secondary'
                                                };
                                                
                                                $statutIcon = match($paiement->statut) {
                                                    'complet' => 'feather-check-circle',
                                                    'partiel' => 'feather-clock',
                                                    'en_retard' => 'feather-alert-circle',
                                                    'annule' => 'feather-x-circle',
                                                    default => 'feather-info'
                                                };
                                                
                                                $statutLibelle = match($paiement->statut) {
                                                    'complet' => 'Complet',
                                                    'partiel' => 'Partiel',
                                                    'en_retard' => 'En retard',
                                                    'annule' => 'Annulé',
                                                    default => ucfirst($paiement->statut)
                                                };
                                            @endphp
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}</span>
                                                    <br>
                                                    <small class="text-muted">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('H:i') }}</small>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold">{{ $paiement->frais->designation ?? 'Frais scolaire' }}</span>
                                                    @if($paiement->frais && $paiement->frais->type)
                                                        <br>
                                                        <small class="text-muted">{{ ucfirst($paiement->frais->type) }}</small>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="fw-bold fs-6">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</span>
                                                    <span class="text-muted">{{ $paiement->devise->code ?? 'FC' }}</span>
                                                </td>
                                              
                                              
                                                <td>
                                                    <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                        <i class="{{ $statutIcon }} me-1"></i>
                                                        {{ $statutLibelle }}
                                                    </span>
                                                </td>
                                            
                                              
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="feather-dollar-sign fs-40 mb-3 d-block"></i>
                                                        <p class="mb-2 fw-semibold">Aucun paiement enregistré</p>
                                                        <p class="fs-13 mb-3">Vous n'avez aucun paiement pour le moment.</p>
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

<!-- Modal détails du paiement -->
<div class="modal fade" id="paiementDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails du paiement</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="paiementDetailsContent">
                <div class="text-center py-3">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="downloadReceipt">
                    <i class="feather-download me-2"></i>Télécharger le reçu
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
    </style>
@endpush

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();

            // ============ GRAPHIQUE DES PAIEMENTS ============
            var paiementsData = @json($paiementsParMois ?? []);
            var moisLabels = @json($moisPaiements ?? []);

            if (paiementsData && paiementsData.length > 0 && paiementsData.some(v => v > 0)) {
                var options = {
                    series: [{
                        name: 'Montant payé',
                        data: paiementsData
                    }],
                    chart: {
                        height: 350,
                        type: 'bar',
                        zoom: { enabled: false },
                        toolbar: { show: true }
                    },
                    plotOptions: {
                        bar: {
                            borderRadius: 4,
                            columnWidth: '60%',
                        }
                    },
                    dataLabels: { enabled: false },
                    colors: ['#10b981'],
                    grid: { borderColor: '#e7e7e7' },
                    xaxis: {
                        categories: moisLabels,
                        title: { text: 'Mois' }
                    },
                    yaxis: {
                        title: { text: "Montant (FC)" },
                        min: 0,
                        labels: { 
                            formatter: function(val) { 
                                return new Intl.NumberFormat('fr-CD').format(val) + ' FC'; 
                            } 
                        }
                    },
                    tooltip: {
                        y: { 
                            formatter: function(val) { 
                                return new Intl.NumberFormat('fr-CD').format(val) + ' FC'; 
                            } 
                        }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#paiementsChart"), options);
                chart.render();
            } else {
                $('#paiementsChart').html(`
                    <div class="text-center py-5">
                        <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">Aucune donnée disponible pour le graphique</p>
                    </div>
                `);
            }

            // ============ FONCTIONS ============
            window.showPaiementDetails = function(paiementId) {
                $('#paiementDetailsContent').html(`
                    <div class="text-center py-3">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                `);
                $('#paiementDetailsModal').modal('show');
                
                // Simulation - à remplacer par un appel AJAX réel
                setTimeout(function() {
                    $('#paiementDetailsContent').html(`
                        <div class="text-center text-muted py-3">
                            <i class="feather-info fs-40 mb-3 d-block"></i>
                            <p>Détails du paiement à développer</p>
                        </div>
                    `);
                    
                    $('#downloadReceipt').off('click').on('click', function() {
                        window.location.href = '/dashboard/eleve/paiements/reçu/' + paiementId;
                    });
                }, 500);
            };
            
            // Auto-submit des filtres
            $('#filterForm select').on('change', function() {
                $('#filterForm').submit();
            });
        });
    </script>
@endpush