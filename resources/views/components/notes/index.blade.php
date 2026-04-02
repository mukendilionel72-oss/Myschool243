@extends('base')

@section('title')
    Liste des notes - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des notes</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Notes</li>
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
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-file-text fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['total']) }}</h2>
                                        <span class="text-muted">Total notes</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['avec_notes']) }}</h2>
                                        <span class="text-muted">Avec note</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-user-x fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['absents']) }}</h2>
                                        <span class="text-muted">Absents</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="feather-trending-up fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['moyenne_generale'], 2) }}</h2>
                                        <span class="text-muted">Moyenne générale</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-arrow-up fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['note_max'], 2) }}</h2>
                                        <span class="text-muted">Note max</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
                                        <i class="feather-arrow-down fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['note_min'], 2) }}</h2>
                                        <span class="text-muted">Note min</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    <!-- [ Filtres et Recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Recherche et filtres
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter CSV">
                                            <a href="{{ route('admin.notes.export', request()->query()) }}"
                                                class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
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
                                <form method="GET" action="{{ route('admin.notes.index') }}" id="filterForm">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-lg-4">
                                            <label class="form-label fw-semibold">Rechercher un élève</label>
                                            <input type="text" name="search" class="form-control"
                                                value="{{ request('search') }}"
                                                placeholder="Nom, prénom ou matricule de l'élève...">
                                        </div>

                                        <div class="col-lg-3">
                                            <label class="form-label fw-semibold">Matière</label>
                                            <select name="matiere_id" class="form-select">
                                                <option value="">Toutes les matières</option>
                                                @foreach ($matieres as $matiere)
                                                    <option value="{{ $matiere->id }}"
                                                        {{ request('matiere_id') == $matiere->id ? 'selected' : '' }}>
                                                        {{ $matiere->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-3">
                                            <label class="form-label fw-semibold">Période</label>
                                            <select name="periode_id" class="form-select">
                                                <option value="">Toutes les périodes</option>
                                                @foreach ($periodes as $periode)
                                                    <option value="{{ $periode->id }}"
                                                        {{ request('periode_id') == $periode->id ? 'selected' : '' }}>
                                                        {{ $periode->periode }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-2">
                                            <div class="d-flex gap-2">
                                                <button type="submit" class="btn btn-primary flex-fill">
                                                    <i class="feather-filter me-2"></i>Filtrer
                                                </button>
                                                <a href="{{ route('admin.notes.index') }}"
                                                    class="btn btn-outline-secondary" title="Réinitialiser">
                                                    <i class="feather-rotate-ccw"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <!-- Filtres actifs -->
                                @if (request()->anyFilled(['search', 'matiere_id', 'periode_id']))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>

                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Élève: "{{ request('search') }}"
                                                    <a href="{{ route('admin.notes.index', request()->except(['search', 'page'])) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('matiere_id'))
                                                @php
                                                    $matiereTrouvee = $matieres->firstWhere(
                                                        'id',
                                                        request('matiere_id'),
                                                    );
                                                @endphp
                                                @if ($matiereTrouvee)
                                                    <span class="badge bg-soft-success text-success p-2">
                                                        <i class="feather-book me-1"></i>
                                                        Matière: {{ $matiereTrouvee->nom }}
                                                        <a href="{{ route('admin.notes.index', request()->except(['matiere_id', 'page'])) }}"
                                                            class="ms-2 text-success">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif

                                            @if (request('periode_id'))
                                                @php
                                                    $periodeTrouvee = $periodes->firstWhere(
                                                        'id',
                                                        request('periode_id'),
                                                    );
                                                @endphp
                                                @if ($periodeTrouvee)
                                                    <span class="badge bg-soft-warning text-warning p-2">
                                                        <i class="feather-calendar me-1"></i>
                                                        Période: {{ $periodeTrouvee->periode }}
                                                        <a href="{{ route('admin.notes.index', request()->except(['periode_id', 'page'])) }}"
                                                            class="ms-2 text-warning">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif

                                            <a href="{{ route('admin.notes.index') }}"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="feather-rotate-ccw me-1"></i>Réinitialiser tout
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des notes ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-list me-2"></i>
                                    Liste des notes
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.notes.export', request()->query()) }}"
                                                class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.notes.index') }}"
                                                class="dropdown-item text-warning">
                                                <i class="feather-refresh-cw me-2"></i>Actualiser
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
                                                <th scope="col">Élève</th>
                                                <th scope="col">Matricule</th>
                                                <th scope="col">Classe</th>
                                                <th scope="col">Matière</th>
                                                <th scope="col">Évaluation</th>
                                                <th scope="col">Note</th>
                                                <th scope="col">Coeff</th>
                                                <th scope="col">Période</th>
                                                <th scope="col">Date</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($notes as $note)
                                                @php
                                                    $classeNomComplet = $note->eleve->classeActuelle
                                                        ? $note->eleve->classeActuelle->nom_complet ??
                                                            $note->eleve->classeActuelle->nom
                                                        : 'N/A';
                                                    $pourcentage =
                                                        $note->valeur_sur > 0
                                                            ? round(($note->valeur / $note->valeur_sur) * 100, 1)
                                                            : 0;
                                                    $noteColor =
                                                        $pourcentage >= 80
                                                            ? 'success'
                                                            : ($pourcentage >= 60
                                                                ? 'warning'
                                                                : ($pourcentage >= 50
                                                                    ? 'info'
                                                                    : 'danger'));
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div
                                                                class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                                {{ substr($note->eleve->personne->nom_complet ?? 'N/A', 0, 2) }}
                                                            </div>
                                                            <span
                                                                class="fw-semibold">{{ $note->eleve->personne->nom_complet ?? 'N/A' }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-secondary text-secondary">{{ $note->eleve->matricule ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-info text-info">{{ $classeNomComplet }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-success text-success">{{ $note->evaluation->matiere->nom ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-semibold">{{ $note->evaluation->titre ?? 'N/A' }}</span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-bold text-{{ $noteColor }}">
                                                            {{ $note->valeur }} / {{ $note->valeur_sur }}
                                                        </span>
                                                        <small class="text-muted d-block">{{ $pourcentage }}%</small>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-secondary text-secondary">{{ $note->coefficient }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $periodeColors = [
                                                                'P1' => 'info',
                                                                'P2' => 'info',
                                                                'EXAM-T1' => 'danger',
                                                                'P3' => 'info',
                                                                'P4' => 'info',
                                                                'EXAM-T2' => 'danger',
                                                                'P5' => 'info',
                                                                'P6' => 'info',
                                                                'EXAM-T3' => 'danger',
                                                            ];
                                                            $periodeColor =
                                                                $periodeColors[$note->periode?->periode] ?? 'secondary';
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $periodeColor }} text-{{ $periodeColor }}">
                                                            {{ $note->periode ? $note->periode->periode : 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="text-muted">
                                                            <i class="feather-calendar me-1"></i>
                                                            {{ $note->date_evaluation?->format('d/m/Y') ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <button type="button" class="dropdown-item view-details"
                                                                    data-id="{{ $note->id }}">
                                                                    <i class="feather-info me-2"></i>Détails complets
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-file-text fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune note trouvée</p>
                                                            <p class="fs-13 mb-0">Aucune note ne correspond à vos critères
                                                                de recherche.</p>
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
                                            Affichage de {{ $notes->firstItem() }} à {{ $notes->lastItem() }} sur
                                            {{ $notes->total() }} notes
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

    <!-- Modal pour les détails de la note -->
    <div class="modal fade" id="noteDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de la note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="noteDetailsContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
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

        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
        }

        .fs-14 {
            font-size: 14px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .fs-40 {
            font-size: 40px;
        }

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-sm {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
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
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Toggle expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ============ DÉTAILS DE LA NOTE ============
            $('.view-details').on('click', function(e) {
                e.preventDefault();
                const noteId = $(this).data('id');
                const modal = new bootstrap.Modal(document.getElementById('noteDetailsModal'));

                $('#noteDetailsContent').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                `);
                modal.show();

                $.ajax({
                    url: '/admin/notes/' + noteId,
                    method: 'GET',
                    success: function(response) {
                        if (response.success && response.note) {
                            const n = response.note;
                            let html = `
                                <div class="card border-0">
                                    <div class="row g-0">
                                        <div class="col-md-4 text-center p-4 border-end">
                                            <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle mx-auto mb-3" style="width: 100px; height: 100px; font-size: 40px;">
                                                ${n.eleve ? n.eleve.charAt(0) : '?'}
                                            </div>
                                            <h5 class="mb-1">${n.eleve}</h5>
                                            <p class="text-muted mb-0">${n.matricule}</p>
                                            <span class="badge bg-soft-info mt-2">${n.classe}</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body">
                                                <h6 class="card-title fw-bold border-bottom pb-2 mb-3">
                                                    <i class="feather-file-text me-2"></i>Détails de la note
                                                </h6>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Matière :</div>
                                                    <div class="col-8 fw-semibold">${n.matiere}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Évaluation :</div>
                                                    <div class="col-8">${n.evaluation}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Type :</div>
                                                    <div class="col-8">${n.type_evaluation}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Date évaluation :</div>
                                                    <div class="col-8">${n.date_evaluation}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Note :</div>
                                                    <div class="col-8">
                                                        <span class="fw-bold fs-5 text-primary">${n.valeur}</span> / ${n.valeur_sur}
                                                        <span class="badge bg-soft-${n.pourcentage >= 80 ? 'success' : 'warning'} ms-2">${n.pourcentage}%</span>
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Coefficient :</div>
                                                    <div class="col-8">${n.coefficient}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Période :</div>
                                                    <div class="col-8">${n.periode}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Semestre :</div>
                                                    <div class="col-8">${n.semestre || 'N/A'}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Trimestre :</div>
                                                    <div class="col-8">${n.trimestre || 'N/A'}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Remarque :</div>
                                                    <div class="col-8">${n.remarque || 'Aucune'}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Date saisie :</div>
                                                    <div class="col-8">${n.date_saisie}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Saisie par :</div>
                                                    <div class="col-8">${n.saisie_par || 'N/A'}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                            $('#noteDetailsContent').html(html);
                        } else {
                            $('#noteDetailsContent').html(`
                                <div class="alert alert-danger m-4 text-center">
                                    <i class="feather-alert-triangle fs-24 mb-3 d-block"></i>
                                    <h6>Erreur</h6>
                                    <p class="mb-0">Impossible de charger les détails de la note.</p>
                                </div>
                            `);
                        }
                    },
                    error: function(xhr) {
                        $('#noteDetailsContent').html(`
                            <div class="alert alert-danger m-4 text-center">
                                <i class="feather-alert-triangle fs-24 mb-3 d-block"></i>
                                <h6>Erreur ${xhr.status}</h6>
                                <p class="mb-0">Impossible de charger les détails de la note.</p>
                            </div>
                        `);
                    }
                });
            });
        });
    </script>
@endpush
