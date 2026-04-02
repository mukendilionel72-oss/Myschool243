@extends('base')

@section('title')
    @if(isset($isMassEdit) && $isMassEdit)
        Modification Multiple d'Établissements - SchoolApp RDC
    @else
        Création Multiple d'Établissements - SchoolApp RDC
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

        .form-control,
        .form-select {
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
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

        .btn-secondary {
            background-color: #6b7280;
            border-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
            border-color: #4b5563;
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

        /* LARGEURS OPTIMISÉES POUR LES ÉTABLISSEMENTS */
        .table-nom { width: 150px; min-width: 150px; }
        .table-sigle { width: 80px; min-width: 80px; }
        .table-type { width: 120px; min-width: 120px; }
        .table-telephone { width: 120px; min-width: 120px; }
        .table-email { width: 150px; min-width: 150px; }
        .table-commune { width: 120px; min-width: 120px; }
        .table-quartier { width: 120px; min-width: 120px; }
        .table-adresse { width: 150px; min-width: 150px; }
        .table-devise { width: 100px; min-width: 100px; }
        .table-date-creation { width: 110px; min-width: 110px; }
        .table-agrement { width: 110px; min-width: 110px; }
        .table-actions { width: 100px; min-width: 100px; }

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
            min-width: 1400px;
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

        .btn-action-success {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
            border-color: #a7f3d0 !important;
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

        .btn-action-edit {
            background-color: #fef3c7;
            color: #92400e;
            border-color: #fde68a;
        }

        .btn-action-edit:hover {
            background-color: #fde68a;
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

        .flexible-mode-badge {
            background-color: #8b5cf6;
            color: white;
            padding: 0.2rem 0.5rem;
            border-radius: 4px;
            font-size: 0.7rem;
            margin-left: 0.5rem;
        }

        .edit-mode-badge {
            background-color: #ffc107;
            color: #212529;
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
            from { opacity: 0; }
            to { opacity: 1; }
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

        /* Styles pour l'aperçu du logo */
        #logoPreview {
            max-width: 150px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            padding: 4px;
            background: white;
        }

        #logoPreviewContainer {
            text-align: center;
            padding: 10px;
            background: #f9fafb;
            border-radius: 8px;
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
                            @if(isset($isMassEdit) && $isMassEdit)
                                Modification Multiple d'Établissements
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($etablissements ?? []) }} établissements)
                                </span>
                            @else
                                Création Multiple d'Établissements
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> MODE CRÉATION FLEXIBLE
                                </span>
                                <span class="flexible-mode-badge">
                                    <i class="feather-zap me-1"></i> Aucun établissement par défaut
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if(isset($isMassEdit) && $isMassEdit)
                                Modifier plusieurs établissements scolaires simultanément
                            @else
                                Créer un ou plusieurs établissements
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.etablissements.index') }}">Établissements</a></li>
                        @if(isset($isMassEdit) && $isMassEdit)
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
                                    @if(isset($isMassEdit) && $isMassEdit)
                                        <i class="feather-edit me-2"></i>Formulaire de modification multiple
                                        <span class="edit-mode-badge badge bg-soft-primary text-primary">
                                            <i class="feather-info me-1"></i>Mode édition - {{ count($etablissements ?? []) }} établissements
                                        </span>
                                    @else
                                        <i class="feather-home me-2"></i>Formulaire de création multiple
                                        <span class="edit-mode-badge badge bg-soft-success text-success">
                                            <i class="feather-info me-1"></i>Mode création flexible
                                        </span>
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            <a href="{{ route('admin.etablissements.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                        @if(!isset($isMassEdit))
                                        <div data-bs-toggle="tooltip" title="Création simple">
                                            <a href="{{ route('admin.etablissements.create') }}"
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
                                            @if(isset($isMassEdit) && $isMassEdit)
                                                <a href="{{ route('admin.etablissements.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des établissements
                                                </a>
                                                <a href="{{ route('admin.etablissements.create') }}" class="dropdown-item">
                                                    <i class="feather-plus me-2"></i>Nouvel établissement
                                                </a>
                                            @else
                                                <a href="{{ route('admin.etablissements.create') }}" class="dropdown-item">
                                                    <i class="feather-plus me-2"></i>Création simple
                                                </a>
                                                <a href="{{ route('admin.etablissements.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des établissements
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="javascript:void(0);" class="dropdown-item" onclick="handleReset()">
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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                                @endif

                                <!-- MESSAGE INFORMATIF POUR LE MODE ÉDITION -->
                                @if(isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="feather-info fs-4 text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="fw-bold mb-1">
                                                    <i class="feather-edit-3 me-1"></i> Mode édition - Modification multiple
                                                </h6>
                                                <p class="mb-0">
                                                    Vous modifiez <strong>{{ count($etablissements ?? []) }} établissements</strong>.
                                                </p>
                                                <p class="mb-0 mt-1 text-primary">
                                                    <i class="feather-check-circle me-1"></i>
                                                    Tous les champs sont modifiables individuellement.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- MESSAGE INFORMATIF POUR LE MODE CRÉATION -->
                                    <div class="info-message mb-4">
                                        <div class="d-flex align-items-center">
                                            <i class="feather-home fs-4 me-3"></i>
                                            <div>
                                                <strong>Mode flexible activé !</strong>
                                                <p class="mb-0 text-muted">
                                                    <span class="badge bg-warning text-dark me-2">Aucun établissement par défaut</span>
                                                    Commencez par ajouter des établissements avec le bouton 
                                                    <span class="badge bg-success mx-1">+ Ajouter un établissement</span>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Formulaire principal -->
                                <form id="multipleEtablissementsForm" method="POST"
                                    action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.etablissements.update.multiple') : route('admin.etablissements.store.multiple') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    
                                    <!-- METHODE PUT POUR LE MODE ÉDITION -->
                                    @if(isset($isMassEdit) && $isMassEdit)
                                        @method('PUT')
                                    @endif

                                    <!-- Légende des champs -->
                                    <div class="alert alert-info mb-4 py-2">
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Nom</strong> : Obligatoire</small>
                                            </div>
                                            <div class="col-md-1">
                                                <small><i class="feather-info me-1"></i> <strong>Sigle</strong></small>
                                            </div>
                                            <div class="col-md-1">
                                                <small><i class="feather-info me-1"></i> <strong>Type</strong> : Obligatoire</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Adresse/Commune</strong></small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Contact</strong> : Tél/Email</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Informations</strong> : N° agrément, devise</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Logo</strong> : Optionnel</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- En-tête du tableau -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">
                                                @if(isset($isMassEdit) && $isMassEdit)
                                                    <i class="feather-edit me-2"></i>
                                                    Liste des établissements à modifier
                                                @else
                                                    <i class="feather-home me-2"></i>
                                                    Informations des établissements
                                                @endif
                                            </h6>
                                            <small class="text-muted">
                                                @if(isset($isMassEdit) && $isMassEdit)
                                                    <span class="badge bg-soft-primary text-primary">
                                                        <i class="feather-check-circle me-1"></i> Mode édition - {{ count($etablissements ?? []) }} établissements
                                                    </span>
                                                @else
                                                    <span class="badge bg-soft-success text-success">
                                                        <i class="feather-check-circle me-1"></i> Aucun établissement par défaut
                                                    </span>
                                                    <span class="badge bg-soft-warning text-warning ms-2">
                                                        <i class="feather-plus-circle me-1"></i> Cliquez sur "Ajouter un établissement"
                                                    </span>
                                                @endif
                                            </small>
                                        </div>
                                        @if(!isset($isMassEdit))
                                            <button type="button" class="btn btn-success btn-sm" onclick="addNewEtablissementRow()">
                                                <i class="feather-plus me-2"></i> Ajouter un établissement
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Tableau des établissements avec scroll horizontal -->
                                    <div class="table-scroll-container">
                                        <table class="table table-bordered mb-0" id="etablissementsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="align-middle table-nom">Nom *</th>
                                                    <th class="align-middle table-sigle">Sigle</th>
                                                    <th class="align-middle table-type">Type *</th>
                                                    <th class="align-middle table-telephone">Téléphone</th>
                                                    <th class="align-middle table-email">Email</th>
                                                    <th class="align-middle table-commune">Commune</th>
                                                    <th class="align-middle table-quartier">Quartier</th>
                                                    <th class="align-middle table-adresse">Adresse</th>
                                                    <th class="align-middle table-devise">Devise</th>
                                                    <th class="align-middle table-date-creation">Date création</th>
                                                    <th class="align-middle table-agrement">N° Agrément</th>
                                                    <th class="align-middle table-actions text-center">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="etablissementsTableBody">
                                                <!-- LES LIGNES SERONT AJOUTÉES DYNAMIQUEMENT -->
                                            </tbody>
                                        </table>
                                        
                                        <!-- Message tableau vide -->
                                        @if(!isset($isMassEdit))
                                        <div id="emptyTableMessage" class="empty-table-message">
                                            <i class="feather-home"></i>
                                            <h6>Aucun établissement ajouté</h6>
                                            <p>Cliquez sur le bouton <span class="badge bg-success">+ Ajouter un établissement</span> pour commencer.</p>
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Feedback en temps réel -->
                                    <div class="alert alert-light border py-2 my-3">
                                        <div class="row text-center g-0">
                                            @if(isset($isMassEdit))
                                                <div class="col-md-4 border-end">
                                                    <small class="d-block text-muted">Établissements</small>
                                                    <span class="fw-bold text-primary" id="feedback-total">{{ count($etablissements ?? []) }}</span>
                                                </div>
                                                <div class="col-md-4 border-end">
                                                    <small class="d-block text-muted">Valides</small>
                                                    <span class="fw-bold text-success" id="feedback-valides">0</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="d-block text-muted">Modifications</small>
                                                    <span class="fw-bold text-warning" id="feedback-modifications">0</span>
                                                </div>
                                            @else
                                                <div class="col-md-3 border-end">
                                                    <small class="d-block text-muted">Établissements ajoutés</small>
                                                    <span class="fw-bold text-primary" id="feedback-total">0</span>
                                                </div>
                                                <div class="col-md-3 border-end">
                                                    <small class="d-block text-muted">Valides</small>
                                                    <span class="fw-bold text-success" id="feedback-valides">0</span>
                                                </div>
                                                <div class="col-md-3 border-end">
                                                    <small class="d-block text-muted">Statut</small>
                                                    <span class="fw-bold" id="formStatus">Prêt</span>
                                                </div>
                                                <div class="col-md-3">
                                                    <small class="d-block text-muted">Complétude</small>
                                                    <span class="fw-bold" id="formCompletion">0%</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </form>

                                <!-- Actions -->
                                <div class="d-flex justify-content-between align-items-center mt-4">
                                    <div>
                                        @if(!isset($isMassEdit))
                                            <button type="button" class="btn btn-outline-primary" onclick="resetEtablissementsForm()">
                                                <i class="feather-refresh-cw me-2"></i> RÉINITIALISER
                                            </button>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}" id="saveEtablissementsBtn"
                                            onclick="submitEtablissementsForm()">
                                            <i class="feather-{{ isset($isMassEdit) ? 'save' : 'save' }} me-2"></i>
                                            {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER LES ÉTABLISSEMENTS' }}
                                        </button>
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

    <!-- MODAL LOGO -->
    <div class="modal fade" id="logoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title mb-0">
                        <i class="feather-image me-2"></i>Logo de l'établissement
                        <small id="logoEtablissementName" class="ms-2 text-muted"></small>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="currentEtablissementRowId">
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label fw-bold mb-1">Logo</label>
                            <input type="file" class="form-control form-control-sm" id="logoFileInput" accept="image/*">
                            <small class="text-muted">Formats acceptés : JPG, PNG, GIF. Max 2 Mo</small>
                        </div>
                        <div class="col-12 mt-2" id="logoPreviewContainer" style="display: none;">
                            <img id="logoPreview" src="#" alt="Aperçu">
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i> Fermer
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveLogo()">
                        <i class="feather-save me-1"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>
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
    let rowCounter = 0;
    let etablissementsLogoData = {};
    let currentEtablissementRowId = null;
    
    // DIFFÉRENCIATION CLAIRE : MODE CRÉATION vs MODE ÉDITION
    const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
    const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

    // Données de référence
    const devises = @json($devises ?? []);
    const typesEtablissement = [
        { value: 'etatique', label: 'Étatique' },
        { value: 'conventionne', label: 'Conventionné' },
        { value: 'prive', label: 'Privé' },
        { value: 'confessionnel', label: 'Confessionnel' }
    ];

    // ===== DONNÉES POUR LE MODE ÉDITION =====
    @if(isset($isMassEdit) && $isMassEdit && isset($etablissements))
        const editEtablissementsData = @json($etablissements);
    @endif

    // ===== INITIALISATION =====
    document.addEventListener('DOMContentLoaded', function() {
        // Initialiser les tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        if (isEditMode) {
            // ✅ MODE ÉDITION : CHARGER LES ÉTABLISSEMENTS EXISTANTS
            console.log('🔵 Mode édition activé - {{ count($etablissements ?? []) }} établissements');
            loadEditEtablissementsData();
            
            // Cacher le bouton d'ajout en mode édition
            const addButton = document.querySelector('button[onclick="addNewEtablissementRow()"]');
            if (addButton) addButton.style.display = 'none';
            
        } else {
            // ✅ MODE CRÉATION : AUCUNE LIGNE PAR DÉFAUT
            console.log('🟢 Mode création activé - 0 établissement par défaut');
            
            const tbody = document.getElementById('etablissementsTableBody');
            if (tbody) {
                tbody.innerHTML = '';
            }
            
            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) {
                emptyMessage.style.display = 'block';
            }
            
            updateFeedback();
        }

        // Initialiser l'aperçu du logo
        initLogoPreview();
    });

    // ===== INITIALISER L'APERÇU DU LOGO =====
    function initLogoPreview() {
        const fileInput = document.getElementById('logoFileInput');
        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    console.log('📸 Fichier sélectionné:', file.name, file.size, file.type);
                    
                    // Vérifier la taille (max 2 Mo)
                    if (file.size > 2 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Fichier trop volumineux',
                            text: 'La taille maximum est de 2 Mo.',
                            confirmButtonColor: '#dc3545'
                        });
                        this.value = '';
                        document.getElementById('logoPreviewContainer').style.display = 'none';
                        return;
                    }
                    
                    // Vérifier le type
                    if (!file.type.startsWith('image/')) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Type de fichier invalide',
                            text: 'Veuillez sélectionner une image (JPG, PNG, GIF).',
                            confirmButtonColor: '#dc3545'
                        });
                        this.value = '';
                        document.getElementById('logoPreviewContainer').style.display = 'none';
                        return;
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        document.getElementById('logoPreview').src = e.target.result;
                        document.getElementById('logoPreviewContainer').style.display = 'block';
                        console.log('✅ Aperçu généré');
                    };
                    reader.readAsDataURL(file);
                } else {
                    document.getElementById('logoPreviewContainer').style.display = 'none';
                }
            });
        }
    }

    // ===== MODAL LOGO CORRIGÉ AVEC LOGS =====
    function openLogoModal(rowId) {
        currentEtablissementRowId = rowId;
        const row = document.getElementById(rowId);
        const etablissementNom = row?.querySelector('.etablissement-nom-input')?.value || 'Établissement';
        document.getElementById('logoEtablissementName').textContent = `(${etablissementNom})`;
        
        console.log('📂 Ouverture modal logo pour ligne:', rowId, etablissementNom);
        
        // Réinitialiser l'aperçu
        const fileInput = document.getElementById('logoFileInput');
        fileInput.value = '';
        document.getElementById('logoPreviewContainer').style.display = 'none';
        document.getElementById('logoPreview').src = '#';
        
        // Vérifier s'il y a déjà un logo (pour afficher l'aperçu)
        const existingLogo = etablissementsLogoData[rowId]?.logo_preview;
        if (existingLogo) {
            console.log('🖼️ Logo existant trouvé pour cette ligne');
            document.getElementById('logoPreview').src = existingLogo;
            document.getElementById('logoPreviewContainer').style.display = 'block';
        }
        
        const modal = new bootstrap.Modal(document.getElementById('logoModal'));
        modal.show();
    }

    function saveLogo() {
        const rowId = currentEtablissementRowId;
        const fileInput = document.getElementById('logoFileInput');
        const file = fileInput.files[0];
        
        console.log('💾 Tentative de sauvegarde du logo:', file ? file.name : 'aucun fichier');
        
        if (file) {
            // Stocker le fichier pour l'upload plus tard
            if (!etablissementsLogoData[rowId]) {
                etablissementsLogoData[rowId] = {};
            }
            
            // ✅ CORRECTION: Stocker sous 'logo_url' pour correspondre au contrôleur
            etablissementsLogoData[rowId].logo_file = file;
            
            console.log('✅ Logo stocké pour la ligne:', rowId, {
                nom: file.name,
                taille: file.size,
                type: file.type
            });
            
            // Stocker l'aperçu
            const reader = new FileReader();
            reader.onload = function(e) {
                etablissementsLogoData[rowId].logo_preview = e.target.result;
                console.log('🖼️ Aperçu généré et stocké');
            };
            reader.readAsDataURL(file);
            
            // Ajouter un indicateur visuel
            const row = document.getElementById(rowId);
            const logoButton = row?.querySelector('.btn-action-info');
            if (logoButton) {
                logoButton.classList.add('btn-action-success');
                logoButton.setAttribute('title', 'Logo ajouté');
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Logo ajouté',
                text: 'Le logo sera enregistré lors de la soumission.',
                timer: 1500,
                showConfirmButton: false
            });
        } else {
            console.log('⚠️ Aucun fichier sélectionné');
        }
        
        const modal = bootstrap.Modal.getInstance(document.getElementById('logoModal'));
        if (modal) modal.hide();
    }

    // ===== CHARGEMENT DES DONNÉES EN MODE ÉDITION =====
    function loadEditEtablissementsData() {
        const tbody = document.getElementById('etablissementsTableBody');
        tbody.innerHTML = '';
        
        if (editEtablissementsData && editEtablissementsData.length > 0) {
            editEtablissementsData.forEach((etablissement, index) => {
                addEditEtablissementRow(etablissement, index);
            });
        }
        
        updateFeedback();
    }

    // ===== AJOUTER UNE LIGNE ÉTABLISSEMENT EN MODE ÉDITION =====
    function addEditEtablissementRow(etablissement, index) {
        const tbody = document.getElementById('etablissementsTableBody');
        const rowId = `etablissement-${++rowCounter}`;

        const row = document.createElement('tr');
        row.id = rowId;
        row.className = 'etablissement-row fade-in';

        // Formatage de la date
        const dateCreation = etablissement.date_creation_etablissement ? etablissement.date_creation_etablissement.split('T')[0] : '';

        row.innerHTML = `
            <input type="hidden" name="etablissements[${index}][id]" value="${etablissement.id || ''}">
            
            <td class="align-middle table-nom">
                <input type="text" 
                       class="form-control form-control-xs etablissement-nom-input" 
                       name="etablissements[${index}][nom]" 
                       value="${etablissement.nom || ''}"
                       placeholder="Nom de l'établissement" 
                       required
                       onchange="validateEtablissementRow('${rowId}'); updateFeedback()">
            </td>
            
            <td class="align-middle table-sigle">
                <input type="text" 
                       class="form-control form-control-xs etablissement-sigle-input" 
                       name="etablissements[${index}][sigle]" 
                       value="${etablissement.sigle || ''}"
                       placeholder="Sigle"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-type">
                <select class="form-select form-select-xs etablissement-type-select" 
                        name="etablissements[${index}][type]" 
                        required
                        onchange="validateEtablissementRow('${rowId}'); updateFeedback()">
                    <option value="">-- Type --</option>
                    ${typesEtablissement.map(t => 
                        `<option value="${t.value}" ${etablissement.type == t.value ? 'selected' : ''}>${t.label}</option>`
                    ).join('')}
                </select>
            </td>
            
            <td class="align-middle table-telephone">
                <input type="text" 
                       class="form-control form-control-xs etablissement-telephone-input" 
                       name="etablissements[${index}][telephone]" 
                       value="${etablissement.telephone || ''}"
                       placeholder="Téléphone"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-email">
                <input type="email" 
                       class="form-control form-control-xs etablissement-email-input" 
                       name="etablissements[${index}][email]" 
                       value="${etablissement.email || ''}"
                       placeholder="Email"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-commune">
                <input type="text" 
                       class="form-control form-control-xs etablissement-commune-input" 
                       name="etablissements[${index}][commune]" 
                       value="${etablissement.commune || ''}"
                       placeholder="Commune"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-quartier">
                <input type="text" 
                       class="form-control form-control-xs etablissement-quartier-input" 
                       name="etablissements[${index}][quartier]" 
                       value="${etablissement.quartier || ''}"
                       placeholder="Quartier"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-adresse">
                <input type="text" 
                       class="form-control form-control-xs etablissement-adresse-input" 
                       name="etablissements[${index}][adresse]" 
                       value="${etablissement.adresse || ''}"
                       placeholder="Adresse"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-devise">
                <select class="form-select form-select-xs etablissement-devise-select" 
                        name="etablissements[${index}][devise_base_id]"
                        onchange="updateFeedback()">
                    <option value="">-- Devise --</option>
                    ${devises.map(d => 
                        `<option value="${d.id}" ${etablissement.devise_base_id == d.id ? 'selected' : ''}>${d.code}</option>`
                    ).join('')}
                </select>
            </td>
            
            <td class="align-middle table-date-creation">
                <input type="date" 
                       class="form-control form-control-xs etablissement-date-creation-input" 
                       name="etablissements[${index}][date_creation_etablissement]" 
                       value="${dateCreation}"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-agrement">
                <input type="text" 
                       class="form-control form-control-xs etablissement-agrement-input" 
                       name="etablissements[${index}][numero_agrement]" 
                       value="${etablissement.numero_agrement || ''}"
                       placeholder="N° agrément"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle text-center">
                <div class="action-buttons">
                    <button type="button" class="btn-action btn-action-info" onclick="openLogoModal('${rowId}')" title="Logo">
                        <i class="feather-image"></i>
                    </button>
                </div>
            </td>
        `;

        tbody.appendChild(row);

        // Stocker les données du logo si existant
        if (etablissement.logo_url) {
            etablissementsLogoData[rowId] = {
                logo_url: etablissement.logo_url,
                logo_file: null,
                logo_preview: etablissement.logo_url ? '/storage/' + etablissement.logo_url : null
            };
            
            console.log('🖼️ Logo existant chargé pour', rowId, etablissement.logo_url);
            
            // Ajouter un indicateur visuel
            const logoButton = row.querySelector('.btn-action-info');
            if (logoButton) {
                logoButton.classList.add('btn-action-success');
                logoButton.title = 'Logo existant';
            }
        }

        validateEtablissementRow(rowId);
        return rowId;
    }

    // ===== AJOUTER UNE LIGNE EN MODE CRÉATION =====
    function addNewEtablissementRow() {
        if (isEditMode) {
            console.warn('⚠️ Impossible d\'ajouter un établissement en mode édition');
            return null;
        }
        
        const tbody = document.getElementById('etablissementsTableBody');
        const rowId = `etablissement-${++rowCounter}`;
        const index = rowCounter;

        const emptyMessage = document.getElementById('emptyTableMessage');
        if (emptyMessage) {
            emptyMessage.style.display = 'none';
        }

        const row = document.createElement('tr');
        row.id = rowId;
        row.className = 'etablissement-row fade-in';

        row.innerHTML = `
            <td class="align-middle table-nom">
                <input type="text" 
                       class="form-control form-control-xs etablissement-nom-input" 
                       name="etablissements[${index}][nom]" 
                       placeholder="Nom de l'établissement" 
                       required
                       onchange="validateEtablissementRow('${rowId}'); updateFeedback()">
            </td>
            
            <td class="align-middle table-sigle">
                <input type="text" 
                       class="form-control form-control-xs etablissement-sigle-input" 
                       name="etablissements[${index}][sigle]" 
                       placeholder="Sigle"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-type">
                <select class="form-select form-select-xs etablissement-type-select" 
                        name="etablissements[${index}][type]" 
                        required
                        onchange="validateEtablissementRow('${rowId}'); updateFeedback()">
                    <option value="">-- Type --</option>
                    ${typesEtablissement.map(t => `<option value="${t.value}">${t.label}</option>`).join('')}
                </select>
            </td>
            
            <td class="align-middle table-telephone">
                <input type="text" 
                       class="form-control form-control-xs etablissement-telephone-input" 
                       name="etablissements[${index}][telephone]" 
                       placeholder="Téléphone"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-email">
                <input type="email" 
                       class="form-control form-control-xs etablissement-email-input" 
                       name="etablissements[${index}][email]" 
                       placeholder="Email"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-commune">
                <input type="text" 
                       class="form-control form-control-xs etablissement-commune-input" 
                       name="etablissements[${index}][commune]" 
                       placeholder="Commune"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-quartier">
                <input type="text" 
                       class="form-control form-control-xs etablissement-quartier-input" 
                       name="etablissements[${index}][quartier]" 
                       placeholder="Quartier"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-adresse">
                <input type="text" 
                       class="form-control form-control-xs etablissement-adresse-input" 
                       name="etablissements[${index}][adresse]" 
                       placeholder="Adresse"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-devise">
                <select class="form-select form-select-xs etablissement-devise-select" 
                        name="etablissements[${index}][devise_base_id]"
                        onchange="updateFeedback()">
                    <option value="">-- Devise --</option>
                    ${devises.map(d => `<option value="${d.id}">${d.code}</option>`).join('')}
                </select>
            </td>
            
            <td class="align-middle table-date-creation">
                <input type="date" 
                       class="form-control form-control-xs etablissement-date-creation-input" 
                       name="etablissements[${index}][date_creation_etablissement]" 
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle table-agrement">
                <input type="text" 
                       class="form-control form-control-xs etablissement-agrement-input" 
                       name="etablissements[${index}][numero_agrement]" 
                       placeholder="N° agrément"
                       onchange="updateFeedback()">
            </td>
            
            <td class="align-middle text-center">
                <div class="action-buttons">
                    <button type="button" class="btn-action btn-action-info" onclick="openLogoModal('${rowId}')" title="Logo">
                        <i class="feather-image"></i>
                    </button>
                    <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateEtablissementRow('${rowId}')" title="Dupliquer">
                        <i class="feather-copy"></i>
                    </button>
                    <button type="button" class="btn-action btn-action-delete" onclick="removeEtablissementRow('${rowId}')" title="Supprimer">
                        <i class="feather-trash-2"></i>
                    </button>
                </div>
            </td>
        `;

        tbody.appendChild(row);
        
        validateEtablissementRow(rowId);
        updateFeedback();
        
        return rowId;
    }

    // ===== VALIDATION D'UNE LIGNE =====
    function validateEtablissementRow(rowId) {
        const row = document.getElementById(rowId);
        if (!row) return false;

        const nom = row.querySelector('.etablissement-nom-input')?.value.trim() || '';
        const type = row.querySelector('.etablissement-type-select')?.value || '';

        let isValid = true;

        // Validation du nom
        const nomInput = row.querySelector('.etablissement-nom-input');
        if (!nom) {
            if (nomInput) { nomInput.classList.add('invalid-field'); nomInput.classList.remove('valid-field'); }
            isValid = false;
        } else {
            if (nomInput) { nomInput.classList.remove('invalid-field'); nomInput.classList.add('valid-field'); }
        }

        // Validation du type
        const typeSelect = row.querySelector('.etablissement-type-select');
        if (!type) {
            if (typeSelect) { typeSelect.classList.add('invalid-field'); typeSelect.classList.remove('valid-field'); }
            isValid = false;
        } else {
            if (typeSelect) { typeSelect.classList.remove('invalid-field'); typeSelect.classList.add('valid-field'); }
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
    function validateAllEtablissements() {
        const rows = document.querySelectorAll('#etablissementsTableBody tr');
        let validCount = 0;
        let totalRows = rows.length;
        let modificationsCount = 0;
        
        rows.forEach(row => {
            if (validateEtablissementRow(row.id)) { 
                validCount++; 
            }
        });
        
        return { validCount, totalRows, modificationsCount };
    }

    // ===== FEEDBACK =====
    function updateFeedback() {
        const validation = validateAllEtablissements();
        
        document.getElementById('feedback-total').textContent = validation.totalRows;
        document.getElementById('feedback-valides').textContent = validation.validCount;
        
        if (isEditMode) {
            document.getElementById('feedback-modifications').textContent = validation.modificationsCount;
        }
        
        if (isCreateMode) {
            const completion = validation.totalRows > 0 
                ? Math.round((validation.validCount / validation.totalRows) * 100)
                : 0;
                
            document.getElementById('formCompletion').textContent = completion + '%';
            
            const statusElement = document.getElementById('formStatus');
            if (statusElement) {
                if (validation.totalRows === 0) {
                    statusElement.textContent = 'Aucun établissement';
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
        
        const emptyMessage = document.getElementById('emptyTableMessage');
        if (emptyMessage && isCreateMode) {
            emptyMessage.style.display = validation.totalRows === 0 ? 'block' : 'none';
        }
    }

    // ===== ACTIONS SUR LES LIGNES =====
    function duplicateEtablissementRow(rowId) {
        if (isEditMode) {
            console.warn('⚠️ Impossible de dupliquer en mode édition');
            return;
        }
        
        const sourceRow = document.getElementById(rowId);
        if (!sourceRow) return;
        
        const newRowId = addNewEtablissementRow();
        const newRow = document.getElementById(newRowId);
        
        const fieldsToCopy = [
            '.etablissement-nom-input', '.etablissement-sigle-input',
            '.etablissement-type-select', '.etablissement-telephone-input',
            '.etablissement-email-input', '.etablissement-commune-input',
            '.etablissement-quartier-input', '.etablissement-adresse-input',
            '.etablissement-devise-select', '.etablissement-date-creation-input',
            '.etablissement-agrement-input'
        ];
        
        fieldsToCopy.forEach(selector => {
            const sourceField = sourceRow.querySelector(selector);
            const targetField = newRow.querySelector(selector);
            if (sourceField && targetField) {
                targetField.value = sourceField.value;
            }
        });
        
        if (etablissementsLogoData[rowId]) {
            etablissementsLogoData[newRowId] = { ...etablissementsLogoData[rowId] };
        }
        
        validateEtablissementRow(newRowId);
        updateFeedback();
    }

    function removeEtablissementRow(rowId) {
        if (isEditMode) {
            console.warn('⚠️ Impossible de supprimer en mode édition');
            Swal.fire({
                icon: 'info',
                title: 'Mode édition',
                text: 'Vous ne pouvez pas supprimer d\'établissements en mode édition.',
                confirmButtonText: 'Compris',
                confirmButtonColor: '#3454d1'
            });
            return;
        }
        
        Swal.fire({
            title: 'Confirmer la suppression',
            html: '<p>Êtes-vous sûr de vouloir supprimer cet établissement ?</p><p class="text-danger"><small>Cette action est irréversible</small></p>',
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
                    delete etablissementsLogoData[rowId];
                    updateFeedback();
                }
            }
        });
    }

    // ===== RÉINITIALISATION =====
    function resetEtablissementsForm() {
        if (isEditMode) {
            console.warn('⚠️ Impossible de réinitialiser en mode édition');
            return;
        }
        
        Swal.fire({
            title: 'Réinitialiser',
            text: 'Voulez-vous vraiment supprimer tous les établissements ajoutés ?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Oui',
            cancelButtonText: 'Annuler',
            confirmButtonColor: '#dc3545'
        }).then((result) => {
            if (result.isConfirmed) {
                const tbody = document.getElementById('etablissementsTableBody');
                tbody.innerHTML = '';
                etablissementsLogoData = {};
                rowCounter = 0;
                
                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) {
                    emptyMessage.style.display = 'block';
                }
                
                updateFeedback();
            }
        });
    }

    function handleReset() {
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
        resetEtablissementsForm();
    }

    // ===== FONCTION PRINCIPALE DE SOUMISSION AVEC LOGS =====
    function submitEtablissementsForm() {
        const validation = validateAllEtablissements();
        
        if (validation.totalRows === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Aucun établissement',
                text: 'Veuillez ajouter au moins un établissement.',
                confirmButtonText: 'Ajouter un établissement',
                confirmButtonColor: '#10b981'
            }).then((result) => {
                if (result.isConfirmed && isCreateMode) {
                    addNewEtablissementRow();
                }
            });
            return;
        }
        
        if (validation.validCount === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Établissements incomplets',
                text: 'Veuillez remplir le nom et le type pour chaque établissement.',
                confirmButtonText: 'Compris',
                confirmButtonColor: '#f59e0b'
            });
            return;
        }
        
        if (validation.validCount < validation.totalRows) {
            Swal.fire({
                icon: 'warning',
                title: 'Établissements incomplets',
                text: `${validation.validCount}/${validation.totalRows} établissements sont valides. Voulez-vous continuer quand même ?`,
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

    // ===== SOUMISSION DU FORMULAIRE AVEC LOGS =====
    function submitForm() {
        console.log('=== 🚀 SOUMISSION DU FORMULAIRE ===');
        console.log('Mode:', isEditMode ? 'ÉDITION' : 'CRÉATION');
        console.log('etablissementsLogoData:', etablissementsLogoData);
        
        const form = document.getElementById('multipleEtablissementsForm');
        const formData = new FormData(form);
        
        // ✅ MODE CRÉATION : RÉINDEXATION COMPLÈTE
        if (isCreateMode) {
            console.log('🔄 Mode création - Réindexation des données');
            
            // Supprimer tous les champs établissements existants
            const keysToDelete = [];
            for (let pair of formData.entries()) {
                if (pair[0].startsWith('etablissements[')) {
                    keysToDelete.push(pair[0]);
                }
            }
            console.log('🗑️ Suppression des anciennes clés:', keysToDelete.length);
            keysToDelete.forEach(key => formData.delete(key));
            
            // Récupérer toutes les lignes
            const rows = document.querySelectorAll('#etablissementsTableBody tr');
            console.log(`📋 Nombre de lignes à traiter: ${rows.length}`);
            
            // Réindexer et ajouter chaque établissement
            rows.forEach((row, index) => {
                const rowId = row.id;
                console.log(`\n--- Traitement ligne ${index} (${rowId}) ---`);
                
                // 📝 CHAMPS OBLIGATOIRES
                const nomInput = row.querySelector('.etablissement-nom-input');
                if (nomInput && nomInput.value.trim()) {
                    formData.append(`etablissements[${index}][nom]`, nomInput.value.trim());
                    console.log(`  - nom: ${nomInput.value.trim()}`);
                }
                
                const typeSelect = row.querySelector('.etablissement-type-select');
                if (typeSelect && typeSelect.value) {
                    formData.append(`etablissements[${index}][type]`, typeSelect.value);
                    console.log(`  - type: ${typeSelect.value}`);
                }
                
                // 📝 CHAMPS OPTIONNELS
                const sigleInput = row.querySelector('.etablissement-sigle-input');
                if (sigleInput && sigleInput.value.trim()) {
                    formData.append(`etablissements[${index}][sigle]`, sigleInput.value.trim());
                }
                
                const telephoneInput = row.querySelector('.etablissement-telephone-input');
                if (telephoneInput && telephoneInput.value.trim()) {
                    formData.append(`etablissements[${index}][telephone]`, telephoneInput.value.trim());
                }
                
                const emailInput = row.querySelector('.etablissement-email-input');
                if (emailInput && emailInput.value.trim()) {
                    formData.append(`etablissements[${index}][email]`, emailInput.value.trim());
                }
                
                const communeInput = row.querySelector('.etablissement-commune-input');
                if (communeInput && communeInput.value.trim()) {
                    formData.append(`etablissements[${index}][commune]`, communeInput.value.trim());
                }
                
                const quartierInput = row.querySelector('.etablissement-quartier-input');
                if (quartierInput && quartierInput.value.trim()) {
                    formData.append(`etablissements[${index}][quartier]`, quartierInput.value.trim());
                }
                
                const adresseInput = row.querySelector('.etablissement-adresse-input');
                if (adresseInput && adresseInput.value.trim()) {
                    formData.append(`etablissements[${index}][adresse]`, adresseInput.value.trim());
                }
                
                const deviseSelect = row.querySelector('.etablissement-devise-select');
                if (deviseSelect && deviseSelect.value) {
                    formData.append(`etablissements[${index}][devise_base_id]`, deviseSelect.value);
                }
                
                const dateCreationInput = row.querySelector('.etablissement-date-creation-input');
                if (dateCreationInput && dateCreationInput.value) {
                    formData.append(`etablissements[${index}][date_creation_etablissement]`, dateCreationInput.value);
                }
                
                const agrementInput = row.querySelector('.etablissement-agrement-input');
                if (agrementInput && agrementInput.value.trim()) {
                    formData.append(`etablissements[${index}][numero_agrement]`, agrementInput.value.trim());
                }
                
                // 📝 LOGO - CORRECTION CRITIQUE: Utiliser 'logo_url' au lieu de 'logo'
                if (etablissementsLogoData[rowId] && etablissementsLogoData[rowId].logo_file) {
                    const logoFile = etablissementsLogoData[rowId].logo_file;
                    console.log(`  📸 LOGO PRÉSENT:`, logoFile.name);
                    console.log(`    Taille: ${logoFile.size} bytes`);
                    console.log(`    Type: ${logoFile.type}`);
                    console.log(`    Champ: etablissements[${index}][logo_url]`);
                    
                    // ✅ CORRECTION: Utiliser 'logo_url' comme nom de champ
                    formData.append(`etablissements[${index}][logo_url]`, logoFile);
                } else {
                    console.log(`  - Aucun logo pour cette ligne`);
                }
            });
        }
        
        // ✅ MODE ÉDITION : Conserver les IDs
        if (isEditMode) {
            console.log('🔄 Mode édition - Conservation des IDs');
            
            if (!formData.has('_method')) {
                formData.append('_method', 'PUT');
            }
            
            // Ajouter les logos manquants
            const rows = document.querySelectorAll('#etablissementsTableBody tr');
            rows.forEach((row, index) => {
                const rowId = row.id;
                if (etablissementsLogoData[rowId] && etablissementsLogoData[rowId].logo_file) {
                    const logoFile = etablissementsLogoData[rowId].logo_file;
                    console.log(`📸 LOGO POUR ÉDITION (index ${index}):`, logoFile.name);
                    
                    // ✅ CORRECTION: Utiliser 'logo_url' comme nom de champ
                    formData.append(`etablissements[${index}][logo_url]`, logoFile);
                }
            });
        }
        
        // Afficher le résumé de formData
        console.log('=== 📦 RÉSUMÉ DES DONNÉES ENVOYÉES ===');
        let logoCount = 0;
        for (let pair of formData.entries()) {
            if (pair[0].includes('logo')) {
                logoCount++;
                console.log(`  ${pair[0]}: [FICHIER] ${pair[1].name}`);
            } else {
                console.log(`  ${pair[0]}: ${pair[1]}`);
            }
        }
        console.log(`Total: ${logoCount} fichier(s) logo à uploader`);
        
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
        .then(response => {
            console.log('📨 Réponse reçue, status:', response.status);
            return response.json();
        })
        .then(data => {
            console.log('📨 Données reçues:', data);
            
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
                        window.location.href = '{{ route("admin.etablissements.index") }}';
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
            console.error('❌ Erreur fetch:', error);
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