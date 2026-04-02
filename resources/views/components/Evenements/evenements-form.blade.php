@extends('base')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple d'Événements - SchoolApp RDC
    @else
        Création Multiple d'Événements - SchoolApp RDC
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
            width: 100%;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3454d1;
            box-shadow: 0 0 0 3px rgba(52, 84, 209, 0.1);
            outline: none;
        }

        .form-select:disabled {
            background-color: #f8f9fc;
            cursor: not-allowed;
            opacity: 0.8;
            border-color: #dee2e6;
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
        .table-titre {
            width: 150px;
            min-width: 150px;
        }

        .table-type {
            width: 120px;
            min-width: 120px;
        }

        .table-etablissement {
            width: 120px;
            min-width: 120px;
        }

        .table-date {
            width: 140px;
            min-width: 140px;
        }

        .table-lieu {
            width: 120px;
            min-width: 120px;
        }

        .table-concerne {
            width: 100px;
            min-width: 100px;
        }

        .table-obligatoire {
            width: 80px;
            min-width: 80px;
        }

        .table-actions {
            width: 100px;
            min-width: 100px;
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

        select:disabled {
            background-color: #f8f9fc !important;
            cursor: not-allowed !important;
            border-color: #dee2e6 !important;
            color: #495057 !important;
            opacity: 0.9;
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
                                Modification Multiple d'Événements
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($evenements ?? []) }}
                                    événements)
                                </span>
                            @else
                                Création Multiple d'Événements
                            @endif
                        </h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.evenements.index') }}">Événements</a></li>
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
                                        <i class="feather-edit me-2"></i>Formulaire de modification multiple
                                        <span class="edit-mode-badge badge bg-soft-primary text-primary">
                                            <i class="feather-info me-1"></i>Mode édition - {{ count($evenements ?? []) }}
                                            événements
                                        </span>
                                    @else
                                        <i class="feather-calendar me-2"></i>Formulaire de création multiple
                                        <span class="edit-mode-badge badge bg-soft-success text-success">
                                            <i class="feather-info me-1"></i>Mode création flexible
                                        </span>
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            <a href="{{ route('admin.evenements.index') }}"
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
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                <a href="{{ route('admin.evenements.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des événements
                                                </a>
                                            @else
                                                <a href="{{ route('admin.evenements.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des événements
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

                                <!-- Formulaire principal -->
                                <form id="multipleEvenementsForm" method="POST"
                                    action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.evenements.update.multiple') : route('admin.evenements.store.multiple') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    @if (isset($isMassEdit) && $isMassEdit)
                                        @method('PUT')
                                    @endif

                                    <!-- Champs communs pour la création multiple -->
                                    @if (!isset($isMassEdit))
                                        <div class="row mb-4">
                                            <div class="col-md-6">
                                                <div class="card border-0 bg-light p-3">
                                                    <h6 class="mb-3">Informations communes</h6>
                                                    <div class="mb-3">
                                                        <label class="form-label">Établissement <span
                                                                class="text-danger">*</span></label>
                                                        <select name="etablissement_id" id="etablissement_id"
                                                            class="form-select" required>
                                                            <option value="">Sélectionner</option>
                                                            @foreach ($etablissements as $etablissement)
                                                                <option value="{{ $etablissement->id }}"
                                                                    {{ isset($currentEtablissement) && $currentEtablissement->id == $etablissement->id ? 'selected' : '' }}>
                                                                    {{ $etablissement->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- Légende des champs -->
                                    <div class="alert alert-info mb-4 py-2">
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Titre</strong> :
                                                    Obligatoire</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Type</strong> :
                                                    Pédagogique, Évaluation...</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Dates</strong> :
                                                    Début/Fin</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Lieu</strong> :
                                                    Optionnel</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Concerne</strong> : Tous,
                                                    Élèves...</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Obligatoire</strong> :
                                                    Oui/Non</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- En-tête du tableau -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">
                                                @if (isset($isMassEdit) && $isMassEdit)
                                                    <i class="feather-edit me-2"></i>
                                                    Liste des événements à modifier
                                                @else
                                                    <i class="feather-calendar me-2"></i>
                                                    Informations des événements
                                                @endif
                                            </h6>
                                            <small class="text-muted">
                                                @if (isset($isMassEdit) && $isMassEdit)
                                                    <span class="badge bg-soft-primary text-primary">
                                                        <i class="feather-check-circle me-1"></i> Mode édition -
                                                        {{ count($evenements ?? []) }} événements
                                                    </span>
                                                @else
                                                    <span class="badge bg-soft-success text-success">
                                                        <i class="feather-check-circle me-1"></i> Aucun événement par
                                                        défaut
                                                    </span>
                                                    <span class="badge bg-soft-warning text-warning ms-2">
                                                        <i class="feather-plus-circle me-1"></i> Cliquez sur "Ajouter un
                                                        événement"
                                                    </span>
                                                @endif
                                            </small>
                                        </div>
                                        @if (!isset($isMassEdit))
                                            <button type="button" class="btn btn-success btn-sm"
                                                onclick="addNewEvenementRow()">
                                                <i class="feather-plus me-2"></i> Ajouter un événement
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Tableau des événements -->
                                    <div class="table-scroll-container">
                                        <table class="table table-bordered mb-0" id="evenementsTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="align-middle table-titre">Titre *</th>
                                                    <th class="align-middle table-type">Type *</th>
                                                    <th class="align-middle table-etablissement">Établissement</th>
                                                    <th class="align-middle table-date">Date début *</th>
                                                    <th class="align-middle table-date">Date fin *</th>
                                                    <th class="align-middle table-lieu">Lieu</th>
                                                    <th class="align-middle table-concerne">Concerne</th>
                                                    <th class="align-middle table-obligatoire">Oblig.</th>
                                                    <th class="align-middle text-center table-actions">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="evenementsTableBody">
                                                <!-- LIGNES AJOUTÉES DYNAMIQUEMENT -->
                                            </tbody>
                                        </table>

                                        @if (!isset($isMassEdit))
                                            <div id="emptyTableMessage" class="empty-table-message">
                                                <i class="feather-calendar"></i>
                                                <h6>Aucun événement ajouté</h6>
                                                <p>Cliquez sur "Ajouter un événement" pour commencer</p>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Feedback en temps réel -->
                                    <div class="alert alert-light border py-2 my-3">
                                        <div class="row text-center g-0">
                                            @if (isset($isMassEdit))
                                                <div class="col-md-4 border-end">
                                                    <small class="d-block text-muted">Événements</small>
                                                    <span class="fw-bold text-primary"
                                                        id="feedback-total">{{ count($evenements ?? []) }}</span>
                                                </div>
                                                <div class="col-md-4 border-end">
                                                    <small class="d-block text-muted">Valides</small>
                                                    <span class="fw-bold text-success" id="feedback-valides">0</span>
                                                </div>
                                                <div class="col-md-4">
                                                    <small class="d-block text-muted">Modifications</small>
                                                    <span class="fw-bold text-warning"
                                                        id="feedback-modifications">0</span>
                                                </div>
                                            @else
                                                <div class="col-md-3 border-end">
                                                    <small class="d-block text-muted">Événements ajoutés</small>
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
                                        @if (!isset($isMassEdit))
                                            <button type="button" class="btn btn-outline-primary"
                                                onclick="handleReset()">
                                                <i class="feather-refresh-cw me-2"></i> RÉINITIALISER
                                            </button>
                                        @endif
                                    </div>
                                    <div class="d-flex gap-2">
                                        <button type="button"
                                            class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}"
                                            id="saveEvenementsBtn" onclick="submitEvenementsForm()">
                                            <i class="feather-{{ isset($isMassEdit) ? 'save' : 'save' }} me-2"></i>
                                            {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER LES ÉVÉNEMENTS' }}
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
        const etablissements = @json($etablissements ?? []);
        const typesEvenement = @json($typesEvenement ?? []);
        const concernes = @json($concernes ?? []);

        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        @if (isset($isMassEdit) && $isMassEdit && isset($evenements))
            const editEvenementsData = @json($evenements);
        @endif

        // ===== INITIALISATION =====
        document.addEventListener('DOMContentLoaded', function() {
            if (isEditMode) {
                console.log('🔵 Mode édition activé - {{ count($evenements ?? []) }} événements');
                loadEditEvenementsData();

                const addButton = document.querySelector('button[onclick="addNewEvenementRow()"]');
                if (addButton) addButton.style.display = 'none';
            } else {
                console.log('🟢 Mode création activé');
                const tbody = document.getElementById('evenementsTableBody');
                if (tbody) tbody.innerHTML = '';

                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) emptyMessage.style.display = 'block';

                updateFeedback();
            }
        });

        // ===== CHARGEMENT MODE ÉDITION =====
        function loadEditEvenementsData() {
            const tbody = document.getElementById('evenementsTableBody');
            tbody.innerHTML = '';

            if (editEvenementsData && editEvenementsData.length > 0) {
                editEvenementsData.forEach((evenement, index) => {
                    addEditEvenementRow(evenement, index);
                });
            }

            updateFeedback();
        }

        // ===== AJOUTER LIGNE ÉDITION (VERSION FINALE AVEC TOUTES LES VARIABLES) =====
        function addEditEvenementRow(evenement, index) {
            const tbody = document.getElementById('evenementsTableBody');
            const rowId = `evenement-${++rowCounter}`;

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'evenement-row fade-in';

            // Formatage des dates pour input datetime-local
            let dateDebutValue = '';
            let dateFinValue = '';

            if (evenement.date_debut) {
                try {
                    const date = new Date(evenement.date_debut);
                    if (!isNaN(date.getTime())) {
                        const year = date.getFullYear();
                        const month = String(date.getMonth() + 1).padStart(2, '0');
                        const day = String(date.getDate()).padStart(2, '0');
                        const hours = String(date.getHours()).padStart(2, '0');
                        const minutes = String(date.getMinutes()).padStart(2, '0');
                        dateDebutValue = `${year}-${month}-${day}T${hours}:${minutes}`;
                    }
                } catch (e) {
                    console.error('Erreur formatage date début:', e);
                }
            }

            if (evenement.date_fin) {
                try {
                    const date = new Date(evenement.date_fin);
                    if (!isNaN(date.getTime())) {
                        const year = date.getFullYear();
                        const month = String(date.getMonth() + 1).padStart(2, '0');
                        const day = String(date.getDate()).padStart(2, '0');
                        const hours = String(date.getHours()).padStart(2, '0');
                        const minutes = String(date.getMinutes()).padStart(2, '0');
                        dateFinValue = `${year}-${month}-${day}T${hours}:${minutes}`;
                    }
                } catch (e) {
                    console.error('Erreur formatage date fin:', e);
                }
            }

            // Récupérer les libellés
            const typeLibelle = typesEvenement[evenement.type_evenement] || evenement.type_evenement || 'Non défini';
            const concerneLibelle = concernes[evenement.concerne_qui] || 'Tous';
            const lieuValue = evenement.lieu || 'Au sein de l\'établissement';

            // 🔴 DÉFINIR ET RÉCUPÉRER LE NOM DE L'ÉTABLISSEMENT
            let etablissementLibelle = 'Non défini';
            if (evenement.etablissement_id) {
                // Chercher dans les établissements chargés
                const found = etablissements.find(e => e.id == evenement.etablissement_id);
                if (found) {
                    etablissementLibelle = found.nom;
                } else if (evenement.etablissement && evenement.etablissement.nom) {
                    // Si l'établissement est déjà chargé dans la relation
                    etablissementLibelle = evenement.etablissement.nom;
                }
            }

            // Log pour déboguer
            console.log('Établissement ID:', evenement.etablissement_id);
            console.log('Établissement trouvé:', etablissementLibelle);
            console.log('Établissement data:', evenement.etablissement);

            row.innerHTML = `
        <input type="hidden" name="evenements[${index}][id]" value="${evenement.id || ''}">
        <input type="hidden" name="evenements[${index}][titre]" value="${evenement.titre || ''}">
        <input type="hidden" name="evenements[${index}][type_evenement]" value="${evenement.type_evenement || ''}">
        <input type="hidden" name="evenements[${index}][etablissement_id]" value="${evenement.etablissement_id || ''}">
        <input type="hidden" name="evenements[${index}][lieu]" value="${lieuValue}">
        <input type="hidden" name="evenements[${index}][concerne_qui]" value="${evenement.concerne_qui || 'tous'}">
        <input type="hidden" name="evenements[${index}][est_obligatoire]" value="${evenement.est_obligatoire ? '1' : '0'}">
        
        <td class="align-middle table-titre">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${evenement.titre || ''}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6; width: 100%;">
        </td>
        
        <td class="align-middle table-type">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${typeLibelle}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6; width: 100%;">
        </td>
        
        <td class="align-middle table-etablissement">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${etablissementLibelle}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6; width: 100%;">
        </td>
        
        <td class="align-middle table-date">
            <input type="datetime-local" 
                   class="form-control form-control-xs evenement-date-debut" 
                   name="evenements[${index}][date_debut]" 
                   value="${dateDebutValue}"
                   onchange="validateDates('${rowId}'); validateEvenementRow('${rowId}'); updateFeedback()"
                   style="width: 100%;">
        </td>
        
        <td class="align-middle table-date">
            <input type="datetime-local" 
                   class="form-control form-control-xs evenement-date-fin" 
                   name="evenements[${index}][date_fin]" 
                   value="${dateFinValue}"
                   onchange="validateDates('${rowId}'); validateEvenementRow('${rowId}'); updateFeedback()"
                   style="width: 100%;">
        </td>
        
        <td class="align-middle table-lieu">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${lieuValue}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6; width: 100%;">
        </td>
        
        <td class="align-middle table-concerne">
            <input type="text" 
                   class="form-control form-control-xs" 
                   value="${concerneLibelle}"
                   readonly
                   style="background-color: #f8f9fc; border: 1px solid #dee2e6; width: 100%;">
        </td>
        
        <td class="align-middle table-obligatoire text-center">
            <input type="checkbox" 
                   class="form-check-input" 
                   ${evenement.est_obligatoire ? 'checked' : ''}
                   disabled
                   style="margin-left: 0;">
        </td>
        
        <td class="align-middle text-center">
            <div class="action-buttons">
                <button type="button" class="btn-action btn-action-info" onclick="showEvenementInfo('${rowId}')" title="Informations">
                    <i class="feather-info"></i>
                </button>
            </div>
        </td>
    `;

            tbody.appendChild(row);
            validateEvenementRow(rowId);
        }
      
        // ===== AJOUTER LIGNE CRÉATION (CORRIGÉ) =====
        function addNewEvenementRow() {
            if (isEditMode) return null;

            const tbody = document.getElementById('evenementsTableBody');
            const rowId = `evenement-${++rowCounter}`;
            const index = rowCounter;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'evenement-row fade-in';

            row.innerHTML = `
                <td class="align-middle table-titre">
                    <input type="text" 
                           class="form-control form-control-xs evenement-titre" 
                           name="evenements[${index}][titre]" 
                           placeholder="Titre de l'événement"
                           required
                           onchange="validateEvenementRow('${rowId}'); updateFeedback()"
                           style="width: 100%;">
                </td>
                
                <td class="align-middle table-type">
                    <select class="form-select form-select-xs evenement-type" 
                            name="evenements[${index}][type_evenement]" 
                            required
                            onchange="validateEvenementRow('${rowId}'); updateFeedback()"
                            style="width: 100%;">
                        <option value="">Sélectionner</option>
                        ${Object.entries(typesEvenement).map(([value, label]) => 
                            `<option value="${value}">${label}</option>`
                        ).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-etablissement">
                    <select class="form-select form-select-xs evenement-etablissement" 
                            name="evenements[${index}][etablissement_id]" 
                            required
                            onchange="validateEvenementRow('${rowId}'); updateFeedback()"
                            style="width: 100%;">
                        <option value="">Sélectionner</option>
                        ${etablissements.map(e => `<option value="${e.id}">${e.nom}</option>`).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-date">
                    <input type="datetime-local" 
                           class="form-control form-control-xs evenement-date-debut" 
                           name="evenements[${index}][date_debut]" 
                           required
                           onchange="validateDates('${rowId}'); validateEvenementRow('${rowId}'); updateFeedback()"
                           style="width: 100%;">
                </td>
                
                <td class="align-middle table-date">
                    <input type="datetime-local" 
                           class="form-control form-control-xs evenement-date-fin" 
                           name="evenements[${index}][date_fin]" 
                           required
                           onchange="validateDates('${rowId}'); validateEvenementRow('${rowId}'); updateFeedback()"
                           style="width: 100%;">
                </td>
                
                <td class="align-middle table-lieu">
                    <input type="text" 
                           class="form-control form-control-xs evenement-lieu" 
                           name="evenements[${index}][lieu]" 
                           placeholder="Au sein de l'établissement"
                           onchange="updateFeedback()"
                           style="width: 100%;">
                </td>
                
                <td class="align-middle table-concerne">
                    <select class="form-select form-select-xs evenement-concerne" 
                            name="evenements[${index}][concerne_qui]" 
                            onchange="updateFeedback()"
                            style="width: 100%;">
                        ${Object.entries(concernes).map(([value, label]) => 
                            `<option value="${value}" ${value === 'tous' ? 'selected' : ''}>${label}</option>`
                        ).join('')}
                    </select>
                </td>
                
                <td class="align-middle table-obligatoire text-center">
                    <input type="checkbox" 
                           class="form-check-input evenement-obligatoire" 
                           name="evenements[${index}][est_obligatoire]" 
                           value="1"
                           checked
                           style="margin-left: 0;">
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="showEvenementInfo('${rowId}')" title="Informations">
                            <i class="feather-info"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateEvenementRow('${rowId}')" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeEvenementRow('${rowId}')" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);
            validateEvenementRow(rowId);
            updateFeedback();
        }

        // ===== VALIDATION DATES =====
        function validateDates(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return true;

            const dateDebut = row.querySelector('.evenement-date-debut')?.value;
            const dateFin = row.querySelector('.evenement-date-fin')?.value;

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
        function validateEvenementRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            let isValid = true;

            // Titre
            const titreInput = row.querySelector('.evenement-titre');
            if (titreInput && !titreInput.value.trim()) {
                titreInput?.classList.add('invalid-field');
                titreInput?.classList.remove('valid-field');
                isValid = false;
            } else if (titreInput) {
                titreInput?.classList.remove('invalid-field');
                titreInput?.classList.add('valid-field');
            }

            // Type
            const typeSelect = row.querySelector('.evenement-type');
            if (typeSelect && !typeSelect.value) {
                typeSelect?.classList.add('invalid-field');
                typeSelect?.classList.remove('valid-field');
                isValid = false;
            } else if (typeSelect) {
                typeSelect?.classList.remove('invalid-field');
                typeSelect?.classList.add('valid-field');
            }

            // Établissement
            const etablissementSelect = row.querySelector('.evenement-etablissement');
            if (etablissementSelect && !etablissementSelect.value) {
                etablissementSelect?.classList.add('invalid-field');
                etablissementSelect?.classList.remove('valid-field');
                isValid = false;
            } else if (etablissementSelect) {
                etablissementSelect?.classList.remove('invalid-field');
                etablissementSelect?.classList.add('valid-field');
            }

            // Dates
            const dateDebut = row.querySelector('.evenement-date-debut')?.value;
            const dateFin = row.querySelector('.evenement-date-fin')?.value;

            if (!dateDebut || !dateFin) {
                if (row.querySelector('.evenement-date-debut')) {
                    row.querySelector('.evenement-date-debut').classList.add('invalid-field');
                }
                if (row.querySelector('.evenement-date-fin')) {
                    row.querySelector('.evenement-date-fin').classList.add('invalid-field');
                }
                isValid = false;
            } else {
                if (row.querySelector('.evenement-date-debut')) {
                    row.querySelector('.evenement-date-debut').classList.remove('invalid-field');
                    row.querySelector('.evenement-date-debut').classList.add('valid-field');
                }
                if (row.querySelector('.evenement-date-fin')) {
                    row.querySelector('.evenement-date-fin').classList.remove('invalid-field');
                    row.querySelector('.evenement-date-fin').classList.add('valid-field');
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

        // ===== VALIDATION GLOBALE =====
        function validateAllEvenements() {
            const rows = document.querySelectorAll('#evenementsTableBody tr');
            let validCount = 0;
            let totalRows = rows.length;

            rows.forEach(row => {
                if (validateEvenementRow(row.id)) validCount++;
            });

            return {
                validCount,
                totalRows
            };
        }

        // ===== FEEDBACK =====
        function updateFeedback() {
            const validation = validateAllEvenements();

            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;

            if (isCreateMode) {
                const completion = validation.totalRows > 0 ?
                    Math.round((validation.validCount / validation.totalRows) * 100) :
                    0;

                document.getElementById('formCompletion').textContent = completion + '%';

                const statusElement = document.getElementById('formStatus');
                if (statusElement) {
                    if (validation.totalRows === 0) {
                        statusElement.textContent = 'Aucun événement';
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
        function duplicateEvenementRow(rowId) {
            if (isEditMode) return;

            const sourceRow = document.getElementById(rowId);
            if (!sourceRow) return;

            addNewEvenementRow();
            const newRow = document.getElementById(`evenement-${rowCounter}`);

            const fieldsToCopy = [
                '.evenement-titre', '.evenement-type', '.evenement-etablissement', '.evenement-date-debut',
                '.evenement-date-fin', '.evenement-lieu', '.evenement-concerne', '.evenement-obligatoire'
            ];

            fieldsToCopy.forEach(selector => {
                const sourceField = sourceRow.querySelector(selector);
                const targetField = newRow.querySelector(selector);
                if (sourceField && targetField) {
                    if (sourceField.type === 'checkbox') {
                        targetField.checked = sourceField.checked;
                    } else if (sourceField.tagName === 'SELECT' || sourceField.tagName === 'INPUT') {
                        targetField.value = sourceField.value;
                    }
                }
            });

            validateEvenementRow(newRow.id);
            updateFeedback();
        }

        function removeEvenementRow(rowId) {
            if (isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Vous ne pouvez pas supprimer d\'événements en mode édition.',
                    confirmButtonText: 'Compris'
                });
                return;
            }

            Swal.fire({
                title: 'Confirmer la suppression',
                html: '<p>Êtes-vous sûr de vouloir supprimer cet événement ?</p>',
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

        // ===== FONCTION SHOW INFOS CORRIGÉE =====
        function showEvenementInfo(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;

            // Récupérer toutes les cellules
            const cells = row.querySelectorAll('td');

            if (cells.length < 8) {
                console.error('Pas assez de cellules');
                return;
            }

            // Mode édition ou création ?
            const isEditRow = row.querySelector('input[type="hidden"][name*="[id]"]') !== null;

            let titre, type, etablissement, dateDebut, dateFin, lieu, concerne, obligatoire;

            if (isEditRow) {
                // ===== MODE ÉDITION =====

                // Titre (cellule 1)
                const titreInput = cells[0].querySelector('input');
                titre = titreInput?.value || 'Non défini';

                // Type (cellule 2) - input readonly
                const typeInput = cells[1].querySelector('input');
                type = typeInput?.value || 'Non défini';

                // Établissement (cellule 3) - select désactivé
                const etablissementSelect = cells[2].querySelector('select');
                if (etablissementSelect) {
                    const selectedOption = etablissementSelect.options[etablissementSelect.selectedIndex];
                    // Vérifier que l'option sélectionnée n'est pas l'option vide
                    if (selectedOption && selectedOption.value !== '') {
                        etablissement = selectedOption.text;
                    } else {
                        // Chercher l'option qui a l'attribut selected
                        for (let i = 0; i < etablissementSelect.options.length; i++) {
                            if (etablissementSelect.options[i].selected) {
                                etablissement = etablissementSelect.options[i].text;
                                break;
                            }
                        }
                        if (!etablissement || etablissement === 'Sélectionner') {
                            etablissement = 'Non défini';
                        }
                    }
                } else {
                    etablissement = 'Non défini';
                }

                // Date début (cellule 4)
                const dateDebutInput = cells[3].querySelector('input');
                if (dateDebutInput?.value) {
                    try {
                        const date = new Date(dateDebutInput.value);
                        dateDebut = date.toLocaleDateString('fr-FR', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    } catch (e) {
                        dateDebut = 'Non définie';
                    }
                } else {
                    dateDebut = 'Non définie';
                }

                // Date fin (cellule 5)
                const dateFinInput = cells[4].querySelector('input');
                if (dateFinInput?.value) {
                    try {
                        const date = new Date(dateFinInput.value);
                        dateFin = date.toLocaleDateString('fr-FR', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    } catch (e) {
                        dateFin = 'Non définie';
                    }
                } else {
                    dateFin = 'Non définie';
                }

                // Lieu (cellule 6)
                const lieuInput = cells[5].querySelector('input');
                lieu = lieuInput?.value || 'Au sein de l\'établissement';

                // Concerne (cellule 7)
                const concerneInput = cells[6].querySelector('input');
                concerne = concerneInput?.value || 'Tous';

                // Obligatoire (cellule 8)
                const obligatoireCheckbox = cells[7].querySelector('input[type="checkbox"]');
                obligatoire = obligatoireCheckbox?.checked ? 'Oui' : 'Non';

            } else {
                // ===== MODE CRÉATION =====

                // Titre
                const titreInput = cells[0].querySelector('.evenement-titre');
                titre = titreInput?.value || 'Non défini';

                // Type
                const typeSelect = cells[1].querySelector('.evenement-type');
                if (typeSelect) {
                    const selectedOption = typeSelect.options[typeSelect.selectedIndex];
                    type = selectedOption?.text || 'Non défini';
                } else {
                    type = 'Non défini';
                }

                // Établissement
                const etablissementSelect = cells[2].querySelector('.evenement-etablissement');
                if (etablissementSelect) {
                    const selectedOption = etablissementSelect.options[etablissementSelect.selectedIndex];
                    etablissement = selectedOption?.text || 'Non défini';
                } else {
                    etablissement = 'Non défini';
                }

                // Date début
                const dateDebutInput = cells[3].querySelector('.evenement-date-debut');
                if (dateDebutInput?.value) {
                    try {
                        const date = new Date(dateDebutInput.value);
                        dateDebut = date.toLocaleDateString('fr-FR', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    } catch (e) {
                        dateDebut = 'Non définie';
                    }
                } else {
                    dateDebut = 'Non définie';
                }

                // Date fin
                const dateFinInput = cells[4].querySelector('.evenement-date-fin');
                if (dateFinInput?.value) {
                    try {
                        const date = new Date(dateFinInput.value);
                        dateFin = date.toLocaleDateString('fr-FR', {
                            day: '2-digit',
                            month: '2-digit',
                            year: 'numeric',
                            hour: '2-digit',
                            minute: '2-digit'
                        });
                    } catch (e) {
                        dateFin = 'Non définie';
                    }
                } else {
                    dateFin = 'Non définie';
                }

                // Lieu
                const lieuInput = cells[5].querySelector('.evenement-lieu');
                lieu = lieuInput?.value || 'Au sein de l\'établissement';

                // Concerne
                const concerneSelect = cells[6].querySelector('.evenement-concerne');
                if (concerneSelect) {
                    const selectedOption = concerneSelect.options[concerneSelect.selectedIndex];
                    concerne = selectedOption?.text || 'Tous';
                } else {
                    concerne = 'Tous';
                }

                // Obligatoire
                const obligatoireCheckbox = cells[7].querySelector('.evenement-obligatoire');
                obligatoire = obligatoireCheckbox?.checked ? 'Oui' : 'Non';
            }

            Swal.fire({
                title: 'Informations',
                html: `
            <div class="text-start">
                <p><strong>Titre:</strong> ${titre}</p>
                <p><strong>Type:</strong> ${type}</p>
                <p><strong>Établissement:</strong> ${etablissement}</p>
                <p><strong>Date début:</strong> ${dateDebut}</p>
                <p><strong>Date fin:</strong> ${dateFin}</p>
                <p><strong>Lieu:</strong> ${lieu}</p>
                <p><strong>Concerne:</strong> ${concerne}</p>
                <p><strong>Obligatoire:</strong> ${obligatoire}</p>
            </div>
        `,
                icon: 'info',
                confirmButtonText: 'Fermer',
                width: 600
            });
        }
        // ===== RÉINITIALISATION =====
        function resetEvenementsForm() {
            if (isEditMode) return;

            Swal.fire({
                title: 'Réinitialiser',
                text: 'Voulez-vous vraiment supprimer tous les événements ajoutés ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const tbody = document.getElementById('evenementsTableBody');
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
            resetEvenementsForm();
        }

        // ===== SOUMISSION =====
        function submitEvenementsForm() {
            const validation = validateAllEvenements();

            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun événement',
                    text: 'Veuillez ajouter au moins un événement.',
                    confirmButtonText: 'Ajouter'
                }).then((result) => {
                    if (result.isConfirmed && isCreateMode) {
                        addNewEvenementRow();
                    }
                });
                return;
            }

            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Événements incomplets',
                    text: 'Veuillez remplir les champs obligatoires pour chaque événement.',
                    confirmButtonText: 'Compris'
                });
                return;
            }

            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Événements incomplets',
                    text: `${validation.validCount}/${validation.totalRows} événements sont valides. Voulez-vous continuer quand même ?`,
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
            const form = document.getElementById('multipleEvenementsForm');
            const formData = new FormData(form);

            if (isCreateMode) {
                // Supprimer les anciennes données
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('evenements[')) keysToDelete.push(pair[0]);
                }
                keysToDelete.forEach(key => formData.delete(key));

                // Ajouter les données du tableau
                const rows = document.querySelectorAll('#evenementsTableBody tr');
                rows.forEach((row, index) => {
                    // Titre
                    const titre = row.querySelector('.evenement-titre')?.value;
                    if (titre) formData.append(`evenements[${index}][titre]`, titre);

                    // Type
                    const type = row.querySelector('.evenement-type')?.value;
                    if (type) formData.append(`evenements[${index}][type_evenement]`, type);

                    // Établissement
                    const etablissementId = row.querySelector('.evenement-etablissement')?.value;
                    if (etablissementId) formData.append(`evenements[${index}][etablissement_id]`, etablissementId);

                    // Dates
                    const dateDebut = row.querySelector('.evenement-date-debut')?.value;
                    if (dateDebut) formData.append(`evenements[${index}][date_debut]`, dateDebut);

                    const dateFin = row.querySelector('.evenement-date-fin')?.value;
                    if (dateFin) formData.append(`evenements[${index}][date_fin]`, dateFin);

                    // Lieu
                    const lieu = row.querySelector('.evenement-lieu')?.value;
                    if (lieu) formData.append(`evenements[${index}][lieu]`, lieu);

                    // Concerne
                    const concerne = row.querySelector('.evenement-concerne')?.value;
                    if (concerne) formData.append(`evenements[${index}][concerne_qui]`, concerne);

                    // Obligatoire
                    const obligatoire = row.querySelector('.evenement-obligatoire')?.checked ? '1' : '0';
                    formData.append(`evenements[${index}][est_obligatoire]`, obligatoire);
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
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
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
                            window.location.href = data.redirect_url ||
                                '{{ route('admin.evenements.index') }}';
                        });
                    } else {
                        let errorMessage = data.message || 'Une erreur est survenue';
                        if (data.errors) {
                            errorMessage = '<ul>' + Object.values(data.errors).flat().map(e => `<li>${e}</li>`).join(
                                '') + '</ul>';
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
