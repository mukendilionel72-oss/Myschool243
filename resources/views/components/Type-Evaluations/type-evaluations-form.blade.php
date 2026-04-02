@extends('base')

@section('title')
    @if (isset($isMassEdit) && $isMassEdit)
        Modification Multiple de Types d'évaluation - SchoolApp RDC
    @else
        Création Multiple de Types d'évaluation - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ===== STYLES PRINCIPAUX - ADAPTÉS POUR TYPES D'ÉVALUATION ===== */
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

        /* LARGEURS OPTIMISÉES POUR LES TYPES D'ÉVALUATION */
        .table-nom {
            width: 200px;
            min-width: 200px;
        }

        .table-valeur {
            width: 80px;
            min-width: 80px;
        }

        .table-coeff {
            width: 70px;
            min-width: 70px;
        }

        .table-tj {
            width: 60px;
            min-width: 60px;
        }

        .table-examen {
            width: 70px;
            min-width: 70px;
        }

        .table-national {
            width: 70px;
            min-width: 70px;
        }

        .table-ordre {
            width: 60px;
            min-width: 60px;
        }

        .table-statut {
            width: 70px;
            min-width: 70px;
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
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @media (max-width: 768px) {
            .table-scroll-container {
                min-width: 100%;
            }

            .btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
            }
        }

        /* Styles spécifiques pour les types d'évaluation */
        .tj-badge {
            background-color: #3b82f6;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            white-space: nowrap;
        }

        .examen-badge {
            background-color: #f59e0b;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            white-space: nowrap;
        }

        .national-badge {
            background-color: #ef4444;
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            border-radius: 4px;
            white-space: nowrap;
        }

        .code-auto-hint {
            font-size: 0.7rem;
            color: #6b7280;
            margin-top: 0.2rem;
        }

        /* ===== NOUVEAUX STYLES POUR L'EXPÉRIENCE UTILISATEUR ===== */
        .category-container {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            position: relative;
        }

        .category-badge {
            display: inline-block;
            padding: 0.15rem 0.3rem;
            border-radius: 3px;
            font-size: 0.6rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }

        .category-badge.tj {
            background-color: #3b82f6;
            color: white;
        }

        .category-badge.examen {
            background-color: #f59e0b;
            color: white;
        }

        .category-badge.national {
            background-color: #ef4444;
            color: white;
        }

        .category-badge.autre {
            background-color: #6b7280;
            color: white;
        }

        /* Styles pour les cases à cocher */
        .form-check {
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            min-height: auto;
        }

        .form-check-input {
            margin: 0;
            position: relative;
            cursor: pointer;
            width: 18px;
            height: 18px;
        }

        .form-check-input:checked {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .form-check-input.category-error {
            outline: 2px solid #dc3545;
            outline-offset: 2px;
            animation: pulse-error 0.5s ease;
        }

        @keyframes pulse-error {
            0% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.7);
            }

            70% {
                box-shadow: 0 0 0 6px rgba(220, 53, 69, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(220, 53, 69, 0);
            }
        }

        /* Tooltip personnalisé */
        .category-tooltip {
            position: absolute;
            background: #dc3545;
            color: white;
            padding: 6px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
            z-index: 9999;
            animation: fadeInTooltip 0.2s ease;
            pointer-events: none;
            white-space: nowrap;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #b91c1c;
        }

        .category-tooltip::after {
            content: '';
            position: absolute;
            top: -5px;
            left: 50%;
            transform: translateX(-50%);
            border-left: 6px solid transparent;
            border-right: 6px solid transparent;
            border-bottom: 6px solid #dc3545;
        }

        @keyframes fadeInTooltip {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Indicateur de catégorie sélectionnée */
        .category-indicator {
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            margin-left: 0.25rem;
        }

        .category-indicator i {
            font-size: 0.7rem;
        }

        /* Ligne avec erreur de catégorie */
        tr.has-category-error {
            background-color: rgba(220, 53, 69, 0.05);
            border-left: 3px solid #dc3545;
        }

        /* Badge d'information */
        .info-badge {
            background-color: #e0f2fe;
            color: #0369a1;
            border-radius: 20px;
            padding: 0.2rem 0.75rem;
            font-size: 0.7rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
        }

        .info-badge i {
            font-size: 0.75rem;
        }

        /* Message de conseil */
        .category-hint {
            background-color: #f3f4f6;
            border-left: 3px solid #3b82f6;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.8rem;
        }

        .category-hint i {
            color: #3b82f6;
        }

        /* Animation pour les changements */
        .checkbox-changed {
            animation: pop 0.2s ease;
        }

        @keyframes pop {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.2);
            }

            100% {
                transform: scale(1);
            }
        }

        /* Style pour les cases désactivées */
        .form-check-input:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
                                Modification Multiple de Types d'évaluation
                                <span class="mode-indicator mode-edition">
                                    <i class="feather-edit-3 me-1"></i> MODE ÉDITION ({{ count($typeEvaluations ?? []) }}
                                    types)
                                </span>
                            @else
                                Création Multiple de Types d'évaluation
                                <span class="mode-indicator mode-creation">
                                    <i class="feather-layers me-1"></i> MODE CRÉATION FLEXIBLE
                                </span>
                                <span class="flexible-mode-badge">
                                    <i class="feather-zap me-1"></i> Aucun type par défaut
                                </span>
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if (isset($isMassEdit) && $isMassEdit)
                                Modifier plusieurs types d'évaluation simultanément
                            @else
                                Créer un ou plusieurs types d'évaluation
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.types-evaluation.index') }}">Types
                                d'évaluation</a></li>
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
                                            <i class="feather-info me-1"></i>Mode édition -
                                            {{ count($typeEvaluations ?? []) }} types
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
                                            <a href="{{ route('admin.types-evaluation.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                        @if (!isset($isMassEdit))
                                            <div data-bs-toggle="tooltip" title="Création simple">
                                                <a href="{{ route('admin.types-evaluation.create') }}"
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
                                            @if (isset($isMassEdit) && $isMassEdit)
                                                <a href="{{ route('admin.types-evaluation.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des types
                                                </a>
                                                <a href="{{ route('admin.types-evaluation.create') }}"
                                                    class="dropdown-item">
                                                    <i class="feather-plus me-2"></i>Nouveau type
                                                </a>
                                            @else
                                                <a href="{{ route('admin.types-evaluation.create') }}"
                                                    class="dropdown-item">
                                                    <i class="feather-plus me-2"></i>Création simple
                                                </a>
                                                <a href="{{ route('admin.types-evaluation.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des types
                                                </a>
                                                <div class="dropdown-divider"></div>
                                                <a href="javascript:void(0);" class="dropdown-item"
                                                    onclick="createDefaultTypes()">
                                                    <i class="feather-database me-2"></i>Types par défaut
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

                                <!-- MESSAGE INFORMATIF POUR LE MODE ÉDITION -->
                                @if (isset($isMassEdit) && $isMassEdit)
                                    <div class="alert alert-info mb-4">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="feather-info fs-4 text-info"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <h6 class="fw-bold mb-1">
                                                    <i class="feather-edit-3 me-1"></i> Mode édition - Modification
                                                    multiple
                                                </h6>
                                                <p class="mb-0">
                                                    Vous modifiez <strong>{{ count($typeEvaluations ?? []) }} types
                                                        d'évaluation</strong>.
                                                </p>
                                                <p class="mb-0 mt-1 text-primary">
                                                    <i class="feather-check-circle me-1"></i>
                                                    Chaque type peut avoir des modifications individuelles.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <!-- MESSAGE INFORMATIF POUR LE MODE CRÉATION -->
                                    <div class="info-message mb-4">
                                        <div class="d-flex align-items-center">
                                            <i class="feather-layers fs-4 me-3"></i>
                                            <div>
                                                <strong>Mode flexible activé !</strong>
                                                <p class="mb-0 text-muted">
                                                    <span class="badge bg-warning text-dark me-2">Aucun type par
                                                        défaut</span>
                                                    Commencez par ajouter des types avec le bouton
                                                    <span class="badge bg-success mx-1">+ Ajouter un type</span>
                                                </p>
                                                <p class="mb-0 mt-1 text-primary">
                                                    <i class="feather-check-circle me-1"></i>
                                                    <strong>Le code sera généré automatiquement à partir du nom.</strong>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- ===== NOUVEAU : CONSEIL POUR LES CATÉGORIES ===== -->
                                <div class="category-hint">
                                    <i class="feather-info"></i>
                                    <span><strong>Conseil :</strong> Un type d'évaluation ne peut avoir qu'une seule
                                        catégorie (TJ, Examen ou Épreuve nationale). Les autres catégories seront
                                        automatiquement décochées.</span>
                                </div>

                                <!-- Formulaire principal -->
                                <form id="multipleTypesForm" method="POST"
                                    action="{{ isset($isMassEdit) && $isMassEdit ? route('admin.types-evaluation.update.multiple') : route('admin.types-evaluation.store.multiple') }}"
                                    enctype="multipart/form-data">
                                    @csrf

                                    <!-- METHODE PUT POUR LE MODE ÉDITION -->
                                    @if (isset($isMassEdit) && $isMassEdit)
                                        @method('PUT')
                                    @endif

                                    <!-- Légende des champs -->
                                    <div class="alert alert-info mb-4 py-2">
                                        <div class="row g-2">
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Nom</strong> :
                                                    Obligatoire</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Note sur</strong> : Valeur
                                                    max (10, 20, 100...)</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Coefficient</strong> :
                                                    Poids de la note</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Catégorie</strong> :
                                                    TJ/Examen/National</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Code auto</strong> :
                                                    Généré du nom</small>
                                            </div>
                                            <div class="col-md-2">
                                                <small><i class="feather-info me-1"></i> <strong>Description</strong> :
                                                    Dans le modal info</small>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- En-tête du tableau -->
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <div>
                                            <h6 class="mb-0">
                                                @if (isset($isMassEdit) && $isMassEdit)
                                                    <i class="feather-edit me-2"></i>
                                                    Liste des types à modifier
                                                @else
                                                    <i class="feather-layers me-2"></i>
                                                    Informations des types
                                                @endif
                                            </h6>
                                            <small class="text-muted">
                                                @if (isset($isMassEdit) && $isMassEdit)
                                                    <span class="badge bg-soft-primary text-primary">
                                                        <i class="feather-check-circle me-1"></i> Mode édition -
                                                        {{ count($typeEvaluations ?? []) }} types
                                                    </span>
                                                @else
                                                    <span class="badge bg-soft-success text-success">
                                                        <i class="feather-check-circle me-1"></i> Aucun type par défaut
                                                    </span>
                                                    <span class="badge bg-soft-warning text-warning ms-2">
                                                        <i class="feather-plus-circle me-1"></i> Cliquez sur "Ajouter un
                                                        type"
                                                    </span>
                                                @endif
                                            </small>
                                        </div>
                                        @if (!isset($isMassEdit))
                                            <button type="button" class="btn btn-success btn-sm"
                                                onclick="addNewTypeRow()">
                                                <i class="feather-plus me-2"></i> Ajouter un type
                                            </button>
                                        @endif
                                    </div>

                                    <!-- Tableau des types avec scroll horizontal -->
                                    <div class="table-scroll-container">
                                        <table class="table table-bordered mb-0" id="typesTable">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="align-middle table-nom">Nom *</th>
                                                    <th class="align-middle table-valeur">Note sur *</th>
                                                    <th class="align-middle table-coeff">Coeff. *</th>
                                                    <th class="align-middle table-tj">TJ</th>
                                                    <th class="align-middle table-examen">Examen</th>
                                                    <th class="align-middle table-national">National</th>
                                                    <th class="align-middle table-ordre">Ordre</th>
                                                    <th class="align-middle table-statut">Actif</th>
                                                    <th class="align-middle text-center table-actions">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody id="typesTableBody">
                                                <!-- LES LIGNES SERONT AJOUTÉES DYNAMIQUEMENT -->
                                            </tbody>
                                        </table>

                                        <!-- Message tableau vide -->
                                        @if (!isset($isMassEdit))
                                            <div id="emptyTableMessage" class="empty-table-message">
                                                <i class="feather-check-circle"></i>
                                                <h6>Aucun type ajouté</h6>
                                                <p>Cliquez sur le bouton <span class="badge bg-success">+ Ajouter un
                                                        type</span> pour commencer.</p>
                                            </div>
                                        @endif
                                    </div>

                                    <!-- Feedback en temps réel -->
                                    <div class="alert alert-light border py-2 my-3">
                                        <div class="row text-center g-0">
                                            @if (isset($isMassEdit))
                                                <div class="col-md-4 border-end">
                                                    <small class="d-block text-muted">Types</small>
                                                    <span class="fw-bold text-primary"
                                                        id="feedback-total">{{ count($typeEvaluations ?? []) }}</span>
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
                                                    <small class="d-block text-muted">Types ajoutés</small>
                                                    <span class="fw-bold text-primary" id="feedback-total">0</span>
                                                </div>
                                                <div class="col-md-3 border-end">
                                                    <small class="d-block text-muted">Valides</small>
                                                    <span class="fw-bold text-success" id="feedback-valides">0</span>
                                                </div>
                                                <div class="col-md-3 border-end">
                                                    <small class="d-block text-muted">Catégories</small>
                                                    <span class="fw-bold text-info" id="feedback-categories">0</span>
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
                                            id="saveTypesBtn" onclick="submitTypesForm()">
                                            <i class="feather-{{ isset($isMassEdit) ? 'save' : 'save' }} me-2"></i>
                                            {{ isset($isMassEdit) ? 'METTRE À JOUR' : 'CRÉER LES TYPES' }}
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

    <!-- MODAL INFORMATIONS SUPPLÉMENTAIRES (DESCRIPTION) -->
    <div class="modal fade" id="extraInfoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title mb-0">
                        <i class="feather-info me-2"></i>Description du type
                        <small id="extraInfoTypeName" class="ms-2 text-muted"></small>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <input type="hidden" id="currentTypeRowId">
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label fw-bold mb-1">Description détaillée</label>
                            <textarea class="form-control form-control-sm" id="descriptionTextarea" rows="4"
                                placeholder="Description complète du type d'évaluation..." style="font-size: 0.85rem;"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i> Fermer
                    </button>
                    <button type="button" class="btn btn-primary btn-sm" onclick="saveExtraInfo()">
                        <i class="feather-save me-1"></i> Enregistrer
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL CRÉATION TYPES PAR DÉFAUT -->
    <div class="modal fade" id="defaultTypesModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header py-2">
                    <h6 class="modal-title mb-0">
                        <i class="feather-database me-2"></i>Types par défaut
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3">
                    <p>Voulez-vous créer les types d'évaluation par défaut ?</p>
                    <p class="text-muted small">Les types suivants seront créés :</p>
                    <ul class="list-unstyled">
                        <li><span class="badge bg-info me-2">TJ</span> Travail Journalier (P1-P6)</li>
                        <li><span class="badge bg-warning me-2">EXAM_S1</span> Examen Semestre 1</li>
                        <li><span class="badge bg-warning me-2">EXAM_S2</span> Examen Semestre 2</li>
                        <li><span class="badge bg-danger me-2">ENAFEP</span> Examen National</li>
                        <li><span class="badge bg-danger me-2">TENASOSP</span> Test National</li>
                        <li><span class="badge bg-danger me-2">EXETAT</span> Examen d'État</li>
                        <li><span class="badge bg-secondary me-2">Autres</span> Interro, Devoir, TP, etc.</li>
                    </ul>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">
                        <i class="feather-x me-1"></i> Annuler
                    </button>
                    <form id="createDefaultForm" action="{{ route('admin.types-evaluation.create-default') }}"
                        method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-info btn-sm">
                            <i class="feather-check-circle me-1"></i> Créer
                        </button>
                    </form>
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
        let allTypesExtraData = {};
        let currentTypeRowId = null;
        let activeTooltip = null;

        // Valeurs par défaut
        const defaultValeurSur = 10;
        const defaultCoefficient = 1.0;

        // DIFFÉRENCIATION CLAIRE : MODE CRÉATION vs MODE ÉDITION
        const isEditMode = {{ isset($isMassEdit) && $isMassEdit ? 'true' : 'false' }};
        const isCreateMode = {{ !isset($isMassEdit) ? 'true' : 'false' }};

        // ===== DONNÉES POUR LE MODE ÉDITION =====
        @if (isset($isMassEdit) && $isMassEdit && isset($typeEvaluations))
            const editTypesData = @json($typeEvaluations);
            @if (isset($firstType))
                const firstTypeData = @json($firstType);
            @endif
        @endif

        // ===== INITIALISATION =====
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser les tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            if (isEditMode) {
                // ✅ MODE ÉDITION : CHARGER LES TYPES EXISTANTS
                console.log('🔵 Mode édition activé - {{ count($typeEvaluations ?? []) }} types');
                loadEditTypesData();

                // Cacher le bouton d'ajout en mode édition
                const addButton = document.querySelector('button[onclick="addNewTypeRow()"]');
                if (addButton) addButton.style.display = 'none';

            } else {
                // ✅ MODE CRÉATION : AUCUNE LIGNE PAR DÉFAUT
                console.log('🟢 Mode création activé - 0 type par défaut');

                const tbody = document.getElementById('typesTableBody');
                if (tbody) {
                    tbody.innerHTML = '';
                }

                const emptyMessage = document.getElementById('emptyTableMessage');
                if (emptyMessage) {
                    emptyMessage.style.display = 'block';
                }

                updateFeedback();
            }
        });

        // ===== FONCTION POUR CACHER LE TOOLTIP =====
        function hideTooltip() {
            if (activeTooltip) {
                activeTooltip.remove();
                activeTooltip = null;
            }
        }

        // ===== FONCTION POUR AFFICHER UN TOOLTIP =====
        function showTooltip(element, message, isError = true) {
            hideTooltip();

            const rect = element.getBoundingClientRect();
            const tooltip = document.createElement('div');
            tooltip.className = 'category-tooltip';
            tooltip.style.left = rect.left + (rect.width / 2) + 'px';
            tooltip.style.top = (rect.top - 40) + 'px';
            tooltip.style.position = 'fixed';
            tooltip.textContent = message;

            document.body.appendChild(tooltip);
            activeTooltip = tooltip;

            setTimeout(() => {
                if (activeTooltip) {
                    activeTooltip.remove();
                    activeTooltip = null;
                }
            }, 2000);
        }

        // ===== NOUVELLE VERSION DE VALIDATION DE CATÉGORIE AVEC UX AMÉLIORÉE =====
        function validateCategory(rowId, changedCheckbox = null) {
            const row = document.getElementById(rowId);
            if (!row) return;

            const tjCheck = row.querySelector('.type-tj-checkbox');
            const examenCheck = row.querySelector('.type-examen-checkbox');
            const nationalCheck = row.querySelector('.type-national-checkbox');

            if (!tjCheck || !examenCheck || !nationalCheck) return;

            // Compter combien sont cochés
            const checkedCount = (tjCheck.checked ? 1 : 0) +
                (examenCheck.checked ? 1 : 0) +
                (nationalCheck.checked ? 1 : 0);

            // Retirer les classes d'erreur
            [tjCheck, examenCheck, nationalCheck].forEach(checkbox => {
                checkbox.classList.remove('category-error');
            });
            row.classList.remove('has-category-error');

            if (checkedCount > 1) {
                // Ajouter la classe d'erreur aux cases cochées
                if (tjCheck.checked) tjCheck.classList.add('category-error');
                if (examenCheck.checked) examenCheck.classList.add('category-error');
                if (nationalCheck.checked) nationalCheck.classList.add('category-error');
                row.classList.add('has-category-error');

                // Afficher un tooltip sur la case qui vient d'être cochée
                if (changedCheckbox) {
                    showTooltip(changedCheckbox, 'Une seule catégorie autorisée !');
                }

                // Décocher la case qui vient d'être cochée (si c'est celle qui a été changée)
                if (changedCheckbox) {
                    changedCheckbox.checked = false;
                    changedCheckbox.classList.add('checkbox-changed');
                    setTimeout(() => {
                        changedCheckbox.classList.remove('checkbox-changed');
                    }, 200);
                }
            }

            updateCategoriesCount();
            updateFeedback();
        }

        // ===== CHARGEMENT DES DONNÉES EN MODE ÉDITION =====
        function loadEditTypesData() {
            const tbody = document.getElementById('typesTableBody');
            tbody.innerHTML = '';

            if (editTypesData && editTypesData.length > 0) {
                editTypesData.forEach((type, index) => {
                    addEditTypeRow(type, index);
                });
            }

            updateFeedback();
        }

        // ===== AJOUTER UNE LIGNE TYPE EN MODE ÉDITION =====
        function addEditTypeRow(type, index) {
            const tbody = document.getElementById('typesTableBody');
            const rowId = `type-${++rowCounter}`;

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'type-row fade-in';

            row.innerHTML = `
                <input type="hidden" name="type_evaluations[${index}][id]" value="${type.id || ''}">
                
                <td class="align-middle table-nom">
                    <input type="text" 
                           class="form-control form-control-xs type-nom-input" 
                           name="type_evaluations[${index}][nom]" 
                           value="${type.nom || ''}"
                           placeholder="Période, Examen..." 
                           required
                           onchange="validateTypeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-valeur">
                    <input type="number" 
                           class="form-control form-control-xs type-valeur-input" 
                           name="type_evaluations[${index}][valeur_sur_defaut]" 
                           value="${type.valeur_sur_defaut || 10}"
                           min="0.5" max="999.99" step="0.5" required
                           onchange="validateTypeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-coeff">
                    <input type="number" 
                           class="form-control form-control-xs type-coeff-input" 
                           name="type_evaluations[${index}][coefficient_defaut]" 
                           value="${type.coefficient_defaut || 1.0}"
                           min="0.1" max="10" step="0.1" required
                           onchange="validateTypeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-tj">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-tj-checkbox" 
                               name="type_evaluations[${index}][est_tj]" 
                               value="1"
                               ${type.est_tj ? 'checked' : ''}
                               onchange="validateCategory('${rowId}', this); updateFeedback();">
                    </div>
                </td>
                
                <td class="align-middle table-examen">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-examen-checkbox" 
                               name="type_evaluations[${index}][est_examen]" 
                               value="1"
                               ${type.est_examen ? 'checked' : ''}
                               onchange="validateCategory('${rowId}', this); updateFeedback();">
                    </div>
                </td>
                
                <td class="align-middle table-national">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-national-checkbox" 
                               name="type_evaluations[${index}][est_epreuve_nationale]" 
                               value="1"
                               ${type.est_epreuve_nationale ? 'checked' : ''}
                               onchange="validateCategory('${rowId}', this); updateFeedback();">
                    </div>
                </td>
                
                <td class="align-middle table-ordre">
                    <input type="number" 
                           class="form-control form-control-xs type-ordre-input" 
                           name="type_evaluations[${index}][ordre_affichage]" 
                           value="${type.ordre_affichage || ''}"
                           min="0" step="10"
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-statut">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-actif-checkbox" 
                               name="type_evaluations[${index}][active]" 
                               value="1"
                               ${type.active ? 'checked' : ''}
                               onchange="updateFeedback()">
                    </div>
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')" title="Description">
                            <i class="feather-info"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            // Initialiser les données supplémentaires
            allTypesExtraData[rowId] = {
                description: type.description || ''
            };

            validateTypeRow(rowId);
            return rowId;
        }

        // ===== AJOUTER UNE LIGNE EN MODE CRÉATION =====
        function addNewTypeRow() {
            if (isEditMode) {
                console.warn('⚠️ Impossible d\'ajouter un type en mode édition');
                return null;
            }

            const tbody = document.getElementById('typesTableBody');
            const rowId = `type-${++rowCounter}`;
            const typeIndex = rowCounter;

            const emptyMessage = document.getElementById('emptyTableMessage');
            if (emptyMessage) {
                emptyMessage.style.display = 'none';
            }

            const row = document.createElement('tr');
            row.id = rowId;
            row.className = 'type-row fade-in';

            row.innerHTML = `
                <td class="align-middle table-nom">
                    <input type="text" 
                           class="form-control form-control-xs type-nom-input" 
                           name="type_evaluations[${typeIndex}][nom]" 
                           placeholder="Période, Examen, TJ..." 
                           required
                           onchange="validateTypeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-valeur">
                    <input type="number" 
                           class="form-control form-control-xs type-valeur-input" 
                           name="type_evaluations[${typeIndex}][valeur_sur_defaut]" 
                           value="${defaultValeurSur}"
                           min="0.5" max="999.99" step="0.5" required
                           onchange="validateTypeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-coeff">
                    <input type="number" 
                           class="form-control form-control-xs type-coeff-input" 
                           name="type_evaluations[${typeIndex}][coefficient_defaut]" 
                           value="${defaultCoefficient}"
                           min="0.1" max="10" step="0.1" required
                           onchange="validateTypeRow('${rowId}'); updateFeedback()">
                </td>
                
                <td class="align-middle table-tj">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-tj-checkbox" 
                               name="type_evaluations[${typeIndex}][est_tj]" 
                               value="1"
                               onchange="validateCategory('${rowId}', this); updateFeedback();">
                    </div>
                </td>
                
                <td class="align-middle table-examen">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-examen-checkbox" 
                               name="type_evaluations[${typeIndex}][est_examen]" 
                               value="1"
                               onchange="validateCategory('${rowId}', this); updateFeedback();">
                    </div>
                </td>
                
                <td class="align-middle table-national">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-national-checkbox" 
                               name="type_evaluations[${typeIndex}][est_epreuve_nationale]" 
                               value="1"
                               onchange="validateCategory('${rowId}', this); updateFeedback();">
                    </div>
                </td>
                
                <td class="align-middle table-ordre">
                    <input type="number" 
                           class="form-control form-control-xs type-ordre-input" 
                           name="type_evaluations[${typeIndex}][ordre_affichage]" 
                           min="0" step="10"
                           onchange="updateFeedback()">
                </td>
                
                <td class="align-middle table-statut">
                    <div class="form-check">
                        <input type="checkbox" 
                               class="form-check-input type-actif-checkbox" 
                               name="type_evaluations[${typeIndex}][active]" 
                               value="1" checked
                               onchange="updateFeedback()">
                    </div>
                </td>
                
                <td class="align-middle text-center">
                    <div class="action-buttons">
                        <button type="button" class="btn-action btn-action-info" onclick="openExtraInfoModal('${rowId}')" title="Description">
                            <i class="feather-info"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-duplicate" onclick="duplicateTypeRow('${rowId}')" title="Dupliquer">
                            <i class="feather-copy"></i>
                        </button>
                        <button type="button" class="btn-action btn-action-delete" onclick="removeTypeRow('${rowId}')" title="Supprimer">
                            <i class="feather-trash-2"></i>
                        </button>
                    </div>
                </td>
            `;

            tbody.appendChild(row);

            allTypesExtraData[rowId] = {
                description: ''
            };

            validateTypeRow(rowId);
            updateFeedback();
            updateCategoriesCount();

            return rowId;
        }

        // ===== VALIDATION D'UNE LIGNE =====
        function validateTypeRow(rowId) {
            const row = document.getElementById(rowId);
            if (!row) return false;

            const nom = row.querySelector('.type-nom-input')?.value.trim() || '';
            const valeur = parseFloat(row.querySelector('.type-valeur-input')?.value) || 0;
            const coeff = parseFloat(row.querySelector('.type-coeff-input')?.value) || 0;

            let isValid = true;

            // Validation Nom
            const nomInput = row.querySelector('.type-nom-input');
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

            // Validation Valeur
            const valeurInput = row.querySelector('.type-valeur-input');
            if (valeur < 0.5 || valeur > 999.99) {
                if (valeurInput) {
                    valeurInput.classList.add('invalid-field');
                    valeurInput.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (valeurInput) {
                    valeurInput.classList.remove('invalid-field');
                    valeurInput.classList.add('valid-field');
                }
            }

            // Validation Coefficient
            const coeffInput = row.querySelector('.type-coeff-input');
            if (coeff < 0.1 || coeff > 10) {
                if (coeffInput) {
                    coeffInput.classList.add('invalid-field');
                    coeffInput.classList.remove('valid-field');
                }
                isValid = false;
            } else {
                if (coeffInput) {
                    coeffInput.classList.remove('invalid-field');
                    coeffInput.classList.add('valid-field');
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
        function validateAllTypes() {
            const rows = document.querySelectorAll('#typesTableBody tr');
            let validCount = 0;
            let totalRows = rows.length;
            let categoriesCount = 0;
            let categoryErrors = 0;

            rows.forEach(row => {
                if (validateTypeRow(row.id)) {
                    validCount++;
                }

                const tjCheck = row.querySelector('.type-tj-checkbox');
                const examenCheck = row.querySelector('.type-examen-checkbox');
                const nationalCheck = row.querySelector('.type-national-checkbox');

                const checkedCount = (tjCheck && tjCheck.checked ? 1 : 0) +
                    (examenCheck && examenCheck.checked ? 1 : 0) +
                    (nationalCheck && nationalCheck.checked ? 1 : 0);

                if (checkedCount > 1) {
                    categoryErrors++;
                }

                if (checkedCount >= 1) {
                    categoriesCount++;
                }
            });

            return {
                validCount,
                totalRows,
                categoriesCount,
                categoryErrors
            };
        }

        // ===== FEEDBACK =====
        function updateFeedback() {
            const validation = validateAllTypes();

            document.getElementById('feedback-total').textContent = validation.totalRows;
            document.getElementById('feedback-valides').textContent = validation.validCount;

            if (!isEditMode) {
                document.getElementById('feedback-categories').textContent = validation.categoriesCount;
            }

            if (isCreateMode) {
                const statusElement = document.getElementById('formStatus');
                if (statusElement) {
                    if (validation.totalRows === 0) {
                        statusElement.textContent = 'Aucun type';
                        statusElement.className = 'fw-bold text-secondary';
                    } else if (validation.categoryErrors > 0) {
                        statusElement.textContent = `${validation.categoryErrors} erreur(s) de catégorie`;
                        statusElement.className = 'fw-bold text-danger';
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

        function updateCategoriesCount() {
            const validation = validateAllTypes();
            if (!isEditMode) {
                document.getElementById('feedback-categories').textContent = validation.categoriesCount;
            }
        }

        // ===== MODAL INFORMATIONS SUPPLÉMENTAIRES (DESCRIPTION) =====
        function openExtraInfoModal(rowId) {
            document.getElementById('currentTypeRowId').value = rowId;
            const extraData = allTypesExtraData[rowId] || {};

            document.getElementById('descriptionTextarea').value = extraData.description || '';

            const row = document.getElementById(rowId);
            const typeName = row?.querySelector('.type-nom-input')?.value || 'Type';
            document.getElementById('extraInfoTypeName').textContent = `(${typeName})`;

            const modal = new bootstrap.Modal(document.getElementById('extraInfoModal'));
            modal.show();
        }

        function saveExtraInfo() {
            const rowId = document.getElementById('currentTypeRowId').value;
            if (rowId && allTypesExtraData[rowId]) {
                allTypesExtraData[rowId] = {
                    ...allTypesExtraData[rowId],
                    description: document.getElementById('descriptionTextarea').value
                };

                const modal = bootstrap.Modal.getInstance(document.getElementById('extraInfoModal'));
                if (modal) modal.hide();
            }
        }

        // ===== ACTIONS SUR LES LIGNES =====
        function duplicateTypeRow(rowId) {
            if (isEditMode) {
                console.warn('⚠️ Impossible de dupliquer en mode édition');
                return;
            }

            const sourceRow = document.getElementById(rowId);
            if (!sourceRow) return;

            const newRowId = addNewTypeRow();
            const newRow = document.getElementById(newRowId);

            const fieldsToCopy = [
                '.type-nom-input', '.type-valeur-input', '.type-coeff-input',
                '.type-tj-checkbox', '.type-examen-checkbox', '.type-national-checkbox',
                '.type-ordre-input', '.type-actif-checkbox'
            ];

            fieldsToCopy.forEach(selector => {
                const sourceField = sourceRow.querySelector(selector);
                const targetField = newRow.querySelector(selector);
                if (sourceField && targetField) {
                    if (sourceField.type === 'checkbox') {
                        targetField.checked = sourceField.checked;
                    } else {
                        targetField.value = sourceField.value;
                    }
                }
            });

            if (allTypesExtraData[rowId]) {
                allTypesExtraData[newRowId] = JSON.parse(JSON.stringify(allTypesExtraData[rowId]));
            }

            validateTypeRow(newRowId);
            updateFeedback();
            updateCategoriesCount();
        }

        function removeTypeRow(rowId) {
            if (isEditMode) {
                console.warn('⚠️ Impossible de supprimer en mode édition');
                Swal.fire({
                    icon: 'info',
                    title: 'Mode édition',
                    text: 'Vous ne pouvez pas supprimer de types en mode édition.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#3454d1'
                });
                return;
            }

            Swal.fire({
                title: 'Confirmer la suppression',
                html: '<p>Êtes-vous sûr de vouloir supprimer ce type d\'évaluation ?</p><p class="text-danger"><small>Cette action est irréversible</small></p>',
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
                        delete allTypesExtraData[rowId];
                        updateFeedback();
                        updateCategoriesCount();
                    }
                }
            });
        }

        // ===== RÉINITIALISATION =====
        function resetTypesForm() {
            if (isEditMode) {
                console.warn('⚠️ Impossible de réinitialiser en mode édition');
                return;
            }

            Swal.fire({
                title: 'Réinitialiser',
                text: 'Voulez-vous vraiment supprimer tous les types ajoutés ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui',
                cancelButtonText: 'Annuler',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    const tbody = document.getElementById('typesTableBody');
                    tbody.innerHTML = '';
                    allTypesExtraData = {};
                    rowCounter = 0;

                    const emptyMessage = document.getElementById('emptyTableMessage');
                    if (emptyMessage) {
                        emptyMessage.style.display = 'block';
                    }

                    updateFeedback();
                    updateCategoriesCount();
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

            resetTypesForm();
        }

        function createDefaultTypes() {
            const modal = new bootstrap.Modal(document.getElementById('defaultTypesModal'));
            modal.show();
        }

        // ===== FONCTION PRINCIPALE DE SOUMISSION =====
        function submitTypesForm() {
            const validation = validateAllTypes();

            if (validation.totalRows === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Aucun type',
                    text: 'Veuillez ajouter au moins un type d\'évaluation.',
                    confirmButtonText: 'Ajouter un type',
                    confirmButtonColor: '#10b981'
                }).then((result) => {
                    if (result.isConfirmed && isCreateMode) {
                        addNewTypeRow();
                    }
                });
                return;
            }

            if (validation.categoryErrors > 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Erreurs de catégories',
                    html: `<p><strong>${validation.categoryErrors} type(s)</strong> ont plusieurs catégories sélectionnées.</p>
                           <p>Un type ne peut avoir qu'une seule catégorie (TJ, Examen ou Épreuve nationale).</p>`,
                    confirmButtonText: 'Corriger',
                    confirmButtonColor: '#dc3545'
                });
                return;
            }

            if (validation.validCount === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Types incomplets',
                    text: 'Veuillez remplir le nom pour chaque type.',
                    confirmButtonText: 'Compris',
                    confirmButtonColor: '#f59e0b'
                });
                return;
            }

            if (validation.validCount < validation.totalRows) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Types incomplets',
                    text: `${validation.validCount}/${validation.totalRows} types sont valides. Voulez-vous continuer quand même ?`,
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

        // ===== SOUMISSION DU FORMULAIRE =====
        function submitForm() {
            const form = document.getElementById('multipleTypesForm');
            const formData = new FormData(form);

            // ✅ MODE CRÉATION : RÉINDEXATION COMPLÈTE
            if (isCreateMode) {
                // Supprimer tous les champs types existants
                const keysToDelete = [];
                for (let pair of formData.entries()) {
                    if (pair[0].startsWith('type_evaluations[')) {
                        keysToDelete.push(pair[0]);
                    }
                }
                keysToDelete.forEach(key => formData.delete(key));

                // Récupérer toutes les lignes
                const rows = document.querySelectorAll('#typesTableBody tr');

                // Réindexer et ajouter chaque type
                rows.forEach((row, index) => {
                    const rowId = row.id;

                    // 📝 CHAMPS OBLIGATOIRES
                    const nomInput = row.querySelector('.type-nom-input');
                    if (nomInput && nomInput.value.trim()) {
                        formData.append(`type_evaluations[${index}][nom]`, nomInput.value.trim());
                    }

                    const valeurInput = row.querySelector('.type-valeur-input');
                    if (valeurInput && valeurInput.value) {
                        formData.append(`type_evaluations[${index}][valeur_sur_defaut]`, valeurInput.value);
                    }

                    const coeffInput = row.querySelector('.type-coeff-input');
                    if (coeffInput && coeffInput.value) {
                        formData.append(`type_evaluations[${index}][coefficient_defaut]`, coeffInput.value);
                    }

                    // 📝 CATÉGORIES
                    const tjCheck = row.querySelector('.type-tj-checkbox');
                    if (tjCheck && tjCheck.checked) {
                        formData.append(`type_evaluations[${index}][est_tj]`, '1');
                    }

                    const examenCheck = row.querySelector('.type-examen-checkbox');
                    if (examenCheck && examenCheck.checked) {
                        formData.append(`type_evaluations[${index}][est_examen]`, '1');
                    }

                    const nationalCheck = row.querySelector('.type-national-checkbox');
                    if (nationalCheck && nationalCheck.checked) {
                        formData.append(`type_evaluations[${index}][est_epreuve_nationale]`, '1');
                    }

                    // 📝 AUTRES CHAMPS
                    const ordreInput = row.querySelector('.type-ordre-input');
                    if (ordreInput && ordreInput.value) {
                        formData.append(`type_evaluations[${index}][ordre_affichage]`, ordreInput.value);
                    }

                    const actifCheck = row.querySelector('.type-actif-checkbox');
                    if (actifCheck) {
                        formData.append(`type_evaluations[${index}][active]`, actifCheck.checked ? '1' : '0');
                    }

                    // 📝 DESCRIPTION (DEPUIS LE MODAL)
                    if (allTypesExtraData[rowId] && allTypesExtraData[rowId].description) {
                        formData.append(`type_evaluations[${index}][description]`, allTypesExtraData[rowId]
                            .description);
                    }
                });
            }

            // ✅ MODE ÉDITION : Conserver les IDs
            if (isEditMode) {
                if (!formData.has('_method')) {
                    formData.append('_method', 'PUT');
                }
            }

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
                .then(response => response.json())
                .then(data => {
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
                                window.location.href = '{{ route('admin.types-evaluation.index') }}';
                            }
                        });
                    } else {
                        let errorMessage = data.message || 'Une erreur est survenue';
                        if (data.errors) {
                            errorMessage = '<ul>';

                            // Vérifier si c'est un objet
                            if (typeof data.errors === 'object' && data.errors !== null) {
                                Object.values(data.errors).forEach(errors => {
                                    if (Array.isArray(errors)) {
                                        errors.forEach(err => {
                                            errorMessage += `<li>${err}</li>`;
                                        });
                                    } else if (typeof errors === 'string') {
                                        errorMessage += `<li>${errors}</li>`;
                                    }
                                });
                            }
                            // Si c'est une chaîne
                            else if (typeof data.errors === 'string') {
                                errorMessage += `<li>${data.errors}</li>`;
                            }
                            // Si c'est un tableau
                            else if (Array.isArray(data.errors)) {
                                data.errors.forEach(err => {
                                    errorMessage += `<li>${err}</li>`;
                                });
                            }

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