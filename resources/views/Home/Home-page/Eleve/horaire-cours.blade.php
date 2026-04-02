@extends('base-eleve')

@section('title')
    Horaire des cours - {{ $eleve->personne->nom_complet ?? 'Élève' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">Horaire des cours</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item active">Horaire des cours</li>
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
                <!-- [ En-tête avec classe ] start -->
                <div class="col-xxl-12 mb-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h2 class="text-white mb-2">Horaire des cours</h2>
                                    <p class="text-white mb-0 opacity-75">
                                        <i class="feather-user me-2"></i>{{ $eleve->personne->nom_complet }} 
                                        <span class="mx-2">|</span>
                                        <i class="feather-hash me-2"></i>{{ $eleve->matricule }}
                                        <span class="mx-2">|</span>
                                        <i class="feather-book-open me-2"></i>{{ $classe->nom ?? 'Classe non définie' }}
                                    </p>
                                </div>
                                <div class="d-flex gap-2">
                                    <span class="badge bg-light text-primary px-3 py-2">
                                        <i class="feather-calendar me-2"></i>Semaine du {{ now()->startOfWeek()->format('d/m') }} au {{ now()->endOfWeek()->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ En-tête ] end -->

                <!-- [ Statistiques ] start -->
                <div class="col-xxl-4 col-md-4 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                    <i class="feather-clock fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['total_cours'] ?? 0 }}</h2>
                                    <span class="text-muted">Total cours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-4 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                    <i class="feather-calendar fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['jours_avec_cours'] ?? 0 }}/6</h2>
                                    <span class="text-muted">Jours avec cours</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-md-4 mb-4">
                    <div class="card stretch stretch-full">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                    <i class="feather-layers fs-24"></i>
                                </div>
                                <div>
                                    <h2 class="fw-bold mb-0">{{ $stats['matieres'] ?? 0 }}</h2>
                                    <span class="text-muted">Matières</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- [ Statistiques ] end -->

                @if(!$classe)
                    <div class="col-xxl-12 mb-4">
                        <div class="alert alert-warning">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ $message ?? 'Aucune classe assignée' }}
                        </div>
                    </div>
                @else
                    <!-- [ Navigation entre semaines ] start -->
                   
                    <!-- [ Navigation entre semaines ] end -->

                    <!-- [ Fonction de calcul de durée ] -->
                    @php
                        function calculerDuree($debut, $fin) {
                            if (!$debut || !$fin) {
                                return '';
                            }
                            
                            $debut = \Carbon\Carbon::parse($debut);
                            $fin = \Carbon\Carbon::parse($fin);
                            $duree = $debut->diff($fin);
                            
                            if ($duree->h > 0 && $duree->i > 0) {
                                return $duree->h . 'h ' . $duree->i . 'min';
                            } elseif ($duree->h > 0) {
                                return $duree->h . 'h';
                            } elseif ($duree->i > 0) {
                                return $duree->i . 'min';
                            }
                            
                            return '';
                        }
                    @endphp

                    <!-- [ Onglets des jours ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-calendar me-2"></i>
                                    Horaire par jour
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Exporter">
                                            <a href="{{ route('dashboard.eleve.emploi-du-temps.export') }}" class="avatar-text avatar-xs bg-primary">
                                                <i class="feather-download"></i>
                                            </a>
                                        </div>
                                        <div data-bs-toggle="tooltip" title="Imprimer">
                                            <a href="javascript:void(0);" onclick="window.print()" class="avatar-text avatar-xs bg-info">
                                                <i class="feather-printer"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <!-- Navigation par onglets - Espacement uniforme -->
                                <style>
                                    .nav-justified-custom {
                                        display: flex;
                                        justify-content: space-between;
                                        width: 100%;
                                        gap: 8px;
                                    }
                                    .nav-justified-custom .nav-item {
                                        flex: 1 1 0;
                                        min-width: 0;
                                    }
                                    .nav-justified-custom .nav-link {
                                        width: 100%;
                                        text-align: center;
                                        white-space: nowrap;
                                        overflow: hidden;
                                        text-overflow: ellipsis;
                                    }
                                </style>
                                
                                <ul class="nav nav-tabs nav-tabs-custom nav-justified-custom mb-4" id="dayTabs" role="tablist">
                                    @php
                                        $joursFrancais = [
                                            'lundi' => 'Lundi',
                                            'mardi' => 'Mardi',
                                            'mercredi' => 'Mercredi',
                                            'jeudi' => 'Jeudi',
                                            'vendredi' => 'Vendredi',
                                            'samedi' => 'Samedi'
                                        ];
                                        $premierJourAvecCours = null;
                                        foreach($joursFrancais as $key => $label) {
                                            if(isset($emploiDuTemps[$key]) && $emploiDuTemps[$key]->count() > 0) {
                                                $premierJourAvecCours = $key;
                                                break;
                                            }
                                        }
                                    @endphp

                                    @foreach($joursFrancais as $key => $label)
                                        @php
                                            $coursCount = isset($emploiDuTemps[$key]) ? $emploiDuTemps[$key]->count() : 0;
                                            $hasCours = $coursCount > 0;
                                            $isActive = (!$premierJourAvecCours && $loop->first) || ($premierJourAvecCours == $key);
                                        @endphp
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $isActive ? 'active' : '' }}" 
                                                    id="tab-{{ $key }}" 
                                                    data-bs-toggle="tab" 
                                                    data-bs-target="#day-{{ $key }}" 
                                                    type="button" 
                                                    role="tab">
                                                {{ $label }}
                                                @if($hasCours)
                                                    <span class="badge bg-primary ms-2">{{ $coursCount }}</span>
                                                @else
                                                    <span class="badge bg-secondary ms-2">0</span>
                                                @endif
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>

                                <!-- Contenu des onglets -->
                                <div class="tab-content" id="dayTabsContent">
                                    @foreach($joursFrancais as $key => $label)
                                        @php
                                            $coursDuJour = isset($emploiDuTemps[$key]) ? $emploiDuTemps[$key] : collect();
                                            $hasCours = $coursDuJour->count() > 0;
                                            $isActive = (!$premierJourAvecCours && $loop->first) || ($premierJourAvecCours == $key);
                                        @endphp
                                        
                                        <div class="tab-pane fade {{ $isActive ? 'show active' : '' }}" 
                                             id="day-{{ $key }}" 
                                             role="tabpanel">
                                            
                                            @if($hasCours)
                                                <div class="table-responsive">
                                                    <table class="table table-hover mb-0">
                                                        <thead>
                                                            <tr class="border-b">
                                                                <th scope="col">Horaire</th>
                                                                <th scope="col">Durée</th>
                                                                <th scope="col">Matière</th>
                                                                <th scope="col">Code</th>
                                                                <th scope="col">Enseignant</th>
                                                                <th scope="col">Salle</th>
                                                                <th scope="col">Coefficient</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($coursDuJour->sortBy('heure_debut') as $cours)
                                                                @php
                                                                    $heureDebut = $cours->heure_debut ? \Carbon\Carbon::parse($cours->heure_debut)->format('H:i') : '--:--';
                                                                    $heureFin = $cours->heure_fin ? \Carbon\Carbon::parse($cours->heure_fin)->format('H:i') : '--:--';
                                                                    $duree = calculerDuree($cours->heure_debut, $cours->heure_fin);
                                                                    $statutColor = $cours->statut == 'actif' ? 'success' : ($cours->statut == 'suspendu' ? 'warning' : 'secondary');
                                                                @endphp
                                                                <tr>
                                                                    <td>
                                                                        <span class="fw-semibold">{{ $heureDebut }} - {{ $heureFin }}</span>
                                                                    </td>
                                                                    <td>
                                                                        @if($duree)
                                                                            <span class="badge bg-soft-info text-info">
                                                                                <i class="feather-hourglass me-1"></i>{{ $duree }}
                                                                            </span>
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        <div class="d-flex align-items-center">
                                                                            <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2">
                                                                                {{ $cours->matiere ? substr($cours->matiere->nom, 0, 1) : 'C' }}
                                                                            </div>
                                                                            <span class="fw-semibold">{{ $cours->matiere->nom ?? 'Matière non définie' }}</span>
                                                                        </div>
                                                                    </td>
                                                                    <td>
                                                                        @if($cours->matiere && $cours->matiere->code)
                                                                            <span class="badge bg-soft-secondary text-secondary">{{ $cours->matiere->code }}</span>
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>{{ $cours->enseignant->nom_complet ?? 'Non assigné' }}</td>
                                                                    <td>
                                                                        @if($cours->salle)
                                                                            <span class="badge bg-soft-info text-info">
                                                                                <i class="feather-map-pin me-1"></i>{{ $cours->salle }}
                                                                            </span>
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                    <td>
                                                                        @if($cours->matiere && $cours->matiere->coefficient)
                                                                            <span class="badge bg-soft-primary text-primary">{{ $cours->matiere->coefficient }}</span>
                                                                        @else
                                                                            <span class="text-muted">-</span>
                                                                        @endif
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            @else
                                                <div class="text-center py-5">
                                                    <i class="feather-calendar fs-40 text-muted mb-3 d-block"></i>
                                                    <p class="text-muted mb-0">Aucun cours pour {{ $label }}</p>
                                                    <p class="text-muted small">Profitez de cette journée de repos !</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Onglets des jours ] end -->

                  
                @endif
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

