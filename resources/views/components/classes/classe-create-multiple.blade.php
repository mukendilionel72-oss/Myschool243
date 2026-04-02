@extends('base')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple de Classes - SchoolApp RDC
    @else
        Création Multiple de Classes - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ===== STYLES PRINCIPAUX ===== */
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

        .nav-tabs {
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }

        .nav-tabs .nav-link {
            border: 1px solid transparent;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
            color: #6b7280;
            padding: 0.6rem 1.2rem;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s;
            background-color: transparent;
        }

        .nav-tabs .nav-link:hover {
            border-color: #e5e7eb #e5e7eb #dee2e6;
            color: #3454d1;
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: white;
            border-color: #e5e7eb #e5e7eb #fff;
        }

        .tab-pane {
            padding: 1rem 0;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .form-control,
        .form-select {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3454d1;
            box-shadow: 0 0 0 3px rgba(52, 84, 209, 0.1);
            outline: none;
        }

        .required-field::after {
            content: " *";
            color: #ef4444;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
            font-size: 0.85rem;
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

        .btn-secondary {
            background-color: #6b7280;
            border-color: #6b7280;
            color: white;
        }

        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
        }

        .info-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 0.5rem;
            padding: 1rem 1.25rem;
            margin-bottom: 1.25rem;
        }

        .info-card h6 {
            color: #374151;
            margin-bottom: 0.75rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e9ecef;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .alert {
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            font-size: 0.8rem;
        }

        .alert-info {
            background-color: #dbeafe;
            border-color: #93c5fd;
            color: #1e40af;
        }

        .alert-light {
            background-color: #f9fafb;
            border-color: #e5e7eb;
            color: #374151;
        }

        /* ===== TABLEAU RESPONSIVE AVEC SCROLL HORIZONTAL ===== */
        .table-responsive-wrapper {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
        }

        .table-responsive-wrapper table {
            min-width: 900px;
            width: 100%;
            margin-bottom: 0;
            font-size: 0.75rem;
        }

        .table-responsive-wrapper::-webkit-scrollbar {
            height: 6px;
        }

        .table-responsive-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .table-responsive-wrapper::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
        }

        .table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            font-size: 0.7rem;
            padding: 0.5rem 0.5rem;
            white-space: nowrap;
            vertical-align: middle;
        }

        .table td {
            padding: 0.4rem 0.5rem;
            vertical-align: middle;
            white-space: nowrap;
        }

        .table input.form-control-xs,
        .table select.form-select-xs {
            font-size: 0.7rem !important;
            padding: 0.2rem 0.3rem !important;
            height: 28px !important;
            width: 100% !important;
            min-width: 100px;
        }

        /* Colonnes */
        .col-nom {
            min-width: 150px;
        }

        .col-niveau {
            min-width: 120px;
        }

        .col-option-section {
            min-width: 200px;
        }

        .col-lettre {
            min-width: 70px;
        }

        .col-effectif {
            min-width: 80px;
        }

        .col-actions {
            min-width: 100px;
        }

        .action-buttons {
            display: flex;
            gap: 0.3rem;
            justify-content: center;
            flex-wrap: nowrap;
        }

        .btn-action {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-action-duplicate {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .btn-action-duplicate:hover {
            background-color: #a7f3d0;
            transform: translateY(-1px);
        }

        .btn-action-delete {
            background-color: #fee2e2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .btn-action-delete:hover {
            background-color: #fecaca;
            transform: translateY(-1px);
        }

        .mode-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.6rem;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 0.75rem;
        }

        .mode-creation {
            background-color: #10b981;
            color: white;
        }

        .mode-edition {
            background-color: #3454d1;
            color: white;
        }

        .valid-row {
            background-color: rgba(25, 135, 84, 0.05) !important;
        }

        .invalid-field {
            border-color: #dc3545 !important;
            background-color: rgba(220, 53, 69, 0.05);
        }

        .valid-field {
            border-color: #198754 !important;
            background-color: rgba(25, 135, 84, 0.05);
        }

        .empty-table-message {
            text-align: center;
            padding: 2rem;
            background-color: #f9fafb;
            border-radius: 0.5rem;
            color: #6b7280;
        }

        .empty-table-message i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
            color: #9ca3af;
        }

        .empty-table-message h6 {
            font-size: 0.9rem;
            margin-bottom: 0.25rem;
        }

        .empty-table-message p {
            font-size: 0.8rem;
        }

        .fade-in {
            animation: fadeIn 0.2s ease-in-out;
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

        @media (max-width: 768px) {
            .nav-tabs .nav-link {
                padding: 0.4rem 0.8rem;
                font-size: 0.75rem;
            }

            .card-header {
                padding: 0.75rem 1rem;
            }

            .card-title {
                font-size: 1rem;
            }

            .btn {
                padding: 0.35rem 0.7rem;
                font-size: 0.75rem;
            }

            .info-card {
                padding: 0.75rem 1rem;
            }

            .info-card h6 {
                font-size: 0.8rem;
            }

            .form-label {
                font-size: 0.75rem;
            }

            .form-control,
            .form-select {
                font-size: 0.75rem;
                padding: 0.4rem 0.6rem;
            }

            .mode-indicator {
                font-size: 0.6rem;
                padding: 0.15rem 0.5rem;
            }

            .table-responsive-wrapper table {
                min-width: 750px;
            }

            .table th,
            .table td {
                font-size: 0.65rem;
                padding: 0.3rem 0.4rem;
            }

            .table input.form-control-xs,
            .table select.form-select-xs {
                font-size: 0.65rem !important;
                padding: 0.15rem 0.25rem !important;
                height: 26px !important;
                min-width: 80px;
            }

            .btn-action {
                width: 24px;
                height: 24px;
                font-size: 0.65rem;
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
                        <h5 class="m-b-10 pb-2 d-flex align-items-center flex-wrap">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modification Multiple de Classes
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($classes ?? []) }} classes)
                                </span>
                            @else
                                Création Multiple de Classes
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> MODE CRÉATION
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0 small">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modifier plusieurs classes
                            @else
                                Créer une ou plusieurs classes
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}">Classes</a></li>
                        @if (isset($isMassEdit) && $isMassEdit)
                            <li class="breadcrumb-item active">Modification multiple</li>
                        @else
                            <li class="breadcrumb-item active">Création multiple</li>
                        @endif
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
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        <i class="feather-edit me-2"></i>Formulaire de modification
                                    @else
                                        <i class="feather-layers me-2"></i>Formulaire de création
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            <a href="{{ route('admin.classes.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-3 p-md-4">
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                                        <i class="feather-check-circle me-2"></i>
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
                                        <i class="feather-alert-triangle me-2"></i>
                                        <ul class="mb-0 mt-1 ps-3">
                                            @foreach ($errors->all() as $error)
                                                <li class="small">{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if (isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-3 py-2">
                                        <div class="d-flex align-items-center">
                                            <i class="feather-info fs-5 text-info me-2"></i>
                                            <div>
                                                <p class="mb-0 small">Modification de
                                                    <strong>{{ count($classes ?? []) }} classes</strong></p>
                                                <p class="mb-0 small text-warning">Établissement et année non modifiables.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Onglets -->
                                <ul class="nav nav-tabs" id="classesTabs" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link {{ !isset($isMassEdit) ? 'active' : '' }}" id="general-tab"
                                            data-bs-toggle="tab" data-bs-target="#general" type="button">
                                            <i class="feather-settings me-1"></i> Général
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link {{ isset($isMassEdit) ? 'active' : '' }}" id="classes-tab"
                                            data-bs-toggle="tab" data-bs-target="#classes" type="button">
                                            <i class="feather-{{ isset($isMassEdit) ? 'edit' : 'layers' }} me-1"></i> Classes
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="classesTabsContent">
                                    <!-- ===== ONGLET 1 : GÉNÉRAL ===== -->
                                    <div class="tab-pane fade {{ !isset($isMassEdit) ? 'show active' : '' }}"
                                        id="general" role="tabpanel">
                                        <form id="generalForm">
                                            @csrf
                                            <div class="info-card">
                                                <h6><i class="feather-home me-2"></i>Établissement & Année scolaire</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label required-field">Établissement</label>
                                                        <select name="etablissement_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            <option value="">-- Sélectionner --</option>
                                                            @foreach ($etablissements as $etab)
                                                                @php
                                                                    $selectedValue = old(
                                                                        'etablissement_id',
                                                                        $etablissement_id ??
                                                                            ($firstClasse->etablissement_id ??
                                                                                (auth()->user()->personne
                                                                                    ->etablissement_id ??
                                                                                    '')),
                                                                    );
                                                                @endphp
                                                                <option value="{{ $etab->id }}"
                                                                    {{ $selectedValue == $etab->id ? 'selected' : '' }}>
                                                                    {{ $etab->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if (isset($isMassEdit))
                                                            <input type="hidden" name="etablissement_id"
                                                                value="{{ $etablissement_id ?? ($firstClasse->etablissement_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label required-field">Année scolaire</label>
                                                        <select name="annee_scolaire_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            @foreach ($academicYears as $year)
                                                                @php
                                                                    $selectedYear = old(
                                                                        'annee_scolaire_id',
                                                                        $annee_scolaire_id ??
                                                                            ($firstClasse->annee_scolaire_id ??
                                                                                ($currentAcademicYear->id ?? '')),
                                                                    );
                                                                @endphp
                                                                <option value="{{ $year->id }}"
                                                                    {{ $selectedYear == $year->id ? 'selected' : '' }}>
                                                                    {{ $year->annee ?? $year->annee_scolaire }}
                                                                    @if ($year->statut == 'en_cours')
                                                                        (En cours)
                                                                    @endif
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if (isset($isMassEdit))
                                                            <input type="hidden" name="annee_scolaire_id"
                                                                value="{{ $annee_scolaire_id ?? ($firstClasse->annee_scolaire_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary" onclick="goToClassesTab()">
                                                <i class="feather-arrow-right me-2"></i> SUIVANT
                                            </button>
                                        </div>
                                    </div>

                                    <!-- ===== ONGLET 2 : CLASSES ===== -->
                                    <div class="tab-pane fade {{ isset($isMassEdit) ? 'show active' : '' }}"
                                        id="classes" role="tabpanel">
                                        <form id="multipleClassesForm" method="POST"
                                            action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.classes.update.multiple') : route('admin.classes.store.multiple') }}">
                                            @csrf
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                @method('PUT')
                                            @endif

                                            <input type="hidden" name="etablissement_id" id="etablissement_id_input">
                                            <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input">

                                            <!-- Légende -->
                                            <div class="alert alert-info py-2 mb-3">
                                                <div class="row text-center small g-1">
                                                    <div class="col-3"><i class="feather-tag me-1"></i> Nom de la classe
                                                    </div>
                                                    <div class="col-2"><i class="feather-book me-1"></i> Niveau</div>
                                                    <div class="col-3"><i class="feather-layers me-1"></i> Option : Section
                                                    </div>
                                                    <div class="col-1"><i class="feather-type me-1"></i> Lettre</div>
                                                    <div class="col-1"><i class="feather-users me-1"></i> Effectif</div>
                                                    <div class="col-2"><i class="feather-settings me-1"></i> Actions</div>
                                                </div>
                                            </div>

                                            <!-- Récapitulatif -->
                                            <div class="info-card py-2 mb-3">
                                                <div class="row small text-center g-2">
                                                    <div class="col-md-6"><strong>Établissement :</strong> <span
                                                            id="recap-etablissement">-</span></div>
                                                    <div class="col-md-6"><strong>Année :</strong> <span
                                                            id="recap-annee">-</span></div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0 small fw-semibold">
                                                    @if (isset($isMassEdit) && $isMassEdit)
                                                        <i class="feather-edit me-1"></i>Classes à modifier
                                                    @else
                                                        <i class="feather-layers me-1"></i>Liste des classes
                                                    @endif
                                                </h6>
                                                @if (!isset($isMassEdit))
                                                    <button type="button" class="btn btn-success btn-sm py-1 px-2"
                                                        onclick="addNewClasseRow()">
                                                        <i class="feather-plus me-1"></i> Ajouter
                                                    </button>
                                                @endif
                                            </div>

                                            <!-- TABLEAU RESPONSIVE -->
                                            <div class="table-responsive-wrapper">
                                                <table class="table table-bordered mb-0" id="classesTable">
                                                    <thead>
                                                        32
                                                            <th class="col-nom">Nom *</th>
                                                            <th class="col-niveau">Niveau *</th>
                                                            <th class="col-option-section">Option : Section</th>
                                                            <th class="col-lettre">Lettre</th>
                                                            <th class="col-effectif">Effectif max</th>
                                                            <th class="col-actions">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="classesTableBody">
                                                    </tbody>
                                                </table>
                                                @if (!isset($isMassEdit))
                                                    <div id="emptyTableMessage" class="empty-table-message">
                                                        <i class="feather-book-open"></i>
                                                        <h6>Aucune classe</h6>
                                                        <p>Cliquez sur "Ajouter" pour commencer</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Feedback -->
                                            <div class="alert alert-light border py-2 my-2">
                                                <div class="row text-center small g-0">
                                                    @if (isset($isMassEdit))
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted">Classes</span>
                                                            <span class="fw-bold d-block text-primary"
                                                                id="feedback-total">{{ count($classes ?? []) }}</span>
                                                        </div>
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted">Valides</span>
                                                            <span class="fw-bold d-block text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-4">
                                                            <span class="text-muted">Modifications</span>
                                                            <span class="fw-bold d-block text-warning"
                                                                id="feedback-modifications">0</span>
                                                        </div>
                                                    @else
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted">Classes</span>
                                                            <span class="fw-bold d-block text-primary"
                                                                id="feedback-total">0</span>
                                                        </div>
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted">Valides</span>
                                                            <span class="fw-bold d-block text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-4">
                                                            <span class="text-muted">Statut</span>
                                                            <span class="fw-bold d-block" id="formStatus">Prêt</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <button type="button" class="btn btn-secondary btn-sm"
                                                onclick="goToGeneralTab()">
                                                <i class="feather-arrow-left me-1"></i> Retour
                                            </button>
                                            <button type="button"
                                                class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }} btn-sm"
                                                onclick="submitClassesForm()">
                                                <i class="feather-save me-1"></i>
                                                {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>
@endsection

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        let rowCounter = 0;
        let allClassesExtraData = {};

        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        // Données des niveaux
        const niveaux = @json($niveaux);
        
        // Données des options avec section_id et display
        const options = @json($options);

        @if (isset($isMassEdit) && $isMassEdit && isset($classes))
            const editClassesData = @json($classes);
        @endif

        document.addEventListener('DOMContentLoaded', function() {
            if (isEditMode) {
                loadEditClassesData();
            } else {
                document.getElementById('classesTableBody').innerHTML = '';
                document.getElementById('emptyTableMessage').style.display = 'block';
                updateFeedback();
            }
            updateGeneralRecap();

            ['etablissement_id', 'annee_scolaire_id'].forEach(field => {
                const el = document.querySelector(`[name="${field}"]`);
                if (el && !el.disabled) el.addEventListener('change', updateGeneralRecap);
            });
        });

        function loadEditClassesData() {
            const tbody = document.getElementById('classesTableBody');
            tbody.innerHTML = '';
            if (editClassesData && editClassesData.length > 0) {
                editClassesData.forEach((classe, index) => addEditClasseRow(classe, index));
            }
            updateFeedback();
        }

        function addEditClasseRow(classe, index) {
            const rowId = `classe-${++rowCounter}`;
            const tbody = document.getElementById('classesTableBody');
            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'classe-row fade-in';

            // Trouver l'option sélectionnée pour pré-sélectionner
            const selectedOptionId = classe.option_id || '';
            
            row.innerHTML = `
                <input type="hidden" name="classes[${index}][id]" value="${classe.id || ''}">
                <input type="hidden" class="classe-section-id" name="classes[${index}][section_id]" value="${classe.section_id || ''}">
                <td><input type="text" class="form-control form-control-xs classe-nom" name="classes[${index}][nom]" value="${classe.nom || ''}" placeholder="Ex: 6ème A" required onchange="validateRow('${rowId}'); updateFeedback()"></td>
                <td><select class="form-select form-select-xs classe-niveau" name="classes[${index}][niveau_id]" required onchange="updateFeedback()">${generateNiveauOptions(classe.niveau_id)}</select></td>
                <td><select class="form-select form-select-xs classe-option-section" name="classes[${index}][option_id]" onchange="updateSectionId('${rowId}')">${generateOptionOptions(selectedOptionId)}</select></td>
                <td><input type="text" class="form-control form-control-xs classe-lettre" name="classes[${index}][section_lettre]" value="${classe.section_lettre || ''}" placeholder="A,B,C" maxlength="1" style="width: 60px;" onchange="validateRow('${rowId}'); updateFeedback()"></td>
                <td><input type="number" class="form-control form-control-xs classe-effectif" name="classes[${index}][effectif_max]" value="${classe.effectif_max || 50}" min="1" max="100" placeholder="50" style="width: 70px;" onchange="validateRow('${rowId}'); updateFeedback()"></td>
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateClasseRow('${rowId}')" title="Dupliquer"><i class="feather-copy"></i></button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeClasseRow('${rowId}')" title="Supprimer"><i class="feather-trash-2"></i></button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
            
            // Mettre à jour la section_id après l'ajout
            updateSectionId(rowId);
            validateRow(rowId);
        }

        function generateNiveauOptions(selectedId = null) {
            let html = '<option value="">-- Sélectionner --</option>';
            niveaux.forEach(n => {
                const selected = selectedId == n.id ? 'selected' : '';
                html += `<option value="${n.id}" ${selected}>${n.nom}</option>`;
            });
            return html;
        }

        function generateOptionOptions(selectedId = null) {
            let html = '<option value="">-- Aucune --</option>';
            options.forEach(opt => {
                const selected = selectedId == opt.id ? 'selected' : '';
                html += `<option value="${opt.id}" data-section-id="${opt.section_id}" ${selected}>${opt.display}</option>`;
            });
            return html;
        }

        function updateSectionId(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;
            
            const optionSelect = row.querySelector('.classe-option-section');
            const selectedOption = optionSelect.options[optionSelect.selectedIndex];
            const sectionId = selectedOption ? selectedOption.getAttribute('data-section-id') : '';
            const sectionIdInput = row.querySelector('.classe-section-id');
            
            if (sectionIdInput) {
                sectionIdInput.value = sectionId || '';
            }
        }

        function addNewClasseRow() {
            if (isEditMode) return null;
            const rowId = `classe-${++rowCounter}`;
            const tbody = document.getElementById('classesTableBody');
            document.getElementById('emptyTableMessage').style.display = 'none';

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'classe-row fade-in';
            row.innerHTML = `
                <input type="hidden" class="classe-section-id" name="classes[${rowCounter}][section_id]" value="">
                <td><input type="text" class="form-control form-control-xs classe-nom" name="classes[${rowCounter}][nom]" placeholder="Ex: 6ème A" required onchange="validateRow('${rowId}'); updateFeedback()">${"\\n"}
                <td><select class="form-select form-select-xs classe-niveau" name="classes[${rowCounter}][niveau_id]" required onchange="updateFeedback()">${generateNiveauOptions()}</select>${"\\n"}
                <td><select class="form-select form-select-xs classe-option-section" name="classes[${rowCounter}][option_id]" onchange="updateSectionId('${rowId}')">${generateOptionOptions()}</select>${"\\n"}
                <td><input type="text" class="form-control form-control-xs classe-lettre" name="classes[${rowCounter}][section_lettre]" placeholder="A,B,C" maxlength="1" style="width: 60px;" onchange="validateRow('${rowId}'); updateFeedback()">${"\\n"}
                <td><input type="number" class="form-control form-control-xs classe-effectif" name="classes[${rowCounter}][effectif_max]" value="50" min="1" max="100" placeholder="50" style="width: 70px;" onchange="validateRow('${rowId}'); updateFeedback()">${"\\n"}
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateClasseRow('${rowId}')" title="Dupliquer"><i class="feather-copy"></i></button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeClasseRow('${rowId}')" title="Supprimer"><i class="feather-trash-2"></i></button>
                    </div>
                 </td>
            `;
            tbody.appendChild(row);
            validateRow(rowId);
            updateFeedback();
        }

        function validateRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;
            const nom = row.querySelector('.classe-nom')?.value?.trim() || '';
            const niveau = row.querySelector('.classe-niveau')?.value || '';
            const isValid = nom.length > 0 && niveau.length > 0;

            row.querySelector('.classe-nom')?.classList.toggle('valid-field', nom.length > 0);
            row.querySelector('.classe-nom')?.classList.toggle('invalid-field', nom.length === 0);
            row.querySelector('.classe-niveau')?.classList.toggle('valid-field', niveau.length > 0);
            row.querySelector('.classe-niveau')?.classList.toggle('invalid-field', niveau.length === 0);
            row.classList.toggle('valid-row', isValid);
            return isValid;
        }

        function validateAllClasses() {
            const rows = document.querySelectorAll('#classesTableBody tr');
            let valid = 0;
            rows.forEach(r => {
                if (validateRow(r.id)) valid++;
            });
            return {
                validCount: valid,
                totalRows: rows.length
            };
        }

        function updateFeedback() {
            const v = validateAllClasses();
            document.getElementById('feedback-total').textContent = v.totalRows;
            document.getElementById('feedback-valides').textContent = v.validCount;

            if (isCreateMode) {
                const status = document.getElementById('formStatus');
                if (status) {
                    if (v.totalRows === 0) status.textContent = 'Aucune classe';
                    else if (v.validCount === v.totalRows) status.textContent = '✓ Prêt';
                    else if (v.validCount > 0) status.textContent = `${v.validCount}/${v.totalRows} valide(s)`;
                    else status.textContent = '✗ Incomplet';
                }
                document.getElementById('emptyTableMessage').style.display = v.totalRows === 0 ? 'block' : 'none';
            }
        }

        function updateGeneralRecap() {
            document.getElementById('etablissement_id_input').value = document.querySelector('[name="etablissement_id"]')
                ?.value || '';
            document.getElementById('annee_scolaire_id_input').value = document.querySelector('[name="annee_scolaire_id"]')
                ?.value || '';

            const e = document.querySelector('[name="etablissement_id"]');
            document.getElementById('recap-etablissement').textContent = e?.options[e.selectedIndex]?.text || '-';
            const a = document.querySelector('[name="annee_scolaire_id"]');
            document.getElementById('recap-annee').textContent = a?.options[a.selectedIndex]?.text || '-';
        }

        function validateGeneralInfo() {
            return document.querySelector('[name="etablissement_id"]')?.value && document.querySelector(
                '[name="annee_scolaire_id"]')?.value;
        }

        function duplicateClasseRow(rowId) {
            if (isEditMode) return;
            const src = document.getElementById(rowId);
            if (!src) return;
            addNewClasseRow();
            setTimeout(() => {
                const newRow = document.querySelector('#classesTableBody tr:last-child');
                if (!newRow) return;

                const fields = ['.classe-nom', '.classe-niveau', '.classe-option-section', '.classe-lettre', '.classe-effectif'];

                fields.forEach(s => {
                    const sf = src.querySelector(s);
                    const df = newRow.querySelector(s);
                    if (sf && df) df.value = sf.value;
                });
                
                // Copier la section_id
                const srcSectionId = src.querySelector('.classe-section-id')?.value;
                const newSectionId = newRow.querySelector('.classe-section-id');
                if (newSectionId) newSectionId.value = srcSectionId || '';
                
                validateRow(newRow.id);
                updateFeedback();
            }, 50);
        }

        function removeClasseRow(rowId) {
            if (isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Suppression impossible en mode édition'
                });
                return;
            }
            Swal.fire({
                title: 'Confirmer',
                text: 'Supprimer cette classe ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Supprimer'
            }).then(r => {
                if (r.isConfirmed) {
                    document.getElementById(rowId)?.remove();
                    delete allClassesExtraData[rowId];
                    updateFeedback();

                    if (document.querySelectorAll('#classesTableBody tr').length === 0) {
                        document.getElementById('emptyTableMessage').style.display = 'block';
                    }
                }
            });
        }

        function goToGeneralTab() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Information',
                    text: 'Sélectionnez établissement et année'
                });
                return;
            }
            updateGeneralRecap();
            document.getElementById('general-tab').click();
        }

        function goToClassesTab() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Information',
                    text: 'Sélectionnez établissement et année'
                });
                return;
            }
            updateGeneralRecap();
            document.getElementById('classes-tab').click();
        }

        function submitClassesForm() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Information',
                    text: 'Sélectionnez établissement et année'
                });
                goToGeneralTab();
                return;
            }

            const v = validateAllClasses();
            if (v.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucune classe',
                    text: 'Ajoutez au moins une classe'
                });
                if (isCreateMode) addNewClasseRow();
                return;
            }
            if (v.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplet',
                    text: 'Remplissez le nom et le niveau de chaque classe'
                });
                return;
            }
            if (v.validCount < v.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: `${v.validCount}/${v.totalRows} classe(s) valide(s). Continuer ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Oui'
                }).then(r => {
                    if (r.isConfirmed) submitForm();
                });
                return;
            }
            submitForm();
        }

        function submitForm() {
            updateGeneralRecap();
            const form = document.getElementById('multipleClassesForm');
            const formData = new FormData(form);

            if (isCreateMode) {
                const keys = [];
                for (let p of formData.entries())
                    if (p[0].startsWith('classes[')) keys.push(p[0]);
                keys.forEach(k => formData.delete(k));

                document.querySelectorAll('#classesTableBody tr').forEach((row, idx) => {
                    const nom = row.querySelector('.classe-nom')?.value;
                    const niveauId = row.querySelector('.classe-niveau')?.value;
                    const sectionId = row.querySelector('.classe-section-id')?.value;
                    const sectionLettre = row.querySelector('.classe-lettre')?.value;
                    const effectifMax = row.querySelector('.classe-effectif')?.value;

                    if (nom && niveauId) {
                        formData.append(`classes[${idx}][nom]`, nom);
                        formData.append(`classes[${idx}][niveau_id]`, niveauId);
                        // ✅ Envoi de section_id (pas option_id)
                        if (sectionId) {
                            formData.append(`classes[${idx}][section_id]`, sectionId);
                        }
                        if (sectionLettre) formData.append(`classes[${idx}][section_lettre]`, sectionLettre);
                        if (effectifMax) formData.append(`classes[${idx}][effectif_max]`, effectifMax);
                        formData.append(`classes[${idx}][active]`, '1');
                    }
                });
            }

            if (isEditMode && !formData.has('_method')) formData.append('_method', 'PUT');

            Swal.fire({
                title: isEditMode ? 'Modification...' : 'Création...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(r => r.json())
                .then(d => {
                    if (d.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: d.message,
                            confirmButtonText: 'OK'
                        }).then(() => window.location.href = d.redirect_url ||
                            '{{ route('admin.classes.index') }}');
                    } else {
                        let msg = d.message || 'Erreur';
                        if (d.errors) {
                            msg = '<ul>';
                            Object.values(d.errors).forEach(e => msg += `<li>${e}</li>`);
                            msg += '</ul>';
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            html: msg
                        });
                    }
                })
                .catch(e => {
                    console.error(e);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Erreur technique'
                    });
                });
        }
    </script>
@endpush