@extends('base')

@section('title')
    @if (isset($isEditMode) && $isEditMode)
        Modification Multiple de Cours - SchoolApp RDC
    @else
        Attribution Multiple de Cours - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ===== STYLES PRINCIPAUX ===== */
        .modal-sm-fields .form-control,
        .modal-sm-fields .form-select {
            font-size: 0.85rem !important;
            padding: 0.3rem 0.5rem !important;
            height: calc(1.5em + 0.6rem + 2px) !important;
        }

        .modal-sm-fields .form-label {
            font-size: 0.8rem !important;
            margin-bottom: 0.25rem !important;
        }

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

        .avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-weight: 600;
            font-size: 16px;
        }

        .avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1);
        }

        .bg-soft-success {
            background-color: rgba(16, 185, 129, 0.1);
        }

        .bg-soft-warning {
            background-color: rgba(245, 158, 11, 0.1);
        }

        .bg-soft-info {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .bg-soft-danger {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .bg-soft-secondary {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .text-primary {
            color: #3454d1 !important;
        }

        .text-success {
            color: #10b981 !important;
        }

        .text-warning {
            color: #f59e0b !important;
        }

        .text-info {
            color: #3b82f6 !important;
        }

        .text-danger {
            color: #ef4444 !important;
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

        .dropdown-menu {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
        }

        .dropdown-item {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            color: #374151;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .dropdown-item:hover {
            background-color: #f3f4f6;
            color: #111827;
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
        }

        .nav-tabs {
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1.5rem;
        }

        .nav-tabs .nav-link {
            border: 1px solid transparent;
            border-top-left-radius: 0.375rem;
            border-top-right-radius: 0.375rem;
            color: #6b7280;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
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
            border-bottom-color: transparent !important;
        }

        .tab-pane {
            padding: 1.5rem 0;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        .required-field::after {
            content: " *";
            color: #ef4444;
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
            color: white;
        }

        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #0da271;
            border-color: #0da271;
            color: white;
        }

        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: white;
        }

        .btn-warning:hover {
            background-color: #d97706;
            border-color: #d97706;
            color: white;
        }

        .btn-info {
            background-color: #3b82f6;
            border-color: #3b82f6;
            color: white;
        }

        .btn-info:hover {
            background-color: #2563eb;
            border-color: #2563eb;
            color: white;
        }

        .btn-outline-primary {
            background-color: transparent;
            border-color: #3454d1;
            color: #3454d1;
        }

        .btn-outline-primary:hover {
            background-color: #3454d1;
            color: white;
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

        /* ✅ IMAGE DE L'ENSEIGNANT DANS LA CARTE - STYLE INLINE DIRECT */
        /* Les styles sont directement dans les attributs style="" */

        /* ✅ ANNÉE SCOLAIRE COMPLÈTEMENT CACHÉE */
        .annee-scolaire-hidden {
            display: none !important;
        }

        /* ✅ TABLEAU DES COURS - LARGEURS AJUSTÉES */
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

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #e5e7eb;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .table input.form-control-xs,
        .table select.form-select-xs {
            font-size: 0.7rem !important;
            padding: 0.15rem 0.3rem !important;
            height: 26px !important;
            line-height: 1.2 !important;
            border-radius: 0.25rem !important;
            width: 100% !important;
            min-width: 0 !important;
        }

        /* ✅ LARGEURS OPTIMISÉES - Sans les colonnes Salle et Section */
        .table-classe {
            width: 220px;
            min-width: 220px;
        }

        .table-matiere {
            width: 200px;
            min-width: 200px;
        }

        .table-jour {
            width: 130px;
            min-width: 130px;
        }

        .table-horaire {
            width: 280px;
            min-width: 280px;
        }

        .table-actions {
            width: 90px;
            min-width: 90px;
        }

        /* ✅ Supprimer les colonnes inutiles */
        .table-section,
        .table-salle {
            display: none;
        }

        /* ✅ STYLE POUR LES INPUTS TIME AGRANDIS */
        .heure-debut-input,
        .heure-fin-input {
            width: 95px !important;
            text-align: center;
            font-size: 0.75rem;
        }

        .info-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 0.5rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-card h6 {
            color: #374151;
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #e9ecef;
            font-size: 0.875rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .alert {
            border: 1px solid transparent;
            border-radius: 0.375rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .alert-info {
            background-color: #dbeafe;
            border-color: #93c5fd;
            color: #1e40af;
        }

        .alert-success {
            background-color: #d1fae5;
            border-color: #a7f3d0;
            color: #065f46;
        }

        .alert-warning {
            background-color: #fef3c7;
            border-color: #fde68a;
            color: #92400e;
        }

        .alert-light {
            background-color: #f9fafb;
            border-color: #e5e7eb;
            color: #374151;
        }

        .alert-danger {
            background-color: #fee2e2;
            border-color: #fecaca;
            color: #b91c1c;
        }

        .table-scroll-container {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .table-scroll-container table {
            margin-bottom: 0;
            min-width: 920px; /* 220+200+130+280+90 = 920px */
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

        .table-scroll-container::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .table-scroll-container thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f9fafb;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
        }

        .action-buttons {
            display: flex;
            gap: 0.2rem;
            justify-content: center;
        }

        .btn-action {
            width: 24px;
            height: 24px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            border-radius: 0.2rem;
            border: 1px solid transparent;
            transition: all 0.2s;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-action-duplicate {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .btn-action-duplicate:hover {
            background-color: #a7f3d0;
        }

        .btn-action-delete {
            background-color: #fee2e2;
            color: #b91c1c;
            border-color: #fecaca;
        }

        .btn-action-delete:hover {
            background-color: #fecaca;
        }

        input[readonly] {
            background-color: #f8f9fc !important;
            cursor: not-allowed !important;
            border-color: #dee2e6 !important;
            color: #495057 !important;
        }

        .mode-indicator {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 1rem;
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

        .invalid-row {
            background-color: rgba(220, 53, 69, 0.05) !important;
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
            padding: 3rem 1rem;
            background-color: #f9fafb;
            border-radius: 0.375rem;
            color: #6b7280;
        }

        .empty-table-message i {
            font-size: 3rem;
            margin-bottom: 1rem;
            color: #9ca3af;
        }

        .empty-table-message h6 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .empty-table-message p {
            margin-bottom: 1.5rem;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .time-input-group {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        @media (max-width: 768px) {
            .nav-tabs .nav-link {
                padding: 0.5rem 1rem;
                font-size: 0.75rem;
            }

            .table-scroll-container {
                min-width: 100%;
            }

            .btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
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
                            @if (isset($isEditMode) && $isEditMode)
                                Modification Multiple de Cours
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($cours ?? []) }} cours)
                                </span>
                            @else
                                Attribution Multiple de Cours
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> MODE CRÉATION
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if (isset($isEditMode) && $isEditMode)
                                Modifier plusieurs cours simultanément
                            @else
                                Attribuer plusieurs cours à un enseignant
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.cours.index') }}">Cours</a></li>
                        @if (isset($isEditMode) && $isEditMode)
                            <li class="breadcrumb-item active">Modification multiple</li>
                        @else
                            <li class="breadcrumb-item active">Attribution multiple</li>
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
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    @if (isset($isEditMode) && $isEditMode)
                                        <i class="feather-edit me-2"></i>Formulaire de modification multiple
                                        <span class="badge bg-soft-primary text-primary ms-2">
                                            <i class="feather-info me-1"></i>{{ count($cours ?? []) }} cours
                                        </span>
                                    @else
                                        <i class="feather-layers me-2"></i>Formulaire d'attribution multiple
                                        <span class="badge bg-soft-success text-success ms-2">
                                            <i class="feather-info me-1"></i>Création flexible
                                        </span>
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            <a href="{{ route('admin.cours.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                        @if (!isset($isEditMode))
                                            <div data-bs-toggle="tooltip" title="Création simple">
                                                <a href="{{ route('admin.cours.create') }}"
                                                    class="avatar-text avatar-xs bg-success">
                                                    <i class="feather-plus"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                            <div data-bs-toggle="tooltip" title="Options">
                                                <i class="feather-more-vertical"></i>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @if (isset($isEditMode) && $isEditMode)
                                                <a href="{{ route('admin.cours.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des cours
                                                </a>
                                                <a href="{{ route('admin.cours.create') }}" class="dropdown-item">
                                                    <i class="feather-plus me-2"></i>Nouveau cours
                                                </a>
                                            @else
                                                <a href="{{ route('admin.cours.create') }}" class="dropdown-item">
                                                    <i class="feather-plus me-2"></i>Création simple
                                                </a>
                                                <a href="{{ route('admin.cours.create.multiple') }}" class="dropdown-item">
                                                    <i class="feather-layers me-2"></i>Attribution multiple
                                                </a>
                                                <a href="{{ route('admin.cours.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des cours
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="javascript:void(0);" class="dropdown-item" onclick="resetForm()">
                                                    <i class="feather-refresh-cw me-2"></i>Réinitialiser
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <!-- Messages de session -->
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                        <i class="feather-check-circle me-2"></i>
                                        <strong>Succès :</strong> {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                                        <i class="feather-alert-triangle me-2"></i>
                                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                                        <ul class="mb-0 mt-2 ps-4">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @endif

                                <!-- MESSAGE INFORMATIF POUR LE MODE ÉDITION -->
                                @if (isset($isEditMode) && $isEditMode)
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="feather-info fs-4 text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="fw-bold mb-1">
                                                    <i class="feather-edit-3 me-1"></i> Mode édition - Modification
                                                    multiple
                                                </h6>
                                                <p class="mb-0">
                                                    Vous modifiez <strong>{{ count($cours ?? []) }} cours</strong>.
                                                </p>
                                                @if (isset($disable_enseignant) && $disable_enseignant)
                                                    <p class="mb-0 text-warning mt-1">
                                                        <i class="feather-alert-triangle me-1"></i>
                                                        <strong>Tous les cours sont du même enseignant.</strong>
                                                    </p>
                                                @endif
                                                @if (isset($disable_annee_scolaire) && $disable_annee_scolaire)
                                                    <p class="mb-0 text-warning mt-1">
                                                        <i class="feather-alert-triangle me-1"></i>
                                                        <strong>L'année scolaire ne peut pas être modifiée.</strong>
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Onglets -->
                                <ul class="nav nav-tabs" id="coursTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ !isset($isEditMode) ? 'active' : '' }}"
                                            id="enseignant-tab" data-bs-toggle="tab" data-bs-target="#enseignant"
                                            type="button" role="tab">
                                            <i class="feather-user me-2"></i>Enseignant
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ isset($isEditMode) ? 'active' : '' }}" id="cours-tab"
                                            data-bs-toggle="tab" data-bs-target="#cours" type="button" role="tab">
                                            <i class="feather-{{ isset($isEditMode) ? 'edit' : 'calendar' }} me-2"></i>
                                            @if (isset($isEditMode))
                                                Liste des Cours à modifier
                                            @else
                                                Attribution des Cours
                                            @endif
                                        </button>
                                    </li>
                                </ul>

                                <!-- Contenu des onglets -->
                                <div class="tab-content" id="coursTabsContent">
                                    <!-- ===== ONGLET 1 : ENSEIGNANT ===== -->
                                    <div class="tab-pane fade {{ !isset($isEditMode) ? 'show active' : '' }}"
                                        id="enseignant" role="tabpanel">
                                        <form id="enseignantForm">
                                            @csrf

                                            <!-- ✅ Barre de sélection de l'enseignant sur toute la largeur -->
                                            <div class="row mb-4">
                                                <div class="col-12">
                                                    <div class="card border-0 bg-light p-3">
                                                        <div class="row align-items-center">
                                                            <div class="col-md-2">
                                                                <label
                                                                    class="form-label required-field mb-0 fw-bold">Sélectionner
                                                                    le nom de l'enseignant</label>
                                                            </div>
                                                            <div class="col-md-10">
                                                                <select name="enseignant_id" id="enseignantSelect"
                                                                    class="form-select" required
                                                                    {{ isset($isEditMode) && isset($disable_enseignant) && $disable_enseignant ? 'disabled' : '' }}>
                                                                    <option value="">-- Sélectionner un enseignant --
                                                                    </option>
                                                                    @foreach ($enseignants as $enseignant)
                                                                        <option value="{{ $enseignant->id }}"
                                                                            data-photo="{{ $enseignant->photo_url ? Storage::url($enseignant->photo_url) : '' }}"
                                                                            data-matricule="{{ $enseignant->matricule }}"
                                                                            data-specialite="{{ $enseignant->specialite }}"
                                                                            data-email="{{ $enseignant->email }}"
                                                                            data-telephone="{{ $enseignant->telephone }}"
                                                                            {{ old('enseignant_id', $enseignant_id ?? ($firstCour->enseignant_id ?? '')) == $enseignant->id ? 'selected' : '' }}>
                                                                            {{ $enseignant->nom_complet }}
                                                                            ({{ $enseignant->matricule }})
                                                                        </option>
                                                                    @endforeach
                                                                </select>
                                                                @if (isset($isEditMode) && isset($disable_enseignant) && $disable_enseignant)
                                                                    <input type="hidden" name="enseignant_id"
                                                                        value="{{ $enseignant_id ?? ($firstCour->enseignant_id ?? '') }}">
                                                                    <small class="text-muted">L'enseignant ne peut pas être
                                                                        modifié (tous les cours sont du même
                                                                        enseignant)</small>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- ✅ Carte d'informations enseignant (white smoke) -->
                                            <div class="row" id="enseignantInfoCard" style="display: none;">
                                                <div class="col-12">
                                                    <div class="card"
                                                        style="background-color: #f5f5f5; border: 1px solid #e0e0e0; border-radius: 8px;">
                                                        <div class="card-body p-4">
                                                            <div class="row align-items-center">
                                                                <!-- Photo à gauche avec petit espace -->
                                                                <div class="col-md-4 text-center"
                                                                    style="padding-left: 15px;">
                                                                    <div id="enseignantPhotoContainer">
                                                                        <!-- Photo 250x250px avec border-radius 5px -->
                                                                        <div id="enseignantPhotoWrapper"
                                                                            style="display: none;">
                                                                            <div
                                                                                style="width: 250px; height: 250px; border-radius: 5px; overflow: hidden; border: 1px solid #d0d0d0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                                <img id="enseignantPhoto" src=""
                                                                                    alt="Photo"
                                                                                    style="width: 100%; height: 100%; object-fit: cover;">
                                                                            </div>
                                                                        </div>
                                                                        <!-- Placeholder 250x250px -->
                                                                        <div id="enseignantPhotoPlaceholder"
                                                                            style="width: 250px; height: 250px; border-radius: 5px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-size: 100px; font-weight: 600; border: 1px solid #d0d0d0; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                                                                        </div>
                                                                    </div>
                                                                </div>

                                                                <!-- Informations à droite -->
                                                                <div class="col-md-8">
                                                                    <div class="row">
                                                                        <div class="col-md-6">
                                                                            <p class="mb-3"><strong><i
                                                                                        class="feather-user me-2 text-primary"></i>Nom
                                                                                    :</strong> <span id="enseignantNom"
                                                                                    class="fw-normal"></span></p>
                                                                            <p class="mb-3"><strong><i
                                                                                        class="feather-hash me-2 text-primary"></i>Matricule
                                                                                    :</strong> <span
                                                                                    id="enseignantMatricule"
                                                                                    class="fw-normal"></span></p>
                                                                            <p class="mb-3"><strong><i
                                                                                        class="feather-book-open me-2 text-primary"></i>Spécialité
                                                                                    :</strong> <span
                                                                                    id="enseignantSpecialite"
                                                                                    class="fw-normal"></span></p>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <p class="mb-3"><strong><i
                                                                                        class="feather-mail me-2 text-primary"></i>Email
                                                                                    :</strong> <span id="enseignantEmail"
                                                                                    class="fw-normal"></span></p>
                                                                            <p class="mb-3"><strong><i
                                                                                        class="feather-phone me-2 text-primary"></i>Téléphone
                                                                                    :</strong> <span
                                                                                    id="enseignantTelephone"
                                                                                    class="fw-normal"></span></p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <!-- Actions -->
                                        <div class="d-flex justify-content-between align-items-center mt-4">
                                            <div>
                                                @if (!isset($isEditMode))
                                                    <button type="button" class="btn btn-outline-primary"
                                                        onclick="resetForm()">
                                                        <i class="feather-refresh-cw me-2"></i> RÉINITIALISER
                                                    </button>
                                                @endif
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-primary" onclick="goToCoursTab()"
                                                    id="nextToCoursBtn" disabled>
                                                    <i class="feather-arrow-right me-2"></i> SUIVANT : ATTRIBUTION DES
                                                    COURS
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ===== ONGLET 2 : ATTRIBUTION DES COURS ===== -->
                                    <div class="tab-pane fade {{ isset($isEditMode) ? 'show active' : '' }}"
                                        id="cours" role="tabpanel">
                                        <!-- Formulaire principal -->
                                        <form id="multipleCoursForm" method="POST"
                                            action="{{ isset($isEditMode) && $isEditMode ? route('admin.cours.update.multiple') : route('admin.cours.store.multiple') }}"
                                            enctype="multipart/form-data">
                                            @csrf

                                            <!-- METHODE PUT POUR LE MODE ÉDITION -->
                                            @if (isset($isEditMode) && $isEditMode)
                                                @method('PUT')
                                            @endif

                                            <!-- Champs cachés pour les informations générales -->
                                            <input type="hidden" name="enseignant_id" id="enseignant_id_input">
                                            <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input">

                                            <!-- Récapitulatif informations générales -->
                                            <div class="info-card mb-4 py-3">
                                                <div class="row">
                                                    <div class="col-md-4">
                                                        <small><strong>Enseignant :</strong> <span id="recap-enseignant"
                                                                class="fw-bold">-</span></small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small><strong>Année scolaire :</strong> <span id="recap-annee"
                                                                class="fw-bold">-</span></small>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small><strong>Total cours :</strong> <span id="recap-total"
                                                                class="fw-bold text-primary">0</span></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Légende des champs -->
                                            <div class="alert alert-info mb-4 py-2">
                                                <div class="row g-2 text-center">
                                                    <div class="col-md-3">
                                                        <small><i class="feather-info me-1"></i>
                                                            <strong>Classe</strong></small>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small><i class="feather-info me-1"></i>
                                                            <strong>Matière</strong></small>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <small><i class="feather-info me-1"></i>
                                                            <strong>Jour</strong></small>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <small><i class="feather-info me-1"></i>
                                                            <strong>Horaire</strong></small>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <small><i class="feather-info me-1"></i>
                                                            <strong>Actions</strong></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- En-tête du tableau -->
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0">
                                                        @if (isset($isEditMode) && $isEditMode)
                                                            <i class="feather-edit me-2"></i>
                                                            Liste des cours à modifier
                                                        @else
                                                            <i class="feather-calendar me-2"></i>
                                                            Attribution des cours
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted">
                                                        @if (isset($isEditMode) && $isEditMode)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                <i class="feather-check-circle me-1"></i> Mode édition -
                                                                {{ count($cours ?? []) }} cours
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-warning text-warning">
                                                                <i class="feather-plus-circle me-1"></i> Cliquez sur
                                                                "Ajouter un cours"
                                                            </span>
                                                        @endif
                                                    </small>
                                                </div>
                                                @if (!isset($isEditMode))
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        onclick="addNewCoursRow()">
                                                        <i class="feather-plus me-2"></i> Ajouter un cours
                                                    </button>
                                                @endif
                                            </div>

                                            <!-- Tableau des cours avec scroll -->
                                            <div class="table-scroll-container">
                                                <table class="table table-bordered mb-0" id="coursTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="align-middle table-classe text-center">Classe *</th>
                                                            <th class="align-middle table-matiere text-center">Matière *</th>
                                                            <th class="align-middle table-jour text-center">Jour *</th>
                                                            <th class="align-middle table-horaire text-center">Horaire *</th>
                                                            <th class="align-middle text-center table-actions">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="coursTableBody">
                                                        <!-- LES LIGNES SERONT AJOUTÉES DYNAMIQUEMENT -->
                                                    </tbody>
                                                </table>

                                                <!-- Message tableau vide -->
                                                @if (!isset($isEditMode))
                                                    <div id="emptyTableMessage" class="empty-table-message">
                                                        <i class="feather-calendar"></i>
                                                        <h6>Aucun cours ajouté</h6>
                                                        <p>Cliquez sur le bouton <span class="badge bg-success">+ Ajouter
                                                                un cours</span> pour commencer.</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Feedback en temps réel -->
                                            <div class="alert alert-light border py-2 my-3">
                                                <div class="row text-center g-0">
                                                    @if (isset($isEditMode))
                                                        <div class="col-md-4 border-end">
                                                            <small class="d-block text-muted">Cours</small>
                                                            <span class="fw-bold text-primary"
                                                                id="feedback-total">{{ count($cours ?? []) }}</span>
                                                        </div>
                                                        <div class="col-md-4 border-end">
                                                            <small class="d-block text-muted">Valides</small>
                                                            <span class="fw-bold text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="d-block text-muted">Modifications</small>
                                                            <span class="fw-bold text-warning"
                                                                id="feedback-modifications">0</span>
                                                        </div>
                                                    @else
                                                        <div class="col-md-4 border-end">
                                                            <small class="d-block text-muted">Cours ajoutés</small>
                                                            <span class="fw-bold text-primary"
                                                                id="feedback-total">0</span>
                                                        </div>
                                                        <div class="col-md-4 border-end">
                                                            <small class="d-block text-muted">Valides</small>
                                                            <span class="fw-bold text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="d-block text-muted">Statut</small>
                                                            <span class="fw-bold" id="formStatus">Prêt</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>
                                        </form>

                                        <!-- Actions -->
                                        <div class="d-flex justify-content-between align-items-center mt-4">
                                            <button type="button" class="btn btn-secondary"
                                                onclick="goToEnseignantTab()">
                                                <i class="feather-arrow-left me-2"></i>Retour : Enseignant
                                            </button>
                                            <div class="d-flex gap-2">
                                                @if (!isset($isEditMode))
                                                    <button type="button" class="btn btn-outline-primary"
                                                        onclick="resetCoursForm()">
                                                        <i class="feather-refresh-cw me-2"></i> RÉINITIALISER
                                                    </button>
                                                @endif
                                                <button type="button"
                                                    class="btn btn-{{ isset($isEditMode) ? 'primary' : 'success' }}"
                                                    id="saveCoursBtn" onclick="submitCoursForm()">
                                                    <i
                                                        class="feather-{{ isset($isEditMode) ? 'save' : 'save' }} me-2"></i>
                                                    {{ isset($isEditMode) ? 'METTRE À JOUR' : 'CRÉER LES COURS' }}
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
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

    <!-- ✅ MODAL INFORMATIONS SUPPRIMÉ -->
@endsection

@push('scripts')
    <!-- Meta tag pour le CSRF token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // ===== VARIABLES GLOBALES =====
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let coursRows = {};
        let rowCounter = 0;

        // Données des classes depuis le controller
        const classesData = @json($classesData ?? []);
        const matieresData = @json($matieres ?? []);

        @php
            $defaultJours = ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
            $joursArray = $joursSemaine ?? $defaultJours;
        @endphp
        const joursSemaine = @json($joursArray);

        // DIFFÉRENCIATION : MODE CRÉATION vs MODE ÉDITION
        const isEditMode = {{ isset($isEditMode) && $isEditMode ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isEditMode) ? 'true' : 'false' }};

        // ===== DONNÉES POUR LE MODE ÉDITION =====
        @if (isset($isEditMode) && $isEditMode && isset($cours))
            const editCoursData = @json($cours);
            @if (isset($firstCour))
                const firstCourData = @json($firstCour);
            @endif
        @endif

        // ===== INITIALISATION =====
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser les tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Écouter les changements sur la sélection de l'enseignant
            const enseignantSelect = document.getElementById('enseignantSelect');
            if (enseignantSelect && !enseignantSelect.disabled) {
                enseignantSelect.addEventListener('change', function() {
                    updateEnseignantInfo(this);
                    updateNextButton();
                    updateRecap();
                });
            }

            if (isEditMode) {
                // ✅ MODE ÉDITION : CHARGER LES COURS EXISTANTS
                console.log('🔵 Mode édition activé - {{ count($cours ?? []) }} cours');
                loadEditCoursData();

                // Initialiser les infos de l'enseignant
                if (firstCourData && firstCourData.enseignant) {
                    const fakeEvent = {
                        value: firstCourData.enseignant_id
                    };
                    updateEnseignantInfo(fakeEvent);
                }

                // Cacher le bouton d'ajout en mode édition
                const addButton = document.querySelector('button[onclick="addNewCoursRow()"]');
                if (addButton) addButton.style.display = 'none';

                // Activer le bouton suivant
                const nextBtn = document.getElementById('nextToCoursBtn');
                if (nextBtn) nextBtn.disabled = false;

            } else {
                // ✅ MODE CRÉATION : AUCUNE LIGNE PAR DÉFAUT
                console.log('🟢 Mode création activé - 0 cours par défaut');

                const tbody = document.getElementById('coursTableBody');
                if (tbody) {
                    tbody.innerHTML = '';
                }

                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) {
                    emptyMessage.style.display = 'block';
                }

                updateFeedback();
            }

            // Mettre à jour le récapitulatif
            updateRecap();

            // Vérifier si un enseignant est déjà sélectionné (cas d'édition)
            const preselectedEnseignant = document.getElementById('enseignantSelect')?.value;
            if (preselectedEnseignant) {
                updateNextButton();
            }
        });

        // ===== FONCTIONS POUR L'ENSEIGNANT =====
        function updateEnseignantInfo(selectElement) {
            const enseignantId = selectElement.value || selectElement;
            const enseignantInfoCard = document.getElementById('enseignantInfoCard');

            if (!enseignantId) {
                enseignantInfoCard.style.display = 'none';
                return;
            }

            // Récupérer l'option sélectionnée
            let selectedOption;
            if (typeof selectElement === 'object') {
                selectedOption = selectElement.options[selectElement.selectedIndex];
            } else {
                const select = document.getElementById('enseignantSelect');
                selectedOption = select?.querySelector(`option[value="${enseignantId}"]`);
            }

            if (!selectedOption) return;

            // Récupérer les données
            const nom = selectedOption.text.split(' (')[0];
            const matricule = selectedOption.dataset.matricule || '';
            const specialite = selectedOption.dataset.specialite || '';
            const email = selectedOption.dataset.email || '';
            const telephone = selectedOption.dataset.telephone || '';
            const photo = selectedOption.dataset.photo || '';

            // Afficher les informations
            document.getElementById('enseignantNom').textContent = nom;
            document.getElementById('enseignantMatricule').textContent = matricule;
            document.getElementById('enseignantSpecialite').textContent = specialite || 'Non spécifiée';
            document.getElementById('enseignantEmail').textContent = email || 'Non renseigné';
            document.getElementById('enseignantTelephone').textContent = telephone || 'Non renseigné';

            // Gérer la photo
            const photoWrapper = document.getElementById('enseignantPhotoWrapper');
            const photoImg = document.getElementById('enseignantPhoto');
            const photoPlaceholder = document.getElementById('enseignantPhotoPlaceholder');

            if (photo) {
                photoImg.src = photo;
                photoWrapper.style.display = 'block';
                photoPlaceholder.style.display = 'none';
            } else {
                photoWrapper.style.display = 'none';
                photoPlaceholder.style.display = 'flex';
                photoPlaceholder.textContent = nom.charAt(0).toUpperCase();
            }

            enseignantInfoCard.style.display = 'block';
        }

        function updateNextButton() {
            const enseignantId = document.getElementById('enseignantSelect')?.value;
            const nextBtn = document.getElementById('nextToCoursBtn');

            if (enseignantId) {
                nextBtn.disabled = false;
            } else {
                nextBtn.disabled = true;
            }
        }

      function loadEditCoursData() {
    console.log('Données des cours reçues:', editCoursData);
    
    // Vérifier que les heures formatées sont présentes
    if (editCoursData && editCoursData.length > 0) {
        editCoursData.forEach((cours, i) => {
            console.log(`Cours ${i}:`, {
                id: cours.id,
                heure_debut: cours.heure_debut,
                heure_fin: cours.heure_fin,
                heure_debut_formate: cours.heure_debut_formate,
                heure_fin_formate: cours.heure_fin_formate
            });
        });
    }
    
    const tbody = document.getElementById('coursTableBody');
    tbody.innerHTML = '';

    if (editCoursData && editCoursData.length > 0) {
        editCoursData.forEach((cours, index) => {
            addEditCoursRow(cours, index);
        });
    }

    updateFeedback();
}

        // ===== AJOUTER UNE LIGNE COURS EN MODE ÉDITION =====
function addEditCoursRow(cours, index) {
    const tbody = document.getElementById('coursTableBody');
    const rowId = `cours-${++rowCounter}`;

    const row = document.createElement('tr');
    row.id = rowId;
    row.className = 'cours-row fade-in';
    row.dataset.coursId = cours.id;

    // ✅ UTILISER LES VALEURS FORMATÉES
    const heureDebut = cours.heure_debut_formate || '';
    const heureFin = cours.heure_fin_formate || '';

    // Debug - pour voir ce qu'on reçoit
    console.log('Cours:', cours.id, 'Heure debut:', heureDebut, 'Heure fin:', heureFin);

    row.innerHTML = `
        <input type="hidden" name="cours[${index}][id]" value="${cours.id || ''}">
        
        <td class="align-middle table-classe">
            <select class="form-select form-select-xs classe-select" 
                    name="cours[${index}][classe_id]"
                    required
                    onchange="validateCoursRow('${rowId}'); updateFeedback()">
                <option value="">-- Choisir une classe --</option>
                ${generateClasseOptions(cours.classe_id)}
            </select>
        </td>
        
        <td class="align-middle table-matiere">
            <select class="form-select form-select-xs matiere-select" 
                    name="cours[${index}][matiere_id]"
                    required
                    onchange="validateCoursRow('${rowId}'); updateFeedback()">
                <option value="">-- Choisir une matière --</option>
                @foreach ($matieres as $matiere)
                    <option value="{{ $matiere->id }}" 
                            ${cours.matiere_id == {{ $matiere->id }} ? 'selected' : ''}>
                        {{ $matiere->nom }}
                    </option>
                @endforeach
            </select>
        </td>
        
        <td class="align-middle table-jour">
            <select class="form-select form-select-xs jour-select" 
                    name="cours[${index}][jour_semaine]"
                    required
                    onchange="validateCoursRow('${rowId}'); updateFeedback()">
                <option value="">-- Choisir un jour --</option>
                @foreach ($joursSemaine as $jour)
                    <option value="{{ $jour }}" 
                            ${cours.jour_semaine == '{{ $jour }}' ? 'selected' : ''}>
                        {{ ucfirst($jour) }}
                    </option>
                @endforeach
            </select>
        </td>
        
        <td class="align-middle table-horaire">
            <div class="d-flex align-items-center justify-content-center time-input-group">
                <input type="time" 
                       class="form-control form-control-xs heure-debut-input" 
                       name="cours[${index}][heure_debut]" 
                       value="${heureDebut}"
                       required
                       onchange="validateCoursRow('${rowId}'); updateFeedback()">
                <span class="mx-1">-</span>
                <input type="time" 
                       class="form-control form-control-xs heure-fin-input" 
                       name="cours[${index}][heure_fin]" 
                       value="${heureFin}"
                       required
                       onchange="validateCoursRow('${rowId}'); updateFeedback()">
            </div>
        </td>
        
        <td class="align-middle text-center">
            <div class="action-buttons">
                @if (!isset($isEditMode))
                    <button type="button" class="btn-action btn-action-delete" onclick="removeCoursRow('${rowId}')" title="Supprimer">
                        <i class="feather-trash-2"></i>
                    </button>
                @endif
            </div>
        </td>
    `;

    tbody.appendChild(row);
    validateCoursRow(rowId);
    return rowId;
}
        // Générer les options de classe avec le nom de la section concaténé
        function generateClasseOptions(selectedId) {
            let options = '';
            classesData.forEach(classe => {
                const selected = classe.id == selectedId ? 'selected' : '';
                const sectionText = classe.section?.nom ? ` - ${classe.section.nom}` : '';
                options += `<option value="${classe.id}" ${selected}>
                    ${classe.nom}${sectionText}
                </option>`;
            });
            return options;
        }

        // ===== AJOUTER UNE LIGNE EN MODE CRÉATION =====
        function addNewCoursRow() {
            if (isEditMode) {
                console.warn('⚠️ Impossible d\'ajouter un cours en mode édition');
                return null;
            }

            const tbody = document.getElementById('coursTableBody');
            const rowId = `cours-${++rowCounter}`;
            const coursIndex = rowCounter;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) {
                emptyMessage.style.display = 'none';
            }

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'cours-row fade-in';

            row.innerHTML = `
                <td class="align-middle table-classe">
                    <select class="form-select form-select-xs classe-select" 
                            name="cours[${coursIndex}][classe_id]"
                            required
                            onchange="validateCoursRow('${rowId}'); updateFeedback()">
                        <option value="">-- Choisir une classe --</option>
                        ${generateClasseOptionsForCreation()}
                    </select>
                </td>
                
                <td class="align-middle table-matiere">
                    <select class="form-select form-select-xs matiere-select" 
                            name="cours[${coursIndex}][matiere_id]"
                            required
                            onchange="validateCoursRow('${rowId}'); updateFeedback()">
                        <option value="">-- Choisir une matière --</option>
                        @foreach ($matieres as $matiere)
                            <option value="{{ $matiere->id }}">
                                {{ $matiere->nom }}
                            </option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle table-jour">
                    <select class="form-select form-select-xs jour-select" 
                            name="cours[${coursIndex}][jour_semaine]"
                            required
                            onchange="validateCoursRow('${rowId}'); updateFeedback()">
                        <option value="">-- Choisir un jour --</option>
                        @foreach ($joursSemaine as $jour)
                            <option value="{{ $jour }}">{{ ucfirst($jour) }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle table-horaire">
                    <div class="d-flex align-items-center justify-content-center time-input-group">
                        <input type="time" 
                               class="form-control form-control-xs heure-debut-input" 
                               name="cours[${coursIndex}][heure_debut]" 
                               value="08:00"
                               required
                               onchange="validateCoursRow('${rowId}'); updateFeedback()">
                        <span class="mx-1">-</span>
                        <input type="time" 
                               class="form-control form-control-xs heure-fin-input" 
                               name="cours[${coursIndex}][heure_fin]" 
                               value="10:00"
                               required
                               onchange="validateCoursRow('${rowId}'); updateFeedback()">
                    </div>
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateCoursRow('${rowId}')" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeCoursRow('${rowId}')" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);
            validateCoursRow(rowId);
            updateFeedback();

            return rowId;
        }

        // Générer les options de classe avec le nom de la section concaténé pour la création
        function generateClasseOptionsForCreation() {
            let options = '<option value="">-- Choisir une classe --</option>';
            classesData.forEach(classe => {
                const sectionText = classe.section?.nom ? ` - ${classe.section.nom}` : '';
                options += `<option value="${classe.id}">
                    ${classe.nom}${sectionText}
                </option>`;
            });
            return options;
        }

        // ===== VALIDATION D'UNE LIGNE =====
        function validateCoursRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            const classe = row.querySelector('.classe-select')?.value || '';
            const matiere = row.querySelector('.matiere-select')?.value || '';
            const jour = row.querySelector('.jour-select')?.value || '';
            const heureDebut = row.querySelector('.heure-debut-input')?.value || '';
            const heureFin = row.querySelector('.heure-fin-input')?.value || '';

            let isValid = true;

            // Validation classe
            const classeSelect = row.querySelector('.classe-select');
            if (!classe) {
                classeSelect?.classList.add('invalid-field');
                classeSelect?.classList.remove('valid-field');
                isValid = false;
            } else {
                classeSelect?.classList.remove('invalid-field');
                classeSelect?.classList.add('valid-field');
            }

            // Validation matière
            const matiereSelect = row.querySelector('.matiere-select');
            if (!matiere) {
                matiereSelect?.classList.add('invalid-field');
                matiereSelect?.classList.remove('valid-field');
                isValid = false;
            } else {
                matiereSelect?.classList.remove('invalid-field');
                matiereSelect?.classList.add('valid-field');
            }

            // Validation jour
            const jourSelect = row.querySelector('.jour-select');
            if (!jour) {
                jourSelect?.classList.add('invalid-field');
                jourSelect?.classList.remove('valid-field');
                isValid = false;
            } else {
                jourSelect?.classList.remove('invalid-field');
                jourSelect?.classList.add('valid-field');
            }

            // Validation horaire
            const debutInput = row.querySelector('.heure-debut-input');
            const finInput = row.querySelector('.heure-fin-input');

            if (!heureDebut || !heureFin) {
                debutInput?.classList.add('invalid-field');
                finInput?.classList.add('invalid-field');
                isValid = false;
            } else if (heureDebut >= heureFin) {
                debutInput?.classList.add('invalid-field');
                finInput?.classList.add('invalid-field');
                isValid = false;
            } else {
                debutInput?.classList.remove('invalid-field');
                debutInput?.classList.add('valid-field');
                finInput?.classList.remove('invalid-field');
                finInput?.classList.add('valid-field');
            }

            row.classList.remove('valid-row', 'invalid-row');
            if (isValid) {
                row.classList.add('valid-row');
            } else {
                row.classList.add('invalid-row');
            }

            return isValid;
        }

        // ===== VALIDATION GLOBALE =====
        function validateEnseignantInfo() {
            const enseignantId = document.getElementById('enseignantSelect')?.value;

            // ✅ Uniquement vérifier l'enseignant, l'année est automatique
            if (!enseignantId) return false;

            return true;
        }

        function validateAllCours() {
            const rows = document.querySelectorAll('#coursTableBody tr');
            let validCount = 0;
            let totalRows = rows.length;
            
            rows.forEach(row => {
                if (validateCoursRow(row.id)) {
                    validCount++;
                }
            });

            return {
                validCount,
                totalRows
            };
        }

        // ===== FEEDBACK =====
        function updateFeedback() {
            const validation = validateAllCours();

            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;

            if (isCreateMode) {
                const statusElement = document.getElementById('formStatus');
                if (statusElement) {
                    if (validation.totalRows === 0) {
                        statusElement.textContent = 'Aucun cours';
                        statusElement.className = 'fw-bold text-secondary';
                    } else if (validation.validCount === validation.totalRows) {
                        statusElement.textContent = '✓ Prêt';
                        statusElement.className = 'fw-bold text-success';
                    } else if (validation.validCount > 0) {
                        statusElement.textContent = `${validation.validCount}/${validation.totalRows} valide(s)`;
                        statusElement.className = 'fw-bold text-warning';
                    } else {
                        statusElement.textContent = '✗ Incomplet';
                        statusElement.className = 'fw-bold text-danger';
                    }
                }
            }

            // Mettre à jour le récapitulatif
            document.getElementById('recap-total').textContent = validation.totalRows;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage && isCreateMode) {
                emptyMessage.style.display = validation.totalRows === 0 ? 'block' : 'none';
            }
        }

        function updateRecap() {
            // Enseignant
            const enseignantSelect = document.getElementById('enseignantSelect');
            const enseignantText = enseignantSelect?.options[enseignantSelect.selectedIndex]?.text.split(' (')[0] || '-';
            document.getElementById('recap-enseignant').textContent = enseignantText;

            // ✅ Année scolaire fixe depuis PHP
            document.getElementById('recap-annee').textContent =
                '{{ $currentAcademicYear->annee_scolaire ?? ($currentAcademicYear->annee ?? '-') }}';

            // Mettre à jour les champs cachés
            document.getElementById('enseignant_id_input').value = enseignantSelect?.value || '';
        }

        // ===== ACTIONS SUR LES LIGNES =====
        function duplicateCoursRow(rowId) {
            if (isEditMode) {
                console.warn('⚠️ Impossible de dupliquer en mode édition');
                return;
            }

            const sourceRow = document.getElementById(rowId);
            if (!sourceRow) return;

            const newRowId = addNewCoursRow();
            const newRow = document.getElementById(newRowId);

            // Copier les valeurs
            const fieldsToCopy = [
                '.classe-select', '.matiere-select', '.jour-select',
                '.heure-debut-input', '.heure-fin-input'
            ];

            fieldsToCopy.forEach(selector => {
                const sourceField = sourceRow.querySelector(selector);
                const targetField = newRow.querySelector(selector);
                if (sourceField && targetField) {
                    targetField.value = sourceField.value;
                }
            });

            validateCoursRow(newRowId);
            updateFeedback();
        }

        function removeCoursRow(rowId) {
            if (isEditMode) {
                console.warn('⚠️ Impossible de supprimer en mode édition');
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Vous ne pouvez pas supprimer de cours en mode édition.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#3454d1'
                });
                return;
            }

            Swal.fire({
                title: 'Confirmer la suppression',
                html: '<p>Êtes-vous sûr de vouloir supprimer ce cours ?</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const row = document.getElementById(rowId);
                    if (row) {
                        row.remove();
                        updateFeedback();
                    }
                }
            });
        }

        // ===== NAVIGATION =====
        function goToEnseignantTab() {
            const enseignantTab = new bootstrap.Tab(document.getElementById('enseignant-tab'));
            enseignantTab.show();
        }

        function goToCoursTab() {
            if (!validateEnseignantInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Informations incomplètes',
                    text: 'Veuillez sélectionner un enseignant.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }
            updateRecap();
            const coursTab = new bootstrap.Tab(document.getElementById('cours-tab'));
            coursTab.show();
        }

        // ===== RÉINITIALISATION =====
        function resetCoursForm() {
            if (isEditMode) {
                console.warn('⚠️ Impossible de réinitialiser en mode édition');
                return;
            }

            Swal.fire({
                title: 'Réinitialiser',
                text: 'Voulez-vous vraiment supprimer tous les cours ajoutés ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const tbody = document.getElementById('coursTableBody');
                    tbody.innerHTML = '';
                    rowCounter = 0;

                    const emptyMessage = document.getElementById('emptyTableMessage');
                    if (emptyMessage) {
                        emptyMessage.style.display = 'block';
                    }

                    updateFeedback();
                }
            });
        }

        function resetForm() {
            if (isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'La réinitialisation n\'est pas disponible en mode édition.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#3454d1'
                });
                return;
            }

            Swal.fire({
                title: 'Réinitialiser',
                text: 'Réinitialiser toutes les informations du formulaire ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('enseignantForm').reset();
                    document.getElementById('enseignantInfoCard').style.display = 'none';
                    resetCoursForm();
                    updateRecap();
                    updateNextButton();
                }
            });
        }

        // ===== FONCTION PRINCIPALE DE SOUMISSION =====
        function submitCoursForm() {
            if (!validateEnseignantInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Informations incomplètes',
                    text: 'Veuillez sélectionner un enseignant.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#f59e0b'
                });
                goToEnseignantTab();
                return;
            }

            const validation = validateAllCours();

            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun cours',
                    text: 'Veuillez ajouter au moins un cours.',
                    confirmButtonText: 'Ajouter un cours',
                    confirmButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed) {
                        addNewCoursRow();
                    }
                });
                return;
            }

            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cours incomplets',
                    text: 'Veuillez remplir tous les champs obligatoires pour chaque cours.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }

            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Cours incomplets',
                    text: `${validation.validCount}/${validation.totalRows} cours sont valides. Voulez-vous continuer quand même ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Oui, continuer',
                    cancelButtonText: 'Vérifier',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitForm();
                    }
                });
                return;
            }

            submitForm();
        }

        // ===== SOUMISSION DU FORMULAIRE =====
        function submitForm() {
            updateRecap();

            const form = document.getElementById('multipleCoursForm');
            const formData = new FormData(form);

            // ✅ MODE CRÉATION : RÉINDEXATION COMPLÈTE
            if (isCreateMode) {
                // Supprimer tous les champs cours existants
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('cours[')) {
                        keysToDelete.push(pair[0]);
                    }
                }
                keysToDelete.forEach(key => formData.delete(key));

                // Récupérer toutes les lignes
                const rows = document.querySelectorAll('#coursTableBody tr');

                // Réindexer et ajouter chaque cours
                rows.forEach((row, index) => {
                    // 📝 CHAMPS OBLIGATOIRES
                    const classeSelect = row.querySelector('.classe-select');
                    if (classeSelect && classeSelect.value) {
                        formData.append(`cours[${index}][classe_id]`, classeSelect.value);
                    }

                    const matiereSelect = row.querySelector('.matiere-select');
                    if (matiereSelect && matiereSelect.value) {
                        formData.append(`cours[${index}][matiere_id]`, matiereSelect.value);
                    }

                    const jourSelect = row.querySelector('.jour-select');
                    if (jourSelect && jourSelect.value) {
                        formData.append(`cours[${index}][jour_semaine]`, jourSelect.value);
                    }

                    const heureDebut = row.querySelector('.heure-debut-input');
                    if (heureDebut && heureDebut.value) {
                        formData.append(`cours[${index}][heure_debut]`, heureDebut.value);
                    }

                    const heureFin = row.querySelector('.heure-fin-input');
                    if (heureFin && heureFin.value) {
                        formData.append(`cours[${index}][heure_fin]`, heureFin.value);
                    }
                });
            }

            // ✅ MODE ÉDITION : Conserver les IDs
            if (isEditMode) {
                if (!formData.has('_method')) {
                    formData.append('_method', 'PUT');
                }
            }

            // Afficher le chargement
            Swal.fire({
                title: isEditMode ? 'Modification en cours...' : 'Création en cours...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });

            // Envoyer la requête
            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès !',
                            text: data.message,
                            confirmButtonText: 'Voir la liste',
                            confirmButtonColor: isEditMode ? '#3454d1' : '#10b981'
                        }).then(() => {
                            if (data.redirect_url) {
                                window.location.href = data.redirect_url;
                            } else {
                                window.location.href = '{{ route('admin.cours.index') }}';
                            }
                        });
                    } else {
                        let errorMessage = data.message || 'Une erreur est survenue';
                        if (data.errors) {
                            errorMessage = '<ul>';
                            if (Array.isArray(data.errors)) {
                                data.errors.forEach(err => {
                                    errorMessage += `<li>${err}</li>`;
                                });
                            } else {
                                Object.values(data.errors).forEach(errors => {
                                    if (Array.isArray(errors)) {
                                        errors.forEach(err => {
                                            errorMessage += `<li>${err}</li>`;
                                        });
                                    } else {
                                        errorMessage += `<li>${errors}</li>`;
                                    }
                                });
                            }
                            errorMessage += '</ul>';
                        }

                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            html: errorMessage,
                            confirmButtonText: 'Compris',
                            confirmButtonColor: '#dc3545'
                        });
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Une erreur technique est survenue. Veuillez réessayer.',
                        confirmButtonText: 'Compris',
                        confirmButtonColor: '#dc3545'
                    });
                });
        }
    </script>
@endpush