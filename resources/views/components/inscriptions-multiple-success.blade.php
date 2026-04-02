@extends('base')

@section('title')
    @if(isset($mode) && $mode == 'modification')
        Inscriptions modifiées avec succès - SchoolApp RDC
    @else
        Inscriptions multiples réussies - SchoolApp RDC
    @endif
@endsection

@section('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* ===== STYLES ORIGINAUX CONSERVÉS ===== */
        .image-thumbnail {
            width: 35px !important;
            height: 35px !important;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #dee2e6;
        }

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

        /* ===== COLONNE PHOTO - TAILLE ORIGINALE 35px ===== */
        .photo-column {
            width: 50px !important;
            min-width: 50px !important;
            max-width: 50px !important;
            text-align: center !important;
            padding: 0.2rem !important;
        }

        .photo-column .image-thumbnail {
            width: 35px !important;
            height: 35px !important;
            object-fit: cover !important;
            border-radius: 4px !important;
            border: 1px solid #dee2e6 !important;
            margin: 0 auto !important;
        }

        .photo-column .bg-light {
            width: 35px !important;
            height: 35px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 auto !important;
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

        @media print {
            .no-print {
                display: none !important;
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
                                Inscriptions modifiées - Succès
                            @else
                                Inscriptions multiples - Succès
                            @endif
                        </h5>
                        <p class="text-muted m-0">
                            @if(isset($mode) && $mode == 'modification')
                                Récapitulatif des inscriptions modifiées
                            @else
                                Récapitulatif des inscriptions créées
                            @endif
                        </p>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.inscription.index') }}">Inscriptions</a></li>
                        @if(isset($mode) && $mode == 'modification')
                            <li class="breadcrumb-item"><a href="{{ route('admin.eleves.index') }}">Élèves</a></li>
                            <li class="breadcrumb-item active">Modification réussie</li>
                        @else
                            <li class="breadcrumb-item"><a href="{{ route('admin.inscription.multiple') }}">Inscription multiple</a></li>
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
                                        Inscriptions modifiées avec succès
                                    @else
                                        Inscriptions créées avec succès
                                    @endif
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Retour aux inscriptions">
                                            <a href="{{ route('admin.inscription.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-arrow-left"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Nouvelle inscription multiple">
                                            <a href="{{ route('admin.inscription.multiple') }}"
                                                class="avatar-text avatar-xs bg-success">
                                                <i class="feather-user-plus"></i>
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
                                            @if(isset($mode) && $mode == 'modification')
                                                <a href="{{ route('admin.eleves.index') }}" class="dropdown-item">
                                                    <i class="feather-list me-2"></i>Liste des élèves
                                                </a>
                                            @else
                                                <a href="{{ route('admin.inscription.multiple') }}" class="dropdown-item">
                                                    <i class="feather-user-plus me-2"></i>Nouvelle inscription multiple
                                                </a>
                                            @endif
                                            <a href="{{ route('admin.inscription.index') }}" class="dropdown-item">
                                                <i class="feather-list me-2"></i>Liste des inscriptions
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
                                            Inscriptions modifiées avec succès !
                                        @else
                                            Inscriptions créées avec succès !
                                        @endif
                                    </h3>
                                    <p class="text-muted mb-4">
                                        @if(isset($mode) && $mode == 'modification')
                                            {{ count($inscriptions) }} inscription(s) ont été modifiée(s).
                                        @else
                                            {{ count($inscriptions) }} enfant(s) ont été inscrit(s).
                                        @endif
                                        @if(isset($parent['nom']))
                                            <br>Parent : <strong>{{ $parent['nom'] }}</strong>
                                        @endif
                                    </p>

                                    <div class="d-flex justify-content-center gap-3 no-print">
                                        <a href="{{ route('admin.inscription.multiple') }}" class="btn btn-primary">
                                            <i class="feather-user-plus me-2"></i>Nouvelle inscription
                                        </a>
                                        <a href="{{ route('admin.inscription.index') }}" class="btn btn-outline-primary">
                                            <i class="feather-list me-2"></i>Voir toutes les inscriptions
                                        </a>
                                    </div>
                                </div>

                                <!-- Statistiques -->
                                <div class="row mb-5">
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-primary">{{ count($inscriptions) }}</div>
                                            <div class="stat-label">
                                                @if(isset($mode) && $mode == 'modification')
                                                    Inscriptions modifiées
                                                @else
                                                    Enfants inscrits
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-success">
                                                {{ $inscriptions->where('statut_inscription', 'inscription_validee')->count() }}
                                            </div>
                                            <div class="stat-label">Traités automatiquement</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-info">
                                                {{ $inscriptions->whereNotNull('photo_path_eleve')->count() }}
                                            </div>
                                            <div class="stat-label">Avec photo</div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="stat-card">
                                            <div class="stat-number text-warning">{{ substr($batchId, -6) }}</div>
                                            <div class="stat-label">Numéro de lot</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Informations du parent -->
                                @if(isset($parent) && !empty($parent['nom']))
                                    <div class="info-card mb-4">
                                        <h6><i class="feather-user me-2"></i>Informations du Parent</h6>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Nom complet</small>
                                                    <strong>{{ $parent['nom'] ?? 'Non spécifié' }}</strong>
                                                </div>
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Téléphone</small>
                                                    <strong>{{ $parent['telephone'] ?? 'Non spécifié' }}</strong>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Email</small>
                                                    <strong>{{ $parent['email'] ?? 'Non spécifié' }}</strong>
                                                </div>
                                                <div class="mb-3">
                                                    <small class="text-muted d-block">Date d'opération</small>
                                                    <strong>{{ now()->format('d/m/Y H:i') }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <!-- Liste des enfants - SANS COLONNE ACTIONS -->
                                <div class="info-card mb-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h6 class="mb-0"><i class="feather-users me-2"></i>
                                            @if(isset($mode) && $mode == 'modification')
                                                Inscriptions modifiées
                                            @else
                                                Enfants inscrits
                                            @endif
                                        </h6>
                                        <span class="badge bg-soft-primary text-primary">
                                            {{ count($inscriptions) }} inscription(s)
                                        </span>
                                    </div>

                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <tr>
                                                    <th class="text-center" style="width: 40px;">#</th>
                                                    <th class="photo-column">Photo</th>
                                                    <th>Nom complet</th>
                                                    <th>Date naissance</th>
                                                    <th>Sexe</th>
                                                    <th>Classe sollicitée</th>
                                                    <th class="text-center">Statut</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($inscriptions as $index => $inscription)
                                                    @php
                                                        // Affichage de la classe sollicitée
                                                        $classeDisplay = 'Non spécifiée';
                                                        
                                                        if ($inscription->class) {
                                                            $nomClasse = $inscription->class->nom ?? '';
                                                            $nomSection = $inscription->class->section->nom_section ?? '';
                                                            $lettreSection = $inscription->class->section_lettre ?? '';
                                                            $classeDisplay = trim($nomClasse . ' ' . $nomSection . ' ' . $lettreSection);
                                                            
                                                            if (empty($classeDisplay)) {
                                                                $classeDisplay = $inscription->class->nom ?? 'Non spécifiée';
                                                            }
                                                        }
                                                    @endphp
                                                    <tr>
                                                        <td class="text-center" style="width: 40px;">{{ $index + 1 }}</td>
                                                        <td class="photo-column text-center">
                                                            @if ($inscription->photo_path_eleve)
                                                                <img src="{{ Storage::url($inscription->photo_path_eleve) }}"
                                                                    class="image-thumbnail"
                                                                    alt="Photo {{ $inscription->nom_complet_eleve }}"
                                                                    style="width: 35px !important; height: 35px !important; object-fit: cover !important; border-radius: 4px !important; border: 1px solid #dee2e6 !important;"
                                                                    onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMzUiIGhlaWdodD0iMzUiIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0ibm9uZSIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48cGF0aCBkPSJNMTIgMTJBNSA1IDAgMTAxMiAyYTUgNSAwIDAwMCAxMHpNMTIgMmEyLjI1IDIuMjUgMCAxMDAgNC41IDIuMjUgMi4yNSAwIDAwMC00LjV6TTIwIDEwYTggOCAwIDExLTE2IDAgOCA4IDAgMDExNiAwek0yIDEwYTcuOTQ2IDcuOTQ2IDAgMDEzLjMzMyA2LjUgOS43OTYgOS43OTYgMCAwMDYuNTgzLTYuNTgzQTcuOTU1IDcuOTU1IDAgMDEyIDEweiIgZmlsbD0iIzlDQTVCQyIvPjwvc3ZnPg=='; this.style.width='35px'; this.style.height='35px';">
                                                            @else
                                                                <div class="bg-light" 
                                                                     style="width: 35px !important; height: 35px !important; display: flex !important; align-items: center !important; justify-content: center !important; border-radius: 4px !important; border: 1px solid #dee2e6 !important; margin: 0 auto !important;">
                                                                    <i class="feather-user text-muted" style="font-size: 16px;"></i>
                                                                </div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <strong>{{ $inscription->nom_complet_eleve }}</strong>
                                                            @if ($inscription->ecole_provenance)
                                                                <br>
                                                                <small class="text-muted">
                                                                    Provenance : {{ $inscription->ecole_provenance }}
                                                                </small>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            {{ $inscription->date_naissance_eleve ? \Carbon\Carbon::parse($inscription->date_naissance_eleve)->format('d/m/Y') : 'Non spécifiée' }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if ($inscription->sexe_eleve == 'M')
                                                                <span class="badge bg-soft-info text-info">Masculin</span>
                                                            @elseif($inscription->sexe_eleve == 'F')
                                                                <span class="badge bg-soft-warning text-warning">Féminin</span>
                                                            @else
                                                                <span class="badge bg-soft-secondary text-secondary">Non spécifié</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            {{ $classeDisplay }}
                                                        </td>
                                                        <td class="text-center">
                                                            @switch($inscription->statut_inscription)
                                                                @case('inscription_validee')
                                                                    <span class="badge bg-soft-success text-success">
                                                                        <i class="feather-check me-1"></i> Validée
                                                                    </span>
                                                                    @break
                                                                @case('nouvelle')
                                                                    <span class="badge bg-soft-warning text-warning">
                                                                        <i class="feather-clock me-1"></i> Nouvelle
                                                                    </span>
                                                                    @break
                                                                @case('en_traitement')
                                                                    <span class="badge bg-soft-info text-info">
                                                                        <i class="feather-loader me-1"></i> En traitement
                                                                    </span>
                                                                    @break
                                                                @default
                                                                    <span class="badge bg-soft-secondary text-secondary">
                                                                        {{ $inscription->statut_inscription }}
                                                                    </span>
                                                            @endswitch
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
                                            <strong>{{ $batchId }}</strong>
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
                                {{ count($inscriptions) }} inscription(s) ont été {{ isset($mode) && $mode == 'modification' ? 'modifiée(s)' : 'créée(s)' }} avec succès.
                            </small>
                        </div>
                    </div>
                `,
                    showConfirmButton: false,
                    timer: 3000
                });
            @endif
        });
    </script>
@endpush