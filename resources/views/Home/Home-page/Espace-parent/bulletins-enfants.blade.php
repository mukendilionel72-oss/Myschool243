@extends('base-parent')

@section('title')
    Bulletins de {{ $eleve->personne->nom_complet ?? 'l\'élève' }} - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Bulletins de {{ $eleve->personne->nom_complet ?? 'l\'élève' }}</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.enfants') }}">Mes enfants</a></li>
                    <li class="breadcrumb-item active">Bulletins</li>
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

            <!-- [ Statistiques des bulletins ] start -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-file-text fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                                    <span class="text-muted">Total bulletins</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-check-circle fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['valides'] }}</h2>
                                    <span class="text-muted">Bulletins validés</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                    <i class="feather-bar-chart-2 fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['moyenne_generale'] }}%</h2>
                                    <span class="text-muted">Moyenne générale</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Statistiques des bulletins ] end -->

            <!-- [ Graphique d'évolution ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution des moyennes
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="bulletinsChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Graphique d'évolution ] end -->

            <!-- [ Tableau des bulletins ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6 col-sm-12 mb-2 mb-md-0">
                                    <h5 class="card-title mb-0">
                                        <i class="feather-list me-2"></i>
                                        Liste des bulletins
                                    </h5>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="position-relative">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchBulletin" class="form-control border-start-0 ps-0" 
                                                   placeholder="Rechercher un bulletin..." autocomplete="off">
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
                                <table class="table table-hover mb-0" id="bulletinsTable">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="col" style="width: 5%">#</th>
                                            <th scope="col" style="width: 15%">Année scolaire</th>
                                            <th scope="col" style="width: 15%">Période</th>
                                            <th scope="col" style="width: 15%">Trimestre</th>
                                            <th scope="col" style="width: 12%">Moyenne</th>
                                            <th scope="col" style="width: 15%">Mention</th>
                                            <th scope="col" style="width: 10%">Rang</th>
                                            <th scope="col" style="width: 8%">Statut</th>
                                            <th scope="col" style="width: 10%" class="text-end">Actions</th>
                                           </tr>
                                    </thead>
                                    <tbody id="bulletinsTableBody">
                                        @forelse($bulletins as $index => $bulletin)
                                            @php
                                                $mentionClass = 'secondary';
                                                $mentionTexte = 'Non défini';
                                                
                                                if($bulletin->mention) {
                                                    $mentionTexte = $bulletin->mention;
                                                    if(str_contains(strtolower($bulletin->mention), 'excell') || str_contains(strtolower($bulletin->mention), 'élite')) {
                                                        $mentionClass = 'success';
                                                    } elseif(str_contains(strtolower($bulletin->mention), 'grande')) {
                                                        $mentionClass = 'primary';
                                                    } elseif(str_contains(strtolower($bulletin->mention), 'distinction')) {
                                                        $mentionClass = 'info';
                                                    } elseif(str_contains(strtolower($bulletin->mention), 'satisfaction')) {
                                                        $mentionClass = 'primary';
                                                    } elseif(str_contains(strtolower($bulletin->mention), 'passable')) {
                                                        $mentionClass = 'warning';
                                                    } else {
                                                        $mentionClass = 'danger';
                                                    }
                                                } else {
                                                    if($bulletin->pourcentage >= 85) {
                                                        $mentionTexte = 'Élite';
                                                        $mentionClass = 'success';
                                                    } elseif($bulletin->pourcentage >= 80) {
                                                        $mentionTexte = 'Très Grande Distinction';
                                                        $mentionClass = 'primary';
                                                    } elseif($bulletin->pourcentage >= 75) {
                                                        $mentionTexte = 'Grande Distinction';
                                                        $mentionClass = 'info';
                                                    } elseif($bulletin->pourcentage >= 70) {
                                                        $mentionTexte = 'Distinction';
                                                        $mentionClass = 'info';
                                                    } elseif($bulletin->pourcentage >= 60) {
                                                        $mentionTexte = 'Satisfaction';
                                                        $mentionClass = 'primary';
                                                    } elseif($bulletin->pourcentage >= 50) {
                                                        $mentionTexte = 'Passable';
                                                        $mentionClass = 'warning';
                                                    } else {
                                                        $mentionTexte = 'Échec';
                                                        $mentionClass = 'danger';
                                                    }
                                                }
                                                
                                                $statutClass = match($bulletin->statut) {
                                                    'brouillon' => 'secondary',
                                                    'edite' => 'info',
                                                    'valide' => 'success',
                                                    'imprime' => 'primary',
                                                    'remis' => 'success',
                                                    'archive' => 'dark',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <tr data-annee="{{ strtolower($bulletin->periode->anneeScolaire->annee ?? '') }}"
                                                data-periode="{{ strtolower($bulletin->periode->periode ?? '') }}"
                                                data-mention="{{ strtolower($mentionTexte) }}">
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ $bulletin->periode->anneeScolaire->annee ?? 'N/A' }}</td>
                                                <td><span class="badge bg-soft-info text-info">{{ $bulletin->periode->periode ?? 'N/A' }}</span></td>
                                                <td>{{ $bulletin->periode->trimestre->nom ?? 'N/A' }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="fw-bold fs-16 me-2">{{ number_format($bulletin->pourcentage, 1) }}%</span>
                                                        <div class="progress" style="width: 60px; height: 6px;">
                                                            <div class="progress-bar bg-{{ $mentionClass }}" 
                                                                 style="width: {{ $bulletin->pourcentage }}%"></div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><span class="badge bg-soft-{{ $mentionClass }} text-{{ $mentionClass }}">{{ $mentionTexte }}</span></td>
                                                <td>
                                                    @if($bulletin->place_classe)
                                                        <span class="fw-semibold">{{ $bulletin->place_classe }}<span class="text-muted">/{{ $stats['effectif_classe'] ?? '?' }}</span></span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td><span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">{{ ucfirst($bulletin->statut) }}</span></td>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" class="avatar-text avatar-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#bulletinDetailsModal"
                                                                onclick="showBulletinDetails({{ $index }})"
                                                                data-bs-toggle="tooltip" title="Voir détails">
                                                            <i class="feather-eye"></i>
                                                        </button>
                                                        <a href="{{ route('dashboard.parent.bulletins.pdf', $bulletin->id) }}" 
                                                           class="avatar-text avatar-sm bg-primary text-white" 
                                                           target="_blank"
                                                           data-bs-toggle="tooltip" title="Télécharger PDF">
                                                            <i class="feather-download"></i>
                                                        </a>
                                                        <button type="button" class="avatar-text avatar-sm bg-info text-white" 
                                                                onclick="imprimerBulletin({{ $bulletin->id }})"
                                                                data-bs-toggle="tooltip" title="Imprimer">
                                                            <i class="feather-printer"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-5">
                                                    <i class="feather-inbox fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucun bulletin disponible pour cet élève</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($bulletins->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="text-muted">
                                        Affichage de {{ $bulletins->firstItem() }} à {{ $bulletins->lastItem() }} sur {{ $bulletins->total() }} bulletins
                                    </div>
                                    <div>
                                        {{ $bulletins->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- [ Tableau des bulletins ] end -->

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

<!-- Modal Détails Bulletin -->
<div class="modal fade" id="bulletinDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">
                    <i class="feather-file-text me-2"></i>
                    Détails du bulletin
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="bulletinDetailsContent">
                <!-- Le contenu sera chargé via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                <button type="button" class="btn btn-primary" id="downloadBulletinFromModal">Télécharger PDF</button>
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
        
        .fs-16 {
            font-size: 16px;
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
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    $(document).ready(function() {
        // Stocker les données des bulletins pour le modal
        const bulletinsData = @json($bulletins->items());
        
        // Graphique d'évolution des moyennes
        @php
            $evolutionData = [];
            $evolutionLabels = [];
            foreach($bulletins as $bulletin) {
                $evolutionData[] = $bulletin->pourcentage;
                $evolutionLabels[] = $bulletin->periode->periode ?? 'N/A';
            }
        @endphp
        
        if ({{ count($evolutionData) }} > 0) {
            var options = {
                series: [{
                    name: 'Moyenne (%)',
                    data: @json($evolutionData)
                }],
                chart: {
                    height: 350,
                    type: 'line',
                    zoom: { enabled: false },
                    toolbar: { show: true }
                },
                dataLabels: { enabled: false },
                stroke: { curve: 'smooth', width: 3 },
                colors: ['#3454d1'],
                grid: { borderColor: '#e7e7e7' },
                markers: { size: 5 },
                xaxis: {
                    categories: @json($evolutionLabels),
                    title: { text: 'Périodes' }
                },
                yaxis: {
                    title: { text: 'Moyenne (%)' },
                    min: 0,
                    max: 100,
                    labels: { formatter: function(val) { return val + '%'; } }
                },
                tooltip: {
                    y: { formatter: function(val) { return val + '%'; } }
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
        
        // Recherche en temps réel
        const searchInput = $('#searchBulletin');
        const clearButton = $('#clearSearch');
        let searchTimeout;
        
        searchInput.on('input', function() {
            if ($(this).val().length > 0) {
                clearButton.show();
            } else {
                clearButton.hide();
                $('#bulletinsTableBody tr').show();
                $('.no-results-message').remove();
            }
        });
        
        clearButton.on('click', function() {
            searchInput.val('').trigger('input').focus();
            $('#bulletinsTableBody tr').show();
            $('.no-results-message').remove();
        });
        
        searchInput.on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
        
        function performSearch() {
            let searchTerm = searchInput.val().toLowerCase().trim();
            let rows = $('#bulletinsTableBody tr');
            let hasResults = false;
            
            if (searchTerm === '') {
                rows.show();
                $('.no-results-message').remove();
                return;
            }
            
            rows.each(function() {
                let annee = $(this).data('annee') || '';
                let periode = $(this).data('periode') || '';
                let mention = $(this).data('mention') || '';
                let text = $(this).text().toLowerCase();
                
                if (annee.includes(searchTerm) || periode.includes(searchTerm) || mention.includes(searchTerm) || text.includes(searchTerm)) {
                    $(this).show();
                    hasResults = true;
                    highlightText($(this), searchTerm);
                } else {
                    $(this).hide();
                }
            });
            
            if (!hasResults && rows.length > 0) {
                if ($('.no-results-message').length === 0) {
                    $('#bulletinsTableBody').append(`
                        <tr class="no-results-message">
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="feather-search fs-40 mb-2 d-block"></i>
                                Aucun bulletin trouvé pour "<strong>${escapeHtml(searchTerm)}</strong>"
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
            
            let cells = row.find('td:nth-child(2), td:nth-child(3), td:nth-child(6)');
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
    
    // Fonction pour afficher les détails du bulletin dans le modal
    function showBulletinDetails(index) {
        const bulletinsData = @json($bulletins->items());
        const bulletin = bulletinsData[index];
        
        if (!bulletin) {
            $('#bulletinDetailsContent').html(`
                <div class="text-center py-4 text-danger">
                    <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                    <p>Bulletin non trouvé</p>
                </div>
            `);
            return;
        }
        
        const pourcentage = bulletin.pourcentage;
        
        let mentionClass = '';
        let mentionText = '';
        
        if (bulletin.mention) {
            mentionText = bulletin.mention;
            if (bulletin.mention.toLowerCase().includes('excell') || bulletin.mention.toLowerCase().includes('élite')) {
                mentionClass = 'success';
            } else if (bulletin.mention.toLowerCase().includes('grande')) {
                mentionClass = 'primary';
            } else if (bulletin.mention.toLowerCase().includes('distinction')) {
                mentionClass = 'info';
            } else if (bulletin.mention.toLowerCase().includes('satisfaction')) {
                mentionClass = 'primary';
            } else if (bulletin.mention.toLowerCase().includes('passable')) {
                mentionClass = 'warning';
            } else {
                mentionClass = 'danger';
            }
        } else {
            if (pourcentage >= 85) {
                mentionText = 'Élite';
                mentionClass = 'success';
            } else if (pourcentage >= 80) {
                mentionText = 'Très Grande Distinction';
                mentionClass = 'primary';
            } else if (pourcentage >= 75) {
                mentionText = 'Grande Distinction';
                mentionClass = 'info';
            } else if (pourcentage >= 70) {
                mentionText = 'Distinction';
                mentionClass = 'info';
            } else if (pourcentage >= 60) {
                mentionText = 'Satisfaction';
                mentionClass = 'primary';
            } else if (pourcentage >= 50) {
                mentionText = 'Passable';
                mentionClass = 'warning';
            } else {
                mentionText = 'Échec';
                mentionClass = 'danger';
            }
        }
        
        const date = new Date(bulletin.date_edition);
        const dateFormatted = date.toLocaleDateString('fr-FR');
        
        const html = `
            <div class="row">
                <div class="col-md-6">
                    <div class="detail-card">
                        <div class="detail-label">Année scolaire</div>
                        <div class="detail-value">${bulletin.periode.annee_scolaire.annee || 'N/A'}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <div class="detail-label">Période</div>
                        <div class="detail-value">${bulletin.periode.periode || 'N/A'}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <div class="detail-label">Trimestre</div>
                        <div class="detail-value">${bulletin.periode.trimestre.nom || 'N/A'}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <div class="detail-label">Numéro bulletin</div>
                        <div class="detail-value">${bulletin.numero_bulletin || 'N/A'}</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <div class="detail-label">Moyenne</div>
                        <div class="detail-value">${pourcentage}%</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="detail-card">
                        <div class="detail-label">Rang en classe</div>
                        <div class="detail-value">${bulletin.place_classe || 'Non classé'}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Mention</div>
                        <div class="detail-value">
                            <span class="badge bg-soft-${mentionClass} text-${mentionClass}">${mentionText}</span>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Décision</div>
                        <div class="detail-value">
                            <span class="badge bg-soft-${bulletin.decision === 'admis' ? 'success' : (bulletin.decision === 'ajourne' ? 'warning' : 'danger')}">
                                ${bulletin.decision === 'admis' ? 'Admis' : (bulletin.decision === 'ajourne' ? 'Ajourné' : 'Redouble')}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Date d'édition</div>
                        <div class="detail-value">${dateFormatted}</div>
                    </div>
                </div>
                ${bulletin.appreciation_generale ? `
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Appréciation générale</div>
                        <div class="detail-value">${bulletin.appreciation_generale}</div>
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        $('#bulletinDetailsContent').html(html);
        $('#downloadBulletinFromModal').off('click').on('click', function() {
            window.open('/dashboard/parent/bulletins/pdf/' + bulletin.id, '_blank');
        });
    }
    
    function imprimerBulletin(bulletinId) {
        Swal.fire({
            title: 'Préparation de l\'impression',
            text: 'Génération du document en cours...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
        
        setTimeout(function() {
            window.open('/dashboard/parent/bulletins/pdf/' + bulletinId + '?print=1', '_blank');
            Swal.close();
        }, 500);
    }
</script>
@endpush