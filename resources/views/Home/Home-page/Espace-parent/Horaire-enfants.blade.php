@extends('base-parent')

@section('title')
    Emploi du temps - {{ $eleve->personne->nom_complet ?? 'l\'élève' }} - SchoolApp RDC
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Emploi du temps de {{ $eleve->personne->nom_complet ?? 'l\'élève' }}</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.enfants') }}">Mes enfants</a></li>
                    <li class="breadcrumb-item active">Emploi du temps</li>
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
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                    <i class="feather-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <i class="feather-alert-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- [ Informations de l'élève ] start -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                @php
                                    $photoUrl = null;
                                    if ($eleve->personne && $eleve->personne->photo_url && Storage::disk('public')->exists($eleve->personne->photo_url)) {
                                        $photoUrl = Storage::url($eleve->personne->photo_url);
                                    }
                                    
                                    // Construction du nom complet de la classe
                                    $classeComplet = $eleve->classe_actuelle->nom ?? 'N/A';
                                    
                                    if ($eleve->classe_actuelle && $eleve->classe_actuelle->section) {
                                        $classeComplet .= ' ' . $eleve->classe_actuelle->section->nom_section;
                                    }
                                    
                                    if ($eleve->classe_actuelle && $eleve->classe_actuelle->section_lettre) {
                                        $classeComplet .= ' ' . $eleve->classe_actuelle->section_lettre;
                                    }
                                    
                                    if ($eleve->classe_actuelle && $eleve->classe_actuelle->option) {
                                        $classeComplet .= ' (' . $eleve->classe_actuelle->option->nom_option . ')';
                                    }
                                @endphp
                                @if($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="Photo" 
                                         class="rounded-circle me-3" 
                                         style="width: 60px; height: 60px; object-fit: cover; border: 2px solid #3454d1;">
                                @else
                                    <div class="avatar-text avatar-lg bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                         style="width: 60px; height: 60px; font-size: 24px; font-weight: bold;">
                                        {{ strtoupper(substr($eleve->personne->nom_complet ?? 'E', 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <h4 class="mb-1">{{ $eleve->personne->nom_complet ?? 'Élève' }}</h4>
                                    <div class="d-flex flex-wrap gap-3">
                                        <span class="badge bg-soft-info text-info">
                                            <i class="feather-book me-1"></i> {{ $classeComplet }}
                                        </span>
                                        <span class="badge bg-soft-primary text-primary">
                                            <i class="feather-hash me-1"></i> Matricule: {{ $eleve->matricule ?? 'N/A' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Informations de l'élève ] end -->

            <!-- [ Statistiques rapides ] start -->
            <div class="row mb-4">
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-book-open fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ isset($cours) ? $cours->count() : 0 }}</h2>
                                    <span class="text-muted">Total cours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-calendar fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">
                                        @php
                                            $joursAvecCours = 0;
                                            if(isset($emploiDuTemps)) {
                                                foreach($emploiDuTemps as $jour) {
                                                    if($jour->count() > 0) $joursAvecCours++;
                                                }
                                            }
                                        @endphp
                                        {{ $joursAvecCours }}/6
                                    </h2>
                                    <span class="text-muted">Jours avec cours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                    <i class="feather-layers fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ isset($cours) ? $cours->pluck('matiere.nom')->unique()->count() : 0 }}</h2>
                                    <span class="text-muted">Matières enseignées</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Statistiques rapides ] end -->

            <!-- [ Emploi du temps ] start -->
            <div class="row">
                <div class="col-12">
                    <div class="card stretch stretch-full">
                        <div class="card-header">
                            <h5 class="card-title">
                                <i class="feather-clock me-2"></i>
                                Emploi du temps - {{ $classe->nom ?? 'Classe non définie' }}
                            </h5>
                            <div class="card-header-action">
                                <div class="dropdown">
                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                        <i class="feather-more-vertical"></i>
                                    </a>
                                    <div class="dropdown-menu dropdown-menu-end">
                                        <a href="{{ route('dashboard.parent.emploi-du-temps.pdf', $eleve->id) }}" class="dropdown-item" target="_blank">
                                            <i class="feather-download me-2"></i>Télécharger PDF
                                        </a>
                                        <a href="javascript:void(0);" onclick="window.print()" class="dropdown-item">
                                            <i class="feather-printer me-2"></i>Imprimer
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr class="text-center">
                                            <th style="width: 15%">Horaires</th>
                                            <th style="width: 14%">Lundi</th>
                                            <th style="width: 14%">Mardi</th>
                                            <th style="width: 14%">Mercredi</th>
                                            <th style="width: 14%">Jeudi</th>
                                            <th style="width: 14%">Vendredi</th>
                                            <th style="width: 14%">Samedi</th>
                                         </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            // Récupérer toutes les tranches horaires uniques
                                            $tranchesHoraires = collect();
                                            if(isset($cours) && $cours->count() > 0) {
                                                foreach($cours as $c) {
                                                    if($c->heure_debut && $c->heure_fin) {
                                                        $tranche = date('H:i', strtotime($c->heure_debut)) . ' - ' . date('H:i', strtotime($c->heure_fin));
                                                        $tranchesHoraires->push($tranche);
                                                    }
                                                }
                                                $tranchesHoraires = $tranchesHoraires->unique()->sort();
                                            }
                                        @endphp
                                        
                                        @forelse($tranchesHoraires as $tranche)
                                            <tr>
                                                <td class="text-center fw-semibold bg-light align-middle" style="vertical-align: middle;">
                                                    {{ $tranche }}
                                                </td>
                                                @foreach(['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'] as $jour)
                                                    @php
                                                        $coursJour = collect();
                                                        if(isset($emploiDuTemps[$jour])) {
                                                            $coursJour = $emploiDuTemps[$jour]->filter(function($c) use ($tranche) {
                                                                if($c->heure_debut && $c->heure_fin) {
                                                                    $trancheCours = date('H:i', strtotime($c->heure_debut)) . ' - ' . date('H:i', strtotime($c->heure_fin));
                                                                    return $trancheCours === $tranche;
                                                                }
                                                                return false;
                                                            });
                                                        }
                                                    @endphp
                                                    <td class="align-middle" style="vertical-align: middle;">
                                                        @forelse($coursJour as $cour)
                                                            <div class="mb-2 p-2 rounded border-start border-3 border-primary">
                                                                <div class="fw-semibold text-center">{{ $cour->matiere->nom ?? 'N/A' }}</div>
                                                                <small class="text-muted d-block">
                                                                    <i class="feather-user me-1"></i>
                                                                    {{ $cour->enseignant->nom_complet ?? 'N/A' }}
                                                                </small>
                                                                
                                                            </div>
                                                        @empty
                                                            <div class="text-center text-muted py-3">
                                                                <i class="feather-minus fs-20"></i>
                                                            </div>
                                                        @endforelse
                                                    </td>
                                                @endforeach
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="text-center py-5">
                                                    <i class="feather-calendar fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucun cours planifié pour cette classe</p>
                                                    <small class="text-muted">L'emploi du temps sera bientôt disponible</small>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="card-footer">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="d-flex align-items-center">
                                            <div class="wd-12 ht-12 rounded-circle bg-primary me-2"></div>
                                            <small>Cours normal</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <small class="text-muted">
                                        <i class="feather-info me-1"></i>
                                        Horaire valable pour l'année scolaire en cours
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Emploi du temps ] end -->

            <!-- [ Bouton retour ] start -->
            <div class="row mt-4">
                <div class="col-12">
                    <div class="text-end">
                        <a href="{{ route('dashboard.parent.enfants') }}" class="btn btn-secondary">
                            <i class="feather-arrow-left me-1"></i> Retour à la liste des enfants
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ Bouton retour ] end -->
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

@push('styles')
    <style>
        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            border-radius: 50%;
        }
        
        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: 600;
            text-align: center;
            vertical-align: middle;
        }
        
        .table td {
            vertical-align: top;
            padding: 12px;
        }
        
        .bg-soft-primary { background-color: rgba(52, 84, 209, 0.1); color: #3454d1; }
        .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); color: #28a745; }
        .bg-soft-info { background-color: rgba(23, 162, 184, 0.1); color: #17a2b8; }
        
        .wd-12 {
            width: 12px;
            height: 12px;
        }
        
        .border-start {
            border-left-width: 3px !important;
        }
        
        /* Style pour l'impression */
        @media print {
            .nxl-header, .nxl-navigation, .page-header-right, .btn, .card-footer, .footer, .theme-customizer {
                display: none !important;
            }
            
            .nxl-container {
                margin: 0;
                padding: 0;
            }
            
            .card {
                border: none;
                box-shadow: none;
            }
            
            .table {
                width: 100%;
                border-collapse: collapse;
            }
            
            .table th, .table td {
                border: 1px solid #ddd;
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .table-responsive {
                overflow-x: auto;
            }
            
            .table {
                min-width: 800px;
            }
            
            .avatar-text.avatar-lg {
                width: 45px;
                height: 45px;
                font-size: 18px;
            }
        }
    </style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        $('[data-bs-toggle="tooltip"]').tooltip();
    });
    
    function imprimerEmploiDuTemps() {
        window.print();
    }
</script>
@endpush