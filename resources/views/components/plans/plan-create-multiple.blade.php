@extends('base-super-admin')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple des Plans - {{ $plateforme->nom ?? 'EduConnect RDC' }}
    @else
        Création Multiple des Plans - {{ $plateforme->nom ?? 'EduConnect RDC' }}
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* Styles pour les onglets des modules */
        .module-tabs {
            border-bottom: 1px solid #e5e7eb;
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .module-tabs .nav-link {
            color: #6b7280;
            padding: 0.6rem 1rem;
            font-size: 0.8rem;
            border: none;
            border-bottom: 2px solid transparent;
            white-space: nowrap;
        }

        .module-tabs .nav-link:hover {
            border-color: #e5e7eb;
            color: #3454d1;
        }

        .module-tabs .nav-link.active {
            color: #3454d1;
            border-bottom-color: #3454d1;
            background-color: transparent;
        }

        .module-tabs .nav-link .badge {
            font-size: 0.65rem;
            margin-left: 0.5rem;
        }

        /* Styles pour les cartes des fonctionnalités */
        .module-feature-card {
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            cursor: pointer;
        }

        .module-feature-card:hover {
            border-color: #8b5cf6;
            box-shadow: 0 2px 8px rgba(139, 92, 246, 0.1);
            transform: translateY(-2px);
        }

        .module-feature-card .card-body {
            padding: 0.75rem;
        }

        .module-feature-card .form-check {
            min-height: auto;
        }

        .module-feature-card .form-check-input:checked {
            background-color: #8b5cf6;
            border-color: #8b5cf6;
        }

        .module-feature-card .form-check-input:checked+.form-check-label {
            color: #8b5cf6;
            font-weight: 600;
        }

        /* Animation pour les cartes */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .module-feature-card {
            animation: fadeInUp 0.3s ease-out;
        }

        /* Scroll pour les onglets si trop nombreux */
        .module-tabs {
            overflow-x: auto;
            flex-wrap: nowrap;
            white-space: nowrap;
            scrollbar-width: thin;
        }

        .module-tabs::-webkit-scrollbar {
            height: 4px;
        }

        .module-tabs::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .module-tabs::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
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

        .bg-primary {
            background-color: #3454d1;
            color: white;
        }

        .bg-purple {
            background-color: #8b5cf6;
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

        .nav-tabs .nav-link {
            border: 1px solid transparent;
            color: #6b7280;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: white;
            border-color: #e5e7eb #e5e7eb #fff;
        }

        .form-label {
            font-weight: 500;
            color: #374151;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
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
            color: white;
        }

        .btn-success {
            background-color: #10b981;
            color: white;
        }

        .table th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            font-size: 0.7rem;
            padding: 0.5rem 0.4rem;
            text-transform: uppercase;
        }

        .table td {
            padding: 0.4rem;
            vertical-align: middle;
        }

        .table-scroll-container {
            overflow-x: auto;
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            max-height: 500px;
            overflow-y: auto;
        }

        .table-scroll-container thead th {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #f9fafb;
        }

        .action-buttons {
            display: flex;
            gap: 0.2rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-action {
            width: 28px;
            height: 28px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            border-radius: 0.25rem;
            border: 1px solid transparent;
            cursor: pointer;
        }

        .btn-action-modules {
            background-color: #8b5cf6;
            color: white;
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
            background-color: rgba(16, 185, 129, 0.05) !important;
        }

        .invalid-field {
            border-color: #dc3545 !important;
        }

        .empty-table-message {
            text-align: center;
            padding: 3rem 1rem;
            background-color: #f9fafb;
            color: #6b7280;
        }

        .code-auto-generated {
            background-color: #f3f4f6;
        }

        .modal-body-scroll {
            max-height: 70vh;
            overflow-y: auto;
        }

        /* Styles pour les modes de paiement */
        .payment-method-card {
            transition: all 0.2s ease;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            cursor: pointer;
            background-color: #f9fafb;
        }

        .payment-method-card:hover {
            border-color: #10b981;
            background-color: #f0fdf4;
        }

        .payment-method-card.selected {
            border-color: #10b981;
            background-color: #f0fdf4;
        }

        .payment-method-card .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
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
                                Modification Multiple des Plans
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION
                                </span>
                            @else
                                Création Multiple des Plans
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> MODE CRÉATION
                                </span>
                            @endif
                        </h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.plans.index') }}">Plans</a>
                        </li>
                        <li class="breadcrumb-item active">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modification multiple
                            @else
                                Création multiple
                            @endif
                        </li>
                    </ul>
                </div>
            </div>

            <div class="main-content">
                <div class="row">
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-{{ isset($isMassEdit) ? 'edit' : 'layers' }} me-2"></i>
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        Formulaire de modification multiple
                                    @else
                                        Formulaire de création multiple
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour">
                                            <a href="{{ route('dashboard.super-admin.plans.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                @if (session('success'))
                                    <div class="alert alert-success alert-dismissible fade show mb-4">
                                        <i class="feather-check-circle me-2"></i> {{ session('success') }}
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
                                        <i class="feather-edit-3 me-2"></i>
                                        <strong>Mode édition</strong> - Modification de <strong>{{ count($plans ?? []) }}
                                            plan(s)</strong>
                                    </div>
                                @endif

                                <ul class="nav nav-tabs" id="plansTabs" role="tablist">
                                    <li class="nav-item">
                                        <button class="nav-link active" id="plans-tab" data-bs-toggle="tab"
                                            data-bs-target="#plans" type="button">
                                            <i class="feather-{{ isset($isMassEdit) ? 'edit' : 'layers' }} me-2"></i>
                                            @if (isset($isMassEdit))
                                                Liste des plans
                                            @else
                                                Informations des plans
                                            @endif
                                        </button>
                                    </li>
                                </ul>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="plans">
                                        <form id="multiplePlansForm" method="POST"
                                            action="{{ isset($isMassEdit) ? route('dashboard.super-admin.plans.update.multiple') : route('dashboard.super-admin.plans.store.multiple') }}">
                                            @csrf
                                            @if (isset($isMassEdit))
                                                @method('PUT')
                                            @endif

                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div>
                                                    <h6 class="mb-0">
                                                        @if (isset($isMassEdit))
                                                            <i class="feather-edit me-2"></i>Liste des plans
                                                        @else
                                                            <i class="feather-layers me-2"></i>Informations des plans
                                                        @endif
                                                    </h6>
                                                </div>
                                                @if (!isset($isMassEdit))
                                                    <button type="button" class="btn btn-success btn-sm"
                                                        onclick="window.addNewPlanRow()">
                                                        <i class="feather-plus me-2"></i> Ajouter un plan
                                                    </button>
                                                @endif
                                            </div>

                                            <div class="table-scroll-container">
                                                <table class="table table-bordered mb-0" id="plansTable">
                                                    <thead>
                                                        <tr>
                                                            <th style="min-width: 120px">Code Plan</th>
                                                            <th style="min-width: 150px">Nom Plan <span
                                                                    class="text-danger">*</span></th>
                                                            <th style="min-width: 100px">Prix Mensuel <span
                                                                    class="text-danger">*</span></th>
                                                            <th style="min-width: 100px">Devise <span
                                                                    class="text-danger">*</span></th>
                                                            <th style="min-width: 130px">Support <span
                                                                    class="text-danger">*</span></th>
                                                            <th style="min-width: 80px">Statut</th>
                                                            <th style="min-width: 200px" class="text-center">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="plansTableBody">
                                                        @if (!isset($isMassEdit))
                                                        @endif
                                                    </tbody>
                                                </table>
                                                @if (!isset($isMassEdit))
                                                    <div id="emptyTableMessage" class="empty-table-message">
                                                        <i class="feather-layers fs-40 d-block mb-2"></i>
                                                        <h6>Aucun plan ajouté</h6>
                                                        <p>Cliquez sur "Ajouter un plan" pour commencer</p>
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="alert alert-light border py-2 my-3">
                                                <div class="row text-center g-0">
                                                    <div class="col-md-4 border-end">
                                                        <small class="text-muted">Plans</small>
                                                        <span class="fw-bold text-primary d-block"
                                                            id="feedback-total">0</span>
                                                    </div>
                                                    <div class="col-md-4 border-end">
                                                        <small class="text-muted">Valides</small>
                                                        <span class="fw-bold text-success d-block"
                                                            id="feedback-valides">0</span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <small class="text-muted">Statut</small>
                                                        <span class="fw-bold d-block" id="formStatus">Prêt</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>

                                        <div class="d-flex justify-content-end mt-4">
                                            <button type="button"
                                                class="btn btn-{{ isset($isMassEdit) ? 'primary' : 'success' }}"
                                                onclick="submitPlansForm()">
                                                <i class="feather-save me-2"></i>
                                                {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER LES PLANS' }}
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('Home/home-page/Super-admin/footer/Footer-page')
            @include('Home/container/Theme-Customizer')
        </div>
    </main>

    <!-- Modal informations optionnelles -->
    <div class="modal fade" id="extraInfoModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header py-2 bg-light">
                    <h6 class="modal-title"><i class="feather-info me-2 text-primary"></i>Informations optionnelles</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <input type="hidden" id="currentPlanRowId">

                    <!-- Onglets -->
                    <ul class="nav nav-tabs px-3 pt-2" id="extraInfoTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab"
                                data-bs-target="#general" type="button" role="tab">
                                <i class="feather-settings me-1"></i> Général
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="pricing-tab" data-bs-toggle="tab" data-bs-target="#pricing"
                                type="button" role="tab">
                                <i class="feather-dollar-sign me-1"></i> Tarifs
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="limits-tab" data-bs-toggle="tab" data-bs-target="#limits"
                                type="button" role="tab">
                                <i class="feather-bar-chart-2 me-1"></i> Limitations
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="display-tab" data-bs-toggle="tab" data-bs-target="#display"
                                type="button" role="tab">
                                <i class="feather-eye me-1"></i> Affichage
                            </button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link" id="payment-tab" data-bs-toggle="tab" data-bs-target="#payment"
                                type="button" role="tab">
                                <i class="feather-credit-card me-1"></i> Paiement
                            </button>
                        </li>
                    </ul>

                    <!-- Contenu des onglets avec hauteur limitée -->
                    <div class="tab-content p-3" style="max-height: 55vh; overflow-y: auto;">
                        <!-- Onglet Général -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" id="descriptionTextarea" rows="3"
                                        placeholder="Description détaillée du plan..."></textarea>
                                    <small class="text-muted">Description affichée sur la page de présentation du
                                        plan</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Couleur (hex)</label>
                                    <div class="input-group">
                                        <input type="color" class="form-control form-control-color w-25"
                                            id="couleurHexInput" value="#3454d1" style="padding: 0.25rem;">
                                        <input type="text" class="form-control" id="couleurHexText"
                                            placeholder="#3454d1" value="#3454d1">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Icône Font Awesome</label>
                                    <input type="text" class="form-control" id="iconeInput"
                                        placeholder="ex: fas-crown, fa-star">
                                    <small class="text-muted">Classe Font Awesome (ex: fas-crown)</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Période d'essai</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="periodeEssaiInput" value="0"
                                            min="0">
                                        <span class="input-group-text">jours</span>
                                    </div>
                                    <small class="text-muted">0 = pas de période d'essai</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Badge texte</label>
                                    <input type="text" class="form-control" id="badgeTexteInput"
                                        placeholder="Populaire, Recommandé...">
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Tarifs -->
                        <div class="tab-pane fade" id="pricing" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Prix annuel</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="prixAnnuelInput" step="0.01"
                                            placeholder="0.00">
                                    </div>
                                    <small class="text-muted">Prix pour un an d'abonnement</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Prix trimestriel</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="prixTrimestrielInput"
                                            step="0.01" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Prix semestriel</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="prixSemestrielInput"
                                            step="0.01" placeholder="0.00">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Prix mensuel</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" class="form-control" id="prixMensuelDisplay" readonly
                                            disabled placeholder="Défini dans le tableau">
                                    </div>
                                    <small class="text-muted text-primary">Défini dans le tableau principal</small>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Limitations (COMPLET AVEC NOUVEAUX CHAMPS) -->
                        <div class="tab-pane fade" id="limits" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Stockage maximum</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="stockageMaxInput"
                                            placeholder="Illimité">
                                        <span class="input-group-text">Mo</span>
                                    </div>
                                    <small class="text-muted">Laisser vide pour illimité</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre max. d'élèves</label>
                                    <input type="number" class="form-control" id="maxElevesInput"
                                        placeholder="Illimité">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre max. d'enseignants</label>
                                    <input type="number" class="form-control" id="maxEnseignantsInput"
                                        placeholder="Illimité">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Nombre max. de classes</label>
                                    <input type="number" class="form-control" id="maxClassesInput"
                                        placeholder="Illimité">
                                </div>
                                
                                <!-- ✅ NOUVEAUX CHAMPS AJOUTÉS -->
                                <div class="col-md-6">
                                    <label class="form-label">Nb. d'établissements inclus</label>
                                    <input type="number" class="form-control" id="nbEtablissementsInput" value="1"
                                        min="1">
                                    <small class="text-muted">Nombre d'établissements inclus dans le plan</small>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Max. établissements</label>
                                    <input type="number" class="form-control" id="maxEtablissementsInput" value="1"
                                        min="1">
                                    <small class="text-muted">Nombre maximum d'établissements autorisés</small>
                                </div>
                                
                                <div class="col-12">
                                    <hr class="my-2">
                                    <div class="alert alert-info py-2">
                                        <i class="feather-info me-2"></i>
                                        <small>Les champs vides signifient "illimité" ou "non applicable"</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet Affichage -->
                        <div class="tab-pane fade" id="display" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Ordre d'affichage</label>
                                    <input type="number" class="form-control" id="ordreAffichageInput" value="0">
                                    <small class="text-muted">Plus petit = plus prioritaire</small>
                                </div>
                                <div class="col-md-12">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="estPopulaireInput"
                                                    value="1">
                                                <label class="form-check-label fw-semibold">Marquer comme populaire</label>
                                                <div class="text-muted small">Affiche un badge "Populaire" sur le plan
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-check form-switch mb-3">
                                                <input class="form-check-input" type="checkbox" id="visiblePublicInput"
                                                    value="1" checked>
                                                <label class="form-check-label fw-semibold">Visible sur le site
                                                    public</label>
                                                <div class="text-muted small">Cache le plan du site public si décoché</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="alert alert-secondary py-2 mb-0">
                                        <i class="feather-eye me-2"></i>
                                        <strong>Aperçu rapide :</strong>
                                        <div class="mt-2">
                                            <span id="previewBadge" class="badge bg-info me-2">Badge</span>
                                            <span id="previewColor" class="badge"
                                                style="background-color: #3454d1;">Couleur</span>
                                            <span id="previewIcon"><i class="fas-crown"></i> Icône</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- ✅ NOUVEL ONGLET PAIEMENT -->
                        <div class="tab-pane fade" id="payment" role="tabpanel">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold mb-3">Modes de paiement acceptés</label>
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <div class="payment-method-card card p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="paymentCarte" value="carte_bancaire">
                                                    <label class="form-check-label fw-semibold" for="paymentCarte">
                                                        <i class="fas fa-credit-card me-2 text-primary"></i>
                                                        Carte bancaire
                                                    </label>
                                                    <p class="small text-muted mt-1 mb-0">Visa, Mastercard, etc.</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="payment-method-card card p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="paymentMobileMoney" value="mobile_money">
                                                    <label class="form-check-label fw-semibold" for="paymentMobileMoney">
                                                        <i class="fas fa-mobile-alt me-2 text-success"></i>
                                                        Mobile Money
                                                    </label>
                                                    <p class="small text-muted mt-1 mb-0">M-Pesa, Orange Money, Airtel Money</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="payment-method-card card p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="paymentVirement" value="virement">
                                                    <label class="form-check-label fw-semibold" for="paymentVirement">
                                                        <i class="fas fa-university me-2 text-info"></i>
                                                        Virement bancaire
                                                    </label>
                                                    <p class="small text-muted mt-1 mb-0">Transfert bancaire classique</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="payment-method-card card p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="paymentCash" value="cash">
                                                    <label class="form-check-label fw-semibold" for="paymentCash">
                                                        <i class="fas fa-money-bill-wave me-2 text-warning"></i>
                                                        Espèces
                                                    </label>
                                                    <p class="small text-muted mt-1 mb-0">Paiement en espèces</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="payment-method-card card p-3">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" id="paymentPrelevement" value="prelevement">
                                                    <label class="form-check-label fw-semibold" for="paymentPrelevement">
                                                        <i class="fas fa-calendar-alt me-2 text-secondary"></i>
                                                        Prélèvement automatique
                                                    </label>
                                                    <p class="small text-muted mt-1 mb-0">Facturation récurrente</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="alert alert-light mt-3 py-2">
                                        <i class="feather-info me-2 text-muted"></i>
                                        <small>Sélectionnez les modes de paiement acceptés pour ce plan.</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i>Fermer
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveExtraInfo()">
                        <i class="feather-save me-1"></i>Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal modules - TOUS LES MODULES -->
    <div class="modal fade" id="modulesModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header py-2 bg-purple text-white">
                    <h6 class="modal-title text-white">
                        <i class="feather-package me-2"></i>
                        Configuration des modules ({{ count($modulesDisponibles ?? []) }} modules)
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="currentPlanRowIdForModules">

                    <div class="alert alert-info mb-3">
                        <i class="feather-info me-2"></i>
                        <strong>Configuration modulaire</strong> - Cochez les fonctionnalités disponibles pour ce plan.
                        Les modules non cochés seront inaccessibles pour les établissements sous ce plan.
                    </div>

                    <!-- Onglets horizontaux pour tous les modules -->
                    <ul class="nav nav-tabs module-tabs mb-3" id="moduleTabs" role="tablist">
                        @foreach ($modulesDisponibles as $key => $module)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" id="tab-{{ $key }}"
                                    data-bs-toggle="tab" data-bs-target="#modules-{{ $key }}" type="button"
                                    role="tab">
                                    <i class="{{ $module['icone'] ?? 'feather-package' }} me-1"></i>
                                    {{ $module['nom'] }}
                                    <span
                                        class="badge bg-light text-dark ms-1">{{ count($module['fonctionnalites']) }}</span>
                                </button>
                            </li>
                        @endforeach
                    </ul>

                    <!-- Contenu des onglets -->
                    <div class="tab-content" id="moduleTabsContent">
                        @foreach ($modulesDisponibles as $key => $module)
                            <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                id="modules-{{ $key }}" role="tabpanel">
                                <div class="row g-3">
                                    @foreach ($module['fonctionnalites'] as $featureKey => $featureLabel)
                                        <div class="col-md-3 mb-3">
                                            <div class="card h-100 module-feature-card">
                                                <div class="card-body">
                                                    <div class="form-check">
                                                        <input type="checkbox" class="form-check-input feature-checkbox"
                                                            data-module="{{ $key }}"
                                                            data-feature="{{ $featureKey }}"
                                                            id="{{ $key }}_{{ $featureKey }}">
                                                        <label class="form-check-label fw-semibold"
                                                            for="{{ $key }}_{{ $featureKey }}">
                                                            {{ $featureLabel }}
                                                        </label>
                                                        <p class="small text-muted mt-1 mb-0">
                                                            <i class="feather-info me-1"></i>
                                                            Activer cette fonctionnalité
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Fermer</button>
                    <button type="button" class="btn btn-purple btn-sm" onclick="saveModulesConfig()">
                        <i class="feather-save me-2"></i>Enregistrer la configuration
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
        // ✅ Éviter les erreurs jQuery en vérifiant l'existence des plugins
        $(document).ready(function() {
            // Vérifier et ignorer les plugins manquants
            if (typeof $.fn.daterangepicker === 'undefined') {
                console.log('⚠️ daterangepicker non chargé - ignoré');
            }
            if (typeof $.fn.circleProgress === 'undefined') {
                console.log('⚠️ circleProgress non chargé - ignoré');
            }

            // Initialiser les tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();
        });

        let devisesData = [];
        @if (isset($devises) && count($devises) > 0)
            devisesData = @json($devises);
        @else
            devisesData = [{
                id: 1,
                code: 'CDF',
                nom: 'Franc Congolais'
            }];
        @endif

        let niveauxSupport = {
            'standard': 'Standard',
            'prioritaire': 'Prioritaire',
            'dedie': 'Dédié'
        };

        document.addEventListener('DOMContentLoaded', function() {
            window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
            window.rowCounter = 0;
            window.allPlansExtraData = {};
            window.allPlansModulesData = {};
            window.isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};

            @if (isset($isMassEdit) && $isMassEdit && isset($plans))
                window.editPlansData = @json($plans);
            @endif

            if (window.isEditMode && typeof window.editPlansData !== 'undefined' && window.editPlansData.length >
                0) {
                loadEditPlansData();
            }
        });

        function generatePlanCode(nomPlan) {
            if (!nomPlan) return '';
            const sansAccent = nomPlan.normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            let code = sansAccent.toUpperCase().replace(/\s+/g, '_').replace(/[^A-Z0-9_]/g, '');
            code = code.substring(0, 30);
            const suffixe = Math.random().toString(36).substring(2, 6).toUpperCase();
            return code + '_' + suffixe;
        }

        function updatePlanCode(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;
            const nomInput = row.querySelector('.class-nom-input');
            const codeInput = row.querySelector('.class-code-input');
            if (nomInput && codeInput && !window.isEditMode) {
                const nom = nomInput.value.trim();
                if (nom) {
                    codeInput.value = generatePlanCode(nom);
                    validatePlanRow(rowId);
                }
            }
        }

        function loadEditPlansData() {
            const tbody = document.getElementById('plansTableBody');
            if (!tbody) return;
            tbody.innerHTML = '';
            window.editPlansData.forEach((plan, index) => {
                addEditPlanRow(plan, index);
            });
            updateFeedback();
        }

        function addEditPlanRow(plan, index) {
            const tbody = document.getElementById('plansTableBody');
            window.rowCounter++;
            const rowId = `plan-${window.rowCounter}`;
            const row = document.createElement('tr');
            row.id = rowId;
            row.setAttribute('data-plan-id', plan.id);

            let modulesConfig = {};
            if (plan.modules_inclus && plan.modules_inclus !== 'null') {
                try {
                    if (Array.isArray(plan.modules_inclus)) {
                        modulesConfig = {};
                        plan.modules_inclus.forEach(feature => {
                            for (const [moduleKey, moduleData] of Object.entries(window.modulesDisponibles || {})) {
                                if (moduleData.fonctionnalites[feature]) {
                                    if (!modulesConfig[moduleKey]) modulesConfig[moduleKey] = [];
                                    modulesConfig[moduleKey].push(feature);
                                    break;
                                }
                            }
                        });
                    } else if (typeof plan.modules_inclus === 'string') {
                        const parsed = JSON.parse(plan.modules_inclus);
                        if (Array.isArray(parsed)) {
                            modulesConfig = {};
                            parsed.forEach(feature => {
                                for (const [moduleKey, moduleData] of Object.entries(window.modulesDisponibles ||
                                        {})) {
                                    if (moduleData.fonctionnalites[feature]) {
                                        if (!modulesConfig[moduleKey]) modulesConfig[moduleKey] = [];
                                        modulesConfig[moduleKey].push(feature);
                                        break;
                                    }
                                }
                            });
                        } else {
                            modulesConfig = parsed;
                        }
                    } else {
                        modulesConfig = plan.modules_inclus;
                    }
                } catch (e) {
                    console.error('Erreur parsing modules_inclus', e);
                }
            }
            window.allPlansModulesData[rowId] = modulesConfig;

            // ✅ Récupérer les modes de paiement
            let paymentModes = [];
            if (plan.mode_paiement_acceptes) {
                try {
                    if (Array.isArray(plan.mode_paiement_acceptes)) {
                        paymentModes = plan.mode_paiement_acceptes;
                    } else if (typeof plan.mode_paiement_acceptes === 'string') {
                        paymentModes = JSON.parse(plan.mode_paiement_acceptes);
                    }
                } catch (e) {}
            }

            row.innerHTML = `
                <input type="hidden" name="plans[${index}][id]" value="${plan.id || ''}">
                <td class="code-auto-generated">
                    <input type="text" class="form-control form-control-sm class-code-input" name="plans[${index}][code_plan]" value="${plan.code_plan || ''}" readonly style="background:#f3f4f6">
                  </td>
                  <td>
                    <input type="text" class="form-control form-control-sm class-nom-input" name="plans[${index}][nom_plan]" value="${plan.nom_plan || ''}" required onchange="validatePlanRow('${rowId}'); updateFeedback();">
                  </td>
                  <td>
                    <input type="number" class="form-control form-control-sm class-prix-input" name="plans[${index}][prix_mensuel]" value="${plan.prix_mensuel || 0}" step="0.01" min="0" required onchange="validatePlanRow('${rowId}'); updateFeedback();">
                  </td>
                  <td>
                    <select class="form-select form-select-sm class-devise-select" name="plans[${index}][devise_id]" required onchange="validatePlanRow('${rowId}'); updateFeedback();">
                        ${generateDevisesHtml(plan.devise_id)}
                    </select>
                  </td>
                  <td>
                    <select class="form-select form-select-sm class-support-select" name="plans[${index}][support_niveau]" required onchange="validatePlanRow('${rowId}'); updateFeedback();">
                        ${generateSupportHtml(plan.support_niveau)}
                    </select>
                  </td>
                <td class="text-center">
                    <div class="form-check form-switch d-flex justify-content-center">
                        <input class="form-check-input" type="checkbox" name="plans[${index}][actif]" id="active-${rowId}" ${plan.actif ? 'checked' : ''} value="1" onchange="updateFeedback();">
                        <label class="form-check-label ms-2" for="active-${rowId}">
                            <span class="badge ${plan.actif ? 'bg-success' : 'bg-secondary'}">${plan.actif ? 'Actif' : 'Inactif'}</span>
                        </label>
                    </div>
                  </td>
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-modules" onclick="openModulesModal('${rowId}')" title="Modules"><i class="feather-package"></i></button>
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')" title="Infos"><i class="feather-info"></i></button>
                    </div>
                  </td>
            `;

            tbody.appendChild(row);

            window.allPlansExtraData[rowId] = {
                description: plan.description || '',
                couleur_hex: plan.couleur_hex || '#3454d1',
                icone: plan.icone || '',
                prix_annuel: plan.prix_annuel || '',
                prix_trimestriel: plan.prix_trimestriel || '',
                prix_semestriel: plan.prix_semestriel || '',
                badge_texte: plan.badge_texte || '',
                ordre_affichage: plan.ordre_affichage || 0,
                est_populaire: plan.est_populaire || false,
                visible_public: plan.visible_public !== false,
                periode_essai_jours: plan.periode_essai_jours || 0,
                stockage_max_mb: plan.stockage_max_mb || '',
                max_eleves: plan.max_eleves || '',
                max_enseignants: plan.max_enseignants || '',
                max_classes: plan.max_classes || '',
                // ✅ NOUVEAUX CHAMPS
                nb_etablissements: plan.nb_etablissements || 1,
                max_etablissements: plan.max_etablissements || 1,
                mode_paiement_acceptes: paymentModes
            };

            validatePlanRow(rowId);
        }

        function updateModulesSummary(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return;
            const config = window.allPlansModulesData[rowId] || {};
            const modules = Object.keys(config);
            const actionCell = row.querySelector('.action-buttons');
            if (actionCell && modules.length > 0) {
                const oldSummary = actionCell.querySelector('.modules-summary');
                if (oldSummary) oldSummary.remove();
                const summary = document.createElement('div');
                summary.className = 'modules-summary mt-1';
                summary.innerHTML = modules.slice(0, 3).map(m => `<span class="badge bg-purple me-1">${m}</span>`).join(
                ' ');
                if (modules.length > 3) summary.innerHTML += `<span class="badge bg-secondary">+${modules.length-3}</span>`;
                actionCell.appendChild(summary);
            }
        }

        window.addNewPlanRow = function() {
            if (window.isEditMode) return;
            const tbody = document.getElementById('plansTableBody');
            if (!tbody) return;
            window.rowCounter++;
            const rowId = `plan-${window.rowCounter}`;
            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) emptyMessage.style.display = 'none';

            const row = document.createElement('tr');
            row.id = rowId;

            row.innerHTML = `
                <td class="code-auto-generated">
                    <input type="text" class="form-control form-control-sm class-code-input" name="plans[${window.rowCounter}][code_plan]" placeholder="Auto-généré" readonly style="background:#f3f4f6">
                  </td>
                  <td>
                    <input type="text" class="form-control form-control-sm class-nom-input" name="plans[${window.rowCounter}][nom_plan]" placeholder="Ex: Plan Basic" required onchange="updatePlanCode('${rowId}'); validatePlanRow('${rowId}'); updateFeedback()">
                  </td>
                  <td>
                    <input type="number" class="form-control form-control-sm class-prix-input" name="plans[${window.rowCounter}][prix_mensuel]" value="0" step="0.01" min="0" required onchange="validatePlanRow('${rowId}'); updateFeedback()">
                  </td>
                  <td>
                    <select class="form-select form-select-sm class-devise-select" name="plans[${window.rowCounter}][devise_id]" required onchange="validatePlanRow('${rowId}'); updateFeedback()">
                        ${generateDevisesHtml()}
                    </select>
                  </td>
                  <td>
                    <select class="form-select form-select-sm class-support-select" name="plans[${window.rowCounter}][support_niveau]" required onchange="validatePlanRow('${rowId}'); updateFeedback()">
                        ${generateSupportHtml()}
                    </select>
                  </td>
                <td class="text-center">
                    <div class="form-check form-switch d-flex justify-content-center">
                        <input class="form-check-input" type="checkbox" name="plans[${window.rowCounter}][actif]" id="active-${rowId}" checked value="1" onchange="updateFeedback()">
                        <label class="form-check-label ms-2" for="active-${rowId}"><span class="badge bg-success">Actif</span></label>
                    </div>
                  </td>
                <td class="text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-modules" onclick="openModulesModal('${rowId}')" title="Modules"><i class="feather-package"></i></button>
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')" title="Infos"><i class="feather-info"></i></button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicatePlanRow('${rowId}')" title="Dupliquer"><i class="feather-copy"></i></button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removePlanRow('${rowId}')" title="Supprimer"><i class="feather-trash-2"></i></button>
                    </div>
                  </td>
            `;

            tbody.appendChild(row);

            window.allPlansExtraData[rowId] = {
                description: '',
                couleur_hex: '#3454d1',
                icone: '',
                prix_annuel: '',
                prix_trimestriel: '',
                prix_semestriel: '',
                badge_texte: '',
                ordre_affichage: 0,
                est_populaire: false,
                visible_public: true,
                periode_essai_jours: 0,
                stockage_max_mb: '',
                max_eleves: '',
                max_enseignants: '',
                max_classes: '',
                // ✅ NOUVEAUX CHAMPS
                nb_etablissements: 1,
                max_etablissements: 1,
                mode_paiement_acceptes: []
            };
            window.allPlansModulesData[rowId] = {};
            validatePlanRow(rowId);
            updateFeedback();
        };

        function generateDevisesHtml(selectedId = '') {
            let html = '<option value="">-- Sélectionner --</option>';
            devisesData.forEach(devise => {
                html +=
                    `<option value="${devise.id}" ${selectedId == devise.id ? 'selected' : ''}>${devise.code} - ${devise.nom}</option>`;
            });
            return html;
        }

        function generateSupportHtml(selectedValue = '') {
            let html = '<option value="">-- Sélectionner --</option>';
            for (const [key, label] of Object.entries(niveauxSupport)) {
                html += `<option value="${key}" ${selectedValue == key ? 'selected' : ''}>${label}</option>`;
            }
            return html;
        }

        function validatePlanRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;
            const nom = row.querySelector('.class-nom-input')?.value.trim() || '';
            const prix = row.querySelector('.class-prix-input')?.value || '';
            const devise = row.querySelector('.class-devise-select')?.value || '';
            const support = row.querySelector('.class-support-select')?.value || '';

            row.querySelectorAll('.invalid-field').forEach(el => el.classList.remove('invalid-field'));
            let isValid = true;
            if (!nom) {
                row.querySelector('.class-nom-input')?.classList.add('invalid-field');
                isValid = false;
            }
            if (!prix || parseFloat(prix) < 0) {
                row.querySelector('.class-prix-input')?.classList.add('invalid-field');
                isValid = false;
            }
            if (!devise) {
                row.querySelector('.class-devise-select')?.classList.add('invalid-field');
                isValid = false;
            }
            if (!support) {
                row.querySelector('.class-support-select')?.classList.add('invalid-field');
                isValid = false;
            }

            if (isValid) row.classList.add('valid-row');
            else row.classList.remove('valid-row');
            return isValid;
        }

        function validateAllPlans() {
            const rows = document.querySelectorAll('#plansTableBody tr');
            let validCount = 0;
            rows.forEach(row => {
                if (validatePlanRow(row.id)) validCount++;
            });
            return {
                validCount,
                totalRows: rows.length
            };
        }

        function updateFeedback() {
            const validation = validateAllPlans();
            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;
            const statusEl = document.getElementById('formStatus');
            if (validation.totalRows === 0) statusEl.textContent = 'Aucun plan';
            else if (validation.validCount === validation.totalRows) statusEl.textContent = '✓ Prêt';
            else statusEl.textContent = `${validation.validCount}/${validation.totalRows} valide(s)`;
        }

        window.openExtraInfoModal = function(rowId) {
            document.getElementById('currentPlanRowId').value = rowId;
            const extra = window.allPlansExtraData[rowId] || {};

            // Général
            document.getElementById('descriptionTextarea').value = extra.description || '';
            document.getElementById('couleurHexInput').value = extra.couleur_hex || '#3454d1';
            document.getElementById('couleurHexText').value = extra.couleur_hex || '#3454d1';
            document.getElementById('iconeInput').value = extra.icone || '';
            document.getElementById('periodeEssaiInput').value = extra.periode_essai_jours || 0;
            document.getElementById('badgeTexteInput').value = extra.badge_texte || '';

            // Tarifs
            document.getElementById('prixAnnuelInput').value = extra.prix_annuel || '';
            document.getElementById('prixTrimestrielInput').value = extra.prix_trimestriel || '';
            document.getElementById('prixSemestrielInput').value = extra.prix_semestriel || '';

            // Limitations - ✅ avec nouveaux champs
            document.getElementById('stockageMaxInput').value = extra.stockage_max_mb || '';
            document.getElementById('maxElevesInput').value = extra.max_eleves || '';
            document.getElementById('maxEnseignantsInput').value = extra.max_enseignants || '';
            document.getElementById('maxClassesInput').value = extra.max_classes || '';
            document.getElementById('nbEtablissementsInput').value = extra.nb_etablissements || 1;
            document.getElementById('maxEtablissementsInput').value = extra.max_etablissements || 1;

            // Affichage
            document.getElementById('ordreAffichageInput').value = extra.ordre_affichage || 0;
            document.getElementById('estPopulaireInput').checked = extra.est_populaire || false;
            document.getElementById('visiblePublicInput').checked = extra.visible_public !== false;

            // ✅ Modes de paiement
            const paymentModes = extra.mode_paiement_acceptes || [];
            document.getElementById('paymentCarte').checked = paymentModes.includes('carte_bancaire');
            document.getElementById('paymentMobileMoney').checked = paymentModes.includes('mobile_money');
            document.getElementById('paymentVirement').checked = paymentModes.includes('virement');
            document.getElementById('paymentCash').checked = paymentModes.includes('cash');
            document.getElementById('paymentPrelevement').checked = paymentModes.includes('prelevement');

            // Afficher le prix mensuel du tableau (lecture seule)
            const row = document.getElementById(rowId);
            if (row) {
                const prixMensuel = row.querySelector('.class-prix-input')?.value || '0';
                const prixMensuelDisplay = document.getElementById('prixMensuelDisplay');
                if (prixMensuelDisplay) prixMensuelDisplay.value = prixMensuel;
            }

            // Mettre à jour l'aperçu
            updatePreview();

            new bootstrap.Modal(document.getElementById('extraInfoModal')).show();
        };

        // Synchronisation couleur
        document.addEventListener('DOMContentLoaded', function() {
            const couleurInput = document.getElementById('couleurHexInput');
            const couleurText = document.getElementById('couleurHexText');
            if (couleurInput && couleurText) {
                couleurInput.addEventListener('change', function() {
                    couleurText.value = this.value;
                    updatePreview();
                });
                couleurText.addEventListener('input', function() {
                    if (/^#[0-9A-F]{6}$/i.test(this.value)) {
                        couleurInput.value = this.value;
                        updatePreview();
                    }
                });
            }

            const badgeInput = document.getElementById('badgeTexteInput');
            const iconeInput = document.getElementById('iconeInput');
            if (badgeInput) badgeInput.addEventListener('input', updatePreview);
            if (iconeInput) iconeInput.addEventListener('input', updatePreview);
        });

        function updatePreview() {
            const badge = document.getElementById('badgeTexteInput')?.value;
            const badgeEl = document.getElementById('previewBadge');
            if (badgeEl) {
                if (badge) {
                    badgeEl.textContent = badge;
                    badgeEl.classList.remove('d-none');
                } else {
                    badgeEl.classList.add('d-none');
                }
            }

            const color = document.getElementById('couleurHexInput')?.value;
            const colorEl = document.getElementById('previewColor');
            if (colorEl && color) {
                colorEl.style.backgroundColor = color;
                colorEl.textContent = color;
            }

            const icone = document.getElementById('iconeInput')?.value;
            const iconEl = document.getElementById('previewIcon');
            if (iconEl && icone) {
                iconEl.innerHTML = `<i class="${icone}"></i> ${icone}`;
            }
        }

        window.saveExtraInfo = function() {
            const rowId = document.getElementById('currentPlanRowId').value;
            if (rowId && window.allPlansExtraData[rowId]) {
                // ✅ Récupérer les modes de paiement
                const paymentModes = [];
                if (document.getElementById('paymentCarte')?.checked) paymentModes.push('carte_bancaire');
                if (document.getElementById('paymentMobileMoney')?.checked) paymentModes.push('mobile_money');
                if (document.getElementById('paymentVirement')?.checked) paymentModes.push('virement');
                if (document.getElementById('paymentCash')?.checked) paymentModes.push('cash');
                if (document.getElementById('paymentPrelevement')?.checked) paymentModes.push('prelevement');

                window.allPlansExtraData[rowId] = {
                    description: document.getElementById('descriptionTextarea').value,
                    couleur_hex: document.getElementById('couleurHexInput').value,
                    icone: document.getElementById('iconeInput').value,
                    prix_annuel: document.getElementById('prixAnnuelInput').value,
                    prix_trimestriel: document.getElementById('prixTrimestrielInput').value,
                    prix_semestriel: document.getElementById('prixSemestrielInput').value,
                    badge_texte: document.getElementById('badgeTexteInput').value,
                    ordre_affichage: document.getElementById('ordreAffichageInput').value,
                    est_populaire: document.getElementById('estPopulaireInput').checked,
                    visible_public: document.getElementById('visiblePublicInput').checked,
                    periode_essai_jours: document.getElementById('periodeEssaiInput').value,
                    stockage_max_mb: document.getElementById('stockageMaxInput').value,
                    max_eleves: document.getElementById('maxElevesInput').value,
                    max_enseignants: document.getElementById('maxEnseignantsInput').value,
                    max_classes: document.getElementById('maxClassesInput').value,
                    // ✅ NOUVEAUX CHAMPS
                    nb_etablissements: document.getElementById('nbEtablissementsInput').value,
                    max_etablissements: document.getElementById('maxEtablissementsInput').value,
                    mode_paiement_acceptes: paymentModes
                };
            }
            bootstrap.Modal.getInstance(document.getElementById('extraInfoModal')).hide();
        };

        window.openModulesModal = function(rowId) {
            document.getElementById('currentPlanRowIdForModules').value = rowId;
            const modulesConfig = window.allPlansModulesData[rowId] || {};

            document.querySelectorAll('.feature-checkbox').forEach(cb => {
                cb.checked = false;
            });

            for (const [moduleName, features] of Object.entries(modulesConfig)) {
                if (features && Array.isArray(features)) {
                    features.forEach(featureName => {
                        const cb = document.getElementById(`${moduleName}_${featureName}`);
                        if (cb) cb.checked = true;
                    });
                }
            }

            new bootstrap.Modal(document.getElementById('modulesModal')).show();
        };

        window.saveModulesConfig = function() {
            const rowId = document.getElementById('currentPlanRowIdForModules').value;
            if (!rowId) return;

            const modulesConfig = {};

            document.querySelectorAll('.feature-checkbox:checked').forEach(cb => {
                const moduleName = cb.dataset.module;
                const featureName = cb.dataset.feature;

                if (!modulesConfig[moduleName]) {
                    modulesConfig[moduleName] = [];
                }
                modulesConfig[moduleName].push(featureName);
            });

            window.allPlansModulesData[rowId] = modulesConfig;
            updateModulesSummary(rowId);
            updateFeedback();

            const modal = bootstrap.Modal.getInstance(document.getElementById('modulesModal'));
            if (modal) modal.hide();
        };

        window.duplicatePlanRow = function(rowId) {
            if (window.isEditMode) return;
            const sourceRow = document.getElementById(rowId);
            if (!sourceRow) return;
            window.addNewPlanRow();
            setTimeout(() => {
                const newRow = document.querySelector('#plansTableBody tr:last-child');
                if (!newRow) return;
                const fields = ['.class-nom-input', '.class-prix-input', '.class-devise-select',
                    '.class-support-select'
                ];
                fields.forEach(selector => {
                    const source = sourceRow.querySelector(selector);
                    const target = newRow.querySelector(selector);
                    if (source && target) target.value = source.value;
                });
                const sourceActive = sourceRow.querySelector('input[type="checkbox"][name*="[actif]"]');
                const targetActive = newRow.querySelector('input[type="checkbox"][name*="[actif]"]');
                if (sourceActive && targetActive) targetActive.checked = sourceActive.checked;
                const newRowId = newRow.id;
                window.allPlansExtraData[newRowId] = {
                    ...window.allPlansExtraData[rowId]
                };
                window.allPlansModulesData[newRowId] = JSON.parse(JSON.stringify(window.allPlansModulesData[
                    rowId] || {}));
                validatePlanRow(newRowId);
                updateFeedback();
                const nomInput = newRow.querySelector('.class-nom-input');
                if (nomInput && nomInput.value) {
                    const codeInput = newRow.querySelector('.class-code-input');
                    if (codeInput) codeInput.value = generatePlanCode(nomInput.value + '_COPY');
                }
            }, 100);
        };

        window.removePlanRow = function(rowId) {
            if (window.isEditMode) return;
            Swal.fire({
                title: 'Confirmer',
                text: 'Supprimer ce plan ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Supprimer',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const row = document.getElementById(rowId);
                    if (row) row.remove();
                    delete window.allPlansExtraData[rowId];
                    delete window.allPlansModulesData[rowId];
                    updateFeedback();
                    if (document.querySelectorAll('#plansTableBody tr').length === 0) {
                        const emptyMessage = document.getElementById('emptyTableMessage');
                        if (emptyMessage) emptyMessage.style.display = 'block';
                    }
                }
            });
        };

        function submitFormData() {
            const form = document.getElementById('multiplePlansForm');
            const formData = new FormData(form);

            const keysToDelete = [];
            for (let pair of formData.entries()) {
                if (pair[0].startsWith('plans[')) {
                    keysToDelete.push(pair[0]);
                }
            }
            keysToDelete.forEach(key => formData.delete(key));

            const rows = document.querySelectorAll('#plansTableBody tr');
            rows.forEach((row, index) => {
                const rowId = row.id;
                const extra = window.allPlansExtraData[rowId] || {};
                const modulesObj = window.allPlansModulesData[rowId] || {};

                let modulesArray = [];
                for (const [moduleName, features] of Object.entries(modulesObj)) {
                    if (Array.isArray(features)) {
                        modulesArray = [...modulesArray, ...features];
                    }
                }

                const existingId = row.querySelector('input[name*="[id]"]')?.value || '';

                const data = {
                    ...(existingId && { id: existingId }),
                    code_plan: row.querySelector('.class-code-input')?.value || '',
                    nom_plan: row.querySelector('.class-nom-input')?.value || '',
                    prix_mensuel: row.querySelector('.class-prix-input')?.value || 0,
                    devise_id: row.querySelector('.class-devise-select')?.value || '',
                    support_niveau: row.querySelector('.class-support-select')?.value || '',
                    actif: row.querySelector('input[type="checkbox"][name*="[actif]"]')?.checked ? '1' : '0',
                    description: extra.description || '',
                    couleur_hex: extra.couleur_hex || '#3454d1',
                    icone: extra.icone || '',
                    prix_annuel: extra.prix_annuel || null,
                    prix_trimestriel: extra.prix_trimestriel || null,
                    prix_semestriel: extra.prix_semestriel || null,
                    badge_texte: extra.badge_texte || null,
                    ordre_affichage: extra.ordre_affichage || 0,
                    est_populaire: extra.est_populaire ? '1' : '0',
                    visible_public: extra.visible_public ? '1' : '0',
                    periode_essai_jours: extra.periode_essai_jours || 0,
                    stockage_max_mb: extra.stockage_max_mb || null,
                    max_eleves: extra.max_eleves || null,
                    max_enseignants: extra.max_enseignants || null,
                    max_classes: extra.max_classes || null,
                    // ✅ NOUVEAUX CHAMPS
                    nb_etablissements: extra.nb_etablissements || 1,
                    max_etablissements: extra.max_etablissements || 1,
                    modules_inclus: modulesArray,
                    mode_paiement_acceptes: extra.mode_paiement_acceptes || []
                };

                Object.entries(data).forEach(([key, value]) => {
                    if (key === 'modules_inclus' || key === 'mode_paiement_acceptes') {
                        if (!value || (Array.isArray(value) && value.length === 0)) {
                            formData.append(`plans[${index}][${key}]`, '[]');
                        } else {
                            formData.append(`plans[${index}][${key}]`, JSON.stringify(value));
                        }
                    } else if (value !== null && value !== undefined && value !== '') {
                        formData.append(`plans[${index}][${key}]`, value);
                    } else if (key === 'description') {
                        formData.append(`plans[${index}][${key}]`, '');
                    }
                });
            });

            Swal.fire({
                title: 'Traitement en cours...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': window.csrfToken
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès !',
                            text: data.message,
                            timer: 2000,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = data.redirect_url ||
                                '{{ route('dashboard.super-admin.plans.index') }}';
                        });
                    } else {
                        let errorMessage = data.message || 'Une erreur est survenue';
                        if (data.errors) {
                            errorMessage = Object.values(data.errors).flat().join('<br>');
                        }
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            html: errorMessage
                        });
                    }
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur technique',
                        text: 'Une erreur est survenue lors de la communication avec le serveur.'
                    });
                });
        }

        window.submitPlansForm = function() {
            const validation = validateAllPlans();
            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun plan',
                    text: 'Ajoutez au moins un plan'
                });
                return;
            }
            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Plans incomplets',
                    text: 'Remplissez tous les champs obligatoires'
                });
                return;
            }
            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Plans incomplets',
                    text: `${validation.validCount}/${validation.totalRows} plan(s) valide(s). Continuer ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Continuer'
                }).then((result) => {
                    if (result.isConfirmed) submitFormData();
                });
            } else {
                submitFormData();
            }
        };

        window.modulesDisponibles = @json($modulesDisponibles ?? []);
    </script>
@endpush