@extends('base')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple d'Inscriptions - SchoolApp RDC
    @else
        Inscription Multiple - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ===== STYLES PROFESSIONNELS POUR INSCRIPTIONS ===== */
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

        .bg-danger {
            background-color: #ef4444;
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

        .bg-soft-info {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .text-info {
            color: #3b82f6 !important;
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
            background-color: transparent;
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: white;
            border-color: #e5e7eb #e5e7eb #fff;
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

        .form-control,
        .form-select {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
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
            font-size: 0.875rem;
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
        }

        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #0da271;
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

        .table-bordered th,
        .table-bordered td {
            border: 1px solid #e5e7eb;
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

        .table input[type="date"].form-control-xs {
            font-size: 0.65rem !important;
            padding: 0.15rem 0.25rem !important;
            width: 95px !important;
            min-width: 95px !important;
        }

        .table input[type="number"].form-control-xs {
            text-align: center;
            font-size: 0.7rem !important;
            padding: 0.15rem 0.2rem !important;
            width: 45px !important;
            min-width: 45px !important;
        }

        /* LARGEURS OPTIMISÉES POUR INSCRIPTIONS */
        .table-child-image {
            width: 60px;
            min-width: 60px;
        }

        .table-child-nom {
            width: 150px;
            min-width: 150px;
        }

        .table-child-date {
            width: 95px;
            min-width: 95px;
        }

        .table-child-sex {
            width: 70px;
            min-width: 70px;
        }

        .table-child-sex select {
            text-align: center;
            font-weight: 600;
        }

        .table-child-lieu {
            width: 100px;
            min-width: 100px;
        }

        .table-child-nationalite {
            width: 80px;
            min-width: 80px;
        }

        .table-child-classe {
            width: 150px;
            min-width: 150px;
        }

        .table-child-ecole {
            width: 90px;
            min-width: 90px;
        }

        .table-child-pourcentage {
            width: 45px;
            min-width: 45px;
        }

        .table-child-actions {
            width: 70px;
            min-width: 70px;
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

        .alert-light {
            background-color: #f9fafb;
            border-color: #e5e7eb;
            color: #374151;
        }

        .modal-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
        }

        .modal-title {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
        }

        .modal-body {
            padding: 1.5rem;
        }

        .modal-footer {
            border-top: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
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
            min-width: 1000px;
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
            width: 22px;
            height: 22px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.65rem;
            border-radius: 0.2rem;
            border: 1px solid transparent;
            transition: all 0.2s;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-action-info {
            background-color: #dbeafe;
            color: #1e40af;
            border-color: #93c5fd;
        }

        .btn-action-info:hover {
            background-color: #bfdbfe;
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

        .image-upload-btn:hover {
            background-color: #f8f9fa;
            border-color: #6c757d !important;
        }

        .image-preview-cell img {
            transition: transform 0.2s;
            border: 1px solid #dee2e6;
        }

        .image-preview-cell img:hover {
            transform: scale(1.05);
        }

        .image-thumbnail {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 4px;
            cursor: pointer;
        }

        .change-images-btn {
            position: absolute;
            top: -8px;
            right: -8px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #007bff;
            color: white;
            border: none;
            font-size: 0.6rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 10;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        .change-images-btn:hover {
            background: #0056b3;
        }

        .image-preview-wrapper {
            position: relative;
            display: inline-block;
        }

        input[readonly] {
            background-color: #f8f9fc !important;
            cursor: not-allowed !important;
            border-color: #dee2e6 !important;
            color: #495057 !important;
        }

        .edit-mode-indicator {
            display: inline-block;
            margin-left: 10px;
            font-size: 0.75rem;
            font-weight: normal;
        }

        .student-edit-badge {
            background-color: #3454d1;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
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

        .edit-mode-badge {
            background-color: #ffc107;
            color: #212529;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }

        .single-row-mode {
            border-left: 4px solid #3454d1;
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

        .flexible-mode-badge {
            background-color: #8b5cf6;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }

        .info-message {
            background-color: #e0f2fe;
            border-left: 4px solid #0284c7;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        .info-message i {
            color: #0284c7;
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

        .required-field-modal::after {
            content: " *";
            color: #ef4444;
            font-weight: bold;
        }

        .modal-required-note {
            font-size: 0.8rem;
            color: #ef4444;
            margin-top: 0.5rem;
            padding: 0.5rem;
            background-color: #fef2f2;
            border-radius: 0.375rem;
            border-left: 3px solid #ef4444;
        }

        .modal-required-note i {
            margin-right: 0.25rem;
        }

        /* Style pour le select du sexe */
        .table-child-sex select {
            text-align: center;
            font-weight: 600;
            padding: 0.15rem 0.2rem !important;
        }

        .table-child-sex select option {
            text-align: center;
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
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modification de l'élève
                                @if (isset($matricule))
                                    <span class="student-edit-badge">Matricule: {{ $matricule }}</span>
                                @endif
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION (1 élève)
                                </span>
                            @else
                                Inscription Multiple
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-user-plus me-1"></i> MODE CRÉATION FLEXIBLE
                                </span>
                                <span class="flexible-mode-badge">
                                    <i class="feather-zap me-1"></i> Aucun enfant par défaut
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modifier les informations de l'élève et du parent
                            @else
                                Inscrire un ou plusieurs enfants pour un même parent
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        @if (isset($isMassEdit) && $isMassEdit)
                            <li class="breadcrumb-item"><a href="{{ route('admin.eleves.index') }}">Élèves</a></li>
                            <li class="breadcrumb-item active">Modification</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ route('admin.inscription.index') }}">Inscriptions</a>
                            </li>
                            <li class="breadcrumb-item active">Inscription multiple</li>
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
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        <i class="feather-edit me-2"></i>Formulaire de modification
                                        <span class="edit-mode-indicator badge bg-soft-primary text-primary">
                                            <i class="feather-info me-1"></i>Mode édition - 1 élève
                                        </span>
                                    @else
                                        <i class="feather-user-plus me-2"></i>Formulaire d'Inscription Multiple
                                        <span class="edit-mode-indicator badge bg-soft-success text-success">
                                            <i class="feather-info me-1"></i>Mode création flexible
                                        </span>
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                <a href="{{ route('admin.eleves.index') }}"
                                                    class="avatar-text avatar-xs bg-warning">
                                                    <i class="feather-arrow-left"></i>
                                                </a>
                                            @else
                                                <a href="{{ route('admin.inscription.index') }}"
                                                    class="avatar-text avatar-xs bg-warning">
                                                    <i class="feather-arrow-left"></i>
                                                </a>
                                            @endif
                                        </div>
                                        @if (!isset($isMassEdit))
                                            <div data-bs-toggle="tooltip" title="Inscription simple">
                                                <a href="{{ route('admin.inscription.create') }}"
                                                    class="avatar-text avatar-xs bg-success">
                                                    <i class="feather-user-plus"></i>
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
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                <a href="{{ route('admin.eleves.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des élèves
                                                </a>
                                                <a href="{{ route('admin.inscription.create') }}" class="dropdown-item">
                                                    <i class="feather-user-plus me-2"></i>Nouvelle inscription
                                                </a>
                                            @else
                                                <a href="{{ route('admin.inscription.create') }}" class="dropdown-item">
                                                    <i class="feather-user-plus me-2"></i>Inscription simple
                                                </a>
                                                <a href="{{ route('admin.inscription.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des inscriptions
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="javascript:void(0);" class="dropdown-item"
                                                    onclick="handleResetParent()">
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
                                @if (isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="feather-info fs-4 text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="fw-bold mb-1">
                                                    <i class="feather-edit-3 me-1"></i> Mode édition - Modification d'un
                                                    élève
                                                </h6>
                                                <p class="mb-0">
                                                    Vous modifiez l'élève
                                                    <strong>{{ $nom_complet_eleve ?? $inscription->nom_complet_eleve ?? '' }}</strong>
                                                    @if (isset($matricule))
                                                        (Matricule: <strong>{{ $matricule }}</strong>)
                                                    @endif
                                                </p>
                                                <p class="mb-0 text-warning mt-1">
                                                    <i class="feather-alert-triangle me-1"></i>
                                                    <strong>L'année scolaire et l'établissement ne peuvent pas être
                                                        modifiés.</strong>
                                                </p>
                                                <p class="mb-0 mt-1 text-primary">
                                                    <i class="feather-info me-1"></i>
                                                    <strong>Vous ne pouvez modifier qu'un seul élève à la fois.</strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- MESSAGE INFORMATIF POUR LE MODE CRÉATION -->
                                    <div class="info-message mb-4">
                                        <div class="d-flex align-items-center">
                                            <i class="feather-zap fs-4 me-3"></i>
                                            <div>
                                                <strong>Mode flexible activé !</strong>
                                                <p class="mb-0 text-muted">
                                                    Commencez par ajouter des enfants avec le bouton
                                                    <span class="badge bg-success mx-1">+ Ajouter un enfant</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Onglets -->
                                <ul class="nav nav-tabs" id="inscriptionTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ !isset($isMassEdit) ? 'active' : '' }}"
                                            id="parent-tab" data-bs-toggle="tab" data-bs-target="#parent" type="button"
                                            role="tab">
                                            <i class="feather-user me-2"></i>Parent
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link {{ isset($isMassEdit) ? 'active' : '' }}"
                                            id="children-tab" data-bs-toggle="tab" data-bs-target="#children"
                                            type="button" role="tab">
                                            <i class="feather-{{ isset($isMassEdit) ? 'user' : 'users' }} me-2"></i>
                                            @if (isset($isMassEdit))
                                                Élève
                                            @else
                                                Enfants
                                            @endif
                                        </button>
                                    </li>
                                </ul>

                                <!-- Contenu des onglets -->
                                <div class="tab-content" id="inscriptionTabsContent">
                                    <!-- ===== ONGLET 1 : PARENT ===== -->
                                    <div class="tab-pane fade {{ !isset($isMassEdit) ? 'show active' : '' }}"
                                        id="parent" role="tabpanel">
                                        <form id="parentForm">
                                            @csrf
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label required-field">Nom complet parent</label>
                                                    <input type="text" name="parent_nom_complet"
                                                        class="form-control" required
                                                        value="{{ old('parent_nom_complet', $parent_nom_complet ?? $demandeur_nom_complet ?? ($inscription->nom_complet_parent ?? '')) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required-field">Sexe</label>
                                                    <select name="parent_sexe" class="form-select" required>
                                                        <option value="">--</option>
                                                        <option value="M"
                                                            {{ (old('parent_sexe', $parent_sexe ?? '') == 'M') ? 'selected' : '' }}>
                                                            M</option>
                                                        <option value="F"
                                                            {{ (old('parent_sexe', $parent_sexe ?? '') == 'F') ? 'selected' : '' }}>
                                                            F</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required-field">Téléphone</label>
                                                    <input type="tel" name="parent_telephone" class="form-control"
                                                        required
                                                        value="{{ old('parent_telephone', $parent_telephone ?? $demandeur_telephone ?? ($inscription->telephone_parent ?? '')) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="parent_email" class="form-control"
                                                        value="{{ old('parent_email', $parent_email ?? $demandeur_email ?? ($inscription->email_parent ?? '')) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required-field">Lien légal</label>
                                                    <select name="parent_type" class="form-select" required>
                                                        <option value="">--</option>
                                                        <option value="pere"
                                                            {{ (old('parent_type', $parent_type ?? $demandeur_lien_legal ?? ($inscription->lien_legal ?? '')) == 'pere') ? 'selected' : '' }}>
                                                            Père</option>
                                                        <option value="mere"
                                                            {{ (old('parent_type', $parent_type ?? $demandeur_lien_legal ?? ($inscription->lien_legal ?? '')) == 'mere') ? 'selected' : '' }}>
                                                            Mère</option>
                                                        <option value="tuteur"
                                                            {{ (old('parent_type', $parent_type ?? $demandeur_lien_legal ?? ($inscription->lien_legal ?? '')) == 'tuteur') ? 'selected' : '' }}>
                                                            Tuteur</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Profession</label>
                                                    <input type="text" name="parent_profession" class="form-control"
                                                        value="{{ old('parent_profession', $parent_profession ?? $demandeur_profession ?? ($inscription->profession_parent ?? '')) }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required-field">Année scolaire</label>
                                                    <select name="annee_scolaire_id" class="form-select" required
                                                        {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                        <option value="">--</option>
                                                        @foreach ($academicYears as $year)
                                                            @php
                                                                // ✅ SÉLECTION AUTOMATIQUE DE L'ANNÉE EN COURS
                                                                $selectedYear = old(
                                                                    'annee_scolaire_id',
                                                                    $selected_annee_scolaire_id ?? ($inscription->annee_scolaire_id ?? ($currentAcademicYear->id ?? '')),
                                                                );
                                                            @endphp
                                                            <option value="{{ $year->id }}"
                                                                {{ $selectedYear == $year->id ? 'selected' : '' }}>
                                                                {{ $year->annee_scolaire ?? $year->annee }}
                                                                @if ($year->statut == 'en_cours' || $year->id == ($currentAcademicYear->id ?? ''))
                                                                    (En cours)
                                                                @endif
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @if (isset($isMassEdit))
                                                        <input type="hidden" name="annee_scolaire_id"
                                                            value="{{ $selected_annee_scolaire_id ?? ($inscription->annee_scolaire_id ?? '') }}">
                                                        <small class="text-muted">Non modifiable</small>
                                                    @endif
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label required-field">Établissement</label>
                                                    <select name="etablissement_id" class="form-select" required
                                                        {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                        <option value="">--</option>
                                                        @foreach ($etablissements as $etab)
                                                            <option value="{{ $etab->id }}"
                                                                {{ old('etablissement_id', $selected_etablissement_id ?? ($inscription->etablissement_id ?? ($userEtablissementId ?? ''))) == $etab->id ? 'selected' : '' }}>
                                                                {{ $etab->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @if (isset($isMassEdit))
                                                        <input type="hidden" name="etablissement_id"
                                                            value="{{ $selected_etablissement_id ?? ($inscription->etablissement_id ?? '') }}">
                                                        <small class="text-muted">Non modifiable</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="button" class="btn btn-primary" onclick="goToChildrenTab()">
                                                @if (isset($isMassEdit))
                                                    Élève
                                                @else
                                                    Enfants
                                                @endif
                                                <i class="feather-arrow-right ms-2"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- ===== ONGLET 2 : ENFANTS ===== -->
                                    <div class="tab-pane fade {{ isset($isMassEdit) ? 'show active' : '' }}"
                                        id="children" role="tabpanel">
                                        <form id="multipleInscriptionForm" method="POST"
                                            action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.inscription.update.multiple') : route('admin.inscription.storeMultiple') }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                @method('PUT')
                                            @endif

                                            <!-- CHAMPS CACHÉS POUR LE MODE ÉDITION -->
                                            @if (isset($inscription) && $inscription)
                                                <input type="hidden" name="enfants[0][id]"
                                                    value="{{ $inscription->id }}">
                                            @endif
                                            @if (isset($eleve_id))
                                                <input type="hidden" name="enfants[0][eleve_id]"
                                                    value="{{ $eleve_id }}">
                                            @endif

                                            <!-- CHAMPS CACHÉS POUR AUTO VALIDATION -->
                                            @if (!isset($isMassEdit))
                                                <input type="hidden" name="auto_validate" id="auto_validate_input"
                                                    value="0">
                                            @endif

                                            <!-- Champs cachés parent -->
                                            <input type="hidden" name="parent_nom_complet"
                                                id="parent_nom_complet_input">
                                            <input type="hidden" name="parent_sexe" id="parent_sexe_input">
                                            <input type="hidden" name="parent_telephone" id="parent_telephone_input">
                                            <input type="hidden" name="parent_email" id="parent_email_input">
                                            <input type="hidden" name="parent_type" id="parent_type_input">
                                            <input type="hidden" name="parent_profession" id="parent_profession_input">
                                            <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input">
                                            <input type="hidden" name="etablissement_id" id="etablissement_id_input">

                                            <!-- Légende des champs -->
                                            <div class="alert alert-info mb-4 py-2">
                                                <div class="row g-2">
                                                    <div class="col-md-3">
                                                        <small><i class="feather-info me-1"></i> <strong>Nom
                                                                complet</strong> : Nom et prénom</small>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small><i class="feather-info me-1"></i> <strong>Classe
                                                                sollicitée</strong> : Classe + Option</small>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small><i class="feather-info me-1"></i> <strong>%
                                                                précédent</strong> : Pourcentage</small>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small><i class="feather-info me-1"></i> <strong>Photo</strong> :
                                                            Photo de l'enfant</small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Récapitulatif parent -->
                                            <div class="info-card mb-4 py-3">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <small><strong>Parent :</strong> <span id="recap-parent-name"
                                                                class="fw-bold">-</span></small>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small><strong>Téléphone :</strong> <span
                                                                id="recap-parent-phone">-</span></small>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <small><strong>Établissement :</strong> <span
                                                                id="recap-etablissement">-</span></small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- En-tête du tableau -->
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0">
                                                        @if (isset($isMassEdit) && $isMassEdit)
                                                            <i class="feather-user me-2"></i>
                                                            Informations de l'élève
                                                        @else
                                                            <i class="feather-users me-2"></i>
                                                            Informations des Enfants
                                                        @endif
                                                    </h6>
                                                    <small class="text-muted">
                                                        @if (isset($isMassEdit) && $isMassEdit)
                                                            <span class="badge bg-soft-primary text-primary">
                                                                <i class="feather-check-circle me-1"></i> Mode édition - 1
                                                                élève
                                                            </span>
                                                        @else
                                                            <span class="badge bg-soft-success text-success">
                                                                <i class="feather-check-circle me-1"></i> Aucun enfant par
                                                                défaut
                                                            </span>
                                                        @endif
                                                    </small>
                                                </div>
                                                @if (!isset($isMassEdit))
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        onclick="addNewChildRow()">
                                                        <i class="feather-plus me-2"></i> Ajouter un enfant
                                                    </button>
                                                @endif
                                            </div>

                                            <!-- Tableau des enfants -->
                                            <div class="table-scroll-container">
                                                <table class="table table-bordered mb-0" id="inscriptionsTable">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th class="align-middle text-center table-child-image">Photo
                                                            </th>
                                                            <th class="align-middle table-child-nom">Nom complet *</th>
                                                            <th class="align-middle table-child-date">Date *</th>
                                                            <th class="align-middle table-child-sex">Sexe *</th>
                                                            <th class="align-middle table-child-lieu">Lieu *</th>
                                                            <th class="align-middle table-child-nationalite">Nat.</th>
                                                            <th class="align-middle table-child-classe">Classe *</th>
                                                            <th class="align-middle table-child-ecole">École</th>
                                                            <th class="align-middle table-child-pourcentage">%</th>
                                                            <th class="align-middle text-center table-child-actions">
                                                                @if (isset($isMassEdit))
                                                                    Infos
                                                                @else
                                                                    Actions
                                                                @endif
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inscriptionsTableBody">
                                                        <!-- Lignes dynamiques -->
                                                    </tbody>
                                                </table>

                                                @if (!isset($isMassEdit))
                                                    <div id="emptyTableMessage" class="empty-table-message">
                                                        <i class="feather-users"></i>
                                                        <h6>Aucun enfant ajouté</h6>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Feedback en temps réel -->
                                            <div class="alert alert-light border py-2 my-3">
                                                <div class="row text-center g-0">
                                                    @if (isset($isMassEdit))
                                                        <div class="col-md-4 border-end">
                                                            <small class="d-block text-muted">Élève</small>
                                                            <span class="fw-bold text-primary"
                                                                id="feedback-total">0</span>
                                                        </div>
                                                        <div class="col-md-4 border-end">
                                                            <small class="d-block text-muted">Valide</small>
                                                            <span class="fw-bold text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <small class="d-block text-muted">Avec photo</small>
                                                            <span class="fw-bold text-info" id="feedback-photos">0</span>
                                                        </div>
                                                    @else
                                                        <div class="col-md-3 border-end">
                                                            <small class="d-block text-muted">Enfants</small>
                                                            <span class="fw-bold text-primary"
                                                                id="feedback-total">0</span>
                                                        </div>
                                                        <div class="col-md-3 border-end">
                                                            <small class="d-block text-muted">Valides</small>
                                                            <span class="fw-bold text-success"
                                                                id="feedback-valides">0</span>
                                                        </div>
                                                        <div class="col-md-3 border-end">
                                                            <small class="d-block text-muted">Photos</small>
                                                            <span class="fw-bold text-info" id="feedback-photos">0</span>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <small class="d-block text-muted">Statut</small>
                                                            <span class="fw-bold" id="formStatus">Prêt</span>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                        </form>

                                        <!-- Actions -->
                                        <div class="d-flex justify-content-between mt-4">
                                            <button type="button" class="btn btn-secondary" onclick="goToParentTab()">
                                                <i class="feather-arrow-left me-2"></i>Parent
                                            </button>
                                            <div class="d-flex gap-2">
                                                @if (!isset($isMassEdit))
                                                    <button type="button" class="btn btn-outline-primary"
                                                        onclick="resetChildrenForm()">
                                                        <i class="feather-refresh-cw me-2"></i> RÉINITIALISER
                                                    </button>
                                                @endif
                                                <button type="button"
                                                    class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}"
                                                    onclick="submitInscriptionForm()">
                                                    <i
                                                        class="feather-{{ isset($isMassEdit) ? 'save' : 'save' }} me-2"></i>
                                                    {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER LES INSCRIPTIONS' }}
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

            @include('Home/container/Footer-page')
        </div>
    </main>

    <!-- MODAL INFORMATIONS SUPPLÉMENTAIRES -->
    <div class="modal fade" id="extraInfoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-info me-2"></i>Informations supplémentaires
                        <small id="extraInfoChildName" class="ms-2 text-muted"></small>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="currentChildRowId">

                    <!-- Note explicative -->
                    <div class="modal-required-note mb-3">
                        <i class="feather-alert-triangle"></i>
                        <strong>Tous les champs sont optionnels</strong>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label fw-bold mb-1">Santé</label>
                            <textarea class="form-control form-control-sm" id="santeTextarea" rows="2"
                                placeholder="Allergies, problèmes de santé..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold mb-1">Alimentation</label>
                            <textarea class="form-control form-control-sm" id="alimentationTextarea" rows="2"
                                placeholder="Régime spécial..."></textarea>
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Téléphone urgence</label>
                            <input type="tel" class="form-control form-control-sm" id="urgenceTelephoneInput"
                                placeholder="Numéro d'urgence">
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Adresse</label>
                            <input type="text" class="form-control form-control-sm" id="adresseInput"
                                placeholder="Adresse de l'enfant">
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Contact école précédente</label>
                            <input type="tel" class="form-control form-control-sm" id="contactProvenanceInput"
                                placeholder="Contact école précédente">
                        </div>
                        <div class="col-md-6 mt-2">
                            <label class="form-label fw-bold mb-1">Informations spécifiques</label>
                            <textarea class="form-control form-control-sm" id="informationsSpecifiquesTextarea" rows="2"
                                placeholder="Autres informations..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" onclick="saveExtraInfo()">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL UPLOAD PHOTO -->
    <div class="modal fade" id="photoUploadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Photo de l'enfant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center">
                    <button type="button" class="btn btn-outline-primary btn-lg w-100 mb-3"
                        onclick="document.getElementById('photoFileInput').click()">
                        <i class="feather-camera me-2"></i>Sélectionner une photo
                    </button>
                    <input type="file" id="photoFileInput" accept="image/*" style="display: none;"
                        onchange="handlePhotoSelected(this.files)">
                    <div class="alert alert-info small">
                        JPG, PNG, GIF - Max 2MB
                    </div>
                    <div id="selectedPhotoContainer" style="display: none;">
                        <img id="selectedPhotoPreview" src="" class="img-thumbnail"
                            style="max-width: 200px; max-height: 200px;">
                        <button type="button" class="btn btn-sm btn-danger mt-2" onclick="clearSelectedPhoto()">
                            <i class="feather-trash-2 me-1"></i>Supprimer
                        </button>
                    </div>
                    <div id="noPhotoMessage">
                        <i class="feather-user fa-3x text-muted mb-2"></i>
                        <p class="text-muted">Aucune photo sélectionnée</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="savePhoto()">Valider</button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL PRÉVISUALISATION IMAGE -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-0">
                    <img id="previewedImage" src="" class="img-fluid rounded"
                        style="max-height: 70vh; object-fit: contain;">
                </div>
                <div class="modal-footer justify-content-center py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i> Fermer
                    </button>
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
        // ===== VARIABLES GLOBALES =====
        window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        window.rowCounter = 0;
        window.currentRowId = null;
        window.currentPhotoFile = null;
        window.currentPhotoPreview = null;
        window.allChildrenExtra = {};
        window.allChildrenPhotos = {};

        window.isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        window.isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        // ===== DONNÉES PRÉ-REMPLIES POUR LE MODE ÉDITION =====
        @if (isset($isMassEdit) && $isMassEdit && isset($inscription))
            const editData = {
                id: '{{ $inscription->id ?? '' }}',
                eleve_id: '{{ $eleve_id ?? '' }}',
                nom_complet_eleve: '{{ addslashes($nom_complet_eleve ?? $inscription->nom_complet_eleve ?? '') }}',
                date_naissance_eleve: '{{ $date_naissance_eleve ?? $inscription->date_naissance_eleve ?? '' }}',
                lieu_naissance_eleve: '{{ addslashes($lieu_naissance_eleve ?? $inscription->lieu_naissance_eleve ?? '') }}',
                sexe_eleve: '{{ $sexe_eleve ?? $inscription->sexe_eleve ?? '' }}',
                nationalite_eleve: '{{ addslashes($nationalite_eleve ?? $inscription->nationalite_eleve ?? '') }}',
                classe_sollicitee_id: '{{ $classe_sollicitee_id ?? $inscription->classe_sollicitee_id ?? '' }}',
                ecole_provenance: '{{ addslashes($ecole_provenance ?? $inscription->ecole_provenance ?? '') }}',
                pourcentage_provenance: '{{ $pourcentage_provenance ?? $inscription->pourcentage_provenance ?? '' }}',
                telephone_urgence: '{{ addslashes($telephone_urgence ?? $inscription->telephone_urgence ?? '') }}',
                adresse_eleve: '{{ addslashes($adresse_eleve ?? $inscription->adresse_eleve ?? '') }}',
                contact_provenance: '{{ addslashes($contact_provenance ?? $inscription->contact_provenance ?? '') }}',
                informations_sante: '{{ addslashes($informations_sante ?? $inscription->informations_sante ?? '') }}',
                informations_alimentation: '{{ addslashes($informations_alimentation ?? $inscription->informations_alimentation ?? '') }}',
                informations_specifiques: '{{ addslashes($informations_specifiques ?? $inscription->informations_specifiques ?? '') }}',
                photo_path_eleve: '{{ $photo_path_eleve ?? $inscription->photo_path_eleve ?? '' }}',
                photo_url: '{{ isset($photo_url) ? $photo_url : (isset($inscription->photo_path_eleve) ? Storage::url($inscription->photo_path_eleve) : '') }}',
                matricule: '{{ $matricule ?? '' }}'
            };

            const parentData = {
                nom: '{{ addslashes($parent_nom_complet ?? $demandeur_nom_complet ?? $inscription->nom_complet_parent ?? '') }}',
                sexe: '{{ $parent_sexe ?? 'M' }}',
                telephone: '{{ addslashes($parent_telephone ?? $demandeur_telephone ?? $inscription->telephone_parent ?? '') }}',
                email: '{{ addslashes($parent_email ?? $demandeur_email ?? $inscription->email_parent ?? '') }}',
                lien_legal: '{{ $parent_type ?? $demandeur_lien_legal ?? $inscription->lien_legal ?? '' }}',
                profession: '{{ addslashes($parent_profession ?? $demandeur_profession ?? $inscription->profession_parent ?? '') }}'
            };
        @endif

        // Liste des classes
        window.classesList = @json($classes ?? []);

        // ===== INITIALISATION =====
        document.addEventListener('DOMContentLoaded', function() {
            // Tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            if (window.isEditMode) {
                loadEditData();
                const addBtn = document.querySelector('button[onclick="addNewChildRow()"]');
                if (addBtn) addBtn.style.display = 'none';
            } else {
                const tbody = document.getElementById('inscriptionsTableBody');
                if (tbody) tbody.innerHTML = '';

                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) emptyMessage.style.display = 'block';

                updateFeedback();
            }

            updateParentInputs();

            const parentFields = ['parent_nom_complet', 'parent_sexe', 'parent_telephone', 'parent_email',
                'parent_type', 'parent_profession', 'annee_scolaire_id', 'etablissement_id'
            ];
            parentFields.forEach(f => {
                const field = document.querySelector(`[name="${f}"]`);
                if (field) {
                    field.addEventListener('change', updateParentInputs);
                    field.addEventListener('input', updateParentInputs);
                }
            });
        });

        // ===== MISE À JOUR DES CHAMPS CACHÉS PARENT =====
        function updateParentInputs() {
            document.getElementById('parent_nom_complet_input').value = document.querySelector(
                '[name="parent_nom_complet"]')?.value || '';
            document.getElementById('parent_sexe_input').value = document.querySelector('[name="parent_sexe"]')?.value ||
                '';
            document.getElementById('parent_telephone_input').value = document.querySelector('[name="parent_telephone"]')
                ?.value || '';
            document.getElementById('parent_email_input').value = document.querySelector('[name="parent_email"]')?.value ||
                '';
            document.getElementById('parent_type_input').value = document.querySelector('[name="parent_type"]')?.value ||
                '';
            document.getElementById('parent_profession_input').value = document.querySelector('[name="parent_profession"]')
                ?.value || '';
            document.getElementById('annee_scolaire_id_input').value = document.querySelector('[name="annee_scolaire_id"]')
                ?.value || '';
            document.getElementById('etablissement_id_input').value = document.querySelector('[name="etablissement_id"]')
                ?.value || '';

            document.getElementById('recap-parent-name').textContent = document.querySelector('[name="parent_nom_complet"]')
                ?.value || '-';
            document.getElementById('recap-parent-phone').textContent = document.querySelector('[name="parent_telephone"]')
                ?.value || '-';

            const etablissementSelect = document.querySelector('[name="etablissement_id"]');
            const etablissementText = etablissementSelect?.options[etablissementSelect.selectedIndex]?.text || '-';
            document.getElementById('recap-etablissement').textContent = etablissementText;
        }

        // ===== CHARGEMENT DES DONNÉES EN MODE ÉDITION =====
        function loadEditData() {
            if (typeof parentData !== 'undefined') {
                if (document.querySelector('[name="parent_nom_complet"]'))
                    document.querySelector('[name="parent_nom_complet"]').value = parentData.nom || '';
                if (document.querySelector('[name="parent_sexe"]'))
                    document.querySelector('[name="parent_sexe"]').value = parentData.sexe || 'M';
                if (document.querySelector('[name="parent_telephone"]'))
                    document.querySelector('[name="parent_telephone"]').value = parentData.telephone || '';
                if (document.querySelector('[name="parent_email"]'))
                    document.querySelector('[name="parent_email"]').value = parentData.email || '';
                if (document.querySelector('[name="parent_type"]'))
                    document.querySelector('[name="parent_type"]').value = parentData.lien_legal || 'tuteur';
                if (document.querySelector('[name="parent_profession"]'))
                    document.querySelector('[name="parent_profession"]').value = parentData.profession || '';
            }

            const tbody = document.getElementById('inscriptionsTableBody');
            tbody.innerHTML = '';

            addEditChildRow();
        }

        // ===== AJOUTER UNE LIGNE EN MODE ÉDITION =====
        function addEditChildRow() {
            const tbody = document.getElementById('inscriptionsTableBody');
            const rowId = `child-${++window.rowCounter}`;

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'inscription-row fade-in single-row-mode';

            const childIndex = 0;

            let birthDate = '';
            if (editData.date_naissance_eleve) {
                if (editData.date_naissance_eleve.includes('-')) {
                    birthDate = editData.date_naissance_eleve;
                } else {
                    try {
                        const date = new Date(editData.date_naissance_eleve);
                        if (!isNaN(date.getTime())) {
                            const year = date.getFullYear();
                            const month = String(date.getMonth() + 1).padStart(2, '0');
                            const day = String(date.getDate()).padStart(2, '0');
                            birthDate = `${year}-${month}-${day}`;
                        }
                    } catch (e) {
                        console.log('Date invalide:', editData.date_naissance_eleve);
                    }
                }
            }

            const hasPhoto = editData.photo_path_eleve && editData.photo_path_eleve.trim() !== '';
            const photoUrl = editData.photo_url || (hasPhoto ? `/storage/${editData.photo_path_eleve}` : '');

            // Stocker les données extra
            window.allChildrenExtra[rowId] = {
                informations_sante: editData.informations_sante || '',
                informations_alimentation: editData.informations_alimentation || '',
                telephone_urgence: editData.telephone_urgence || '',
                adresse_eleve: editData.adresse_eleve || '',
                contact_provenance: editData.contact_provenance || '',
                informations_specifiques: editData.informations_specifiques || ''
            };

            // Construction du nom de classe avec option seulement
            const classeOption = window.classesList.find(c => c.id == editData.classe_sollicitee_id);
            const classeDisplay = classeOption ? (classeOption.nom + ' ' + (classeOption.option?.nom_option || '')) : '';

            row.innerHTML = `
                <input type="hidden" name="enfants[${childIndex}][id]" value="${editData.id || ''}">
                <input type="hidden" name="enfants[${childIndex}][eleve_id]" value="${editData.eleve_id || ''}">

                <td class="align-middle text-center table-child-image">
                    <div class="d-flex flex-column align-items-center">
                        <div class="image-upload-btn mb-1" 
                             onclick="openPhotoUpload('${rowId}')" 
                             title="Ajouter/modifier la photo" 
                             style="cursor: pointer; width: 50px; height: 50px; border: 2px dashed #dee2e6; border-radius: 5px; display: ${hasPhoto ? 'none' : 'flex'}; align-items: center; justify-content: center;">
                            <i class="feather-camera text-muted"></i>
                        </div>
                        <div class="image-preview-wrapper" style="display: ${hasPhoto ? 'block' : 'none'};" id="imagePreviewWrapper-${rowId}">
                            <div class="image-preview-cell" id="imagePreview-${rowId}">
                                <img src="${photoUrl}" alt="Photo élève" 
                                     onclick="showPhoto('${rowId}')" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;"
                                     onerror="this.onerror=null; this.src=''; this.parentElement.parentElement.style.display='none'; this.parentElement.parentElement.previousElementSibling.style.display='flex';">
                            </div>
                            <button type="button" class="change-images-btn" onclick="openPhotoUpload('${rowId}')" title="Changer la photo">
                                <i class="feather-edit-2"></i>
                            </button>
                        </div>
                        <input type="file" 
                               id="photo-input-${rowId}" 
                               style="display: none;"
                               accept="image/*"
                               onchange="handlePhotoSelection(this, '${rowId}')">
                    </div>
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-nom-input" 
                           name="enfants[${childIndex}][nom_complet_eleve]" 
                           value="${editData.nom_complet_eleve || ''}"
                           placeholder="Nom complet" 
                           required
                           onchange="validateRow('${rowId}'); updateFeedback()">
                </td>

                <td class="align-middle">
                    <input type="date" 
                           class="form-control form-control-xs child-date-input" 
                           name="enfants[${childIndex}][date_naissance_eleve]" 
                           value="${birthDate}"
                           required
                           onchange="validateRow('${rowId}'); updateFeedback()">
                </td>

                <td class="align-middle">
                    <select class="form-select form-select-xs child-sexe-select" 
                            name="enfants[${childIndex}][sexe_eleve]"
                            required
                            onchange="validateRow('${rowId}'); updateFeedback()">
                        <option value="">--</option>
                        <option value="M" ${editData.sexe_eleve == 'M' ? 'selected' : ''}>M</option>
                        <option value="F" ${editData.sexe_eleve == 'F' ? 'selected' : ''}>F</option>
                    </select>
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-lieu-input" 
                           name="enfants[${childIndex}][lieu_naissance_eleve]" 
                           value="${editData.lieu_naissance_eleve || ''}"
                           placeholder="Lieu naissance"
                           required
                           onchange="validateRow('${rowId}'); updateFeedback()">
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-nationalite-input" 
                           name="enfants[${childIndex}][nationalite_eleve]" 
                           value="${editData.nationalite_eleve || 'Congolaise'}"
                           placeholder="Nat.">
                </td>

                <td class="align-middle">
                    <select class="form-select form-select-xs child-classe-select" 
                            name="enfants[${childIndex}][classe_sollicitee_id]"
                            required
                            onchange="validateRow('${rowId}'); updateFeedback()">
                        <option value="">--</option>
                        @foreach ($classes as $classe)
                            @php
                                $nomClasse = $classe->nom ?? '';
                                $nomOption = $classe->option->nom_option ?? '';
                                $displayName = trim($nomClasse . ' ' . $nomOption);
                            @endphp
                            <option value="{{ $classe->id }}"
                                {{ (isset($editData) && $editData->classe_sollicitee_id == $classe->id) || (isset($inscription) && $inscription->classe_sollicitee_id == $classe->id) ? 'selected' : '' }}>
                                {{ $displayName }}
                            </option>
                        @endforeach
                    </select>
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-ecole-input" 
                           name="enfants[${childIndex}][ecole_provenance]" 
                           value="${editData.ecole_provenance || ''}"
                           placeholder="École">
                </td>

                <td class="align-middle">
                    <input type="number" 
                           class="form-control form-control-xs child-pourcentage-input" 
                           name="enfants[${childIndex}][pourcentage_provenance]" 
                           value="${editData.pourcentage_provenance || ''}"
                           min="0" max="100" step="0.01"
                           placeholder="%">
                </td>

                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfo('${rowId}')" title="Informations supplémentaires">
                            <i class="feather-info"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            window.allChildrenPhotos[rowId] = null;
            validateRow(rowId);
            updateFeedback();

            return rowId;
        }

        // ===== AJOUTER UNE NOUVELLE LIGNE (MODE CRÉATION) =====
        function addNewChildRow() {
            if (window.isEditMode) return null;

            const tbody = document.getElementById('inscriptionsTableBody');
            const rowId = `child-${++window.rowCounter}`;
            const childIndex = window.rowCounter;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';

            const today = new Date();
            const defaultBirthDate = new Date(today.getFullYear() - 6, today.getMonth(), today.getDate());
            const defaultBirthDateStr = defaultBirthDate.toISOString().split('T')[0];

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'inscription-row fade-in';

            // Initialiser les données extra
            window.allChildrenExtra[rowId] = {
                informations_sante: '',
                informations_alimentation: '',
                telephone_urgence: '',
                adresse_eleve: '',
                contact_provenance: '',
                informations_specifiques: ''
            };

            row.innerHTML = `
                <td class="align-middle text-center table-child-image">
                    <div class="d-flex flex-column align-items-center">
                        <div class="image-upload-btn mb-1" onclick="openPhotoUpload('${rowId}')" title="Ajouter/modifier la photo" 
                             style="cursor: pointer; width: 50px; height: 50px; border: 2px dashed #dee2e6; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                            <i class="feather-camera text-muted"></i>
                        </div>
                        <div class="image-preview-wrapper" style="display: none;" id="imagePreviewWrapper-${rowId}">
                            <div class="image-preview-cell" id="imagePreview-${rowId}">
                                <img src="" alt="Preview" onclick="showPhoto('${rowId}')" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;">
                            </div>
                            <button type="button" class="change-images-btn" onclick="openPhotoUpload('${rowId}')" title="Changer la photo">
                                <i class="feather-edit-2"></i>
                            </button>
                        </div>
                        <input type="file" 
                               id="photo-input-${rowId}" 
                               style="display: none;"
                               accept="image/*"
                               onchange="handlePhotoSelection(this, '${rowId}')">
                    </div>
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-nom-input" 
                           name="enfants[${childIndex}][nom_complet_eleve]" 
                           placeholder="Nom complet" 
                           required
                           onchange="validateRow('${rowId}'); updateFeedback()">
                </td>

                <td class="align-middle">
                    <input type="date" 
                           class="form-control form-control-xs child-date-input" 
                           name="enfants[${childIndex}][date_naissance_eleve]" 
                           value="${defaultBirthDateStr}"
                           required
                           onchange="validateRow('${rowId}'); updateFeedback()">
                </td>

                <td class="align-middle">
                    <select class="form-select form-select-xs child-sexe-select" 
                            name="enfants[${childIndex}][sexe_eleve]"
                            required
                            onchange="validateRow('${rowId}'); updateFeedback()">
                        <option value="">--</option>
                        <option value="M">M</option>
                        <option value="F">F</option>
                    </select>
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-lieu-input" 
                           name="enfants[${childIndex}][lieu_naissance_eleve]" 
                           placeholder="Lieu naissance"
                           required
                           onchange="validateRow('${rowId}'); updateFeedback()">
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-nationalite-input" 
                           name="enfants[${childIndex}][nationalite_eleve]" 
                           placeholder="Nat."
                           value="Congolaise">
                </td>

                <td class="align-middle">
                    <select class="form-select form-select-xs child-classe-select" 
                            name="enfants[${childIndex}][classe_sollicitee_id]"
                            required
                            onchange="validateRow('${rowId}'); updateFeedback()">
                        <option value="">--</option>
                        @foreach ($classes as $classe)
                            @php
                                $nomClasse = $classe->nom ?? '';
                                $nomOption = $classe->option->nom_option ?? '';
                                $displayName = trim($nomClasse . ' ' . $nomOption);
                            @endphp
                            <option value="{{ $classe->id }}">{{ $displayName }}</option>
                        @endforeach
                    </select>
                </td>

                <td class="align-middle">
                    <input type="text" 
                           class="form-control form-control-xs child-ecole-input" 
                           name="enfants[${childIndex}][ecole_provenance]" 
                           placeholder="École">
                </td>

                <td class="align-middle">
                    <input type="number" 
                           class="form-control form-control-xs child-pourcentage-input" 
                           name="enfants[${childIndex}][pourcentage_provenance]" 
                           min="0" max="100" step="0.01"
                           placeholder="%">
                </td>

                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfo('${rowId}')" title="Infos supplémentaires">
                            <i class="feather-info"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateRow('${rowId}')" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeRow('${rowId}')" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            window.allChildrenPhotos[rowId] = null;
            validateRow(rowId);
            updateFeedback();

            return rowId;
        }

        // ===== VALIDATION D'UNE LIGNE =====
        function validateRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            const nom = row.querySelector('.child-nom-input')?.value.trim() || '';
            const date = row.querySelector('.child-date-input')?.value || '';
            const sexe = row.querySelector('.child-sexe-select')?.value || '';
            const lieu = row.querySelector('.child-lieu-input')?.value.trim() || '';
            const classe = row.querySelector('.child-classe-select')?.value || '';

            let isValid = true;

            // Nom
            const nomInput = row.querySelector('.child-nom-input');
            if (!nom) {
                if (nomInput) {
                    nomInput.classList.add('invalid-field');
                    nomInput.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (nomInput) {
                    nomInput.classList.remove('invalid-field');
                    nomInput.classList.add('valid-field');
                }
            }

            // Date
            const dateInput = row.querySelector('.child-date-input');
            if (!date) {
                if (dateInput) {
                    dateInput.classList.add('invalid-field');
                    dateInput.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (dateInput) {
                    dateInput.classList.remove('invalid-field');
                    dateInput.classList.add('valid-field');
                }
            }

            // Sexe
            const sexeSelect = row.querySelector('.child-sexe-select');
            if (!sexe) {
                if (sexeSelect) {
                    sexeSelect.classList.add('invalid-field');
                    sexeSelect.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (sexeSelect) {
                    sexeSelect.classList.remove('invalid-field');
                    sexeSelect.classList.add('valid-field');
                }
            }

            // Lieu
            const lieuInput = row.querySelector('.child-lieu-input');
            if (!lieu) {
                if (lieuInput) {
                    lieuInput.classList.add('invalid-field');
                    lieuInput.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (lieuInput) {
                    lieuInput.classList.remove('invalid-field');
                    lieuInput.classList.add('valid-field');
                }
            }

            // Classe
            const classeSelect = row.querySelector('.child-classe-select');
            if (!classe) {
                if (classeSelect) {
                    classeSelect.classList.add('invalid-field');
                    classeSelect.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (classeSelect) {
                    classeSelect.classList.remove('invalid-field');
                    classeSelect.classList.add('valid-field');
                }
            }

            row.classList.remove('valid-row', 'invalid-row');
            if (isValid) {
                row.classList.add('valid-row');
            } else {
                row.classList.add('invalid-row');
            }

            return isValid;
        }

        // ===== VALIDATION PARENT =====
        function validateParent() {
            const required = ['parent_nom_complet', 'parent_sexe', 'parent_telephone', 'parent_type', 'annee_scolaire_id',
                'etablissement_id'
            ];
            let ok = true;
            required.forEach(name => {
                const field = document.querySelector(`[name="${name}"]`);
                if (field && !field.disabled && !field.value) {
                    field.classList.add('is-invalid');
                    ok = false;
                } else if (field) {
                    field.classList.remove('is-invalid');
                }
            });
            return ok;
        }

        // ===== VALIDATION DE TOUS LES ENFANTS =====
        function validateAllChildren() {
            const rows = document.querySelectorAll('#inscriptionsTableBody tr');
            let validCount = 0;
            let totalRows = rows.length;
            let photoCount = 0;

            rows.forEach(row => {
                if (validateRow(row.id)) validCount++;
                if (window.allChildrenPhotos?.[row.id]) photoCount++;
            });

            return {
                validCount,
                totalRows,
                photoCount
            };
        }

        // ===== FEEDBACK =====
        function updateFeedback() {
            const validation = validateAllChildren();

            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;
            document.getElementById('feedback-photos').textContent = validation.photoCount;

            if (window.isCreateMode) {
                const statusElement = document.getElementById('formStatus');
                if (statusElement) {
                    if (validation.totalRows === 0) {
                        statusElement.textContent = 'Aucun';
                        statusElement.className = 'fw-bold text-secondary';
                    } else if (validation.validCount === validation.totalRows) {
                        statusElement.textContent = '✓ Prêt';
                        statusElement.className = 'fw-bold text-success';
                    } else if (validation.validCount > 0) {
                        statusElement.textContent = `${validation.validCount}/${validation.totalRows}`;
                        statusElement.className = 'fw-bold text-warning';
                    } else {
                        statusElement.textContent = '✗ Incomplet';
                        statusElement.className = 'fw-bold text-danger';
                    }
                }

                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) {
                    emptyMessage.style.display = validation.totalRows === 0 ? 'block' : 'none';
                }
            }
        }

        // ===== PHOTOS =====
        function openPhotoUpload(rowId) {
            window.currentRowId = rowId;
            document.getElementById('photo-input-' + rowId)?.click();
        }

        function handlePhotoSelection(input, rowId) {
            if (!input.files || !input.files[0]) return;

            const file = input.files[0];
            if (!file.type.match('image.*')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format invalide',
                    text: 'Le fichier n\'est pas une image'
                });
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Taille excessive',
                    text: 'L\'image ne doit pas dépasser 2MB'
                });
                return;
            }

            window.allChildrenPhotos[rowId] = file;

            const reader = new FileReader();
            reader.onload = function(e) {
                const row = document.getElementById(rowId);
                if (row) {
                    const uploadBtn = row.querySelector('.image-upload-btn');
                    const previewWrapper = row.querySelector('.image-preview-wrapper');
                    const imgPreview = previewWrapper?.querySelector('img');

                    if (uploadBtn && previewWrapper && imgPreview) {
                        imgPreview.src = e.target.result;
                        uploadBtn.style.display = 'none';
                        previewWrapper.style.display = 'block';
                        updateFeedback();
                    }
                }
            };
            reader.readAsDataURL(file);
        }

        function handlePhotoSelected(files) {
            if (!files || !files[0]) return;
            const file = files[0];

            if (!file.type.match('image.*')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format invalide',
                    text: 'Le fichier n\'est pas une image'
                });
                return;
            }
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Taille excessive',
                    text: 'L\'image ne doit pas dépasser 2MB'
                });
                return;
            }

            window.currentPhotoFile = file;
            const reader = new FileReader();
            reader.onload = function(e) {
                window.currentPhotoPreview = e.target.result;
                document.getElementById('selectedPhotoPreview').src = e.target.result;
                document.getElementById('selectedPhotoContainer').style.display = 'block';
                document.getElementById('noPhotoMessage').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }

        function clearSelectedPhoto() {
            window.currentPhotoFile = null;
            window.currentPhotoPreview = null;
            document.getElementById('selectedPhotoContainer').style.display = 'none';
            document.getElementById('noPhotoMessage').style.display = 'block';
            document.getElementById('photoFileInput').value = '';
        }

        function savePhoto() {
            if (window.currentRowId && window.currentPhotoFile) {
                window.allChildrenPhotos[window.currentRowId] = window.currentPhotoFile;
                const row = document.getElementById(window.currentRowId);
                if (row) {
                    const uploadBtn = row.querySelector('.image-upload-btn');
                    const previewWrapper = row.querySelector('.image-preview-wrapper');
                    const imgPreview = previewWrapper?.querySelector('img');

                    if (uploadBtn && previewWrapper && imgPreview) {
                        imgPreview.src = window.currentPhotoPreview;
                        uploadBtn.style.display = 'none';
                        previewWrapper.style.display = 'block';
                        updateFeedback();
                    }
                }
                bootstrap.Modal.getInstance(document.getElementById('photoUploadModal')).hide();
                clearSelectedPhoto();
            }
        }

        function showPhoto(rowId) {
            const img = document.querySelector(`#imagePreview-${rowId} img`);
            if (img && img.src) {
                document.getElementById('previewedImage').src = img.src;
                const modal = new bootstrap.Modal(document.getElementById('imagePreviewModal'));
                modal.show();
            }
        }

        // ===== INFOS SUPPLÉMENTAIRES =====
        function openExtraInfo(rowId) {
            document.getElementById('currentChildRowId').value = rowId;
            const extra = window.allChildrenExtra[rowId] || {};

            document.getElementById('santeTextarea').value = extra.informations_sante || '';
            document.getElementById('alimentationTextarea').value = extra.informations_alimentation || '';
            document.getElementById('urgenceTelephoneInput').value = extra.telephone_urgence || '';
            document.getElementById('adresseInput').value = extra.adresse_eleve || '';
            document.getElementById('contactProvenanceInput').value = extra.contact_provenance || '';
            document.getElementById('informationsSpecifiquesTextarea').value = extra.informations_specifiques || '';

            const row = document.getElementById(rowId);
            const childName = row?.querySelector('.child-nom-input')?.value || 'Enfant';
            document.getElementById('extraInfoChildName').textContent = `(${childName})`;

            new bootstrap.Modal(document.getElementById('extraInfoModal')).show();
        }

        function saveExtraInfo() {
            const rowId = document.getElementById('currentChildRowId').value;
            if (rowId && window.allChildrenExtra[rowId]) {
                window.allChildrenExtra[rowId] = {
                    ...window.allChildrenExtra[rowId],
                    informations_sante: document.getElementById('santeTextarea').value,
                    informations_alimentation: document.getElementById('alimentationTextarea').value,
                    telephone_urgence: document.getElementById('urgenceTelephoneInput').value,
                    adresse_eleve: document.getElementById('adresseInput').value,
                    contact_provenance: document.getElementById('contactProvenanceInput').value,
                    informations_specifiques: document.getElementById('informationsSpecifiquesTextarea').value
                };
                bootstrap.Modal.getInstance(document.getElementById('extraInfoModal')).hide();
                updateFeedback();
            }
        }

        // ===== ACTIONS SUR LES LIGNES =====
        function duplicateRow(rowId) {
            if (window.isEditMode) return;

            const source = document.getElementById(rowId);
            if (!source) return;

            const newId = addNewChildRow();
            const newRow = document.getElementById(newId);

            const fields = [
                '.child-nom-input', '.child-date-input', '.child-sexe-select',
                '.child-lieu-input', '.child-nationalite-input', '.child-classe-select',
                '.child-ecole-input', '.child-pourcentage-input'
            ];

            fields.forEach(sel => {
                const src = source.querySelector(sel);
                const tgt = newRow.querySelector(sel);
                if (src && tgt) tgt.value = src.value;
            });

            if (window.allChildrenExtra[rowId]) {
                window.allChildrenExtra[newId] = {
                    ...window.allChildrenExtra[rowId]
                };
            }

            validateRow(newId);
            updateFeedback();
        }

        function removeRow(rowId) {
            if (window.isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Suppression non disponible'
                });
                return;
            }

            Swal.fire({
                title: 'Confirmer la suppression',
                html: '<p>Êtes-vous sûr de vouloir supprimer cet enfant ?</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, supprimer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(rowId)?.remove();
                    delete window.allChildrenExtra[rowId];
                    delete window.allChildrenPhotos[rowId];
                    updateFeedback();
                    if (document.querySelectorAll('#inscriptionsTableBody tr').length === 0) {
                        document.getElementById('emptyTableMessage').style.display = 'block';
                    }
                }
            });
        }

        // ===== NAVIGATION =====
        function goToParentTab() {
            if (!validateParent()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Parent incomplet',
                    text: 'Veuillez remplir tous les champs obligatoires du parent'
                });
                return;
            }
            updateParentInputs();
            const tab = new bootstrap.Tab(document.getElementById('parent-tab'));
            tab.show();
        }

        function goToChildrenTab() {
            const tab = new bootstrap.Tab(document.getElementById('children-tab'));
            tab.show();
        }

        // ===== RÉINITIALISATION =====
        function resetChildrenForm() {
            if (window.isEditMode) return;

            Swal.fire({
                title: 'Réinitialiser',
                text: 'Voulez-vous vraiment supprimer tous les enfants ajoutés ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const tbody = document.getElementById('inscriptionsTableBody');
                    tbody.innerHTML = '';
                    window.allChildrenExtra = {};
                    window.allChildrenPhotos = {};
                    window.rowCounter = 0;

                    const emptyMessage = document.getElementById('emptyTableMessage');
                    if (emptyMessage) emptyMessage.style.display = 'block';

                    updateFeedback();
                }
            });
        }

        function handleResetParent() {
            if (window.isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Réinitialisation non disponible'
                });
                return;
            }

            Swal.fire({
                title: 'Réinitialiser',
                text: 'Réinitialiser les informations du parent ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('parentForm').reset();
                    updateParentInputs();
                }
            });
        }

        // ===== SOUMISSION =====
        function submitInscriptionForm() {
            if (!validateParent()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Parent incomplet',
                    text: 'Veuillez remplir tous les champs obligatoires du parent'
                });
                goToParentTab();
                return;
            }

            const validation = validateAllChildren();

            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun enfant',
                    text: 'Ajoutez au moins un enfant à inscrire',
                    confirmButtonText: 'Ajouter un enfant',
                    confirmButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed) {
                        addNewChildRow();
                    }
                });
                return;
            }

            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Enfants incomplets',
                    text: 'Remplissez les informations obligatoires pour chaque enfant'
                });
                return;
            }

            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: `${validation.validCount}/${validation.totalRows} enfant(s) valides`,
                    text: 'Continuer quand même ?',
                    showCancelButton: true,
                    confirmButtonText: 'Oui',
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

        function submitForm() {
            updateParentInputs();

            const form = document.getElementById('multipleInscriptionForm');
            const formData = new FormData(form);

            if (window.isCreateMode) {
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('enfants[')) {
                        keysToDelete.push(pair[0]);
                    }
                }
                keysToDelete.forEach(key => formData.delete(key));

                const rows = document.querySelectorAll('#inscriptionsTableBody tr');

                rows.forEach((row, index) => {
                    const rowId = row.id;

                    // Champs obligatoires
                    const nomInput = row.querySelector('.child-nom-input');
                    if (nomInput && nomInput.value.trim()) {
                        formData.append(`enfants[${index}][nom_complet_eleve]`, nomInput.value.trim());
                    }

                    const dateInput = row.querySelector('.child-date-input');
                    if (dateInput && dateInput.value) {
                        formData.append(`enfants[${index}][date_naissance_eleve]`, dateInput.value);
                    }

                    const sexeSelect = row.querySelector('.child-sexe-select');
                    if (sexeSelect && sexeSelect.value) {
                        formData.append(`enfants[${index}][sexe_eleve]`, sexeSelect.value);
                    }

                    const lieuInput = row.querySelector('.child-lieu-input');
                    if (lieuInput && lieuInput.value.trim()) {
                        formData.append(`enfants[${index}][lieu_naissance_eleve]`, lieuInput.value.trim());
                    }

                    const classeSelect = row.querySelector('.child-classe-select');
                    if (classeSelect && classeSelect.value) {
                        formData.append(`enfants[${index}][classe_sollicitee_id]`, classeSelect.value);
                    }

                    // Champs optionnels
                    const nationaliteInput = row.querySelector('.child-nationalite-input');
                    if (nationaliteInput) {
                        formData.append(`enfants[${index}][nationalite_eleve]`, nationaliteInput.value.trim() || 'Congolaise');
                    }

                    const ecoleInput = row.querySelector('.child-ecole-input');
                    if (ecoleInput && ecoleInput.value.trim()) {
                        formData.append(`enfants[${index}][ecole_provenance]`, ecoleInput.value.trim());
                    }

                    const pourcentageInput = row.querySelector('.child-pourcentage-input');
                    if (pourcentageInput && pourcentageInput.value.trim()) {
                        formData.append(`enfants[${index}][pourcentage_provenance]`, pourcentageInput.value.trim());
                    }

                    // Photo
                    const file = window.allChildrenPhotos?.[rowId];
                    if (file && file instanceof File) {
                        formData.append(`enfants[${index}][photo_eleve]`, file);
                    }

                    // Données supplémentaires
                    const extra = window.allChildrenExtra?.[rowId];
                    if (extra) {
                        if (extra.informations_sante && extra.informations_sante.trim()) {
                            formData.append(`enfants[${index}][informations_sante]`, extra.informations_sante.trim());
                        }
                        if (extra.informations_alimentation && extra.informations_alimentation.trim()) {
                            formData.append(`enfants[${index}][informations_alimentation]`, extra.informations_alimentation
                                .trim());
                        }
                        if (extra.telephone_urgence && extra.telephone_urgence.trim()) {
                            formData.append(`enfants[${index}][telephone_urgence]`, extra.telephone_urgence.trim());
                        }
                        if (extra.adresse_eleve && extra.adresse_eleve.trim()) {
                            formData.append(`enfants[${index}][adresse_eleve]`, extra.adresse_eleve.trim());
                        }
                        if (extra.contact_provenance && extra.contact_provenance.trim()) {
                            formData.append(`enfants[${index}][contact_provenance]`, extra.contact_provenance.trim());
                        }
                        if (extra.informations_specifiques && extra.informations_specifiques.trim()) {
                            formData.append(`enfants[${index}][informations_specifiques]`, extra.informations_specifiques
                                .trim());
                        }
                    }
                });
            }

            if (window.isEditMode) {
                if (!formData.has('_method')) {
                    formData.append('_method', 'PUT');
                }

                const rows = document.querySelectorAll('#inscriptionsTableBody tr');
                if (rows.length > 0) {
                    const row = rows[0];
                    const rowId = row.id;

                    const file = window.allChildrenPhotos?.[rowId];
                    if (file && file instanceof File) {
                        if (formData.has('enfants[0][photo_eleve]')) {
                            formData.delete('enfants[0][photo_eleve]');
                        }
                        formData.append('enfants[0][photo_eleve]', file);
                    }

                    const extra = window.allChildrenExtra?.[rowId];
                    if (extra) {
                        const extraFields = [
                            'informations_sante', 'informations_alimentation', 'telephone_urgence',
                            'adresse_eleve', 'contact_provenance', 'informations_specifiques'
                        ];

                        extraFields.forEach(field => {
                            if (extra[field] && extra[field].trim()) {
                                if (formData.has(`enfants[0][${field}]`)) {
                                    formData.delete(`enfants[0][${field}]`);
                                }
                                formData.append(`enfants[0][${field}]`, extra[field].trim());
                            }
                        });
                    }
                }
            }

            Swal.fire({
                title: window.isEditMode ? 'Modification...' : 'Inscription...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès !',
                            text: data.message,
                            confirmButtonText: window.isEditMode ? 'Voir la liste' : 'Voir le récapitulatif',
                            confirmButtonColor: window.isEditMode ? '#3454d1' : '#10b981'
                        }).then(() => {
                            if (data.redirect_url) {
                                window.location.href = data.redirect_url;
                            } else if (window.isEditMode) {
                                window.location.href = '{{ route('admin.eleves.index') }}';
                            } else {
                                window.location.href = '{{ route('admin.inscription.index') }}';
                            }
                        });
                    } else {
                        let errorMessage = data.message || 'Une erreur est survenue';
                        if (data.errors) {
                            errorMessage = '<ul>';
                            Object.values(data.errors).forEach(errors => {
                                errors.forEach(err => {
                                    errorMessage += `<li>${err}</li>`;
                                });
                            });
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