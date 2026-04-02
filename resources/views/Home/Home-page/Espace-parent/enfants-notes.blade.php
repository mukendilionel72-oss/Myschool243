@extends('base-parent')

@section('title')
    Notes de {{ $eleve->personne->nom_complet ?? 'l\'élève' }} - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Notes de {{ $eleve->personne->nom_complet ?? 'l\'élève' }}</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.enfants') }}">Mes enfants</a></li>
                    <li class="breadcrumb-item active">Notes</li>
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
                        
                        // Construction du nom complet de la classe (classe + section + option)
                        $classeComplet = $eleve->classe_actuelle->nom ?? 'N/A';
                        
                        // Ajouter la section (de la table sections)
                        if ($eleve->classe_actuelle && $eleve->classe_actuelle->section) {
                            $classeComplet .= ' ' . $eleve->classe_actuelle->section->nom_section;
                        }
                        
                        // Ajouter la lettre de section (A, B, C, etc.) si présente
                        if ($eleve->classe_actuelle && $eleve->classe_actuelle->section_lettre) {
                            $classeComplet .= ' ' . $eleve->classe_actuelle->section_lettre;
                        }
                        
                        // Ajouter l'option si elle existe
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

            <!-- [ Statistiques des notes ] start -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-bar-chart-2 fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['moyenne_generale'] }}/20</h2>
                                    <span class="text-muted">Moyenne générale</span>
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
                                    <i class="feather-file-text fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['total_notes'] }}</h2>
                                    <span class="text-muted">Total notes</span>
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
                                    <i class="feather-layers fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['par_matiere']->count() }}</h2>
                                    <span class="text-muted">Matières évaluées</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Statistiques des notes ] end -->

            <!-- [ Graphique d'évolution ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution des notes
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="notesChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Graphique d'évolution ] end -->

            <!-- [ Tableau des notes ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6 col-sm-12 mb-2 mb-md-0">
                                    <h5 class="card-title mb-0">
                                        <i class="feather-list me-2"></i>
                                        Liste des notes
                                    </h5>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="position-relative">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchNote" class="form-control border-start-0 ps-0" 
                                                   placeholder="Rechercher une note..." autocomplete="off">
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
                                <table class="table table-hover mb-0" id="notesTable">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="col" style="width: 5%">#</th>
                                            <th scope="col" style="width: 20%">Matière</th>
                                            <th scope="col" style="width: 20%">Évaluation</th>
                                            <th scope="col" style="width: 15%">Note</th>
                                            <th scope="col" style="width: 15%">Date</th>
                                            <th scope="col" style="width: 15%">Type</th>
                                            <th scope="col" style="width: 10%" class="text-end">Actions</th>
                                          </tr>
                                    </thead>
                                    <tbody id="notesTableBody">
                                        @forelse($notes as $index => $note)
                                            @php
                                                $noteValue = $note->cote_obtenue;
                                                $noteMax = $note->evaluation->note_max;
                                                $pourcentage = round(($noteValue / $noteMax) * 100, 1);
                                                $noteClass = $noteValue >= ($noteMax * 0.6) ? 'text-success' : ($noteValue >= ($noteMax * 0.4) ? 'text-warning' : 'text-danger');
                                                $noteBg = $noteValue >= ($noteMax * 0.6) ? 'bg-soft-success' : ($noteValue >= ($noteMax * 0.4) ? 'bg-soft-warning' : 'bg-soft-danger');
                                            @endphp
                                            <tr data-matiere="{{ strtolower($note->evaluation->matiere->nom ?? '') }}"
                                                data-type="{{ strtolower($note->evaluation->type_evaluation->nom ?? '') }}">
                                                <td>{{ $index + 1 }}</td>
                                                <td>
                                                    <span class="fw-semibold">{{ $note->evaluation->matiere->nom ?? 'N/A' }}</span>
                                                    @if($note->evaluation->matiere->coefficient)
                                                        <br>
                                                        <small class="text-muted">Coeff: {{ $note->evaluation->matiere->coefficient }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ $note->evaluation->titre ?? 'Évaluation' }}</td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="fw-bold {{ $noteClass }} fs-16 me-2">{{ $noteValue }}/{{ $noteMax }}</span>
                                                        <span class="badge {{ $noteBg }}">{{ $pourcentage }}%</span>
                                                    </div>
                                                    @if($note->mention)
                                                        <small class="text-muted d-block">{{ $note->mention }}</small>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y') }}</td>
                                                <td>
                                                    <span class="badge bg-soft-info text-info">
                                                        {{ $note->evaluation->type_evaluation->nom ?? 'N/A' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <button type="button" class="avatar-text avatar-sm" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#noteDetailsModal"
                                                            onclick="showNoteDetails({{ $index }})"
                                                            data-bs-toggle="tooltip" title="Voir détails">
                                                        <i class="feather-eye"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <i class="feather-inbox fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucune note enregistrée pour cet élève</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($notes->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="text-muted">
                                        Affichage de {{ $notes->firstItem() }} à {{ $notes->lastItem() }} sur {{ $notes->total() }} notes
                                    </div>
                                    <div>
                                        {{ $notes->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- [ Tableau des notes ] end -->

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

<!-- Modal Détails Note -->
<div class="modal fade" id="noteDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">
                    <i class="feather-file-text me-2"></i>
                    Détails de la note
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="noteDetailsContent">
                <!-- Le contenu sera chargé via JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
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
                min-width: 700px;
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
    </style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    $(document).ready(function() {
        // Stocker les données des notes pour le modal
        const notesData = @json($notes->items());
        
        // Graphique d'évolution des notes
        @php
            $evolutionData = [];
            $evolutionLabels = [];
            foreach($notes as $note) {
                $date = \Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m');
                $noteValue = $note->cote_obtenue;
                $noteMax = $note->evaluation->note_max;
                $noteSur20 = round(($noteValue / $noteMax) * 20, 1);
                
                $evolutionData[] = $noteSur20;
                $evolutionLabels[] = $date . ' - ' . ($note->evaluation->matiere->nom ?? '');
            }
        @endphp
        
        if ({{ count($evolutionData) }} > 0) {
            var options = {
                series: [{
                    name: 'Note (/20)',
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
                    title: { text: 'Date - Matière' },
                    labels: { rotate: -45, style: { fontSize: '11px' } }
                },
                yaxis: {
                    title: { text: 'Note (/20)' },
                    min: 0,
                    max: 20,
                    labels: { formatter: function(val) { return val + '/20'; } }
                },
                tooltip: {
                    y: { formatter: function(val) { return val + '/20'; } }
                }
            };
            
            var chart = new ApexCharts(document.querySelector("#notesChart"), options);
            chart.render();
        } else {
            $('#notesChart').html(`
                <div class="text-center py-5">
                    <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">Aucune donnée disponible pour le graphique</p>
                </div>
            `);
        }
        
        // Recherche en temps réel
        const searchInput = $('#searchNote');
        const clearButton = $('#clearSearch');
        let searchTimeout;
        
        searchInput.on('input', function() {
            if ($(this).val().length > 0) {
                clearButton.show();
            } else {
                clearButton.hide();
                $('#notesTableBody tr').show();
                $('.no-results-message').remove();
            }
        });
        
        clearButton.on('click', function() {
            searchInput.val('').trigger('input').focus();
            $('#notesTableBody tr').show();
            $('.no-results-message').remove();
        });
        
        searchInput.on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
        
        function performSearch() {
            let searchTerm = searchInput.val().toLowerCase().trim();
            let rows = $('#notesTableBody tr');
            let hasResults = false;
            
            if (searchTerm === '') {
                rows.show();
                $('.no-results-message').remove();
                return;
            }
            
            rows.each(function() {
                let matiere = $(this).data('matiere') || '';
                let type = $(this).data('type') || '';
                let text = $(this).text().toLowerCase();
                
                if (matiere.includes(searchTerm) || type.includes(searchTerm) || text.includes(searchTerm)) {
                    $(this).show();
                    hasResults = true;
                    highlightText($(this), searchTerm);
                } else {
                    $(this).hide();
                }
            });
            
            if (!hasResults && rows.length > 0) {
                if ($('.no-results-message').length === 0) {
                    $('#notesTableBody').append(`
                        <tr class="no-results-message">
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="feather-search fs-40 mb-2 d-block"></i>
                                Aucune note trouvée pour "<strong>${escapeHtml(searchTerm)}</strong>"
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
            
            let cells = row.find('td:nth-child(2), td:nth-child(3), td:nth-child(5)');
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
    
    // Fonction pour afficher les détails de la note dans le modal
    function showNoteDetails(index) {
        const notesData = @json($notes->items());
        const note = notesData[index];
        
        if (!note) {
            $('#noteDetailsContent').html(`
                <div class="text-center py-4 text-danger">
                    <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                    <p>Note non trouvée</p>
                </div>
            `);
            return;
        }
        
        const noteValue = note.cote_obtenue;
        const noteMax = note.evaluation.note_max;
        const pourcentage = ((noteValue / noteMax) * 100).toFixed(1);
        const date = new Date(note.evaluation.date_evaluation);
        const dateFormatted = date.toLocaleDateString('fr-FR');
        
        let mentionClass = '';
        let mentionText = '';
        
        if (note.mention) {
            mentionText = note.mention;
            if (note.mention.toLowerCase().includes('excell') || note.mention.toLowerCase().includes('élite')) {
                mentionClass = 'success';
            } else if (note.mention.toLowerCase().includes('distinction')) {
                mentionClass = 'info';
            } else if (note.mention.toLowerCase().includes('satisfaction')) {
                mentionClass = 'primary';
            } else if (note.mention.toLowerCase().includes('passable')) {
                mentionClass = 'warning';
            } else {
                mentionClass = 'danger';
            }
        } else {
            if (pourcentage >= 85) {
                mentionText = 'Élite';
                mentionClass = 'success';
            } else if (pourcentage >= 75) {
                mentionText = 'Très Grande Distinction';
                mentionClass = 'primary';
            } else if (pourcentage >= 70) {
                mentionText = 'Grande Distinction';
                mentionClass = 'info';
            } else if (pourcentage >= 60) {
                mentionText = 'Distinction';
                mentionClass = 'info';
            } else if (pourcentage >= 50) {
                mentionText = 'Satisfaction';
                mentionClass = 'primary';
            } else {
                mentionText = 'Insuffisant';
                mentionClass = 'danger';
            }
        }
        
        const html = `
            <div class="row">
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Matière</div>
                        <div class="detail-value">${note.evaluation.matiere.nom || 'N/A'}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Évaluation</div>
                        <div class="detail-value">${note.evaluation.titre || 'N/A'}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="detail-card">
                        <div class="detail-label">Note</div>
                        <div class="detail-value">${noteValue} / ${noteMax}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="detail-card">
                        <div class="detail-label">Pourcentage</div>
                        <div class="detail-value">${pourcentage}%</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="detail-card">
                        <div class="detail-label">Date</div>
                        <div class="detail-value">${dateFormatted}</div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="detail-card">
                        <div class="detail-label">Coefficient</div>
                        <div class="detail-value">${note.evaluation.matiere.coefficient || 1}</div>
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
                        <div class="detail-label">Type d'évaluation</div>
                        <div class="detail-value">${note.evaluation.type_evaluation.nom || 'N/A'}</div>
                    </div>
                </div>
                ${note.commentaire_prof ? `
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Commentaire du professeur</div>
                        <div class="detail-value">${note.commentaire_prof}</div>
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        $('#noteDetailsContent').html(html);
    }
</script>
@endpush