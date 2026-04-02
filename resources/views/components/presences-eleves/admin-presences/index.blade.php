{{-- resources/views/admin/presences/index.blade.php --}}

@extends('base')

@section('title')
    Gestion des présences / absences - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('styles')
    <style>
        /* Actions rapides - boutons avec couleurs correspondantes */
        .action-btn {
            padding: 0.85rem 1rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        /* Bouton PRÉSENT - vert comme le chiffre */
        .action-btn-present {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(40, 167, 69, 0.3);
        }

        .action-btn-present:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.4);
        }

        /* Bouton ABSENT - rouge comme le chiffre */
        .action-btn-absent {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(220, 53, 69, 0.3);
        }

        .action-btn-absent:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4);
        }

        /* Bouton RETARD - orange comme le chiffre */
        .action-btn-retard {
            background: linear-gradient(135deg, #ffc107 0%, #ff9f00 100%);
            color: #212529;
            box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);
        }

        .action-btn-retard:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 193, 7, 0.4);
        }

        /* Bouton JUSTIFIÉ - bleu comme le chiffre */
        .action-btn-justifie {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
            color: white;
            box-shadow: 0 2px 8px rgba(23, 162, 184, 0.3);
        }

        .action-btn-justifie:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(23, 162, 184, 0.4);
        }

        /* Cartes statistiques */
        .stat-card {
            background: #f8f9fa;
            border-radius: 16px;
            padding: 1rem;
            transition: all 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .stat-number {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .action-buttons .row {
                gap: 1rem;
            }

            .stat-number {
                font-size: 1.5rem;
            }
        }

        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        }

        .stats-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }

        .stats-label {
            color: #6c757d;
            font-size: 13px;
            margin-bottom: 0;
        }

        .badge-present {
            background: #28a745;
            color: white;
        }

        .badge-absent {
            background: #dc3545;
            color: white;
        }

        .badge-retard {
            background: #ffc107;
            color: #212529;
        }

        .badge-justifie {
            background: #17a2b8;
            color: white;
        }

        .badge-en-attente {
            background: #ffc107;
            color: #212529;
        }

        .badge-valide {
            background: #28a745;
            color: white;
        }

        .badge-refuse {
            background: #dc3545;
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .avatar-text {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .pagination {
            margin-bottom: 0;
            gap: 5px;
        }

        .page-item .page-link {
            color: #3454d1;
            border-radius: 6px !important;
            margin: 0 2px;
            border: 1px solid #dee2e6;
            padding: 0.5rem 0.85rem;
        }

        .page-item.active .page-link {
            background-color: #3454d1;
            border-color: #3454d1;
            color: white;
        }

        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            z-index: 1050 !important;
            overflow: auto !important;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .fs-40 {
            font-size: 40px;
        }

        .chart-container {
            position: relative;
            width: 100%;
            height: 450px;
        }

        @media (max-width: 768px) {
            .chart-container {
                height: 300px;
            }
        }

        .filter-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .alert-dismissible .btn-close {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
        }

        /* ============================================
               STYLES POUR LE MODAL D'APPEL
            ============================================ */

        .appel-modal .modal-content {
            border-radius: 16px;
            overflow: hidden;
        }

        .appel-modal .modal-header {
            background: linear-gradient(135deg, #2c3e50 0%, #1a2a3a 100%);
            padding: 1rem 1.5rem;
        }

        .appel-modal .modal-header .modal-title {
            color: white;
            font-weight: 600;
        }

        .appel-modal .modal-body {
            padding: 1.5rem;
            max-height: 80vh;
            overflow-y: auto;
        }

        /* Onglets */
        .nav-tabs-custom {
            border-bottom: 2px solid #e9ecef;
            margin-bottom: 1.5rem;
        }

        .nav-tabs-custom .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 500;
            padding: 0.75rem 1.5rem;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-tabs-custom .nav-link:hover {
            color: #3454d1;
            background-color: transparent;
        }

        .nav-tabs-custom .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 3px solid #3454d1;
        }

        .nav-tabs-custom .nav-link i {
            margin-right: 8px;
        }

        /* Formulaires */
        .form-section {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        /* Actions rapides */
        .action-buttons {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }

        .action-btn {
            flex: 1;
            padding: 0.75rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
            border: none;
        }

        .action-btn-success {
            background: #28a745;
            color: white;
        }

        .action-btn-danger {
            background: #dc3545;
            color: white;
        }

        .action-btn-warning {
            background: #ffc107;
            color: #212529;
        }

        .action-btn-info {
            background: #17a2b8;
            color: white;
        }

        /* Tableau des élèves */
        .students-table {
            background: white;
            border-radius: 12px;
            overflow-x: auto;
        }

        .students-table table {
            width: 100%;
            border-collapse: collapse;
        }

        .students-table th {
            background: #f8f9fa;
            padding: 12px;
            font-weight: 600;
            font-size: 13px;
            text-align: center;
            border-bottom: 2px solid #e9ecef;
        }

        .students-table td {
            padding: 10px 8px;
            border-bottom: 1px solid #e9ecef;
            vertical-align: middle;
            text-align: center;
        }

        .student-name {
            text-align: left;
            font-weight: 500;
        }

        .student-matricule {
            font-size: 12px;
            color: #6c757d;
        }

        /* Boutons radio personnalisés */
        .status-radio {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .status-radio input {
            display: none;
        }

        .status-radio .radio-label {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
            cursor: pointer;
        }

        .status-radio.present .radio-label {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .status-radio.absent .radio-label {
            background: #ffebee;
            color: #c62828;
        }

        .status-radio.retard .radio-label {
            background: #fff3e0;
            color: #ed6c02;
        }

        .status-radio.justifie .radio-label {
            background: #e3f2fd;
            color: #0288d1;
        }

        .status-radio input:checked+.radio-label {
            transform: scale(1.1);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        }

        .status-radio.present input:checked+.radio-label {
            background: #2e7d32;
            color: white;
        }

        .status-radio.absent input:checked+.radio-label {
            background: #c62828;
            color: white;
        }

        .status-radio.retard input:checked+.radio-label {
            background: #ed6c02;
            color: white;
        }

        .status-radio.justifie input:checked+.radio-label {
            background: #0288d1;
            color: white;
        }

        /* Champs conditionnels */
        .detail-row {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 12px;
            margin-top: 8px;
            display: none;
        }

        .detail-row.show {
            display: block;
        }

        .stat-recap {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 20px;
        }

        .stat-recap .stat-item {
            text-align: center;
        }

        .stat-recap .stat-number {
            font-size: 24px;
            font-weight: 700;
        }
    </style>
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- Page Header -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Gestion des présences / absences</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Présences</li>
                    </ul>
                </div>
               
            </div>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Alertes simplifiées -->
                @if (!empty($alertes))
                    <div class="row mb-4">
                        <div class="col-12">
                            @if (isset($alertes['justificatifs_en_attente']) && $alertes['justificatifs_en_attente']['count'] > 0)
                                <div class="alert alert-warning alert-dismissible fade show mb-3" role="alert">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="feather-clock fs-24"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <strong>{{ $alertes['justificatifs_en_attente']['count'] }}</strong>
                                            {{ $alertes['justificatifs_en_attente']['message'] }}
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                            @endif

                            @if (isset($alertes['eleves_absents_recurrents']) && $alertes['eleves_absents_recurrents']['count'] > 0)
                                <div class="alert alert-info alert-dismissible fade show mb-3" role="alert">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="feather-alert-triangle fs-24"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <strong>{{ $alertes['eleves_absents_recurrents']['count'] }}</strong>
                                            {{ $alertes['eleves_absents_recurrents']['message'] }}
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                            @endif

                            @if (isset($alertes['appels_manquants']) && $alertes['appels_manquants']['count'] > 0)
                                <div class="alert alert-secondary alert-dismissible fade show mb-3" role="alert">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <i class="feather-bell fs-24"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <strong>{{ $alertes['appels_manquants']['count'] }}</strong>
                                            {{ $alertes['appels_manquants']['message'] }}
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

                <!-- Cartes Statistiques -->
                <div class="row">
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-file-text fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($stats['total'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Total présences</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="feather-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0 text-success">
                                            {{ number_format($stats['presents'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Présents</span>
                                        <small class="text-muted d-block">{{ $stats['taux_presence'] ?? 0 }}%</small>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success"
                                            style="width: {{ $stats['taux_presence'] ?? 0 }}%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-danger text-danger rounded-circle me-3">
                                        <i class="feather-x-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0 text-danger">
                                            {{ number_format($stats['absents'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Absents</span>
                                        <small class="text-muted d-block">{{ $stats['taux_absentisme'] ?? 0 }}%</small>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <span class="badge bg-soft-warning text-warning">
                                        <i class="feather-clock me-1"></i>{{ $stats['taux_justification'] ?? 0 }}%
                                        justifiés
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-clock fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0 text-warning">
                                            {{ number_format($stats['retards'] ?? 0, 0, ',', ' ') }}</h2>
                                        <span class="text-muted">Retards</span>
                                        <small class="text-muted d-block">{{ $stats['taux_retard'] ?? 0 }}%</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABLEAU DES PRÉSENCES -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="feather-list me-2"></i> Liste des présences / absences
                        </h5>
                        <div class="card-header-action">
                            <div class="dropdown">
                                <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                    <i class="feather-more-vertical"></i>
                                </a>
                                <div class="dropdown-menu dropdown-menu-end">
                                    <a class="dropdown-item" href="#" id="selectAllBtn">
                                        <i class="feather-check-square me-2"></i>Tout sélectionner
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    <a class="dropdown-item text-success" href="#" id="validerSelectionBtn">
                                        <i class="feather-check-circle me-2"></i>Valider sélection
                                    </a>
                                    <a class="dropdown-item text-danger" href="#" id="supprimerSelectionBtn">
                                        <i class="feather-trash-2 me-2"></i>Supprimer sélection
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body custom-card-action p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr class="border-b">
                                        <th width="30">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" id="checkboxAll">
                                            </div>
                                        </th>
                                        <th>Date</th>
                                        <th>Élève</th>
                                        <th>Matricule</th>
                                        <th>Classe</th>
                                        <th>Période</th>
                                        <th>Statut</th>
                                        <th>Motif</th>
                                        <th>Justification</th>
                                        <th width="100">Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="presencesTableBody">
                                    @forelse($presences as $presence)
                                        @php
                                            $statutColors = [
                                                'present' => 'success',
                                                'absent' => 'danger',
                                                'retard' => 'warning',
                                                'justifie' => 'info',
                                            ];
                                            $statutIcons = [
                                                'present' => 'check-circle',
                                                'absent' => 'x-circle',
                                                'retard' => 'clock',
                                                'justifie' => 'file-text',
                                            ];
                                            $statutLibelles = [
                                                'present' => 'Présent',
                                                'absent' => 'Absent',
                                                'retard' => 'Retard',
                                                'justifie' => 'Justifié',
                                            ];
                                            $justifColors = [
                                                'en_attente' => 'warning',
                                                'valide' => 'success',
                                                'refuse' => 'danger',
                                            ];
                                            $justifLibelles = [
                                                'en_attente' => 'En attente',
                                                'valide' => 'Validé',
                                                'refuse' => 'Refusé',
                                            ];
                                            $periodes = [
                                                'matin' => 'Matin',
                                                'apres-midi' => 'Après-midi',
                                                'journee' => 'Journée',
                                            ];
                                            $motifs = [
                                                'maladie' => '🏥 Maladie',
                                                'deuil' => '💔 Deuil',
                                                'force_majeure' => '⚠️ Force majeure',
                                                'pluie' => '☔ Pluie',
                                                'autre' => '📝 Autre',
                                            ];
                                        @endphp
                                        <tr id="presence-row-{{ $presence->id }}">
                                            <td>
                                                <div class="form-check">
                                                    <input type="checkbox" class="form-check-input checkbox-item"
                                                        value="{{ $presence->id }}">
                                                </div>
                                            </td>
                                            <td class="text-nowrap">
                                                {{ \Carbon\Carbon::parse($presence->date_presence)->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2">
                                                    <div
                                                        class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle">
                                                        {{ substr($presence->eleve->personne->nom_complet ?? '?', 0, 1) }}
                                                    </div>
                                                    <span
                                                        class="fw-semibold">{{ $presence->eleve->personne->nom_complet ?? 'N/A' }}</span>
                                                </div>
                                            </td>
                                            <td>{{ $presence->eleve->matricule ?? '-' }}</td>
                                            <td>{{ $presence->classe->nom_complet ?? ($presence->eleve->classeActuelle->nom ?? 'N/A') }}
                                            </td>
                                            <td>{{ $periodes[$presence->periode_journee] ?? $presence->periode_journee }}
                                            </td>
                                            <td>
                                                <span
                                                    class="badge bg-soft-{{ $statutColors[$presence->statut] ?? 'secondary' }} text-{{ $statutColors[$presence->statut] ?? 'secondary' }}">
                                                    <i
                                                        class="feather-{{ $statutIcons[$presence->statut] ?? 'help-circle' }} me-1"></i>
                                                    {{ $statutLibelles[$presence->statut] ?? $presence->statut }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($presence->type_motif)
                                                    <span
                                                        title="{{ $presence->motif }}">{{ $motifs[$presence->type_motif] ?? $presence->type_motif }}</span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($presence->statut_justification)
                                                    <span
                                                        class="badge bg-soft-{{ $justifColors[$presence->statut_justification] ?? 'secondary' }} text-{{ $justifColors[$presence->statut_justification] ?? 'secondary' }}">
                                                        {{ $justifLibelles[$presence->statut_justification] ?? $presence->statut_justification }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">—</span>
                                                @endif
                                            </td>
                                            <td class="text-end">
                                                <div class="dropdown">
                                                    <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                                        <i class="feather-more-vertical"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <a class="dropdown-item"
                                                            href="{{ route('admin.presences.show', $presence->id) }}">
                                                            <i class="feather-eye me-2"></i>Détails
                                                        </a>
                                                        @if ($presence->document_justificatif)
                                                            <a class="dropdown-item"
                                                                href="{{ route('admin.presences.telecharger', $presence->id) }}"
                                                                target="_blank">
                                                                <i class="feather-download me-2"></i>Télécharger
                                                            </a>
                                                        @endif
                                                        @if ($presence->statut_justification == 'en_attente')
                                                            <div class="dropdown-divider"></div>
                                                            <a class="dropdown-item text-success" href="#"
                                                                onclick="validerJustificatif({{ $presence->id }})">
                                                                <i class="feather-check-circle me-2"></i>Valider
                                                            </a>
                                                            <a class="dropdown-item text-danger" href="#"
                                                                onclick="refuserJustificatif({{ $presence->id }})">
                                                                <i class="feather-x-circle me-2"></i>Refuser
                                                            </a>
                                                        @endif
                                                        <div class="dropdown-divider"></div>
                                                        <a class="dropdown-item text-danger" href="#"
                                                            onclick="deletePresence({{ $presence->id }})">
                                                            <i class="feather-trash-2 me-2"></i>Supprimer
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="10" class="text-center py-5">
                                                <div class="text-muted">
                                                    <i class="feather-inbox fs-40 mb-3 d-block"></i>
                                                    <p class="mb-2 fw-semibold">Aucune présence trouvée</p>
                                                    <p class="fs-13">Aucune donnée ne correspond à vos critères de
                                                        recherche.</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                    @if ($presences->hasPages())
                        <div class="card-footer">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="text-muted">
                                    Affichage de {{ $presences->firstItem() }} à {{ $presences->lastItem() }} sur
                                    {{ $presences->total() }} présences
                                </div>
                                <div>
                                    {{ $presences->appends(request()->query())->links('pagination::bootstrap-5') }}
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Filtres simplifiés (sans date) -->
                <div class="filter-section mb-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Période</label>
                            <select id="periodeFilter" class="form-select">
                                <option value="">Toutes les périodes</option>
                                <option value="matin">Matin</option>
                                <option value="apres-midi">Après-midi</option>
                                <option value="journee">Journée complète</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Statut</label>
                            <select id="statutFilter" class="form-select">
                                <option value="">Tous les statuts</option>
                                <option value="present">Présent</option>
                                <option value="absent">Absent non justifié</option>
                                <option value="retard">Retard</option>
                                <option value="justifie">Absent justifié</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Classe</label>
                            <select id="classeFilter" class="form-select">
                                <option value="">Toutes les classes</option>
                                @php
                                    $classesList = isset($classes) && is_iterable($classes) ? $classes : collect([]);
                                @endphp
                                @forelse($classesList as $classe)
                                    <option value="{{ $classe->id }}">{{ $classe->nom_complet ?? $classe->nom }}
                                    </option>
                                @empty
                                    <option value="" disabled>Aucune classe disponible</option>
                                @endforelse
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Recherche</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0">
                                    <i class="feather-search text-muted"></i>
                                </span>
                                <input type="text" id="searchInput" class="form-control border-start-0 ps-0"
                                    placeholder="Élève, matricule...">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">&nbsp;</label>
                            <div>
                                <button id="applyFilters" class="btn btn-primary w-100">
                                    <i class="feather-filter me-2"></i>Appliquer
                                </button>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label fw-semibold">&nbsp;</label>
                            <div>
                                <button id="resetFilters" class="btn btn-outline-secondary w-100">
                                    <i class="feather-refresh-ccw me-2"></i>Réinitialiser
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Filtres actifs -->
                    @if (request()->hasAny(['periode_journee', 'statut', 'classe_id', 'search']))
                        <div class="mt-3 pt-3 border-top">
                            <div class="d-flex align-items-center flex-wrap gap-2">
                                <span class="fw-semibold me-2">Filtres actifs:</span>
                                @if (request('periode_journee'))
                                    <span class="badge bg-soft-primary text-primary p-2">
                                        <i class="feather-calendar me-1"></i> Période: {{ request('periode_journee') }}
                                        <a href="{{ route('admin.presences.index', request()->except(['periode_journee', 'page'])) }}"
                                            class="ms-2 text-primary"><i class="feather-x"></i></a>
                                    </span>
                                @endif
                                @if (request('statut'))
                                    <span class="badge bg-soft-info text-info p-2">
                                        <i class="feather-tag me-1"></i> Statut: {{ request('statut') }}
                                        <a href="{{ route('admin.presences.index', request()->except(['statut', 'page'])) }}"
                                            class="ms-2 text-info"><i class="feather-x"></i></a>
                                    </span>
                                @endif
                                @if (request('classe_id') && isset($classes))
                                    @php $selectedClasse = $classes->firstWhere('id', request('classe_id')); @endphp
                                    <span class="badge bg-soft-success text-success p-2">
                                        <i class="feather-users me-1"></i> Classe:
                                        {{ $selectedClasse->nom_complet ?? request('classe_id') }}
                                        <a href="{{ route('admin.presences.index', request()->except(['classe_id', 'page'])) }}"
                                            class="ms-2 text-success"><i class="feather-x"></i></a>
                                    </span>
                                @endif
                                @if (request('search'))
                                    <span class="badge bg-soft-secondary text-secondary p-2">
                                        <i class="feather-search me-1"></i> "{{ request('search') }}"
                                        <a href="{{ route('admin.presences.index', request()->except(['search', 'page'])) }}"
                                            class="ms-2 text-secondary"><i class="feather-x"></i></a>
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Graphique Évolution -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">
                            <i class="feather-trending-up me-2"></i> Évolution des absences (12 derniers mois)
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="evolutionChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            @include('Home/container/Footer-page')
        </div>
    </main>

    <!-- ============================================
             MODAL D'APPEL
        ============================================ -->
    <div class="modal fade appel-modal" id="appelModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl" style="max-width: 1400px;">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-0">
                            <i class="feather-check-square me-2"></i> Faire l'appel - Administration
                        </h5>
                        <small class="text-white-50">Enregistrement des présences / absences</small>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <!-- Onglets horizontaux -->
                    <ul class="nav nav-tabs nav-tabs-custom" id="appelTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab"
                                data-bs-target="#info-pane" type="button" role="tab">
                                <i class="feather-info"></i> Informations
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="actions-tab" data-bs-toggle="tab"
                                data-bs-target="#actions-pane" type="button" role="tab">
                                <i class="feather-zap"></i> Actions rapides
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="eleves-tab" data-bs-toggle="tab" data-bs-target="#eleves-pane"
                                type="button" role="tab">
                                <i class="feather-users"></i> Liste des élèves
                            </button>
                        </li>
                    </ul>

                    <!-- Contenu des onglets -->
                    <div class="tab-content">
                        <!-- Onglet 1: Informations -->
                        <div class="tab-pane fade show active" id="info-pane" role="tabpanel">
                            <div class="form-section">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label class="form-label">Classe <span class="text-danger">*</span></label>
                                        <select id="appelClasse" class="form-select">
                                            <option value="">Sélectionner une classe</option>
                                            @foreach ($classes as $classe)
                                                <option value="{{ $classe->id }}">
                                                    {{ $classe->nom_complet ?? $classe->nom }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Période <span class="text-danger">*</span></label>
                                        <select id="appelPeriode" class="form-select">
                                            <option value="matin">Matin</option>
                                            <option value="apres-midi">Après-midi</option>
                                            <option value="journee">Journée complète</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Date</label>
                                        <input type="date" id="appelDate" class="form-control"
                                            value="{{ now()->format('Y-m-d') }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Enseignant absent (optionnel)</label>
                                        <select id="appelEnseignant" class="form-select">
                                            <option value="">Aucun</option>
                                            @foreach ($enseignants ?? [] as $enseignant)
                                                <option value="{{ $enseignant->id }}">{{ $enseignant->nom_complet }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Appel fait par</label>
                                        <input type="text" class="form-control"
                                            value="{{ Auth::user()->personne->nom_complet ?? Auth::user()->username }}"
                                            readonly disabled>
                                    </div>
                                </div>
                                <div class="alert alert-info mt-3 mb-0" id="appelInfoMessage">
                                    <i class="feather-info me-2"></i> Sélectionnez une classe pour commencer l'appel
                                </div>
                            </div>
                        </div>

                        <!-- Onglet 2: Actions rapides -->
                        <div class="tab-pane fade" id="actions-pane" role="tabpanel">
                            <div class="form-section">
                                <!-- Actions rapides avec colonnes alignées -->
                                <div class="row g-3">
                                    <div class="col-3">
                                        <button type="button"
                                            class="action-btn action-btn-present w-100 bg-success text-white"
                                            id="tousPresentsBtn">
                                            <i class="feather-check-circle me-2"></i> TOUS PRÉSENTS
                                        </button>
                                        <div class="stat-card text-center mt-3 p-3 bg-light rounded">
                                            <div class="stat-number text-success fs-2 fw-bold" id="recapPresents">0</div>
                                            <div class="stat-label text-muted small">Présents</div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <button type="button"
                                            class="action-btn action-btn-absent w-100 bg-danger text-white"
                                            id="tousAbsentsBtn">
                                            <i class="feather-x-circle me-2"></i> TOUS ABSENTS
                                        </button>
                                        <div class="stat-card text-center mt-3 p-3 bg-light rounded">
                                            <div class="stat-number text-danger fs-2 fw-bold" id="recapAbsents">0</div>
                                            <div class="stat-label text-muted small">Absents</div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <button type="button" class="action-btn action-btn-retard w-100 bg-warning text-white"
                                            id="tousRetardsBtn">
                                            <i class="feather-clock me-2"></i> TOUS RETARDS
                                        </button>
                                        <div class="stat-card text-center mt-3 p-3 bg-light rounded">
                                            <div class="stat-number text-warning fs-2 fw-bold" id="recapRetards">0</div>
                                            <div class="stat-label text-muted small">Retards</div>
                                        </div>
                                    </div>
                                    <div class="col-3">
                                        <button type="button" class="action-btn action-btn-justifie w-100 bg-info text-white"
                                            id="tousJustifiesBtn">
                                            <i class="feather-file-text me-2"></i> TOUS JUSTIFIÉS
                                        </button>
                                        <div class="stat-card text-center mt-3 p-3 bg-light rounded">
                                            <div class="stat-number text-info fs-2 fw-bold" id="recapJustifies">0</div>
                                            <div class="stat-label text-muted small">Justifiés</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Onglet 3: Liste des élèves -->
                        <div class="tab-pane fade" id="eleves-pane" role="tabpanel">
                            <div class="students-table">
                                <div id="elevesLoading" class="text-center py-5" style="display: none;">
                                    <div class="spinner-border text-primary"></div>
                                    <p class="mt-2">Chargement des élèves...</p>
                                </div>
                                <div id="elevesEmpty" class="text-center py-5" style="display: none;">
                                    <i class="feather-users fs-40 text-muted mb-3 d-block"></i>
                                    <p class="text-muted">Sélectionnez une classe pour voir les élèves</p>
                                </div>
                                <div id="elevesTableContainer" style="display: none;">
                                    <div class="table-responsive">
                                        <table class="table">
                                            <thead>
                                                <tr>
                                                    <th>N°</th>
                                                    <th>Élève</th>
                                                    <th>Matricule</th>
                                                    <th>✅ Présent</th>
                                                    <th>❌ Absent</th>
                                                    <th>⏰ Retard</th>
                                                    <th>📝 Justifié</th>
                                                    <th>Motif</th>
                                                    <th>Heure</th>
                                                    <th>Détails</th>
                                                </tr>
                                            </thead>
                                            <tbody id="elevesTableBody">
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="feather-x me-2"></i>Annuler
                    </button>
                    <button type="button" class="btn btn-primary" id="validerAppelBtn">
                        <i class="feather-check-circle me-2"></i>Valider l'appel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals existants -->
    <div class="modal fade" id="validerModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Valider le justificatif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir valider ce justificatif ?</p>
                    <p class="text-muted small">L'absence sera marquée comme justifiée.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-success" id="confirmValiderBtn">Valider</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="refuserModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Refuser le justificatif</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Motif du refus <span class="text-danger">*</span></label>
                        <textarea id="motifRefus" class="form-control" rows="3" placeholder="Expliquez le motif du refus..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="button" class="btn btn-danger" id="confirmRefuserBtn">Refuser</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions de masse -->
    <div id="massActionsFab" class="position-fixed bottom-0 end-0 p-4" style="z-index: 1050; display: none;">
        <div class="card shadow-lg border-0" style="border-radius: 16px; background: white; min-width: 280px;">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="fw-bold" id="selectedCountBadge">0 sélectionnée(s)</span>
                    <button type="button" class="btn-close" id="closeMassActionsFab"></button>
                </div>
                <div class="d-flex gap-2">
                    <button type="button" id="massValiderBtn" class="btn btn-success flex-fill">
                        <i class="feather-check-circle me-2"></i>Valider
                    </button>
                    <button type="button" id="massSupprimerBtn" class="btn btn-danger flex-fill">
                        <i class="feather-trash-2 me-2"></i>Supprimer
                    </button>
                    <button type="button" id="clearSelectionBtn" class="btn btn-outline-secondary">
                        <i class="feather-x"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        let currentId = null;
        let chart = null;
        let currentEleves = [];
        let selectedClasseId = null;

        $(document).ready(function() {
            // Tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Expand card
            $('[data-bs-toggle="expand"]').on('click', function() {
                $(this).closest('.card').toggleClass('expanded');
            });

            // Graphique
            function initChart() {
                const evolutionData = @json($evolutionMensuelle ?? []);

                if (evolutionData.length === 0) {
                    const container = document.querySelector('.chart-container');
                    if (container) {
                        container.innerHTML = `
                            <div class="text-center py-5">
                                <i class="feather-bar-chart-2 fs-40 text-muted mb-3 d-block"></i>
                                <p class="text-muted mb-0">Aucune donnée disponible</p>
                            </div>
                        `;
                    }
                    return;
                }

                const ctx = document.getElementById('evolutionChart').getContext('2d');
                if (chart) chart.destroy();

                chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: evolutionData.map(item => item.mois),
                        datasets: [{
                            label: 'Absences',
                            data: evolutionData.map(item => item.absences),
                            borderColor: '#dc3545',
                            backgroundColor: 'rgba(220, 53, 69, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#dc3545',
                            pointBorderColor: '#fff',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }, {
                            label: 'Retards',
                            data: evolutionData.map(item => item.retards),
                            borderColor: '#ffc107',
                            backgroundColor: 'rgba(255, 193, 7, 0.1)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.4,
                            pointBackgroundColor: '#ffc107',
                            pointBorderColor: '#fff',
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 10,
                                    font: {
                                        size: 12
                                    }
                                }
                            },
                            tooltip: {
                                mode: 'index',
                                intersect: false,
                                callbacks: {
                                    label: function(context) {
                                        return `${context.dataset.label}: ${context.raw}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: {
                                    color: '#e9ecef'
                                },
                                title: {
                                    display: true,
                                    text: 'Nombre',
                                    font: {
                                        weight: '500'
                                    }
                                },
                                ticks: {
                                    stepSize: 1
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                title: {
                                    display: true,
                                    text: 'Mois',
                                    font: {
                                        weight: '500'
                                    }
                                }
                            }
                        },
                        interaction: {
                            mode: 'nearest',
                            axis: 'x',
                            intersect: false
                        }
                    }
                });
            }

            initChart();

            // Redimensionnement responsive
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (chart) chart.resize();
                }, 250);
            });

            // Filtres
            $('#applyFilters').on('click', applyFilters);
            $('#resetFilters').on('click', resetFilters);

            // Sélection multiple
            $('#checkboxAll').on('change', function() {
                $('.checkbox-item').prop('checked', $(this).is(':checked'));
                updateMassActions();
            });
            $(document).on('change', '.checkbox-item', updateMassActions);
            $('#selectAllBtn').on('click', function(e) {
                e.preventDefault();
                $('#checkboxAll').prop('checked', true).trigger('change');
            });
            $('#closeMassActionsFab, #clearSelectionBtn').on('click', function() {
                $('#checkboxAll').prop('checked', false).trigger('change');
                $('#massActionsFab').hide();
            });
            $('#massValiderBtn').on('click', function() {
                const ids = getSelectedIds();
                if (ids.length) validerSelection(ids);
            });
            $('#massSupprimerBtn').on('click', function() {
                const ids = getSelectedIds();
                if (ids.length) supprimerSelection(ids);
            });

            // Modals existants
            $('#confirmValiderBtn').on('click', function() {
                if (!currentId) return;
                $.ajax({
                    url: '{{ route('admin.presences.valider', ':id') }}'.replace(':id', currentId),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) Swal.fire('Succès', response.message, 'success')
                            .then(() => location.reload());
                        else Swal.fire('Erreur', response.message, 'error');
                    }
                });
                $('#validerModal').modal('hide');
            });

            $('#confirmRefuserBtn').on('click', function() {
                const motif = $('#motifRefus').val();
                if (!motif) return Swal.fire('Attention', 'Veuillez saisir un motif de refus', 'warning');
                $.ajax({
                    url: '{{ route('admin.presences.refuser', ':id') }}'.replace(':id', currentId),
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        motif_refus: motif
                    },
                    success: function(response) {
                        if (response.success) Swal.fire('Succès', response.message, 'success')
                            .then(() => location.reload());
                        else Swal.fire('Erreur', response.message, 'error');
                    }
                });
                $('#refuserModal').modal('hide');
            });

            // ============================================
            // MODAL D'APPEL
            // ============================================

            // Ouvrir le modal
            $('#btnOuvrirAppel').on('click', function() {
                $('#appelModal').modal('show');
            });

            // Charger les élèves quand la classe change
            $('#appelClasse').on('change', function() {
                const classeId = $(this).val();
                selectedClasseId = classeId;
                if (classeId) {
                    chargerEleves(classeId);
                } else {
                    $('#elevesTableContainer').hide();
                    $('#elevesEmpty').show();
                    $('#elevesLoading').hide();
                }
            });

            function chargerEleves(classeId) {
                $('#elevesLoading').show();
                $('#elevesTableContainer').hide();
                $('#elevesEmpty').hide();

                // Utiliser l'URL directe au lieu de la route nommée pour éviter les problèmes
                const url = '/admin/presences/eleves/' + classeId;

                $.ajax({
                    url: url,
                    method: 'GET',
                    data: {
                        date: $('#appelDate').val(),
                        periode: $('#appelPeriode').val()
                    },
                    success: function(response) {
                        if (response.success) {
                            currentEleves = response.eleves;
                            afficherTableauEleves(response.eleves);
                            $('#elevesLoading').hide();
                            $('#elevesTableContainer').show();
                            $('#appelInfoMessage').html('<i class="feather-check-circle me-2"></i> ' +
                                response.total + ' élèves chargés');
                            $('#appelInfoMessage').removeClass('alert-info').addClass('alert-success');
                        } else {
                            $('#elevesLoading').hide();
                            $('#elevesEmpty').show();
                            $('#appelInfoMessage').html('<i class="feather-alert-triangle me-2"></i> ' +
                                (response.message || 'Erreur de chargement'));
                        }
                    },
                    error: function(xhr) {
                        console.error('Erreur AJAX:', xhr);
                        $('#elevesLoading').hide();
                        $('#elevesEmpty').show();
                        $('#appelInfoMessage').html(
                            '<i class="feather-alert-triangle me-2"></i> Erreur ' + (xhr.status ||
                                '') + ' - Classe sans élève ou non trouvée');
                    }
                });
            }

            function afficherTableauEleves(eleves) {
                let html = '';
                eleves.forEach(function(eleve, index) {
                    const statutChecked = {
                        present: eleve.statut === 'present' ? 'checked' : '',
                        absent: eleve.statut === 'absent' ? 'checked' : '',
                        retard: eleve.statut === 'retard' ? 'checked' : '',
                        justifie: eleve.statut === 'justifie' ? 'checked' : ''
                    };

                    html += `
                        <tr data-eleve-id="${eleve.id}" data-statut="${eleve.statut}">
                            <td class="text-center">${index + 1}</td>
                            <td class="student-name">
                                ${eleve.nom_complet}
                                <div class="student-matricule">${eleve.matricule}</div>
                            </td>
                            <td class="text-center">${eleve.matricule}</td>
                            <td class="text-center">
                                <label class="status-radio present">
                                    <input type="radio" name="statut_${eleve.id}" value="present" ${statutChecked.present} data-eleve="${eleve.id}">
                                    <span class="radio-label"><i class="feather-check"></i></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <label class="status-radio absent">
                                    <input type="radio" name="statut_${eleve.id}" value="absent" ${statutChecked.absent} data-eleve="${eleve.id}">
                                    <span class="radio-label"><i class="feather-x"></i></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <label class="status-radio retard">
                                    <input type="radio" name="statut_${eleve.id}" value="retard" ${statutChecked.retard} data-eleve="${eleve.id}">
                                    <span class="radio-label"><i class="feather-clock"></i></span>
                                </label>
                            </td>
                            <td class="text-center">
                                <label class="status-radio justifie">
                                    <input type="radio" name="statut_${eleve.id}" value="justifie" ${statutChecked.justifie} data-eleve="${eleve.id}">
                                    <span class="radio-label"><i class="feather-file-text"></i></span>
                                </label>
                            </td>
                            <td>
                                <select class="form-select form-select-sm motif-select" data-eleve="${eleve.id}" style="min-width: 120px; display: ${eleve.statut !== 'present' ? 'block' : 'none'}">
                                    <option value="">Sélectionner...</option>
                                    <option value="maladie" ${eleve.type_motif === 'maladie' ? 'selected' : ''}>🏥 Maladie</option>
                                    <option value="deuil" ${eleve.type_motif === 'deuil' ? 'selected' : ''}>💔 Deuil</option>
                                    <option value="force_majeure" ${eleve.type_motif === 'force_majeure' ? 'selected' : ''}>⚠️ Force majeure</option>
                                    <option value="pluie" ${eleve.type_motif === 'pluie' ? 'selected' : ''}>☔ Pluie</option>
                                    <option value="autre" ${eleve.type_motif === 'autre' ? 'selected' : ''}>📝 Autre</option>
                                </select>
                            </td>
                            <td>
                                <input type="time" class="form-control form-control-sm heure-input" data-eleve="${eleve.id}" value="${eleve.heure_arrivee || ''}" style="width: 100px; display: ${eleve.statut === 'retard' ? 'block' : 'none'}">
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm details-input" data-eleve="${eleve.id}" placeholder="Détails..." value="${eleve.motif || ''}" style="min-width: 150px; display: ${eleve.statut !== 'present' ? 'block' : 'none'}">
                            </td>
                        </tr>
                    `;
                });
                $('#elevesTableBody').html(html);

                // Ajouter les événements
                $('input[type="radio"]').on('change', function() {
                    const eleveId = $(this).data('eleve');
                    const statut = $(this).val();
                    const row = $(`tr[data-eleve-id="${eleveId}"]`);
                    const motifSelect = row.find('.motif-select');
                    const heureInput = row.find('.heure-input');
                    const detailsInput = row.find('.details-input');

                    row.data('statut', statut);

                    if (statut === 'present') {
                        motifSelect.hide();
                        heureInput.hide();
                        detailsInput.hide();
                    } else if (statut === 'retard') {
                        motifSelect.show();
                        heureInput.show();
                        detailsInput.show();
                    } else {
                        motifSelect.show();
                        heureInput.hide();
                        detailsInput.show();
                    }

                    updateRecapStats();
                });

                updateRecapStats();
            }

            function updateRecapStats() {
                let presents = 0,
                    absents = 0,
                    retards = 0,
                    justifies = 0;
                $('tr[data-eleve-id]').each(function() {
                    const statut = $(this).data('statut');
                    if (statut === 'present') presents++;
                    else if (statut === 'absent') absents++;
                    else if (statut === 'retard') retards++;
                    else if (statut === 'justifie') justifies++;
                });

                $('#recapPresents').text(presents);
                $('#recapAbsents').text(absents);
                $('#recapRetards').text(retards);
                $('#recapJustifies').text(justifies);
            }

            // Actions rapides
            $('#tousPresentsBtn').on('click', function() {
                $('input[type="radio"][value="present"]').prop('checked', true).trigger('change');
            });
            $('#tousAbsentsBtn').on('click', function() {
                $('input[type="radio"][value="absent"]').prop('checked', true).trigger('change');
            });
            $('#tousRetardsBtn').on('click', function() {
                $('input[type="radio"][value="retard"]').prop('checked', true).trigger('change');
            });
            $('#tousJustifiesBtn').on('click', function() {
                $('input[type="radio"][value="justifie"]').prop('checked', true).trigger('change');
            });

            // Valider l'appel
            $('#validerAppelBtn').on('click', function() {
                const classeId = $('#appelClasse').val();
                const date = $('#appelDate').val();
                const periode = $('#appelPeriode').val();

                if (!classeId) {
                    Swal.fire('Attention', 'Veuillez sélectionner une classe', 'warning');
                    return;
                }

                const presences = [];
                $('tr[data-eleve-id]').each(function() {
                    const eleveId = $(this).data('eleve-id');
                    const statut = $(this).data('statut');
                    const motif = $(this).find('.motif-select').val();
                    const heureArrivee = $(this).find('.heure-input').val();
                    const details = $(this).find('.details-input').val();

                    presences.push({
                        eleve_id: eleveId,
                        statut: statut,
                        motif: details || motif,
                        type_motif: motif,
                        heure_arrivee: heureArrivee
                    });
                });

                Swal.fire({
                    title: 'Confirmation',
                    text: 'Valider l\'appel pour ' + presences.length + ' élèves ?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Oui, valider',
                    cancelButtonText: 'Annuler'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: '{{ route('admin.presences.enregistrer') }}',
                            method: 'POST',
                            data: {
                                _token: '{{ csrf_token() }}',
                                classe_id: classeId,
                                date: date,
                                periode: periode,
                                presences: presences
                            },
                            success: function(response) {
                                if (response.success) {
                                    Swal.fire('Succès', response.message, 'success')
                                        .then(() => {
                                            $('#appelModal').modal('hide');
                                            location.reload();
                                        });
                                } else {
                                    Swal.fire('Erreur', response.message, 'error');
                                }
                            },
                            error: function(xhr) {
                                console.error('Erreur:', xhr);
                                Swal.fire('Erreur', xhr.responseJSON?.message ||
                                    'Une erreur est survenue', 'error');
                            }
                        });
                    }
                });
            });
        });

        function applyFilters() {
            let params = new URLSearchParams();
            if ($('#periodeFilter').val()) params.append('periode_journee', $('#periodeFilter').val());
            if ($('#statutFilter').val()) params.append('statut', $('#statutFilter').val());
            if ($('#classeFilter').val()) params.append('classe_id', $('#classeFilter').val());
            if ($('#searchInput').val()) params.append('search', $('#searchInput').val());
            window.location.href = '{{ route('admin.presences.index') }}?' + params.toString();
        }

        function resetFilters() {
            $('#periodeFilter, #statutFilter, #classeFilter, #searchInput').val('');
            applyFilters();
        }

        function getSelectedIds() {
            let ids = [];
            $('.checkbox-item:checked').each(function() {
                ids.push($(this).val());
            });
            return ids;
        }

        function updateMassActions() {
            let count = $('.checkbox-item:checked').length;
            if (count > 0) {
                $('#selectedCountBadge').text(count + ' sélectionnée(s)');
                $('#massActionsFab').show();
            } else {
                $('#massActionsFab').hide();
            }
        }

        function validerJustificatif(id) {
            currentId = id;
            $('#validerModal').modal('show');
        }

        function refuserJustificatif(id) {
            currentId = id;
            $('#refuserModal').modal('show');
        }

        function deletePresence(id) {
            Swal.fire({
                title: 'Confirmation',
                text: 'Êtes-vous sûr de vouloir supprimer cette présence ?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, supprimer',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('admin.presences.delete', ':id') }}'.replace(':id', id),
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: () => Swal.fire('Succès', 'Présence supprimée', 'success').then(() =>
                            location.reload())
                    });
                }
            });
        }

        function validerSelection(ids) {
            Swal.fire({
                title: 'Confirmation',
                text: `Valider les justificatifs pour ${ids.length} présence(s) ?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, valider'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('admin.presences.valider.multiple') }}',
                        method: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids.join(',')
                        },
                        success: (response) => Swal.fire('Succès', response.message, 'success').then(() =>
                            location.reload())
                    });
                }
            });
        }

        function supprimerSelection(ids) {
            Swal.fire({
                title: 'Confirmation',
                text: `Supprimer ${ids.length} présence(s) ?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Oui, supprimer',
                confirmButtonColor: '#dc3545'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '{{ route('admin.presences.delete.multiple') }}',
                        method: 'DELETE',
                        data: {
                            _token: '{{ csrf_token() }}',
                            ids: ids.join(',')
                        },
                        success: (response) => Swal.fire('Succès', response.message, 'success').then(() =>
                            location.reload())
                    });
                }
            });
        }
    </script>
@endpush
