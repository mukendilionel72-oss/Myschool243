@extends('base')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple de Frais scolaires - SchoolApp RDC
    @else
        Création Multiple de Frais scolaires - SchoolApp RDC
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
            min-width: 1000px;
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
        .col-designation {
            min-width: 180px;
        }

        .col-montant {
            min-width: 100px;
        }

        .col-type {
            min-width: 100px;
        }

        .col-obligatoire {
            min-width: 80px;
        }

        .col-classe {
            min-width: 160px;
        }

        .col-tranche {
            min-width: 110px;
        }

        .col-actions {
            min-width: 110px;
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

        .btn-action-info {
            background-color: #dbeafe;
            color: #1e40af;
            border-color: #93c5fd;
        }

        .btn-action-info:hover {
            background-color: #bfdbfe;
            transform: translateY(-1px);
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

        /* RESPONSIVE MOBILE */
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
                min-width: 850px;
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

        @media (max-width: 576px) {
            .table-responsive-wrapper table {
                min-width: 750px;
            }

            .col-designation {
                min-width: 150px;
            }

            .col-classe {
                min-width: 140px;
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
                                Modification Multiple de Frais scolaires
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($frscolaires ?? []) }} frais)
                                </span>
                            @else
                                Création Multiple de Frais scolaires
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> MODE CRÉATION
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0 small">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modifier plusieurs frais scolaires
                            @else
                                Créer un ou plusieurs frais
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.frais-scolaires.index') }}">Frais scolaires</a>
                        </li>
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
                                            <a href="{{ route('admin.frais-scolaires.index') }}"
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
                                                    <strong>{{ count($frscolaires ?? []) }} frais</strong></p>
                                                <p class="mb-0 small text-warning">Établissement, année et devise non
                                                    modifiables.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Onglets -->
                                <ul class="nav nav-tabs" id="fraisTabs" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link {{ !isset($isMassEdit) ? 'active' : '' }}" id="general-tab"
                                            data-bs-toggle="tab" data-bs-target="#general" type="button">
                                            <i class="feather-settings me-1"></i> Général
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link {{ isset($isMassEdit) ? 'active' : '' }}" id="frais-tab"
                                            data-bs-toggle="tab" data-bs-target="#frais" type="button">
                                            <i class="feather-{{ isset($isMassEdit) ? 'edit' : 'layers' }} me-1"></i> Frais
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content" id="fraisTabsContent">
                                    <!-- ===== ONGLET 1 : GÉNÉRAL ===== -->
                                    <div class="tab-pane fade {{ !isset($isMassEdit) ? 'show active' : '' }}"
                                        id="general" role="tabpanel">
                                        <form id="generalForm">
                                            @csrf
                                            <div class="info-card">
                                                <h6><i class="feather-home me-2"></i>Établissement, Année & Devise</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label required-field">Établissement</label>
                                                        <select name="etablissement_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            <option value="">-- Sélectionner --</option>
                                                            @foreach ($etablissements as $etab)
                                                                @php
                                                                    $selectedValue = old(
                                                                        'etablissement_id',
                                                                        $etablissement_id ??
                                                                            ($firstFrscolaire->etablissement_id ??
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
                                                                value="{{ $etablissement_id ?? ($firstFrscolaire->etablissement_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label required-field">Année scolaire</label>
                                                        <select name="annee_scolaire_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            @foreach ($academicYears as $year)
                                                                @php
                                                                    $selectedYear = old(
                                                                        'annee_scolaire_id',
                                                                        $annee_scolaire_id ??
                                                                            ($firstFrscolaire->annee_scolaire_id ??
                                                                                ($currentAcademicYear->id ?? '')),
                                                                    );
                                                                @endphp
                                                                <option value="{{ $year->id }}"
                                                                    {{ $selectedYear == $year->id ? 'selected' : '' }}>
                                                                    {{ $year->annee_scolaire ?? $year->annee }}
                                                                    @if ($year->statut == 'en_cours')
                                                                        (En cours)
                                                                    @endif
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if (isset($isMassEdit))
                                                            <input type="hidden" name="annee_scolaire_id"
                                                                value="{{ $annee_scolaire_id ?? ($firstFrscolaire->annee_scolaire_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label required-field">Devise</label>
                                                        <select name="devise_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}
                                                            onchange="updateDevise()">
                                                            @foreach ($devises as $devise)
                                                                @php
                                                                    $selectedDevise = old(
                                                                        'devise_id',
                                                                        $devise_id ??
                                                                            ($firstFrscolaire->devise_id ?? 1),
                                                                    );
                                                                @endphp
                                                                <option value="{{ $devise->id }}"
                                                                    data-code="{{ $devise->code }}"
                                                                    {{ $selectedDevise == $devise->id ? 'selected' : '' }}>
                                                                    {{ $devise->code }} - {{ $devise->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if (isset($isMassEdit))
                                                            <input type="hidden" name="devise_id"
                                                                value="{{ $devise_id ?? ($firstFrscolaire->devise_id ?? 1) }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="info-card">
                                                <h6><i class="feather-calendar me-2"></i>Gestion des tranches</h6>
                                                <div class="alert alert-light border mb-0 py-2">
                                                    <div class="row text-center small">
                                                        <div class="col-3"><span class="badge bg-soft-primary">Tranche
                                                                1</span></div>
                                                        <div class="col-3"><span class="badge bg-soft-primary">Tranche
                                                                2</span></div>
                                                        <div class="col-3"><span class="badge bg-soft-primary">Tranche
                                                                3</span></div>
                                                        <div class="col-3"><span class="badge bg-soft-primary">Tranche
                                                                4-10</span></div>
                                                    </div>
                                                    <small class="text-muted d-block mt-1">Les dates définissent la période
                                                        de validité de chaque tranche</small>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary" onclick="goToFraisTab()">
                                                <i class="feather-arrow-right me-2"></i> SUIVANT
                                            </button>
                                        </div>
                                    </div>

                                    <!-- ===== ONGLET 2 : FRAIS (AVEC PLACEHOLDERS ET BOUTONS) ===== -->
                                    <div class="tab-pane fade {{ isset($isMassEdit) ? 'show active' : '' }}"
                                        id="frais" role="tabpanel">
                                        <form id="multipleFraisForm" method="POST"
                                            action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.frais-scolaires.update.multiple') : route('admin.frais-scolaires.store.multiple') }}">
                                            @csrf
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                @method('PUT')
                                            @endif

                                            <input type="hidden" name="etablissement_id" id="etablissement_id_input">
                                            <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input">
                                            <input type="hidden" name="devise_id" id="devise_id_input">

                                            <!-- Légende épurée -->
                                            <div class="alert alert-info py-2 mb-3">
                                                <div class="row text-center small g-1">
                                                    <div class="col-3"><i class="feather-tag me-1"></i> Désignation</div>
                                                    <div class="col-2"><i class="feather-dollar-sign me-1"></i> Montant
                                                    </div>
                                                    <div class="col-2"><i class="feather-repeat me-1"></i> Type</div>
                                                    <div class="col-2"><i class="feather-layers me-1"></i> Tranche</div>
                                                    <div class="col-3"><i class="feather-settings me-1"></i> Actions
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Récapitulatif -->
                                            <div class="info-card py-2 mb-3">
                                                <div class="row small text-center g-2">
                                                    <div class="col-md-4"><strong>Établissement :</strong> <span
                                                            id="recap-etablissement">-</span></div>
                                                    <div class="col-md-4"><strong>Année :</strong> <span
                                                            id="recap-annee">-</span></div>
                                                    <div class="col-md-4"><strong>Devise :</strong> <span
                                                            id="recap-devise">-</span></div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <h6 class="mb-0 small fw-semibold">
                                                    @if (isset($isMassEdit) && $isMassEdit)
                                                        <i class="feather-edit me-1"></i>Frais à modifier
                                                    @else
                                                        <i class="feather-layers me-1"></i>Liste des frais
                                                    @endif
                                                </h6>
                                                @if (!isset($isMassEdit))
                                                    <button type="button" class="btn btn-success btn-sm py-1 px-2"
                                                        onclick="addNewFraisRow()">
                                                        <i class="feather-plus me-1"></i> Ajouter
                                                    </button>
                                                @endif
                                            </div>

                                            <!-- TABLEAU RESPONSIVE AVEC SCROLL -->
                                            <div class="table-responsive-wrapper">
                                                <table class="table table-bordered mb-0" id="fraisTable">
                                                    <thead>
                                                        <tr>
                                                            <th class="col-designation">Désignation *</th>
                                                            <th class="col-montant">Montant *</th>
                                                            <th class="col-type">Type</th>
                                                            <th class="col-obligatoire">Oblig.</th>
                                                            <th class="col-classe">Classe</th>
                                                            <th class="col-tranche">Tranche</th>
                                                            <th class="col-actions">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="fraisTableBody">
                                                    </tbody>
                                                </table>
                                                @if (!isset($isMassEdit))
                                                    <div id="emptyTableMessage" class="empty-table-message">
                                                        <i class="feather-dollar-sign"></i>
                                                        <h6>Aucun frais</h6>
                                                        <p>Cliquez sur "Ajouter" pour commencer</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Feedback -->
                                            <div class="alert alert-light border py-2 my-2">
                                                <div class="row text-center small g-0">
                                                    @if (isset($isMassEdit))
                                                        <div class="col-4 border-end">
                                                            <span class="text-muted">Frais</span>
                                                            <span class="fw-bold d-block text-primary"
                                                                id="feedback-total">{{ count($frscolaires ?? []) }}</span>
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
                                                        <div class="col-3 border-end">
                                                            <span class="text-muted">Frais</span>
                                                            <span class="fw-bold d-block text-primary"
                                                                id="feedback-total">0</span>
                                                        </div>
                                                        <div class="col-3 border-end">
                                                            <span class="text-muted">Valides</span>
                                                            <span class="fw-bold d-block text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-3 border-end">
                                                            <span class="text-muted">Total</span>
                                                            <span class="fw-bold d-block text-info"
                                                                id="feedback-montant">0 <span
                                                                    id="devise-symbole">FC</span></span>
                                                        </div>
                                                        <div class="col-3">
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
                                                onclick="submitFraisForm()">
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

    <!-- MODAL DÉTAILS -->
    <div class="modal fade" id="extraInfoModal" tabindex="-1">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title"><i class="feather-info me-2"></i>Détails du frais</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="currentFraisRowId">
                    <div class="row g-2 mb-3">
                        <div class="col-4">
                            <label class="form-label fw-bold small">Début</label>
                            <input type="date" class="form-control form-control-sm" id="modalDateDebut"
                                placeholder="jj/mm/aaaa">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-bold small">Fin</label>
                            <input type="date" class="form-control form-control-sm" id="modalDateFin"
                                placeholder="jj/mm/aaaa">
                        </div>
                        <div class="col-4">
                            <label class="form-label fw-bold small">Limite</label>
                            <input type="date" class="form-control form-control-sm" id="modalDateLimite"
                                placeholder="jj/mm/aaaa">
                        </div>
                    </div>
                    <div>
                        <label class="form-label fw-bold small">Description</label>
                        <textarea class="form-control" id="descriptionTextarea" rows="2" placeholder="Description du frais..."></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveExtraInfo()">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        let rowCounter = 0;
        let allFraisExtraData = {};
        let currentFraisRowId = null;

        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        @if (isset($isMassEdit) && $isMassEdit && isset($frscolaires))
            const editFraisData = @json($frscolaires);
        @endif

        document.addEventListener('DOMContentLoaded', function() {
            if (isEditMode) {
                loadEditFraisData();
            } else {
                document.getElementById('fraisTableBody').innerHTML = '';
                document.getElementById('emptyTableMessage').style.display = 'block';
                updateFeedback();
            }
            updateGeneralRecap();
            updateDevise();

            ['etablissement_id', 'annee_scolaire_id', 'devise_id'].forEach(field => {
                const el = document.querySelector(`[name="${field}"]`);
                if (el && !el.disabled) el.addEventListener('change', updateGeneralRecap);
            });

            const deviseSelect = document.querySelector('[name="devise_id"]');
            if (deviseSelect) deviseSelect.addEventListener('change', updateDevise);
        });

        function updateDevise() {
            const deviseSelect = document.querySelector('[name="devise_id"]');
            if (!deviseSelect) return;
            const deviseCode = deviseSelect.options[deviseSelect.selectedIndex]?.getAttribute('data-code') || 'FC';
            const deviseElement = document.getElementById('devise-symbole');
            if (deviseElement) deviseElement.textContent = deviseCode;
        }

        function loadEditFraisData() {
            const tbody = document.getElementById('fraisTableBody');
            tbody.innerHTML = '';
            if (editFraisData && editFraisData.length > 0) {
                editFraisData.forEach((frais, index) => addEditFraisRow(frais, index));
            }
            updateFeedback();
        }

        function addEditFraisRow(frais, index) {
            const rowId = `frais-${++rowCounter}`;
            const tbody = document.getElementById('fraisTableBody');
            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'frais-row fade-in';

            const dateDebut = frais.date_debut_tranche_formate || (frais.date_debut_tranche ? frais.date_debut_tranche
                .split('T')[0].split(' ')[0] : '');
            const dateFin = frais.date_fin_tranche_formate || (frais.date_fin_tranche ? frais.date_fin_tranche.split('T')[0]
                .split(' ')[0] : '');
            const dateLimite = frais.date_limite_formate || (frais.date_limite ? frais.date_limite.split('T')[0].split(' ')[
                0] : '');

            let classeOptions = '<option value="">-- Toutes classes --</option>';
            @php
                $hasClasses = isset($classes) && (is_array($classes) || (is_object($classes) && method_exists($classes, 'count'))) && count($classes) > 0;
            @endphp
            @if ($hasClasses)
                @foreach ($classes as $classe)
                    @php
                        $classeId = is_object($classe) ? $classe->id ?? '' : '';
                        $classeNom = '';
                        if (is_object($classe)) {
                            $classeNom = $classe->nom ?? '';
                            if (isset($classe->option) && $classe->option && is_object($classe->option)) {
                                $classeNom .= ' - ' . ($classe->option->nom_option ?? '');
                            }
                        }
                    @endphp
                    classeOptions +=
                        `<option value="{{ $classeId }}" ${frais.classe_id == {{ $classeId }} ? 'selected' : ''}>{{ $classeNom }}</option>`;
                @endforeach
            @else
                classeOptions += `<option value="" disabled>Aucune classe disponible</option>`;
            @endif

            row.innerHTML = `
                <input type="hidden" name="frscolaires[${index}][id]" value="${frais.id || ''}">
                <input type="hidden" name="frscolaires[${index}][date_debut_tranche]" class="frais-date-debut-input" value="${dateDebut}">
                <input type="hidden" name="frscolaires[${index}][date_fin_tranche]" class="frais-date-fin-input" value="${dateFin}">
                <input type="hidden" name="frscolaires[${index}][date_limite]" class="frais-date-limite-input" value="${dateLimite}">
                <input type="hidden" name="frscolaires[${index}][description]" class="frais-description-input" value="${frais.description || ''}">
                <td><input type="text" class="form-control form-control-xs frais-designation" name="frscolaires[${index}][designation]" value="${frais.designation || ''}" placeholder="Ex: Frais d'inscription" required onchange="validateRow('${rowId}'); updateFeedback()"></td>
                <td><input type="number" class="form-control form-control-xs frais-montant" name="frscolaires[${index}][montant]" value="${frais.montant || 0}" min="0" placeholder="0" required onchange="updateMontantTotal(); validateRow('${rowId}')">
                <td><select class="form-select form-select-xs frais-type" name="frscolaires[${index}][type]" onchange="updateFeedback()"><option value="">Type</option><option value="mensuel" ${frais.type == 'mensuel' ? 'selected' : ''}>Mensuel</option><option value="trimestriel" ${frais.type == 'trimestriel' ? 'selected' : ''}>Trimestriel</option><option value="annuel" ${frais.type == 'annuel' ? 'selected' : ''}>Annuel</option><option value="ponctuel" ${frais.type == 'ponctuel' ? 'selected' : ''}>Ponctuel</option></select>
                <td><select class="form-select form-select-xs frais-obligatoire" name="frscolaires[${index}][obligatoire]" onchange="updateFeedback()"><option value="1" ${frais.obligatoire == 1 ? 'selected' : ''}>Oui</option><option value="0" ${frais.obligatoire == 0 ? 'selected' : ''}>Non</option></select>
                <td><select class="form-select form-select-xs frais-classe" name="frscolaires[${index}][classe_id]" onchange="updateFeedback()">${classeOptions}</select>
                <td><select class="form-select form-select-xs frais-tranche" name="frscolaires[${index}][type_tranche]" onchange="updateTrancheFields('${rowId}'); updateFeedback()"><option value="">Pas de tranche</option><option value="unique" ${frais.type_tranche == 'unique' ? 'selected' : ''}>Unique</option><option value="tranche1" ${frais.type_tranche == 'tranche1' ? 'selected' : ''}>Tranche1</option><option value="tranche2" ${frais.type_tranche == 'tranche2' ? 'selected' : ''}>Tranche2</option><option value="tranche3" ${frais.type_tranche == 'tranche3' ? 'selected' : ''}>Tranche3</option><option value="tranche4" ${frais.type_tranche == 'tranche4' ? 'selected' : ''}>Tranche4</option><option value="tranche5" ${frais.type_tranche == 'tranche5' ? 'selected' : ''}>Tranche5</option><option value="tranche6" ${frais.type_tranche == 'tranche6' ? 'selected' : ''}>Tranche6</option><option value="tranche7" ${frais.type_tranche == 'tranche7' ? 'selected' : ''}>Tranche7</option><option value="tranche8" ${frais.type_tranche == 'tranche8' ? 'selected' : ''}>Tranche8</option><option value="tranche9" ${frais.type_tranche == 'tranche9' ? 'selected' : ''}>Tranche9</option><option value="tranche10" ${frais.type_tranche == 'tranche10' ? 'selected' : ''}>Tranche10</option></select>
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')" title="Voir détails"><i class="feather-info"></i></button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateFraisRow('${rowId}')" title="Dupliquer"><i class="feather-copy"></i></button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeFraisRow('${rowId}')" title="Supprimer"><i class="feather-trash-2"></i></button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);

            allFraisExtraData[rowId] = {
                description: frais.description || '',
                date_debut: dateDebut,
                date_fin: dateFin,
                date_limite: dateLimite
            };
            validateRow(rowId);
            updateTrancheFields(rowId);
        }

        function addNewFraisRow() {
            if (isEditMode) return null;
            const rowId = `frais-${++rowCounter}`;
            const tbody = document.getElementById('fraisTableBody');
            document.getElementById('emptyTableMessage').style.display = 'none';

            let classeOptions = '<option value="">-- Toutes classes --</option>';
            @php
                $hasClasses = isset($classes) && (is_array($classes) || (is_object($classes) && method_exists($classes, 'count'))) && count($classes) > 0;
            @endphp
            @if ($hasClasses)
                @foreach ($classes as $classe)
                    @php
                        $classeId = is_object($classe) ? $classe->id ?? '' : '';
                        $classeNom = '';
                        if (is_object($classe)) {
                            $classeNom = $classe->nom ?? '';
                            if (isset($classe->option) && $classe->option && is_object($classe->option)) {
                                $classeNom .= ' - ' . ($classe->option->nom_option ?? '');
                            }
                        }
                    @endphp
                    classeOptions += `<option value="{{ $classeId }}">{{ $classeNom }}</option>`;
                @endforeach
            @else
                classeOptions += `<option value="" disabled>Aucune classe disponible</option>`;
            @endif

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'frais-row fade-in';
            row.innerHTML = `
                <input type="hidden" name="frscolaires[${rowCounter}][date_debut_tranche]" class="frais-date-debut-input" value="">
                <input type="hidden" name="frscolaires[${rowCounter}][date_fin_tranche]" class="frais-date-fin-input" value="">
                <input type="hidden" name="frscolaires[${rowCounter}][date_limite]" class="frais-date-limite-input" value="">
                <input type="hidden" name="frscolaires[${rowCounter}][description]" class="frais-description-input" value="">
                <td><input type="text" class="form-control form-control-xs frais-designation" name="frscolaires[${rowCounter}][designation]" placeholder="Ex: Frais d'inscription" required onchange="validateRow('${rowId}'); updateFeedback()">
                <td><input type="number" class="form-control form-control-xs frais-montant" name="frscolaires[${rowCounter}][montant]" value="0" min="0" placeholder="0" required onchange="updateMontantTotal(); validateRow('${rowId}')">
                <td><select class="form-select form-select-xs frais-type" name="frscolaires[${rowCounter}][type]" onchange="updateFeedback()"><option value="">Type</option><option value="mensuel">Mensuel</option><option value="trimestriel">Trimestriel</option><option value="annuel">Annuel</option><option value="ponctuel">Ponctuel</option></select>
                <td><select class="form-select form-select-xs frais-obligatoire" name="frscolaires[${rowCounter}][obligatoire]" onchange="updateFeedback()"><option value="1">Oui</option><option value="0" selected>Non</option></select>
                <td><select class="form-select form-select-xs frais-classe" name="frscolaires[${rowCounter}][classe_id]" onchange="updateFeedback()">${classeOptions}</select>
                <td><select class="form-select form-select-xs frais-tranche" name="frscolaires[${rowCounter}][type_tranche]" onchange="updateTrancheFields('${rowId}'); updateFeedback()"><option value="">Pas de tranche</option><option value="unique">Unique</option><option value="tranche1">Tranche1</option><option value="tranche2">Tranche2</option><option value="tranche3">Tranche3</option><option value="tranche4">Tranche4</option><option value="tranche5">Tranche5</option><option value="tranche6">Tranche6</option><option value="tranche7">Tranche7</option><option value="tranche8">Tranche8</option><option value="tranche9">Tranche9</option><option value="tranche10">Tranche10</option></select>
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')" title="Voir détails"><i class="feather-info"></i></button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateFraisRow('${rowId}')" title="Dupliquer"><i class="feather-copy"></i></button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeFraisRow('${rowId}')" title="Supprimer"><i class="feather-trash-2"></i></button>
                    </div>
                </td>
            `;
            tbody.appendChild(row);

            allFraisExtraData[rowId] = {
                description: '',
                date_debut: '',
                date_fin: '',
                date_limite: ''
            };
            validateRow(rowId);
            updateFeedback();
            updateMontantTotal();
        }

        function updateTrancheFields(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;
            const tranche = row.querySelector('.frais-tranche')?.value;
            const ordre = row.querySelector('.frais-ordre');
            if (tranche && tranche !== 'unique' && tranche !== '') {
                const num = tranche.replace('tranche', '');
                if (ordre) ordre.value = num;
            } else if (ordre) ordre.value = '';
        }

        function validateRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;
            const des = row.querySelector('.frais-designation')?.value?.trim() || '';
            const mont = parseFloat(row.querySelector('.frais-montant')?.value) || 0;
            const isValid = des.length > 0 && mont > 0;

            row.querySelector('.frais-designation')?.classList.toggle('valid-field', des.length > 0);
            row.querySelector('.frais-designation')?.classList.toggle('invalid-field', des.length === 0);
            row.querySelector('.frais-montant')?.classList.toggle('valid-field', mont > 0);
            row.querySelector('.frais-montant')?.classList.toggle('invalid-field', mont <= 0);
            row.classList.toggle('valid-row', isValid);
            return isValid;
        }

        function validateAllFrais() {
            const rows = document.querySelectorAll('#fraisTableBody tr');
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
            const v = validateAllFrais();
            document.getElementById('feedback-total').textContent = v.totalRows;
            document.getElementById('feedback-valides').textContent = v.validCount;

            if (isCreateMode) {
                const status = document.getElementById('formStatus');
                if (status) {
                    if (v.totalRows === 0) status.textContent = 'Aucun frais';
                    else if (v.validCount === v.totalRows) status.textContent = '✓ Prêt';
                    else if (v.validCount > 0) status.textContent = `${v.validCount}/${v.totalRows} valide(s)`;
                    else status.textContent = '✗ Incomplet';
                }
                document.getElementById('emptyTableMessage').style.display = v.totalRows === 0 ? 'block' : 'none';
            }
        }

        function updateMontantTotal() {
            if (!isCreateMode) return;
            let total = 0;
            document.querySelectorAll('#fraisTableBody tr .frais-montant').forEach(i => total += parseFloat(i.value) || 0);
            document.getElementById('feedback-montant').textContent = total.toLocaleString() + ' ';
        }

        function updateGeneralRecap() {
            document.getElementById('etablissement_id_input').value = document.querySelector('[name="etablissement_id"]')
                ?.value || '';
            document.getElementById('annee_scolaire_id_input').value = document.querySelector('[name="annee_scolaire_id"]')
                ?.value || '';
            document.getElementById('devise_id_input').value = document.querySelector('[name="devise_id"]')?.value || '';

            const e = document.querySelector('[name="etablissement_id"]');
            document.getElementById('recap-etablissement').textContent = e?.options[e.selectedIndex]?.text || '-';
            const a = document.querySelector('[name="annee_scolaire_id"]');
            document.getElementById('recap-annee').textContent = a?.options[a.selectedIndex]?.text || '-';
            const d = document.querySelector('[name="devise_id"]');
            document.getElementById('recap-devise').textContent = d?.options[d.selectedIndex]?.text || 'FC';
        }

        function validateGeneralInfo() {
            return document.querySelector('[name="etablissement_id"]')?.value && document.querySelector(
                '[name="annee_scolaire_id"]')?.value;
        }

        function openExtraInfoModal(rowId) {
            currentFraisRowId = rowId;
            const extra = allFraisExtraData[rowId] || {};
            document.getElementById('modalDateDebut').value = extra.date_debut || '';
            document.getElementById('modalDateFin').value = extra.date_fin || '';
            document.getElementById('modalDateLimite').value = extra.date_limite || '';
            document.getElementById('descriptionTextarea').value = extra.description || '';
            new bootstrap.Modal(document.getElementById('extraInfoModal')).show();
        }

        function saveExtraInfo() {
            if (currentFraisRowId && allFraisExtraData[currentFraisRowId]) {
                allFraisExtraData[currentFraisRowId] = {
                    description: document.getElementById('descriptionTextarea').value,
                    date_debut: document.getElementById('modalDateDebut').value,
                    date_fin: document.getElementById('modalDateFin').value,
                    date_limite: document.getElementById('modalDateLimite').value
                };
                const row = document.getElementById(currentFraisRowId);
                if (row) {
                    row.querySelector('.frais-date-debut-input').value = document.getElementById('modalDateDebut').value;
                    row.querySelector('.frais-date-fin-input').value = document.getElementById('modalDateFin').value;
                    row.querySelector('.frais-date-limite-input').value = document.getElementById('modalDateLimite').value;
                    row.querySelector('.frais-description-input').value = document.getElementById('descriptionTextarea')
                        .value;
                }
                bootstrap.Modal.getInstance(document.getElementById('extraInfoModal')).hide();
            }
        }

        function duplicateFraisRow(rowId) {
            if (isEditMode) return;
            const src = document.getElementById(rowId);
            if (!src) return;
            addNewFraisRow();
            setTimeout(() => {
                const newRow = document.querySelector('#fraisTableBody tr:last-child');
                if (!newRow) return;

                const fields = ['.frais-designation', '.frais-montant', '.frais-type',
                    '.frais-obligatoire', '.frais-classe', '.frais-tranche'
                ];

                fields.forEach(s => {
                    const sf = src.querySelector(s);
                    const df = newRow.querySelector(s);
                    if (sf && df) df.value = sf.value;
                });

                if (allFraisExtraData[rowId]) {
                    const newRowId = newRow.id;
                    allFraisExtraData[newRowId] = JSON.parse(JSON.stringify(allFraisExtraData[rowId]));
                }

                validateRow(newRow.id);
                updateFeedback();
                updateMontantTotal();
            }, 50);
        }

        function removeFraisRow(rowId) {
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
                text: 'Supprimer ce frais ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Supprimer'
            }).then(r => {
                if (r.isConfirmed) {
                    document.getElementById(rowId)?.remove();
                    delete allFraisExtraData[rowId];
                    updateFeedback();
                    updateMontantTotal();

                    if (document.querySelectorAll('#fraisTableBody tr').length === 0) {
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

        function goToFraisTab() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Information',
                    text: 'Sélectionnez établissement et année'
                });
                return;
            }
            updateGeneralRecap();
            document.getElementById('frais-tab').click();
        }

        function submitFraisForm() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Information',
                    text: 'Sélectionnez établissement et année'
                });
                goToGeneralTab();
                return;
            }

            const v = validateAllFrais();
            if (v.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun frais',
                    text: 'Ajoutez au moins un frais'
                });
                if (isCreateMode) addNewFraisRow();
                return;
            }
            if (v.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Incomplet',
                    text: 'Remplissez désignation et montant'
                });
                return;
            }
            if (v.validCount < v.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: `${v.validCount}/${v.totalRows} valide(s). Continuer ?`,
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
            const form = document.getElementById('multipleFraisForm');
            const formData = new FormData(form);

            if (isCreateMode) {
                const keys = [];
                for (let p of formData.entries())
                    if (p[0].startsWith('frscolaires[')) keys.push(p[0]);
                keys.forEach(k => formData.delete(k));

                document.querySelectorAll('#fraisTableBody tr').forEach((row, idx) => {
                    const id = row.id;
                    const fields = {
                        'designation': '.frais-designation',
                        'montant': '.frais-montant',
                        'type': '.frais-type',
                        'obligatoire': '.frais-obligatoire',
                        'classe_id': '.frais-classe',
                        'type_tranche': '.frais-tranche',
                        'ordre_tranche': '.frais-ordre'
                    };
                    Object.entries(fields).forEach(([n, s]) => {
                        const i = row.querySelector(s);
                        if (i && i.value) formData.append(`frscolaires[${idx}][${n}]`, i.value);
                    });
                    if (allFraisExtraData[id]) {
                        if (allFraisExtraData[id].date_debut) formData.append(
                            `frscolaires[${idx}][date_debut_tranche]`, allFraisExtraData[id].date_debut);
                        if (allFraisExtraData[id].date_fin) formData.append(`frscolaires[${idx}][date_fin_tranche]`,
                            allFraisExtraData[id].date_fin);
                        if (allFraisExtraData[id].date_limite) formData.append(`frscolaires[${idx}][date_limite]`,
                            allFraisExtraData[id].date_limite);
                        if (allFraisExtraData[id].description) formData.append(`frscolaires[${idx}][description]`,
                            allFraisExtraData[id].description);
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
                            '{{ route('admin.frais-scolaires.index') }}');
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