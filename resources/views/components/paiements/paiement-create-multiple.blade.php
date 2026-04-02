@extends('base')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple de Paiements - SchoolApp RDC
    @else
        Encaissement Multiple - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ✅ SCROLL HORIZONTAL UNIQUEMENT SUR MOBILE - SANS MODIFIER LES AUTRES STYLES */
@media (max-width: 768px) {
    .table-responsive-mobile {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        width: 100%;
    }
    
    .table-responsive-mobile .table-scroll-container {
        min-width: 1000px; /* Force le scroll sur mobile */
    }
}

@media (min-width: 769px) {
    .table-responsive-mobile {
        overflow-x: visible;
        width: 100%;
    }
    
    .table-responsive-mobile .table-scroll-container {
        min-width: auto; /* Comportement normal sur desktop */
    }
}
        /* ===== STYLES PROFESSIONNELS POUR PAIEMENTS ===== */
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
        }

        .avatar-lg {
            width: 60px;
            height: 60px;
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

        .btn-danger {
            background-color: #ef4444;
            border-color: #ef4444;
            color: white;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
            font-size: 0.85rem;
        }

        .table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid #e5e7eb;
            font-size: 0.75rem;
            padding: 0.75rem 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
            vertical-align: middle;
        }

        .table td {
            padding: 0.5rem;
            vertical-align: middle;
            border-top: 1px solid #e5e7eb;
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
            font-size: 0.8rem !important;
            padding: 0.25rem 0.4rem !important;
            height: 32px !important;
            border-radius: 0.25rem !important;
            width: 100% !important;
        }

        /* LARGEURS OPTIMISÉES POUR PAIEMENTS */
        .table-eleve {
            width: 280px;
            min-width: 280px;
        }

        .table-frais {
            width: 250px;
            min-width: 250px;
        }

        .table-montant {
            width: 120px;
            min-width: 120px;
        }

        .table-devise {
            width: 80px;
            min-width: 80px;
        }

        .table-date {
            width: 130px;
            min-width: 130px;
        }

        .table-motif {
            width: 180px;
            min-width: 180px;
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
        }

        .alert-info {
            background-color: #dbeafe;
            border-color: #93c5fd;
            color: #1e40af;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
        }

        .table-scroll-container {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            max-height: 600px;
            overflow-y: auto;
        }

        .table-scroll-container table {
            min-width: 1300px;
        }

        .table-scroll-container::-webkit-scrollbar {
            height: 8px;
            width: 8px;
        }

        .table-scroll-container::-webkit-scrollbar-track {
            background: #f1f1f1;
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
            gap: 0.3rem;
            justify-content: center;
        }

        .btn-action {
            width: 28px;
            height: 28px;
            padding: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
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
            background-color: rgba(16, 185, 129, 0.05);
        }

        .invalid-row {
            background-color: rgba(239, 68, 68, 0.05);
        }

        .invalid-field {
            border-color: #ef4444 !important;
        }

        .valid-field {
            border-color: #10b981 !important;
        }

        .empty-table-message {
            text-align: center;
            padding: 3rem 1rem;
            background-color: #f9fafb;
            color: #6b7280;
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

        .eleve-info-badge {
            background-color: #f0f9ff;
            border-left: 4px solid #0284c7;
            padding: 0.6rem 1rem;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .eleve-nom {
            font-weight: 600;
            color: #0369a1;
        }

        .eleve-classe {
            background-color: #e0f2fe;
            color: #0369a1;
            padding: 0.2rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .eleve-section {
            background-color: #ede9fe;
            color: #6d28d9;
            padding: 0.2rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* ✅ FEEDBACK HORIZONTAL PRINCIPAL */
        .feedback-bar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 1rem 1.5rem;
            margin: 1.5rem 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            color: white;
            width: 100%;
        }

        .feedback-stats {
            display: flex;
            flex-direction: row;
            justify-content: space-around;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            width: 100%;
            margin: 0;
            padding: 0;
        }

        .feedback-stat {
            text-align: center;
            flex: 1 1 0;
            min-width: 100px;
            padding: 0 0.5rem;
            border-right: 1px solid rgba(255, 255, 255, 0.2);
        }

        .feedback-stat:last-child {
            border-right: none;
        }

        .feedback-stat .value {
            font-weight: 700;
            font-size: 1.6rem;
            line-height: 1.2;
            margin-bottom: 0.25rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
            display: block;
            white-space: nowrap;
        }

        .feedback-stat .label {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            opacity: 0.9;
            font-weight: 500;
            display: block;
            white-space: nowrap;
        }

        /* ✅ Styles pour les valeurs en couleurs */
        .feedback-stat .value.text-success {
            color: #a3e635 !important;
        }

        .feedback-stat .value.text-primary {
            color: #93c5fd !important;
        }

        .feedback-stat .value.text-warning {
            color: #fde047 !important;
        }

        .feedback-stat .value.text-info {
            color: #7dd3fc !important;
        }

        .feedback-stat .value.text-danger {
            color: #f87171 !important;
        }

        /* ✅ Responsive pour mobile */
        @media (max-width: 768px) {
            .feedback-stats {
                gap: 0.5rem;
            }

            .feedback-stat {
                min-width: 80px;
                padding: 0 0.25rem;
            }

            .feedback-stat .value {
                font-size: 1.2rem;
            }

            .feedback-stat .label {
                font-size: 0.65rem;
            }
        }

        .montant-cell {
            font-family: 'Courier New', monospace;
            font-weight: 600;
            text-align: right;
        }

        /* Indicateur de frais */
        .frais-montant-indicator {
            font-size: 0.7rem;
            color: #64748b;
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .badge-toutes-classes {
            background-color: #8b5cf6;
            color: white;
            font-size: 0.6rem;
            padding: 2px 6px;
            border-radius: 12px;
            margin-left: 4px;
        }

        /* ✅ STYLES POUR LE FEEDBACK DE SOLDE RESTANT */
        .solde-info {
            font-size: 0.7rem;
            padding: 2px 6px;
            border-radius: 12px;
            background-color: #f3f4f6;
            color: #4b5563;
            display: inline-block;
            margin-top: 4px;
        }

        .solde-info.alerte {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .solde-info.succes {
            background-color: #d1fae5;
            color: #065f46;
        }

        .montant-warning {
            color: #b91c1c;
            font-weight: 600;
        }

        .montant-info {
            color: #0369a1;
            font-weight: 600;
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
                                Modification de Paiements
                                <span class="mode-indicator mode-edition ms-2">{{ count($paiements ?? []) }}
                                    paiement(s)</span>
                            @else
                                Encaissement Multiple
                                <span class="mode-indicator mode-creation ms-2">Nouveaux paiements</span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modifier plusieurs paiements existants
                            @else
                                Enregistrer un ou plusieurs paiements
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.paiements.index') }}">Paiements</a></li>
                        <li class="breadcrumb-item active">{{ isset($isMassEdit) ? 'Modification' : 'Encaissement' }}
                            multiple</li>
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
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title">
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        <i class="feather-edit me-2"></i>Modifier les paiements sélectionnés
                                    @else
                                        Nouvel encaissement
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <a href="{{ route('admin.paiements.index') }}" class="avatar-text avatar-xs bg-warning"
                                        data-bs-toggle="tooltip" title="Retour">
                                        <i class="feather-arrow-left"></i>
                                    </a>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <!-- Messages -->
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4">
                                        <i class="feather-check-circle me-2"></i>{{ session('success') }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                @if ($errors->any())
                                    <div class="alert alert-danger alert-dismissible fade show mb-4">
                                        <i class="feather-alert-triangle me-2"></i>
                                        <strong>Erreurs :</strong>
                                        <ul class="mb-0 mt-2">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                @endif

                                <!-- Mode édition : message d'info -->
                                @if (isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-4">
                                        <i class="feather-info-circle me-2"></i>
                                        <strong>Mode édition</strong> - Vous modifiez {{ count($paiements ?? []) }}
                                        paiement(s)
                                    </div>
                                @endif

                                <!-- Formulaire principal -->
                                <form id="multiplePaiementsForm" method="POST"
                                    action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.paiements.update.multiple') : route('admin.paiements.store.multiple') }}">
                                    @csrf
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        @method('PUT')
                                    @endif

                                    <!-- Champs cachés globaux -->
                                    <input type="hidden" name="etablissement_id" id="etablissement_id_input"
                                        value="">
                                    <input type="hidden" name="annee_scolaire_id" id="annee_scolaire_id_input"
                                        value="">

                                    <!-- Informations générales (mode création seulement) -->
                                    @if (!isset($isMassEdit))
                                        <div class="row g-3 mb-4">
                                            <div class="col-md-6">
                                                <label class="form-label required-field">Établissement</label>
                                                <select name="etablissement_id" class="form-select" required
                                                    id="etablissement_select">
                                                    <option value="">-- Sélectionner un établissement --</option>
                                                    @foreach ($etablissements as $etab)
                                                        <option value="{{ $etab->id }}"
                                                            {{ old('etablissement_id', $etablissementId ?? '') == $etab->id ? 'selected' : '' }}>
                                                            {{ $etab->nom }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label required-field">Année scolaire</label>
                                                <select name="annee_scolaire_id" class="form-select" required
                                                    id="annee_select">
                                                    <option value="">-- Sélectionner une année --</option>
                                                    @foreach ($academicYears as $year)
                                                        <option value="{{ $year->id }}"
                                                            {{ old('annee_scolaire_id', $currentAcademicYear->id ?? '') == $year->id ? 'selected' : '' }}>
                                                            {{ $year->annee_scolaire ?? $year->annee }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                    @endif

                                    <!-- En-tête du tableau -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0 pt-2 pb-2">
                                                @if (isset($isMassEdit) && $isMassEdit)
                                                    <i class="feather-edit me-2"></i>Paiements à modifier
                                                @else
                                                    Saisie des paiements
                                                @endif
                                            </h6>
                                        </div>
                                        @if (!isset($isMassEdit))
                                            <button type="button" class="btn btn-success btn-sm" id="addPaiementBtn">
                                                <i class="feather-plus me-2"></i> Ajouter un paiement
                                            </button>
                                        @endif
                                    </div>

                                   <!-- Tableau des paiements -->
<div class="table-responsive-mobile">
    <div class="table-scroll-container">
        <table class="table table-bordered mb-0" id="paiementsTable">
            <thead>
                <tr>
                    <th class="table-eleve">Élève *</th>
                    <th class="table-frais">Frais (Montant) <span
                            class="badge bg-soft-info text-info ms-1">Solde</span></th>
                    <th class="table-montant">Montant *</th>
                    <th class="table-devise">Devise</th>
                    <th class="table-date">Date</th>
                    <th class="table-motif">Motif</th>
                    <th class="table-actions text-center">Actions</th>
                </tr>
            </thead>
            <tbody id="paiementsTableBody">
                <!-- Lignes dynamiques -->
            </tbody>
        </table>

        @if (!isset($isMassEdit))
            <div id="emptyTableMessage" class="empty-table-message pt-3">
                <h6>Aucun paiement saisi</h6>
                <p>Cliquez sur "Ajouter un paiement" pour commencer l'encaissement</p>
            </div>
        @endif
    </div>
</div>

                                    <!-- ✅ FEEDBACK HORIZONTAL PRINCIPAL AVEC DÉTAILS DU FRAIS -->
                                    <div class="alert alert-light border py-2 my-3">
                                        <div class="row text-center g-0 align-items-center">
                                            <!-- Paiements -->
                                            <div class="col-md-2 border-end">
                                                <small class="text-muted">Paiements</small>
                                                <span class="fw-bold d-block text-primary"
                                                    id="feedback-total">{{ isset($isMassEdit) ? count($paiements ?? []) : 0 }}</span>
                                            </div>

                                            <!-- Valides -->
                                            <div class="col-md-2 border-end">
                                                <small class="text-muted">Valides</small>
                                                <span class="fw-bold d-block text-success" id="feedback-valides">0</span>
                                            </div>

                                            <!-- Total du frais sélectionné -->
                                            <div class="col-md-2 border-end" id="feedback-total-frais-container"
                                                style="display: none;">
                                                <small class="text-muted">TOTAL</small>
                                                <span class="fw-bold d-block text-primary"
                                                    id="feedback-total-frais">0</span>
                                                <small class="text-muted" id="feedback-total-devise"></small>
                                            </div>

                                            <!-- Payé du frais sélectionné -->
                                            <div class="col-md-2 border-end" id="feedback-paye-frais-container"
                                                style="display: none;">
                                                <small class="text-muted">PAYÉ</small>
                                                <span class="fw-bold d-block text-success"
                                                    id="feedback-paye-frais">0</span>
                                                <small class="text-muted" id="feedback-paye-devise"></small>
                                            </div>

                                            <!-- Reste du frais sélectionné -->
                                            <div class="col-md-2 border-end" id="feedback-reste-frais-container"
                                                style="display: none;">
                                                <small class="text-muted">RESTE</small>
                                                <span class="fw-bold d-block text-danger"
                                                    id="feedback-reste-frais">0</span>
                                                <small class="text-muted" id="feedback-reste-devise"></small>
                                            </div>

                                            <!-- Statut ou Modifications -->
                                            @if (!isset($isMassEdit))
                                                <div class="col-md-2">
                                                    <small class="text-muted">Statut</small>
                                                    <span class="fw-bold d-block" id="feedback-statut">0/0</span>
                                                </div>
                                            @else
                                                <div class="col-md-2">
                                                    <small class="text-muted">Modifiés</small>
                                                    <span class="fw-bold d-block text-warning"
                                                        id="feedback-modifies">0</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Actions -->
                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-warning" onclick="refreshPage()">
                                            <i class="feather-refresh-cw me-2"></i>Rafraîchir
                                        </button>
                                        <button type="button"
                                            class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}"
                                            onclick="submitPaiementsForm()">
                                            <i class="feather-save me-2"></i>
                                            {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'ENCAISSER' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/container/Footer-page')
        </div>
    </main>

    <!-- MODAL RECHERCHE ÉLÈVE -->
    <div class="modal fade" id="searchEleveModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Rechercher un élève</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <input type="text" id="eleveSearchInput" class="form-control" placeholder="Nom, prénom...">
                        <small class="text-muted">Saisissez au moins 2 caractères</small>
                    </div>
                    <div id="eleveSearchResults" class="list-group" style="max-height: 400px; overflow-y: auto;">
                        <!-- Les résultats s'afficheront ici -->
                    </div>
                    <div id="searchLoading" class="text-center py-3" style="display: none;">
                        <div class="spinner-border text-primary spinner-border-sm" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <span class="ms-2">Recherche en cours...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL APERÇU REÇU (ajouté depuis l'autre vue) -->
    <div class="modal fade" id="recuModal" tabindex="-1" aria-labelledby="recuModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title" id="recuModalLabel">
                        <i class="feather-printer me-2 text-info"></i>
                        Aperçu des reçus de paiement
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" id="recuModalContent"
                    style="background-color: #f8f9fa; max-height: 80vh; overflow-y: auto;">
                    <div class="text-center py-5">
                        <div class="spinner-border text-info" role="status">
                            <span class="visually-hidden">Chargement...</span>
                        </div>
                        <p class="mt-2 text-muted">Génération des reçus en cours...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-2"></i>Fermer
                    </button>
                    <button type="button" class="btn btn-info" id="imprimerRecusBtn">
                        <i class="feather-printer me-2"></i>Imprimer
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
    // ============================================
    // VARIABLES GLOBALES
    // ============================================
    window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    window.rowCounter = 0;
    window.currentRowId = null;

    window.isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
    window.isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

    // ✅ Données des frais
    window.fraisData = [
        @foreach ($frais as $f)
            {
                id: {{ $f->id }},
                designation: '{{ $f->designation }}',
                montant: {{ $f->montant }},
                devise_id: {{ $f->devise_id }},
                classe_id: {{ $f->classe_id ?? 'null' }},
                classe_nom: '{{ $f->classe->nom ?? 'Toutes classes' }}',
                devise_code: '{{ $f->devise->code ?? 'FC' }}'
            },
        @endforeach
    ];

    window.elevePaiementsInfo = {};
    window.elevesList = @json($eleves ?? []);
    window.eleveSoldeCache = {};

    @if (isset($isMassEdit) && $isMassEdit && isset($paiements))
        window.editPaiementsData = @json($paiements);
    @endif

    // ============================================
    // INITIALISATION
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        // Tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        @if (isset($etablissementId) && $etablissementId)
            const etablissementSelect = document.getElementById('etablissement_select');
            if (etablissementSelect) {
                etablissementSelect.value = '{{ $etablissementId }}';
                document.getElementById('etablissement_id_input').value = '{{ $etablissementId }}';
            }
        @endif

        if (window.isEditMode) {
            loadEditPaiementsData();
            const addBtn = document.getElementById('addPaiementBtn');
            if (addBtn) addBtn.style.display = 'none';
        } else {
            const tbody = document.getElementById('paiementsTableBody');
            if (tbody) tbody.innerHTML = '';
            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'block';
        }

        updateFeedback();

        const addBtn = document.getElementById('addPaiementBtn');
        if (addBtn) {
            addBtn.addEventListener('click', function() {
                addNewPaiementRow();
            });
        }

        const etabSelect = document.getElementById('etablissement_select');
        const anneeSelect = document.getElementById('annee_select');

        if (etabSelect) {
            etabSelect.addEventListener('change', function() {
                document.getElementById('etablissement_id_input').value = this.value;
            });
        }

        if (anneeSelect) {
            anneeSelect.addEventListener('change', function() {
                document.getElementById('annee_scolaire_id_input').value = this.value;
            });
        }

        // Recherche d'élève
        const searchInput = document.getElementById('eleveSearchInput');
        let searchTimeout;

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                const search = this.value.trim();

                if (search.length < 2) {
                    document.getElementById('eleveSearchResults').innerHTML = '';
                    return;
                }

                document.getElementById('searchLoading').style.display = 'block';
                document.getElementById('eleveSearchResults').innerHTML = '';

                searchTimeout = setTimeout(() => {
                    rechercherElevesAvecSoldes(search);
                }, 500);
            });
        }

        // ✅ Fonction pour imprimer depuis le modal
        $('#imprimerRecusBtn').on('click', function() {
            const printContent = $('#recuModalContent').html();
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Reçus de paiement</title>
                        <style>
                            body { font-family: 'Courier New', monospace; padding: 20px; }
                            .recu { max-width: 80mm; margin: 0 auto 20px; page-break-after: always; }
                            .recu:last-child { page-break-after: auto; }
                        </style>
                    </head>
                    <body>
                        ${printContent}
                    </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        });
    });

    // ============================================
    // RECHERCHER ÉLÈVES
    // ============================================
    async function rechercherElevesAvecSoldes(search) {
        try {
            const results = window.elevesList.filter(e =>
                e.inscription?.nom_complet_eleve?.toLowerCase().includes(search.toLowerCase())
            ).slice(0, 15);

            if (results.length === 0) {
                document.getElementById('eleveSearchResults').innerHTML =
                    '<div class="list-group-item text-muted">Aucun résultat</div>';
                document.getElementById('searchLoading').style.display = 'none';
                return;
            }

            let html = '';
            for (const eleve of results) {
                const nom = eleve.inscription?.nom_complet_eleve || 'N/A';
                const classe = eleve.classe?.nom || '';
                const section = eleve.classe?.section?.nom_section || '';

                html += `
                    <a href="#" class="list-group-item list-group-item-action" 
                       onclick="selectEleve('${eleve.id}', '${nom.replace(/'/g, "\\'")}', '${classe.replace(/'/g, "\\'")}', '${section.replace(/'/g, "\\'")}', '${eleve.classe?.id || ''}'); return false;">
                        <div>
                            <strong>${nom}</strong>
                            <div>
                                <span class="badge bg-soft-info text-info">${classe}</span>
                                ${section ? `<span class="badge bg-soft-info text-info ms-1">${section}</span>` : ''}
                            </div>
                        </div>
                    </a>
                `;
            }

            document.getElementById('eleveSearchResults').innerHTML = html;
            document.getElementById('searchLoading').style.display = 'none';

        } catch (error) {
            console.error('Erreur recherche:', error);
            document.getElementById('eleveSearchResults').innerHTML =
                '<div class="list-group-item text-danger">Erreur lors de la recherche</div>';
            document.getElementById('searchLoading').style.display = 'none';
        }
    }

    // ============================================
    // CHARGER LES INFOS D'UN ÉLÈVE (CORRIGÉE - AVEC TOUS LES FRAIS)
    // ============================================
    async function chargerInfosPaiementEleve(eleveId) {
        if (!eleveId) return;

        try {
            console.log('🟢 Chargement des infos pour élève ID:', eleveId);
            const response = await fetch(`/admin/paiements/eleve-info/${eleveId}`);
            const data = await response.json();

            console.log('🟢 Données reçues:', data);

            if (data.success) {
                // ✅ S'assurer que tous les frais sont inclus, même ceux payés
                const fraisAvecReste = data.frais_restants || [];
                
                // ✅ Pour chaque frais dans fraisData, vérifier s'il existe dans frais_restants
                // Si non, c'est un frais complètement payé (reste = 0)
                const tousLesFrais = window.fraisData.map(f => {
                    const fraisPaye = fraisAvecReste.find(fr => fr.id == f.id);
                    if (fraisPaye) {
                        return fraisPaye;
                    } else {
                        // ✅ Frais complètement payé (reste = 0)
                        return {
                            id: f.id,
                            designation: f.designation,
                            montant_total: f.montant,
                            reste: 0,
                            paye: f.montant,
                            devise_code: f.devise_code
                        };
                    }
                });
                
                console.log('🟢 Tous les frais (avec ceux payés):', tousLesFrais);

                // ✅ Stocker les données
                window.elevePaiementsInfo[eleveId] = tousLesFrais;
                window.eleveSoldeCache[eleveId] = tousLesFrais;

                // ✅ Mettre à jour toutes les lignes de cet élève
                mettreAJourSoldesFraisPourEleve(eleveId);

                return tousLesFrais;
            } else {
                console.log('🔴 Erreur: données non success');
            }
        } catch (error) {
            console.error('🔴 Erreur chargement infos:', error);
        }
        return [];
    }

    // ============================================
    // METTRE À JOUR LES SOLDES
    // ============================================
    function mettreAJourSoldesFraisPourEleve(eleveId) {
        const rows = document.querySelectorAll('#paiementsTableBody tr[data-classe-id]');

        rows.forEach(row => {
            if (row.getAttribute('data-eleve-id') === eleveId) {
                const fraisSelect = row.querySelector('.paiement-frais-select');
                if (fraisSelect) {
                    mettreAJourSoldesOptions(fraisSelect, eleveId);
                }
            }
        });
    }

    // ============================================
    // METTRE À JOUR LES OPTIONS AVEC SOLDES (CORRIGÉE)
    // ============================================
    function mettreAJourSoldesOptions(selectElement, eleveId) {
        if (!selectElement) return;

        const options = selectElement.options;
        const tousLesFrais = window.elevePaiementsInfo[eleveId] || [];

        console.log('🟢 Mise à jour des options pour élève', eleveId, tousLesFrais);

        for (let i = 0; i < options.length; i++) {
            const option = options[i];
            const fraisId = option.value;

            if (fraisId) {
                const fraisInfo = tousLesFrais.find(f => f.id == fraisId);

                if (fraisInfo) {
                    // ✅ Mettre à jour tous les datasets
                    option.dataset.reste = fraisInfo.reste;
                    option.dataset.total = fraisInfo.montant_total;
                    option.dataset.paye = fraisInfo.paye || 0;
                    option.dataset.deviseCode = fraisInfo.devise_code;

                    // Mettre à jour le texte de l'option
                    const texteOriginal = option.text.split(' |')[0];
                    const resteText = fraisInfo.reste > 0 ? `Reste: ${fraisInfo.reste}` : 'COMPLET';
                    option.text = `${texteOriginal} | Total: ${fraisInfo.montant_total} ${fraisInfo.devise_code} | ${resteText}`;

                    console.log(`🟢 Option ${fraisId} mise à jour:`, {
                        reste: fraisInfo.reste,
                        total: fraisInfo.montant_total,
                        paye: fraisInfo.paye || 0
                    });
                } else {
                    // ✅ Si pas d'info, initialiser avec le montant total
                    const montantTotal = parseFloat(option.dataset.montant || '0');
                    option.dataset.reste = montantTotal;
                    option.dataset.paye = 0;
                    option.dataset.total = montantTotal;
                }
            }
        }

        // ✅ Forcer la mise à jour des champs si un frais est déjà sélectionné
        if (selectElement.value) {
            const row = selectElement.closest('tr');
            if (row) {
                updateFraisFields(selectElement, row.id);
            }
        }
    }

    // ============================================
    // FILTRER LES FRAIS PAR CLASSE (SANS SÉLECTION AUTOMATIQUE)
    // ============================================
    function filtrerFraisParClasse(selectElement, classeId) {
        const options = selectElement.options;
        let visibleCount = 0;
        
        console.log('🟢 Filtrage des frais pour classe:', classeId);

        for (let i = 0; i < options.length; i++) {
            const option = options[i];
            const fraisClasseId = option.getAttribute('data-classe-id');

            if (fraisClasseId === classeId || fraisClasseId === 'null' || fraisClasseId === '') {
                option.style.display = '';
                option.disabled = false;
                visibleCount++;
                console.log(`🟢 Option visible: ${option.text}`);
            } else {
                option.style.display = 'none';
                option.disabled = true;
            }
        }

        // ✅ On NE sélectionne PAS automatiquement le premier frais
        selectElement.value = '';
        
        console.log('🟢 Nombre de frais visibles:', visibleCount);
        
        return visibleCount;
    }

    // ============================================
    // AJOUTER UNE LIGNE (MODE CRÉATION)
    // ============================================
    function addNewPaiementRow() {
        if (window.isEditMode) return null;

        const tbody = document.getElementById('paiementsTableBody');
        const rowId = `paiement-${++window.rowCounter}`;
        const index = window.rowCounter;

        const emptyMessage = document.getElementById('emptyTableMessage');
        if (emptyMessage) emptyMessage.style.display = 'none';

        // ✅ CONSTRUIRE LES OPTIONS DE FRAIS
        let fraisOptions = '<option value="">-- Choisir un frais --</option>';
        @foreach ($frais as $f)
            @php
                $classeId = $f->classe_id ?? 'null';
                $classeNom = $f->classe->nom ?? 'Toutes classes';
            @endphp
            fraisOptions += `<option value="{{ $f->id }}" 
                data-devise="{{ $f->devise_id }}" 
                data-classe-id="{{ $classeId }}"
                data-montant="{{ $f->montant }}"
                data-designation="{{ $f->designation }}"
                data-devise-code="{{ $f->devise->code ?? 'FC' }}">
                {{ $f->designation }} | Total: {{ number_format($f->montant, 0, ',', ' ') }} {{ $f->devise->code ?? 'FC' }}
            </option>`;
        @endforeach

        const row = document.createElement('tr');
        row.id = rowId;
        row.className = 'fade-in';

        row.innerHTML = `
            <td>
                <div class="d-flex align-items-center gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="openEleveSearch('${rowId}')">
                        <i class="feather-search me-1"></i>Chercher
                    </button>
                    <span id="eleve-display-${rowId}" class="text-muted">Aucun élève sélectionné</span>
                </div>
                <input type="hidden" name="paiements[${index}][eleve_id]" id="eleve-id-${rowId}" required>
            </td>
            
            <td>
                <select class="form-select form-select-xs paiement-frais-select" 
                        name="paiements[${index}][frais_id]" 
                        onchange="updateFraisFields(this, '${rowId}')">
                    ${fraisOptions}
                </select>
                <div class="frais-montant-indicator" id="frais-info-${rowId}"></div>
            </td>
            
            <td>
                <input type="number" class="form-control form-control-xs paiement-montant-input" 
                       name="paiements[${index}][montant_paye]" value="" 
                       min="1" step="1" required onchange="verifierMontantDepassement(this, '${rowId}'); updateRowValidation('${rowId}');">
            </td>
            
            <td>
                <select class="form-select form-select-xs paiement-devise-select" name="paiements[${index}][devise_id]" required>
                    @foreach ($devises as $d)
                        <option value="{{ $d->id }}">{{ $d->code }}</option>
                    @endforeach
                </select>
            </td>
            
            <td>
                <input type="date" class="form-control form-control-xs paiement-date-input" 
                       name="paiements[${index}][date_paiement]" value="{{ date('Y-m-d') }}">
            </td>
            
            <td>
                <input type="text" class="form-control form-control-xs paiement-motif-input" 
                       name="paiements[${index}][motif]" placeholder="Motif...">
            </td>
            
            <td class="text-center">
                <div class="action-buttons">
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

        const fraisSelect = row.querySelector('.paiement-frais-select');
        if (fraisSelect) {
            for (let i = 0; i < fraisSelect.options.length; i++) {
                fraisSelect.options[i].style.display = 'none';
                fraisSelect.options[i].disabled = true;
            }
        }

        updateFeedback();
        return rowId;
    }

    // ============================================
    // METTRE À JOUR LES CHAMPS DE FRAIS - AVEC FEEDBACK DANS LA BARRE
    // ============================================
    function updateFraisFields(select, rowId) {
        const selected = select.options[select.selectedIndex];
        const row = document.getElementById(rowId);

        const deviseSelect = row.querySelector('.paiement-devise-select');
        const motifInput = row.querySelector('.paiement-motif-input');

        if (!selected || !selected.value) {
            // Cacher les conteneurs de feedback si aucun frais sélectionné
            document.getElementById('feedback-total-frais-container').style.display = 'none';
            document.getElementById('feedback-paye-frais-container').style.display = 'none';
            document.getElementById('feedback-reste-frais-container').style.display = 'none';
            return;
        }

        // ✅ Récupérer les données du frais sélectionné
        const deviseId = selected.dataset.devise;
        const montantTotal = parseFloat(selected.dataset.montant || '0');
        const deviseCode = selected.dataset.deviseCode || 'FC';
        const designation = selected.dataset.designation || '';

        // ✅ Utiliser les données mises à jour
        const resteAPayer = selected.dataset.reste ? parseFloat(selected.dataset.reste) : montantTotal;
        const paye = selected.dataset.paye ? parseFloat(selected.dataset.paye) : (montantTotal - resteAPayer);

        console.log('🟢 updateFraisFields - Données utilisées:', {
            montantTotal,
            resteAPayer,
            paye,
            deviseCode,
            designation
        });

        // ✅ 1. METTRE À JOUR LA DEVISE AUTOMATIQUEMENT
        if (deviseId && deviseSelect) {
            deviseSelect.value = deviseId;
        }

        // ✅ 2. METTRE À JOUR LE MOTIF AVEC LE LIBELLÉ DU FRAIS
        if (motifInput && designation) {
            motifInput.value = designation;
        }

        // ✅ 3. AFFICHER LES DÉTAILS DANS LA BARRE DE FEEDBACK
        document.getElementById('feedback-total-frais').textContent = montantTotal.toLocaleString();
        document.getElementById('feedback-total-devise').textContent = deviseCode;

        document.getElementById('feedback-paye-frais').textContent = paye.toLocaleString();
        document.getElementById('feedback-paye-devise').textContent = deviseCode;

        document.getElementById('feedback-reste-frais').textContent = resteAPayer.toLocaleString();
        document.getElementById('feedback-reste-devise').textContent = deviseCode;

        // Afficher les conteneurs
        document.getElementById('feedback-total-frais-container').style.display = 'block';
        document.getElementById('feedback-paye-frais-container').style.display = 'block';
        document.getElementById('feedback-reste-frais-container').style.display = 'block';

        // ✅ 4. AJOUTER LE TOTAL DANS LE DATASET DU SELECT
        select.dataset.montantTotal = montantTotal;
        select.dataset.resteCalcule = resteAPayer;

        // ✅ 5. Vérifier le montant si déjà saisi
        const montantInput = row.querySelector('.paiement-montant-input');
        if (montantInput && montantInput.value) {
            verifierMontantDepassement(montantInput, rowId);
        }

        updateRowValidation(rowId);
    }

    // ============================================
    // VÉRIFIER LE MONTANT SAISI (CORRIGÉE)
    // ============================================
    function verifierMontantDepassement(input, rowId) {
        const montantSaisi = parseFloat(input.value) || 0;

        const row = document.getElementById(rowId);
        const fraisSelect = row.querySelector('.paiement-frais-select');

        if (!fraisSelect || !fraisSelect.value) {
            input.classList.remove('invalid-field', 'valid-field');
            input.removeAttribute('data-error');
            return true;
        }

        const selectedOption = fraisSelect.options[fraisSelect.selectedIndex];
        const montantTotal = parseFloat(selectedOption?.dataset.montant || '0');
        const resteAPayer = parseFloat(selectedOption?.dataset.reste || montantTotal || '0');
        const deviseCode = selectedOption?.dataset.deviseCode || 'FC';

        input.setAttribute('data-reste', resteAPayer);

        let estValide = true;
        let messageErreur = '';

        // ✅ CAS SPÉCIAL: Frais déjà payé (reste = 0)
        if (resteAPayer === 0) {
            if (montantSaisi === 0) {
                // ✅ Valide - pas de nouveau paiement
                estValide = true;
                input.classList.remove('invalid-field');
                input.classList.add('valid-field');
                input.removeAttribute('data-error');
            } else if (montantSaisi > 0) {
                // ❌ Invalide - on essaie de payer un frais déjà soldé
                estValide = false;
                messageErreur = `Ce frais est déjà entièrement payé (Total: ${montantTotal} ${deviseCode})`;
                input.classList.add('invalid-field');
                input.classList.remove('valid-field');
                input.setAttribute('data-error', 'depassement');
            }
        } 
        // ✅ CAS NORMAL: Il reste un montant à payer
        else if (resteAPayer > 0) {
            if (montantSaisi > 0 && montantSaisi <= resteAPayer) {
                estValide = true;
                input.classList.remove('invalid-field');
                input.classList.add('valid-field');
                input.removeAttribute('data-error');
            } else if (montantSaisi > resteAPayer) {
                estValide = false;
                messageErreur = `Dépassement! Maximum autorisé: ${resteAPayer.toLocaleString()} ${deviseCode}`;
                input.classList.add('invalid-field');
                input.classList.remove('valid-field');
                input.setAttribute('data-error', 'depassement');
            } else {
                // Montant = 0 ou négatif
                estValide = false;
                input.classList.add('invalid-field');
                input.classList.remove('valid-field');
                input.removeAttribute('data-error');
            }
        }

        // Gestion du message d'erreur
        const errorMessageId = `error-${rowId}`;
        let errorDiv = document.getElementById(errorMessageId);

        if (!estValide && messageErreur) {
            if (!errorDiv) {
                errorDiv = document.createElement('div');
                errorDiv.id = errorMessageId;
                errorDiv.className = 'text-danger small mt-1';
                errorDiv.style.fontSize = '0.75rem';
                input.parentNode.appendChild(errorDiv);
            }
            errorDiv.innerHTML = `<i class="feather-alert-circle me-1"></i>${messageErreur}`;
        } else {
            if (errorDiv) {
                errorDiv.remove();
            }
        }

        return estValide;
    }

    // ============================================
    // OUVRIR LA RECHERCHE
    // ============================================
    function openEleveSearch(rowId) {
        window.currentRowId = rowId;
        const modal = new bootstrap.Modal(document.getElementById('searchEleveModal'));

        document.getElementById('eleveSearchInput').value = '';
        document.getElementById('eleveSearchResults').innerHTML = '';

        modal.show();
        setTimeout(() => document.getElementById('eleveSearchInput').focus(), 500);
    }

    // ============================================
    // SÉLECTIONNER UN ÉLÈVE (SANS SÉLECTION AUTOMATIQUE)
    // ============================================
    async function selectEleve(id, nom, classe, section, classeId) {
        if (!window.currentRowId) return;

        document.getElementById(`eleve-id-${window.currentRowId}`).value = id;

        const row = document.getElementById(window.currentRowId);
        if (row) {
            row.setAttribute('data-classe-id', classeId);
            row.setAttribute('data-eleve-id', id);
        }

        let displayText = nom;
        if (classe) displayText += ` - ${classe}`;
        if (section) displayText += ` (${section})`;

        document.getElementById(`eleve-display-${window.currentRowId}`).innerHTML = `
            <span class="eleve-nom">${displayText}</span>
        `;

        // ✅ Charger les informations de paiement de l'élève
        await chargerInfosPaiementEleve(id);

        const fraisSelect = row.querySelector('.paiement-frais-select');
        if (fraisSelect) {
            // ✅ Filtrer les frais par classe (sans sélection automatique)
            const visibleCount = filtrerFraisParClasse(fraisSelect, String(classeId));

            // ✅ Mettre à jour les options avec les soldes
            mettreAJourSoldesOptions(fraisSelect, id);

            if (visibleCount === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'Aucun frais',
                    text: 'Aucun frais disponible pour cette classe',
                    timer: 2000,
                    showConfirmButton: false
                });
            }
            
            // ✅ L'utilisateur devra choisir lui-même le frais
        }

        bootstrap.Modal.getInstance(document.getElementById('searchEleveModal')).hide();

        // ✅ Validation et mise à jour du feedback
        setTimeout(() => {
            validateRow(window.currentRowId);
            updateFeedback();
        }, 300);
    }

    // ============================================
    // VALIDATION D'UNE LIGNE (CORRIGÉE)
    // ============================================
    function validateRow(rowId) {
        const row = document.getElementById(rowId);
        if (!row) return false;

        const eleveInput = row.querySelector('input[name*="[eleve_id]"]');
        const montantInput = row.querySelector('.paiement-montant-input');
        const fraisSelect = row.querySelector('.paiement-frais-select');
        const deviseSelect = row.querySelector('.paiement-devise-select');

        const hasEleve = eleveInput && eleveInput.value;
        const montant = montantInput ? parseFloat(montantInput.value) || 0 : 0;
        const hasFrais = fraisSelect && fraisSelect.value;
        const hasDevise = deviseSelect && deviseSelect.value;

        let montantValide = true;
        let resteAPayer = 0;

        if (hasFrais && fraisSelect) {
            const selectedOption = fraisSelect.options[fraisSelect.selectedIndex];
            resteAPayer = parseFloat(selectedOption?.dataset.reste || selectedOption?.dataset.montant || '0');

            // ✅ CAS 1: Le frais est déjà entièrement payé (reste = 0)
            if (resteAPayer === 0) {
                // Pour qu'un paiement soit valide dans ce cas, il faut que le montant soit exactement 0
                montantValide = (montant === 0);
            } 
            // ✅ CAS 2: Il reste un montant à payer
            else {
                // Le montant doit être > 0 ET <= resteAPayer
                montantValide = (montant > 0 && montant <= resteAPayer);
            }
        }

        // Une ligne est valide si:
        // - Un élève est sélectionné
        // - Un frais est sélectionné
        // - Une devise est sélectionnée
        // - Le montant est valide selon les règles ci-dessus
        const isValid = hasEleve && hasFrais && hasDevise && montantValide;

        // Mise à jour des classes CSS pour le feedback visuel
        if (montantInput) {
            if (montantValide) {
                montantInput.classList.add('valid-field');
                montantInput.classList.remove('invalid-field');
            } else {
                montantInput.classList.add('invalid-field');
                montantInput.classList.remove('valid-field');
            }
        }

        row.classList.toggle('valid-row', isValid);
        row.classList.toggle('invalid-row', !isValid);

        return isValid;
    }

    // ============================================
    // MISE À JOUR DE LA VALIDATION
    // ============================================
    function updateRowValidation(rowId) {
        validateRow(rowId);
        updateFeedback();
    }

    // ============================================
    // MISE À JOUR DU FEEDBACK
    // ============================================
    function updateFeedback() {
        const rows = document.querySelectorAll('#paiementsTableBody tr');
        const total = rows.length;
        let valides = 0;

        rows.forEach(r => {
            if (validateRow(r.id)) valides++;
        });

        document.getElementById('feedback-total').textContent = total;
        document.getElementById('feedback-valides').textContent = valides;

        if (document.getElementById('feedback-statut')) {
            document.getElementById('feedback-statut').textContent = valides + '/' + total;
        }

        if (window.isEditMode) {
            updateModifiedCount();
        }
    }

    // ============================================
    // COMPTER LES MODIFICATIONS
    // ============================================
    function updateModifiedCount() {
        const rows = document.querySelectorAll('#paiementsTableBody tr');
        let modified = 0;

        rows.forEach(row => {
            const montant = row.querySelector('.paiement-montant-input')?.value;
            const motif = row.querySelector('.paiement-motif-input')?.value;
            const frais = row.querySelector('.paiement-frais-select')?.value;
            const idInput = row.querySelector('input[name*="[id]"]');

            if (idInput && window.editPaiementsData) {
                const paiementId = idInput.value;
                const originalData = window.editPaiementsData.find(p => p.id == paiementId);

                if (originalData) {
                    if (montant != originalData.montant_paye ||
                        motif != originalData.motif ||
                        frais != originalData.frais_id) {
                        modified++;
                    }
                }
            }
        });

        const feedbackModified = document.getElementById('feedback-modifies');
        if (feedbackModified) {
            feedbackModified.textContent = modified;
        }
    }

    // ============================================
    // DUPLIQUER UNE LIGNE
    // ============================================
    function duplicateRow(rowId) {
        if (window.isEditMode) return;

        const source = document.getElementById(rowId);
        if (!source) return;

        const newId = addNewPaiementRow();
        const newRow = document.getElementById(newId);

        const fields = [
            '.paiement-frais-select', '.paiement-montant-input',
            '.paiement-devise-select', '.paiement-date-input', '.paiement-motif-input'
        ];

        fields.forEach(sel => {
            const src = source.querySelector(sel);
            const tgt = newRow.querySelector(sel);
            if (src && tgt) tgt.value = src.value;
        });

        const eleveId = source.querySelector('input[name*="[eleve_id]"]')?.value;
        const eleveDisplay = source.querySelector('#eleve-display-' + rowId)?.innerHTML;

        if (eleveId && eleveDisplay) {
            newRow.querySelector(`#eleve-id-${newId}`).value = eleveId;
            newRow.querySelector(`#eleve-display-${newId}`).innerHTML = eleveDisplay;

            const classeId = source.getAttribute('data-classe-id');
            if (classeId) {
                newRow.setAttribute('data-classe-id', classeId);
                newRow.setAttribute('data-eleve-id', eleveId);

                chargerInfosPaiementEleve(eleveId).then(() => {
                    const fraisSelect = newRow.querySelector('.paiement-frais-select');
                    if (fraisSelect) {
                        filtrerFraisParClasse(fraisSelect, classeId);
                        mettreAJourSoldesOptions(fraisSelect, eleveId);
                    }
                });
            }
        }

        validateRow(newId);
        updateFeedback();
    }

    // ============================================
    // SUPPRIMER UNE LIGNE
    // ============================================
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
            title: 'Supprimer ?',
            text: 'Cette ligne sera retirée de la saisie',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            confirmButtonText: 'Supprimer'
        }).then(r => {
            if (r.isConfirmed) {
                document.getElementById(rowId)?.remove();
                updateFeedback();
                if (document.querySelectorAll('#paiementsTableBody tr').length === 0) {
                    document.getElementById('emptyTableMessage').style.display = 'block';

                    // Cacher les conteneurs de feedback si plus de ligne
                    document.getElementById('feedback-total-frais-container').style.display = 'none';
                    document.getElementById('feedback-paye-frais-container').style.display = 'none';
                    document.getElementById('feedback-reste-frais-container').style.display = 'none';
                }
            }
        });
    }

    // ============================================
    // CHARGEMENT MODE ÉDITION
    // ============================================
    function loadEditPaiementsData() {
        const tbody = document.getElementById('paiementsTableBody');
        tbody.innerHTML = '';
        if (window.editPaiementsData?.length) {
            window.editPaiementsData.forEach((paiement, index) => addEditPaiementRow(paiement, index));
        }
        updateFeedback();
    }

    // ============================================
    // AJOUTER UNE LIGNE EN MODE ÉDITION
    // ============================================
    function addEditPaiementRow(paiement, index) {
        const tbody = document.getElementById('paiementsTableBody');
        const rowId = `paiement-${++window.rowCounter}`;
        const row = document.createElement('tr');
        row.id = rowId;
        row.className = 'fade-in';

        row.setAttribute('data-eleve-id', paiement.eleve_id);
        if (paiement.eleve?.classe?.id) {
            row.setAttribute('data-classe-id', paiement.eleve.classe.id);
        }

        const dateValue = paiement.date_paiement ? new Date(paiement.date_paiement).toISOString().split('T')[0] : '';
        const section = paiement.eleve?.classe?.section?.nom_section || '';

        // ✅ CONSTRUIRE LES OPTIONS DE FRAIS
        let fraisOptions = '<option value="">-- Choisir un frais --</option>';
        @foreach ($frais as $f)
            @php
                $classeId = $f->classe_id ?? 'null';
                $classeNom = $f->classe->nom ?? 'Toutes classes';
            @endphp
            fraisOptions += `<option value="{{ $f->id }}" 
                data-devise="{{ $f->devise_id }}" 
                data-classe-id="{{ $classeId }}"
                data-montant="{{ $f->montant }}"
                data-designation="{{ $f->designation }}"
                data-devise-code="{{ $f->devise->code ?? 'FC' }}"
                ${paiement.frais_id == {{ $f->id }} ? 'selected' : ''}>
                {{ $f->designation }} | Total: {{ number_format($f->montant, 0, ',', ' ') }} {{ $f->devise->code ?? 'FC' }}
            </option>`;
        @endforeach

        row.innerHTML = `
            <input type="hidden" name="paiements[${index}][id]" value="${paiement.id || ''}">
            <input type="hidden" name="paiements[${index}][eleve_id]" value="${paiement.eleve_id}">
            
            <td>
                <div class="eleve-info-badge p-2">
                    <span class="eleve-nom">${paiement.eleve?.inscription?.nom_complet_eleve || 'N/A'}</span>
                    ${paiement.eleve?.classe ? `<span class="eleve-classe ms-2">${paiement.eleve.classe.nom}</span>` : ''}
                    ${section ? `<span class="eleve-section ms-2">${section}</span>` : ''}
                </div>
            </td>
            
            <td>
                <select class="form-select form-select-xs paiement-frais-select" 
                        name="paiements[${index}][frais_id]" 
                        onchange="updateFraisFields(this, '${rowId}')">
                    ${fraisOptions}
                </select>
                <div class="frais-montant-indicator" id="frais-info-${rowId}"></div>
            </td>
            
            <td>
                <input type="number" class="form-control form-control-xs paiement-montant-input" 
                       name="paiements[${index}][montant_paye]" value="${paiement.montant_paye}" 
                       min="1" step="1" required onchange="verifierMontantDepassement(this, '${rowId}'); updateRowValidation('${rowId}');">
            </td>
            
            <td>
                <select class="form-select form-select-xs paiement-devise-select" name="paiements[${index}][devise_id]" required>
                    @foreach ($devises as $d)
                        <option value="{{ $d->id }}" ${paiement.devise_id == {{ $d->id }} ? 'selected' : ''}>{{ $d->code }}</option>
                    @endforeach
                </select>
            </td>
            
            <td>
                <input type="date" class="form-control form-control-xs paiement-date-input" 
                       name="paiements[${index}][date_paiement]" value="${dateValue}">
            </td>
            
            <td>
                <input type="text" class="form-control form-control-xs paiement-motif-input" 
                       name="paiements[${index}][motif]" value="${paiement.motif || ''}" 
                       placeholder="Motif...">
            </td>
            
            <td class="text-center">
                <div class="action-buttons">
                    <button type="button" class="btn-action btn-action-info" onclick="showEleveInfo('${rowId}')" title="Voir élève">
                        <i class="feather-user"></i>
                    </button>
                </div>
            </td>
        `;

        tbody.appendChild(row);

        chargerInfosPaiementEleve(paiement.eleve_id).then(() => {
            const fraisSelect = row.querySelector('.paiement-frais-select');
            if (fraisSelect) {
                mettreAJourSoldesOptions(fraisSelect, paiement.eleve_id);
            }
            updateFraisFields(fraisSelect, rowId);
        });

        validateRow(rowId);
    }

    // ============================================
    // SOUMISSION DU FORMULAIRE
    // ============================================
    function submitPaiementsForm() {
        if (!window.isEditMode) {
            const etab = document.getElementById('etablissement_select');
            const annee = document.getElementById('annee_select');

            if (!etab?.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Établissement requis',
                    text: 'Veuillez sélectionner un établissement'
                });
                return;
            }

            if (!annee?.value) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Année scolaire requise',
                    text: 'Veuillez sélectionner une année scolaire'
                });
                return;
            }

            document.getElementById('etablissement_id_input').value = etab.value;
            document.getElementById('annee_scolaire_id_input').value = annee.value;
        }

        const rows = document.querySelectorAll('#paiementsTableBody tr');
        if (rows.length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Aucun paiement',
                text: 'Ajoutez au moins un paiement'
            });
            return;
        }

        let valid = 0;
        let depassements = [];

        rows.forEach(r => {
            const eleveDisplay = r.querySelector('.eleve-nom')?.textContent || 'Élève inconnu';
            const montantInput = r.querySelector('.paiement-montant-input');
            const fraisSelect = r.querySelector('.paiement-frais-select');

            if (fraisSelect && fraisSelect.value && montantInput) {
                const selectedOption = fraisSelect.options[fraisSelect.selectedIndex];
                const resteAPayer = parseFloat(selectedOption?.dataset.reste || selectedOption?.dataset
                    .montant || '0');
                const montantSaisi = parseFloat(montantInput.value) || 0;

                if (resteAPayer === 0 && montantSaisi > 0) {
                    depassements.push(`${eleveDisplay} - Frais déjà payé`);
                    montantInput?.setAttribute('data-error', 'depassement');
                } else if (resteAPayer > 0 && montantSaisi > resteAPayer) {
                    depassements.push(`${eleveDisplay} - Montant > reste (${resteAPayer})`);
                    montantInput?.setAttribute('data-error', 'depassement');
                }
            }

            const estValide = validateRow(r.id);
            if (estValide) valid++;
        });

        if (depassements.length > 0) {
            let messageHtml = '<div class="text-start"><ul class="mb-0">';
            depassements.forEach(d => {
                messageHtml += `<li class="text-danger">${d}</li>`;
            });
            messageHtml += '</ul></div>';

            Swal.fire({
                icon: 'error',
                title: 'Erreurs de validation',
                html: messageHtml,
                confirmButtonText: 'Corriger'
            });
            return;
        }

        if (valid === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Données incomplètes',
                text: 'Vérifiez chaque ligne'
            });
            return;
        }

        if (valid < rows.length) {
            Swal.fire({
                icon: 'warning',
                title: valid + '/' + rows.length + ' valides',
                text: 'Continuer ?',
                showCancelButton: true,
                confirmButtonText: 'Oui'
            }).then(r => {
                if (r.isConfirmed) submitForm();
            });
        } else {
            submitForm();
        }
    }

    // ============================================
    // SOUMISSION AJAX - AVEC SWEETALERT À 3 BOUTONS
    // ============================================
    function submitForm() {
        const form = document.getElementById('multiplePaiementsForm');
        const formData = new FormData(form);

        if (window.isCreateMode) {
            const keys = [];
            for (let p of formData.entries()) {
                if (p[0].startsWith('paiements[')) keys.push(p[0]);
            }
            keys.forEach(k => formData.delete(k));

            document.querySelectorAll('#paiementsTableBody tr').forEach((row, idx) => {
                const eleveId = row.querySelector('input[name*="[eleve_id]"]')?.value;
                if (eleveId) {
                    formData.append(`paiements[${idx}][eleve_id]`, eleveId);

                    const frais = row.querySelector('.paiement-frais-select')?.value;
                    if (frais) formData.append(`paiements[${idx}][frais_id]`, frais);

                    const montant = row.querySelector('.paiement-montant-input')?.value;
                    if (montant) formData.append(`paiements[${idx}][montant_paye]`, montant);

                    const devise = row.querySelector('.paiement-devise-select')?.value;
                    if (devise) formData.append(`paiements[${idx}][devise_id]`, devise);

                    const date = row.querySelector('.paiement-date-input')?.value;
                    if (date) formData.append(`paiements[${idx}][date_paiement]`, date);

                    const motif = row.querySelector('.paiement-motif-input')?.value;
                    if (motif) formData.append(`paiements[${idx}][motif]`, motif);
                }
            });
        }

        Swal.fire({
            title: window.isEditMode ? 'Modification en cours...' : 'Encaissement en cours...',
            text: 'Veuillez patienter',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        fetch(form.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': window.csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(r => r.json())
            .then(d => {
                if (d.success) {
                    Swal.close();

                    // ✅ Récupérer les IDs des paiements créés
                    let paiementIds = [];

                    if (d.data && d.data.batch_id) {
                        if (d.data.paiement_ids && d.data.paiement_ids.length > 0) {
                            paiementIds = d.data.paiement_ids;
                        } else {
                            window.lastBatchId = d.data.batch_id;
                        }
                    } else if (d.data && d.data.paiement_id) {
                        paiementIds = [d.data.paiement_id];
                    } else if (d.paiement_id) {
                        paiementIds = [d.paiement_id];
                    }

                    // ✅ SweetAlert avec 3 boutons personnalisés
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès !',
                        html: `
                            <div class="text-center">
                                <p class="mb-4">${d.message || (window.isEditMode ? 'Paiement(s) modifié(s) avec succès !' : 'Paiement(s) enregistré(s) avec succès !')}</p>
                                <div class="d-flex justify-content-center gap-2" style="flex-wrap: nowrap;">
                                    <button class="btn btn-sm" style="background-color: #3454d1; color: white; border: none; padding: 0.35rem 0.8rem; font-size: 0.8rem; border-radius: 4px; white-space: nowrap; display: inline-flex; align-items: center;" id="swal-liste-btn">
                                        <i class="feather-list me-1" style="font-size: 0.8rem;"></i> Liste
                                    </button>
                                    <button class="btn btn-sm" style="background-color: #3b82f6; color: white; border: none; padding: 0.35rem 0.8rem; font-size: 0.8rem; border-radius: 4px; white-space: nowrap; display: inline-flex; align-items: center;" id="swal-imprimer-btn">
                                        <i class="feather-printer me-1" style="font-size: 0.8rem;"></i> Imprimer
                                    </button>
                                    <button class="btn btn-sm" style="background-color: #10b981; color: white; border: none; padding: 0.35rem 0.8rem; font-size: 0.8rem; border-radius: 4px; white-space: nowrap; display: inline-flex; align-items: center;" id="swal-continuer-btn">
                                        <i class="feather-refresh-cw me-1" style="font-size: 0.8rem;"></i> Continuer
                                    </button>
                                </div>
                            </div>
                        `,
                        showConfirmButton: false,
                        showCancelButton: false,
                        showDenyButton: false,
                        didOpen: () => {
                            // Bouton Liste
                            document.getElementById('swal-liste-btn').addEventListener('click', function() {
                                Swal.close();
                                window.location.href = '{{ route('admin.paiements.index') }}';
                            });

                            // Bouton Imprimer
                            document.getElementById('swal-imprimer-btn').addEventListener('click', function() {
                                Swal.close();

                                if (paiementIds.length === 0) {
                                    Swal.fire({
                                        icon: 'warning',
                                        title: 'Attention',
                                        text: 'Aucun paiement à imprimer'
                                    });
                                    return;
                                }

                                $('#recuModalLabel').html(`
                                    <i class="feather-printer me-2 text-info"></i>
                                    Aperçu des reçus (${paiementIds.length} paiement(s))
                                `);

                                const modal = new bootstrap.Modal(document.getElementById('recuModal'));
                                modal.show();

                                $.ajax({
                                    url: '{{ route('admin.paiements.recus.multiple') }}',
                                    method: 'POST',
                                    data: {
                                        ids: paiementIds.join(','),
                                        _token: window.csrfToken,
                                        preview: true
                                    },
                                    success: function(response) {
                                        $('#recuModalContent').html(response);
                                    },
                                    error: function() {
                                        $('#recuModalContent').html(`
                                            <div class="alert alert-danger m-3">
                                                <i class="feather-alert-triangle me-2"></i>
                                                Erreur lors du chargement des reçus
                                            </div>
                                        `);
                                    }
                                });
                            });

                            // Bouton Continuer
                            document.getElementById('swal-continuer-btn').addEventListener('click', function() {
                                Swal.close();
                                window.location.reload();
                            });
                        }
                    });
                } else {
                    let msg = d.message || 'Erreur';
                    if (d.errors) {
                        msg = '<ul>' + Object.values(d.errors).flat().map(e => `<li>${e}</li>`).join('') + '</ul>';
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
                    text: 'Une erreur technique est survenue'
                });
            });
    }

    // ============================================
    // AFFICHER INFO ÉLÈVE
    // ============================================
    function showEleveInfo(rowId) {
        const row = document.getElementById(rowId);
        const eleveId = row.querySelector('input[name*="[eleve_id]"]')?.value;

        if (!eleveId) {
            Swal.fire({
                icon: 'info',
                title: 'Info',
                text: 'Aucun élève sélectionné'
            });
            return;
        }

        fetch(`/admin/paiements/eleve-info/${eleveId}`)
            .then(r => r.json())
            .then(data => {
                if (data.success) {
                    let fraisHtml = '';
                    data.frais_restants?.forEach(f => {
                        fraisHtml += `<div class="d-flex justify-content-between border-bottom py-1">
                            <span>${f.designation}</span>
                            <span class="fw-bold text-warning">${f.reste_formate}</span>
                        </div>`;
                    });

                    Swal.fire({
                        title: data.eleve.nom,
                        html: `
                            <div class="text-start">
                                <p><strong>Matricule:</strong> ${data.eleve.matricule}</p>
                                <p><strong>Classe:</strong> ${data.eleve.classe}</p>
                                <hr>
                                <h6>Soldes restants:</h6>
                                ${fraisHtml || '<p class="text-muted">Aucun frais impayé</p>'}
                            </div>
                        `,
                        confirmButtonText: 'OK'
                    });
                }
            });
    }

    // Fonction de rafraîchissement avec confirmation
    function refreshPage() {
        // Vérifier s'il y a des données dans le formulaire
        const rows = document.querySelectorAll('#paiementsTableBody tr');
        if (rows.length > 0) {
            // Si des données sont présentes, demander confirmation
            Swal.fire({
                title: 'Rafraîchir le formulaire ?',
                text: 'Toutes les données non enregistrées seront perdues.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Oui, rafraîchir',
                cancelButtonText: 'Annuler'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            });
        } else {
            // Si aucune donnée, rafraîchir directement
            window.location.reload();
        }
    }
</script>
@endpush
