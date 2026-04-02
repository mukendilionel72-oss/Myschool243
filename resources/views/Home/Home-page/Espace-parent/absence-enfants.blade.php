@extends('base-parent')

@section('title')
    Absences de {{ $eleve->personne->nom_complet ?? 'l\'élève' }} - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Absences de {{ $eleve->personne->nom_complet ?? 'l\'élève' }}</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.enfants') }}">Mes enfants</a></li>
                    <li class="breadcrumb-item active">Absences</li>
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

            <!-- [ Statistiques des absences ] start -->
            <div class="row mb-4">
                <div class="col-md-3 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-calendar fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                                    <span class="text-muted">Total absences</span>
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
                                    <h2 class="fw-bold mb-0">{{ $stats['justifiees'] }}</h2>
                                    <span class="text-muted">Justifiées</span>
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
                                    <h2 class="fw-bold mb-0">{{ $stats['non_justifiees'] }}</h2>
                                    <span class="text-muted">Non justifiées</span>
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
                                    <i class="feather-hourglass fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['en_attente'] }}</h2>
                                    <span class="text-muted">En attente</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Statistiques des absences ] end -->

            <!-- [ Graphique d'évolution ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution des absences
                            </h5>
                        </div>
                        <div class="card-body">
                            <div id="absencesChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Graphique d'évolution ] end -->

            <!-- [ Tableau des absences ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6 col-sm-12 mb-2 mb-md-0">
                                    <h5 class="card-title mb-0">
                                        <i class="feather-list me-2"></i>
                                        Liste des absences
                                    </h5>
                                </div>
                                <div class="col-md-6 col-sm-12">
                                    <div class="position-relative">
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0">
                                                <i class="feather-search text-muted"></i>
                                            </span>
                                            <input type="text" id="searchAbsence" class="form-control border-start-0 ps-0" 
                                                   placeholder="Rechercher une absence..." autocomplete="off">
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
                                <table class="table table-hover mb-0" id="absencesTable">
                                    <thead>
                                        <tr class="border-b">
                                            <th scope="col" style="width: 5%">#</th>
                                            <th scope="col" style="width: 12%">Date</th>
                                            <th scope="col" style="width: 10%">Période</th>
                                            <th scope="col" style="width: 15%">Matière / Cours</th>
                                            <th scope="col" style="width: 15%">Motif</th>
                                            <th scope="col" style="width: 15%">Type motif</th>
                                            <th scope="col" style="width: 13%">Justification</th>
                                            <th scope="col" style="width: 10%">Statut</th>
                                            <th scope="col" style="width: 5%" class="text-end">Actions</th>
                                         </tr>
                                    </thead>
                                    <tbody id="absencesTableBody">
                                        @forelse($absences as $index => $absence)
                                            @php
                                                $statutClass = match($absence->statut_justification) {
                                                    'valide' => 'success',
                                                    'refuse' => 'danger',
                                                    'en_attente' => 'warning',
                                                    default => 'secondary'
                                                };
                                                $statutLibelle = match($absence->statut_justification) {
                                                    'valide' => 'Validée',
                                                    'refuse' => 'Refusée',
                                                    'en_attente' => 'En attente',
                                                    default => 'Non justifiée'
                                                };
                                                
                                                $typeMotifClass = match($absence->type_motif) {
                                                    'maladie' => 'info',
                                                    'deuil' => 'dark',
                                                    'force_majeure' => 'warning',
                                                    'pluie' => 'primary',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <tr data-date="{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}"
                                                data-motif="{{ strtolower($absence->motif ?? '') }}"
                                                data-statut="{{ strtolower($statutLibelle) }}">
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td><span class="fw-semibold">{{ \Carbon\Carbon::parse($absence->date_absence)->format('d/m/Y') }}</span></td>
                                                <td>
                                                    <span class="badge bg-soft-secondary text-secondary">
                                                        {{ $absence->periode_journee == 'matin' ? 'Matin' : ($absence->periode_journee == 'apres-midi' ? 'Après-midi' : 'Journée') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($absence->cours && $absence->cours->matiere)
                                                        <span class="fw-semibold">{{ $absence->cours->matiere->nom }}</span>
                                                        <br>
                                                        <small class="text-muted">{{ $absence->cours->jour_semaine ?? '' }} {{ $absence->cours->heure_debut ? substr($absence->cours->heure_debut, 0, 5) : '' }}</small>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>{{ $absence->motif ?? '-' }}</td>
                                                <td>
                                                    @if($absence->type_motif)
                                                        <span class="badge bg-soft-{{ $typeMotifClass }} text-{{ $typeMotifClass }}">
                                                            {{ ucfirst(str_replace('_', ' ', $absence->type_motif)) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($absence->justifiee)
                                                        <span class="badge bg-soft-success text-success">
                                                            <i class="feather-check-circle me-1"></i>Justifiée
                                                        </span>
                                                        @if($absence->date_justification)
                                                            <br>
                                                            <small class="text-muted">
                                                                {{ \Carbon\Carbon::parse($absence->date_justification)->format('d/m/Y H:i') }}
                                                            </small>
                                                        @endif
                                                    @else
                                                        <span class="badge bg-soft-danger text-danger">
                                                            <i class="feather-alert-circle me-1"></i>Non justifiée
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}">
                                                        {{ $statutLibelle }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <div class="d-flex justify-content-end gap-2">
                                                        <button type="button" class="avatar-text avatar-sm" 
                                                                data-bs-toggle="modal" 
                                                                data-bs-target="#absenceDetailsModal"
                                                                onclick="showAbsenceDetails({{ $index }})"
                                                                data-bs-toggle="tooltip" title="Voir détails">
                                                            <i class="feather-eye"></i>
                                                        </button>
                                                        @if($absence->document_justificatif)
                                                            <a href="{{ Storage::url($absence->document_justificatif) }}" 
                                                               class="avatar-text avatar-sm bg-info text-white" 
                                                               target="_blank"
                                                               data-bs-toggle="tooltip" title="Voir justificatif">
                                                                <i class="feather-file-text"></i>
                                                            </a>
                                                        @endif
                                                        @if(!$absence->justifiee && $absence->statut_justification != 'en_attente' && $absence->statut_justification != 'refuse')
                                                            <button type="button" class="avatar-text avatar-sm bg-warning text-white" 
                                                                    onclick="justifierAbsence({{ $absence->id }})"
                                                                    data-bs-toggle="tooltip" title="Justifier">
                                                                <i class="feather-check-circle"></i>
                                                            </button>
                                                        @endif
                                                        @if($absence->statut_justification == 'refuse' && $absence->motif_refus)
                                                            <button type="button" class="avatar-text avatar-sm bg-danger text-white" 
                                                                    onclick="voirMotifRefus('{{ addslashes($absence->motif_refus) }}')"
                                                                    data-bs-toggle="tooltip" title="Motif du refus">
                                                                <i class="feather-info"></i>
                                                            </button>
                                                        @endif
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="9" class="text-center py-5">
                                                    <i class="feather-inbox fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucune absence enregistrée pour cet élève</p>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($absences->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                                    <div class="text-muted">
                                        Affichage de {{ $absences->firstItem() }} à {{ $absences->lastItem() }} sur {{ $absences->total() }} absences
                                    </div>
                                    <div>
                                        {{ $absences->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <!-- [ Tableau des absences ] end -->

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

<!-- Modal Détails Absence -->
<div class="modal fade" id="absenceDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title text-white">
                    <i class="feather-calendar me-2"></i>
                    Détails de l'absence
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="absenceDetailsContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Justification Absence -->
<div class="modal fade" id="justifierAbsenceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Justifier une absence</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="justifierAbsenceForm" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motif de justification <span class="text-danger">*</span></label>
                        <textarea name="motif" class="form-control" rows="4" required 
                            placeholder="Expliquez le motif de l'absence (maladie, rendez-vous, événement familial, etc.)"></textarea>
                        <small class="text-muted">
                            <i class="feather-info me-1"></i>
                            Décrivez clairement la raison de l'absence
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Type de motif</label>
                        <select name="type_motif" class="form-select">
                            <option value="maladie">Maladie</option>
                            <option value="deuil">Deuil</option>
                            <option value="force_majeure">Force majeure</option>
                            <option value="pluie">Pluie (spécifique RDC)</option>
                            <option value="autre">Autre</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Document justificatif</label>
                        <div class="input-group">
                            <input type="file" name="document" class="form-control" 
                                   accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                        <small class="text-muted d-block mt-1">
                            <i class="feather-info me-1"></i>
                            Formats acceptés: PDF, JPG, PNG (max 5MB)
                        </small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="feather-info me-2"></i>
                        Votre demande sera examinée par l'administration. Vous serez notifié de la décision.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-2"></i>Annuler
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="feather-check-circle me-2"></i>Envoyer la justification
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Motif de refus -->
<div class="modal fade" id="motifRefusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title text-white">
                    <i class="feather-alert-triangle me-2"></i>
                    Motif du refus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p id="motifRefusText" class="mb-0"></p>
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
                min-width: 900px;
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
        // Stocker les données des absences pour le modal
        const absencesData = @json($absences->items());
        
        // Graphique d'évolution des absences
        @php
            $evolutionData = [];
            $evolutionLabels = [];
            $absencesParMois = [];
            foreach($absences as $absence) {
                $mois = \Carbon\Carbon::parse($absence->date_absence)->format('M Y');
                if (!isset($absencesParMois[$mois])) {
                    $absencesParMois[$mois] = 0;
                }
                $absencesParMois[$mois]++;
            }
            $evolutionLabels = array_keys($absencesParMois);
            $evolutionData = array_values($absencesParMois);
        @endphp
        
        if ({{ count($evolutionData) }} > 0) {
            var options = {
                series: [{
                    name: 'Nombre d\'absences',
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
                colors: ['#ef4444'],
                grid: { borderColor: '#e7e7e7' },
                xaxis: {
                    categories: @json($evolutionLabels),
                    title: { text: 'Mois' }
                },
                yaxis: {
                    title: { text: "Nombre d'absences" },
                    min: 0,
                    labels: { 
                        formatter: function(val) { 
                            return Math.floor(val); 
                        } 
                    }
                },
                tooltip: {
                    y: { 
                        formatter: function(val) { 
                            return val + ' absence(s)'; 
                        } 
                    }
                }
            };
            
            var chart = new ApexCharts(document.querySelector("#absencesChart"), options);
            chart.render();
        } else {
            $('#absencesChart').html(`
                <div class="text-center py-5">
                    <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">Aucune donnée disponible pour le graphique</p>
                </div>
            `);
        }
        
        // Recherche en temps réel
        const searchInput = $('#searchAbsence');
        const clearButton = $('#clearSearch');
        let searchTimeout;
        
        searchInput.on('input', function() {
            if ($(this).val().length > 0) {
                clearButton.show();
            } else {
                clearButton.hide();
                $('#absencesTableBody tr').show();
                $('.no-results-message').remove();
            }
        });
        
        clearButton.on('click', function() {
            searchInput.val('').trigger('input').focus();
            $('#absencesTableBody tr').show();
            $('.no-results-message').remove();
        });
        
        searchInput.on('keyup', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });
        
        function performSearch() {
            let searchTerm = searchInput.val().toLowerCase().trim();
            let rows = $('#absencesTableBody tr');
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
                    $('#absencesTableBody').append(`
                        <tr class="no-results-message">
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="feather-search fs-40 mb-2 d-block"></i>
                                Aucune absence trouvée pour "<strong>${escapeHtml(searchTerm)}</strong>"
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
            
            let cells = row.find('td:nth-child(2), td:nth-child(5), td:nth-child(8)');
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
    
    // Fonction pour afficher les détails de l'absence
    function showAbsenceDetails(index) {
        const absencesData = @json($absences->items());
        const absence = absencesData[index];
        
        if (!absence) {
            $('#absenceDetailsContent').html(`
                <div class="text-center py-4 text-danger">
                    <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                    <p>Absence non trouvée</p>
                </div>
            `);
            return;
        }
        
        const date = new Date(absence.date_absence);
        const dateFormatted = date.toLocaleDateString('fr-FR');
        const justificationDate = absence.date_justification ? new Date(absence.date_justification).toLocaleString('fr-FR') : 'Non justifiée';
        
        const html = `
            <div class="row">
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Date</div>
                        <div class="detail-value">${dateFormatted}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Période</div>
                        <div class="detail-value">${absence.periode_journee == 'matin' ? 'Matin' : (absence.periode_journee == 'apres-midi' ? 'Après-midi' : 'Journée')}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Matière / Cours</div>
                        <div class="detail-value">${absence.cours ? (absence.cours.matiere?.nom || 'N/A') : 'N/A'}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Motif</div>
                        <div class="detail-value">${absence.motif || 'Non spécifié'}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Type de motif</div>
                        <div class="detail-value">${absence.type_motif ? ucfirst(absence.type_motif.replace('_', ' ')) : 'Non spécifié'}</div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Statut de justification</div>
                        <div class="detail-value">
                            <span class="badge bg-soft-${absence.statut_justification === 'valide' ? 'success' : (absence.statut_justification === 'refuse' ? 'danger' : 'warning')}">
                                ${absence.statut_justification === 'valide' ? 'Validée' : (absence.statut_justification === 'refuse' ? 'Refusée' : 'En attente')}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Date de justification</div>
                        <div class="detail-value">${justificationDate}</div>
                    </div>
                </div>
                ${absence.motif_refus ? `
                <div class="col-12">
                    <div class="detail-card">
                        <div class="detail-label">Motif du refus</div>
                        <div class="detail-value text-danger">${absence.motif_refus}</div>
                    </div>
                </div>
                ` : ''}
            </div>
        `;
        
        $('#absenceDetailsContent').html(html);
    }
    
    function justifierAbsence(absenceId) {
        $('#justifierAbsenceForm').attr('action', '/dashboard/parent/absence/' + absenceId + '/justifier');
        $('#justifierAbsenceModal').modal('show');
    }
    
    function voirMotifRefus(motif) {
        $('#motifRefusText').text(motif);
        $('#motifRefusModal').modal('show');
    }
    
    function ucfirst(str) {
        if (!str) return '';
        return str.charAt(0).toUpperCase() + str.slice(1);
    }
</script>
@endpush