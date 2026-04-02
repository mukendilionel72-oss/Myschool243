@extends('base')

@section('title')
    Liste des évaluations - SchoolApp RDC
@endsection

@section('styles')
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

        .bg-soft-dark {
            background-color: rgba(52, 58, 64, 0.15) !important;
        }

        .text-dark {
            color: #343a40 !important;
        }

        /* Mass Actions Bar - BOUTON FLOTTANT */
        #massActionsFab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1050;
            animation: slideIn 0.3s ease;
        }

        #massActionsFab .card {
            border-radius: 16px;
            min-width: 400px;
        }

        @keyframes slideIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .btn-mass-action {
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            border-radius: 40px;
        }

        .selected-count-badge {
            background: #3454d1;
            color: white;
            padding: 4px 12px;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        tr.selected-row {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #massActionsFab {
                bottom: 20px;
                right: 20px;
                left: 20px;
            }
            
            #massActionsFab .card {
                min-width: auto;
            }
            
            #massActionsFab .btn-mass-action {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }
        }
        
        /* Badge trimestre */
        .badge-trimestre {
            background-color: #8b5cf6;
            color: white !important;
        }
        
        .bg-soft-purple {
            background-color: rgba(139, 92, 246, 0.15) !important;
            color: #8b5cf6 !important;
        }
        
        .text-purple {
            color: #8b5cf6 !important;
        }
        
        tr.table-active {
            background-color: rgba(52, 84, 209, 0.05) !important;
        }
        
        /* Badge classe avec nom complet */
        .badge-classe {
            background-color: #e3f2fd;
            color: #1976d2;
            font-weight: 500;
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des évaluations</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Évaluations</li>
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
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] }}</h2>
                                        <span class="text-muted">Total évaluations</span>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['actives'] }}</h2>
                                        <span class="text-muted">Évaluations actives</span>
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
                                        <i class="feather-x-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['inactives'] }}</h2>
                                        <span class="text-muted">Évaluations inactives</span>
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
                                        <i class="feather-sun fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['aujourd_hui'] }}</h2>
                                        <span class="text-muted">Aujourd'hui</span>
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
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['cette_semaine'] }}</h2>
                                        <span class="text-muted">Cette semaine</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-2 col-md-4 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-dark text-dark rounded-circle me-3">
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['ce_mois'] }}</h2>
                                        <span class="text-muted">Ce mois</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                  <!-- [ Filtres simplifiés ] start -->
