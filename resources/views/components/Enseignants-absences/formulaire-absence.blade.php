@extends('base')

@section('title')
    {{ isset($absence) ? 'Modifier une absence' : 'Nouvelle absence' }} - SchoolApp RDC
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        /* ===== STYLES GÉNÉRAUX ===== */
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .avatar-text.avatar-sm {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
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

        .bg-soft-danger {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .text-danger {
            color: #ef4444 !important;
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

        /* ===== STYLES DES ONGLETS ===== */
        .nav-tabs {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 1.5rem;
            gap: 0.5rem;
        }

        .nav-tabs .nav-link {
            border: none;
            border-radius: 8px;
            color: #6b7280;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            font-size: 0.9rem;
            transition: all 0.3s;
            background-color: transparent;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-tabs .nav-link i {
            font-size: 1.1rem;
        }

        .nav-tabs .nav-link:hover {
            background-color: #f8f9fc;
            color: #3454d1;
            transform: translateY(-2px);
        }

        .nav-tabs .nav-link.active {
            background-color: #3454d1;
            color: white;
            box-shadow: 0 4px 10px rgba(52, 84, 209, 0.2);
        }

        .nav-tabs .nav-link.active i {
            color: white;
        }

        .tab-pane {
            padding: 1rem 0;
        }

        /* ===== STYLES DES CARTES ===== */
        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-radius: 12px;
            margin-bottom: 1.5rem;
        }

        .card-header {
            background-color: white;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: #374151;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-body {
            padding: 1.5rem;
        }

        /* ===== STYLES DES FORMULAIRES ===== */
        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
        }

        .required-field::after {
            content: " *";
            color: #ef4444;
        }

        .form-control, .form-select {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #3454d1;
            box-shadow: 0 0 0 3px rgba(52, 84, 209, 0.1);
            outline: none;
        }

        .form-control.is-invalid, .form-select.is-invalid {
            border-color: #ef4444;
        }

        .form-control.is-valid, .form-select.is-valid {
            border-color: #10b981;
        }

        .input-group-text {
            background-color: #f9fafb;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            color: #6b7280;
        }

        /* ===== STYLES DES BOUTONS ===== */
        .btn {
            padding: 0.6rem 1.2rem;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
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
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(52, 84, 209, 0.2);
        }

        .btn-success {
            background-color: #10b981;
            border-color: #10b981;
            color: white;
        }

        .btn-success:hover {
            background-color: #0da271;
            border-color: #0da271;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
        }

        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
            border-color: #dc2626;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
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

        .btn-soft-primary {
            background-color: rgba(52, 84, 209, 0.1);
            color: #3454d1;
            border: 1px solid transparent;
        }

        .btn-soft-primary:hover {
            background-color: #3454d1;
            color: white;
        }

        /* ===== STYLES DES BADGES ===== */
        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
            border-radius: 6px;
        }

        .badge.bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1);
            color: #3454d1;
        }

        .badge.bg-soft-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: #10b981;
        }

        .badge.bg-soft-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: #ef4444;
        }

        /* ===== STYLES DES CHECKBOX ===== */
        .form-check-input {
            width: 1.2rem;
            height: 1.2rem;
            margin-top: 0;
            border: 2px solid #d1d5db;
            border-radius: 4px;
            transition: all 0.2s;
        }

        .form-check-input:checked {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .form-check-input:focus {
            border-color: #3454d1;
            box-shadow: 0 0 0 3px rgba(52, 84, 209, 0.1);
        }

        .form-check-label {
            font-size: 0.9rem;
            color: #374151;
        }

        /* ===== STYLES DES SECTIONS INFO ===== */
        .info-box {
            background-color: #f8f9fc;
            border-radius: 8px;
            padding: 1rem;
            border-left: 4px solid #3454d1;
        }

        .info-box i {
            color: #3454d1;
        }

        /* ===== STYLES DES BOUTONS DE NAVIGATION ===== */
        .nav-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #e9ecef;
        }

        .progress-indicator {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .progress-steps {
            display: flex;
            gap: 0.25rem;
        }

        .step-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: #d1d5db;
        }

        .step-dot.active {
            background-color: #3454d1;
        }

        .step-dot.completed {
            background-color: #10b981;
        }

        /* ===== STYLES DES ALERTES ===== */
        .alert {
            border-radius: 8px;
            padding: 1rem;
            border: none;
        }

        .alert-success {
            background-color: rgba(16, 185, 129, 0.1);
            color: #065f46;
        }

        .alert-danger {
            background-color: rgba(239, 68, 68, 0.1);
            color: #991b1b;
        }

        .alert-warning {
            background-color: rgba(245, 158, 11, 0.1);
            color: #92400e;
        }

        .alert-info {
            background-color: rgba(59, 130, 246, 0.1);
            color: #1e40af;
        }

        /* ===== STYLES RESPONSIVE ===== */
        @media (max-width: 768px) {
            .nav-tabs .nav-link {
                padding: 0.5rem 1rem;
                font-size: 0.8rem;
            }
            
            .row {
                margin-bottom: 1rem;
            }
            
            .btn {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            
            .nav-buttons {
                flex-direction: column;
                gap: 1rem;
            }
        }

        /* ===== ANIMATIONS ===== */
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

        .tab-pane {
            animation: fadeIn 0.3s ease-in-out;
        }

        /* ===== STYLES PERSONNALISÉS ===== */
        .fs-12 {
            font-size: 12px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .border-dashed {
            border: 2px dashed #d1d5db;
        }

        .hover-shadow:hover {
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s;
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">
                            <i class="feather-{{ isset($absence) ? 'edit' : 'plus-circle' }} me-2"></i>
                            {{ isset($absence) ? 'Modifier une absence' : 'Nouvelle absence' }}
                        </h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Personnel</li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.enseignantAbsences.index') }}">Absences enseignants</a></li>
                        <li class="breadcrumb-item active">{{ isset($absence) ? 'Modification' : 'Nouvelle' }}</li>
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
                                    <i class="feather-calendar me-2"></i>
                                    Formulaire d'absence
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour à la liste">
                                            <a href="{{ route('admin.enseignantAbsences.index') }}" class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body">
                                <!-- Messages d'alerte -->
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                                        <i class="feather-check-circle me-2"></i>
                                        {{ session('success') }}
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
                                <form id="absenceForm" method="POST" 
                                      action="{{ isset($absence) ? route('admin.enseignantAbsences.update', $absence->id) : route('admin.enseignantAbsences.store') }}"
                                      enctype="multipart/form-data">
                                    @csrf
                                    @if(isset($absence))
                                        @method('PUT')
                                    @endif

                                    <!-- Navigation par onglets horizontaux -->
                                    <ul class="nav nav-tabs" id="absenceTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                                                <i class="feather-info"></i>
                                                GÉNÉRAL
                                                <span class="badge bg-light text-dark ms-2">1/5</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="justification-tab" data-bs-toggle="tab" data-bs-target="#justification" type="button" role="tab">
                                                <i class="feather-file-text"></i>
                                                JUSTIFICATION
                                                <span class="badge bg-light text-dark ms-2">2/5</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="salaire-tab" data-bs-toggle="tab" data-bs-target="#salaire" type="button" role="tab">
                                                <i class="feather-dollar-sign"></i>
                                                SALAIRE
                                                <span class="badge bg-light text-dark ms-2">3/5</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="remplacement-tab" data-bs-toggle="tab" data-bs-target="#remplacement" type="button" role="tab">
                                                <i class="feather-user-check"></i>
                                                REMPLACEMENT
                                                <span class="badge bg-light text-dark ms-2">4/5</span>
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="validation-tab" data-bs-toggle="tab" data-bs-target="#validation" type="button" role="tab">
                                                <i class="feather-check-circle"></i>
                                                VALIDATION
                                                <span class="badge bg-light text-dark ms-2">5/5</span>
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- Contenu des onglets -->
                                    <div class="tab-content" id="absenceTabsContent">
                                        <!-- ========== ONGLET 1 : GÉNÉRAL ========== -->
                                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                                            <div class="row g-4">
                                                <!-- Ligne 1 : Enseignant, Type, Date -->
                                                <div class="col-md-4">
                                                    <label class="form-label required-field">Enseignant</label>
                                                    <select name="enseignant_id" class="form-select" required>
                                                        <option value="">-- Sélectionner un enseignant --</option>
                                                        @foreach($enseignants ?? [] as $enseignant)
                                                            <option value="{{ $enseignant->id }}" 
                                                                {{ old('enseignant_id', $absence->enseignant_id ?? '') == $enseignant->id ? 'selected' : '' }}>
                                                                {{ $enseignant->nom_complet }} ({{ $enseignant->matricule ?? 'N/A' }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted">
                                                        <i class="feather-search me-1"></i>
                                                        Rechercher un enseignant...
                                                    </small>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label required-field">Type d'absence</label>
                                                    <select name="type_absence" class="form-select" required>
                                                        <option value="">-- Sélectionner --</option>
                                                        <option value="absence" {{ old('type_absence', $absence->type_absence ?? '') == 'absence' ? 'selected' : '' }}>Absence</option>
                                                        <option value="retard" {{ old('type_absence', $absence->type_absence ?? '') == 'retard' ? 'selected' : '' }}>Retard</option>
                                                        <option value="sortie_anticipee" {{ old('type_absence', $absence->type_absence ?? '') == 'sortie_anticipee' ? 'selected' : '' }}>Sortie anticipée</option>
                                                        <option value="conge_maladie" {{ old('type_absence', $absence->type_absence ?? '') == 'conge_maladie' ? 'selected' : '' }}>Congé maladie</option>
                                                        <option value="conge_autorise" {{ old('type_absence', $absence->type_absence ?? '') == 'conge_autorise' ? 'selected' : '' }}>Congé autorisé</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label required-field">Date d'absence</label>
                                                    <input type="date" name="date_absence" class="form-control" 
                                                           value="{{ old('date_absence', isset($absence) ? $absence->date_absence->format('Y-m-d') : date('Y-m-d')) }}" required>
                                                </div>

                                                <!-- Ligne 2 : Heure début, Heure fin, Durée -->
                                                <div class="col-md-4">
                                                    <label class="form-label">Heure de début</label>
                                                    <input type="time" name="heure_debut" class="form-control" 
                                                           value="{{ old('heure_debut', $absence->heure_debut ?? '08:00') }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Heure de fin</label>
                                                    <input type="time" name="heure_fin" class="form-control" 
                                                           value="{{ old('heure_fin', $absence->heure_fin ?? '12:00') }}">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Durée (heures)</label>
                                                    <input type="number" name="duree_heures" class="form-control" 
                                                           value="{{ old('duree_heures', $absence->duree_heures ?? '4') }}" 
                                                           step="0.5" min="0" max="24">
                                                </div>

                                                <!-- Ligne 3 : Année scolaire, Période, Cours -->
                                                <div class="col-md-4">
                                                    <label class="form-label required-field">Année scolaire</label>
                                                    <select name="annee_scolaire_id" class="form-select" required>
                                                        <option value="">-- Sélectionner --</option>
                                                        @foreach($anneesScolaires ?? [] as $annee)
                                                            <option value="{{ $annee->id }}" 
                                                                {{ old('annee_scolaire_id', $absence->annee_scolaire_id ?? '') == $annee->id ? 'selected' : '' }}>
                                                                {{ $annee->annee }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Période scolaire</label>
                                                    <select name="periode_id" class="form-select">
                                                        <option value="">-- Non spécifiée --</option>
                                                        @foreach($periodes ?? [] as $periode)
                                                            <option value="{{ $periode->id }}" 
                                                                {{ old('periode_id', $absence->periode_id ?? '') == $periode->id ? 'selected' : '' }}>
                                                                {{ $periode->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label">Cours concernés</label>
                                                    <select name="cours_ids[]" class="form-select" multiple size="3">
                                                        @foreach($cours ?? [] as $cour)
                                                            <option value="{{ $cour->id }}" 
                                                                {{ isset($absence) && in_array($cour->id, json_decode($absence->cours_ids ?? '[]')) ? 'selected' : '' }}>
                                                                {{ $cour->matiere->nom ?? 'N/A' }} - {{ $cour->classe->nom ?? 'N/A' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <small class="text-muted">Maintenez Ctrl pour sélectionner plusieurs cours</small>
                                                </div>

                                                <!-- Ligne 4 : Motif (pleine largeur) -->
                                                <div class="col-12">
                                                    <label class="form-label">Motif de l'absence</label>
                                                    <textarea name="motif" class="form-control" rows="3" 
                                                              placeholder="Raison de l'absence...">{{ old('motif', $absence->motif ?? '') }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ========== ONGLET 2 : JUSTIFICATION ========== -->
                                        <div class="tab-pane fade" id="justification" role="tabpanel">
                                            <div class="row g-4">
                                                <!-- Checkbox justification -->
                                                <div class="col-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="justifiee" id="justifiee" value="1"
                                                            {{ old('justifiee', $absence->justifiee ?? false) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-bold" for="justifiee">
                                                            Absence justifiée
                                                        </label>
                                                    </div>
                                                </div>

                                                <!-- Document justificatif (URL) -->
                                                <div class="col-md-8">
                                                    <label class="form-label">Document justificatif (URL)</label>
                                                    <div class="input-group">
                                                        <span class="input-group-text">
                                                            <i class="feather-link"></i>
                                                        </span>
                                                        <input type="url" name="document_justificatif_url" class="form-control" 
                                                               value="{{ old('document_justificatif_url', $absence->document_justificatif_url ?? '') }}"
                                                               placeholder="https://drive.google.com/...">
                                                        <button class="btn btn-outline-primary" type="button" id="uploadFileBtn">
                                                            <i class="feather-upload"></i>
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Date de justification -->
                                                <div class="col-md-4">
                                                    <label class="form-label">Date de justification</label>
                                                    <input type="date" name="date_justification" class="form-control" 
                                                           value="{{ old('date_justification', isset($absence) && $absence->date_justification ? $absence->date_justification->format('Y-m-d') : date('Y-m-d')) }}">
                                                </div>

                                                <!-- Info box -->
                                                <div class="col-12">
                                                    <div class="info-box mt-2">
                                                        <i class="feather-info me-2"></i>
                                                        <span class="text-muted">
                                                            La date de justification doit être postérieure ou égale à la date d'absence.
                                                            Une absence justifiée n'entraîne pas de retenue salariale.
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ========== ONGLET 3 : IMPACT SALARIAL ========== -->
                                        <div class="tab-pane fade" id="salaire" role="tabpanel">
                                            <div class="row g-4">
                                                <!-- Checkbox retenue -->
                                                <div class="col-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="retenue_salaire" id="retenue_salaire" value="1"
                                                            {{ old('retenue_salaire', $absence->retenue_salaire ?? false) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-bold" for="retenue_salaire">
                                                            Appliquer une retenue sur salaire
                                                        </label>
                                                    </div>
                                                </div>

                                                <!-- Montant retenu -->
                                                <div class="col-md-4">
                                                    <label class="form-label">Montant retenu</label>
                                                    <input type="number" name="montant_retenu" class="form-control" 
                                                           value="{{ old('montant_retenu', $absence->montant_retenu ?? '') }}" 
                                                           step="100" min="0" id="montant_retenu">
                                                </div>

                                                <!-- Devise -->
                                                <div class="col-md-4">
                                                    <label class="form-label">Devise</label>
                                                    <select name="devise_id" class="form-select" id="devise_id">
                                                        <option value="">-- Sélectionner --</option>
                                                        @foreach($devises ?? [] as $devise)
                                                            <option value="{{ $devise->id }}" 
                                                                {{ old('devise_id', $absence->devise_id ?? '') == $devise->id ? 'selected' : '' }}>
                                                                {{ $devise->code }} - {{ $devise->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Pourcentage retenu -->
                                                <div class="col-md-4">
                                                    <label class="form-label">Pourcentage (%)</label>
                                                    <div class="input-group">
                                                        <input type="number" name="pourcentage_retenu" class="form-control" 
                                                               value="{{ old('pourcentage_retenu', $absence->pourcentage_retenu ?? '') }}" 
                                                               step="1" min="0" max="100" id="pourcentage_retenu">
                                                        <span class="input-group-text">%</span>
                                                    </div>
                                                </div>

                                                <!-- Info box -->
                                                <div class="col-12">
                                                    <div class="info-box mt-2">
                                                        <i class="feather-info me-2"></i>
                                                        <span class="text-muted">
                                                            Le montant sera automatiquement déduit du prochain bulletin de salaire de l'enseignant.
                                                            Remplissez soit le montant, soit le pourcentage.
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ========== ONGLET 4 : REMPLACEMENT ========== -->
                                        <div class="tab-pane fade" id="remplacement" role="tabpanel">
                                            <div class="row g-4">
                                                <!-- Checkbox remplacement -->
                                                <div class="col-12">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="remplacement_assure" id="remplacement_assure" value="1"
                                                            {{ old('remplacement_assure', $absence->remplacement_assure ?? false) ? 'checked' : '' }}>
                                                        <label class="form-check-label fw-bold" for="remplacement_assure">
                                                            Remplacement assuré
                                                        </label>
                                                    </div>
                                                </div>

                                                <!-- Enseignant remplaçant -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Enseignant remplaçant</label>
                                                    <select name="remplacant_id" class="form-select" id="remplacant_id">
                                                        <option value="">-- Sélectionner un remplaçant --</option>
                                                        @foreach($enseignants ?? [] as $remplacant)
                                                            @if(!isset($absence) || $remplacant->id != $absence->enseignant_id)
                                                                <option value="{{ $remplacant->id }}" 
                                                                    {{ old('remplacant_id', $absence->remplacant_id ?? '') == $remplacant->id ? 'selected' : '' }}>
                                                                    {{ $remplacant->nom_complet }} - {{ $remplacant->specialite ?? 'N/A' }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <!-- Bouton vérifier disponibilité -->
                                                <div class="col-md-6 d-flex align-items-end">
                                                    <button type="button" class="btn btn-outline-primary w-100" id="checkDisponibiliteBtn">
                                                        <i class="feather-clock me-2"></i>
                                                        Vérifier disponibilité
                                                    </button>
                                                </div>

                                                <!-- Observations -->
                                                <div class="col-12">
                                                    <label class="form-label">Observations</label>
                                                    <textarea name="observations" class="form-control" rows="3" 
                                                              placeholder="Informations complémentaires sur le remplacement...">{{ old('observations', $absence->observations ?? '') }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ========== ONGLET 5 : VALIDATION ========== -->
                                        <div class="tab-pane fade" id="validation" role="tabpanel">
                                            <div class="row g-4">
                                                <!-- Récapitulatif -->
                                                <div class="col-12">
                                                    <div class="card bg-light border-0">
                                                        <div class="card-header bg-transparent">
                                                            <h6 class="mb-0">
                                                                <i class="feather-file-text me-2"></i>
                                                                Récapitulatif de l'absence
                                                            </h6>
                                                        </div>
                                                        <div class="card-body">
                                                            <div class="row">
                                                                <div class="col-md-6">
                                                                    <table class="table table-sm">
                                                                        <tr>
                                                                            <th width="40%">Enseignant :</th>
                                                                            <td id="recapEnseignant">Non sélectionné</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Type :</th>
                                                                            <td id="recapType">-</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Date :</th>
                                                                            <td id="recapDate">-</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Heures :</th>
                                                                            <td id="recapHeures">-</td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                                <div class="col-md-6">
                                                                    <table class="table table-sm">
                                                                        <tr>
                                                                            <th width="40%">Justification :</th>
                                                                            <td id="recapJustification">Non</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Retenue :</th>
                                                                            <td id="recapRetenue">-</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Remplacement :</th>
                                                                            <td id="recapRemplacement">Non</td>
                                                                        </tr>
                                                                        <tr>
                                                                            <th>Statut :</th>
                                                                            <td id="recapStatut">Brouillon</td>
                                                                        </tr>
                                                                    </table>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Statut -->
                                                <div class="col-md-6">
                                                    <label class="form-label">Statut</label>
                                                    <select name="statut" class="form-select">
                                                        <option value="brouillon" {{ old('statut', $absence->statut ?? 'brouillon') == 'brouillon' ? 'selected' : '' }}>Brouillon</option>
                                                        <option value="valide" {{ old('statut', $absence->statut ?? '') == 'valide' ? 'selected' : '' }}>Validé</option>
                                                        <option value="annule" {{ old('statut', $absence->statut ?? '') == 'annule' ? 'selected' : '' }}>Annulé</option>
                                                    </select>
                                                </div>

                                                <!-- Informations de saisie -->
                                                <div class="col-md-6">
                                                    <div class="info-box">
                                                        <small class="text-muted d-block">
                                                            <i class="feather-user me-1"></i>
                                                            Saisie par : {{ Auth::user()->name ?? 'Vous' }}
                                                        </small>
                                                        <small class="text-muted d-block mt-1">
                                                            <i class="feather-calendar me-1"></i>
                                                            Date : {{ date('d/m/Y H:i') }}
                                                        </small>
                                                        @if(isset($absence))
                                                            <small class="text-muted d-block mt-1">
                                                                <i class="feather-clock me-1"></i>
                                                                Dernière modification : {{ $absence->updated_at->format('d/m/Y H:i') }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Boutons de navigation entre onglets -->
                                    <div class="nav-buttons">
                                        <button type="button" class="btn btn-outline-secondary" id="prevTabBtn" disabled>
                                            <i class="feather-arrow-left me-2"></i>
                                            Précédent
                                        </button>
                                        
                                        <div class="progress-indicator">
                                            <span id="currentTabIndicator">Général</span>
                                            <div class="progress-steps">
                                                <span class="step-dot active" data-tab="0"></span>
                                                <span class="step-dot" data-tab="1"></span>
                                                <span class="step-dot" data-tab="2"></span>
                                                <span class="step-dot" data-tab="3"></span>
                                                <span class="step-dot" data-tab="4"></span>
                                            </div>
                                            <span>5</span>
                                        </div>

                                        <button type="button" class="btn btn-primary" id="nextTabBtn">
                                            Suivant
                                            <i class="feather-arrow-right ms-2"></i>
                                        </button>

                                        <button type="submit" class="btn btn-success" id="submitBtn" style="display: none;">
                                            <i class="feather-save me-2"></i>
                                            {{ isset($absence) ? 'Mettre à jour' : 'Enregistrer' }}
                                        </button>
                                    </div>

                                    <!-- Note champs obligatoires -->
                                    <div class="text-muted mt-3 text-center">
                                        <small>
                                            <i class="feather-info me-1"></i>
                                            Les champs marqués d'un astérisque (<span class="text-danger">*</span>) sont obligatoires
                                        </small>
                                    </div>
                                </form>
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

    <!-- MODAL TÉLÉCHARGEMENT FICHIER -->
    <div class="modal fade" id="uploadFileModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-upload me-2"></i>
                        Télécharger un justificatif
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Fichier (PDF, JPG, PNG)</label>
                        <input type="file" class="form-control" id="justificatifFile" accept=".pdf,.jpg,.jpeg,.png">
                    </div>
                    <div class="mb-3">
                        <div class="border-dashed rounded p-4 text-center" id="dropZone">
                            <i class="feather-upload-cloud fa-3x text-muted mb-2"></i>
                            <p class="mb-1">Glissez-déposez votre fichier ici</p>
                            <p class="text-muted mb-0">ou cliquez pour parcourir</p>
                        </div>
                    </div>
                    <div id="filePreview" class="alert alert-info" style="display: none;">
                        <i class="feather-file me-2"></i>
                        <span id="fileName"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" id="confirmUploadBtn">
                        <i class="feather-check me-2"></i>
                        Valider
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL DISPONIBILITÉ REMPLAÇANT -->
    <div class="modal fade" id="disponibiliteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-clock me-2"></i>
                        Disponibilités du remplaçant
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="disponibiliteContent">
                        <p class="text-center text-muted py-4">
                            <i class="feather-loader fa-spin me-2"></i>
                            Chargement des disponibilités...
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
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
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();
            
            const tabs = ['#general-tab', '#justification-tab', '#salaire-tab', '#remplacement-tab', '#validation-tab'];
            let currentTabIndex = 0;
            
            // ============ NAVIGATION ENTRE ONGLETS ============
            function updateNavButtons() {
                $('#prevTabBtn').prop('disabled', currentTabIndex === 0);
                
                if (currentTabIndex === tabs.length - 1) {
                    $('#nextTabBtn').hide();
                    $('#submitBtn').show();
                } else {
                    $('#nextTabBtn').show();
                    $('#submitBtn').hide();
                }
                
                // Mettre à jour les indicateurs
                $('.step-dot').removeClass('active');
                $(`.step-dot[data-tab="${currentTabIndex}"]`).addClass('active');
                
                const tabNames = ['Général', 'Justification', 'Salaire', 'Remplacement', 'Validation'];
                $('#currentTabIndicator').text(tabNames[currentTabIndex]);
            }
            
            $('#nextTabBtn').on('click', function() {
                if (currentTabIndex < tabs.length - 1) {
                    currentTabIndex++;
                    $(tabs[currentTabIndex]).tab('show');
                    updateNavButtons();
                }
            });
            
            $('#prevTabBtn').on('click', function() {
                if (currentTabIndex > 0) {
                    currentTabIndex--;
                    $(tabs[currentTabIndex]).tab('show');
                    updateNavButtons();
                }
            });
            
            $('.nav-tabs .nav-link').on('shown.bs.tab', function(e) {
                const target = $(e.target).attr('id');
                currentTabIndex = tabs.indexOf('#' + target.replace('-tab', ''));
                updateNavButtons();
            });
            
            // ============ MISE À JOUR DU RÉCAPITULATIF ============
            function updateRecap() {
                const enseignant = $('select[name="enseignant_id"] option:selected').text();
                $('#recapEnseignant').text(enseignant || 'Non sélectionné');
                
                const type = $('select[name="type_absence"] option:selected').text();
                $('#recapType').text(type || '-');
                
                const date = $('input[name="date_absence"]').val();
                $('#recapDate').text(date || '-');
                
                const heureDebut = $('input[name="heure_debut"]').val() || '--:--';
                const heureFin = $('input[name="heure_fin"]').val() || '--:--';
                $('#recapHeures').text(`${heureDebut} - ${heureFin}`);
                
                const justifiee = $('#justifiee').is(':checked') ? 'Oui' : 'Non';
                $('#recapJustification').text(justifiee);
                
                const retenue = $('#retenue_salaire').is(':checked') ? $('input[name="montant_retenu"]').val() + ' ' + $('select[name="devise_id"] option:selected').text() : 'Aucune';
                $('#recapRetenue').text(retenue || 'Aucune');
                
                const remplacement = $('#remplacement_assure').is(':checked') ? 'Oui' : 'Non';
                $('#recapRemplacement').text(remplacement);
                
                const statut = $('select[name="statut"] option:selected').text();
                $('#recapStatut').text(statut || 'Brouillon');
            }
            
            $('select[name="enseignant_id"], select[name="type_absence"], input[name="date_absence"], input[name="heure_debut"], input[name="heure_fin"], #justifiee, #retenue_salaire, #remplacement_assure, select[name="statut"]').on('change', updateRecap);
            $('input[name="montant_retenu"]').on('input', updateRecap);
            
            updateRecap();
            
            // ============ VALIDATION DES CHAMPS OBLIGATOIRES ============
            function validateOngletGeneral() {
                let isValid = true;
                
                if (!$('select[name="enseignant_id"]').val()) {
                    $('select[name="enseignant_id"]').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('select[name="enseignant_id"]').removeClass('is-invalid').addClass('is-valid');
                }
                
                if (!$('select[name="type_absence"]').val()) {
                    $('select[name="type_absence"]').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('select[name="type_absence"]').removeClass('is-invalid').addClass('is-valid');
                }
                
                if (!$('input[name="date_absence"]').val()) {
                    $('input[name="date_absence"]').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('input[name="date_absence"]').removeClass('is-invalid').addClass('is-valid');
                }
                
                if (!$('select[name="annee_scolaire_id"]').val()) {
                    $('select[name="annee_scolaire_id"]').addClass('is-invalid');
                    isValid = false;
                } else {
                    $('select[name="annee_scolaire_id"]').removeClass('is-invalid').addClass('is-valid');
                }
                
                return isValid;
            }
            
            $('#nextTabBtn').on('click', function(e) {
                if (currentTabIndex === 0 && !validateOngletGeneral()) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'warning',
                        title: 'Champs obligatoires',
                        text: 'Veuillez remplir tous les champs obligatoires de l\'onglet Général.',
                        confirmButtonColor: '#f59e0b'
                    });
                    return false;
                }
            });
            
            // ============ GESTION DES RETENUES SALARIALES ============
            $('#retenue_salaire').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('#montant_retenu, #devise_id, #pourcentage_retenu').prop('disabled', !isChecked);
                
                if (!isChecked) {
                    $('#montant_retenu, #pourcentage_retenu').val('');
                }
            }).trigger('change');
            
            $('#montant_retenu, #pourcentage_retenu').on('input', function() {
                const id = $(this).attr('id');
                if (id === 'montant_retenu' && $(this).val()) {
                    $('#pourcentage_retenu').val('');
                } else if (id === 'pourcentage_retenu' && $(this).val()) {
                    $('#montant_retenu').val('');
                }
            });
            
            // ============ GESTION DU REMPLACEMENT ============
            $('#remplacement_assure').on('change', function() {
                const isChecked = $(this).is(':checked');
                $('#remplacant_id, #checkDisponibiliteBtn').prop('disabled', !isChecked);
            }).trigger('change');
            
            // ============ TÉLÉCHARGEMENT DE FICHIER ============
            $('#uploadFileBtn').on('click', function() {
                const modal = new bootstrap.Modal(document.getElementById('uploadFileModal'));
                modal.show();
            });
            
            // Drag & drop
            const dropZone = $('#dropZone');
            
            dropZone.on('dragover', function(e) {
                e.preventDefault();
                $(this).addClass('bg-light');
            });
            
            dropZone.on('dragleave', function(e) {
                e.preventDefault();
                $(this).removeClass('bg-light');
            });
            
            dropZone.on('drop', function(e) {
                e.preventDefault();
                $(this).removeClass('bg-light');
                
                const files = e.originalEvent.dataTransfer.files;
                if (files.length > 0) {
                    $('#justificatifFile')[0].files = files;
                    $('#fileName').text(files[0].name);
                    $('#filePreview').show();
                }
            });
            
            dropZone.on('click', function() {
                $('#justificatifFile').click();
            });
            
            $('#justificatifFile').on('change', function() {
                if (this.files.length > 0) {
                    $('#fileName').text(this.files[0].name);
                    $('#filePreview').show();
                }
            });
            
            $('#confirmUploadBtn').on('click', function() {
                const file = $('#justificatifFile')[0].files[0];
                if (!file) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Aucun fichier',
                        text: 'Veuillez sélectionner un fichier',
                        confirmButtonColor: '#f59e0b'
                    });
                    return;
                }
                
                // Simuler l'upload (à remplacer par un appel AJAX réel)
                const fakeUrl = 'https://storage.schoolapp.cd/justificatifs/' + file.name;
                $('input[name="document_justificatif_url"]').val(fakeUrl);
                
                bootstrap.Modal.getInstance(document.getElementById('uploadFileModal')).hide();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Fichier téléchargé',
                    text: 'Le justificatif a été ajouté avec succès',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            });
            
            // ============ VÉRIFICATION DISPONIBILITÉ ============
            $('#checkDisponibiliteBtn').on('click', function() {
                const remplacantId = $('#remplacant_id').val();
                const dateAbsence = $('input[name="date_absence"]').val();
                
                if (!remplacantId) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Remplaçant non sélectionné',
                        text: 'Veuillez d\'abord sélectionner un enseignant remplaçant',
                        confirmButtonColor: '#f59e0b'
                    });
                    return;
                }
                
                if (!dateAbsence) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Date non spécifiée',
                        text: 'Veuillez d\'abord sélectionner la date d\'absence',
                        confirmButtonColor: '#f59e0b'
                    });
                    return;
                }
                
                // Simuler une vérification (à remplacer par un appel AJAX réel)
                const modal = new bootstrap.Modal(document.getElementById('disponibiliteModal'));
                $('#disponibiliteContent').html(`
                    <div class="text-center py-4">
                        <div class="mb-3">
                            <i class="feather-check-circle text-success fa-3x"></i>
                        </div>
                        <h5 class="mb-2">Remplaçant disponible</h5>
                        <p class="text-muted mb-3">L'enseignant est disponible pour la date du ${dateAbsence}</p>
                        <div class="alert alert-success">
                            <i class="feather-info me-2"></i>
                            Aucun conflit d'horaire détecté
                        </div>
                    </div>
                `);
                modal.show();
            });
            
            // ============ VALIDATION DU FORMULAIRE ============
            $('#absenceForm').on('submit', function(e) {
                e.preventDefault();
                
                // Valider tous les onglets
                if (!validateOngletGeneral()) {
                    currentTabIndex = 0;
                    $(tabs[0]).tab('show');
                    updateNavButtons();
                    
                    Swal.fire({
                        icon: 'warning',
                        title: 'Formulaire incomplet',
                        text: 'Veuillez remplir tous les champs obligatoires de l\'onglet Général.',
                        confirmButtonColor: '#f59e0b'
                    });
                    return;
                }
                
                // Confirmation avant envoi
                Swal.fire({
                    title: 'Confirmer l\'enregistrement',
                    text: 'Voulez-vous enregistrer cette absence ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, enregistrer',
                    cancelButtonText: 'Annuler',
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Afficher le chargement
                        Swal.fire({
                            title: 'Enregistrement en cours...',
                            text: 'Veuillez patienter',
                            allowOutsideClick: false,
                            didOpen: () => {
                                Swal.showLoading();
                                e.currentTarget.submit();
                            }
                        });
                    }
                });
            });
            
            // ============ RACCOURCIS CLAVIER ============
            $(document).on('keydown', function(e) {
                // Ctrl + Flèche droite pour onglet suivant
                if (e.ctrlKey && e.key === 'ArrowRight') {
                    e.preventDefault();
                    $('#nextTabBtn').click();
                }
                
                // Ctrl + Flèche gauche pour onglet précédent
                if (e.ctrlKey && e.key === 'ArrowLeft') {
                    e.preventDefault();
                    $('#prevTabBtn').click();
                }
                
                // Ctrl + S pour sauvegarder
                if (e.ctrlKey && e.key === 's') {
                    e.preventDefault();
                    $('#submitBtn').click();
                }
                
                // Échap pour fermer les modals
                if (e.key === 'Escape') {
                    $('.modal').modal('hide');
                }
            });
        });
    </script>
@endpush