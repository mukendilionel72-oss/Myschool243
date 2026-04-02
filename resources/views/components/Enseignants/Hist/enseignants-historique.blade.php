@extends('base')

@section('title')
    Historique des enseignants archivés - SchoolApp RDC
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .avatar-image-small {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            overflow: hidden;
            display: inline-block;
        }

        .avatar-text-small {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* ===== STYLES POUR PHOTOS 35px ===== */
        .avatar-image-small {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            overflow: hidden;
            display: inline-block;
        }

        .avatar-image-small img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .avatar-text-small {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 0.9rem;
            font-weight: 600;
        }

        /* ===== STYLES POUR MODAL RÉDUIT ===== */
        .modal-content {
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-body {
            max-height: 55vh;
            overflow-y: auto;
            padding-right: 15px;
        }

        .modal-dialog.modal-lg {
            max-width: 800px;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* ===== STYLES REPRIS DE LA VUE INDEX ===== */
        .avatar-text {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
        }

        .avatar-xs {
            width: 24px;
            height: 24px;
        }

        .avatar-sm {
            width: 32px;
            height: 32px;
        }

        .bg-warning {
            background-color: #f59e0b;
            color: white;
        }

        .bg-success {
            background-color: #10b981;
            color: white;
        }

        .bg-info {
            background-color: #3b82f6;
            color: white;
        }

        .card-header {
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            background-color: white;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
        }

        .card-header-action {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-header-btn {
            display: flex;
            gap: 0.25rem;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1);
        }

        .text-primary {
            color: #3454d1 !important;
        }

        .bg-soft-success {
            background-color: rgba(16, 185, 129, 0.1);
        }

        .text-success {
            color: #10b981 !important;
        }

        .bg-soft-warning {
            background-color: rgba(245, 158, 11, 0.1);
        }

        .text-warning {
            color: #f59e0b !important;
        }

        .bg-soft-danger {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .text-danger {
            color: #ef4444 !important;
        }

        .bg-soft-info {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .text-info {
            color: #3b82f6 !important;
        }

        .bg-soft-secondary {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .text-secondary {
            color: #6b7280 !important;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            font-size: 0.875rem;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2d46b8;
            border-color: #2d46b8;
        }

        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #0da271;
            border-color: #0da271;
        }

        .btn-outline-secondary {
            background-color: transparent;
            border-color: #6b7280;
            color: #6b7280;
        }

        .btn-outline-secondary:hover {
            background-color: #6b7280;
            color: white;
        }

        .btn-outline-danger {
            background-color: transparent;
            border-color: #ef4444;
            color: #ef4444;
        }

        .btn-outline-danger:hover {
            background-color: #ef4444;
            color: white;
        }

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
            height: 36px;
            vertical-align: middle;
        }

        .table td {
            padding: 0.4rem;
            vertical-align: middle;
            border-top: 1px solid #e5e7eb;
            height: 42px;
            max-height: 42px;
            overflow: hidden;
        }

        .table-bordered {
            border: 1px solid #e5e7eb;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .table-scroll-container {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .table-scroll-container::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }

        .table-scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .table-scroll-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .table-scroll-container thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f9fafb;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
        }

        .code-badge {
            font-family: monospace;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            background-color: #f1f5f9;
            border-radius: 4px;
            border-left: 3px solid #3454d1;
        }

        .stats-card {
            transition: all 0.2s;
            border: none;
            border-radius: 0.75rem;
        }

        .stats-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .expand-card {
            cursor: pointer;
            transition: all 0.2s;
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

        .badge.bg-soft-primary a,
        .badge.bg-soft-info a,
        .badge.bg-soft-success a,
        .badge.bg-soft-warning a {
            text-decoration: none;
        }

        .filtres-actifs {
            background-color: #f8fafc;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
        }

        /* Styles pour le modal des détails - Version complète */
        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #3454d1;
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 2px solid #3454d1;
        }

        .card.border-0 {
            box-shadow: none;
        }

        .border-end {
            border-right: 1px solid #dee2e6 !important;
        }

        .avatar-image-large img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .avatar-text-large {
            width: 80px;
            height: 80px;
            font-size: 32px;
            font-weight: 500;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .badge.fs-6 {
            font-size: 0.9rem !important;
            padding: 0.5rem 1rem;
        }

        code {
            background: #f8f9fa;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            color: #d63384;
            font-size: 0.875rem;
        }

        @media (max-width: 768px) {
            .table-scroll-container {
                min-width: 100%;
            }

            .btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
            }

            .modal-dialog.modal-lg {
                max-width: 95%;
                margin: 1rem auto;
            }

            .modal-content {
                max-height: 80vh;
            }

            .modal-body {
                max-height: 65vh;
            }
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title pt-2">
                        <h5 class="m-b-10 pb-2 d-flex align-items-center">
                            <i class="feather-archive me-2"></i>
                            Historique des enseignants archivés
                            <span class="badge bg-soft-info text-info ms-3">
                                {{ $enseignantsArchivees->total() ?? 0 }} archive(s)
                            </span>
                        </h5>
                        <p class="text-muted m-0">
                            <i class="feather-info me-1"></i>
                            Consultez et restaurez les enseignants archivés
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.enseignants.index') }}">Enseignants</a></li>
                        <li class="breadcrumb-item active">Historique</li>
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
                        <div class="card stats-card bg-soft-primary">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-primary text-white rounded-circle me-3">
                                        <i class="feather-archive fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['total'] ?? 0 }}</h2>
                                        <span class="text-muted">Total archives</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques par type de contrat -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stats-card bg-soft-warning">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-warning text-white rounded-circle me-3">
                                        <i class="feather-briefcase fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['par_contrat']->sum() ?? 0 }}</h2>
                                        <span class="text-muted">Par type contrat</span>
                                        <small class="d-block text-muted">
                                            @foreach ($stats['par_contrat'] ?? [] as $type => $count)
                                                <span
                                                    class="badge bg-soft-secondary text-secondary me-1">{{ $type }}:
                                                    {{ $count }}</span>
                                            @endforeach
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques par établissement -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stats-card bg-soft-success">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-success text-white rounded-circle me-3">
                                        <i class="feather-home fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ count($stats['par_etablissement'] ?? []) }}</h2>
                                        <span class="text-muted">Établissements</span>
                                        <small class="d-block text-muted">
                                            @foreach ($stats['par_etablissement'] ?? [] as $etab => $count)
                                                <span
                                                    class="badge bg-soft-secondary text-secondary me-1">{{ Str::limit($etab, 10) }}:
                                                    {{ $count }}</span>
                                            @endforeach
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Statistiques par mois -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stats-card bg-soft-info">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-info text-white rounded-circle me-3">
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $stats['par_mois']->sum() ?? 0 }}</h2>
                                        <span class="text-muted">Archivages (6 mois)</span>
                                        <small class="d-block text-muted">
                                            @foreach ($stats['par_mois'] ?? [] as $mois => $count)
                                                <span
                                                    class="badge bg-soft-secondary text-secondary me-1">{{ $mois }}:
                                                    {{ $count }}</span>
                                            @endforeach
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    <!-- ===== RECHERCHE ET FILTRES - STYLE INDEX ===== -->
                    <div class="col-12 mb-4">
                        <div class="card stretch stretch-full fade-in">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-search me-2"></i>
                                    Recherche et filtres
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.enseignants.historique') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form method="GET" action="{{ route('admin.enseignants.historique') }}" id="filterForm">
                                    <div class="row g-4">
                                        <!-- Recherche principale -->
                                        <div class="col-lg-4">
                                            <div class="position-relative">
                                                <label class="form-label fw-semibold">Rechercher une archive</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0">
                                                        <i class="feather-search text-muted"></i>
                                                    </span>
                                                    <input type="text" name="search" id="searchInput"
                                                        class="form-control border-start-0 ps-0"
                                                        placeholder="Nom, matricule, email, spécialité..."
                                                        value="{{ request('search') ?? '' }}" autocomplete="off">
                                                    @if (request('search'))
                                                        <a href="{{ route('admin.enseignants.historique', array_merge(request()->except(['search', 'page']))) }}"
                                                            class="btn btn-outline-secondary">
                                                            <i class="feather-x"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                <div id="autocompleteResults"
                                                    class="list-group position-absolute w-100 shadow"
                                                    style="z-index: 1000; max-height: 400px; overflow-y: auto; display: none; border-radius: 8px;">
                                                </div>
                                                <small class="text-muted mt-1 d-block">
                                                    <i class="feather-info me-1"></i>
                                                    Tapez au moins 2 caractères
                                                </small>
                                            </div>
                                        </div>

                                        <!-- Filtres rapides -->
                                        <div class="col-lg-8">
                                            <label class="form-label fw-semibold">Filtres rapides</label>
                                            <div class="d-flex gap-2 flex-wrap">
                                                <select name="etablissement_id" class="form-select"
                                                    style="width: auto; min-width: 150px;">
                                                    <option value="">Tous établissements</option>
                                                    @foreach ($etablissements ?? [] as $etab)
                                                        <option value="{{ $etab->id }}"
                                                            {{ request('etablissement_id') == $etab->id ? 'selected' : '' }}>
                                                            {{ $etab->sigle ?? $etab->nom }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <select name="type_contrat" class="form-select"
                                                    style="width: auto; min-width: 130px;">
                                                    <option value="">Tous contrats</option>
                                                    @foreach ($typesContrat ?? [] as $type)
                                                        <option value="{{ $type }}"
                                                            {{ request('type_contrat') == $type ? 'selected' : '' }}>
                                                            {{ $type }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <select name="annee_scolaire_id" class="form-select"
                                                    style="width: auto; min-width: 130px;">
                                                    <option value="">Toutes années</option>
                                                    @foreach ($academicYears ?? [] as $year)
                                                        <option value="{{ $year->id }}"
                                                            {{ request('annee_scolaire_id') == $year->id ? 'selected' : '' }}>
                                                            {{ $year->annee ?? ($year->code ?? $year->id) }}
                                                        </option>
                                                    @endforeach
                                                </select>

                                                <button type="submit" class="btn btn-primary">
                                                    <i class="feather-filter me-2"></i>Appliquer
                                                </button>
                                                <a href="{{ route('admin.enseignants.historique') }}"
                                                    class="btn btn-soft-secondary text-dark">
                                                    <i class="feather-rotate-ccw me-2"></i>Réinitialiser
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </form>

                                <!-- Filtres actifs -->
                                @if (request()->anyFilled(['search', 'etablissement_id', 'type_contrat', 'annee_scolaire_id']))
                                    <div class="filtres-actifs mt-3">
                                        <div class="d-flex align-items-center flex-wrap gap-2">
                                            <span class="fw-semibold me-2">Filtres actifs:</span>

                                            @if (request('search'))
                                                <span class="badge bg-soft-primary text-primary p-2">
                                                    <i class="feather-search me-1"></i>
                                                    Recherche: "{{ request('search') }}"
                                                    <a href="{{ route('admin.enseignants.historique', request()->except(['search', 'page'])) }}"
                                                        class="ms-2 text-primary">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('etablissement_id'))
                                                @php $etab = $etablissements->find(request('etablissement_id')); @endphp
                                                <span class="badge bg-soft-success text-success p-2">
                                                    <i class="feather-home me-1"></i>
                                                    Établissement: {{ $etab->nom ?? request('etablissement_id') }}
                                                    <a href="{{ route('admin.enseignants.historique', request()->except(['etablissement_id', 'page'])) }}"
                                                        class="ms-2 text-success">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('type_contrat'))
                                                <span class="badge bg-soft-warning text-warning p-2">
                                                    <i class="feather-briefcase me-1"></i>
                                                    Contrat: {{ request('type_contrat') }}
                                                    <a href="{{ route('admin.enseignants.historique', request()->except(['type_contrat', 'page'])) }}"
                                                        class="ms-2 text-warning">
                                                        <i class="feather-x"></i>
                                                    </a>
                                                </span>
                                            @endif

                                            @if (request('annee_scolaire_id'))
                                                <span class="badge bg-soft-info text-info p-2">
                                                    <i class="feather-calendar me-1"></i>
                                                    Année:
                                                    {{ $academicYears->find(request('annee_scolaire_id'))->annee ?? request('annee_scolaire_id') }}
                                                    <a href="{{ route('admin.enseignants.historique', request()->except(['annee_scolaire_id', 'page'])) }}"
                                                        class="ms-2 text-info">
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

                    <!-- [ Tableau des archives ] start -->
                    <div class="col-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-archive me-2"></i>
                                    Enseignants archivés
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('admin.enseignants.export') }}?type=historique"
                                                class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()"
                                                class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                @if ($enseignantsArchivees->isEmpty())
                                    <div class="text-center py-5">
                                        <div class="mb-3">
                                            <i class="feather-archive fs-40 text-muted"></i>
                                        </div>
                                        <h6 class="fw-semibold mb-2">Aucun enseignant archivé</h6>
                                        <p class="text-muted mb-3">Les enseignants désactivés ou archivés apparaîtront ici.
                                        </p>
                                        <a href="{{ route('admin.enseignants.index') }}" class="btn btn-primary btn-sm">
                                            <i class="feather-arrow-left me-2"></i>Retour aux enseignants
                                        </a>
                                    </div>
                                @else
                                    <div class="table-scroll-container">
                                        <table class="table table-hover mb-0">
                                            <thead class="table-light">
                                                <tr>
                                                    <th width="50">#</th>
                                                    <th>Photo</th>
                                                    <th>Nom complet</th>
                                                    <th>Matricule</th>
                                                    <th>Sexe</th>
                                                    <th>Téléphone</th>
                                                    <th>Email</th>
                                                    <th>Type contrat</th>
                                                    <th>Établissement</th>
                                                    <th>Année scolaire</th>
                                                    <th>Date archivage</th>
                                                    <th class="text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($enseignantsArchivees as $index => $enseignant)
                                                    <tr>
                                                        <td>{{ $enseignantsArchivees->firstItem() + $index }}</td>
                                                        <td>
                                                            @if ($enseignant->photo_url)
                                                                <div
                                                                    style="width: 35px; height: 35px; border-radius: 50%; overflow: hidden; display: inline-block;">
                                                                    <img src="{{ Storage::url($enseignant->photo_url) }}"
                                                                        alt="{{ $enseignant->nom_complet }}"
                                                                        style="width: 100%; height: 100%; object-fit: cover;">
                                                                </div>
                                                            @else
                                                                <div
                                                                    style="width: 35px; height: 35px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(52, 84, 209, 0.1); color: #3454d1; font-size: 0.9rem; font-weight: 600;">
                                                                    {{ substr($enseignant->nom_complet, 0, 1) }}
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="fw-bold">{{ $enseignant->nom_complet }}</span>
                                                            @if ($enseignant->specialite)
                                                                <br><small
                                                                    class="text-muted">{{ $enseignant->specialite }}</small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <span class="code-badge">{{ $enseignant->matricule }}</span>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-soft-secondary text-secondary">
                                                                {{ $enseignant->sexe == 'M' ? 'M' : 'F' }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $enseignant->telephone }}</td>
                                                        <td>
                                                            <small>{{ Str::limit($enseignant->email, 15) }}</small>
                                                        </td>
                                                        <td>
                                                            <span class="badge bg-soft-info text-info">
                                                                {{ $enseignant->type_contrat ?? 'N/A' }}
                                                            </span>
                                                        </td>
                                                        <td>{{ $enseignant->etablissement->nom ?? 'N/A' }}</td>
                                                        <td>{{ $enseignant->annee_scolaire->annee ?? 'N/A' }}</td>
                                                        <td>
                                                            @if ($enseignant->updated_at)
                                                                {{ $enseignant->updated_at->format('d/m/Y H:i') }}
                                                            @else
                                                                {{ $enseignant->created_at->format('d/m/Y') }}
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <div class="d-flex gap-1 justify-content-center">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-info view-details"
                                                                    style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;"
                                                                    title="Voir détails"
                                                                    onclick="loadEnseignantDetails({{ $enseignant->id }})">
                                                                    <i class="feather-eye" style="font-size: 0.9rem;"></i>
                                                                </button>
                                                                <form
                                                                    action="{{ route('admin.enseignants.reactiver', $enseignant->id) }}"
                                                                    method="POST" class="d-inline restore-form">
                                                                    @csrf
                                                                    @method('PUT')
                                                                    <button type="submit" class="btn btn-sm btn-success"
                                                                        style="width: 32px; height: 32px; padding: 0; display: inline-flex; align-items: center; justify-content: center; border-radius: 4px;"
                                                                        title="Réactiver">
                                                                        <i class="feather-refresh-cw"
                                                                            style="font-size: 0.9rem;"></i>
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Pagination -->
                                    @if ($enseignantsArchivees->hasPages())
                                        <div class="card-footer">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="text-muted">
                                                    Affichage de {{ $enseignantsArchivees->firstItem() }} à
                                                    {{ $enseignantsArchivees->lastItem() }} sur
                                                    {{ $enseignantsArchivees->total() }} archives
                                                </div>
                                                <div>
                                                    {{ $enseignantsArchivees->appends(request()->query())->links('pagination::bootstrap-5') }}
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Tableau des archives ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </main>

    <!-- MODAL DÉTAILS ENSEIGNANT -->
    <div class="modal fade" id="enseignantDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-user me-2"></i>Détails de l'enseignant
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="enseignantDetailsContent">
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Chargement des informations...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i>Fermer
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            // ===== INITIALISATION DES TOOLTIPS =====
            $('[data-bs-toggle="tooltip"]').tooltip();

            // ===== EXPAND/CARD =====
            $('.expand-card').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // ===== AUTOCOMPLÉTION =====
            let searchTimeout;
            const searchInput = $('#searchInput');
            const autocompleteResults = $('#autocompleteResults');

            searchInput.on('input', function() {
                const term = $(this).val().trim();
                clearTimeout(searchTimeout);

                if (term.length < 2) {
                    autocompleteResults.hide();
                    return;
                }

                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route('admin.enseignants.search.archive') }}', // ✅ NOUVELLE ROUTE
                        method: 'GET',
                        data: {
                            q: term,
                            etablissement_id: $('[name="etablissement_id"]')
                            .val() // Si vous voulez filtrer par établissement
                        },
                        success: function(data) {
                            displayAutocompleteResults(data);
                        },
                        error: function() {
                            autocompleteResults.hide();
                        }
                    });
                }, 300);
            });

            function displayAutocompleteResults(results) {
                if (results.length === 0) {
                    autocompleteResults.html(`
                        <div class="list-group-item text-center text-muted">
                            <i class="feather-search me-2"></i>Aucune archive trouvée
                        </div>
                    `).show();
                    return;
                }

                let html = '';
                results.forEach(function(enseignant) {
                    html += `
                        <a href="{{ route('admin.enseignants.historique') }}?search=${encodeURIComponent(enseignant.nom_complet)}" 
                           class="list-group-item list-group-item-action d-flex align-items-center">
                            <div class="flex-shrink-0">
                              ${enseignant.photo_url ? 
    `<div style="width: 28px; height: 28px; border-radius: 50%; overflow: hidden; display: inline-block;">
            <img src="${enseignant.photo_url}" alt="${enseignant.nom_complet}" style="width: 100%; height: 100%; object-fit: cover;">
        </div>` : 
    `<div style="width: 28px; height: 28px; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; background-color: rgba(52, 84, 209, 0.1); color: #3454d1; font-size: 0.8rem; font-weight: 600;">
            ${enseignant.nom_complet ? enseignant.nom_complet.charAt(0).toUpperCase() : 'E'}
        </div>`
}
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <strong>${enseignant.nom_complet}</strong>
                                    <small class="text-muted">
                                       <span class="badge bg-soft-info text-info">${enseignant.matricule || 'N/A'}</span>
                                    </small>
                                </div>
                                <small class="text-muted d-block">
                                    <i class="feather-phone me-1"></i>${enseignant.telephone || ''}
                                    <i class="feather-home ms-2 me-1"></i>${enseignant.etablissement || ''}
                                </small>
                            </div>
                        </a>
                    `;
                });

                autocompleteResults.html(html).show();
            }

            // Fermer l'autocomplétion
            $(document).on('click', function(e) {
                if (!$(e.target).closest('#searchInput, #autocompleteResults').length) {
                    autocompleteResults.hide();
                }
            });

            // ===== RESTAURATION (RÉACTIVATION) =====
            $('.restore-form').on('submit', function(e) {
                e.preventDefault();
                const form = this;
                Swal.fire({
                    title: 'Réactiver cet enseignant ?',
                    text: 'L\'enseignant sera à nouveau actif dans le système.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, réactiver',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // ===== NOTIFICATIONS =====
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Succès !',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 3000,
                    toast: true,
                    position: 'top-end'
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: '{{ session('error') }}',
                    confirmButtonColor: '#dc3545'
                });
            @endif

            @if (session('info'))
                Swal.fire({
                    icon: 'info',
                    title: 'Information',
                    text: '{{ session('info') }}',
                    confirmButtonColor: '#3b82f6'
                });
            @endif
        });

        // ===== CHARGER LES DÉTAILS DE L'ENSEIGNANT DANS LE MODAL =====
        function loadEnseignantDetails(enseignantId) {
            const modal = new bootstrap.Modal(document.getElementById('enseignantDetailsModal'));
            const contentDiv = document.getElementById('enseignantDetailsContent');

            // Afficher le chargement
            contentDiv.innerHTML = `
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Chargement...</span>
                    </div>
                    <p class="mt-2 text-muted">Chargement des informations...</p>
                </div>
            `;

            modal.show();

            // Requête AJAX pour récupérer les détails
            fetch('/admin/enseignants/details/' + enseignantId, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        contentDiv.innerHTML = generateEnseignantDetailsHtml(data.enseignant);
                    } else {
                        contentDiv.innerHTML = `
                        <div class="alert alert-danger m-3">
                            <i class="feather-alert-triangle me-2"></i>
                            Erreur: ${data.message || 'Impossible de charger les détails'}
                        </div>
                    `;
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    contentDiv.innerHTML = `
                    <div class="alert alert-danger m-3">
                        <i class="feather-alert-triangle me-2"></i>
                        Erreur lors du chargement des données
                    </div>
                `;
                });
        }

        // ===== GÉNÉRER LE HTML DES DÉTAILS DE L'ENSEIGNANT =====
        function generateEnseignantDetailsHtml(enseignant) {
            // Déterminer la photo ou l'initiale
            const photoHtml = enseignant.photo_url ?
                `<img src="${enseignant.photo_url}" alt="${enseignant.nom_complet}" class="img-fluid rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">` :
                `<div class="avatar-text bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 80px; height: 80px; font-size: 32px;">
                    ${enseignant.nom_complet ? enseignant.nom_complet.charAt(0).toUpperCase() : 'E'}
                </div>`;

            // Couleur du statut
            const statutColors = {
                'actif': 'success',
                'conge': 'warning',
                'ancien': 'secondary',
                'archive': 'danger'
            };
            const statutColor = statutColors[enseignant.statut] || 'secondary';

            // Sexe
            const sexeText = enseignant.sexe === 'M' ? 'Masculin' : (enseignant.sexe === 'F' ? 'Féminin' : 'Non spécifié');

            // Mode de paiement
            const modePaiementMap = {
                'banque': 'Banque/Virement',
                'mobile_money': 'Mobile Money',
                'cash': 'Espèces/Cash'
            };
            const modePaiement = modePaiementMap[enseignant.mode_paiement] || enseignant.mode_paiement || 'Non spécifié';

            // Contenu du compte utilisateur
            const compteHtml = enseignant.utilisateur ? `
                <div class="row">
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Nom d'utilisateur</strong>
                            <code>${enseignant.utilisateur.username}</code>
                        </p>
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Email</strong>
                            ${enseignant.utilisateur.email || 'Non spécifié'}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Téléphone</strong>
                            ${enseignant.utilisateur.telephone || 'Non spécifié'}
                        </p>
                        <p class="mb-3">
                            <strong class="d-block text-muted mb-1">Date de création</strong>
                            ${enseignant.utilisateur.date_creation_formatee || 'Non spécifiée'}
                        </p>
                    </div>
                </div>
                <div class="alert alert-warning mt-3 mb-0">
                    <div class="d-flex align-items-center">
                        <i class="feather-alert-triangle me-3 fs-4"></i>
                        <div>
                            <strong>Mot de passe par défaut:</strong> 
                            <code class="ms-2">Password123!</code>
                            <p class="mb-0 mt-1 small">L'enseignant devra changer son mot de passe à la première connexion.</p>
                        </div>
                    </div>
                </div>
            ` : `
                <div class="text-center py-4">
                    <div class="avatar-text bg-secondary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 64px; height: 64px; font-size: 24px;">
                        <i class="feather-user-x"></i>
                    </div>
                    <h5 class="mb-2">Aucun compte utilisateur</h5>
                    <p class="text-muted mb-3">Cet enseignant n'a pas encore de compte utilisateur.</p>
                </div>
            `;

            return `
                <div class="container-fluid">
                    <!-- En-tête -->
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="avatar-image-large me-3">
                                    ${photoHtml}
                                </div>
                                <div>
                                    <h4 class="mb-1">${enseignant.nom_complet || 'Non spécifié'}</h4>
                                    <p class="text-muted mb-0">
                                        <strong>Matricule:</strong> ${enseignant.matricule || 'N/A'}
                                    </p>
                                    <p class="text-muted mb-0">
                                        <strong>Spécialité:</strong> ${enseignant.specialite || 'Non spécifiée'}
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <span class="badge bg-${statutColor} fs-6 p-2">
                                ${enseignant.statut === 'actif' ? 'Actif' : 
                                  (enseignant.statut === 'conge' ? 'En congé' : 
                                   (enseignant.statut === 'ancien' ? 'Ancien' : 
                                    (enseignant.statut === 'archive' ? 'Archivé' : enseignant.statut)))}
                            </span>
                        </div>
                    </div>

                    <!-- Onglets -->
                    <ul class="nav nav-tabs mb-3" id="detailsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-perso-tab" data-bs-toggle="tab" data-bs-target="#info-perso" type="button" role="tab">
                                <i class="feather-user me-2"></i>Informations personnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="info-pro-tab" data-bs-toggle="tab" data-bs-target="#info-pro" type="button" role="tab">
                                <i class="feather-briefcase me-2"></i>Informations professionnelles
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="compte-tab" data-bs-toggle="tab" data-bs-target="#compte" type="button" role="tab">
                                <i class="feather-lock me-2"></i>Compte utilisateur
                            </button>
                        </li>
                    </ul>
                    
                    <div class="tab-content" id="detailsTabContent">
                        <!-- Onglet 1: Informations personnelles -->
                        <div class="tab-pane fade show active" id="info-perso" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-user me-2 text-primary"></i>État civil
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Sexe</strong>
                                                ${sexeText}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Date de naissance</strong>
                                                ${enseignant.date_naissance_formatee || 'Non spécifiée'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Lieu de naissance</strong>
                                                ${enseignant.lieu_naissance || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Nationalité</strong>
                                                ${enseignant.nationalite || 'Non spécifiée'}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-phone me-2 text-primary"></i>Coordonnées
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Téléphone</strong>
                                                ${enseignant.telephone || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Email</strong>
                                                ${enseignant.email || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Adresse</strong>
                                                ${enseignant.adresse || 'Non spécifiée'}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Contact d'urgence -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="bg-light p-3 rounded">
                                                <h6 class="mb-3">
                                                    <i class="feather-alert-circle me-2 text-danger"></i>Contact d'urgence
                                                </h6>
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Nom:</strong> ${enseignant.contact_urgence_nom || 'Non spécifié'}
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Téléphone:</strong> ${enseignant.contact_urgence_tel || 'Non spécifié'}
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    ${enseignant.observations ? `
                                            <div class="row mt-3">
                                                <div class="col-12">
                                                    <div class="alert alert-info mb-0">
                                                        <i class="feather-info me-2"></i>
                                                        <strong>Observations:</strong>
                                                        <p class="mb-0 mt-1">${enseignant.observations}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        ` : ''}
                                </div>
                            </div>
                        </div>
                        
                        <!-- Onglet 2: Informations professionnelles -->
                        <div class="tab-pane fade" id="info-pro" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6 border-end">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-book-open me-2 text-primary"></i>Formation
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Diplôme</strong>
                                                ${enseignant.diplome || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Spécialité</strong>
                                                ${enseignant.specialite || 'Non spécifiée'}
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <h5 class="card-title mb-3">
                                                <i class="feather-briefcase me-2 text-primary"></i>Contrat
                                            </h5>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Type de contrat</strong>
                                                ${enseignant.type_contrat || 'Non spécifié'}
                                            </p>
                                            <p class="mb-3">
                                                <strong class="d-block text-muted mb-1">Date d'embauche</strong>
                                                ${enseignant.date_embauche_formatee || 'Non spécifiée'}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Rémunération -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <div class="bg-light p-3 rounded">
                                                <h6 class="mb-3">
                                                    <i class="feather-dollar-sign me-2 text-success"></i>Rémunération
                                                </h6>
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Salaire de base:</strong> 
                                                            <span class="fw-bold text-success">${new Intl.NumberFormat('fr-CD').format(enseignant.salaire_base || 0)}</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Devise:</strong> 
                                                            <span>${enseignant.devise || 'FC'}</span>
                                                        </p>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <p class="mb-2">
                                                            <strong class="text-muted">Mode de paiement:</strong> 
                                                            <span>${modePaiement}</span>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Affectation -->
                                    <div class="row mt-3">
                                        <div class="col-12">
                                            <h6 class="mb-3">
                                                <i class="feather-home me-2 text-primary"></i>Affectation
                                            </h6>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p class="mb-2">
                                                        <strong class="text-muted">Établissement:</strong> 
                                                        <span>${enseignant.etablissement || 'Non spécifié'}</span>
                                                    </p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p class="mb-2">
                                                        <strong class="text-muted">Année scolaire:</strong> 
                                                        <span>${enseignant.annee_scolaire || 'Non spécifiée'}</span>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Onglet 3: Compte utilisateur -->
                        <div class="tab-pane fade" id="compte" role="tabpanel">
                            <div class="card border-0">
                                <div class="card-body">
                                    ${compteHtml}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        }
    </script>
@endpush
