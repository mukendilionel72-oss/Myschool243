@extends('base-eleve')

@section('title')
    Mes notes - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Mes notes</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item">Mes notes</li>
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
                                    <i class="feather-bar-chart-2 fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['moyenne_generale'] ?? 0 }}%</h2>
                                    <span class="text-muted">Moyenne générale</span>
                                </div>
                            </div>
                            <div class="mt-3 d-flex align-items-center">
                                <span class="badge bg-soft-success text-success">
                                    <i class="feather-trending-up me-1"></i>
                                    {{ $stats['rang_classe'] ? 'Rang ' . $stats['rang_classe'] : 'Non classé' }}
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
                                    <h2 class="fw-bold mb-0">{{ $stats['total_notes'] ?? 0 }}</h2>
                                    <span class="text-muted">Total évaluations</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success"
                                        style="width: {{ $notesParMatiere->count() > 0 ? min(($notesParMatiere->count() / 20) * 100, 100) : 0 }}%">
                                    </div>
                                </div>
                                <span class="text-muted fs-12 mt-1 d-block">
                                    {{ $notesParMatiere->count() ?? 0 }} matières évaluées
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
                                    <i class="feather-star fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">
                                        @php
                                            $meilleureNote = $notes->max('cote_obtenue');
                                        @endphp
                                        {{ $meilleureNote ? number_format($meilleureNote, 1) : '0' }}/20
                                    </h2>
                                    <span class="text-muted">Meilleure note</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted fs-12">
                                    <i class="feather-award me-1"></i>
                                    @if($meilleureNote >= 16)
                                        Excellence
                                    @elseif($meilleureNote >= 14)
                                        Très bien
                                    @elseif($meilleureNote >= 12)
                                        Bien
                                    @elseif($meilleureNote >= 10)
                                        Passable
                                    @else
                                        À améliorer
                                    @endif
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
                                    <i class="feather-calendar fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $notes->total() }}</h2>
                                    <span class="text-muted">Sur cette page</span>
                                </div>
                            </div>
                            <div class="mt-3">
                                <span class="text-muted fs-12">
                                    <i class="feather-chevrons-right me-1"></i>
                                    Page {{ $notes->currentPage() }} / {{ $notes->lastPage() }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques Cards ] end -->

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

                <!-- [ Graphique d'évolution ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-trending-up me-2"></i>
                                Évolution de mes notes
                            </h5>
                            <div class="card-header-action text-info">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Actualiser">
                                        <a href="{{ route('dashboard.eleve.notes') }}"
                                            class="avatar-text avatar-xs bg-warning">
                                            <i class="feather-refresh-cw"></i>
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
                            <div id="evolutionNotesChart" style="height: 350px;"></div>
                        </div>
                    </div>
                </div>
                <!-- [ Graphique d'évolution ] end -->

                <!-- [ Filtres et Recherche ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-search me-2"></i>
                                Recherche et filtres
                            </h5>
                            <div class="card-header-action text-info">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Actualiser">
                                        <a href="{{ route('dashboard.eleve.notes') }}"
                                            class="avatar-text avatar-xs bg-warning">
                                            <i class="feather-refresh-cw"></i>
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
                            <form method="GET" action="{{ route('dashboard.eleve.notes') }}" id="filterForm">
                                <div class="row g-4">
                                    <!-- Recherche -->
                                    <div class="col-lg-4">
                                        <div class="position-relative">
                                            <label class="form-label fw-semibold">Rechercher</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="feather-search text-muted"></i>
                                                </span>
                                                <input type="text" name="search" class="form-control border-start-0 ps-0"
                                                    placeholder="Matière, évaluation..."
                                                    value="{{ request('search') ?? '' }}">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Filtres rapides -->
                                    <div class="col-lg-8">
                                        <label class="form-label fw-semibold">Filtres</label>
                                        <div class="d-flex gap-2 flex-wrap">
                                            <select name="matiere" class="form-select" style="width: auto; min-width: 150px;">
                                                <option value="">Toutes les matières</option>
                                                @foreach($notesParMatiere as $matiere => $data)
                                                    <option value="{{ $matiere }}" {{ request('matiere') == $matiere ? 'selected' : '' }}>
                                                        {{ $matiere }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            <select name="periode" class="form-select" style="width: auto; min-width: 150px;">
                                                <option value="">Toutes périodes</option>
                                                <option value="S1" {{ request('periode') == 'S1' ? 'selected' : '' }}>Semestre 1</option>
                                                <option value="S2" {{ request('periode') == 'S2' ? 'selected' : '' }}>Semestre 2</option>
                                            </select>

                                            <select name="type" class="form-select" style="width: auto; min-width: 150px;">
                                                <option value="">Tous types</option>
                                                <option value="TJ" {{ request('type') == 'TJ' ? 'selected' : '' }}>Travaux journaliers</option>
                                                <option value="EXAM" {{ request('type') == 'EXAM' ? 'selected' : '' }}>Examens</option>
                                            </select>

                                            <button type="submit" class="btn btn-primary">
                                                <i class="feather-filter me-2"></i>Filtrer
                                            </button>
                                            <a href="{{ route('dashboard.eleve.notes') }}"
                                                class="btn btn-soft-secondary text-dark">
                                                <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Filtres actifs -->
                                @if(request('search') || request('matiere') || request('periode') || request('type'))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if(request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('dashboard.eleve.notes', array_merge(request()->except(['search', 'page']))) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if(request('matiere'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-book me-1"></i>
                                                    Matière: {{ request('matiere') }}
                                                    <a href="{{ route('dashboard.eleve.notes', array_merge(request()->except(['matiere', 'page']))) }}"
                                                        class="ms-2 text-info">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if(request('periode'))
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    Période: {{ request('periode') }}
                                                    <a href="{{ route('dashboard.eleve.notes', array_merge(request()->except(['periode', 'page']))) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if(request('type'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-tag me-1"></i>
                                                    Type: {{ request('type') }}
                                                    <a href="{{ route('dashboard.eleve.notes', array_merge(request()->except(['type', 'page']))) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
                <!-- [ Filtres et Recherche ] end -->

                <!-- [ Tableau des notes ] start -->
                <div class="col-xxl-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-bar-chart-2 me-2"></i>
                                Liste de mes notes
                            </h5>
                            <div class="card-header-action">
                                <div class="card-header-btn">
                                    <div data-bs-toggle="tooltip" title="Exporter">
                                        <a href="{{ route('dashboard.eleve.notes.export') }}" class="avatar-text avatar-xs bg-primary">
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
                                        <a href="{{ route('dashboard.eleve.notes') }}" class="dropdown-item">
                                            <i class="feather-refresh-cw me-2"></i>Actualiser
                                        </a>
                                        <div class="dropdown-divider"></div>
                                        <a href="{{ route('dashboard.eleve.notes.export') }}" class="dropdown-item">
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
                                            <th scope="col">
                                                <a href="{{ route('dashboard.eleve.notes', array_merge(request()->query(), ['sort_by' => 'matiere', 'sort_dir' => $sortBy == 'matiere' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                    class="text-decoration-none text-dark d-flex align-items-center">
                                                    Matière
                                                    @if ($sortBy == 'matiere')
                                                        <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                    @else
                                                        <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                    @endif
                                                </a>
                                            </th>
                                            <th scope="col">Évaluation</th>
                                            <th scope="col">
                                                <a href="{{ route('dashboard.eleve.notes', array_merge(request()->query(), ['sort_by' => 'note', 'sort_dir' => $sortBy == 'note' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                    class="text-decoration-none text-dark d-flex align-items-center">
                                                    Note
                                                    @if ($sortBy == 'note')
                                                        <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                    @else
                                                        <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                    @endif
                                                </a>
                                            </th>
                                            <th scope="col">Appréciation</th>
                                            <th scope="col">Coefficient</th>
                                            <th scope="col">
                                                <a href="{{ route('dashboard.eleve.notes', array_merge(request()->query(), ['sort_by' => 'date', 'sort_dir' => $sortBy == 'date' && $sortDir == 'asc' ? 'desc' : 'asc'])) }}"
                                                    class="text-decoration-none text-dark d-flex align-items-center">
                                                    Date
                                                    @if ($sortBy == 'date')
                                                        <i class="feather-chevron-{{ $sortDir == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                                    @else
                                                        <i class="feather-chevrons-up-down ms-1 text-muted"></i>
                                                    @endif
                                                </a>
                                            </th>
                                            <th scope="col" class="text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($notes as $note)
                                            @php
                                                $pourcentage = ($note->cote_obtenue / $note->evaluation->note_max) * 100;
                                                $badgeClass = 'bg-soft-warning text-warning';
                                                if ($pourcentage >= 80) $badgeClass = 'bg-soft-success text-success';
                                                elseif ($pourcentage >= 60) $badgeClass = 'bg-soft-primary text-primary';
                                                elseif ($pourcentage >= 50) $badgeClass = 'bg-soft-info text-info';
                                                else $badgeClass = 'bg-soft-danger text-danger';
                                            @endphp
                                            <tr>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                            {{ $note->evaluation->matiere->nom ? substr($note->evaluation->matiere->nom, 0, 1) : 'M' }}
                                                        </div>
                                                        <div>
                                                            <span class="fw-semibold d-block">{{ $note->evaluation->matiere->nom ?? 'N/A' }}</span>
                                                            @if($note->evaluation->matiere->code)
                                                                <span class="fs-12 text-muted">{{ $note->evaluation->matiere->code }}</span>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="fw-semibold d-block">{{ $note->evaluation->titre ?? 'Évaluation' }}</span>
                                                    <span class="fs-12 text-muted">{{ $note->evaluation->type_evaluation->nom ?? '' }}</span>
                                                </td>
                                                <td>
                                                    <div class="d-flex align-items-center">
                                                        <span class="fw-bold fs-16 me-2">{{ $note->cote_obtenue }}/{{ $note->evaluation->note_max }}</span>
                                                        <span class="badge {{ $badgeClass }}">{{ round($pourcentage, 1) }}%</span>
                                                    </div>
                                                    <div class="progress mt-2" style="height: 4px; width: 100px;">
                                                        <div class="progress-bar {{ $pourcentage >= 50 ? 'bg-success' : 'bg-danger' }}"
                                                            style="width: {{ $pourcentage }}%"></div>
                                                    </div>
                                                </td>
                                                <td>
                                                    @if($note->mention)
                                                        <span class="badge bg-soft-success text-success">{{ $note->mention }}</span>
                                                    @else
                                                        <span class="text-muted">-</span>
                                                    @endif
                                                    @if($note->commentaire_prof)
                                                        <i class="feather-message-circle text-muted ms-1" 
                                                           data-bs-toggle="tooltip" 
                                                           title="{{ $note->commentaire_prof }}"></i>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-soft-info text-info">x{{ $note->evaluation->matiere->coefficient ?? 1 }}</span>
                                                </td>
                                                <td>
                                                    {{ $note->evaluation->date_evaluation ? \Carbon\Carbon::parse($note->evaluation->date_evaluation)->format('d/m/Y') : '-' }}
                                                    <span class="fs-12 text-muted d-block">
                                                        {{ $note->evaluation->semestre ? 'S' . $note->evaluation->semestre : '' }}
                                                        {{ $note->evaluation->periode ? ' - P' . $note->evaluation->periode : '' }}
                                                    </span>
                                                </td>
                                                <td class="text-end">
                                                    <div class="dropdown">
                                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                            data-bs-toggle="dropdown">
                                                            <i class="feather-more-vertical"></i>
                                                        </a>
                                                        <div class="dropdown-menu dropdown-menu-end">
                                                            <a href="javascript:void(0);" class="dropdown-item" onclick="showNoteDetails({{ $note->id }})">
                                                                <i class="feather-eye me-2"></i>Voir détails
                                                            </a>
                                                            @if($note->commentaire_prof)
                                                                <a href="javascript:void(0);" class="dropdown-item" onclick="showComment('{{ addslashes($note->commentaire_prof) }}')">
                                                                    <i class="feather-message-circle me-2"></i>Voir commentaire
                                                                </a>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <div class="text-muted">
                                                        <i class="feather-bar-chart-2 fs-40 mb-3 d-block"></i>
                                                        <p class="mb-2 fw-semibold">Aucune note trouvée</p>
                                                        <p class="fs-13 mb-3">Aucune note ne correspond à vos critères de recherche.</p>
                                                        <a href="{{ route('dashboard.eleve.index') }}" class="btn btn-primary btn-sm mt-2">
                                                            <i class="feather-home me-1"></i>Retour à l'accueil
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        @if ($notes->hasPages())
                            <div class="card-footer">
                                <div class="d-flex justify-content-between align-items-center">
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
                <!-- [ Tableau des notes ] end -->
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

<!-- Modal des détails de note -->
<div class="modal fade" id="noteDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Détails de la note</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="noteDetailsContent">
                <!-- Contenu chargé dynamiquement -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal du commentaire -->
<div class="modal fade" id="commentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Commentaire du professeur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="commentText" class="mb-0"></p>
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
            padding: 0.25rem 0.5rem;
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
            font-weight: 600;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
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

        .bg-soft-dark {
            background-color: rgba(52, 58, 64, 0.15) !important;
        }

        .text-dark {
            color: #343a40 !important;
        }

        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            max-width: none !important;
            z-index: 1050 !important;
            margin: 0 !important;
            overflow: auto !important;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.2) !important;
        }

        .card.expanded .table-responsive {
            height: calc(100vh - 200px) !important;
            overflow-y: auto !important;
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

        .page-item.disabled .page-link {
            color: #6c757d;
            pointer-events: none;
            background-color: #fff;
            border-color: #dee2e6;
        }

        .page-item:first-child .page-link,
        .page-item:last-child .page-link {
            border-radius: 6px !important;
        }

        .page-link:hover {
            background-color: #e9ecef;
            border-color: #dee2e6;
            color: #1e3a8a;
        }

        .page-item.active .page-link:hover {
            background-color: #1e3a8a;
            border-color: #1e3a8a;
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

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            clear: both;
            font-weight: 400;
            color: #212529;
            text-align: inherit;
            text-decoration: none;
            white-space: nowrap;
            background-color: transparent;
            border: 0;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            color: #1e2125;
            background-color: #f8f9fa;
        }

        .dropdown-menu button.dropdown-item i {
            margin-right: 0.5rem;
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

            // Toggle expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ============ GRAPHIQUE D'ÉVOLUTION ============
            var evolutionNotes = @json($evolutionNotes ?? []);
            var periodesNotes = @json($periodesNotes ?? []);

            if (evolutionNotes.length > 0 && evolutionNotes[0] !== 0) {
                var options = {
                    series: [{
                        name: 'Moyenne',
                        data: evolutionNotes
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
                    markers: { size: 4, colors: ['#3454d1'] },
                    xaxis: {
                        categories: periodesNotes,
                        title: { text: 'Périodes' }
                    },
                    yaxis: {
                        title: { text: 'Moyenne (%)' },
                        min: 0,
                        max: 100,
                        labels: { formatter: function(val) { return val + '%' } }
                    },
                    tooltip: {
                        y: { formatter: function(val) { return val + '%' } }
                    }
                };

                var chart = new ApexCharts(document.querySelector("#evolutionNotesChart"), options);
                chart.render();
            } else {
                $('#evolutionNotesChart').html(`
                    <div class="text-center py-5">
                        <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                        <p class="text-muted">Aucune donnée disponible pour le graphique</p>
                    </div>
                `);
            }

            // ============ FILTRES ============
            $('#filterForm select').on('change', function() {
                $('#filterForm').submit();
            });

            // ============ FONCTIONS DES MODALES ============
            window.showNoteDetails = function(noteId) {
                // À implémenter - charger les détails de la note
                $('#noteDetailsContent').html('<p class="text-center">Chargement...</p>');
                $('#noteDetailsModal').modal('show');
                
                // Simulation - à remplacer par un appel AJAX
                setTimeout(function() {
                    $('#noteDetailsContent').html(`
                        <p><strong>Note détaillée</strong></p>
                        <p>Fonctionnalité à développer</p>
                    `);
                }, 500);
            };

            window.showComment = function(comment) {
                $('#commentText').text(comment);
                $('#commentModal').modal('show');
            };
        });
    </script>
@endpush