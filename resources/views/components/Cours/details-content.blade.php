<div class="container-fluid p-3">
    <!-- En-tête - Uniquement classe + option + section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex align-items-center bg-light p-3 rounded-3">
                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3" style="width: 60px; height: 60px; flex-shrink: 0;">
                    <i class="feather-calendar fs-24"></i>
                </div>
                <div class="flex-grow-1">
                    <h5 class="mb-2 fw-bold">{{ $cour->matiere->nom ?? 'N/A' }}</h5>
                    
                    @if($cour->class)
                        <div class="d-flex flex-wrap gap-2 align-items-center">
                            <!-- CLASSE SEULE -->
                            <span class="badge bg-primary px-3 py-2" style="font-size: 0.9rem;">
                                {{ $cour->class->nom }}
                            </span>
                            
                            <!-- OPTION (si existe) - SANS LIBELLÉ -->
                            @if($cour->class->option)
                                <span class="badge bg-warning text-dark px-3 py-2" style="font-size: 0.9rem;">
                                    {{ $cour->class->option->nom_option }}
                                </span>
                            @endif
                            
                            <!-- SECTION (si existe) - SANS LIBELLÉ -->
                            @if($cour->class->section)
                                <span class="badge bg-info px-3 py-2" style="font-size: 0.9rem;">
                                    {{ $cour->class->section->nom_section ?? $cour->class->section->nom }}
                                </span>
                            @endif
                        </div>
                    @else
                        <span class="badge bg-secondary">Classe non définie</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Onglets - Style comme l'historique -->
    <ul class="nav nav-tabs nav-justified mb-3" id="coursDetailsTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                <i class="feather-info me-1"></i>Général
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="enseignant-tab" data-bs-toggle="tab" data-bs-target="#enseignant" type="button" role="tab">
                <i class="feather-user me-1"></i>Enseignant
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="matiere-tab" data-bs-toggle="tab" data-bs-target="#matiere" type="button" role="tab">
                <i class="feather-book-open me-1"></i>Matière
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab">
                <i class="feather-bar-chart-2 me-1"></i>Statistiques
            </button>
        </li>
    </ul>

    <!-- Contenu des onglets avec scroll -->
    <div class="tab-content" id="coursDetailsTabContent" style="max-height: 450px; overflow-y: auto; overflow-x: hidden; padding-right: 5px;">
        
        <!-- ========== ONGLET 1: Informations générales ========== -->
        <div class="tab-pane fade show active" id="info" role="tabpanel" aria-labelledby="info-tab">
            <div class="table-scroll-container" style="border: none; max-height: none;">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th colspan="2" class="py-2">
                                <i class="feather-info me-2"></i>Détails du cours
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold bg-light" style="width: 120px;">Jour</td>
                            <td>
                                <span class="badge bg-soft-info text-info">
                                    <i class="feather-calendar me-1"></i>{{ ucfirst($cour->jour_semaine) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold bg-light">Horaire</td>
                            <td>
                                <span class="badge bg-soft-primary text-primary">
                                    <i class="feather-clock me-1"></i>
                                    {{ $cour->heure_debut ? \Carbon\Carbon::parse($cour->heure_debut)->format('H:i') : '??' }} - 
                                    {{ $cour->heure_fin ? \Carbon\Carbon::parse($cour->heure_fin)->format('H:i') : '??' }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold bg-light">Salle</td>
                            <td>
                                @if($cour->class && $cour->class->salle)
                                    <span class="badge bg-soft-secondary text-secondary">
                                        <i class="feather-map-pin me-1"></i>{{ $cour->class->salle }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold bg-light">Statut</td>
                            <td>
                                @php
                                    $statutColors = [
                                        'actif' => 'success',
                                        'suspendu' => 'warning',
                                        'termine' => 'secondary',
                                        'archive' => 'dark'
                                    ];
                                    $statutColor = $statutColors[$cour->statut] ?? 'secondary';
                                @endphp
                                <span class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                    <i class="feather-{{ $cour->statut == 'actif' ? 'check-circle' : 'alert-circle' }} me-1"></i>
                                    {{ ucfirst($cour->statut) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold bg-light">Année scolaire</td>
                            <td>
                                <span class="badge bg-soft-dark text-dark">
                                    <i class="feather-calendar me-1"></i>
                                    {{ $cour->anneesScolaire->annee ?? $cour->anneesScolaire->code ?? 'N/A' }}
                                </span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ========== ONGLET 2: Enseignant ========== -->
        <div class="tab-pane fade" id="enseignant" role="tabpanel" aria-labelledby="enseignant-tab">
            <div class="table-scroll-container" style="border: none; max-height: none;">
                @if($cour->enseignant)
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2" class="py-2">
                                    <i class="feather-user me-2"></i>Informations enseignant
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold bg-light" style="width: 120px;">Nom complet</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-text avatar-xs bg-soft-primary text-primary rounded-circle me-2">
                                            {{ substr($cour->enseignant->nom_complet, 0, 1) }}
                                        </div>
                                        <span class="fw-bold">{{ $cour->enseignant->nom_complet }}</span>
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold bg-light">Spécialité</td>
                                <td>{{ $cour->enseignant->specialite ?? 'Non spécifiée' }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold bg-light">Statut</td>
                                <td>
                                    <span class="badge bg-soft-{{ $cour->enseignant->statut == 'actif' ? 'success' : 'warning' }} text-{{ $cour->enseignant->statut == 'actif' ? 'success' : 'warning' }}">
                                        {{ ucfirst($cour->enseignant->statut) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold bg-light">Diplôme</td>
                                <td>{{ $cour->enseignant->diplome ?? 'Non spécifié' }}</td>
                            </tr>
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-4">
                        <div class="avatar-text bg-soft-secondary text-secondary rounded-circle mx-auto mb-2" style="width: 48px; height: 48px;">
                            <i class="feather-user-x fs-20"></i>
                        </div>
                        <p class="text-muted mb-0">Aucun enseignant assigné</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- ========== ONGLET 3: Matière ========== -->
        <div class="tab-pane fade" id="matiere" role="tabpanel" aria-labelledby="matiere-tab">
            <div class="table-scroll-container" style="border: none; max-height: none;">
                @if($cour->matiere)
                    <table class="table table-bordered table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th colspan="2" class="py-2">
                                    <i class="feather-book-open me-2"></i>Détails de la matière
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-semibold bg-light" style="width: 120px;">Nom</td>
                                <td>{{ $cour->matiere->nom }}</td>
                            </tr>
                            <tr>
                                <td class="fw-semibold bg-light">Coefficient</td>
                                <td>
                                    <span class="badge bg-info">{{ $cour->matiere->coefficient ?? '1' }}</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold bg-light">Volume horaire</td>
                                <td>
                                    @if($cour->matiere->volume_horaire_semaine)
                                        <span class="badge bg-soft-primary text-primary">
                                            <i class="feather-clock me-1"></i>{{ $cour->matiere->volume_horaire_semaine }}h/semaine
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-semibold bg-light">Type</td>
                                <td>
                                    @if($cour->matiere->type)
                                        <span class="badge bg-soft-{{ $cour->matiere->type == 'obligatoire' ? 'danger' : 'warning' }} text-{{ $cour->matiere->type == 'obligatoire' ? 'danger' : 'warning' }}">
                                            {{ ucfirst($cour->matiere->type) }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @if($cour->matiere->description)
                            <tr>
                                <td class="fw-semibold bg-light">Description</td>
                                <td><small>{{ $cour->matiere->description }}</small></td>
                            </tr>
                            @endif
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-4">
                        <div class="avatar-text bg-soft-secondary text-secondary rounded-circle mx-auto mb-2" style="width: 48px; height: 48px;">
                            <i class="feather-book fs-20"></i>
                        </div>
                        <p class="text-muted mb-0">Aucune matière associée</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- ========== ONGLET 4: Statistiques ========== -->
        <div class="tab-pane fade" id="stats" role="tabpanel" aria-labelledby="stats-tab">
            <div class="table-scroll-container" style="border: none; max-height: none;">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th colspan="2" class="py-2">
                                <i class="feather-bar-chart-2 me-2"></i>Statistiques du cours
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="fw-semibold bg-light" style="width: 120px;">
                                <i class="feather-user-x text-warning me-1"></i>Absences
                            </td>
                            <td>
                                <span class="fw-bold text-warning">{{ $nbAbsences ?? 0 }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold bg-light">
                                <i class="feather-clock text-success me-1"></i>Durée
                            </td>
                            <td>
                                @php
                                    $duree = 0;
                                    if($cour->heure_debut && $cour->heure_fin) {
                                        $debut = \Carbon\Carbon::parse($cour->heure_debut);
                                        $fin = \Carbon\Carbon::parse($cour->heure_fin);
                                        $duree = $fin->diffInMinutes($debut);
                                    }
                                    $heures = floor(abs($duree) / 60);
                                    $minutes = abs($duree) % 60;
                                @endphp
                                <span class="fw-bold text-success">
                                    {{ $heures }}h @if($minutes > 0){{ $minutes }}min @endif
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-semibold bg-light">
                                <i class="feather-rotate-cw text-secondary me-1"></i>Fréquence
                            </td>
                            <td>
                                <span class="badge bg-soft-secondary text-secondary">
                                    Hebdomadaire
                                </span>
                                <small class="text-muted ms-1">(chaque {{ ucfirst($cour->jour_semaine) }})</small>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Styles spécifiques -->
<style>
    /* Styles pour les onglets - comme l'historique */
    .nav-tabs .nav-link {
        color: #6c757d;
        font-weight: 500;
        border: none;
        border-bottom: 2px solid transparent;
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
        transition: all 0.2s ease;
    }
    
    .nav-tabs .nav-link:hover {
        border-color: transparent;
        color: #3454d1;
        background-color: rgba(52, 84, 209, 0.05);
    }
    
    .nav-tabs .nav-link.active {
        color: #3454d1;
        background-color: transparent;
        border-bottom: 2px solid #3454d1;
    }
    
    /* Badges horizontaux */
    .badge {
        display: inline-flex;
        align-items: center;
        font-weight: 500;
    }
    
    /* Tableau - style identique à l'historique */
    .table {
        width: 100%;
        margin-bottom: 0;
        font-size: 0.75rem;
    }
    
    .table th {
        background-color: #f9fafb;
        font-weight: 600;
        color: #374151;
        border-bottom: 2px solid #e5e7eb;
        font-size: 0.7rem;
        padding: 0.5rem 0.4rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        white-space: nowrap;
        vertical-align: middle;
    }
    
    .table td {
        padding: 0.4rem;
        vertical-align: middle;
        border-top: 1px solid #e5e7eb;
    }
    
    .table-bordered {
        border: 1px solid #e5e7eb;
    }
    
    .table-bordered td {
        border: 1px solid #e5e7eb;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(52, 84, 209, 0.05);
    }
    
    td.bg-light {
        background-color: #f8f9fa !important;
        font-weight: 500;
    }
    
    /* Scrollbar - comme l'historique */
    #coursDetailsTabContent::-webkit-scrollbar {
        width: 4px;
    }
    
    #coursDetailsTabContent::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    #coursDetailsTabContent::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 4px;
    }
    
    #coursDetailsTabContent::-webkit-scrollbar-thumb:hover {
        background: #a1a1a1;
    }
    
    /* Avatar text */
    .avatar-text.avatar-xs {
        width: 24px;
        height: 24px;
        font-size: 11px;
    }
    
    .avatar-text.avatar-lg {
        width: 60px;
        height: 60px;
    }
    
    /* Animation */
    .tab-pane {
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(5px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>