<div class="col-xxl-12 mb-4">
    <div class="card stretch stretch-full">
        <div class="card-header">
            <h5 class="card-title">
                <i class="feather-search me-2"></i>
                Recherche
            </h5>
            <div class="card-header-action">
                <div class="card-header-btn">
                    <div data-bs-toggle="tooltip" title="Exporter CSV">
                        <a href="{{ route('admin.evaluations.export', request()->query()) }}"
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
            <form method="GET" action="{{ route('admin.evaluations.index') }}" id="filterForm">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-4">
                        <label class="form-label fw-semibold">Recherche</label>
                        <input type="text" name="search" class="form-control"
                            value="{{ request('search') }}" placeholder="Titre, matière, classe...">
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Semestre</label>
                        <select name="semestre_id" class="form-select">
                            <option value="">Tous les semestres</option>
                            @foreach ($semestres as $semestre)
                                <option value="{{ $semestre->id }}"
                                    {{ request('semestre_id') == $semestre->id ? 'selected' : '' }}>
                                    {{ $semestre->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Trimestre</label>
                        <select name="trimestre_id" class="form-select">
                            <option value="">Tous les trimestres</option>
                            @foreach ($trimestres ?? [] as $trimestre)
                                <option value="{{ $trimestre->id }}"
                                    {{ request('trimestre_id') == $trimestre->id ? 'selected' : '' }}>
                                    {{ $trimestre->nom }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary flex-fill">
                                <i class="feather-filter me-2"></i>Filtrer
                            </button>
                            <a href="{{ route('admin.evaluations.index') }}" class="btn btn-outline-secondary" title="Réinitialiser">
                                <i class="feather-rotate-ccw"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </form>

            <!-- Filtres actifs -->
            @if (request()->anyFilled(['semestre_id', 'trimestre_id', 'search']))
            <div class="mt-3 pt-3 border-top">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <span class="fw-semibold me-2">Filtres actifs:</span>

                    @if (request('semestre_id'))
                        @php
                            $semestreNom = $semestres->firstWhere('id', request('semestre_id'))?->nom;
                        @endphp
                        @if ($semestreNom)
                            <span class="badge bg-soft-primary text-primary p-2">
                                <i class="feather-layers me-1"></i>
                                Semestre: {{ $semestreNom }}
                                <a href="{{ route('admin.evaluations.index', request()->except(['semestre_id', 'page'])) }}"
                                    class="ms-2 text-primary">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                    @endif

                    @if (request('trimestre_id'))
                        @php
                            $trimestreNom = $trimestres->firstWhere('id', request('trimestre_id'))?->nom ?? '';
                        @endphp
                        @if ($trimestreNom)
                            <span class="badge bg-soft-purple text-purple p-2">
                                <i class="feather-layers me-1"></i>
                                Trimestre: {{ $trimestreNom }}
                                <a href="{{ route('admin.evaluations.index', request()->except(['trimestre_id', 'page'])) }}"
                                    class="ms-2 text-purple">
                                    <i class="feather-x"></i>
                                </a>
                            </span>
                        @endif
                    @endif

                    @if (request('search'))
                        <span class="badge bg-soft-primary text-primary p-2">
                            <i class="feather-search me-1"></i>
                            Recherche: "{{ request('search') }}"
                            <a href="{{ route('admin.evaluations.index', request()->except(['search', 'page'])) }}"
                                class="ms-2 text-primary">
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
<!-- [ Filtres simplifiés ] end -->

                    <!-- [ Tableau des évaluations ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-list me-2"></i>
                                    Liste des évaluations
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.evaluations.create.multiple') }}"
                                                class="dropdown-item text-success">
                                                <i class="feather-plus me-2"></i>Création multiple
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.evaluations.export', request()->query()) }}"
                                                class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.evaluations.index') }}"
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
                                                <th scope="col" width="50">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                                    </div>
                                                </th>
                                                <th scope="col">Titre</th>
                                                <th scope="col">Classe</th>
                                                <th scope="col">Matière</th>
                                                <th scope="col">Type</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Semestre</th>
                                                <th scope="col">Période</th>
                                                <th scope="col">Trimestre</th>
                                                <th scope="col" class="text-end">Actions</th>
                                              </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($evaluations as $evaluation)
                                                @php
                                                    $classeNomComplet = $evaluation->classe?->nom_complet ?? $evaluation->classe?->nom ?? 'N/A';
                                                @endphp
                                                <tr data-id="{{ $evaluation->id }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input evaluation-checkbox"
                                                                type="checkbox" value="{{ $evaluation->id }}"
                                                                data-active="{{ $evaluation->active ? 1 : 0 }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                                <i class="feather-file-text fs-14"></i>
                                                            </div>
                                                            <span class="fw-semibold">{{ $evaluation->titre }}</span>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-info text-info" style="background-color: #e3f2fd !important; color: #1976d2 !important;">
                                                            {{ $classeNomComplet }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-success text-success">
                                                            {{ $evaluation->matiere->nom ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-secondary text-secondary">
                                                            {{ $evaluation->typeEvaluation->nom ?? 'N/A' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold">
                                                            <i class="feather-calendar me-1 text-muted"></i>
                                                            {{ $evaluation->date_evaluation->format('d/m/Y') }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-primary text-primary">
                                                            {{ $evaluation->semestre?->nom ?? 'Non défini' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $periodeColors = [
                                                                'P1' => 'info', 'P2' => 'info', 'EXAM-T1' => 'danger',
                                                                'P3' => 'info', 'P4' => 'info', 'EXAM-T2' => 'danger',
                                                                'P5' => 'info', 'P6' => 'info', 'EXAM-T3' => 'danger',
                                                            ];
                                                            $periodeColor = $periodeColors[$evaluation->periode?->periode] ?? 'secondary';
                                                        @endphp
                                                        <span class="badge bg-soft-{{ $periodeColor }} text-{{ $periodeColor }}">
                                                            {{ $evaluation->periode ? $evaluation->periode->periode : 'Non défini' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-soft-purple text-dark">
                                                            {{ $evaluation->trimestre?->nom ?? 'Non défini' }}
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
                                                                    data-id="{{ $evaluation->id }}">
                                                                    <i class="feather-info me-2"></i>Détails complets
                                                                </button>
                                                                <a href="{{ route('admin.evaluations.edit.multiple', ['ids' => $evaluation->id]) }}" 
                                                                   class="dropdown-item text-warning">
                                                                    <i class="feather-edit me-2"></i>Modifier
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="10" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune évaluation trouvée</p>
                                                            <p class="fs-13 mb-0">Aucune évaluation ne correspond à vos critères de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($evaluations->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $evaluations->firstItem() }} à {{ $evaluations->lastItem() }}
                                            sur {{ $evaluations->total() }} évaluations
                                        </div>
                                        <div>
                                            {{ $evaluations->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des évaluations ] end -->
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

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 évaluation(s) sélectionnée(s)</span>
                        <span class="badge bg-primary ms-2" id="selectedStatsBadge" style="display: none;">0 active · 0 inactive</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab" aria-label="Close"></button>
                </div>

                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massEditBtn" class="btn btn-primary flex-fill">
                        <i class="feather-edit me-2"></i>Modifier (<span id="editCount">0</span>)
                    </button>
                    <button type="button" id="massDeleteBtn" class="btn btn-danger flex-fill">
                        <i class="feather-trash-2 me-2"></i>Supprimer (<span id="deleteCount">0</span>)
                    </button>
                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>

                <div class="mt-2 text-end">
                    <small class="text-muted">
                        <i class="feather-info me-1"></i>
                        <span id="massEditHint">Sélectionnez des évaluations pour les modifier ou supprimer en masse</span>
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour les détails de l'évaluation (avec Note max et Statut) -->
    <div class="modal fade" id="evaluationDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de l'évaluation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="evaluationDetailsContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal pour la suppression multiple -->
    <div class="modal fade" id="massDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer <strong id="massDeleteCount">0</strong> évaluation(s) ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible. Les notes associées seront également supprimées.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeleteForm" method="POST" action="{{ route('admin.evaluations.delete.multiple') }}">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="ids" id="massDeleteIds">
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-trash-2 me-2"></i>Supprimer
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Toggle expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ============ SÉLECTION DE MASSE ============
            var massActionsFab = $('#massActionsFab');
            var selectAllCheckbox = $('#selectAll');
            var selectedCountBadge = $('#selectedCountBadge');
            var selectedStatsBadge = $('#selectedStatsBadge');
            var massEditBtn = $('#massEditBtn');
            var massDeleteBtn = $('#massDeleteBtn');
            var editCount = $('#editCount');
            var deleteCount = $('#deleteCount');
            var clearSelectionBtn = $('#clearSelectionBtn');
            var closeMassActionsFab = $('#closeMassActionsFab');
            var massEditHint = $('#massEditHint');
            var selectedIds = [];

            function updateMassActions() {
                var checkedCheckboxes = $('.evaluation-checkbox:checked');
                var count = checkedCheckboxes.length;
                selectedIds = [];

                checkedCheckboxes.each(function() {
                    selectedIds.push($(this).val());
                });

                console.log('updateMassActions - selectedIds:', selectedIds);

                if (count > 0) {
                    var actives = 0;
                    var inactives = 0;

                    checkedCheckboxes.each(function() {
                        var isActive = $(this).data('active') === 1;
                        if (isActive) actives++;
                        else inactives++;
                    });

                    selectedCountBadge.text(count + ' évaluation(s) sélectionnée(s)');

                    if (actives > 0 && inactives > 0) {
                        selectedStatsBadge.text(actives + ' active · ' + inactives + ' inactive').show();
                        massEditBtn.hide();
                        massDeleteBtn.hide();
                        massEditHint.html('Sélectionnez des évaluations du même statut');
                    } else {
                        selectedStatsBadge.hide();
                        massEditBtn.show();
                        massDeleteBtn.show();
                        editCount.text(count);
                        deleteCount.text(count);
                        massEditHint.html('Modification: ' + count + ' · Suppression: ' + count);
                    }

                    massActionsFab.fadeIn();
                    $('tr').removeClass('selected-row');
                    checkedCheckboxes.each(function() {
                        $(this).closest('tr').addClass('selected-row');
                    });
                } else {
                    massActionsFab.fadeOut();
                    $('tr').removeClass('selected-row');
                }
            }

            selectAllCheckbox.on('change', function() {
                var isChecked = $(this).prop('checked');
                $('.evaluation-checkbox').prop('checked', isChecked);
                updateMassActions();
            });

            $(document).on('change', '.evaluation-checkbox', function() {
                var allChecked = $('.evaluation-checkbox:checked').length === $('.evaluation-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            clearSelectionBtn.on('click', function() {
                $('.evaluation-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            closeMassActionsFab.on('click', function() {
                massActionsFab.fadeOut();
            });

            // ============ MODIFICATION MULTIPLE ============
            massEditBtn.on('click', function() {
                if (selectedIds.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Aucune sélection',
                        text: 'Veuillez sélectionner au moins une évaluation à modifier.'
                    });
                    return;
                }
                window.location.href = '{{ route("admin.evaluations.edit.multiple") }}?ids=' + selectedIds.join(',');
            });
// ============ SUPPRESSION MULTIPLE ============
massDeleteBtn.on('click', function() {
    console.log('=== massDeleteBtn CLICKÉ ===');
    console.log('selectedIds:', selectedIds);
    console.log('selectedIds.length:', selectedIds.length);
    
    if (selectedIds.length === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Aucune sélection',
            text: 'Veuillez sélectionner au moins une évaluation à supprimer.'
        });
        return;
    }

    console.log('Suppression - IDs à supprimer:', selectedIds);

    Swal.fire({
        title: 'Confirmer la suppression',
        text: 'Êtes-vous sûr de vouloir supprimer ' + selectedIds.length + ' évaluation(s) ?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Oui, supprimer',
        cancelButtonText: 'Annuler'
    }).then(function(result) {
        console.log('Résultat de la confirmation:', result);
        console.log('result.value:', result.value);
        
        // ✅ CORRECTION : Utiliser result.value au lieu de result.isConfirmed
        if (result.value === true) {
            console.log('=== CONFIRMATION OK - ENVOI DE LA REQUÊTE ===');
            
            Swal.fire({
                title: 'Suppression en cours...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                didOpen: function() {
                    Swal.showLoading();
                }
            });

            var url = '{{ route("admin.evaluations.delete.multiple") }}';
            console.log('URL:', url);
            
            var formData = new FormData();
            formData.append('ids', selectedIds.join(','));
            formData.append('_token', '{{ csrf_token() }}');
            formData.append('_method', 'DELETE');
            
            fetch(url, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                },
                body: formData
            })
            .then(function(response) {
                console.log('Réponse status:', response.status);
                return response.json();
            })
            .then(function(data) {
                console.log('Réponse data:', data);
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: data.message,
                        confirmButtonText: 'OK'
                    }).then(function() {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: data.message || 'Une erreur est survenue'
                    });
                }
            })
            .catch(function(error) {
                console.error('Erreur fetch détaillée:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur technique est survenue. Veuillez réessayer.'
                });
            });
        } else {
            console.log('Suppression annulée par l\'utilisateur');
        }
    });
});

            // ============ DÉTAILS DE L'ÉVALUATION ============
            $('.view-details').on('click', function(e) {
                e.preventDefault();
                var evaluationId = $(this).data('id');
                var modal = new bootstrap.Modal(document.getElementById('evaluationDetailsModal'));

                $('#evaluationDetailsContent').html('<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Chargement...</span></div></div>');
                modal.show();

                $.ajax({
                    url: '/admin/evaluations/' + evaluationId,
                    method: 'GET',
                    success: function(response) {
                        if (response.success && response.evaluation) {
                            var e = response.evaluation;
                            var html = '<div class="card border-0"><div class="card-body">' +
                                '<h5 class="card-title fw-bold border-bottom pb-2 mb-3"><i class="feather-file-text me-2"></i>' + e.titre + '</h5>' +
                                '<div class="row mb-3">' +
                                    '<div class="col-md-6">' +
                                        '<div class="mb-2"><span class="text-muted">Classe :</span><span class="fw-semibold ms-2">' + e.classe + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Matière :</span><span class="fw-semibold ms-2">' + e.matiere + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Type :</span><span class="fw-semibold ms-2">' + e.type + '</span></div>' +
                                    '</div>' +
                                    '<div class="col-md-6">' +
                                        '<div class="mb-2"><span class="text-muted">Date :</span><span class="fw-semibold ms-2">' + e.date + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Semestre :</span><span class="fw-semibold ms-2">' + e.semestre + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Période :</span><span class="fw-semibold ms-2">' + e.periode + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Trimestre :</span><span class="fw-semibold ms-2">' + (e.trimestre || 'Non défini') + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Note maximale :</span><span class="fw-bold text-primary ms-2">' + e.note_max + '</span></div>' +
                                        '<div class="mb-2"><span class="text-muted">Statut :</span><span class="badge ' + (e.active ? 'bg-success' : 'bg-secondary') + ' ms-2">' + (e.active ? 'Actif' : 'Inactif') + '</span></div>' +
                                    '</div>' +
                                '</div>' +
                                '<h6 class="fw-bold mt-4 mb-3">Statistiques des notes</h6>' +
                                '<div class="row g-3">' +
                                    '<div class="col-md-3"><div class="p-3 border rounded text-center"><div class="fs-24 fw-bold text-primary">' + (e.stats.total_eleves || 0) + '</div><div class="text-muted">Élèves</div></div></div>' +
                                    '<div class="col-md-3"><div class="p-3 border rounded text-center"><div class="fs-24 fw-bold text-success">' + (e.stats.notes_saisies || 0) + '</div><div class="text-muted">Notes saisies</div></div></div>' +
                                    '<div class="col-md-3"><div class="p-3 border rounded text-center"><div class="fs-24 fw-bold text-warning">' + (e.stats.notes_absents || 0) + '</div><div class="text-muted">Absents</div></div></div>' +
                                    '<div class="col-md-3"><div class="p-3 border rounded text-center"><div class="fs-24 fw-bold text-info">' + (e.stats.moyenne ? e.stats.moyenne.toFixed(2) : '-') + '</div><div class="text-muted">Moyenne</div></div></div>' +
                                '</div>' +
                                '<div class="row g-3 mt-2">' +
                                    '<div class="col-md-6"><div class="p-3 border rounded text-center"><div class="fs-20 fw-bold text-danger">' + (e.stats.max || '-') + '</div><div class="text-muted">Note maximale</div></div></div>' +
                                    '<div class="col-md-6"><div class="p-3 border rounded text-center"><div class="fs-20 fw-bold text-secondary">' + (e.stats.min || '-') + '</div><div class="text-muted">Note minimale</div></div></div>' +
                                '</div>' +
                            '</div></div>';
                            $('#evaluationDetailsContent').html(html);
                        } else {
                            $('#evaluationDetailsContent').html('<div class="alert alert-danger m-4 text-center"><i class="feather-alert-triangle fs-24 mb-3 d-block"></i><h6>Erreur</h6><p class="mb-0">Impossible de charger les détails de l\'évaluation.</p></div>');
                        }
                    },
                    error: function(xhr) {
                        $('#evaluationDetailsContent').html('<div class="alert alert-danger m-4 text-center"><i class="feather-alert-triangle fs-24 mb-3 d-block"></i><h6>Erreur ' + xhr.status + '</h6><p class="mb-0">Impossible de charger les détails de l\'évaluation.</p></div>');
                    }
                });
            });

            // Initialiser l'état au chargement
            updateMassActions();
        });
    </script>
@endpush