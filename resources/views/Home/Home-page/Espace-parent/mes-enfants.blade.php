@extends('base-parent')

@section('title')
    Mes enfants - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Mes enfants</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Mes enfants</li>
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

            @if($enfants->count() > 0)
                <div class="card stretch stretch-full">
                    <div class="card-header">
                        <div class="row align-items-center">
                            <div class="col-md-6 col-sm-12 mb-2 mb-md-0">
                                <h5 class="card-title mb-0">
                                    <i class="feather-users me-2"></i>
                                    Liste de mes enfants
                                </h5>
                            </div>
                            <div class="col-md-6 col-sm-12">
                                <div class="position-relative">
                                    <div class="input-group">
                                        <span class="input-group-text bg-white border-end-0">
                                            <i class="feather-search text-muted"></i>
                                        </span>
                                        <input type="text" id="searchEnfant" class="form-control border-start-0 ps-0" 
                                               placeholder="Rechercher un enfant..." autocomplete="off">
                                        <button class="btn btn-link position-absolute end-0 top-0 h-100 text-muted" 
                                                type="button" id="clearSearch" style="display: none; z-index: 10;">
                                            <i class="feather-x"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body custom-card-action p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0" id="enfantsTable">
                                <thead>
                                    <tr class="border-b">
                                        <th scope="col" style="width: 5%">#</th>
                                        <th scope="col" style="width: 8%">Photo</th>
                                        <th scope="col" style="width: 20%">Nom complet</th>
                                        <th scope="col" style="width: 20%">Classe</th>
                                        <th scope="col" style="width: 18%">Présences / Absences</th>
                                        <th scope="col" style="width: 12%">Taux présence</th>
                                        <th scope="col" style="width: 8%">Statut</th>
                                        <th scope="col" style="width: 9%" class="text-end">Actions</th>
                                     </tr>
                                </thead>
                                <tbody id="enfantsTableBody">
                                    @foreach($enfants as $index => $enfant)
                                        @php
                                            // Construction du nom complet de la classe
                                            $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                            
                                            // Ajouter la section (de la table sections)
                                            if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                                $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                            }
                                            
                                            // Ajouter la lettre de section (A, B, C, etc.) si présente
                                            if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                                $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                            }
                                            
                                            // Ajouter l'option si elle existe
                                            if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                                $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                            }
                                            
                                            // Récupérer la photo de l'élève
                                            $photoUrl = null;
                                            if ($enfant->personne && $enfant->personne->photo_url && Storage::disk('public')->exists($enfant->personne->photo_url)) {
                                                $photoUrl = Storage::url($enfant->personne->photo_url);
                                            }
                                            
                                            // Calcul des présences et absences
                                            $totalPresences = $enfant->presences()->count();
                                            $totalAbsences = $enfant->presences()->where('est_absence', true)->count();
                                            
                                            $statutClass = match($enfant->statut) {
                                                'actif' => 'bg-soft-success text-success',
                                                'archive' => 'bg-soft-secondary text-secondary',
                                                'abandon' => 'bg-soft-danger text-danger',
                                                'transfere' => 'bg-soft-warning text-warning',
                                                'exclu' => 'bg-soft-danger text-danger',
                                                'diplome' => 'bg-soft-primary text-primary',
                                                default => 'bg-soft-info text-info',
                                            };
                                            
                                            $statutLibelle = match($enfant->statut) {
                                                'actif' => 'Actif',
                                                'archive' => 'Archivé',
                                                'abandon' => 'Abandon',
                                                'transfere' => 'Transféré',
                                                'exclu' => 'Exclu',
                                                'diplome' => 'Diplômé',
                                                default => ucfirst($enfant->statut ?? 'N/A'),
                                            };
                                        @endphp
                                        <tr data-nom="{{ strtolower($enfant->personne->nom_complet ?? '') }}"
                                            data-classe="{{ strtolower($classeComplet) }}"
                                            data-statut="{{ strtolower($statutLibelle) }}">
                                            <td>{{ $index + 1 }}</td>
                                            <td class="text-center">
                                                @if($photoUrl)
                                                    <img src="{{ $photoUrl }}" alt="Photo" 
                                                         class="rounded-circle" 
                                                         style="width: 40px; height: 40px; object-fit: cover; border: 2px solid #3454d1;">
                                                @else
                                                    <div class="avatar-text avatar-sm bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto"
                                                         style="width: 40px; height: 40px; font-size: 16px; font-weight: bold;">
                                                        {{ strtoupper(substr($enfant->personne->nom_complet ?? 'E', 0, 1)) }}
                                                    </div>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="fw-semibold">{{ $enfant->personne->nom_complet ?? 'Élève' }}</span>
                                            </td>
                                            <td>
                                                <span class="badge bg-soft-info text-info">
                                                    <i class="feather-book me-1"></i>
                                                    {{ $classeComplet }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <span class="badge bg-soft-success text-success">
                                                        <i class="feather-check-circle me-1"></i>
                                                        Présent: {{ $totalPresences - $totalAbsences }}
                                                    </span>
                                                    <span class="badge bg-soft-danger text-danger">
                                                        <i class="feather-alert-circle me-1"></i>
                                                        Absent: {{ $totalAbsences }}
                                                    </span>
                                                </div>
                                                @if(($enfant->absences_non_justifiees ?? 0) > 0)
                                                    <small class="text-warning d-block mt-1">
                                                        <i class="feather-alert-triangle me-1"></i>
                                                        {{ $enfant->absences_non_justifiees ?? 0 }} non justifiée(s)
                                                    </small>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex flex-column">
                                                    @php
                                                        if ($totalPresences == 0) {
                                                            $tauxPresence = null;
                                                            $tauxPresenceClass = 'text-muted';
                                                            $appreciation = 'Aucune donnée';
                                                            $progressClass = 'secondary';
                                                            $progressWidth = 0;
                                                        } else {
                                                            $tauxPresence = round((($totalPresences - $totalAbsences) / $totalPresences) * 100, 1);
                                                            $tauxPresenceClass = $tauxPresence >= 75 ? 'text-success' : ($tauxPresence >= 50 ? 'text-warning' : 'text-danger');
                                                            $progressClass = $tauxPresence >= 75 ? 'success' : ($tauxPresence >= 50 ? 'warning' : 'danger');
                                                            $progressWidth = $tauxPresence;
                                                            
                                                            if ($tauxPresence >= 90) {
                                                                $appreciation = 'Excellent';
                                                            } elseif ($tauxPresence >= 75) {
                                                                $appreciation = 'Très bien';
                                                            } elseif ($tauxPresence >= 60) {
                                                                $appreciation = 'Bien';
                                                            } elseif ($tauxPresence >= 50) {
                                                                $appreciation = 'Passable';
                                                            } else {
                                                                $appreciation = 'Insuffisant';
                                                            }
                                                        }
                                                    @endphp
                                                    
                                                    @if($totalPresences == 0)
                                                        <span class="text-muted">Aucune donnée</span>
                                                        <div class="progress mt-1" style="height: 5px; width: 100px;">
                                                            <div class="progress-bar bg-secondary" style="width: 0%"></div>
                                                        </div>
                                                        <small class="text-muted">Aucune présence</small>
                                                    @else
                                                        <span class="fw-bold {{ $tauxPresenceClass }}">{{ $tauxPresence }}%</span>
                                                        <div class="progress mt-1" style="height: 5px; width: 100px;">
                                                            <div class="progress-bar bg-{{ $progressClass }}" 
                                                                 style="width: {{ $progressWidth }}%"></div>
                                                        </div>
                                                        <small class="text-muted">{{ $appreciation }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge {{ $statutClass }}">
                                                    {{ $statutLibelle }}
                                                </span>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex justify-content-end gap-2 flex-wrap">
                                                    <a href="{{ route('dashboard.parent.notes', $enfant->id) }}" 
                                                       class="avatar-text avatar-sm bg-primary text-white" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Voir notes">
                                                        <i class="feather-bar-chart-2"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.parent.bulletins', $enfant->id) }}" 
                                                       class="avatar-text avatar-sm bg-success text-white" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Voir bulletins">
                                                        <i class="feather-file-text"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.parent.absences', $enfant->id) }}" 
                                                       class="avatar-text avatar-sm bg-warning text-white" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Voir absences">
                                                        <i class="feather-calendar"></i>
                                                    </a>
                                                    <a href="{{ route('dashboard.parent.paiements', $enfant->id) }}" 
                                                       class="avatar-text avatar-sm bg-info text-white" 
                                                       data-bs-toggle="tooltip" 
                                                       title="Voir paiements">
                                                        <i class="feather-dollar-sign"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="text-muted">
                                Total: <strong>{{ $enfants->count() }}</strong> enfant(s)
                            </div>
                            <div>
                                <a href="{{ route('dashboard.parent.dashboard') }}" class="btn btn-sm btn-secondary">
                                    <i class="feather-arrow-left me-1"></i> Retour au tableau de bord
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="row">
                    <div class="col-12">
                        <div class="card stretch stretch-full">
                            <div class="card-body text-center py-5">
                                <i class="feather-users fs-40 text-muted mb-3 d-block"></i>
                                <h5 class="mb-2">Aucun enfant enregistré</h5>
                                <p class="text-muted mb-0">Vous n'avez aucun enfant associé à votre compte parent.</p>
                                <p class="text-muted">Veuillez contacter l'administration de l'école.</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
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
        
        .bg-light {
            background-color: #f8f9fa !important;
        }
        
        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }
        
        .btn-outline-primary {
            border-color: #3454d1;
            color: #3454d1;
        }
        
        .btn-outline-primary:hover {
            background-color: #3454d1;
            color: white;
        }
        
        .btn-outline-success {
            border-color: #28a745;
            color: #28a745;
        }
        
        .btn-outline-success:hover {
            background-color: #28a745;
            color: white;
        }
        
        .btn-outline-warning {
            border-color: #ffc107;
            color: #ffc107;
        }
        
        .btn-outline-warning:hover {
            background-color: #ffc107;
            color: #212529;
        }
        
        .btn-outline-info {
            border-color: #17a2b8;
            color: #17a2b8;
        }
        
        .btn-outline-info:hover {
            background-color: #17a2b8;
            color: white;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .progress {
            background-color: rgba(52, 84, 209, 0.1);
            border-radius: 10px;
        }
        
        .progress-bar {
            border-radius: 10px;
        }
        
        .fs-12 {
            font-size: 12px;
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
        
        /* Styles responsive */
        @media (max-width: 768px) {
            .card-header .row {
                flex-direction: column;
            }
            
            .card-header .col-md-6 {
                width: 100%;
            }
            
            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .table {
                min-width: 800px;
            }
            
            .badge {
                font-size: 0.7rem;
                padding: 0.25rem 0.5rem;
            }
            
            .avatar-text.avatar-sm {
                width: 28px;
                height: 28px;
                font-size: 12px;
            }
            
            .progress {
                width: 80px !important;
            }
        }
        
        /* Pour les très petits écrans */
        @media (max-width: 576px) {
            .table {
                min-width: 700px;
            }
            
            .btn-outline-primary, 
            .btn-outline-success, 
            .btn-outline-warning, 
            .btn-outline-info {
                padding: 0.25rem 0.5rem;
                font-size: 12px;
            }
        }
        
        .highlight {
            background-color: #fff3cd;
            padding: 2px 4px;
            border-radius: 3px;
        }
        
        .no-results-message {
            text-align: center;
            padding: 40px;
            color: #6c757d;
        }
        
        #clearSearch {
            background: transparent;
            border: none;
            color: #6c757d;
            cursor: pointer;
        }
        
        #clearSearch:hover {
            color: #dc3545;
        }
    </style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        const searchInput = $('#searchEnfant');
        const clearButton = $('#clearSearch');
        let searchTimeout;
        
        // Gestion du bouton d'effacement
        searchInput.on('input', function() {
            if ($(this).val().length > 0) {
                clearButton.show();
            } else {
                clearButton.hide();
                // Réinitialiser l'affichage
                $('#enfantsTableBody tr').show();
                $('.no-results-message').remove();
            }
        });
        
        clearButton.on('click', function() {
            searchInput.val('').trigger('input').focus();
            $('#enfantsTableBody tr').show();
            $('.no-results-message').remove();
        });
        
        // Recherche avec debounce pour meilleures performances
        searchInput.on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                performSearch();
            }, 300);
        });
        
        function performSearch() {
            let searchTerm = searchInput.val().toLowerCase().trim();
            let rows = $('#enfantsTableBody tr');
            let hasResults = false;
            
            if (searchTerm === '') {
                rows.show();
                $('.no-results-message').remove();
                return;
            }
            
            rows.each(function() {
                let nom = $(this).data('nom') || '';
                let classe = $(this).data('classe') || '';
                let statut = $(this).data('statut') || '';
                
                if (nom.includes(searchTerm) || classe.includes(searchTerm) || statut.includes(searchTerm)) {
                    $(this).show();
                    hasResults = true;
                    // Mettre en surbrillance le texte recherché
                    highlightText($(this), searchTerm);
                } else {
                    $(this).hide();
                }
            });
            
            // Afficher un message si aucun résultat
            if (!hasResults && rows.length > 0) {
                if ($('.no-results-message').length === 0) {
                    $('#enfantsTableBody').append(`
                        <tr class="no-results-message">
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="feather-search fs-40 mb-2 d-block"></i>
                                Aucun enfant trouvé pour "<strong>${escapeHtml(searchTerm)}</strong>"
                            </td>
                        </tr>
                    `);
                } else {
                    $('.no-results-message td').html(`
                        <i class="feather-search fs-40 mb-2 d-block"></i>
                        Aucun enfant trouvé pour "<strong>${escapeHtml(searchTerm)}</strong>"
                    `);
                }
            } else {
                $('.no-results-message').remove();
            }
        }
        
        // Fonction pour mettre en surbrillance
        function highlightText(row, searchTerm) {
            // Réinitialiser les surbrillances
            row.find('.highlight').contents().unwrap();
            
            // Appliquer la surbrillance sur le nom
            let nomCell = row.find('td:nth-child(3)');
            let originalText = nomCell.text();
            let regex = new RegExp(`(${escapeRegex(searchTerm)})`, 'gi');
            let newText = originalText.replace(regex, '<span class="highlight">$1</span>');
            if (newText !== originalText) {
                nomCell.html(newText);
            }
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
</script>
@endpush