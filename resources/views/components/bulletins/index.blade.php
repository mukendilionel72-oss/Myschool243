@extends('base')

@section('title')
    Gestion des bulletins - SchoolApp RDC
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

        .fw-bold {
            font-weight: 600;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-md {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        td {
            vertical-align: middle;
        }

        .gap-2 {
            gap: 0.5rem;
        }

        .text-primary {
            color: #3454d1 !important;
        }

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1) !important;
        }

        .bg-soft-success {
            background-color: rgba(40, 199, 111, 0.1) !important;
        }

        .bg-soft-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1) !important;
        }

        .bg-soft-danger {
            background-color: rgba(220, 53, 69, 0.1) !important;
        }

        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1) !important;
        }

        .bg-soft-purple {
            background-color: rgba(139, 92, 246, 0.1) !important;
        }

        .text-purple {
            color: #8b5cf6 !important;
        }

        /* Mass Actions Bar */
        #massActionsFab {
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 1050;
            animation: slideIn 0.3s ease;
        }

        #massActionsFab .card {
            border-radius: 16px;
            min-width: 380px;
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

        /* Modal preview */
        .modal-preview .modal-body {
            max-height: 80vh;
            overflow-y: auto;
            padding: 1.5rem;
            background: #f5f5f5;
        }

        .preview-bulletin {
            background: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
            max-width: 800px;
            margin: 0 auto;
        }

        .preview-bulletin .header {
            text-align: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #3454d1;
        }

        .preview-bulletin .title {
            font-size: 1.2rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }

        .preview-bulletin .subtitle {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .preview-bulletin .info-row {
            display: flex;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .preview-bulletin .info-label {
            width: 120px;
            font-weight: 600;
            color: #495057;
        }

        .preview-bulletin .info-value {
            flex: 1;
            color: #212529;
        }

        .preview-bulletin .table-matiere {
            width: 100%;
            margin: 1rem 0;
            border-collapse: collapse;
            font-size: 0.8rem;
        }

        .preview-bulletin .table-matiere th,
        .preview-bulletin .table-matiere td {
            border: 1px solid #dee2e6;
            padding: 0.5rem;
            text-align: center;
        }

        .preview-bulletin .table-matiere th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .preview-bulletin .signature {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #dee2e6;
            display: flex;
            justify-content: space-between;
        }

        .preview-bulletin .signature-line {
            text-align: center;
            width: 200px;
        }

        .preview-bulletin .signature-line hr {
            margin: 1rem 0 0.5rem;
        }

        .btn-preview {
            background-color: #6c757d;
            color: white;
        }

        .btn-preview:hover {
            background-color: #5a6268;
            color: white;
        }

        /* Génération groupée */
        .generation-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .generation-card .btn {
            background: white;
            color: #667eea;
        }

        .generation-card .btn:hover {
            background: #f8f9fa;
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
                        <h5 class="m-b-10">Gestion des bulletins</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Bulletins</li>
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
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="feather-check-circle me-2"></i>
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="feather-alert-triangle me-2"></i>
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                <div class="row">
                    <!-- [ Carte de génération groupée ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card generation-card">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h5 class="mb-1 text-dark">
                                            <i class="feather-layers me-2"></i>
                                            Génération groupée de bulletins
                                        </h5>
                                        <p class="mb-0 text-dark-50">
                                            Générez les bulletins pour une classe et une période en une seule fois
                                        </p>
                                    </div>
                                    <button type="button" class="btn text-success" data-bs-toggle="modal"
                                        data-bs-target="#generationModal">
                                        <i class="feather-plus-circle me-2"></i>Générer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Carte de génération groupée ] end -->

                    <!-- [ Filtres et recherche ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Recherche et filtres
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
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
                                <form method="GET" action="{{ route('admin.bulletins.index') }}" id="filterForm">
                                    <div class="row g-3 align-items-end">
                                        <div class="col-lg-4">
                                            <label class="form-label fw-semibold">Recherche</label>
                                            <input type="text" name="search" class="form-control"
                                                value="{{ request('search') }}"
                                                placeholder="N° bulletin, élève, matricule...">
                                        </div>

                                        <div class="col-lg-3">
                                            <label class="form-label fw-semibold">Classe</label>
                                            <select name="classe_id" class="form-select">
                                                <option value="">Toutes les classes</option>
                                                @foreach ($classes ?? [] as $classe)
                                                    <option value="{{ $classe->id }}"
                                                        {{ request('classe_id') == $classe->id ? 'selected' : '' }}>
                                                        {{ $classe->nom_complet ?? $classe->nom }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-lg-3">
                                            <label class="form-label fw-semibold">Période</label>
                                            <select name="periode_id" class="form-select">
                                                <option value="">Toutes les périodes</option>
                                                @foreach ($periodes ?? [] as $periode)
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
                                                <a href="{{ route('admin.bulletins.index') }}"
                                                    class="btn btn-outline-secondary" title="Réinitialiser">
                                                    <i class="feather-rotate-ccw"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <!-- Filtres actifs -->
                                @if (request()->anyFilled(['search', 'classe_id', 'periode_id']))
                                    <div class="mt-3 pt-3 border-top">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>

                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.bulletins.index', request()->except(['search', 'page'])) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('classe_id'))
                                                @php
                                                    $classeTrouvee = $classes->firstWhere('id', request('classe_id'));
                                                    $classeNom = $classeTrouvee
                                                        ? $classeTrouvee->nom_complet ?? $classeTrouvee->nom
                                                        : null;
                                                @endphp
                                                @if ($classeNom)
                                                    <span class="badge bg-soft-info text-info p-2">
                                                        <i class="feather-layers me-1"></i>
                                                        Classe: {{ $classeNom }}
                                                        <a href="{{ route('admin.bulletins.index', request()->except(['classe_id', 'page'])) }}"
                                                            class="ms-2 text-info">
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
                                                        <a href="{{ route('admin.bulletins.index', request()->except(['periode_id', 'page'])) }}"
                                                            class="ms-2 text-warning">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    </span>
                                                @endif
                                            @endif

                                            <a href="{{ route('admin.bulletins.index') }}"
                                                class="btn btn-sm btn-outline-secondary">
                                                <i class="feather-rotate-ccw me-1"></i>Réinitialiser tout
                                            </a>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Filtres et recherche ] end -->

                    <!-- [ Tableau des bulletins ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-list me-2"></i>
                                    Liste des bulletins
                                </h5>
                                <div class="card-header-action">
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <i class="feather-more-vertical"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.bulletins.index') }}"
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
                                                <th scope="col">N° Bulletin</th>
                                                <th scope="col">Élève</th>
                                                <th scope="col">Classe</th>
                                                <th scope="col">Période</th>
                                                <th scope="col">Pourcentage</th>
                                                <th scope="col">Mention</th>
                                                <th scope="col">Décision</th>
                                                <th scope="col">Date édition</th>
                                                <th scope="col">Statut</th>
                                                <th scope="col" class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($bulletins as $bulletin)
                                                @php
                                                    $mentionColors = [
                                                        'Excellent' => 'danger',
                                                        'Très bien' => 'warning',
                                                        'Bien' => 'info',
                                                        'Assez bien' => 'success',
                                                        'Passable' => 'primary',
                                                        'Insuffisant' => 'secondary',
                                                        'Faible' => 'secondary',
                                                    ];
                                                    $mentionColor = $mentionColors[$bulletin->mention] ?? 'secondary';

                                                    $decisionColors = [
                                                        'admis' => 'success',
                                                        'ajourne' => 'warning',
                                                        'redouble' => 'danger',
                                                        'exclu' => 'danger',
                                                        'passe' => 'info',
                                                    ];
                                                    $decisionColor =
                                                        $decisionColors[$bulletin->decision] ?? 'secondary';

                                                    $statutColors = [
                                                        'brouillon' => 'warning',
                                                        'edite' => 'info',
                                                        'valide' => 'success',
                                                        'imprime' => 'primary',
                                                        'remis' => 'success',
                                                        'archive' => 'secondary',
                                                    ];
                                                    $statutColor = $statutColors[$bulletin->statut] ?? 'secondary';

                                                    $classeNomComplet =
                                                        $bulletin->eleve && $bulletin->eleve->classeActuelle
                                                            ? $bulletin->eleve->classeActuelle->nom_complet ??
                                                                $bulletin->eleve->classeActuelle->nom
                                                            : 'N/A';
                                                @endphp
                                                <tr data-id="{{ $bulletin->id }}" data-statut="{{ $bulletin->statut }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input bulletin-checkbox"
                                                                type="checkbox" value="{{ $bulletin->id }}"
                                                                data-statut="{{ $bulletin->statut }}">
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-primary">{{ $bulletin->numero_bulletin ?? 'N/A' }}</span>
                                                        @if ($bulletin->numero_serie)
                                                            <br><small
                                                                class="text-muted">{{ $bulletin->numero_serie }}</small>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <div class="d-flex align-items-center gap-2">
                                                            @if ($bulletin->eleve && $bulletin->eleve->personne)
                                                                @if ($bulletin->eleve->personne->photo_url)
                                                                    <img src="{{ asset('storage/' . $bulletin->eleve->personne->photo_url) }}"
                                                                        alt="{{ $bulletin->eleve->personne->nom_complet ?? '' }}"
                                                                        class="img-fluid rounded-circle"
                                                                        style="width: 35px; height: 35px; object-fit: cover;">
                                                                @else
                                                                    <div
                                                                        class="avatar-text avatar-xs bg-primary rounded-circle d-flex align-items-center justify-content-center">
                                                                        <i class="feather-user fs-10 text-white"></i>
                                                                    </div>
                                                                @endif
                                                                <div>
                                                                    <span
                                                                        class="fw-bold d-block">{{ $bulletin->eleve->matricule ?? 'N/A' }}</span>
                                                                    <span class="fs-12 d-block fw-normal text-muted">
                                                                        {{ $bulletin->eleve->personne->nom_complet ?? 'N/A' }}
                                                                    </span>
                                                                </div>
                                                            @else
                                                                <span class="text-muted">N/A</span>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-info text-info">{{ $classeNomComplet }}</span>
                                                    </td>
                                                    <td>
                                                        @if ($bulletin->periode)
                                                            <span
                                                                class="badge bg-soft-secondary text-secondary">{{ $bulletin->periode->periode ?? '' }}</span>
                                                            @if ($bulletin->type_bulletin)
                                                                <br><small
                                                                    class="text-muted">{{ ucfirst($bulletin->type_bulletin) }}</small>
                                                            @endif
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center">
                                                        <span
                                                            class="fw-bold text-primary">{{ number_format($bulletin->pourcentage ?? 0, 2) }}%</span>
                                                        <br><small class="text-muted">Rang:
                                                            {{ $bulletin->place_classe ?? 'N/A' }}</small>
                                                    </td>
                                                    <td>
                                                        @if ($bulletin->mention)
                                                            <span
                                                                class="badge bg-soft-{{ $mentionColor }} text-{{ $mentionColor }}">
                                                                {{ $bulletin->mention }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if ($bulletin->decision)
                                                            <span
                                                                class="badge bg-soft-{{ $decisionColor }} text-{{ $decisionColor }}">
                                                                {{ ucfirst($bulletin->decision) }}
                                                            </span>
                                                        @else
                                                            <span class="text-muted">N/A</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $bulletin->date_edition ? \Carbon\Carbon::parse($bulletin->date_edition)->format('d/m/Y') : 'N/A' }}
                                                    </td>
                                                    <td>
                                                        <span
                                                            class="badge bg-soft-{{ $statutColor }} text-{{ $statutColor }}">
                                                            {{ ucfirst($bulletin->statut) }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                                                data-bs-toggle="dropdown">
                                                                <i class="feather-more-vertical"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-end">
                                                                <button type="button"
                                                                    class="dropdown-item preview-bulletin-btn"
                                                                    data-id="{{ $bulletin->id }}"
                                                                    data-url="{{ route('admin.bulletins.telecharger', $bulletin->id) }}">
                                                                    <i class="feather-eye me-2"></i>Prévisualiser
                                                                </button>
                                                                @if ($bulletin->statut === 'edite')
                                                                    <a href="{{ route('admin.bulletins.valider', $bulletin->id) }}"
                                                                        class="dropdown-item text-success"
                                                                        onclick="return confirm('Valider ce bulletin ?')">
                                                                        <i class="feather-check-circle me-2"></i>Valider
                                                                    </a>
                                                                @endif
                                                                @if (in_array($bulletin->statut, ['brouillon', 'edite']))
                                                                    <a href="{{ route('admin.bulletins.edit', $bulletin->id) }}"
                                                                        class="dropdown-item text-warning">
                                                                        <i class="feather-edit me-2"></i>Modifier
                                                                    </a>
                                                                @endif
                                                                <div class="dropdown-divider"></div>
                                                                <form
                                                                    action="{{ route('admin.bulletins.delete', $bulletin->id) }}"
                                                                    method="POST" class="d-inline">
                                                                    @csrf @method('DELETE')
                                                                    <button type="submit"
                                                                        class="dropdown-item text-danger"
                                                                        onclick="return confirm('Supprimer ce bulletin ?')">
                                                                        <i class="feather-trash-2 me-2"></i>Supprimer
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="11" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="feather-file-text fs-40 mb-3 d-block"></i>
                                                            <p class="mb-2 fw-semibold">Aucun bulletin trouvé</p>
                                                            <p class="fs-13 mb-0">Aucun bulletin ne correspond à vos
                                                                critères.</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if ($bulletins->hasPages())
                                <div class="card-footer">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div class="text-muted">
                                            Affichage de {{ $bulletins->firstItem() }} à {{ $bulletins->lastItem() }} sur
                                            {{ $bulletins->total() }} bulletins
                                        </div>
                                        <div>
                                            {{ $bulletins->appends(request()->query())->links('pagination::bootstrap-5') }}
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <!-- [ Tableau des bulletins ] end -->
                </div>

                <!-- [ Résumé statistique ] start -->
                <div class="row mt-4">
                    <div class="col-xxl-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title mb-3">Statistiques des bulletins</h5>
                                <div class="row">
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-primary rounded me-3">
                                                <i class="feather-file-text text-primary fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Total bulletins</p>
                                                <h4 class="mb-0">{{ $stats['total'] ?? 0 }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-success rounded me-3">
                                                <i class="feather-check-circle text-success fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Validés</p>
                                                <h4 class="mb-0">{{ $stats['valides'] ?? 0 }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-warning rounded me-3">
                                                <i class="feather-edit-2 text-warning fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">En brouillon</p>
                                                <h4 class="mb-0">{{ $stats['brouillons'] ?? 0 }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-info rounded me-3">
                                                <i class="feather-printer text-info fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Imprimés</p>
                                                <h4 class="mb-0">{{ $stats['imprimes'] ?? 0 }}</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-purple rounded me-3">
                                                <i class="feather-trending-up text-purple fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Moyenne générale</p>
                                                <h4 class="mb-0">
                                                    {{ number_format($stats['moyenne_generale'] ?? 0, 2) }}%</h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-2 col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-text avatar-md bg-soft-danger rounded me-3">
                                                <i class="feather-award text-danger fs-24"></i>
                                            </div>
                                            <div>
                                                <p class="mb-0 text-muted">Meilleur bulletin</p>
                                                <h4 class="mb-0">{{ number_format($stats['meilleur'] ?? 0, 2) }}%</h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Résumé statistique ] end -->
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

    <!-- ============ MODAL DE GÉNÉRATION GROUPÉE ============ -->
    <div class="modal fade" id="generationModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-layers me-2"></i>
                        Génération groupée de bulletins
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="generationForm">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label required-field">Période</label>
                            <select name="periode_id" id="generationPeriode" class="form-select" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach ($periodes ?? [] as $periode)
                                    <option value="{{ $periode->id }}">{{ $periode->periode }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label required-field">Classe</label>
                            <select name="classe_id" id="generationClasse" class="form-select" required>
                                <option value="">-- Sélectionner --</option>
                                @foreach ($classes ?? [] as $classe)
                                    <option value="{{ $classe->id }}">{{ $classe->nom_complet ?? $classe->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Type de bulletin</label>
                            <select name="type_bulletin" id="generationType" class="form-select">
                                <option value="periode">Périodique</option>
                                <option value="semestriel">Semestriel</option>
                                <option value="annuel">Annuel</option>
                            </select>
                        </div>
                        <div class="alert alert-info">
                            <i class="feather-info me-2"></i>
                            Les bulletins seront générés à partir des notes déjà saisies et validées.
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="btnGenerer">
                        <i class="feather-play-circle me-2"></i>Générer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE PRÉVISUALISATION ============ -->
    <div class="modal fade modal-preview" id="previewModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-eye me-2"></i>
                        Prévisualisation du bulletin
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="previewContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Chargement du bulletin...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" id="btnTelechargerPDF">
                        <i class="feather-download me-2"></i>Télécharger PDF
                    </button>
                    <button type="button" class="btn btn-info" id="btnImprimer">
                        <i class="feather-printer me-2"></i>Imprimer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ BOUTON FLOTTANT D'ACTIONS DE MASSE ============ -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <span class="fw-bold fs-6" id="selectedCountBadge">0 bulletin(s) sélectionné(s)</span>
                    </div>
                    <button type="button" class="btn-close" id="closeMassActionsFab"></button>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button type="button" id="massValidateBtn" class="btn btn-success flex-fill"
                        style="display: none;">
                        <i class="feather-check-circle me-2"></i>Valider (<span id="validateCount">0</span>)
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
                        Sélectionnez des bulletins pour les valider ou supprimer en masse
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- ============ MODAL DE CONFIRMATION SUPPRESSION MULTIPLE ============ -->
    <div class="modal fade" id="massDeleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer <strong id="massDeleteCount">0</strong> bulletin(s) ?</p>
                    <p class="text-danger mb-0">
                        <i class="feather-alert-triangle me-1"></i>
                        <small>Cette action est irréversible.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="massDeleteForm" method="POST" action="{{ route('admin.bulletins.delete.multiple') }}">
                        @csrf @method('DELETE')
                        <input type="hidden" name="ids" id="massDeleteIds">
                        <button type="submit" class="btn btn-danger">Supprimer</button>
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

            // ============ GÉNÉRATION GROUPÉE ============
            $('#btnGenerer').on('click', function() {
                const periodeId = $('#generationPeriode').val();
                const classeId = $('#generationClasse').val();
                const typeBulletin = $('#generationType').val();

                if (!periodeId || !classeId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Champs requis',
                        text: 'Veuillez sélectionner une période et une classe'
                    });
                    return;
                }

                Swal.fire({
                    title: 'Génération en cours...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });

                $.ajax({
                    url: '{{ route('admin.bulletins.generer') }}',
                    method: 'POST',
                    data: {
                        periode_id: periodeId,
                        classe_id: classeId,
                        type_bulletin: typeBulletin,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Succès',
                                text: response.message
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Erreur',
                                text: response.message
                            });
                        }
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: 'Une erreur est survenue'
                        });
                    }
                });
            });

            // ============ PRÉVISUALISATION ============
            let currentBulletinUrl = '';

            $('.preview-bulletin-btn').on('click', function() {
                currentBulletinUrl = $(this).data('url');
                const modal = new bootstrap.Modal(document.getElementById('previewModal'));

                $('#previewContent').html(`
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2">Chargement du bulletin...</p>
                    </div>
                `);
                modal.show();

                // Charger le PDF en iframe pour prévisualisation
                $('#previewContent').html(`
                    <iframe src="${currentBulletinUrl}?preview=1" 
                            style="width: 100%; height: 70vh; border: none;"
                            onload="this.style.height = this.contentWindow.document.body.scrollHeight + 'px'">
                    </iframe>
                `);
            });

            $('#btnTelechargerPDF').on('click', function() {
                if (currentBulletinUrl) {
                    window.open(currentBulletinUrl, '_blank');
                }
            });

            $('#btnImprimer').on('click', function() {
                if (currentBulletinUrl) {
                    const printWindow = window.open(currentBulletinUrl, '_blank');
                    printWindow.onload = function() {
                        printWindow.print();
                    };
                }
            });

            // ============ SÉLECTION DE MASSE ============
            const massActionsFab = $('#massActionsFab');
            const selectAllCheckbox = $('#selectAll');
            let selectedIds = [];

            function updateMassActions() {
                const checkedCheckboxes = $('.bulletin-checkbox:checked');
                const count = checkedCheckboxes.length;
                selectedIds = [];

                checkedCheckboxes.each(function() {
                    selectedIds.push($(this).val());
                });

                if (count > 0) {
                    let valides = 0;
                    checkedCheckboxes.each(function() {
                        if ($(this).data('statut') === 'edite') valides++;
                    });

                    $('#selectedCountBadge').text(count + ' bulletin(s) sélectionné(s)');
                    $('#deleteCount').text(count);

                    if (valides > 0) {
                        $('#massValidateBtn').show();
                        $('#validateCount').text(valides);
                    } else {
                        $('#massValidateBtn').hide();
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
                $('.bulletin-checkbox').prop('checked', $(this).prop('checked'));
                updateMassActions();
            });

            $(document).on('change', '.bulletin-checkbox', function() {
                const allChecked = $('.bulletin-checkbox:checked').length === $('.bulletin-checkbox')
                .length;
                selectAllCheckbox.prop('checked', allChecked);
                updateMassActions();
            });

            $('#clearSelectionBtn, #closeMassActionsFab').on('click', function() {
                $('.bulletin-checkbox').prop('checked', false);
                selectAllCheckbox.prop('checked', false);
                updateMassActions();
            });

            // ============ VALIDATION MULTIPLE ============
            $('#massValidateBtn').on('click', function() {
                if (selectedIds.length === 0) return;

                Swal.fire({
                    title: 'Confirmer',
                    text: `Valider ${selectedIds.length} bulletin(s) ?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider'
                }).then(result => {
                    if (result.isConfirmed) {
                        let processed = 0;
                        selectedIds.forEach(id => {
                            $.ajax({
                                url: '/admin/bulletins/' + id + '/valider',
                                method: 'POST',
                                data: {
                                    _token: '{{ csrf_token() }}'
                                },
                                complete: function() {
                                    processed++;
                                    if (processed === selectedIds.length) {
                                        location.reload();
                                    }
                                }
                            });
                        });
                    }
                });
            });

            // ============ SUPPRESSION MULTIPLE ============
            $('#massDeleteBtn').on('click', function() {
                if (selectedIds.length === 0) return;

                $('#massDeleteCount').text(selectedIds.length);
                $('#massDeleteIds').val(selectedIds.join(','));
                new bootstrap.Modal(document.getElementById('massDeleteModal')).show();
            });
        });
    </script>
@endpush
