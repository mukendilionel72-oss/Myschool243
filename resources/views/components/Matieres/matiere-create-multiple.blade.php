@extends('base')

@section('title')
    @if(isset($isMassEdit) && $isMassEdit)
        Modification Multiple de Matières
    @else
        Création Multiple de Matières
    @endif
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
        .avatar-text {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            cursor: pointer;
        }
        .avatar-xs { width: 24px; height: 24px; }
        .avatar-sm { width: 32px; height: 32px; }
        .bg-warning { background-color: #f59e0b; color: white; }
        .bg-success { background-color: #10b981; color: white; }
        .bg-info { background-color: #3b82f6; color: white; }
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
        .bg-soft-primary { background-color: rgba(52, 84, 209, 0.1); }
        .text-primary { color: #3454d1 !important; }
        .bg-soft-success { background-color: rgba(16, 185, 129, 0.1); }
        .text-success { color: #10b981 !important; }
        .bg-soft-warning { background-color: rgba(245, 158, 11, 0.1); }
        .text-warning { color: #f59e0b !important; }
        .bg-soft-danger { background-color: rgba(239, 68, 68, 0.1); }
        .text-danger { color: #ef4444 !important; }
        .bg-soft-info { background-color: rgba(59, 130, 246, 0.1); }
        .text-info { color: #3b82f6 !important; }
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
        .table-code { width: 70px; min-width: 70px; }
        .table-nom { width: 150px; min-width: 150px; }
        .table-coefficient { width: 80px; min-width: 80px; }
        .table-volume { width: 90px; min-width: 90px; }
        .table-type { width: 120px; min-width: 120px; }
        .table-niveau { width: 120px; min-width: 120px; }
        .table-statut { width: 90px; min-width: 90px; }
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
        .btn-action-duplicate {
            background-color: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }
        .btn-action-delete {
            background-color: #fee2e2;
            color: #b91c1c;
            border-color: #fecaca;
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
        .code-preview {
            font-family: monospace;
            font-size: 0.7rem;
            color: #6b7280;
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
                            @if(isset($isMassEdit) && $isMassEdit)
                                Modification Multiple de Matières
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> {{ count($matieres ?? []) }} matière(s)
                                </span>
                            @else
                                Création Multiple de Matières
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> Mode flexible
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if(isset($isMassEdit) && $isMassEdit)
                                Modifier plusieurs matières simultanément
                            @else
                                Créer une ou plusieurs matières
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.matieres.index') }}">Matières</a></li>
                        @if(isset($isMassEdit) && $isMassEdit)
                            <li class="breadcrumb-item active">Modification multiple</li>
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
                                    @if(isset($isMassEdit) && $isMassEdit)
                                        <i class="feather-edit me-2"></i>Modification multiple
                                    @else
                                        <i class="feather-layers me-2"></i>Création multiple
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <a href="{{ route('admin.matieres.index') }}"
                                            class="avatar-text avatar-xs bg-warning">
                                            <i class="feather-arrow-left"></i>
                                        </a>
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

                                @if(isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <i class="feather-info fs-4 text-info me-3"></i>
                                            <div>
                                                <p class="mb-0">
                                                    Modification de <strong>{{ count($matieres ?? []) }} matière(s)</strong>.
                                                    L'établissement et l'année ne peuvent pas être modifiés en masse.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <i class="feather-layers fs-4 text-info me-3"></i>
                                            <div>
                                                <p class="mb-0">
                                                    <span class="badge bg-success me-2">+</span>
                                                    Ajoutez une ou plusieurs matières
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <ul class="nav nav-tabs" id="matieresTabs" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link {{ !isset($isMassEdit) ? 'active' : '' }}" id="general-tab" data-bs-toggle="tab"
                                            data-bs-target="#general" type="button">
                                            <i class="feather-settings me-2"></i>Général
                                        </button>
                                    </li>
                                    <li class="nav-item">
                                        <button class="nav-link {{ isset($isMassEdit) ? 'active' : '' }}" id="matieres-tab" data-bs-toggle="tab"
                                            data-bs-target="#matieres" type="button">
                                            <i class="feather-{{ isset($isMassEdit) ? 'edit' : 'layers' }} me-2"></i>
                                            Matières
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade {{ !isset($isMassEdit) ? 'show active' : '' }}" id="general">
                                        <form id="generalForm">
                                            @csrf
                                            <div class="info-card mb-4">
                                                <h6><i class="feather-home me-2"></i>Établissement & Année</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-6">
                                                        <label class="form-label required-field">Établissement</label>
                                                        <select name="etablissement_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            <option value="">-- Sélectionner --</option>
                                                            @foreach ($etablissements as $etab)
                                                                <option value="{{ $etab->id }}"
                                                                    {{ old('etablissement_id', $etablissement_id ?? ($firstMatiere->etablissement_id ?? auth()->user()->personne->etablissement_id ?? '')) == $etab->id ? 'selected' : '' }}>
                                                                    {{ $etab->nom }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if(isset($isMassEdit))
                                                            <input type="hidden" name="etablissement_id" value="{{ $etablissement_id ?? ($firstMatiere->etablissement_id ?? '') }}">
                                                        @endif
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label required-field">Année Scolaire</label>
                                                        <select name="annee_scolaire_id" class="form-select" required
                                                            {{ isset($isMassEdit) ? 'disabled' : '' }}>
                                                            @foreach ($academicYears as $year)
                                                                @php
                                                                    $selectedYear = old('annee_scolaire_id', $annee_scolaire_id ?? ($firstMatiere->annee_scolaire_id ?? $currentAcademicYear->id ?? null));
                                                                @endphp
                                                                <option value="{{ $year->id }}"
                                                                    {{ $selectedYear == $year->id ? 'selected' : '' }}>
                                                                    {{ $year->annee_scolaire ?? $year->annee }}
                                                                    @if($year->statut == 'en_cours') (En cours) @endif
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        @if(isset($isMassEdit))
                                                            <input type="hidden" name="annee_scolaire_id" value="{{ $annee_scolaire_id ?? ($firstMatiere->annee_scolaire_id ?? $currentAcademicYear->id ?? '') }}">
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-end">
                                            <button type="button" class="btn btn-primary" onclick="goToMatieresTab()">
                                                <i class="feather-arrow-right me-2"></i> SUIVANT
                                            </button>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade {{ isset($isMassEdit) ? 'show active' : '' }}" id="matieres">
                                        <form id="multipleMatieresForm" method="POST"
                                            action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.matieres.update.multiple') : route('admin.matieres.store.multiple') }}">
                                            @csrf
                                            @if(isset($isMassEdit) && $isMassEdit)
                                                @method('PUT')
                                            @endif

                                            <input type="hidden" name="etablissement_id" id="etablissement_id_input">
                                            <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input">

                                            <div class="alert alert-light border py-2 mb-3">
                                                <div class="row text-center g-0">
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Matières</small>
                                                        <span class="fw-bold d-block text-primary" id="feedback-total">0</span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Valides</small>
                                                        <span class="fw-bold d-block text-success" id="feedback-valides">0</span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Statut</small>
                                                        <span class="fw-bold d-block" id="formStatus">Prêt</span>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0">
                                                        @if(isset($isMassEdit) && $isMassEdit)
                                                            <i class="feather-edit me-2"></i>Matières à modifier
                                                        @else
                                                            <i class="feather-layers me-2"></i>Liste des matières
                                                        @endif
                                                    </h6>
                                                </div>
                                                @if(!isset($isMassEdit))
                                                    <button type="button" class="btn btn-success btn-sm" onclick="addNewMatiereRow()">
                                                        <i class="feather-plus me-2"></i> Ajouter
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="table-scroll-container">
                                                <table class="table table-bordered mb-0" id="matieresTable">
                                                    <thead>
                                                        <tr>
                                                            <th class="table-code">Code</th>
                                                            <th class="table-nom">Nom *</th>
                                                            <th class="table-coefficient">Coef</th>
                                                            <th class="table-volume">Vol/sem</th>
                                                            <th class="table-type">Type</th>
                                                            <th class="table-niveau">Niveau</th>
                                                            <th class="table-statut">Statut</th>
                                                            <th class="table-actions">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="matieresTableBody">
                                                    </tbody>
                                                </table>
                                                
                                                @if(!isset($isMassEdit))
                                                <div id="emptyTableMessage" class="empty-table-message">
                                                    <i class="feather-layers"></i>
                                                    <h6>Aucune matière</h6>
                                                    <p>Cliquez sur "Ajouter" pour commencer.</p>
                                                </div>
                                                @endif
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-between align-items-center mt-4">
                                            <button type="button" class="btn btn-secondary" onclick="goToGeneralTab()">
                                                <i class="feather-arrow-left me-2"></i>Retour
                                            </button>
                                            <button type="button" class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}"
                                                onclick="submitMatieresForm()">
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
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title">
                        <i class="feather-info me-2"></i>Informations
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="currentMatiereRowId">
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" id="descriptionTextarea" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Observations</label>
                        <textarea class="form-control" id="observationsTextarea" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveExtraInfo()">
                        <i class="feather-save me-1"></i> Enregistrer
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
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
        let rowCounter = 0;
        let allMatieresExtraData = {};
        let currentMatiereRowId = null;
        
        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        @if(isset($isMassEdit) && $isMassEdit && isset($matieres))
            const editMatieresData = @json($matieres);
        @endif

        document.addEventListener('DOMContentLoaded', function() {
            if (isEditMode) {
                loadEditMatieresData();
            }
            updateGeneralRecap();
            
            const etabSelect = document.querySelector('[name="etablissement_id"]');
            const anneeSelect = document.querySelector('[name="annee_scolaire_id"]');
            
            if (etabSelect && !etabSelect.disabled) {
                etabSelect.addEventListener('change', () => {
                    updateGeneralRecap();
                    if (isCreateMode) {
                        updateAllCodes();
                    }
                });
            }
            if (anneeSelect && !anneeSelect.disabled) {
                anneeSelect.addEventListener('change', updateGeneralRecap);
            }
        });

        function loadEditMatieresData() {
            const tbody = document.getElementById('matieresTableBody');
            tbody.innerHTML = '';
            
            if (editMatieresData && editMatieresData.length > 0) {
                editMatieresData.forEach((matiere, index) => {
                    addEditMatiereRow(matiere, index);
                });
            }
            updateFeedback();
        }

        function addEditMatiereRow(matiere, index) {
            const tbody = document.getElementById('matieresTableBody');
            const rowId = `matiere-${++rowCounter}`;

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'inscription-row fade-in';
            
            const code = matiere.code || '';

            row.innerHTML = `
                <input type="hidden" name="matieres[${index}][id]" value="${matiere.id || ''}">
                <input type="hidden" name="matieres[${index}][code]" value="${code}">
                
                <td class="align-middle table-code">
                    <span class="fw-bold text-primary" style="font-family: monospace;">${code}</span>
                </td>
                
                <td class="align-middle table-nom">
                    <input type="text" class="form-control form-control-xs" 
                           name="matieres[${index}][nom]" 
                           value="${matiere.nom || ''}"
                           placeholder="Nom" required
                           onchange="validateMatiereRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-coefficient">
                    <input type="number" class="form-control form-control-xs" 
                           name="matieres[${index}][coefficient]" 
                           value="${matiere.coefficient || 1}"
                           min="0" max="10" step="0.5"
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-volume">
                    <input type="number" class="form-control form-control-xs" 
                           name="matieres[${index}][volume_horaire]" 
                           value="${matiere.volume_horaire_semaine || ''}"
                           min="0" max="40"
                           placeholder="h/sem"
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-type">
                    <select class="form-select form-select-xs" 
                            name="matieres[${index}][type]"
                            onchange="updateFeedback()">
                        <option value="">Type</option>
                        @foreach(App\Models\Matiere::TYPES as $key => $libelle)
                            <option value="{{ $key }}" 
                                    ${matiere.type == '{{ $key }}' ? 'selected' : ''}>
                                {{ $libelle }}
                            </option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle table-niveau">
                    <select class="form-select form-select-xs" 
                            name="matieres[${index}][niveau_id]"
                            onchange="updateFeedback()">
                        <option value="">Niveau</option>
                        @foreach($niveaux as $niveau)
                            <option value="{{ $niveau->id }}" 
                                    ${matiere.niveau_id == {{ $niveau->id }} ? 'selected' : ''}>
                                {{ $niveau->nom }}
                            </option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle table-statut">
                    <select class="form-select form-select-xs" 
                            name="matieres[${index}][statut]"
                            onchange="updateFeedback()">
                        @foreach(App\Models\Matiere::STATUTS as $key => $libelle)
                            <option value="{{ $key }}" 
                                    ${matiere.statut == '{{ $key }}' ? 'selected' : ''}>
                                {{ $libelle }}
                            </option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" 
                                onclick="openExtraInfoModal('${rowId}')" title="Infos">
                            <i class="feather-info"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            allMatieresExtraData[rowId] = {
                description: matiere.description || '',
                observations: matiere.observations || ''
            };

            validateMatiereRow(rowId);
        }

        function addNewMatiereRow() {
            if (isEditMode) return null;
            
            const tbody = document.getElementById('matieresTableBody');
            const rowId = `matiere-${++rowCounter}`;
            const matiereIndex = rowCounter;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'inscription-row fade-in';

            row.innerHTML = `
                <td class="align-middle table-code">
                    <span class="code-preview" id="code-${rowId}">-</span>
                    <input type="hidden" name="matieres[${matiereIndex}][code]" id="code-input-${rowId}">
                </td>
                
                <td class="align-middle table-nom">
                    <input type="text" class="form-control form-control-xs" 
                           name="matieres[${matiereIndex}][nom]" 
                           placeholder="Nom" required
                           onkeyup="updateCode('${rowId}'); validateMatiereRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-coefficient">
                    <input type="number" class="form-control form-control-xs" 
                           name="matieres[${matiereIndex}][coefficient]" 
                           value="1" min="0" max="10" step="0.5"
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-volume">
                    <input type="number" class="form-control form-control-xs" 
                           name="matieres[${matiereIndex}][volume_horaire]" 
                           placeholder="h/sem" min="0" max="40"
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-type">
                    <select class="form-select form-select-xs" 
                            name="matieres[${matiereIndex}][type]"
                            onchange="updateFeedback()">
                        <option value="">Type</option>
                        @foreach(App\Models\Matiere::TYPES as $key => $libelle)
                            <option value="{{ $key }}">{{ $libelle }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle table-niveau">
                    <select class="form-select form-select-xs" 
                            name="matieres[${matiereIndex}][niveau_id]"
                            onchange="updateFeedback()">
                        <option value="">Niveau</option>
                        @foreach($niveaux as $niveau)
                            <option value="{{ $niveau->id }}">{{ $niveau->nom }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle table-statut">
                    <select class="form-select form-select-xs" 
                            name="matieres[${matiereIndex}][statut]"
                            onchange="updateFeedback()">
                        @foreach(App\Models\Matiere::STATUTS as $key => $libelle)
                            <option value="{{ $key }}" {{ $key == 'actif' ? 'selected' : '' }}>{{ $libelle }}</option>
                        @endforeach
                    </select>
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" 
                                onclick="openExtraInfoModal('${rowId}')" title="Infos">
                            <i class="feather-info"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-duplicate" 
                                onclick="duplicateMatiereRow('${rowId}')" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" 
                                onclick="removeMatiereRow('${rowId}')" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            allMatieresExtraData[rowId] = { description: '', observations: '' };

            updateCode(rowId);
            validateMatiereRow(rowId);
            updateFeedback();
            
            return rowId;
        }

        function updateCode(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;
            
            const etablissementId = document.querySelector('[name="etablissement_id"]')?.value;
            if (!etablissementId) {
                document.getElementById(`code-${rowId}`).textContent = 'Établissement requis';
                return;
            }
            
            const nom = row.querySelector('input[name*="[nom]"]')?.value || '';
            if (!nom) {
                document.getElementById(`code-${rowId}`).textContent = 'Nom requis';
                return;
            }
            
            const etabSelect = document.querySelector('[name="etablissement_id"]');
            let etabCode = 'ETB';
            if (etabSelect && etabSelect.selectedIndex > 0) {
                const etabText = etabSelect.options[etabSelect.selectedIndex].text;
                etabCode = etabText.substring(0, 3).toUpperCase().replace(/[^A-Z]/g, '');
                if (etabCode.length < 2) etabCode = 'ETB';
            }
            
            const nomCode = nom.replace(/[^A-Za-z0-9]/g, '').toUpperCase().substring(0, 4) || 'MAT';
            const annee = new Date().getFullYear().toString().substring(2);
            
            const code = `MAT-${etabCode}-${nomCode}-${annee}`;
            
            document.getElementById(`code-${rowId}`).textContent = code;
            document.getElementById(`code-input-${rowId}`).value = code;
        }

        function updateAllCodes() {
            const rows = document.querySelectorAll('#matieresTableBody tr');
            rows.forEach(row => updateCode(row.id));
        }

        function validateMatiereRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            const nom = row.querySelector('input[name*="[nom]"]')?.value.trim() || '';
            const isValid = nom.length > 0;

            const nomInput = row.querySelector('input[name*="[nom]"]');
            if (nomInput) {
                nomInput.classList.toggle('invalid-field', !isValid);
                nomInput.classList.toggle('valid-field', isValid);
            }

            row.classList.toggle('valid-row', isValid);
            row.classList.toggle('invalid-row', !isValid);

            return isValid;
        }

        function validateGeneralInfo() {
            const etab = document.querySelector('[name="etablissement_id"]');
            const annee = document.querySelector('[name="annee_scolaire_id"]');
            return (etab && etab.value) && (annee && annee.value);
        }

        function validateAllMatieres() {
            const rows = document.querySelectorAll('#matieresTableBody tr');
            let validCount = 0;
            let totalRows = rows.length;
            
            rows.forEach(row => {
                if (validateMatiereRow(row.id)) validCount++;
            });
            
            return { validCount, totalRows };
        }

        function updateFeedback() {
            const validation = validateAllMatieres();
            
            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;
            
            const statusEl = document.getElementById('formStatus');
            if (statusEl) {
                if (validation.totalRows === 0) {
                    statusEl.textContent = 'Aucune matière';
                    statusEl.className = 'fw-bold d-block text-secondary';
                } else if (validation.validCount === validation.totalRows) {
                    statusEl.textContent = '✓ Prêt';
                    statusEl.className = 'fw-bold d-block text-success';
                } else {
                    statusEl.textContent = `${validation.validCount}/${validation.totalRows} valide(s)`;
                    statusEl.className = 'fw-bold d-block text-warning';
                }
            }

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage && isCreateMode) {
                emptyMessage.style.display = validation.totalRows === 0 ? 'block' : 'none';
            }
        }

        function updateGeneralRecap() {
            document.getElementById('etablissement_id_input').value = document.querySelector('[name="etablissement_id"]')?.value || '';
            document.getElementById('annee_scolaire_id_input').value = document.querySelector('[name="annee_scolaire_id"]')?.value || '';
        }

        function openExtraInfoModal(rowId) {
            document.getElementById('currentMatiereRowId').value = rowId;
            const extraData = allMatieresExtraData[rowId] || {};
            document.getElementById('descriptionTextarea').value = extraData.description || '';
            document.getElementById('observationsTextarea').value = extraData.observations || '';
            
            const modal = new bootstrap.Modal(document.getElementById('extraInfoModal'));
            modal.show();
        }

        function saveExtraInfo() {
            const rowId = document.getElementById('currentMatiereRowId').value;
            if (rowId && allMatieresExtraData[rowId]) {
                allMatieresExtraData[rowId] = {
                    description: document.getElementById('descriptionTextarea').value,
                    observations: document.getElementById('observationsTextarea').value
                };
                
                const row = document.getElementById(rowId);
                if (row) {
                    const index = Array.from(document.querySelectorAll('#matieresTableBody tr')).findIndex(r => r.id === rowId);
                    
                    const existingDesc = row.querySelector(`input[name="matieres[${index}][description]"]`);
                    if (!existingDesc) {
                        const descInput = document.createElement('input');
                        descInput.type = 'hidden';
                        descInput.name = `matieres[${index}][description]`;
                        descInput.value = allMatieresExtraData[rowId].description;
                        row.appendChild(descInput);
                        
                        const obsInput = document.createElement('input');
                        obsInput.type = 'hidden';
                        obsInput.name = `matieres[${index}][observations]`;
                        obsInput.value = allMatieresExtraData[rowId].observations;
                        row.appendChild(obsInput);
                    } else {
                        existingDesc.value = allMatieresExtraData[rowId].description;
                        row.querySelector(`input[name="matieres[${index}][observations]"]`).value = allMatieresExtraData[rowId].observations;
                    }
                }
                
                bootstrap.Modal.getInstance(document.getElementById('extraInfoModal')).hide();
            }
        }

        function duplicateMatiereRow(rowId) {
            if (isEditMode) return;
            
            const sourceRow = document.getElementById(rowId);
            if (!sourceRow) return;
            
            const newRowId = addNewMatiereRow();
            const newRow = document.getElementById(newRowId);
            
            const fields = ['nom', 'coefficient', 'volume_horaire', 'type', 'niveau_id', 'statut'];
            fields.forEach(field => {
                const sourceField = sourceRow.querySelector(`[name*="[${field}]"]`);
                const targetField = newRow.querySelector(`[name*="[${field}]"]`);
                if (sourceField && targetField) {
                    targetField.value = sourceField.value;
                }
            });
            
            if (allMatieresExtraData[rowId]) {
                allMatieresExtraData[newRowId] = JSON.parse(JSON.stringify(allMatieresExtraData[rowId]));
            }
            
            updateCode(newRowId);
            validateMatiereRow(newRowId);
            updateFeedback();
        }

        function removeMatiereRow(rowId) {
            if (isEditMode) {
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Suppression impossible en mode édition.',
                    confirmButtonColor: '#3454d1'
                });
                return;
            }
            
            Swal.fire({
                title: 'Confirmer',
                text: 'Supprimer cette matière ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Supprimer',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const row = document.getElementById(rowId);
                    if (row) {
                        row.remove();
                        delete allMatieresExtraData[rowId];
                        updateFeedback();
                    }
                }
            });
        }

        function goToGeneralTab() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Informations requises',
                    text: 'Veuillez remplir l\'établissement et l\'année scolaire.',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }
            updateGeneralRecap();
            document.getElementById('general-tab').click();
        }

        function goToMatieresTab() {
            document.getElementById('matieres-tab').click();
        }

        function submitMatieresForm() {
            if (!validateGeneralInfo()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Informations requises',
                    text: 'Veuillez remplir l\'établissement et l\'année scolaire.',
                    confirmButtonColor: '#f59e0b'
                });
                goToGeneralTab();
                return;
            }
            
            const validation = validateAllMatieres();
            
            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucune matière',
                    text: 'Ajoutez au moins une matière.',
                    confirmButtonColor: '#10b981'
                }).then(() => {
                    if (isCreateMode) addNewMatiereRow();
                });
                return;
            }
            
            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Matières incomplètes',
                    text: 'Remplissez le nom pour chaque matière.',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }
            
            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Matières incomplètes',
                    text: `${validation.validCount}/${validation.totalRows} matière(s) valides. Continuer ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Oui',
                    cancelButtonText: 'Vérifier',
                    confirmButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed) submitForm();
                });
                return;
            }
            
            submitForm();
        }

        function submitForm() {
            updateGeneralRecap();
            
            const form = document.getElementById('multipleMatieresForm');
            const formData = new FormData(form);
            
            if (isCreateMode) {
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('matieres[')) keysToDelete.push(pair[0]);
                }
                keysToDelete.forEach(key => formData.delete(key));
                
                const rows = document.querySelectorAll('#matieresTableBody tr');
                rows.forEach((row, index) => {
                    const rowId = row.id;
                    
                    const nomInput = row.querySelector('input[name*="[nom]"]');
                    if (nomInput && nomInput.value.trim()) {
                        formData.append(`matieres[${index}][nom]`, nomInput.value.trim());
                    }
                    
                    const codeInput = row.querySelector('input[name*="[code]"]');
                    if (codeInput) {
                        formData.append(`matieres[${index}][code]`, codeInput.value);
                    }
                    
                    const coefficientInput = row.querySelector('input[name*="[coefficient]"]');
                    if (coefficientInput && coefficientInput.value) {
                        formData.append(`matieres[${index}][coefficient]`, coefficientInput.value);
                    }
                    
                    const volumeInput = row.querySelector('input[name*="[volume_horaire]"]');
                    if (volumeInput && volumeInput.value) {
                        formData.append(`matieres[${index}][volume_horaire]`, volumeInput.value);
                    }
                    
                    const typeSelect = row.querySelector('select[name*="[type]"]');
                    if (typeSelect && typeSelect.value) {
                        formData.append(`matieres[${index}][type]`, typeSelect.value);
                    }
                    
                    const niveauSelect = row.querySelector('select[name*="[niveau_id]"]');
                    if (niveauSelect && niveauSelect.value) {
                        formData.append(`matieres[${index}][niveau_id]`, niveauSelect.value);
                    }
                    
                    const statutSelect = row.querySelector('select[name*="[statut]"]');
                    if (statutSelect && statutSelect.value) {
                        formData.append(`matieres[${index}][statut]`, statutSelect.value);
                    }
                    
                    if (allMatieresExtraData[rowId]) {
                        const extra = allMatieresExtraData[rowId];
                        if (extra.description) {
                            formData.append(`matieres[${index}][description]`, extra.description);
                        }
                        if (extra.observations) {
                            formData.append(`matieres[${index}][observations]`, extra.observations);
                        }
                    }
                });
            }
            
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
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: data.message,
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = data.redirect_url || '{{ route("admin.matieres.index") }}';
                    });
                } else {
                    let errorMessage = data.message || 'Erreur';
                    if (data.errors) {
                        errorMessage = '<ul>';
                        Object.values(data.errors).forEach(errors => {
                            errors.forEach(err => errorMessage += `<li>${err}</li>`);
                        });
                        errorMessage += '</ul>';
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        html: errorMessage,
                        confirmButtonColor: '#dc3545'
                    });
                }
            })
            .catch(error => {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: 'Une erreur technique est survenue.',
                    confirmButtonColor: '#dc3545'
                });
            });
        }
    </script>
@endpush