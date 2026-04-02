@extends('base')

@section('title')
    Gestion des absences - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des absences</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Absences</li>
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
                                        <span class="text-muted">Total absences</span>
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
                                        <h2 class="fw-bold mb-0">{{ $stats['justifiees'] }}</h2>
                                        <span class="text-muted">Justifiées</span>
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
                                        <i class="feather-x-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['non_justifiees'] }}</h2>
                                        <span class="text-muted">Non justifiées</span>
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
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['en_attente'] }}</h2>
                                        <span class="text-muted">En attente</span>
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
                                    <div class="avatar-text avatar-lg bg-soft-secondary text-secondary rounded-circle me-3">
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
                                            <a href="{{ route('admin.absences-eleves.export', request()->query()) }}"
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
                                <form method="GET" action="{{ route('admin.absences-eleves.index') }}" id="filterForm">
                                    <div class="row g-3">
                                        <div class="col-lg-3">
                                            <label class="form-label fw-semibold">Période</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white">
                                                    <i class="feather-calendar text-muted"></i>
                                                </span>
                                                <input type="date" name="date_debut" class="form-control"
                                                    value="{{ request('date_debut') }}" placeholder="Date début">
                                                <span class="input-group-text">à</span>
                                                <input type="date" name="date_fin" class="form-control"
                                                    value="{{ request('date_fin') }}" placeholder="Date fin">
                                            </div>
                                        </div>

                                        <div class="col-lg-2">
                                            <label class="form-label fw-semibold">Classe</label>
                                            <select name="classe_id" class="form-select">
                                                <option value="">Toutes les classes</option>
                                                @php
                                                    // Vérifier si $classes est une collection ou un tableau
                                                    $classesList = [];
                                                    if (is_iterable($classes) && !is_string($classes)) {
                                                        $classesList = $classes;
                                                    }
                                                @endphp
                                                @foreach ($classesList as $classe)
                                                    @if (is_object($classe) && isset($classe->id))
                                                        <option value="{{ $classe->id }}"
                                                            {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                                            {{ $classe->nom }}
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-lg-2">
                                            <label class="form-label fw-semibold">Élève</label>
                                            <select name="eleve_id" class="form-select">
                                                <option value="">Tous les élèves</option>
                                                @foreach ($eleves as $eleve)
                                                    <option value="{{ $eleve->id }}"
                                                        {{ request('eleve_id') == $eleve->id ? 'selected' : '' }}>
                                                        {{ $eleve->personne?->nom_complet ?? $eleve->matricule }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-2">
                                            <label class="form-label fw-semibold">Statut justification</label>
                                            <select name="statut_justification" class="form-select">
                                                <option value="">Tous</option>
                                                <option value="en_attente"
                                                    {{ request('statut_justification') == 'en_attente' ? 'selected' : '' }}>
                                                    En attente</option>
                                                <option value="valide"
                                                    {{ request('statut_justification') == 'valide' ? 'selected' : '' }}>
                                                    Validé</option>
                                                <option value="refuse"
                                                    {{ request('statut_justification') == 'refuse' ? 'selected' : '' }}>
                                                    Refusé</option>
                                            </select>
                                        </div>

                                        <div class="col-lg-2">
                                            <label class="form-label fw-semibold">Période journée</label>
                                            <select name="periode" class="form-select">
                                                <option value="">Toutes</option>
                                                <option value="matin"
                                                    {{ request('periode') == 'matin' ? 'selected' : '' }}>Matin</option>
                                                <option value="apres-midi"
                                                    {{ request('periode') == 'apres-midi' ? 'selected' : '' }}>Après-midi
                                                </option>
                                                <option value="journee"
                                                    {{ request('periode') == 'journee' ? 'selected' : '' }}>Journée
                                                </option>
                                            </select>
                                        </div>

                                        <div class="col-lg-1 d-flex align-items-end">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="feather-filter me-2"></i>Filtrer
                                            </button>
                                        </div>
                                    </div>
                                </form>

                                <!-- Filtres actifs -->
                                @if (request()->anyFilled(['date_debut', 'date_fin', 'classe_id', 'eleve_id', 'statut_justification', 'periode']))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>
                                            @if (request('date_debut') || request('date_fin'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    {{ request('date_debut') ?? 'début' }} →
                                                    {{ request('date_fin') ?? 'fin' }}
                                                    <a href="{{ route('admin.absences-eleves.index', request()->except(['date_debut', 'date_fin', 'page'])) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            @if (request('classe_id'))
                                                @php
                                                    $classeNom = null;
                                                    // Vérifier si $classes est un tableau ou une collection
                                                    if (
                                                        is_array($classes) ||
                                                        (is_object($classes) && method_exists($classes, 'count'))
                                                    ) {
                                                        if (count($classes) > 0) {
                                                            foreach ($classes as $c) {
                                                                if (isset($c->id) && $c->id == request('classe_id')) {
                                                                    $classeNom = $c->nom;
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    }
                                                @endphp
                                                @if ($classeNom)
                                                    <span class="badge bg-soft-info text-info p-2">
                                                        <i class="feather-layers me-1"></i>
                                                        Classe: {{ $classeNom }}
                                                        <a href="{{ route('admin.absences-eleves.index', request()->except(['classe_id', 'page'])) }}"
                                                            class="ms-2 text-info">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif
                                            @if (request('statut_justification'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-check-circle me-1"></i>
                                                    Statut:
                                                    {{ ucfirst(str_replace('_', ' ', request('statut_justification'))) }}
                                                    <a href="{{ route('admin.absences-eleves.index', request()->except(['statut_justification', 'page'])) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif
                                            <a href="{{ route('admin.absences-eleves.index') }}"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="feather-rotate-ccw me-1"></i>Réinitialiser
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et Recherche ] end -->

                    <!-- [ Tableau des absences ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-list me-2"></i>
                                    Liste des absences
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.absences-eleves.export', request()->query()) }}"
                                                class="dropdown-item">
                                                <i class="feather-download me-2"></i>Exporter CSV
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <a href="{{ route('admin.absences-eleves.index') }}"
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
                                                <th scope="col">Élève</th>
                                                <th scope="col">Date</th>
                                                <th scope="col">Période</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col">Justification</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($absences as $absence)
                                                <tr>
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input absence-checkbox"
                                                                type="checkbox" value="{{ $absence->id }}"
                                                                data-justifiee="{{ $absence->justifiee ? 1 : 0 }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            <div class="avatar-image me-3">
                                                                @if ($absence->eleve?->personne?->photo_url)
                                                                    <img src="{{ Storage::url($absence->eleve->personne->photo_url) }}"
                                                                        alt="{{ $absence->eleve->personne->nom_complet }}"
                                                                        style="width: 40px; height: 40px; border-radius: 50%; object-fit: cover;">
                                                                @else
                                                                    <div
                                                                        class="avatar-text avatar-md bg-soft-primary text-primary rounded-circle">
                                                                        {{ substr($absence->eleve?->personne?->nom_complet ?? 'N/A', 0, 2) }}
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                <span class="fw-bold text-dark">
                                                                    {{ $absence->eleve?->personne?->nom_complet ?? 'Inconnu' }}
                                                                </span>
                                                                <span class="fs-12 d-block text-muted">
                                                                    <i
                                                                        class="feather-hash me-1"></i>{{ $absence->eleve?->matricule ?? 'N/A' }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="fw-semibold">{{ $absence->date_absence->format('d/m/Y') }}</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $periodeLabels = [
                                                                'matin' => 'Matin',
                                                                'apres-midi' => 'Après-midi',
                                                                'journee' => 'Journée',
                                                            ];
                                                            $periodeColors = [
                                                                'matin' => 'info',
                                                                'apres-midi' => 'warning',
                                                                'journee' => 'primary',
                                                            ];
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $periodeColors[$absence->periode_journee] ?? 'secondary' }} text-{{ $periodeColors[$absence->periode_journee] ?? 'secondary' }}">
                                                            {{ $periodeLabels[$absence->periode_journee] ?? $absence->periode_journee }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if ($absence->justifiee)
                                                            <span class="badge bg-soft-success text-success">
                                                                <i class="feather-check-circle me-1"></i>Justifiée
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-danger text-danger">
                                                                <i class="feather-x-circle me-1"></i>Non justifiée
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statutConfig = [
                                                                'en_attente' => [
                                                                    'class' => 'warning',
                                                                    'icon' => 'clock',
                                                                    'text' => 'En attente',
                                                                ],
                                                                'valide' => [
                                                                    'class' => 'success',
                                                                    'icon' => 'check-circle',
                                                                    'text' => 'Validé',
                                                                ],
                                                                'refuse' => [
                                                                    'class' => 'danger',
                                                                    'icon' => 'x-circle',
                                                                    'text' => 'Refusé',
                                                                ],
                                                            ];
                                                            $config = $statutConfig[$absence->statut_justification] ?? [
                                                                'class' => 'secondary',
                                                                'icon' => 'help-circle',
                                                                'text' => $absence->statut_justification,
                                                            ];
                                                        @endphp
                                                        <span
                                                            class="badge bg-soft-{{ $config['class'] }} text-{{ $config['class'] }}">
                                                            <i
                                                                class="feather-{{ $config['icon'] }} me-1"></i>{{ $config['text'] }}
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
                                                                    data-id="{{ $absence->id }}">
                                                                    <i class="feather-info me-2"></i>Détails complets
                                                                </button>
                                                                @if ($absence->document_justificatif)
                                                                    <a href="{{ route('admin.absences-eleves.telecharger-justificatif', $absence->id) }}"
                                                                        class="dropdown-item">
                                                                        <i class="feather-download me-2"></i>Télécharger
                                                                        justificatif
                                                                    </a>
                                                                @endif
                                                                @if ($absence->statut_justification === 'en_attente')
                                                                    <div class="dropdown-divider"></div>
                                                                    <button type="button"
                                                                        class="dropdown-item text-success valider-justificatif"
                                                                        data-id="{{ $absence->id }}">
                                                                        <i class="feather-check-circle me-2"></i>Valider
                                                                    </button>
                                                                    <button type="button"
                                                                        class="dropdown-item text-danger refuser-justificatif"
                                                                        data-id="{{ $absence->id }}">
                                                                        <i class="feather-x-circle me-2"></i>Refuser
                                                                    </button>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="7" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-calendar fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucune absence trouvée</p>
                                                            <p class="fs-13 mb-0">Aucune absence ne correspond à vos
                                                                critères de recherche.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($absences->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $absences->firstItem() }} à {{ $absences->lastItem() }} sur
                                            {{ $absences->total() }} absences
                                        </div>
                                        <div>
                                            {{ $absences->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des absences ] end -->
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

    <!-- Modal pour les détails de l'absence -->
    <div class="modal fade" id="absenceDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Détails de l'absence</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="absenceDetailsContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de validation de justificatif -->
    <div class="modal fade" id="validerJustificatifModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-success">Valider le justificatif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir valider ce justificatif d'absence ?</p>
                    <p class="text-success mb-0">
                        <i class="feather-info me-1"></i>
                        <small>L'absence sera marquée comme justifiée.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="validerJustificatifForm" method="POST">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-success">
                            <i class="feather-check-circle me-2"></i>Valider
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal de refus de justificatif -->
    <div class="modal fade" id="refuserJustificatifModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Refuser le justificatif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="refuserJustificatifForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Motif du refus <span
                                    class="text-danger">*</span></label>
                            <textarea name="motif_refus" class="form-control" rows="3" required
                                placeholder="Veuillez indiquer le motif du refus..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">
                            <i class="feather-x-circle me-2"></i>Refuser
                        </button>
                    </div>
                </form>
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

            // ============ SÉLECTION DE MASSE ============
            const selectAllCheckbox = $('#selectAll');

            selectAllCheckbox.on('change', function() {
                $('.absence-checkbox').prop('checked', $(this).prop('checked'));
            });

            $(document).on('change', '.absence-checkbox', function() {
                const allChecked = $('.absence-checkbox:checked').length === $('.absence-checkbox').length;
                selectAllCheckbox.prop('checked', allChecked);
            });

            // ============ DÉTAILS DE L'ABSENCE ============
            $('.view-details').on('click', function(e) {
                e.preventDefault();
                const absenceId = $(this).data('id');
                const modal = new bootstrap.Modal(document.getElementById('absenceDetailsModal'));

                $('#absenceDetailsContent').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                    </div>
                `);
                modal.show();

                $.ajax({
                    url: '/admin/absences-eleves/' + absenceId,
                    method: 'GET',
                    success: function(response) {
                        if (response.success && response.absence) {
                            const a = response.absence;
                            let html = `
                                <div class="card border-0">
                                    <div class="row g-0">
                                        <div class="col-md-4 text-center p-4">
                                            <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle mx-auto mb-3" style="width: 100px; height: 100px; font-size: 40px;">
                                                ${a.eleve ? a.eleve.charAt(0) : '?'}
                                            </div>
                                            <h5 class="mb-1">${a.eleve || 'Inconnu'}</h5>
                                            <p class="text-muted mb-0">${a.matricule || 'N/A'}</p>
                                            <span class="badge bg-soft-info mt-2">${a.classe || 'N/A'}</span>
                                        </div>
                                        <div class="col-md-8">
                                            <div class="card-body">
                                                <h6 class="card-title fw-bold border-bottom pb-2 mb-3">
                                                    <i class="feather-info me-2"></i>Informations de l'absence
                                                </h6>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Date :</div>
                                                    <div class="col-8 fw-semibold">${a.date}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Période :</div>
                                                    <div class="col-8">${a.periode}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Cours :</div>
                                                    <div class="col-8">${a.cours || 'Non spécifié'}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Motif :</div>
                                                    <div class="col-8">${a.motif || 'Non spécifié'}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Justifiée :</div>
                                                    <div class="col-8">
                                                        ${a.justifiee === 'Oui' ? 
                                                            '<span class="badge bg-soft-success text-success"><i class="feather-check-circle me-1"></i>Oui</span>' : 
                                                            '<span class="badge bg-soft-danger text-danger"><i class="feather-x-circle me-1"></i>Non</span>'}
                                                    </div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Statut justification :</div>
                                                    <div class="col-8">
                                                        ${a.statut_justification === 'valide' ? '<span class="badge bg-soft-success text-success">Validé</span>' : 
                                                          (a.statut_justification === 'refuse' ? '<span class="badge bg-soft-danger text-danger">Refusé</span>' : 
                                                          '<span class="badge bg-soft-warning text-warning">En attente</span>')}
                                                    </div>
                                                </div>
                            `;

                            if (a.date_justification) {
                                html += `
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Date justification :</div>
                                                    <div class="col-8">${a.date_justification}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Justifié par :</div>
                                                    <div class="col-8">${a.justifie_par || 'N/A'}</div>
                                                </div>
                                `;
                            }

                            if (a.motif_refus) {
                                html += `
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Motif refus :</div>
                                                    <div class="col-8 text-danger">${a.motif_refus}</div>
                                                </div>
                                `;
                            }

                            if (a.valide_par) {
                                html += `
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Validé par :</div>
                                                    <div class="col-8">${a.valide_par}</div>
                                                </div>
                                                <div class="row mb-2">
                                                    <div class="col-4 text-muted">Date traitement :</div>
                                                    <div class="col-8">${a.date_traitement}</div>
                                                </div>
                                `;
                            }

                            if (a.document) {
                                html += `
                                                <div class="mt-3 pt-3 border-top">
                                                    <a href="${a.document}" class="btn btn-outline-primary btn-sm" target="_blank">
                                                        <i class="feather-download me-2"></i>Télécharger le justificatif
                                                    </a>
                                                </div>
                                `;
                            }

                            html += `
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                            $('#absenceDetailsContent').html(html);
                        } else {
                            $('#absenceDetailsContent').html(`
                                <div class="alert alert-danger m-4 text-center">
                                    <i class="feather-alert-triangle fs-24 mb-3 d-block"></i>
                                    <h6>Erreur</h6>
                                    <p class="mb-0">Impossible de charger les détails de l'absence.</p>
                                </div>
                            `);
                        }
                    },
                    error: function(xhr) {
                        $('#absenceDetailsContent').html(`
                            <div class="alert alert-danger m-4 text-center">
                                <i class="feather-alert-triangle fs-24 mb-3 d-block"></i>
                                <h6>Erreur ${xhr.status}</h6>
                                <p class="mb-0">Impossible de charger les détails de l'absence.</p>
                            </div>
                        `);
                    }
                });
            });

            // ============ VALIDER JUSTIFICATIF ============
            $(document).on('click', '.valider-justificatif', function(e) {
                e.preventDefault();
                const absenceId = $(this).data('id');
                $('#validerJustificatifForm').attr('action', '/admin/absences-eleves/' + absenceId +
                    '/valider');
                new bootstrap.Modal(document.getElementById('validerJustificatifModal')).show();
            });

            // ============ REFUSER JUSTIFICATIF ============
            $(document).on('click', '.refuser-justificatif', function(e) {
                e.preventDefault();
                const absenceId = $(this).data('id');
                $('#refuserJustificatifForm').attr('action', '/admin/absences-eleves/' + absenceId +
                    '/refuser');
                new bootstrap.Modal(document.getElementById('refuserJustificatifModal')).show();
            });
        });
    </script>
@endpush
