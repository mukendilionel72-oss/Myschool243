@extends('base-parent')

@section('title')
    Paiements de {{ $eleve->personne->nom_complet ?? 'l\'élève' }} - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Paiements de {{ $eleve->personne->nom_complet ?? 'l\'élève' }}</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.enfants') }}">Mes enfants</a></li>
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

            <!-- [ Informations de l'élève ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                @php
                                    $photoUrl = null;
                                    if ($eleve->personne && $eleve->personne->photo_url && Storage::disk('public')->exists($eleve->personne->photo_url)) {
                                        $photoUrl = Storage::url($eleve->personne->photo_url);
                                    }
                                    
                                    // Construction du nom complet de la classe
                                    $classeComplet = $eleve->classe_actuelle->nom ?? 'N/A';
                                    
                                    if ($eleve->classe_actuelle && $eleve->classe_actuelle->section) {
                                        $classeComplet .= ' ' . $eleve->classe_actuelle->section->nom_section;
                                    }
                                    
                                    if ($eleve->classe_actuelle && $eleve->classe_actuelle->section_lettre) {
                                        $classeComplet .= ' ' . $eleve->classe_actuelle->section_lettre;
                                    }
                                    
                                    if ($eleve->classe_actuelle && $eleve->classe_actuelle->option) {
                                        $classeComplet .= ' (' . $eleve->classe_actuelle->option->nom_option . ')';
                                    }
                                @endphp
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="Photo" 
                                         class="rounded-circle me-3" 
                                         style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #3454d1;">
                                @else
                                    <div class="avatar-text avatar-lg bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px; font-size: 24px; font-weight: bold;">
                                        {{ strtoupper(substr($eleve->personne->nom_complet ?? 'E', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="mb-1">{{ $eleve->personne->nom_complet ?? 'Élève' }}</h4>
                                    <div class="d-flex flex-wrap gap-3">
                                        <span class="badge bg-soft-info text-info">
                                            <i class="feather-book me-1"></i> {{ $classeComplet }}
                                        </span>
                                        <span class="badge bg-soft-primary text-primary">
                                            <i class="feather-hash me-1"></i> Matricule: {{ $eleve->matricule ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Informations de l'élève ] end -->

            <!-- [ Statistiques des paiements ] start -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-dollar-sign fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['total_paye'] }} FC</h2>
                                    <span class="text-muted">Total payé</span>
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
                                    <h2 class="fw-bold mb-0">{{ $stats['reste_a_payer'] }} FC</h2>
                                    <span class="text-muted">Reste à payer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-check-circle fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['complets'] }}</h2>
                                    <span class="text-muted">Paiements complets</span>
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
                                    <h2 class="fw-bold mb-0">{{ $stats['en_retard'] }}</h2>
                                    <span class="text-muted">En retard</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Statistiques des paiements ] end -->

            <!-- [ Graphique d'évolution ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution des paiements
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="paiementsChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Graphique d'évolution ] end -->

            <!-- [ Tableau des paiements ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6 col-sm-12 mb-2 mb-md-0">
                                    <h5 class="card-title mb-0">
                                        <i class="feather-list me-2"></i>
                                        Historique des paiements
                                    </h5>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="position-relative">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchPaiement" class="form-control border-start-0 ps-0" 
                                                   placeholder="Rechercher un paiement..." autocomplete="off">
                                            <button class="btn btn-link position-absolute end-0 top-0 h-100 text-muted" 
                                                    type="button" id="clearSearch" style="display: none;">
                                                <i class="feather-x"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body custom-card-action p-0">
                            <div class="table-responsive">
                                <table class="table table-hover mb-0" id="paiementsTable">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="col" style="width: 5%">#</th>
                                            <th scope="col" style="width: 15%">Date</th>
                                            <th scope="col" style="width: 20%">Motif</th>
                                            <th scope="col" style="width: 15%">Montant</th>
                                            <th scope="col" style="width: 10%">Devise</th>
                                            <th scope="col" style="width: 10%">Mode</th>
                                            <th scope="col" style="width: 10%">Statut</th>
                                            <th scope="col" style="width: 10%">Reste à payer</th>
                                            <th scope="col" style="width: 5%" class="text-end">Actions</th>
                                           </tr>
                                    </thead>
                                    <tbody id="paiementsTableBody">
                                        @forelse($paiements as $index => $paiement)
                                            @php
                                                $statutClass = match($paiement->statut) {
                                                    'complet' => 'success',
                                                    'partiel' => 'warning',
                                                    'en_retard' => 'danger',
                                                    'annule' => 'secondary',
                                                    'en_attente' => 'info',
                                                    default => 'secondary'
                                                };
                                                $statutLibelle = match($paiement->statut) {
                                                    'complet' => 'Complet',
                                                    'partiel' => 'Partiel',
                                                    'en_retard' => 'En retard',
                                                    'annule' => 'Annulé',
                                                    'en_attente' => 'En attente',
                                                    default => ucfirst($paiement->statut)
                                                };
                                                
                                                $modeClass = match($paiement->mode_paiement) {
                                                    'cash' => 'success',
                                                    'mobile_money' => 'info',
                                                    'virement' => 'primary',
                                                    'cheque' => 'warning',
                                                    default => 'secondary'
                                                };
                                                $modeLibelle = match($paiement->mode_paiement) {
                                                    'cash' => 'Espèces',
                                                    'mobile_money' => 'Mobile Money',
                                                    'virement' => 'Virement',
                                                    'cheque' => 'Chèque',
                                                    default => ucfirst($paiement->mode_paiement)
                                                };
                                            @endphp
                                            <tr data-date="{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y') }}"
                                                data-motif="{{ strtolower($paiement->motif ?? '') }}"
                                                data-statut="{{ strtolower($statutLibelle) }}">
                                                <td class="text-center">{{ $index + 1 }} </td>
                                                <td><span class="fw-semibold">{{ \Carbon\Carbon::parse($paiement->date_paiement)->format('d/m/Y H:i') }}</span></td>
                                                <td>{{ $paiement->motif ?? ($paiement->frais->designation ?? 'Paiement') }}</td>
                                                <td>
                                                    <span class="fw-bold">{{ number_format($paiement->montant_paye, 0, ',', ' ') }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-secondary text-secondary">
                                                        {{ $paiement->devise->code ?? 'FC' }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-{{ $modeClass }} text-{{ $modeClass }}">
                                                        {{ $modeLibelle }}
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">
                                                        {{ $statutLibelle }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($paiement->reste_a_payer > 0)
                                                        <span class="text-danger fw-semibold">{{ number_format($paiement->reste_a_payer, 0, ',', ' ') }}</span>
                                                    @else
                                                        <span class="text-success">0</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" class="avatar-text avatar-sm" 
                                                                onclick="previewRecu({{ $paiement->id }})"
                                                                data-bs-toggle="tooltip" title="Prévisualiser le reçu">
                                                            <i class="feather-eye"></i>
                                                        </button>
                                                        @if($paiement->numero_transaction)
                                                            <button type="button" class="avatar-text avatar-sm bg-info text-white" 
                                                                    onclick="copierTransaction('{{ $paiement->numero_transaction }}')"
                                                                    data-bs-toggle="tooltip" title="Copier numéro transaction">
                                                                <i class="feather-copy"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-5">
                                                    <i class="feather-inbox fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucun paiement enregistré pour cet élève</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($paiements->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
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
            </div>
            <!-- [ Tableau des paiements ] end -->

            <!-- [ Bouton retour ] start -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="text-end">
                        <a href="{{ route('dashboard.parent.enfants') }}" class="btn btn-secondary">
                            <i class="feather-arrow-left me-1"></i> Retour à la liste des enfants
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ Bouton retour ] end -->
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

<!-- Modal Prévisualisation Reçu -->
<div class="modal fade" id="previewRecuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">
                    <i class="feather-file-text me-2"></i>
                    Prévisualisation du reçu
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" id="previewRecuContent">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement du reçu...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="printRecuBtn">
                    <i class="feather-printer me-2"></i> Imprimer
                </button>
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
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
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
        .bg-soft-secondary { background-color: rgba(108, 117, 125, 0.1); color: #6c757d; }
        
        .text-success { color: #28a745 !important; }
        .text-danger { color: #dc3545 !important; }
        .text-warning { color: #ffc107 !important; }
        .text-primary { color: #3454d1 !important; }
        
        [data-bs-toggle="tooltip"] {
            cursor: pointer;
        }
        
        .highlight {
            background-color: #fff3cd;
            padding: 2px 4px;
            border-radius: 3px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
            
            .table {
                min-width: 800px;
            }
        }
        
        .detail-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 15px;
            border-left: 4px solid #3454d1;
        }
        
        .detail-label {
            font-size: 12px;
            color: #6c757d;
            margin-bottom: 5px;
        }
        
        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: #1a2a3a;
        }
        
        /* Styles d'impression */
        @media print {
            .modal-header, .modal-footer, .btn, .page-header, .breadcrumb, .nxl-header, .nxl-navigation, .footer, .theme-customizer {
                display: none !important;
            }
            
            .modal {
                position: static !important;
                display: block !important;
                transform: none !important;
            }
            
            .modal-dialog {
                max-width: 100% !important;
                margin: 0 !important;
            }
            
            .modal-content {
                border: none !important;
                box-shadow: none !important;
            }
            
            .modal-body {
                padding: 0 !important;
            }
        }
    </style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    let currentPaiementId = null;
    
    $(document).ready(function() {
        // Graphique d'évolution des paiements
        @php
            $evolutionData = [];
            $evolutionLabels = [];
            $paiementsParMois = [];
            foreach($paiements as $paiement) {
                $mois = \Carbon\Carbon::parse($paiement->date_paiement)->format('M Y');
                if (!isset($paiementsParMois[$mois])) {
                    $paiementsParMois[$mois] = 0;
                }
                $paiementsParMois[$mois] += $paiement->montant_paye;
            }
            $evolutionLabels = array_keys($paiementsParMois);
            $evolutionData = array_values($paiementsParMois);
        @endphp
        
        if ({{ count($evolutionData) }} > 0) {
            var options = {
                series: [{
                    name: 'Montant payé (FC)',
                    data: @json($evolutionData)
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
                colors: ['#28a745'],
                grid: { borderColor: '#e7e7e7' },
                xaxis: {
                    categories: @json($evolutionLabels),
                    title: { text: 'Mois' }
                },
                yaxis: {
                    title: { text: "Montant (FC)" },
                    labels: { 
                        formatter: function(val) { 
                            return val.toLocaleString() + ' FC'; 
                        } 
                    }
                },
                tooltip: {
                    y: { 
                        formatter: function(val) { 
                            return val.toLocaleString() + ' FC'; 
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
        
        // Recherche en temps réel
        const searchInput = $('#searchPaiement');
        const clearButton = $('#clearSearch');
        let searchTimeout;
        
        searchInput.on('input', function() {
            if ($(this).val().length > 0) {
                clearButton.show();
            } else {
                clearButton.hide();
                $('#paiementsTableBody tr').show();
                $('.no-results-message').remove();
            }
        });
        
        clearButton.on('click', function() {
            searchInput.val('').trigger('input').focus();
            $('#paiementsTableBody tr').show();
            $('.no-results-message').remove();
        });
        
        searchInput.on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
        
        function performSearch() {
            let searchTerm = searchInput.val().toLowerCase().trim();
            let rows = $('#paiementsTableBody tr');
            let hasResults = false;
            
            if (searchTerm === '') {
                rows.show();
                $('.no-results-message').remove();
                return;
            }
            
            rows.each(function() {
                let date = $(this).data('date') || '';
                let motif = $(this).data('motif') || '';
                let statut = $(this).data('statut') || '';
                let text = $(this).text().toLowerCase();
                
                if (date.includes(searchTerm) || motif.includes(searchTerm) || statut.includes(searchTerm) || text.includes(searchTerm)) {
                    $(this).show();
                    hasResults = true;
                    highlightText($(this), searchTerm);
                } else {
                    $(this).hide();
                }
            });
            
            if (!hasResults && rows.length > 0) {
                if ($('.no-results-message').length === 0) {
                    $('#paiementsTableBody').append(`
                        <tr class="no-results-message">
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="feather-search fs-40 mb-2 d-block"></i>
                                Aucun paiement trouvé pour "<strong>${escapeHtml(searchTerm)}</strong>"
                            </td>
                        </tr>
                    `);
                }
            } else {
                $('.no-results-message').remove();
            }
        }
        
        function highlightText(row, searchTerm) {
            row.find('.highlight').contents().unwrap();
            
            let cells = row.find('td:nth-child(2), td:nth-child(3), td:nth-child(7)');
            cells.each(function() {
                let originalText = $(this).text();
                let regex = new RegExp(`(${escapeRegex(searchTerm)})`, 'gi');
                let newText = originalText.replace(regex, '<span class="highlight">$1</span>');
                if (newText !== originalText) {
                    $(this).html(newText);
                }
            });
        }
        
        function escapeRegex(string) {
            return string.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        }
        
        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, function(m) { return map[m]; });
        }
        
        // Tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
    
    // Fonction pour prévisualiser le reçu
    function previewRecu(paiementId) {
        currentPaiementId = paiementId;
        $('#previewRecuModal').modal('show');
        $('#previewRecuContent').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
                <p class="mt-2 text-muted">Chargement du reçu...</p>
            </div>
        `);
        
        $.ajax({
            url: '/dashboard/parent/paiements/' + paiementId + '/preview',
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#previewRecuContent').html(response.html);
                } else {
                    $('#previewRecuContent').html(`
                        <div class="text-center py-5 text-danger">
                            <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                            <p>Erreur lors du chargement du reçu</p>
                        </div>
                    `);
                }
            },
            error: function() {
                $('#previewRecuContent').html(`
                    <div class="text-center py-5 text-danger">
                        <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                        <p>Erreur de connexion</p>
                    </div>
                `);
            }
        });
    }
    
    // Imprimer le reçu
    $('#printRecuBtn').on('click', function() {
        const printContent = $('#previewRecuContent').html();
        const printWindow = window.open('', '_blank');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Reçu de paiement</title>
                <style>
                    * {
                        margin: 0;
                        padding: 0;
                        box-sizing: border-box;
                    }
                    body {
                        font-family: Arial, sans-serif;
                        padding: 20px;
                    }
                    @media print {
                        body {
                            padding: 0;
                        }
                    }
                </style>
            </head>
            <body>
                ${printContent}
                <script>
                    window.onload = function() {
                        window.print();
                        setTimeout(function() {
                            window.close();
                        }, 500);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    });
    
    function copierTransaction(numero) {
        navigator.clipboard.writeText(numero).then(() => {
            Swal.fire({
                icon: 'success',
                title: 'Copié !',
                text: 'Le numéro de transaction a été copié',
                timer: 1500,
                showConfirmButton: false
            });
        }).catch(() => {
            Swal.fire({
                icon: 'error',
                title: 'Erreur',
                text: 'Impossible de copier le numéro',
                timer: 1500
            });
        });
    }
</script>
@endpush