@push('styles')
    <style>
        .avatar-image img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(52, 84, 209, 0.05);
        }

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.35rem 0.65rem;
        }

        .fs-10 {
            font-size: 10px;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
        }

        .fs-16 {
            font-size: 16px;
        }

        .fs-24 {
            font-size: 24px;
        }

        .fs-40 {
            font-size: 40px;
        }

        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .fw-bold {
            font-weight: 600;
        }

        .fw-semibold {
            font-weight: 500;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .avatar-text.avatar-xs {
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-sm {
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-md {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .avatar-text.avatar-lg {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        td {
            vertical-align: middle;
        }

        .nav-tabs-custom .nav-link {
            border: none;
            padding: 12px 15px;
            font-weight: 600;
            color: #6c757d;
            position: relative;
        }
        
        .nav-tabs-custom .nav-link i {
            margin-right: 8px;
        }
        
        .nav-tabs-custom .nav-link.active {
            color: #3454d1;
            background: transparent;
            border: none;
        }
        
        .nav-tabs-custom .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 3px 3px 0 0;
        }
        
        .nav-tabs-custom .nav-link .badge {
            font-size: 0.7rem;
        }
        
        .table td {
            vertical-align: middle;
        }
        
        .btn-outline-primary {
            border-color: #3454d1;
            color: #3454d1;
        }
        
        .btn-outline-primary:hover {
            background-color: #3454d1;
            color: white;
        }
        
        .avatar-text.bg-primary {
            background-color: #3454d1 !important;
        }
        
        .avatar-text.bg-info {
            background-color: #17a2b8 !important;
        }
        
        .avatar-text.bg-success {
            background-color: #28a745 !important;
        }
        
        .avatar-text.bg-warning {
            background-color: #ffc107 !important;
            color: #212529 !important;
        }
        
        .avatar-text.bg-danger {
            background-color: #dc3545 !important;
        }
        
        .bg-light {
            background-color: #f8f9fa !important;
        }
        
        /* Hauteur uniforme pour les cartes de résumé */
        .h-100 {
            height: 100% !important;
        }
    </style>
@endpush

@push('scripts')
    <script>
        $(document).ready(function() {
            // ============ INITIALISATION ============
            $('[data-bs-toggle="tooltip"]').tooltip();

            // Auto-submit des filtres si présents
            $('#filterForm select').on('change', function() {
                $('#filterForm').submit();
            });
        });
    </script>
@endpush