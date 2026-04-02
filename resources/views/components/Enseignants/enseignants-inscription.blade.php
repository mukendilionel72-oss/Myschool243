@extends('base')

@section('title')
    {{ isset($isMassEdit) && $isMassEdit ? 'Modification de l\'enseignant' : 'Création Multiple d\'Enseignants' }}
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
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

        .modal-sm-fields textarea {
            min-height: 60px !important;
            resize: vertical;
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

        .dropdown-divider {
            border-top: 1px solid #e5e7eb;
            margin: 0.25rem 0;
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

        .bg-soft-secondary {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .text-secondary {
            color: #6b7280 !important;
        }

        .bg-soft-success {
            background-color: rgba(16, 185, 129, 0.1);
        }

        .text-success {
            color: #10b981 !important;
        }

        .bg-soft-info {
            background-color: rgba(59, 130, 246, 0.1);
        }

        .text-info {
            color: #3b82f6 !important;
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

        .table input[type="date"].form-control-xs {
            font-size: 0.65rem !important;
            padding: 0.15rem 0.25rem !important;
        }

        .table input[type="number"].form-control-xs {
            text-align: center;
            font-size: 0.7rem !important;
            padding: 0.15rem 0.2rem !important;
        }

        .table-teacher-image {
            width: 70px;
            min-width: 70px;
        }

        .table-teacher-nom {
            width: 180px;
            min-width: 180px;
        }

        .table-teacher-date {
            width: 100px;
            min-width: 100px;
        }

        .table-teacher-sex {
            width: 60px;
            min-width: 60px;
        }

        .table-teacher-telephone {
            width: 100px;
            min-width: 100px;
        }

        .table-teacher-email {
            width: 130px;
            min-width: 130px;
        }

        .table-teacher-diplome {
            width: 100px;
            min-width: 100px;
        }

        .table-teacher-specialite {
            width: 130px;
            min-width: 130px;
        }

        .table-teacher-contrat {
            width: 100px;
            min-width: 100px;
        }

        .table-teacher-devise {
            width: 80px;
            min-width: 80px;
        }

        .table-teacher-salaire {
            width: 100px;
            min-width: 100px;
        }

        .table-teacher-actions {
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

        .teacher-edit-badge {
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
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title pt-2">
                        <h5 class="m-b-10 pb-2 d-flex align-items-center">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modification de l'enseignant
                                @if (isset($matricule))
                                    <span class="teacher-edit-badge">Matricule: {{ $matricule }}</span>
                                @endif
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION (1)
                                </span>
                            @else
                                Création Multiple d'Enseignants
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-user-plus me-1"></i> MODE CRÉATION
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modifier les informations de l'enseignant
                            @else
                                Créer un ou plusieurs enseignants
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.enseignants.index') }}">Enseignants</a></li>
                        @if (isset($isMassEdit) && $isMassEdit)
                            <li class="breadcrumb-item active">Modification</li>
                        @else
                            <li class="breadcrumb-item active">Création multiple</li>
                        @endif
                    </ul>
                </div>
            </div>

            <div class="main-content">
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        <i class="feather-edit me-2"></i>Formulaire de modification
                                    @else
                                        <i class="feather-user-plus me-2"></i>Formulaire de création multiple
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <a href="{{ route('admin.enseignants.index') }}"
                                            class="avatar-text avatar-xs bg-warning">
                                            <i class="feather-arrow-left"></i>
                                        </a>
                                        @if (!isset($isMassEdit))
                                            <a href="{{ route('admin.enseignants.create') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-user-plus"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4">
                                        <i class="feather-check-circle me-2"></i>
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show mb-4">
                                        <i class="feather-alert-triangle me-2"></i>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if (isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <i class="feather-info fs-4 text-info me-3"></i>
                                            <div>
                                                <p class="mb-0">
                                                    <strong>{{ $nom_complet ?? ($enseignant->nom_complet ?? '') }}</strong>
                                                    @if (isset($matricule))
                                                        ({{ $matricule }})
                                                    @endif
                                                </p>
                                                <p class="mb-0 text-warning small">Établissement et année non modifiables.</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <ul class="nav nav-tabs" id="teacherTabs">
                                    <li class="nav-item">
                                        <button class="nav-link {{ !isset($isMassEdit) ? 'active' : '' }}"
                                            id="general-tab" data-bs-toggle="tab" data-bs-target="#general">
                                            <i class="feather-settings me-2"></i>Général
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link {{ isset($isMassEdit) ? 'active' : '' }}"
                                            id="teachers-tab" data-bs-toggle="tab" data-bs-target="#teachers">
                                            <i class="feather-{{ isset($isMassEdit) ? 'user' : 'users' }} me-2"></i>
                                            Enseignant{{ isset($isMassEdit) ? '' : 's' }}
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade {{ !isset($isMassEdit) ? 'show active' : '' }}" id="general">
                                        <form id="generalForm">
                                            @csrf
                                            <div class="info-card mb-4">
                                                <h6><i class="feather-info me-2"></i>Informations</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label required-field">Établissement</label>
                                                        <select name="etablissement_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            <option value="">--</option>
                                                            @foreach ($etablissements as $etab)
                                                                @php
                                                                    $selectedValue = old('etablissement_id', $selected_etablissement_id ?? 
                                                                        ($enseignant->etablissement_id ?? auth()->user()->personne->etablissement_id ?? ''));
                                                                @endphp
                                                                <option value="{{ $etab->id }}" {{ $selectedValue == $etab->id ? 'selected' : '' }}>
                                                                    {{ $etab->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if (isset($isMassEdit))
                                                            <input type="hidden" name="etablissement_id"
                                                                value="{{ $selected_etablissement_id ?? ($enseignant->etablissement_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label required-field">Année Scolaire</label>
                                                        <select name="annee_scolaire_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            @foreach ($academicYears as $year)
                                                                @php
                                                                    $selectedYear = old(
                                                                        'annee_scolaire_id',
                                                                        $selected_annee_scolaire_id ??
                                                                            ($enseignant->annee_scolaire_id ?? 
                                                                             ($currentAcademicYear->id ?? ''))
                                                                    );
                                                                @endphp
                                                                <option value="{{ $year->id }}"
                                                                    {{ $selectedYear == $year->id ? 'selected' : '' }}>
                                                                    {{ $year->annee_scolaire ?? $year->annee }}
                                                                    @if ($year->statut == 'en_cours')(En cours)@endif
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if (isset($isMassEdit))
                                                            <input type="hidden" name="annee_scolaire_id"
                                                                value="{{ $selected_annee_scolaire_id ?? ($enseignant->annee_scolaire_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary" onclick="goToTeachersTab()">
                                                <i class="feather-arrow-right me-2"></i> SUIVANT
                                            </button>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade {{ isset($isMassEdit) ? 'show active' : '' }}" id="teachers">
                                        <form id="multipleTeacherForm" method="POST"
                                            action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.enseignants.update.multiple') : route('admin.enseignants.store.multiple') }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                @method('PUT')
                                                @if (isset($enseignant) && $enseignant)
                                                    <input type="hidden" name="enseignants[0][id]" value="{{ $enseignant->id }}">
                                                @endif
                                            @endif

                                            <input type="hidden" name="etablissement_id" id="etablissement_id_input">
                                            <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input">

                                            <div class="alert alert-light border py-2 mb-3">
                                                <div class="row text-center g-0">
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Enseignants</small>
                                                        <span class="fw-bold d-block text-primary" id="feedback-total">0</span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Valides</small>
                                                        <span class="fw-bold d-block text-success" id="feedback-valides">0</span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Photos</small>
                                                        <span class="fw-bold d-block text-info" id="feedback-photos">0</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0">
                                                        <i class="feather-{{ isset($isMassEdit) ? 'user' : 'users' }} me-2"></i>
                                                        Liste des enseignant{{ isset($isMassEdit) ? '' : 's' }}
                                                    </h6>
                                                </div>
                                                @if (!isset($isMassEdit))
                                                    <button type="button" class="btn btn-success btn-sm" onclick="addNewTeacherRow()">
                                                        <i class="feather-plus me-2"></i> Ajouter
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="table-scroll-container">
                                                <table class="table table-bordered mb-0" id="teachersTable">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center table-teacher-image">Photo</th>
                                                            <th class="table-teacher-nom">Nom complet *</th>
                                                            <th class="table-teacher-date">Naiss *</th>
                                                            <th class="table-teacher-sex">Sexe *</th>
                                                            <th class="table-teacher-telephone">Tél *</th>
                                                            <th class="table-teacher-email">Email</th>
                                                            <th class="table-teacher-specialite">Spécialité</th>
                                                            <th class="table-teacher-contrat">Contrat *</th>
                                                            <th class="table-teacher-devise">Devise *</th>
                                                            <th class="table-teacher-salaire">Salaire *</th>
                                                            <th class="text-center table-teacher-actions">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="teachersTableBody">
                                                    </tbody>
                                                </table>

                                                @if (!isset($isMassEdit))
                                                    <div id="emptyTableMessage" class="empty-table-message">
                                                        <i class="feather-users"></i>
                                                        <h6>Aucun enseignant</h6>
                                                    </div>
                                                @endif
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-between align-items-center mt-4">
                                            <button type="button" class="btn btn-secondary" onclick="goToGeneralTab()">
                                                <i class="feather-arrow-left me-2"></i>Retour
                                            </button>
                                            <button type="button"
                                                class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}"
                                                onclick="submitTeacherForm()">
                                                <i class="feather-save me-2"></i>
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

    <div class="modal fade" id="extraInfoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title">
                        <i class="feather-info me-2"></i>Informations
                        <small id="extraInfoTeacherName" class="ms-2 text-muted"></small>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="currentTeacherRowId">
                    
                    <div class="modal-required-note mb-3">
                        <i class="feather-alert-triangle"></i>
                        <strong>Champs obligatoires :</strong> Adresse, Contact urgence (Nom), Diplôme
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <label class="form-label required-field-modal">Adresse</label>
                            <input type="text" class="form-control" id="adresseInput" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label required-field-modal">Contact urgence - Nom</label>
                            <input type="text" class="form-control" id="urgenceNomInput" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Contact urgence - Tél</label>
                            <input type="tel" class="form-control" id="urgenceTelInput">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Lieu naissance</label>
                            <input type="text" class="form-control" id="lieuNaissanceInput">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Nationalité</label>
                            <input type="text" class="form-control" id="nationaliteInput" value="Congolaise">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Date embauche</label>
                            <input type="date" class="form-control" id="dateEmbaucheInput">
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label required-field-modal">Diplôme</label>
                            <input type="text" class="form-control" id="diplomeInput" required>
                        </div>
                        <div class="col-md-6 mb-2">
                            <label class="form-label">Mode paiement</label>
                            <select class="form-select" id="modePaiementSelect">
                                <option value="">--</option>
                                <option value="banque">Banque/Virement</option>
                                <option value="mobile_money">Mobile Money</option>
                                <option value="cash">Espèces/Cash</option>
                            </select>
                        </div>
                        <div class="col-12 mb-2">
                            <label class="form-label">Observations</label>
                            <textarea class="form-control" id="observationsTextarea" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-primary" onclick="saveExtraInfo()">Enregistrer</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="imageUploadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title">Photo de l'enseignant</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <button type="button" class="btn btn-outline-primary w-100 py-3 mb-3"
                        onclick="document.getElementById('imageFileInput').click()">
                        <i class="feather-camera me-2"></i>Sélectionner
                    </button>
                    <input type="file" id="imageFileInput" accept="image/*" style="display: none;"
                        onchange="handleImageSelection(this.files)">
                    <div class="alert alert-info mb-3">
                        <small><i class="feather-info me-1"></i> JPG, PNG, GIF (max 2MB)</small>
                    </div>
                    <div class="border rounded p-3" id="selectedImageContainer" style="display: none;">
                        <img id="selectedImagePreview" src="" class="image-thumbnail d-block mx-auto mb-2"
                            style="width: 150px; height: 150px;">
                        <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeSelectedImage()">
                            <i class="feather-trash-2 me-1"></i> Supprimer
                        </button>
                    </div>
                    <div id="noImageMessage" class="text-center py-4">
                        <i class="feather-user fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Aucune photo</p>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="saveImageToRow()">Valider</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="imagePreviewModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-0">
                    <img id="previewedImage" src="" class="img-fluid rounded"
                        style="max-height: 70vh; object-fit: contain;">
                </div>
                <div class="modal-footer justify-content-center py-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Fermer</button>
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
        let allTeachersExtraData = {};
        let allTeachersFiles = {};
        let currentTeacherRowId = null;
        let currentRowForImage = null;
        let currentImageFile = null;
        let currentImagePreview = null;

        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        const typesContrat = ['CDI', 'CDD', 'vacataire'];

        @if (isset($isMassEdit) && $isMassEdit && isset($firstEnseignant))
            const editData = {
                id: '{{ $firstEnseignant->id ?? '' }}',
                nom_complet: '{{ addslashes($firstEnseignant->nom_complet ?? '') }}',
                sexe: '{{ $firstEnseignant->sexe ?? '' }}',
                date_naissance: '{{ $firstEnseignant->date_naissance ?? '' }}',
                telephone: '{{ $firstEnseignant->telephone ?? '' }}',
                email: '{{ $firstEnseignant->email ?? '' }}',
                adresse: '{{ addslashes($firstEnseignant->adresse ?? '') }}',
                contact_urgence_nom: '{{ addslashes($firstEnseignant->contact_urgence_nom ?? '') }}',
                contact_urgence_tel: '{{ $firstEnseignant->contact_urgence_tel ?? '' }}',
                diplome: '{{ addslashes($firstEnseignant->diplome ?? '') }}',
                specialite: '{{ addslashes($firstEnseignant->specialite ?? '') }}',
                date_embauche: '{{ $firstEnseignant->date_embauche ?? '' }}',
                type_contrat: '{{ $firstEnseignant->type_contrat ?? '' }}',
                salaire_base: '{{ $firstEnseignant->salaire_base ?? '' }}',
                mode_paiement: '{{ $firstEnseignant->mode_paiement ?? '' }}',
                lieu_naissance: '{{ addslashes($firstEnseignant->lieu_naissance ?? '') }}',
                nationalite: '{{ addslashes($firstEnseignant->nationalite ?? '') }}',
                observations: '{{ addslashes($firstEnseignant->observations ?? '') }}',
                devise_id: '{{ $firstEnseignant->devise_id ?? '' }}',
                photo_url: '{{ isset($firstEnseignant->photo_url) ? Storage::url($firstEnseignant->photo_url) : '' }}',
                matricule: '{{ $firstEnseignant->matricule ?? '' }}'
            };
        @endif

        document.addEventListener('DOMContentLoaded', function() {
            if (isEditMode) {
                loadEditData();
            } else {
                const tbody = document.getElementById('teachersTableBody');
                tbody.innerHTML = '';
                document.getElementById('emptyTableMessage').style.display = 'block';
                updateFeedback();
            }
            updateGeneralRecap();
        });

        function loadEditData() {
            if (typeof editData !== 'undefined') {
                if (editData.etablissement_id) {
                    const etablissementSelect = document.querySelector('[name="etablissement_id"]');
                    if (etablissementSelect) etablissementSelect.value = editData.etablissement_id;
                }
                if (editData.annee_scolaire_id) {
                    const anneeSelect = document.querySelector('[name="annee_scolaire_id"]');
                    if (anneeSelect) anneeSelect.value = editData.annee_scolaire_id;
                }
                updateGeneralRecap();
                document.getElementById('teachersTableBody').innerHTML = '';
                addEditTeacherRow();
            }
        }

        function addEditTeacherRow() {
            const rowId = `teacher-${++rowCounter}`;
            const tbody = document.getElementById('teachersTableBody');
            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'teacher-row fade-in single-row-mode';

            let birthDate = '';
            if (editData.date_naissance) {
                if (/^\d{4}-\d{2}-\d{2}$/.test(editData.date_naissance)) {
                    birthDate = editData.date_naissance;
                } else if (editData.date_naissance.includes('/')) {
                    const parts = editData.date_naissance.split('/');
                    if (parts.length === 3) {
                        if (parts[0].length === 4) {
                            birthDate = `${parts[0]}-${parts[1]}-${parts[2]}`;
                        } else {
                            birthDate = `${parts[2]}-${parts[1]}-${parts[0]}`;
                        }
                    }
                }
            }

            let hireDate = '';
            if (editData.date_embauche && editData.date_embauche.includes('-')) {
                hireDate = editData.date_embauche;
            }

            const hasPhoto = editData.photo_url && editData.photo_url.trim() !== '';

            let contratOptions = '<option value="">--</option>';
            typesContrat.forEach(type => {
                const selected = (editData.type_contrat === type) ? 'selected' : '';
                contratOptions += `<option value="${type}" ${selected}>${type}</option>`;
            });

            let deviseHtml = '<option value="">--</option>';
            @foreach ($devises ?? [] as $devise)
                deviseHtml += `<option value="{{ $devise->id }}" ${editData.devise_id == '{{ $devise->id }}' ? 'selected' : ''}>{{ $devise->code }}</option>`;
            @endforeach

            row.innerHTML = `
                <input type="hidden" name="enseignants[0][id]" value="${editData.id || ''}">
                <td class="text-center">
                    <div class="d-flex flex-column align-items-center">
                        <div class="image-upload-btn mb-1" onclick="openImageUpload('${rowId}', 0)" 
                             style="cursor: pointer; width: 50px; height: 50px; border: 2px dashed #dee2e6; border-radius: 5px; display: ${hasPhoto ? 'none' : 'flex'}; align-items: center; justify-content: center;">
                            <i class="feather-camera text-muted"></i>
                        </div>
                        <div class="image-preview-wrapper" style="display: ${hasPhoto ? 'block' : 'none'};" id="imagePreviewWrapper-${rowId}">
                            <div class="image-preview-cell" id="imagePreview-${rowId}">
                                <img src="${editData.photo_url || ''}" alt="Photo" 
                                     onclick="showImagePreview('${rowId}')" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;">
                            </div>
                            <button type="button" class="change-images-btn" onclick="openImageUpload('${rowId}', 0)" title="Changer">
                                <i class="feather-edit-2"></i>
                            </button>
                        </div>
                        <input type="file" id="photoTeacherInput-${rowId}" accept="image/*" style="display: none;"
                               onchange="handleImageFileSelection(this, '${rowId}', 0)">
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-xs teacher-nom-input" name="enseignants[0][nom_complet]" value="${editData.nom_complet || ''}" required></td>
                <td><input type="date" class="form-control form-control-xs teacher-date-input" name="enseignants[0][date_naissance]" value="${birthDate}" required></td>
                <td><select class="form-select form-select-xs teacher-sexe-select" name="enseignants[0][sexe]" required>
                    <option value="">--</option>
                    <option value="M" ${editData.sexe == 'M' ? 'selected' : ''}>M</option>
                    <option value="F" ${editData.sexe == 'F' ? 'selected' : ''}>F</option>
                </select></td>
                <td><input type="tel" class="form-control form-control-xs teacher-telephone-input" name="enseignants[0][telephone]" value="${editData.telephone || ''}" required></td>
                <td><input type="email" class="form-control form-control-xs teacher-email-input" name="enseignants[0][email]" value="${editData.email || ''}"></td>
                <td><input type="text" class="form-control form-control-xs teacher-specialite-input" name="enseignants[0][specialite]" value="${editData.specialite || ''}"></td>
                <td><select class="form-select form-select-xs teacher-contrat-select" name="enseignants[0][type_contrat]" required>${contratOptions}</select></td>
                <td><select class="form-select form-select-xs teacher-devise-select" name="enseignants[0][devise_id]" required>${deviseHtml}</select></td>
                <td><input type="number" class="form-control form-control-xs teacher-salaire-input" name="enseignants[0][salaire_base]" value="${editData.salaire_base || ''}" required step="0.01"></td>
                <td class="text-center">
                    <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')">
                        <i class="feather-info"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(row);

            allTeachersFiles[rowId] = null;
            allTeachersExtraData[rowId] = {
                adresse: editData.adresse || '',
                contact_urgence_nom: editData.contact_urgence_nom || '',
                contact_urgence_tel: editData.contact_urgence_tel || '',
                lieu_naissance: editData.lieu_naissance || '',
                nationalite: editData.nationalite || 'Congolaise',
                date_embauche: hireDate,
                diplome: editData.diplome || '',
                mode_paiement: editData.mode_paiement || '',
                observations: editData.observations || ''
            };

            validateTeacherRow(rowId);
            updateFeedback();
        }

        function addNewTeacherRow() {
            if (isEditMode) return null;

            const rowId = `teacher-${++rowCounter}`;
            const tbody = document.getElementById('teachersTableBody');
            document.getElementById('emptyTableMessage').style.display = 'none';

            const today = new Date();
            const defaultBirthDate = new Date(today.getFullYear() - 30, today.getMonth(), today.getDate()).toISOString().split('T')[0];
            const defaultHireDate = today.toISOString().split('T')[0];

            let contratOptions = '<option value="">--</option>';
            typesContrat.forEach(type => contratOptions += `<option value="${type}">${type}</option>`);

            let deviseOptions = '<option value="">--</option>';
            @foreach ($devises ?? [] as $devise)
                deviseOptions += `<option value="{{ $devise->id }}">{{ $devise->code }}</option>`;
            @endforeach

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'teacher-row fade-in';
            row.innerHTML = `
                <td class="text-center">
                    <div class="d-flex flex-column align-items-center">
                        <div class="image-upload-btn mb-1" onclick="openImageUpload('${rowId}', ${rowCounter})" 
                             style="cursor: pointer; width: 50px; height: 50px; border: 2px dashed #dee2e6; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                            <i class="feather-camera text-muted"></i>
                        </div>
                        <div class="image-preview-wrapper" style="display: none;" id="imagePreviewWrapper-${rowId}">
                            <div class="image-preview-cell" id="imagePreview-${rowId}">
                                <img src="" alt="Preview" onclick="showImagePreview('${rowId}')" 
                                     style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px; cursor: pointer;">
                            </div>
                            <button type="button" class="change-images-btn" onclick="openImageUpload('${rowId}', ${rowCounter})">
                                <i class="feather-edit-2"></i>
                            </button>
                        </div>
                        <input type="file" id="photoTeacherInput-${rowId}" accept="image/*" style="display: none;"
                               onchange="handleImageFileSelection(this, '${rowId}', ${rowCounter})">
                    </div>
                </td>
                <td><input type="text" class="form-control form-control-xs teacher-nom-input" name="enseignants[${rowCounter}][nom_complet]" placeholder="Nom" required></td>
                <td><input type="date" class="form-control form-control-xs teacher-date-input" name="enseignants[${rowCounter}][date_naissance]" value="${defaultBirthDate}" required></td>
                <td><select class="form-select form-select-xs teacher-sexe-select" name="enseignants[${rowCounter}][sexe]" required>
                    <option value="">--</option>
                    <option value="M">M</option>
                    <option value="F">F</option>
                </select></td>
                <td><input type="tel" class="form-control form-control-xs teacher-telephone-input" name="enseignants[${rowCounter}][telephone]" placeholder="Tél" required></td>
                <td><input type="email" class="form-control form-control-xs teacher-email-input" name="enseignants[${rowCounter}][email]" placeholder="Email"></td>
                <td><input type="text" class="form-control form-control-xs teacher-specialite-input" name="enseignants[${rowCounter}][specialite]" placeholder="Spécialité"></td>
                <td><select class="form-select form-select-xs teacher-contrat-select" name="enseignants[${rowCounter}][type_contrat]" required>${contratOptions}</select></td>
                <td><select class="form-select form-select-xs teacher-devise-select" name="enseignants[${rowCounter}][devise_id]" required>${deviseOptions}</select></td>
                <td><input type="number" class="form-control form-control-xs teacher-salaire-input" name="enseignants[${rowCounter}][salaire_base]" placeholder="Salaire" required step="0.01"></td>
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')"><i class="feather-info"></i></button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateTeacherRow('${rowId}')"><i class="feather-copy"></i></button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeTeacherRow('${rowId}')"><i class="feather-trash-2"></i></button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            allTeachersExtraData[rowId] = {
                adresse: '', contact_urgence_nom: '', contact_urgence_tel: '',
                lieu_naissance: '', nationalite: 'Congolaise', date_embauche: defaultHireDate,
                diplome: '', mode_paiement: '', observations: ''
            };
            allTeachersFiles[rowId] = null;

            validateTeacherRow(rowId);
            updateFeedback();
        }

        function validateTeacherRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            const fields = [
                '.teacher-nom-input', '.teacher-date-input', '.teacher-sexe-select',
                '.teacher-telephone-input', '.teacher-contrat-select', '.teacher-devise-select',
                '.teacher-salaire-input'
            ];
            let isValid = true;

            fields.forEach(selector => {
                const input = row.querySelector(selector);
                if (input) {
                    const value = input.value?.trim();
                    if (!value) {
                        input.classList.add('invalid-field');
                        input.classList.remove('valid-field');
                        isValid = false;
                    } else {
                        input.classList.remove('invalid-field');
                        input.classList.add('valid-field');
                    }
                }
            });

            row.classList.toggle('valid-row', isValid);
            row.classList.toggle('invalid-row', !isValid);
            return isValid;
        }

        function validateAllTeachers() {
            const rows = document.querySelectorAll('#teachersTableBody tr');
            let validCount = 0, totalRows = rows.length, photoCount = 0;
            rows.forEach(row => {
                if (validateTeacherRow(row.id)) validCount++;
                if (allTeachersFiles[row.id]) photoCount++;
            });
            return { validCount, totalRows, photoCount };
        }

        function updateFeedback() {
            const v = validateAllTeachers();
            document.getElementById('feedback-total').textContent = v.totalRows;
            document.getElementById('feedback-valides').textContent = v.validCount;
            document.getElementById('feedback-photos').textContent = v.photoCount;
        }

        function updateGeneralRecap() {
            document.getElementById('etablissement_id_input').value = document.querySelector('[name="etablissement_id"]')?.value || '';
            document.getElementById('annee_scolaire_id_input').value = document.querySelector('[name="annee_scolaire_id"]')?.value || '';
        }

        function validateGeneralInfo() {
            const etab = document.querySelector('[name="etablissement_id"]');
            const annee = document.querySelector('[name="annee_scolaire_id"]');
            return etab?.value && annee?.value;
        }

        function goToGeneralTab() {
            if (!validateGeneralInfo()) {
                Swal.fire({ icon: 'warning', title: 'Information', text: 'Sélectionnez établissement et année' });
                return;
            }
            updateGeneralRecap();
            document.getElementById('general-tab').click();
        }

        function goToTeachersTab() {
            document.getElementById('teachers-tab').click();
        }

        function openImageUpload(rowId) {
            currentRowForImage = rowId;
            document.getElementById(`photoTeacherInput-${rowId}`)?.click();
        }

        function handleImageFileSelection(input, rowId) {
            if (!input.files?.length) return;
            const file = input.files[0];
            if (!file.type.match('image.*')) {
                Swal.fire({ icon: 'error', title: 'Format invalide', text: 'Sélectionnez une image' }); return;
            }
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({ icon: 'error', title: 'Taille excessive', text: 'Max 2MB' }); return;
            }
            allTeachersFiles[rowId] = file;
            const reader = new FileReader();
            reader.onload = e => {
                const row = document.getElementById(rowId);
                if (row) {
                    row.querySelector('.image-upload-btn').style.display = 'none';
                    const wrapper = row.querySelector('.image-preview-wrapper');
                    wrapper.style.display = 'block';
                    wrapper.querySelector('img').src = e.target.result;
                    updateFeedback();
                }
            };
            reader.readAsDataURL(file);
        }

        function showImagePreview(rowId) {
            const img = document.querySelector(`#imagePreview-${rowId} img`);
            if (img?.src) {
                document.getElementById('previewedImage').src = img.src;
                new bootstrap.Modal(document.getElementById('imagePreviewModal')).show();
            }
        }

        function openExtraInfoModal(rowId) {
            currentTeacherRowId = rowId;
            const d = allTeachersExtraData[rowId] || {};
            document.getElementById('adresseInput').value = d.adresse || '';
            document.getElementById('urgenceNomInput').value = d.contact_urgence_nom || '';
            document.getElementById('urgenceTelInput').value = d.contact_urgence_tel || '';
            document.getElementById('lieuNaissanceInput').value = d.lieu_naissance || '';
            document.getElementById('nationaliteInput').value = d.nationalite || 'Congolaise';
            document.getElementById('dateEmbaucheInput').value = d.date_embauche || '';
            document.getElementById('diplomeInput').value = d.diplome || '';
            document.getElementById('modePaiementSelect').value = d.mode_paiement || '';
            document.getElementById('observationsTextarea').value = d.observations || '';
            new bootstrap.Modal(document.getElementById('extraInfoModal')).show();
        }

        function saveExtraInfo() {
            const required = ['adresseInput', 'urgenceNomInput', 'diplomeInput'];
            let valid = true;
            required.forEach(id => {
                const el = document.getElementById(id);
                if (!el.value.trim()) {
                    el.classList.add('is-invalid');
                    valid = false;
                } else {
                    el.classList.remove('is-invalid');
                }
            });
            if (!valid) {
                Swal.fire({ icon: 'warning', title: 'Champs requis', text: 'Remplissez Adresse, Contact urgence (Nom) et Diplôme' });
                return;
            }

            if (currentTeacherRowId && allTeachersExtraData[currentTeacherRowId]) {
                allTeachersExtraData[currentTeacherRowId] = {
                    adresse: document.getElementById('adresseInput').value,
                    contact_urgence_nom: document.getElementById('urgenceNomInput').value,
                    contact_urgence_tel: document.getElementById('urgenceTelInput').value,
                    lieu_naissance: document.getElementById('lieuNaissanceInput').value,
                    nationalite: document.getElementById('nationaliteInput').value,
                    date_embauche: document.getElementById('dateEmbaucheInput').value,
                    diplome: document.getElementById('diplomeInput').value,
                    mode_paiement: document.getElementById('modePaiementSelect').value,
                    observations: document.getElementById('observationsTextarea').value
                };
                bootstrap.Modal.getInstance(document.getElementById('extraInfoModal')).hide();
            }
        }

        function duplicateTeacherRow(rowId) {
            if (isEditMode) return;
            const source = document.getElementById(rowId);
            if (!source) return;
            const newId = addNewTeacherRow();
            const newRow = document.getElementById(newId);
            const fields = ['.teacher-nom-input', '.teacher-date-input', '.teacher-sexe-select',
                '.teacher-telephone-input', '.teacher-email-input', '.teacher-specialite-input',
                '.teacher-contrat-select', '.teacher-devise-select', '.teacher-salaire-input'];
            fields.forEach(sel => {
                const src = source.querySelector(sel);
                const tgt = newRow.querySelector(sel);
                if (src && tgt) tgt.value = src.value;
            });
            if (allTeachersExtraData[rowId]) {
                allTeachersExtraData[newId] = { ...allTeachersExtraData[rowId] };
            }
            validateTeacherRow(newId);
            updateFeedback();
        }

        function removeTeacherRow(rowId) {
            if (isEditMode) {
                Swal.fire({ icon: 'info', title: 'Mode édition', text: 'Suppression impossible' });
                return;
            }
            Swal.fire({
                title: 'Confirmer',
                text: 'Supprimer cet enseignant ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Supprimer'
            }).then(r => {
                if (r.isConfirmed) {
                    document.getElementById(rowId)?.remove();
                    delete allTeachersExtraData[rowId];
                    delete allTeachersFiles[rowId];
                    updateFeedback();
                }
            });
        }

        function submitTeacherForm() {
            if (!validateGeneralInfo()) {
                Swal.fire({ icon: 'warning', title: 'Information', text: 'Sélectionnez établissement et année' });
                goToGeneralTab();
                return;
            }

            const rows = document.querySelectorAll('#teachersTableBody tr');
            if (rows.length === 0) {
                Swal.fire({ icon: 'warning', title: 'Aucun enseignant', text: 'Ajoutez au moins un enseignant' });
                return;
            }

            const v = validateAllTeachers();
            if (v.validCount === 0) {
                Swal.fire({ icon: 'warning', title: 'Incomplet', text: 'Remplissez les champs obligatoires' });
                return;
            }

            if (v.validCount < v.totalRows) {
                Swal.fire({
                    icon: 'warning', title: 'Attention',
                    text: `${v.validCount}/${v.totalRows} valide(s). Continuer ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Oui'
                }).then(r => { if (r.isConfirmed) submitForm(); });
                return;
            }

            submitForm();
        }

        function submitForm() {
            updateGeneralRecap();
            const form = document.getElementById('multipleTeacherForm');
            const formData = new FormData(form);

            if (isCreateMode) {
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('enseignants[')) keysToDelete.push(pair[0]);
                }
                keysToDelete.forEach(k => formData.delete(k));

                document.querySelectorAll('#teachersTableBody tr').forEach((row, index) => {
                    const rowId = row.id;
                    const fields = {
                        'nom_complet': '.teacher-nom-input',
                        'date_naissance': '.teacher-date-input',
                        'sexe': '.teacher-sexe-select',
                        'telephone': '.teacher-telephone-input',
                        'email': '.teacher-email-input',
                        'specialite': '.teacher-specialite-input',
                        'type_contrat': '.teacher-contrat-select',
                        'devise_id': '.teacher-devise-select',
                        'salaire_base': '.teacher-salaire-input'
                    };
                    Object.entries(fields).forEach(([name, sel]) => {
                        const input = row.querySelector(sel);
                        if (input?.value) formData.append(`enseignants[${index}][${name}]`, input.value);
                    });

                    if (allTeachersFiles[rowId]) {
                        formData.append(`enseignants[${index}][photo_url]`, allTeachersFiles[rowId]);
                    }

                    if (allTeachersExtraData[rowId]) {
                        const extra = allTeachersExtraData[rowId];
                        ['adresse', 'contact_urgence_nom', 'contact_urgence_tel', 'lieu_naissance',
                         'nationalite', 'date_embauche', 'diplome', 'mode_paiement', 'observations'
                        ].forEach(f => {
                            if (extra[f]?.trim()) formData.append(`enseignants[${index}][${f}]`, extra[f].trim());
                        });
                    }
                });
            }

            if (isEditMode && !formData.has('_method')) formData.append('_method', 'PUT');

            Swal.fire({
                title: isEditMode ? 'Modification...' : 'Création...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success', title: 'Succès', text: data.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = data.redirect_url || '{{ route("admin.enseignants.index") }}';
                    });
                } else {
                    let msg = data.message || 'Erreur';
                    if (data.errors) {
                        msg = '<ul>';
                        Object.values(data.errors).forEach(e => msg += `<li>${e}</li>`);
                        msg += '</ul>';
                    }
                    Swal.fire({ icon: 'error', title: 'Erreur', html: msg });
                }
            })
            .catch(e => {
                console.error(e);
                Swal.fire({ icon: 'error', title: 'Erreur', text: 'Erreur technique' });
            });
        }
    </script>
@endpush