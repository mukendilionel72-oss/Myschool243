@extends('base')

@section('title')
    @if(isset($mode) && $mode == 'modification')
        Classes modifiées avec succès - SchoolApp RDC
    @else
        Classes créées avec succès - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ===== STYLES ORIGINAUX ADAPTÉS POUR LES CLASSES ===== */
        .success-icon {
            width: 80px;
            height: 80px;
            background-color: #10b981;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .success-icon i {
            font-size: 2.5rem;
            color: white;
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

        .bg-soft-secondary {
            background-color: rgba(107, 114, 128, 0.1);
        }

        .text-secondary {
            color: #6b7280 !important;
        }

        .bg-soft-danger {
            background-color: rgba(239, 68, 68, 0.1);
        }

        .text-danger {
            color: #ef4444 !important;
        }

        /* ===== STYLES DU TABLEAU ===== */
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

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .stat-card .stat-number {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .stat-card .stat-label {
            font-size: 0.875rem;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .code-badge {
            font-family: monospace;
            font-size: 0.7rem;
            padding: 0.2rem 0.4rem;
            background-color: #f1f5f9;
            border-radius: 4px;
            border-left: 3px solid #3454d1;
        }

        .etablissement-badge {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        @media print {
            .no-print {
                display: none !important;
            }
            
            .card {
                box-shadow: none !important;
                border: 1px solid #dee2e6 !important;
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
                        <h5 class="m-b-10 pb-2">
                            @if(isset($mode) && $mode == 'modification')
                                Classes modifiées - Succès
                            @else
                                Classes créées - Succès
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if(isset($mode) && $mode == 'modification')
                                Récapitulatif des classes modifiées
                            @else
                                Récapitulatif des classes créées
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.classes.index') }}">Classes</a></li>
                        @if(isset($mode) && $mode == 'modification')
                            <li class="breadcrumb-item active">Modification réussie</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ route('admin.classes.create.multiple') }}">Création multiple</a></li>
                            <li class="breadcrumb-item active">Succès</li>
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
                                    @if(isset($mode) && $mode == 'modification')
                                        <i class="feather-edit me-2"></i>Classes modifiées avec succès
                                    @else
                                        <i class="feather-layers me-2"></i>Classes créées avec succès
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour aux classes">
                                            <a href="{{ route('admin.classes.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Nouvelle création multiple">
                                            <a href="{{ route('admin.classes.create.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-plus-circle"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="dropdown">
                                        <a href="javascript:void(0);" class="avatar-text avatar-sm"
                                            data-bs-toggle="dropdown" data-bs-offset="25, 25">
                                            <div data-bs-toggle="tooltip" title="Options">
                                                <i class="feather-more-vertical"></i>
                                            </div>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-end">
                                            <a href="{{ route('admin.classes.create.multiple') }}" class="dropdown-item">
                                                <i class="feather-plus-circle me-2"></i>Nouvelle création multiple
                                            </a>
                                            <a href="{{ route('admin.classes.create') }}" class="dropdown-item">
                                                <i class="feather-plus me-2"></i>Nouvelle classe simple
                                            </a>
                                            <a href="{{ route('admin.classes.index') }}" class="dropdown-item">
                                                <i class="feather-list me-2"></i>Liste des classes
                                            </a>
                                            <div class="dropdown-divider"></div>
                                            <button class="dropdown-item no-print" onclick="window.print()">
                                                <i class="feather-printer me-2"></i>Imprimer
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body p-4">
                                <!-- Icône de succès -->
                                <div class="text-center mb-5">
                                    <div class="success-icon mb-3">
                                        <i class="feather-check"></i>
                                    </div>
                                    <h3 class="mb-2">
                                        @if(isset($mode) && $mode == 'modification')
                                            Classes modifiées avec succès !
                                        @else
                                            Classes créées avec succès !
                                        @endif
                                    </h3>
                                    <p class="text-muted mb-4">
                                        @if(isset($mode) && $mode == 'modification')
                                            {{ count($classes) }} classe(s) ont été modifiée(s).
                                        @else
                                            {{ count($classes) }} classe(s) ont été créée(s).
                                        @endif
                                        @if(isset($etablissement) && $etablissement)
                                            <br>Établissement : <strong>{{ $etablissement->nom ?? 'Non spécifié' }}</strong>
                                        @endif
                                        @if(isset($anneeScolaire) && $anneeScolaire)
                                            <br>Année scolaire : <strong>{{ $anneeScolaire->annee_scolaire ?? $anneeScolaire->annee ?? 'Non spécifiée' }}</strong>
                                        @endif
                                    </p>

                                    <div class="d-flex justify-content-center gap-3 no-print">
                                        <a href="{{ route('admin.classes.create.multiple') }}" class="btn btn-primary">
                                            <i class="feather-plus-circle me-2"></i>Nouvelle création multiple
                                        </a>
                                        <a href="{{ route('admin.classes.index') }}" class="btn btn-outline-primary">
                                            <i class="feather-list me-2"></i>Voir toutes les classes
                                        </a>
                                    </div>
                                </div>

                                <!-- Statistiques -->
                                <div class="row mb-5">
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-primary">{{ count($classes) }}</div>
                                            <div class="stat-label">
                                                @if(isset($mode) && $mode == 'modification')
                                                    Classes modifiées
                                                @else
                                                    Classes créées
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-success">
                                                {{ $classes->where('active', true)->count() }}
                                            </div>
                                            <div class="stat-label">Classes actives</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-info">
                                                {{ $classes->sum('effectif_max') ?? 0 }}
                                            </div>
                                            <div class="stat-label">Capacité totale</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-warning">{{ substr($batchId, -6) }}</div>
                                            <div class="stat-label">Numéro de lot</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations générales -->
                                <div class="info-card mb-4">
                                    <h6><i class="feather-info me-2"></i>Informations générales</h6>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <small class="text-muted d-block">Établissement</small>
                                                <strong>{{ $etablissement->nom ?? 'Non spécifié' }}</strong>
                                                @if(isset($etablissement) && $etablissement->sigle)
                                                    <br><span class="badge bg-soft-secondary text-secondary">({{ $etablissement->sigle }})</span>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <small class="text-muted d-block">Année scolaire</small>
                                                <strong>{{ $anneeScolaire->annee_scolaire ?? $anneeScolaire->annee ?? 'Non spécifiée' }}</strong>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="mb-3">
                                                <small class="text-muted d-block">Date d'opération</small>
                                                <strong>{{ now()->format('d/m/Y H:i') }}</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Liste des classes -->
                                <div class="info-card mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0"><i class="feather-layers me-2"></i>
                                            @if(isset($mode) && $mode == 'modification')
                                                Classes modifiées
                                            @else
                                                Classes créées
                                            @endif
                                        </h6>
                                        <span class="badge bg-soft-primary text-primary">
                                            {{ count($classes) }} classe(s)
                                        </span>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width: 40px;">#</th>
                                                    <th>Code</th>
                                                    <th>Nom</th>
                                                    <th>Niveau</th>
                                                    <th>Section</th>
                                                    <th>Lettre</th>
                                                    <th class="text-center">Effectif max</th>
                                                    <th>Salle</th>
                                                    <th class="text-center">Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($classes as $index => $classe)
                                                    @php
                                                        // Déterminer la couleur du badge de statut
                                                        $statutClass = $classe->active ? 'success' : 'danger';
                                                        $statutLabel = $classe->active ? 'Active' : 'Inactive';
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center" style="width: 40px;">{{ $index + 1 }}</td>
                                                        <td>
                                                            <span class="code-badge">
                                                                {{ $classe->code_classe ?? 'N/A' }}
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <strong>{{ $classe->nom ?? 'Non spécifié' }}</strong>
                                                        </td>
                                                        <td>
                                                            @if($classe->niveau)
                                                                <span class="badge bg-soft-primary text-primary">
                                                                    {{ $classe->niveau->nom }}
                                                                </span>
                                                                @if($classe->niveau->code)
                                                                    <br><small class="text-muted">({{ $classe->niveau->code }})</small>
                                                                @endif
                                                            @else
                                                                <span class="badge bg-soft-secondary text-secondary">Non spécifié</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($classe->section)
                                                                {{ $classe->section->nom_section ?? '' }}
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($classe->section_lettre)
                                                                <span class="badge bg-soft-info text-info" style="font-size: 0.8rem; font-weight: bold;">
                                                                    {{ $classe->section_lettre }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            @if($classe->effectif_max)
                                                                <span class="fw-bold">{{ $classe->effectif_max }}</span>
                                                                <br><small class="text-muted">élèves</small>
                                                            @else
                                                                <span class="text-muted">Illimité</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if($classe->salle)
                                                                <span class="badge bg-soft-warning text-warning">
                                                                    <i class="feather-map-pin me-1"></i> {{ $classe->salle }}
                                                                </span>
                                                            @else
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-center">
                                                            <span class="badge bg-soft-{{ $statutClass }} text-{{ $statutClass }}" style="min-width: 70px;">
                                                                <i class="feather-{{ $classe->active ? 'check-circle' : 'x-circle' }} me-1"></i>
                                                                {{ $statutLabel }}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Actions -->
                                <div class="d-flex justify-content-between align-items-center mt-4 no-print">
                                    <div>
                                        <button type="button" class="btn btn-outline-secondary" onclick="window.history.back()">
                                            <i class="feather-arrow-left me-2"></i> Retour
                                        </button>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-outline-primary" onclick="window.print()">
                                            <i class="feather-printer me-2"></i> Imprimer
                                        </button>
                                    </div>
                                </div>

                                <!-- Information de lot -->
                                <div class="alert alert-light border mt-4">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">Numéro de lot :</small>
                                            <br>
                                            <strong class="code-badge" style="font-size: 0.8rem;">{{ $batchId }}</strong>
                                        </div>
                                        <div class="col-md-6 text-end">
                                            <small class="text-muted">Date et heure :</small>
                                            <br>
                                            <strong>{{ now()->format('d/m/Y H:i:s') }}</strong>
                                        </div>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialiser les tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });

            // Message de bienvenue adapté au mode
            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Succès !',
                    html: `
                    <div class="text-center">
                        <i class="feather-check-circle fa-3x text-success mb-3"></i>
                        <h5 class="mb-3">{{ session('success') }}</h5>
                        <div class="alert alert-info mt-2">
                            <small>
                                <i class="feather-info me-1"></i>
                                {{ count($classes) }} classe(s) ont été {{ isset($mode) && $mode == 'modification' ? 'modifiée(s)' : 'créée(s)' }} avec succès.
                            </small>
                        </div>
                    </div>
                `,
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif

            // Ajuster automatiquement la hauteur du tableau si nécessaire
            const tableRows = document.querySelectorAll('tbody tr');
            if (tableRows.length > 10) {
                const tableContainer = document.querySelector('.table-responsive');
                tableContainer.style.maxHeight = '400px';
                tableContainer.style.overflowY = 'auto';
            }
        });
    </script>
@endpush