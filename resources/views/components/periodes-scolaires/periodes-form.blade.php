@extends('base')

@section('title')
    @if(isset($isMassEdit) && $isMassEdit)
        Modification Multiple de Périodes scolaires - SchoolApp RDC
    @else
        Création Multiple de Périodes scolaires - SchoolApp RDC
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
            gap: 0.5rem;
            flex-wrap: wrap;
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

        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
        }

        .btn-warning {
            background-color: #f59e0b;
            border-color: #f59e0b;
            color: white;
        }

        .btn-info {
            background-color: #3b82f6;
            border-color: #3b82f6;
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

        /* LARGEURS OPTIMISÉES */
        .table-periode { width: 80px; min-width: 80px; }
        .table-annee { width: 100px; min-width: 100px; }
        .table-semestre { width: 100px; min-width: 100px; }
        .table-trimestre { width: 100px; min-width: 100px; }
        .table-date { width: 100px; min-width: 100px; }
        .table-statut { width: 100px; min-width: 100px; }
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
            min-width: 1200px;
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
                                Modification Multiple de Périodes scolaires
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($periodes ?? []) }} périodes)
                                </span>
                            @else
                                Création Multiple de Périodes scolaires
                              
                              
                            @endif
                        </h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.trimestres.index') }}">Trimestres/semestres/Périodes</a></li>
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
                                            <i class="feather-info me-1"></i>Mode édition - {{ count($periodes ?? []) }} périodes
                                        </span>
                                    @else
                                        <i class="feather-layers me-2"></i>Formulaire de création multiple
                                        <span class="edit-mode-badge badge bg-soft-success text-success">
                                            <i class="feather-info me-1"></i>Mode création flexible
                                        </span>
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            <a href="{{ route('admin.periodes-scolaires.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown">
                                            <div data-bs-toggle="tooltip" title="Options">
                                                <i class="feather-more-vertical"></i>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            @if(isset($isMassEdit) && $isMassEdit)
                                                <a href="{{ route('admin.periodes-scolaires.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des périodes
                                                </a>
                                            @else
                                                <a href="{{ route('admin.periodes-scolaires.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des périodes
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

                              

                                <!-- Formulaire principal -->
                                <form id="multiplePeriodesForm" method="POST"
                                    action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.periodes-scolaires.update.multiple') : route('admin.periodes-scolaires.store.multiple') }}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    
                                    @if(isset($isMassEdit) && $isMassEdit)
                                        @method('PUT')
                                    @endif

                                    <!-- Légende des champs -->
                                    <div class="alert alert-info mb-4 py-2">
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Période</strong> : P1, P2, EXAM-T1...</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Année scolaire</strong> : Obligatoire</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Semestre/Trimestre</strong> : Obligatoires</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Dates</strong> : Début/Fin</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Dates limites</strong> : Notes/Bulletins</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Statut</strong> : Planifié, En cours...</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- En-tête du tableau -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">
                                                @if(isset($isMassEdit) && $isMassEdit)
                                                    <i class="feather-edit me-2"></i>
                                                    Liste des périodes à modifier
                                                @else
                                                    <i class="feather-layers me-2"></i>
                                                    Informations des périodes
                                                @endif
                                            </h6>
                                            <small class="text-muted">
                                                @if(isset($isMassEdit) && $isMassEdit)
                                                    <span class="badge bg-soft-primary text-primary">
                                                        <i class="feather-check-circle me-1"></i> Mode édition - {{ count($periodes ?? []) }} périodes
                                                    </span>
                                                @else
                                                    <span class="badge bg-soft-success text-success">
                                                        <i class="feather-check-circle me-1"></i> Aucune période par défaut
                                                    </span>
                                                    <span class="badge bg-soft-warning text-warning ms-2">
                                                        <i class="feather-plus-circle me-1"></i> Cliquez sur "Ajouter une période"
                                                    </span>
                                                @endif
                                            </small>
                                        </div>
                                        @if(!isset($isMassEdit))
                                            <button type="button" class="btn btn-success btn-sm" onclick="addNewPeriodeRow()">
                                                <i class="feather-plus me-2"></i> Ajouter une période
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Tableau des périodes -->
                                    <div class="table-scroll-container">
                                        <table class="table table-bordered mb-0" id="periodesTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="align-middle table-periode">Période *</th>
                                                    <th class="align-middle table-annee">Année scolaire *</th>
                                                    <th class="align-middle table-semestre">Semestre *</th>
                                                    <th class="align-middle table-trimestre">Trimestre *</th>
                                                    <th class="align-middle table-date">Date début</th>
                                                    <th class="align-middle table-date">Date fin</th>
                                                    <th class="align-middle table-date">Limite notes</th>
                                                    <th class="align-middle table-date">Limite bulletins</th>
                                                    <th class="align-middle table-statut">Statut *</th>
                                                    <th class="align-middle text-center table-actions">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="periodesTableBody">
                                                <!-- LIGNES AJOUTÉES DYNAMIQUEMENT -->
                                            </tbody>
                                        </table>
                                        
                                        @if(!isset($isMassEdit))
                                        <div id="emptyTableMessage" class="empty-table-message">
                                            <i class="feather-calendar"></i>
                                            <h6>Aucune période ajoutée</h6>
                                            
                                        </div>
                                        @endif
                                    </div>

                                    <!-- Feedback en temps réel -->
                                    <div class="alert alert-light border py-2 my-3">
                                        <div class="row text-center g-0">
                                            @if(isset($isMassEdit))
                                                <div class="col-md-4 border-end">
                                                    <small class="d-block text-muted">Périodes</small>
                                                    <span class="fw-bold text-primary" id="feedback-total">{{ count($periodes ?? []) }}</span>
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
                                                    <small class="d-block text-muted">Périodes ajoutées</small>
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
                                            <button type="button" class="btn btn-outline-primary" onclick="handleReset()">
                                                <i class="feather-refresh-cw me-2"></i> RÉINITIALISER
                                            </button>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}" id="savePeriodesBtn"
                                            onclick="submitPeriodesForm()">
                                            <i class="feather-{{ isset($isMassEdit) ? 'save' : 'save' }} me-2"></i>
                                            {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER LES PÉRIODES' }}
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
@endsection

@push('scripts')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // ===== VARIABLES GLOBALES =====
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        let rowCounter = 0;
        
        // Données de référence
        const anneesScolaires = @json($anneesScolaires ?? []);
        const semestres = @json($semestres ?? []);
        const trimestres = @json($trimestres ?? []);
        const periodesList = ['P1', 'P2', 'EXAM-T1', 'P3', 'P4', 'EXAM-T2', 'P5', 'P6', 'EXAM-T3'];
        const statutsList = {
            'planifie': 'Planifié',
            'en_cours': 'En cours',
            'cloture': 'Clôturé',
            'archived': 'Archivé'
        };
        
        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        @if(isset($isMassEdit) && $isMassEdit && isset($periodes))
            const editPeriodesData = @json($periodes);
        @endif

        // ===== INITIALISATION =====
        document.addEventListener('DOMContentLoaded', function() {
            if (isEditMode) {
                console.log('🔵 Mode édition activé - {{ count($periodes ?? []) }} périodes');
                loadEditPeriodesData();
                
                const addButton = document.querySelector('button[onclick="addNewPeriodeRow()"]');
                if (addButton) addButton.style.display = 'none';
            } else {
                console.log('🟢 Mode création activé');
                const tbody = document.getElementById('periodesTableBody');
                if (tbody) tbody.innerHTML = '';
                
                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) emptyMessage.style.display = 'block';
                
                updateFeedback();
            }
        });

        // ===== CHARGEMENT MODE ÉDITION =====
        function loadEditPeriodesData() {
            const tbody = document.getElementById('periodesTableBody');
            tbody.innerHTML = '';
            
            if (editPeriodesData && editPeriodesData.length > 0) {
                editPeriodesData.forEach((periode, index) => {
                    addEditPeriodeRow(periode, index);
                });
            }
            
            updateFeedback();
        }

       // ===== AJOUTER LIGNE ÉDITION =====
