@extends('base-eleve')

@section('title')
    Mes présences et absences - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Mes présences et absences</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Mes présences</li>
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
                <!-- [ Statistiques des présences ] start -->
                <div class="col-xxl-3 col-md-6 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-calendar fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $statsPersonnelles['total'] ?? 0 }}</h2>
                                    <span class="text-muted">Total enregistrements</span>
                                </div>
                            </div>
                            <div class="mt-3 d-flex align-items-center">
                                <span class="badge bg-soft-success text-success me-2">
                                    <i class="feather-check-circle me-1"></i> Présents: {{ $statsPersonnelles['presents'] ?? 0 }}
                                </span>
                                <span class="badge bg-soft-danger text-danger">
                                    <i class="feather-alert-circle me-1"></i> Absences: {{ $statsPersonnelles['absences'] ?? 0 }}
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
                                    <h2 class="fw-bold mb-0">{{ $statsPersonnelles['absences_justifiees'] ?? 0 }}</h2>
                                    <span class="text-muted">Absences justifiées</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    @php
                                        $totalAbsences = $statsPersonnelles['absences'] ?? 0;
                                        $justifiees = $statsPersonnelles['absences_justifiees'] ?? 0;
                                        $pourcentageJustifiees = $totalAbsences > 0 ? round(($justifiees / $totalAbsences) * 100, 1) : 0;
                                    @endphp
                                    <div class="progress-bar bg-success" style="width: {{ $pourcentageJustifiees }}%"></div>
                                </div>
                                <span class="text-muted fs-12 mt-1 d-block">
                                    {{ $pourcentageJustifiees }}% des absences justifiées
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
                                    <h2 class="fw-bold mb-0">{{ $statsPersonnelles['retards'] ?? 0 }}</h2>
                                    <span class="text-muted">Retards</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted fs-12">
                                    <i class="feather-hourglass me-1"></i>
                                    Retards enregistrés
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
                                    <i class="feather-trending-up fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $statsPersonnelles['taux_assiduite'] ?? 0 }}%</h2>
                                    <span class="text-muted">Taux d'assiduité</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-info" style="width: {{ $statsPersonnelles['taux_assiduite'] ?? 0 }}%"></div>
                                </div>
                                <span class="text-muted fs-12 mt-1 d-block">
                                    Appréciation: {{ $statsPersonnelles['appreciation'] ?? 'N/A' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques des présences ] end -->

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
                            <form method="GET" action="{{ route('dashboard.eleve.presences') }}" id="filterForm">
                                <div class="row g-4">
                                    <div class="col-lg-4">
                                        <label class="form-label fw-semibold">Statut</label>
                                        <select name="statut" class="form-select">
                                            <option value="">Tous</option>
                                            <option value="present" {{ request('statut') == 'present' ? 'selected' : '' }}>Présent</option>
                                            <option value="absent" {{ request('statut') == 'absent' ? 'selected' : '' }}>Absent non justifié</option>
                                            <option value="justifie" {{ request('statut') == 'justifie' ? 'selected' : '' }}>Absent justifié</option>
                                            <option value="retard" {{ request('statut') == 'retard' ? 'selected' : '' }}>Retard</option>
                                        </select>
                                    </div>

                                    <div class="col-lg-3">
                                        <label class="form-label fw-semibold">Date début</label>
                                        <input type="date" name="date_debut" class="form-control" value="{{ request('date_debut') }}">
                                    </div>

                                    <div class="col-lg-3">
                                        <label class="form-label fw-semibold">Date fin</label>
                                        <input type="date" name="date_fin" class="form-control" value="{{ request('date_fin') }}">
                                    </div>

                                    <div class="col-lg-2 d-flex align-items-end">
                                        <button type="submit" class="btn btn-primary w-100">
                                            <i class="feather-filter me-2"></i>Filtrer
                                        </button>
                                    </div>
                                </div>
                            </form>

                            @if(request('statut') || request('date_debut') || request('date_fin'))
                                <div class="mt-3 pt-3 border-top">
                                    <div class="d-flex align-items-center flex-wrap gap-2">
                                        <span class="fw-semibold me-2">Filtres actifs:</span>
                                        @if(request('statut'))
                                            <span class="badge bg-soft-primary text-primary p-2">
                                                <i class="feather-tag me-1"></i>
                                                {{ ucfirst(request('statut')) }}
                                                <a href="{{ route('eleve.presences', array_merge(request()->except(['statut', 'page']))) }}" class="ms-2 text-primary">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('date_debut'))
                                            <span class="badge bg-soft-info text-info p-2">
                                                <i class="feather-calendar me-1"></i>
                                                Depuis: {{ \Carbon\Carbon::parse(request('date_debut'))->format('d/m/Y') }}
                                                <a href="{{ route('eleve.presences', array_merge(request()->except(['date_debut', 'page']))) }}" class="ms-2 text-info">
                                                    <i class="feather-x"></i>
                                                </a>
                                            </span>
                                        @endif
                                        @if(request('date_fin'))
                                            <span class="badge bg-soft-info text-info p-2">
                                                <i class="feather-calendar me-1"></i>
                                                Jusqu'au: {{ \Carbon\Carbon::parse(request('date_fin'))->format('d/m/Y') }}
                                                <a href="{{ route('eleve.presences', array_merge(request()->except(['date_fin', 'page']))) }}" class="ms-2 text-info">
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

                <!-- [ Tableau des présences ] start -->
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-calendar me-2"></i>
                                Liste des présences et absences
                            </h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Exporter">
                                        <a href="{{ route('dashboard.eleve.presences.export', request()->query()) }}" class="avatar-text avatar-xs bg-primary">
                                            <i class="feather-download"></i>
                                        </a>
                                    </div>
                                    <div data-bs-toggle="tooltip" title="Imprimer">
                                        <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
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
                                            <th scope="col">Date</th>
                                            <th scope="col">Période</th>
                                            <th scope="col">Statut</th>
                                            <th scope="col">Motif</th>
                                            <th scope="col">Type de motif</th>
                                            <th scope="col">Justification</th>
                                            <th scope="col">Document</th>
                                            <th scope="col" class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($presences as $presence)
                                            <tr>
                                                <td>
                                                    <span class="fw-semibold">{{ \Carbon\Carbon::parse($presence->date_presence)->format('d/m/Y') }}</span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-secondary text-secondary">
                                                        {{ $presence->periode_journee == 'matin' ? 'Matin' : ($presence->periode_journee == 'apres-midi' ? 'Après-midi' : 'Journée') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($presence->statut == 'present')
                                                        <span class="badge bg-soft-success text-success">
                                                            <i class="feather-check-circle me-1"></i>Présent
                                                        </span>
                                                    @elseif($presence->statut == 'absent')
                                                        <span class="badge bg-soft-danger text-danger">
                                                            <i class="feather-alert-circle me-1"></i>Absent
                                                        </span>
                                                    @elseif($presence->statut == 'justifie')
                                                        <span class="badge bg-soft-success text-success">
                                                            <i class="feather-check-circle me-1"></i>Absent justifié
                                                        </span>
                                                    @elseif($presence->statut == 'retard')
                                                        <span class="badge bg-soft-warning text-warning">
                                                            <i class="feather-clock me-1"></i>Retard
                                                        </span>
                                                    @endif
                                                </td>
                                                <td>
                                                    {{ $presence->motif ?? '-' }}
                                                </td>
                                                <td>
                                                    @if($presence->type_motif)
                                                        <span class="badge bg-soft-info text-info">
                                                            {{ ucfirst($presence->type_motif) }}
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($presence->statut_justification == 'en_attente')
                                                        <span class="badge bg-soft-warning text-warning">
                                                            <i class="feather-hourglass me-1"></i>En attente
                                                        </span>
                                                    @elseif($presence->statut_justification == 'valide')
                                                        <span class="badge bg-soft-success text-success">
                                                            <i class="feather-check-circle me-1"></i>Validée
                                                        </span>
                                                    @elseif($presence->statut_justification == 'refuse')
                                                        <span class="badge bg-soft-danger text-danger">
                                                            <i class="feather-x-circle me-1"></i>Refusée
                                                        </span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($presence->document_justificatif)
                                                        <a href="{{ Storage::url($presence->document_justificatif) }}" 
                                                           target="_blank" 
                                                           class="btn btn-sm btn-outline-primary"
                                                           data-bs-toggle="tooltip" 
                                                           title="Voir le justificatif">
                                                            <i class="feather-file-text"></i>
                                                        </a>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                </td>
                                                <td class="text-end">
                                                    <div class="dropdown">
                                                        <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                                            <i class="feather-more-vertical"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a href="javascript:void(0);" class="dropdown-item" onclick="showPresenceDetails({{ $presence->id }})">
                                                                <i class="feather-eye me-2"></i>Voir détails
                                                            </a>
                                                            
                                                            @if($presence->statut == 'absent' && $presence->statut_justification != 'valide')
                                                                <a href="javascript:void(0);" class="dropdown-item text-warning" onclick="justifierAbsence({{ $presence->id }})">
                                                                    <i class="feather-check-circle me-2"></i>Justifier
                                                                </a>
                                                            @endif
                                                            
                                                            @if($presence->statut_justification == 'refuse' && $presence->motif_refus)
                                                                <a href="javascript:void(0);" class="dropdown-item text-info" onclick="voirMotifRefus('{{ addslashes($presence->motif_refus) }}')">
                                                                    <i class="feather-info me-2"></i>Motif du refus
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                        <p class="mb-2 fw-semibold">Aucune donnée enregistrée</p>
                                                        <p class="fs-13 mb-3">Vous n'avez aucune présence ou absence enregistrée.</p>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($presences->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="text-muted">
                                        Affichage de {{ $presences->firstItem() }} à {{ $presences->lastItem() }} sur {{ $presences->total() }} enregistrements
                                    </div>
                                    <div>
                                        {{ $presences->appends(request()->query())->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- [ Tableau des présences ] end -->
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

<!-- Modal de justification d'absence -->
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
                            placeholder="Expliquez le motif de votre absence (maladie, rendez-vous, événement familial, etc.)"></textarea>
                        <small class="text-muted">
                            <i class="feather-info me-1"></i>
                            Décrivez clairement la raison de votre absence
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

<!-- Modal des détails -->
<div class="modal fade" id="presenceDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="presenceDetailsContent">
                <div class="text-center py-3">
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

<!-- Modal motif de refus -->
<div class="modal fade" id="motifRefusModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">Motif du refus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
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

<script>
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });

    function showPresenceDetails(id) {
        $('#presenceDetailsContent').html(`
            <div class="text-center py-3">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Chargement...</span>
                </div>
            </div>
        `);
        $('#presenceDetailsModal').modal('show');
        
        $.ajax({
            url: '/eleve/presences/' + id,
            method: 'GET',
            success: function(response) {
                if (response.success) {
                    $('#presenceDetailsContent').html(response.html);
                } else {
                    $('#presenceDetailsContent').html(`
                        <div class="text-center text-muted py-3">
                            <i class="feather-info fs-40 mb-3 d-block"></i>
                            <p>Impossible de charger les détails</p>
                        </div>
                    `);
                }
            },
            error: function() {
                $('#presenceDetailsContent').html(`
                    <div class="text-center text-muted py-3">
                        <i class="feather-alert-circle fs-40 mb-3 d-block"></i>
                        <p>Erreur de chargement</p>
                    </div>
                `);
            }
        });
    }

    function justifierAbsence(id) {
        $('#justifierAbsenceForm').attr('action', '/eleve/presences/' + id + '/justifier');
        $('#justifierAbsenceModal').modal('show');
    }
    
    function voirMotifRefus(motif) {
        $('#motifRefusText').text(motif);
        $('#motifRefusModal').modal('show');
    }
</script>
@endsection