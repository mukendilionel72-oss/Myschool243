{{-- resources/views/components/evaluations/form-evaluation/form-multiples-evalations.blade.php --}}

@extends('base')

@section('title')
    {{ isset($isMassEdit) && $isMassEdit ? 'Modification multiple d\'évaluations' : 'Création multiple d\'évaluations' }}
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        .form-control-xs, .form-select-xs {
            font-size: 0.7rem !important;
            padding: 0.15rem 0.3rem !important;
            height: 26px !important;
            line-height: 1.2 !important;
            border-radius: 0.25rem !important;
            width: 100% !important;
        }

        /* ========== TABLE RESPONSIVE - SCROLL HORIZONTAL ========== */
        .table-responsive-wrapper {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
            border-radius: 0.375rem;
        }

        .table-scroll-container {
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
            max-height: 550px;
            overflow-y: auto;
            background: #fff;
        }

        .table-scroll-container table {
            margin-bottom: 0;
            width: 100%;
            min-width: 900px;
        }

        .table-scroll-container thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f9fafb;
            box-shadow: 0 2px 2px -1px rgba(0, 0, 0, 0.1);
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
        }

        .table td {
            padding: 0.4rem;
            vertical-align: middle;
            border-top: 1px solid #e5e7eb;
            white-space: normal;
            word-break: break-word;
        }

        /* Colonnes avec largeurs spécifiques */
        .table th:first-child,
        .table td:first-child {
            width: 45px;
            text-align: center;
        }

        .table th:nth-child(2),
        .table td:nth-child(2) {
            min-width: 200px;
        }

        .table th:nth-child(3),
        .table td:nth-child(3) {
            min-width: 200px;
        }

        .table th:nth-child(4),
        .table td:nth-child(4) {
            min-width: 150px;
        }

        .table th:nth-child(5),
        .table td:nth-child(5) {
            min-width: 150px;
        }

        .table th:last-child,
        .table td:last-child {
            width: 100px;
            text-align: center;
        }

        /* Responsive - sur petits écrans, le scroll horizontal apparaît */
        @media (max-width: 768px) {
            .table-scroll-container table {
                min-width: 700px;
            }
            
            .table th,
            .table td {
                font-size: 0.7rem;
                padding: 0.3rem;
            }
            
            .table th:nth-child(2),
            .table td:nth-child(2) {
                min-width: 160px;
            }
            
            .table th:nth-child(3),
            .table td:nth-child(3),
            .table th:nth-child(4),
            .table td:nth-child(4),
            .table th:nth-child(5),
            .table td:nth-child(5) {
                min-width: 120px;
            }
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

        .btn-action {
            width: 24px;
            height: 24px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            border-radius: 0.25rem;
            border: none;
            transition: all 0.2s;
            cursor: pointer;
        }

        .btn-action:hover {
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .btn-action-info {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .btn-action-duplicate {
            background-color: #d1fae5;
            color: #065f46;
        }

        .btn-action-delete {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .required-field::after {
            content: " *";
            color: #ef4444;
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

        .empty-table-message {
            text-align: center;
            padding: 3rem 1rem;
            background-color: #f9fafb;
            border-radius: 0.375rem;
            color: #6b7280;
        }

        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .school-badge {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        /* Feedback panel - HORIZONTAL */
        .feedback-panel-bottom {
            background: #f8f9fa;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            margin-top: 1rem;
            border: 1px solid #e5e7eb;
        }

        .feedback-stats {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            align-items: center;
        }

        .feedback-stat-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .feedback-stat-label {
            font-size: 0.75rem;
            color: #6b7280;
        }

        .feedback-stat-value {
            font-weight: bold;
            font-size: 1rem;
        }

        .feedback-stat-value.total {
            color: #3454d1;
        }

        .feedback-stat-value.valid {
            color: #10b981;
        }

        .feedback-stat-value.invalid {
            color: #ef4444;
        }

        .feedback-info {
            text-align: center;
            margin-top: 0.5rem;
            padding-top: 0.5rem;
            border-top: 1px solid #e5e7eb;
        }

        /* Modal Tabs Styles */
        .modal-tabs .modal-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom: none;
        }

        .modal-tabs .modal-header .btn-close {
            filter: brightness(0) invert(1);
        }

        .modal-tabs .modal-header .modal-title {
            color: white;
        }

        .modal-tabs .nav-tabs {
            border-bottom: 1px solid #e5e7eb;
            margin-bottom: 1.5rem;
        }

        .modal-tabs .nav-tabs .nav-link {
            border: none;
            color: #6b7280;
            padding: 0.5rem 1rem;
            font-weight: 500;
            transition: all 0.3s;
            background: transparent;
        }

        .modal-tabs .nav-tabs .nav-link:hover {
            color: #667eea;
            border-bottom: 2px solid #667eea;
        }

        .modal-tabs .nav-tabs .nav-link.active {
            color: #667eea;
            background: transparent;
            border-bottom: 2px solid #667eea;
        }

        .modal-tabs .tab-content {
            min-height: 280px;
        }

        .modal-tabs .tab-pane {
            display: none;
        }

        .modal-tabs .tab-pane.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        .form-section-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e5e7eb;
        }

        .info-message {
            background-color: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        /* Scrollbar personnalisée */
        .table-responsive-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        .table-responsive-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .table-responsive-wrapper::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .table-responsive-wrapper::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .table-scroll-container::-webkit-scrollbar {
            width: 6px;
        }

        .table-scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }

        .table-scroll-container::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 3px;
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
                                Modification multiple d'évaluations
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ $evaluations->count() }})
                                </span>
                            @else
                                Création multiple d'évaluations
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-plus-circle me-1"></i> MODE CRÉATION
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if(isset($isMassEdit) && $isMassEdit)
                                Modifier les informations des évaluations sélectionnées
                            @else
                                Créer une ou plusieurs évaluations en une seule fois
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.evaluations.index') }}">Évaluations</a></li>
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
                                        <i class="feather-edit me-2"></i>Formulaire de modification multiple
                                    @else
                                        <i class="feather-plus-circle me-2"></i>Formulaire de création multiple
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <a href="{{ route('admin.evaluations.index') }}" class="avatar-text avatar-xs bg-warning">
                                            <i class="feather-arrow-left"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                @if(session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4">
                                        <i class="feather-check-circle me-2"></i>
                                        {{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show mb-4">
                                        <i class="feather-alert-triangle me-2"></i>
                                        <ul class="mb-0 mt-2">
                                            @foreach($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <div class="school-badge pb-4">
                                    <i class="feather-home"></i>
                                    Établissement: <strong>{{ $etablissementNom ?? 'Chargement...' }}</strong>
                                </div>

                                <form id="multipleEvaluationForm" method="POST"
                                      action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.evaluations.update.multiple') : route('admin.evaluations.store.multiple') }}">
                                    @csrf
                                    @if(isset($isMassEdit) && $isMassEdit)
                                        @method('PUT')
                                    @endif

                                    <input type="hidden" name="etablissement_id" id="etablissementIdInput" value="{{ $etablissementId ?? '' }}">

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">
                                                <i class="feather-file-text me-2"></i>
                                                Liste des évaluations
                                            </h6>
                                        </div>
                                        @if(!isset($isMassEdit) || !$isMassEdit)
                                            <button type="button" class="btn btn-success btn-sm" onclick="addNewEvaluationRow()">
                                                <i class="feather-plus me-2"></i> Ajouter
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Tableau avec wrapper responsive pour scroll horizontal -->
                                    <div class="table-responsive-wrapper">
                                        <div class="table-scroll-container">
                                            <table class="table table-bordered mb-0" id="evaluationsTable">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 45px;">#</th>
                                                        <th>Titre *</th>
                                                        <th>Classe *</th>
                                                        <th>Matière *</th>
                                                        <th>Type *</th>
                                                        <th style="width: 100px;">Actions</th>
                                                     </tr>
                                                </thead>
                                                <tbody id="evaluationsTableBody">
                                                    @if(isset($isMassEdit) && $isMassEdit && isset($evaluations))
                                                        @foreach($evaluations as $index => $evaluation)
                                                            @php
                                                                $dateFormatted = $evaluation->date_evaluation instanceof \Carbon\Carbon 
                                                                    ? $evaluation->date_evaluation->format('Y-m-d') 
                                                                    : date('Y-m-d', strtotime($evaluation->date_evaluation));
                                                                $classeNomComplet = $evaluation->classe?->nom_complet ?? $evaluation->classe?->nom ?? 'N/A';
                                                            @endphp
                                                            <tr id="eval-row-{{ $index }}" class="evaluation-row"
                                                                data-date="{{ $dateFormatted }}"
                                                                data-note-max="{{ $evaluation->note_max }}"
                                                                data-active="{{ $evaluation->active ? '1' : '0' }}"
                                                                data-semestre-id="{{ $evaluation->semestre_id ?? '' }}"
                                                                data-periode-id="{{ $evaluation->periode_id ?? '' }}"
                                                                data-trimestre-id="{{ $evaluation->trimestre_id ?? '' }}">
                                                                <td class="text-center row-number">{{ $index + 1 }}</td>
                                                                <td>
                                                                    <input type="hidden" name="evaluations[{{ $index }}][id]" value="{{ $evaluation->id }}">
                                                                    <input type="text" class="form-control form-control-xs eval-titre-input" 
                                                                           value="{{ $evaluation->titre }}" placeholder="Titre" required>
                                                                </td>
                                                                <td>
                                                                    <select class="form-select form-select-xs eval-classe-select" required>
                                                                        <option value="">-- Sélectionner --</option>
                                                                        @foreach($classes ?? [] as $classe)
                                                                            <option value="{{ $classe->id }}" {{ $evaluation->classe_id == $classe->id ? 'selected' : '' }}>
                                                                                {{ $classe->nom_complet ?? $classe->nom }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-select form-select-xs eval-matiere-select" required>
                                                                        <option value="">-- Sélectionner --</option>
                                                                        @foreach($matieres ?? [] as $matiere)
                                                                            <option value="{{ $matiere->id }}" {{ $evaluation->matiere_id == $matiere->id ? 'selected' : '' }}>
                                                                                {{ $matiere->nom }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select class="form-select form-select-xs eval-type-select" required>
                                                                        <option value="">-- Sélectionner --</option>
                                                                        @foreach($typesEvaluation ?? [] as $type)
                                                                            <option value="{{ $type->id }}" {{ $evaluation->type_evaluation_id == $type->id ? 'selected' : '' }}>
                                                                                {{ $type->nom }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>
                                                                <td class="text-center">
                                                                    <div class="action-buttons d-flex justify-content-center gap-1">
                                                                        <button type="button" class="btn-action btn-action-info" 
                                                                                onclick="openDetailsModal(this)" title="Détails supplémentaires">
                                                                            <i class="feather-calendar"></i>
                                                                        </button>
                                                                        <button type="button" class="btn-action btn-action-duplicate" 
                                                                                onclick="duplicateEvaluationRow(this)" title="Dupliquer">
                                                                            <i class="feather-copy"></i>
                                                                        </button>
                                                                        @if(!isset($isMassEdit))
                                                                            <button type="button" class="btn-action btn-action-delete" 
                                                                                    onclick="removeEvaluationRow(this)" title="Supprimer">
                                                                                <i class="feather-trash-2"></i>
                                                                            </button>
                                                                        @endif
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    @endif
                                                </tbody>
                                            </table>

                                            @if(!isset($isMassEdit) || !$isMassEdit)
                                                <div id="emptyTableMessage" class="empty-table-message" 
                                                     style="display: {{ isset($evaluations) && $evaluations->count() > 0 ? 'none' : 'block' }}">
                                                    <i class="feather-file-text fa-3x mb-3"></i>
                                                    <h6>Aucune évaluation</h6>
                                                    <p class="text-muted">Cliquez sur "Ajouter" pour créer une évaluation</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>


                                  <!-- Feedback panel HORIZONTAL -->
<div class="alert alert-light border py-2 my-3">
    <div class="row text-center g-0">
        <div class="col-md-4 border-end">
            <small class="text-muted">Total évaluations</small>
            <span class="fw-bold text-primary d-block" id="totalCount">0</span>
        </div>
        <div class="col-md-4 border-end">
            <small class="text-muted">Complètes</small>
            <span class="fw-bold text-success d-block" id="validCount">0</span>
        </div>
        <div class="col-md-4">
            <small class="text-muted">Incomplètes</small>
            <span class="fw-bold text-danger d-block" id="invalidCount">0</span>
        </div>
    </div>
    <div class="text-center mt-2">
        <small class="text-muted">
            <i class="feather-info me-1"></i>
            Une évaluation est complète si tous les champs sont remplis (Titre, Classe, Matière, Type, Date, Note max)
        </small>
    </div>
</div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="button" class="btn btn-{{ isset($isMassEdit) && $isMassEdit ? 'primary' : 'success' }}" onclick="submitEvaluationForm()">
                                            <i class="feather-save me-2"></i>
                                            {{ isset($isMassEdit) && $isMassEdit ? 'METTRE À JOUR' : 'CRÉER' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>

    <!-- MODAL avec onglets horizontaux pour les champs supplémentaires -->
    <div class="modal fade modal-tabs" id="detailsModal" tabindex="-1" data-bs-backdrop="static">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="feather-calendar me-2"></i>
                        Détails supplémentaires de l'évaluation
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="info-message">
                        <i class="feather-info me-2"></i>
                        <small>Les informations de base (Titre, Classe, Matière, Type) sont déjà définies dans le tableau.</small>
                    </div>

                    <!-- Onglets horizontaux -->
                    <ul class="nav nav-tabs" id="detailsTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="dates-tab" data-bs-toggle="tab" data-bs-target="#dates" type="button" role="tab">
                                <i class="feather-calendar me-1"></i> Dates & Notes
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="periodes-tab" data-bs-toggle="tab" data-bs-target="#periodes" type="button" role="tab">
                                <i class="feather-layers me-1"></i> Périodes académiques
                            </button>
                        </li>
                    </ul>

                    <div class="tab-content mt-3">
                        <!-- Onglet 1: Dates et notes -->
                        <div class="tab-pane active" id="dates" role="tabpanel">
                            <div class="form-section-title">
                                <i class="feather-calendar me-2"></i>Dates et notation
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label required-field">Date de l'évaluation</label>
                                    <input type="date" class="form-control" id="modalDate" required>
                                    <small class="text-muted">Format: AAAA-MM-JJ</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label required-field">Note maximale</label>
                                    <input type="number" class="form-control" id="modalNoteMax" value="20" step="0.5" min="0" max="100" required>
                                    <small class="text-muted">Valeur maximale de l'évaluation (ex: 20, 10, 30)</small>
                                </div>
                                <div class="col-12">
                                    <div class="form-check mt-2">
                                        <input type="checkbox" class="form-check-input" id="modalActive" checked>
                                        <label class="form-check-label" for="modalActive">
                                            <i class="feather-check-circle text-success me-1"></i>
                                            Activer cette évaluation (visible par les élèves et parents)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet 2: Périodes académiques -->
                        <div class="tab-pane" id="periodes" role="tabpanel">
                            <div class="form-section-title">
                                <i class="feather-layers me-2"></i>Périodes académiques
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Semestre</label>
                                    <select class="form-select" id="modalSemestre">
                                        <option value="">-- Non défini --</option>
                                        @foreach($semestres ?? [] as $semestre)
                                            <option value="{{ $semestre->id }}">{{ $semestre->nom }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Optionnel - permet de rattacher l'évaluation à un semestre</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Période scolaire</label>
                                    <select class="form-select" id="modalPeriode">
                                        <option value="">-- Non définie --</option>
                                        @foreach($periodes ?? [] as $periode)
                                            <option value="{{ $periode->id }}">{{ $periode->periode ?? $periode->nom ?? 'Période' }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Optionnel - période de l'année scolaire (P1, P2, etc.)</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Trimestre</label>
                                    <select class="form-select" id="modalTrimestre">
                                        <option value="">-- Non défini --</option>
                                        @foreach($trimestres ?? [] as $trimestre)
                                            <option value="{{ $trimestre->id }}">{{ $trimestre->nom }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted">Optionnel - trimestre de l'année scolaire</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-primary" onclick="saveDetails()">Enregistrer</button>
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
        let isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        let modalInstance = null;
        let currentRow = null;
        
        // Données des listes déroulantes avec nom complet pour les classes
        const classesList = @json($classes->map(function($classe) {
            return [
                'id' => $classe->id,
                'nom_complet' => $classe->nom_complet ?? $classe->nom
            ];
        }));
        const matieresList = @json($matieres ?? []);
        const typesList = @json($typesEvaluation ?? []);
        const semestresList = @json($semestres ?? []);
        const periodesList = @json($periodes ?? []);
        const trimestresList = @json($trimestres ?? []);

        document.addEventListener('DOMContentLoaded', function() {
            modalInstance = new bootstrap.Modal(document.getElementById('detailsModal'));
            
            if (isEditMode) {
                updateIndices();
                updateFeedback();
            } else {
                if (document.querySelectorAll('#evaluationsTableBody tr').length === 0) {
                    document.getElementById('emptyTableMessage').style.display = 'block';
                }
                updateFeedback();
            }
            
            document.querySelectorAll('#evaluationsTableBody tr').forEach(row => {
                addValidationListeners(row);
                validateEvaluationRow(row);
            });
        });

        function addNewEvaluationRow() {
            if (isEditMode) return null;
            
            const tbody = document.getElementById('evaluationsTableBody');
            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';
            
            const rowCount = tbody.children.length;
            const rowId = `new-eval-${Date.now()}-${rowCounter++}`;
            
            const classesOptions = generateOptions(classesList, 'id', 'nom_complet');
            const matieresOptions = generateOptions(matieresList, 'id', 'nom');
            const typesOptions = generateOptions(typesList, 'id', 'nom');
            
            const today = new Date().toISOString().split('T')[0];
            
            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'evaluation-row fade-in';
            row.setAttribute('data-date', today);
            row.setAttribute('data-note-max', '20');
            row.setAttribute('data-active', '1');
            row.setAttribute('data-semestre-id', '');
            row.setAttribute('data-periode-id', '');
            row.setAttribute('data-trimestre-id', '');
            
            row.innerHTML = `
                <td class="text-center row-number">${rowCount + 1}</td>
                <td><input type="text" class="form-control form-control-xs eval-titre-input" placeholder="Titre de l'évaluation" required></td>
                <td><select class="form-select form-select-xs eval-classe-select" required>${classesOptions}</select></td>
                <td><select class="form-select form-select-xs eval-matiere-select" required>${matieresOptions}</select></td>
                <td><select class="form-select form-select-xs eval-type-select" required>${typesOptions}</select></td>
                <td class="text-center">
                    <div class="action-buttons d-flex justify-content-center gap-1">
                        <button type="button" class="btn-action btn-action-info" onclick="openDetailsModal(this)" title="Détails supplémentaires">
                            <i class="feather-calendar"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateEvaluationRow(this)" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeEvaluationRow(this)" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;
            
            tbody.appendChild(row);
            addValidationListeners(row);
            validateEvaluationRow(row);
            updateIndices();
            updateFeedback();
        }

        function openDetailsModal(button) {
            currentRow = button.closest('tr');
            if (!currentRow) return;
            
            document.getElementById('modalDate').value = currentRow.getAttribute('data-date') || '';
            document.getElementById('modalNoteMax').value = currentRow.getAttribute('data-note-max') || '20';
            document.getElementById('modalActive').checked = currentRow.getAttribute('data-active') === '1';
            document.getElementById('modalSemestre').value = currentRow.getAttribute('data-semestre-id') || '';
            document.getElementById('modalPeriode').value = currentRow.getAttribute('data-periode-id') || '';
            document.getElementById('modalTrimestre').value = currentRow.getAttribute('data-trimestre-id') || '';
            
            modalInstance.show();
        }

        function saveDetails() {
            if (!currentRow) return;
            
            const date = document.getElementById('modalDate').value;
            const noteMax = document.getElementById('modalNoteMax').value;
            const active = document.getElementById('modalActive').checked;
            const semestreId = document.getElementById('modalSemestre').value;
            const periodeId = document.getElementById('modalPeriode').value;
            const trimestreId = document.getElementById('modalTrimestre').value;
            
            if (!date) {
                Swal.fire({ icon: 'warning', title: 'Champ requis', text: 'La date est obligatoire' });
                return;
            }
            if (!noteMax || noteMax <= 0 || noteMax > 100) {
                Swal.fire({ icon: 'warning', title: 'Note invalide', text: 'La note maximale doit être comprise entre 0 et 100' });
                return;
            }
            
            currentRow.setAttribute('data-date', date);
            currentRow.setAttribute('data-note-max', noteMax);
            currentRow.setAttribute('data-active', active ? '1' : '0');
            currentRow.setAttribute('data-semestre-id', semestreId || '');
            currentRow.setAttribute('data-periode-id', periodeId || '');
            currentRow.setAttribute('data-trimestre-id', trimestreId || '');
            
            modalInstance.hide();
            validateEvaluationRow(currentRow);
            updateFeedback();
            
            Swal.fire({
                icon: 'success',
                title: 'Enregistré',
                text: 'Les modifications ont été sauvegardées',
                timer: 1500,
                showConfirmButton: false
            });
        }

        function generateOptions(list, valueKey, labelKey, selectedValue = null) {
            let options = '<option value="">-- Sélectionner --</option>';
            list.forEach(item => {
                const selected = selectedValue == item[valueKey] ? 'selected' : '';
                options += `<option value="${item[valueKey]}" ${selected}>${escapeHtml(item[labelKey])}</option>`;
            });
            return options;
        }

        function addValidationListeners(row) {
            const inputs = row.querySelectorAll('input.eval-titre-input, select.eval-classe-select, select.eval-matiere-select, select.eval-type-select');
            inputs.forEach(input => {
                input.removeEventListener('change', () => validateEvaluationRow(row));
                input.removeEventListener('keyup', () => validateEvaluationRow(row));
                input.addEventListener('change', () => validateEvaluationRow(row));
                input.addEventListener('keyup', () => validateEvaluationRow(row));
            });
        }

        function validateEvaluationRow(row) {
            if (!row) return false;
            
            const titre = row.querySelector('.eval-titre-input')?.value?.trim();
            const classe = row.querySelector('.eval-classe-select')?.value;
            const matiere = row.querySelector('.eval-matiere-select')?.value;
            const type = row.querySelector('.eval-type-select')?.value;
            const date = row.getAttribute('data-date');
            const noteMax = row.getAttribute('data-note-max');
            
            let isValid = !!(titre && classe && matiere && type && date && noteMax && parseFloat(noteMax) > 0);
            
            const fields = [
                row.querySelector('.eval-titre-input'),
                row.querySelector('.eval-classe-select'),
                row.querySelector('.eval-matiere-select'),
                row.querySelector('.eval-type-select')
            ];
            
            fields.forEach(field => {
                if (field) {
                    const value = field.value?.trim();
                    if (!value) {
                        field.classList.add('invalid-field');
                        field.classList.remove('valid-field');
                    } else {
                        field.classList.remove('invalid-field');
                        field.classList.add('valid-field');
                    }
                }
            });
            
            row.classList.toggle('valid-row', isValid);
            row.classList.toggle('invalid-row', !isValid);
            return isValid;
        }

        function validateAllEvaluations() {
            const rows = document.querySelectorAll('#evaluationsTableBody tr');
            let validCount = 0, totalRows = rows.length;
            rows.forEach(row => {
                if (validateEvaluationRow(row)) validCount++;
            });
            return { validCount, totalRows, invalidCount: totalRows - validCount };
        }

        function updateFeedback() {
            const v = validateAllEvaluations();
            document.getElementById('totalCount').textContent = v.totalRows;
            document.getElementById('validCount').textContent = v.validCount;
            document.getElementById('invalidCount').textContent = v.invalidCount;
            
            const panel = document.getElementById('feedbackPanel');
            if (v.totalRows > 0) {
                panel.style.display = 'block';
            } else {
                panel.style.display = 'none';
            }
        }

        function updateIndices() {
            const rows = document.querySelectorAll('#evaluationsTableBody tr');
            rows.forEach((row, idx) => {
                const indexCell = row.querySelector('.row-number');
                if (indexCell) indexCell.textContent = idx + 1;
            });
        }

        function duplicateEvaluationRow(button) {
            if (isEditMode) return;
            const sourceRow = button.closest('tr');
            if (!sourceRow) return;
            
            const tbody = document.getElementById('evaluationsTableBody');
            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';
            
            const newRow = sourceRow.cloneNode(true);
            newRow.id = `dup-eval-${Date.now()}-${rowCounter++}`;
            newRow.setAttribute('data-date', sourceRow.getAttribute('data-date'));
            newRow.setAttribute('data-note-max', sourceRow.getAttribute('data-note-max'));
            newRow.setAttribute('data-active', sourceRow.getAttribute('data-active'));
            newRow.setAttribute('data-semestre-id', sourceRow.getAttribute('data-semestre-id') || '');
            newRow.setAttribute('data-periode-id', sourceRow.getAttribute('data-periode-id') || '');
            newRow.setAttribute('data-trimestre-id', sourceRow.getAttribute('data-trimestre-id') || '');
            
            const inputs = newRow.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.classList.remove('valid-field', 'invalid-field');
            });
            
            newRow.querySelectorAll('input[type="hidden"]').forEach(h => h.remove());
            
            const titreInput = newRow.querySelector('.eval-titre-input');
            if (titreInput && titreInput.value) {
                titreInput.value = titreInput.value + ' (Copie)';
            }
            
            tbody.appendChild(newRow);
            addValidationListeners(newRow);
            validateEvaluationRow(newRow);
            updateIndices();
            updateFeedback();
        }

        function removeEvaluationRow(button) {
            if (isEditMode) return;
            const row = button.closest('tr');
            if (!row) return;
            
            Swal.fire({
                title: 'Confirmer',
                text: 'Supprimer cette évaluation ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Supprimer'
            }).then(result => {
                if (result.isConfirmed) {
                    row.remove();
                    updateIndices();
                    updateFeedback();
                    
                    if (document.querySelectorAll('#evaluationsTableBody tr').length === 0) {
                        const emptyMessage = document.getElementById('emptyTableMessage');
                        if (emptyMessage) emptyMessage.style.display = 'block';
                    }
                }
            });
        }

        function collectFormData() {
            const rows = document.querySelectorAll('#evaluationsTableBody tr');
            const evaluations = [];
            
            rows.forEach((row, index) => {
                const titre = row.querySelector('.eval-titre-input')?.value?.trim();
                const classeId = row.querySelector('.eval-classe-select')?.value;
                const matiereId = row.querySelector('.eval-matiere-select')?.value;
                const typeId = row.querySelector('.eval-type-select')?.value;
                const date = row.getAttribute('data-date');
                const noteMax = row.getAttribute('data-note-max');
                const active = row.getAttribute('data-active') === '1';
                const semestreId = row.getAttribute('data-semestre-id');
                const periodeId = row.getAttribute('data-periode-id');
                const trimestreId = row.getAttribute('data-trimestre-id');
                
                if (titre && classeId && matiereId && typeId && date && noteMax) {
                    const evalData = {
                        titre: titre,
                        classe_id: parseInt(classeId),
                        matiere_id: parseInt(matiereId),
                        type_evaluation_id: parseInt(typeId),
                        date_evaluation: date,
                        note_max: parseFloat(noteMax),
                        active: active
                    };
                    
                    if (semestreId && semestreId !== '') evalData.semestre_id = parseInt(semestreId);
                    if (periodeId && periodeId !== '') evalData.periode_id = parseInt(periodeId);
                    if (trimestreId && trimestreId !== '') evalData.trimestre_id = parseInt(trimestreId);
                    
                    const hiddenId = row.querySelector('input[type="hidden"][name*="[id]"]');
                    if (hiddenId && hiddenId.value) evalData.id = parseInt(hiddenId.value);
                    
                    evaluations.push(evalData);
                }
            });
            
            return evaluations;
        }

        function submitEvaluationForm() {
            const v = validateAllEvaluations();
            if (v.totalRows === 0) {
                Swal.fire({ icon: 'warning', title: 'Aucune évaluation', text: 'Ajoutez au moins une évaluation' });
                return;
            }
            
            if (v.validCount === 0) {
                Swal.fire({ icon: 'warning', title: 'Formulaire incomplet', text: 'Veuillez remplir tous les champs obligatoires' });
                return;
            }
            
            if (v.validCount < v.totalRows) {
                Swal.fire({
                    icon: 'warning', title: 'Attention',
                    text: `${v.validCount}/${v.totalRows} évaluation(s) valide(s). Voulez-vous continuer ?`,
                    showCancelButton: true, confirmButtonText: 'Oui, continuer'
                }).then(result => { if (result.isConfirmed) submitForm(); });
                return;
            }
            
            submitForm();
        }
        
        function submitForm() {
            const etablissementId = document.getElementById('etablissementIdInput').value;
            const evaluations = collectFormData();
            
            if (evaluations.length === 0) {
                Swal.fire({ icon: 'warning', title: 'Aucune donnée', text: 'Aucune évaluation valide à sauvegarder' });
                return;
            }
            
            const formData = new FormData();
            formData.append('etablissement_id', etablissementId);
            formData.append('evaluations', JSON.stringify(evaluations));
            
            const url = isEditMode ? '{{ route("admin.evaluations.update.multiple") }}' : '{{ route("admin.evaluations.store.multiple") }}';
            const method = isEditMode ? 'PUT' : 'POST';
            formData.append('_method', method);
            
            Swal.fire({
                title: isEditMode ? 'Modification...' : 'Création...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                showConfirmButton: false,
                didOpen: () => Swal.showLoading()
            });
            
            fetch(url, {
                method: 'POST',
                body: formData,
                headers: { 
                    'X-CSRF-TOKEN': csrfToken, 
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({ icon: 'success', title: 'Succès', text: data.message, confirmButtonText: 'OK' })
                        .then(() => { window.location.href = '{{ route("admin.evaluations.index") }}'; });
                } else {
                    let message = data.message || 'Erreur';
                    if (data.errors) {
                        message = '<ul class="text-start">';
                        for (const [key, value] of Object.entries(data.errors)) {
                            message += `<li>${value}</li>`;
                        }
                        message += '</ul>';
                    }
                    Swal.fire({ icon: 'error', title: 'Erreur', html: message });
                }
            })
            .catch(error => {
                console.error('Erreur:', error);
                Swal.fire({ icon: 'error', title: 'Erreur', text: 'Une erreur technique est survenue' });
            });
        }

        function escapeHtml(str) {
            if (!str) return '';
            return str.replace(/[&<>]/g, function(m) {
                if (m === '&') return '&amp;';
                if (m === '<') return '&lt;';
                if (m === '>') return '&gt;';
                return m;
            });
        }
    </script>
@endpush