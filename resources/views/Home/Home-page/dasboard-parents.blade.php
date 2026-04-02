@extends('base-parent')

@section('title')
    Tableau de bord - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Tableau de bord</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.parent.dashboard') }}">Accueil</a></li>
                        <li class="breadcrumb-item active">Tableau de bord</li>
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
                        <div class="d-flex align-items-center gap-2 page-header-right-items-wrapper">
                            <div id="reportrange" class="reportrange-picker d-flex align-items-center">
                                <span class="reportrange-picker-field"></span>
                            </div>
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
                    <!-- [ Statistiques Parents ] start -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="feather-users fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $statsGlobales['total_enfants'] ?? 0 }}</h2>
                                        <span class="text-muted">Mes enfants</span>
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
                                        <i class="feather-bar-chart-2 fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ number_format($statsGlobales['moyenne_generale'] ?? 0, 1) }}/20</h2>
                                        <span class="text-muted">Moyenne générale</span>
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
                                        <i class="feather-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $statsGlobales['total_absences'] ?? 0 }}</h2>
                                        <span class="text-muted">Absences non justifiées</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="feather-dollar-sign fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $statsGlobales['total_paiements_restants'] ?? '0' }} FC</h2>
                                        <span class="text-muted">Restes à payer</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Parents ] end -->

                    <!-- [ Messages d'alerte ] start -->
                    @if(session('success'))
                        <div class="col-12 mb-4">
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="feather-check-circle me-2"></i>
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="col-12 mb-4">
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="feather-alert-triangle me-2"></i>
                                {{ session('error') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        </div>
                    @endif
                    <!-- [ Messages d'alerte ] end -->

                    <!-- [ Mes Enfants ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-users me-2"></i>
                                    Mes enfants
                                </h5>
                                <div class="card-header-action">
                                    <a href="{{ route('dashboard.parent.enfants') }}" class="btn btn-sm btn-primary">
                                        <i class="feather-eye me-1"></i> Voir tous
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    @forelse($enfants as $enfant)
                                        @php
                                            $photoUrl = null;
                                            if ($enfant->personne && $enfant->personne->photo_url && Storage::disk('public')->exists($enfant->personne->photo_url)) {
                                                $photoUrl = Storage::url($enfant->personne->photo_url);
                                            }
                                        @endphp
                                        <div class="col-md-6 col-lg-4 mb-4">
                                            <div class="card h-100 border shadow-sm">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-center mb-3">
                                                        @if($photoUrl)
                                                            <img src="{{ $photoUrl }}" alt="Photo" 
                                                                 class="rounded-circle me-3" 
                                                                 style="width: 50px; height: 50px; object-fit: cover; border: 2px solid #3454d1;">
                                                        @else
                                                            <div class="avatar-text avatar-lg bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center"
                                                                 style="width: 50px; height: 50px; font-size: 20px; font-weight: bold;">
                                                                {{ strtoupper(substr($enfant->personne->nom_complet ?? 'E', 0, 1)) }}
                                                            </div>
                                                        @endif
                                                        <div>
                                                            <h6 class="mb-0 fw-bold">{{ $enfant->personne->nom_complet ?? 'Élève' }}</h6>
                                                            <small class="text-muted">Matricule: {{ $enfant->matricule ?? 'N/A' }}</small>
                                                        </div>
                                                    </div>
                                                    <div class="mb-2">
                                                        @php
                                                            $classeComplet = $enfant->classe_actuelle->nom ?? 'N/A';
                                                            if ($enfant->classe_actuelle && $enfant->classe_actuelle->section) {
                                                                $classeComplet .= ' ' . $enfant->classe_actuelle->section->nom_section;
                                                            }
                                                            if ($enfant->classe_actuelle && $enfant->classe_actuelle->section_lettre) {
                                                                $classeComplet .= ' ' . $enfant->classe_actuelle->section_lettre;
                                                            }
                                                            if ($enfant->classe_actuelle && $enfant->classe_actuelle->option) {
                                                                $classeComplet .= ' (' . $enfant->classe_actuelle->option->nom_option . ')';
                                                            }
                                                        @endphp
                                                        <span class="badge bg-soft-info text-info">
                                                            <i class="feather-book me-1"></i> {{ $classeComplet }}
                                                        </span>
                                                    </div>
                                                    <div class="row mt-3">
                                                        <div class="col-6">
                                                            <div class="text-center p-2 bg-light rounded">
                                                                <small class="text-muted">Moyenne</small>
                                                                <h5 class="mb-0 text-primary">{{ number_format($enfant->moyenne ?? 0, 1) }}/20</h5>
                                                            </div>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="text-center p-2 bg-light rounded">
                                                                <small class="text-muted">Absences</small>
                                                                <h5 class="mb-0 text-danger">{{ $enfant->absences_count ?? 0 }}</h5>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="card-footer bg-white border-0">
                                                    <div class="d-flex justify-content-between">
                                                        <a href="{{ route('dashboard.parent.notes', $enfant->id) }}" class="btn btn-sm btn-outline-primary">
                                                            <i class="feather-bar-chart-2 me-1"></i>Notes
                                                        </a>
                                                        <a href="{{ route('dashboard.parent.absences', $enfant->id) }}" class="btn btn-sm btn-outline-danger">
                                                            <i class="feather-calendar me-1"></i>Absences
                                                        </a>
                                                        <a href="{{ route('dashboard.parent.bulletins', $enfant->id) }}" class="btn btn-sm btn-outline-success">
                                                            <i class="feather-file-text me-1"></i>Bulletins
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="col-12">
                                            <div class="text-center py-5">
                                                <i class="feather-inbox fs-40 text-muted mb-3 d-block"></i>
                                                <p class="text-muted mb-0">Aucun enfant enregistré</p>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Mes Enfants ] end -->

                    <!-- [ Bulletins récents ] start -->
                    <div class="col-xxl-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-file-text me-2"></i>
                                    Bulletins récents
                                </h5>
                                <div class="card-header-action">
                                    <a href="{{ route('dashboard.parent.enfants') }}" class="btn btn-sm btn-primary">
                                        <i class="feather-eye me-1"></i> Voir tout
                                    </a>
                                </div>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-hover mb-0">
                                        <thead>
                                            <tr class="border-b">
                                                <th>Élève</th>
                                                <th>Période</th>
                                                <th>Moyenne</th>
                                                <th>Mention</th>
                                                <th class="text-end">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($statsGlobales['bulletins_recents'] ?? [] as $bulletin)
                                                @php
                                                    $bulletinPhotoUrl = null;
                                                    if ($bulletin->eleve && $bulletin->eleve->personne && $bulletin->eleve->personne->photo_url && Storage::disk('public')->exists($bulletin->eleve->personne->photo_url)) {
                                                        $bulletinPhotoUrl = Storage::url($bulletin->eleve->personne->photo_url);
                                                    }
                                                @endphp
                                                <tr>
                                                    <td>
                                                        <div class="d-flex align-items-center">
                                                            @if($bulletinPhotoUrl)
                                                                <img src="{{ $bulletinPhotoUrl }}" alt="Photo" 
                                                                     class="rounded-circle me-2" 
                                                                     style="width: 32px; height: 32px; object-fit: cover;">
                                                            @else
                                                                <div class="avatar-text avatar-sm bg-soft-primary text-primary rounded-circle me-2 d-flex align-items-center justify-content-center"
                                                                     style="width: 32px; height: 32px; font-size: 14px;">
                                                                    {{ strtoupper(substr($bulletin->eleve_nom ?? 'E', 0, 1)) }}
                                                                </div>
                                                            @endif
                                                            <span class="fw-semibold">{{ $bulletin->eleve_nom ?? 'Élève' }}</span>
                                                        </div>
                                                    </td>
                                                    <td>{{ $bulletin->periode->periode ?? 'N/A' }}</td>
                                                    <td>
                                                        <span class="fw-bold">{{ number_format($bulletin->pourcentage, 1) }}%</span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $mentionClass = 'secondary';
                                                            if($bulletin->pourcentage >= 85) $mentionClass = 'success';
                                                            elseif($bulletin->pourcentage >= 75) $mentionClass = 'primary';
                                                            elseif($bulletin->pourcentage >= 60) $mentionClass = 'info';
                                                            elseif($bulletin->pourcentage >= 50) $mentionClass = 'warning';
                                                            else $mentionClass = 'danger';
                                                        @endphp
                                                        <span class="badge bg-soft-{{ $mentionClass }} text-{{ $mentionClass }}">
                                                            {{ $bulletin->mention ?? ($bulletin->pourcentage >= 50 ? 'Admis' : 'Échec') }}
                                                        </span>
                                                    </td>
                                                    <td class="text-end">
                                                        <a href="{{ route('dashboard.parent.bulletins.pdf', $bulletin->id) }}" class="btn btn-sm btn-primary" target="_blank">
                                                            <i class="feather-download"></i>
                                                        </a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="5" class="text-center py-4 text-muted">
                                                        <i class="feather-inbox fs-40 mb-2 d-block"></i>
                                                        Aucun bulletin récent
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Bulletins récents ] end -->

                    <!-- [ Événements à venir ] start -->
                    <div class="col-xxl-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-calendar me-2"></i>
                                    Événements à venir
                                </h5>
                            </div>
                            <div class="card-body p-0">
                                <div class="list-group list-group-flush">
                                    @forelse($evenementsAVenir ?? [] as $evenement)
                                        <div class="list-group-item d-flex align-items-center">
                                            <div class="avatar-text bg-soft-primary text-primary rounded-circle me-3">
                                                <i class="feather-calendar"></i>
                                            </div>
                                            <div class="flex-grow-1">
                                                <h6 class="mb-1">{{ $evenement->titre }}</h6>
                                                <p class="mb-0 small text-muted">
                                                    <i class="feather-clock me-1"></i>
                                                    {{ \Carbon\Carbon::parse($evenement->date_debut)->format('d/m/Y H:i') }}
                                                </p>
                                                <p class="mb-0 small">{{ Str::limit($evenement->description, 80) }}</p>
                                            </div>
                                            <div class="ms-2">
                                                <span class="badge bg-soft-info text-info">
                                                    {{ \Carbon\Carbon::parse($evenement->date_debut)->diffForHumans() }}
                                                </span>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="list-group-item text-center py-4 text-muted">
                                            <i class="feather-calendar fs-40 mb-2 d-block"></i>
                                            Aucun événement à venir
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                            <div class="card-footer text-center">
                                <a href="{{ route('admin.evenements.index') }}" class="text-primary">Voir le calendrier complet</a>
                            </div>
                        </div>
                    </div>
                    <!-- [ Événements à venir ] end -->

                    <!-- [ Actions rapides ] start -->
                    <div class="col-xxl-12 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-zap me-2"></i>
                                    Actions rapides
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3 col-6">
                                        <a href="{{ route('dashboard.parent.enfants') }}" class="btn btn-outline-primary w-100 py-3">
                                            <i class="feather-users fs-24 d-block mb-2"></i>
                                            <span>Voir mes enfants</span>
                                        </a>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <a href="{{ route('dashboard.parent.profil') }}" class="btn btn-outline-info w-100 py-3">
                                            <i class="feather-user fs-24 d-block mb-2"></i>
                                            <span>Mon profil</span>
                                        </a>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <a href="{{ route('dashboard.parent.messages.index') }}" class="btn btn-outline-success w-100 py-3">
                                            <i class="feather-message-square fs-24 d-block mb-2"></i>
                                            <span>Messages</span>
                                        </a>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <a href="{{ route('admin.aide.agent.index') }}" class="btn btn-outline-warning w-100 py-3">
                                            <i class="feather-life-buoy fs-24 d-block mb-2"></i>
                                            <span>Centre d'aide</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Actions rapides ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>

        <!-- [ Footer ] start -->
        @include('Home/container/Footer-page')
        <!-- [ Footer ] end -->

        <!-- Theme Customizer -->
        @include('Home/container/Theme-Customizer')
    </main>
@endsection

@push('styles')
    <style>
        .bg-soft-primary { background-color: rgba(52, 84, 209, 0.1); }
        .bg-soft-success { background-color: rgba(40, 167, 69, 0.1); }
        .bg-soft-danger { background-color: rgba(220, 53, 69, 0.1); }
        .bg-soft-warning { background-color: rgba(255, 193, 7, 0.1); }
        .bg-soft-info { background-color: rgba(23, 162, 184, 0.1); }
        .text-primary { color: #3454d1 !important; }
        .text-success { color: #28a745 !important; }
        .text-danger { color: #dc3545 !important; }
        .text-warning { color: #ffc107 !important; }
        .avatar-text.avatar-lg {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }
        .avatar-text.avatar-sm {
            width: 32px;
            height: 32px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .list-group-item {
            border-left: none;
            border-right: none;
        }
        .card-footer {
            background-color: transparent;
            border-top: 1px solid #e9ecef;
        }
        
        /* Style pour les images arrondies */
        .rounded-circle {
            border-radius: 50% !important;
        }
        
        img.rounded-circle {
            object-fit: cover;
        }
    </style>
@endpush