function addEditPeriodeRow(periode, index) {
    const tbody = document.getElementById('periodesTableBody');
    const rowId = `periode-${++rowCounter}`;

    const row = document.createElement('tr');
    row.id = rowId;
    row.className = 'periode-row fade-in';

    // Formatage des dates
    const dateDebut = periode.date_debut ? periode.date_debut.split('T')[0] : '';
    const dateFin = periode.date_fin ? periode.date_fin.split('T')[0] : '';
    const dateLimitNotes = periode.date_limit_notes ? periode.date_limit_notes.split('T')[0] : '';
    const dateLimitBulletin = periode.date_limit_bulletin ? periode.date_limit_bulletin.split('T')[0] : '';

    // Récupérer les libellés
    const anneeLibelle = periode.annee_scolaire ? periode.annee_scolaire.annee : 
                        (anneesScolaires.find(a => a.id == periode.annee_scolaire_id)?.annee || 'N/A');
    
    const semestreLibelle = periode.semestre ? periode.semestre.nom : 
                           (semestres.find(s => s.id == periode.semestre_id)?.nom || 'N/A');
    
    const trimestreLibelle = periode.trimestre ? periode.trimestre.nom : 
                            (trimestres.find(t => t.id == periode.trimestre_id)?.nom || 'N/A');

    row.innerHTML = `
        <input type="hidden" name="periodes[${index}][id]" value="${periode.id || ''}">
        <input type="hidden" name="periodes[${index}][periode]" value="${periode.periode || ''}">
        <input type="hidden" name="periodes[${index}][annee_scolaire_id]" value="${periode.annee_scolaire_id || ''}">
        <input type="hidden" name="periodes[${index}][semestre_id]" value="${periode.semestre_id || ''}">
        <input type="hidden" name="periodes[${index}][trimestre_id]" value="${periode.trimestre_id || ''}">
        
        <td class="align-middle table-periode">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${periode.periode || ''}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6;">
        </td>
        
        <td class="align-middle table-annee">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${anneeLibelle}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6;">
        </td>
        
        <td class="align-middle table-semestre">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${semestreLibelle}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6;">
        </td>
        
        <td class="align-middle table-trimestre">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${trimestreLibelle}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6;">
        </td>
        
        <td class="align-middle table-date">
            <input type="date" 
                   class="form-control form-control-xs periode-date-debut" 
                   name="periodes[${index}][date_debut]" 
                   value="${dateDebut}"
                   onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
        </td>
        
        <td class="align-middle table-date">
            <input type="date" 
                   class="form-control form-control-xs periode-date-fin" 
                   name="periodes[${index}][date_fin]" 
                   value="${dateFin}"
                   onchange="validateDates('${rowId}'); validatePeriodeRow('${rowId}'); updateFeedback()">
        </td>
        
        <td class="align-middle table-date">
            <input type="date" 
                   class="form-control form-control-xs periode-date-limit-notes" 
                   name="periodes[${index}][date_limit_notes]" 
                   value="${dateLimitNotes}"
                   onchange="updateFeedback()">
        </td>
        
        <td class="align-middle table-date">
            <input type="date" 
                   class="form-control form-control-xs periode-date-limit-bulletin" 
                   name="periodes[${index}][date_limit_bulletin]" 
                   value="${dateLimitBulletin}"
                   onchange="updateFeedback()">
        </td>
        
        <td class="align-middle table-statut">
            <select class="form-select form-select-xs periode-statut-select" 
                    name="periodes[${index}][statut]" 
                    onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
                ${Object.entries(statutsList).map(([value, label]) => 
                    `<option value="${value}" ${value == periode.statut ? 'selected' : ''}>${label}</option>`
                ).join('')}
            </select>
        </td>
        
        <td class="align-middle text-center">
            <div class="action-buttons">
                <button type="button" class="btn-action btn-action-info" onclick="showPeriodeInfo('${rowId}')" title="Informations">
                    <i class="feather-info"></i>
                </button>
            </div>
        </td>
    `;

    tbody.appendChild(row);
    validatePeriodeRow(rowId);
}
        // ===== AJOUTER LIGNE CRÉATION =====
        function addNewPeriodeRow() {
            if (isEditMode) return null;
            
            const tbody = document.getElementById('periodesTableBody');
            const rowId = `periode-${++rowCounter}`;
            const index = rowCounter;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'periode-row fade-in';

            row.innerHTML = `
                <td class="align-middle table-periode">
                    <select class="form-select form-select-xs periode-select" 
                            name="periodes[${index}][periode]" 
                            required
                            onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
                        <option value="">Sélectionner</option>
                        ${periodesList.map(p => `<option value="${p}">${p}</option>`).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-annee">
                    <select class="form-select form-select-xs periode-annee-select" 
                            name="periodes[${index}][annee_scolaire_id]" 
                            required
                            onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
                        <option value="">Sélectionner</option>
                        ${anneesScolaires.map(a => `<option value="${a.id}">${a.annee}</option>`).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-semestre">
                    <select class="form-select form-select-xs periode-semestre-select" 
                            name="periodes[${index}][semestre_id]" 
                            required
                            onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
                        <option value="">Sélectionner</option>
                        ${semestres.map(s => `<option value="${s.id}">${s.nom}</option>`).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-trimestre">
                    <select class="form-select form-select-xs periode-trimestre-select" 
                            name="periodes[${index}][trimestre_id]" 
                            required
                            onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
                        <option value="">Sélectionner</option>
                        ${trimestres.map(t => `<option value="${t.id}">${t.nom}</option>`).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-date">
                    <input type="date" 
                           class="form-control form-control-xs periode-date-debut" 
                           name="periodes[${index}][date_debut]" 
                           onchange="validateDates('${rowId}'); validatePeriodeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-date">
                    <input type="date" 
                           class="form-control form-control-xs periode-date-fin" 
                           name="periodes[${index}][date_fin]" 
                           onchange="validateDates('${rowId}'); validatePeriodeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-date">
                    <input type="date" 
                           class="form-control form-control-xs periode-date-limit-notes" 
                           name="periodes[${index}][date_limit_notes]" 
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-date">
                    <input type="date" 
                           class="form-control form-control-xs periode-date-limit-bulletin" 
                           name="periodes[${index}][date_limit_bulletin]" 
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-statut">
                    <select class="form-select form-select-xs periode-statut-select" 
                            name="periodes[${index}][statut]" 
                            required
                            onchange="validatePeriodeRow('${rowId}'); updateFeedback()">
                        ${Object.entries(statutsList).map(([value, label]) => 
                            `<option value="${value}" ${value === 'planifie' ? 'selected' : ''}>${label}</option>`
                        ).join('')}
                    </select>
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="showPeriodeInfo('${rowId}')" title="Informations">
                            <i class="feather-info"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicatePeriodeRow('${rowId}')" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removePeriodeRow('${rowId}')" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);
            validatePeriodeRow(rowId);
            updateFeedback();
        }

        // ===== VALIDATION DATES =====
        function validateDates(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return true;
            
            const dateDebut = row.querySelector('.periode-date-debut')?.value;
            const dateFin = row.querySelector('.periode-date-fin')?.value;
            
            if (dateDebut && dateFin && dateDebut > dateFin) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Dates invalides',
                    text: 'La date de fin doit être postérieure à la date de début.',
                    confirmButtonText: 'Compris',
                    timer: 2000
                });
                return false;
            }
            return true;
        }

        // ===== VALIDATION LIGNE =====
        function validatePeriodeRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            let isValid = true;

            // En mode création, vérifier la période
            if (isCreateMode) {
                const periodeSelect = row.querySelector('.periode-select');
                if (periodeSelect && !periodeSelect.value) {
                    periodeSelect.classList.add('invalid-field');
                    periodeSelect.classList.remove('valid-field');
                    isValid = false;
                } else if (periodeSelect) {
                    periodeSelect.classList.remove('invalid-field');
                    periodeSelect.classList.add('valid-field');
                }
            }

            // Année scolaire
            const anneeSelect = row.querySelector('.periode-annee-select');
            if (anneeSelect && !anneeSelect.value) {
                anneeSelect.classList.add('invalid-field');
                anneeSelect.classList.remove('valid-field');
                isValid = false;
            } else if (anneeSelect) {
                anneeSelect.classList.remove('invalid-field');
                anneeSelect.classList.add('valid-field');
            }

            // Semestre
            const semestreSelect = row.querySelector('.periode-semestre-select');
            if (semestreSelect && !semestreSelect.value) {
                semestreSelect.classList.add('invalid-field');
                semestreSelect.classList.remove('valid-field');
                isValid = false;
            } else if (semestreSelect) {
                semestreSelect.classList.remove('invalid-field');
                semestreSelect.classList.add('valid-field');
            }

            // Trimestre
            const trimestreSelect = row.querySelector('.periode-trimestre-select');
            if (trimestreSelect && !trimestreSelect.value) {
                trimestreSelect.classList.add('invalid-field');
                trimestreSelect.classList.remove('valid-field');
                isValid = false;
            } else if (trimestreSelect) {
                trimestreSelect.classList.remove('invalid-field');
                trimestreSelect.classList.add('valid-field');
            }

            // Statut
            const statutSelect = row.querySelector('.periode-statut-select');
            if (statutSelect && !statutSelect.value) {
                statutSelect.classList.add('invalid-field');
                statutSelect.classList.remove('valid-field');
                isValid = false;
            } else if (statutSelect) {
                statutSelect.classList.remove('invalid-field');
                statutSelect.classList.add('valid-field');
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
        function validateAllPeriodes() {
            const rows = document.querySelectorAll('#periodesTableBody tr');
            let validCount = 0;
            let totalRows = rows.length;
            
            rows.forEach(row => {
                if (validatePeriodeRow(row.id)) validCount++;
            });
            
            return { validCount, totalRows };
        }

        // ===== FEEDBACK =====
        function updateFeedback() {
            const validation = validateAllPeriodes();
            
            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;
            
            if (isCreateMode) {
                const completion = validation.totalRows > 0 
                    ? Math.round((validation.validCount / validation.totalRows) * 100)
                    : 0;
                    
                document.getElementById('formCompletion').textContent = completion + '%';
                
                const statusElement = document.getElementById('formStatus');
                if (statusElement) {
                    if (validation.totalRows === 0) {
                        statusElement.textContent = 'Aucune période';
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
        function duplicatePeriodeRow(rowId) {
            if (isEditMode) return;
            
            const sourceRow = document.getElementById(rowId);
            if (!sourceRow) return;
            
            const newRowId = addNewPeriodeRow();
            const newRow = document.getElementById(newRowId);
            
            const fieldsToCopy = [
                '.periode-select', '.periode-annee-select', '.periode-semestre-select',
                '.periode-trimestre-select', '.periode-date-debut', '.periode-date-fin',
                '.periode-date-limit-notes', '.periode-date-limit-bulletin', '.periode-statut-select'
            ];
            
            fieldsToCopy.forEach(selector => {
                const sourceField = sourceRow.querySelector(selector);
                const targetField = newRow.querySelector(selector);
                if (sourceField && targetField) {
                    if (sourceField.tagName === 'SELECT') {
                        targetField.value = sourceField.value;
                    } else {
                        targetField.value = sourceField.value;
                    }
                }
            });
            
            validatePeriodeRow(newRowId);
            updateFeedback();
        }

        function removePeriodeRow(rowId) {
            if (isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Vous ne pouvez pas supprimer de périodes en mode édition.',
                    confirmButtonText: 'Compris'
                });
                return;
            }
            
            Swal.fire({
                title: 'Confirmer la suppression',
                html: '<p>Êtes-vous sûr de vouloir supprimer cette période ?</p>',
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

        function showPeriodeInfo(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;
            
            const periode = isCreateMode 
                ? row.querySelector('.periode-select')?.value 
                : row.querySelector('.periode-input')?.value;
                
            const annee = row.querySelector('.periode-annee-select option:checked')?.text;
            const semestre = row.querySelector('.periode-semestre-select option:checked')?.text;
            const trimestre = row.querySelector('.periode-trimestre-select option:checked')?.text;
            
            Swal.fire({
                title: 'Informations',
                html: `
                    <div class="text-start">
                        <p><strong>Période:</strong> ${periode || 'Non définie'}</p>
                        <p><strong>Année scolaire:</strong> ${annee || 'Non définie'}</p>
                        <p><strong>Semestre:</strong> ${semestre || 'Non définie'}</p>
                        <p><strong>Trimestre:</strong> ${trimestre || 'Non définie'}</p>
                    </div>
                `,
                icon: 'info',
                confirmButtonText: 'Fermer'
            });
        }

        // ===== RÉINITIALISATION =====
        function resetPeriodesForm() {
            if (isEditMode) return;
            
            Swal.fire({
                title: 'Réinitialiser',
                text: 'Voulez-vous vraiment supprimer toutes les périodes ajoutées ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const tbody = document.getElementById('periodesTableBody');
                    tbody.innerHTML = '';
                    rowCounter = 0;
                    
                    const emptyMessage = document.getElementById('emptyTableMessage');
                    if (emptyMessage) emptyMessage.style.display = 'block';
                    
                    updateFeedback();
                }
            });
        }

        function handleReset() {
            if (isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'La réinitialisation n\'est pas disponible en mode édition.'
                });
                return;
            }
            resetPeriodesForm();
        }

        // ===== SOUMISSION =====
        function submitPeriodesForm() {
            const validation = validateAllPeriodes();
            
            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucune période',
                    text: 'Veuillez ajouter au moins une période.',
                    confirmButtonText: 'Ajouter'
                }).then((result) => {
                    if (result.isConfirmed && isCreateMode) {
                        addNewPeriodeRow();
                    }
                });
                return;
            }
            
            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Périodes incomplètes',
                    text: 'Veuillez remplir les champs obligatoires pour chaque période.',
                    confirmButtonText: 'Compris'
                });
                return;
            }
            
            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Périodes incomplètes',
                    text: `${validation.validCount}/${validation.totalRows} périodes sont valides. Voulez-vous continuer quand même ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Oui, continuer',
                    cancelButtonText: 'Vérifier'
                }).then((result) => {
                    if (result.isConfirmed) submitForm();
                });
                return;
            }
            
            submitForm();
        }

        function submitForm() {
            const form = document.getElementById('multiplePeriodesForm');
            const formData = new FormData(form);
            
            if (isCreateMode) {
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('periodes[')) keysToDelete.push(pair[0]);
                }
                keysToDelete.forEach(key => formData.delete(key));
                
                const rows = document.querySelectorAll('#periodesTableBody tr');
                rows.forEach((row, index) => {
                    const fields = [
                        'periode', 'annee_scolaire_id', 'semestre_id', 'trimestre_id',
                        'date_debut', 'date_fin', 'date_limit_notes', 'date_limit_bulletin', 'statut'
                    ];
                    
                    fields.forEach(field => {
                        const selector = field === 'periode' ? '.periode-select' : 
                                         field === 'annee_scolaire_id' ? '.periode-annee-select' :
                                         field === 'semestre_id' ? '.periode-semestre-select' :
                                         field === 'trimestre_id' ? '.periode-trimestre-select' :
                                         field === 'date_debut' ? '.periode-date-debut' :
                                         field === 'date_fin' ? '.periode-date-fin' :
                                         field === 'date_limit_notes' ? '.periode-date-limit-notes' :
                                         field === 'date_limit_bulletin' ? '.periode-date-limit-bulletin' :
                                         '.periode-statut-select';
                        
                        const input = row.querySelector(selector);
                        if (input && input.value) {
                            formData.append(`periodes[${index}][${field}]`, input.value);
                        }
                    });
                });
            }
            
            if (isEditMode && !formData.has('_method')) {
                formData.append('_method', 'PUT');
            }
            
            Swal.fire({
                title: isEditMode ? 'Modification en cours...' : 'Création en cours...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                allowEscapeKey: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
            
            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': csrfToken }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        text: data.message,
                        confirmButtonText: 'Voir la liste'
                    }).then(() => {
                        window.location.href = data.redirect_url || '{{ route("admin.periodes-scolaires.index") }}';
                    });
                } else {
                    let errorMessage = data.message || 'Une erreur est survenue';
                    if (data.errors) {
                        errorMessage = '<ul>' + Object.values(data.errors).flat().map(e => `<li>${e}</li>`).join('') + '</ul>';
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        html: errorMessage,
                        confirmButtonText: 'Compris'
                    });
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur technique est survenue.'
                });
            });
        }
    </script>
@endpush