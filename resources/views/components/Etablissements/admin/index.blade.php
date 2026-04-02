{{-- resources/views/components/etablissement/index.blade.php --}}

@extends('base')

@section('title')
    Mon établissement - {{ $etablissement->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Mon établissement</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Établissement</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <a href="{{ route('admin.etablissement.edit') }}" class="btn btn-primary">
                            <i class="feather-edit me-2"></i>
                            <span>Modifier</span>
                        </a>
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

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="feather-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="feather-info me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="feather-alert-triangle me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- [ Contenu principal ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="feather-home me-2"></i>
                                    Informations de l'établissement
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        <div data-bs-toggle="tooltip" title="Actualiser">
                                            <a href="{{ route('admin.etablissement.index') }}"
                                                class="avatar-text avatar-xs bg-warning">
                                                <i class="feather-refresh-cw"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body custom-card-action">
                                <!-- Logo et informations principales -->
                                <div class="row">
                                    <div class="col-lg-3 text-center mb-4">
                                        @if($etablissement->logo_url)
                                            <div class="mb-3">
                                                <img src="{{ asset('storage/' . $etablissement->logo_url) }}" 
                                                     alt="{{ $etablissement->nom }}" 
                                                     class="img-fluid rounded shadow-sm" 
                                                     style="max-height: 120px;">
                                            </div>
                                        @else
                                            <div class="bg-light p-4 rounded mb-3 d-inline-block">
                                                <i class="feather-home fs-40 text-muted"></i>
                                            </div>
                                        @endif
                                        
                                        @if($etablissement->sigle)
                                            <div class="mb-2">
                                                <span class="badge bg-primary">{{ $etablissement->sigle }}</span>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <div class="col-lg-9">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div>
                                                <h3 class="mb-2">{{ $etablissement->nom }}</h3>
                                                <div class="mt-2">
                                                    <span class="badge-school-type {{ $etablissement->type }}">
                                                        @php
                                                            $types = [
                                                                'etatique' => 'Étatique',
                                                                'conventionne' => 'Conventionné',
                                                                'prive' => 'Privé',
                                                                'confessionnel' => 'Confessionnel',
                                                            ];
                                                        @endphp
                                                        {{ $types[$etablissement->type] ?? $etablissement->type }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="dropdown">
                                                <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                                    <i class="feather-more-vertical"></i>
                                                </a>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a href="{{ route('admin.etablissement.edit') }}" class="dropdown-item">
                                                        <i class="feather-edit me-2"></i>Modifier
                                                    </a>
                                                    <div class="dropdown-divider"></div>
                                                    <a href="{{ route('admin.etablissement.export') }}" class="dropdown-item">
                                                        <i class="feather-download me-2"></i>Exporter
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($etablissement->adresse || $etablissement->commune)
                                            <div class="mt-3 p-3 bg-light rounded">
                                                <p class="mb-0">
                                                    <i class="feather-map-pin me-2"></i>
                                                    {{ $etablissement->adresse ?: '' }}
                                                    @if($etablissement->quartier), Quartier {{ $etablissement->quartier }}@endif
                                                    @if($etablissement->commune), Commune de {{ $etablissement->commune }}@endif
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <!-- Onglets d'information -->
                                <ul class="nav nav-tabs mt-4 mb-3" id="etablissementTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">
                                            <i class="feather-info me-2"></i>Informations générales
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                                            <i class="feather-phone me-2"></i>Coordonnées
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="legal-tab" data-bs-toggle="tab" data-bs-target="#legal" type="button" role="tab">
                                            <i class="feather-file-text me-2"></i>Informations légales
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab">
                                            <i class="feather-bar-chart-2 me-2"></i>Statistiques avancées
                                        </button>
                                    </li>
                                </ul>

                                <!-- Contenu des onglets -->
                                <div class="tab-content" id="etablissementTabsContent">
                                    <!-- Onglet Informations générales -->
                                    <div class="tab-pane fade show active" id="general" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Nom de l'établissement</strong>
                                                    <span>{{ $etablissement->nom }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Sigle</strong>
                                                    <span>{{ $etablissement->sigle ?? 'Non défini' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Type d'établissement</strong>
                                                    <span>{{ $types[$etablissement->type] ?? $etablissement->type }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Date de création</strong>
                                                    <span>{{ $etablissement->date_creation_etablissement ? \Carbon\Carbon::parse($etablissement->date_creation_etablissement)->format('d/m/Y') : 'Non renseignée' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Numéro d'agrément</strong>
                                                    <span>{{ $etablissement->numero_agrement ?? 'Non renseigné' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Devise de base</strong>
                                                    <span>{{ $etablissement->deviseBase?->code ?? 'CDF' }} - {{ $etablissement->deviseBase?->nom ?? 'Franc Congolais' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Date d'inscription</strong>
                                                    <span>{{ $etablissement->created_at?->format('d/m/Y') ?? 'Non renseignée' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Dernière mise à jour</strong>
                                                    <span>{{ $etablissement->updated_at?->format('d/m/Y H:i') ?? 'Non renseignée' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Onglet Coordonnées -->
                                    <div class="tab-pane fade" id="contact" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">
                                                        <i class="feather-map-pin me-2"></i>Adresse
                                                    </strong>
                                                    <span>{{ $etablissement->adresse ?? 'Non renseignée' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">
                                                        <i class="feather-navigation me-2"></i>Commune
                                                    </strong>
                                                    <span>{{ $etablissement->commune ?? 'Non renseignée' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">
                                                        <i class="feather-map me-2"></i>Quartier
                                                    </strong>
                                                    <span>{{ $etablissement->quartier ?? 'Non renseigné' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">
                                                        <i class="feather-phone me-2"></i>Téléphone
                                                    </strong>
                                                    <span>{{ $etablissement->telephone ?? 'Non renseigné' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">
                                                        <i class="feather-mail me-2"></i>Email
                                                    </strong>
                                                    <span>{{ $etablissement->email ?? 'Non renseigné' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Onglet Informations légales -->
                                    <div class="tab-pane fade" id="legal" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Numéro d'agrément</strong>
                                                    <span>{{ $etablissement->numero_agrement ?? 'Non renseigné' }}</span>
                                                </div>
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Devise de base</strong>
                                                    <span>{{ $etablissement->deviseBase?->code ?? 'CDF' }}</span>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <strong class="d-block text-muted mb-1">Date de création</strong>
                                                    <span>{{ $etablissement->date_creation_etablissement ? \Carbon\Carbon::parse($etablissement->date_creation_etablissement)->format('d/m/Y') : 'Non renseignée' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Onglet Statistiques avancées -->
                                    <div class="tab-pane fade" id="stats" role="tabpanel">
                                      
                                    

                                        <hr class="my-4">

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="text-center p-3 border rounded">
                                                    <div class="fs-24 fw-bold text-primary">{{ number_format($stats['notes']['moyenne_generale'] ?? 0, 2) }}/20</div>
                                                    <div class="text-muted">Moyenne générale des notes</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="text-center p-3 border rounded">
                                                    <div class="fs-24 fw-bold text-success">{{ number_format($stats['notes']['taux_reussite'] ?? 0, 1) }}%</div>
                                                    <div class="text-muted">Taux de réussite</div>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="text-center p-3 border rounded">
                                                    <div class="fs-24 fw-bold text-info">{{ number_format($stats['bulletins']['moyenne_generale'] ?? 0, 2) }}%</div>
                                                    <div class="text-muted">Moyenne générale bulletins</div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-4">
                                            <div class="alert alert-info">
                                                <i class="feather-info me-2"></i>
                                                <strong>Total des paiements :</strong> 
                                                {{ number_format($stats['total_paiements'] ?? 0, 0, ',', ' ') }} {{ $etablissement->deviseBase?->code ?? 'FC' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                       
                            </div>
                        </div>
                    </div>
                    <!-- [ Contenu principal ] end -->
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

        .badge {
            font-size: 0.75rem;
            font-weight: 500;
            padding: 0.25rem 0.5rem;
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

        .card.expanded {
            position: fixed !important;
            top: 20px !important;
            left: 20px !important;
            right: 20px !important;
            bottom: 20px !important;
            width: auto !important;
            height: auto !important;
            max-width: none !important;
            z-index: 1050 !important;
            margin: 0 !important;
            overflow: auto !important;
            box-shadow: 0 0 40px rgba(0, 0, 0, 0.2) !important;
        }

        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }

        .nav-tabs .nav-link:hover {
            border-color: transparent;
            color: #3454d1;
        }

        .nav-tabs .nav-link.active {
            color: #3454d1;
            background-color: transparent;
            border-bottom: 2px solid #3454d1;
        }

        .dropdown-menu button.dropdown-item {
            width: 100%;
            text-align: left;
            border: none;
            background: none;
            padding: 0.25rem 1rem;
            font-size: 0.875rem;
        }

        .dropdown-menu button.dropdown-item:hover {
            background-color: #f8f9fa;
        }

        .badge-school-type {
            background-color: #e9ecef;
            color: #495057;
            padding: 0.25rem 0.75rem;
            border-radius: 2rem;
            font-size: 0.75rem;
        }

        .badge-school-type.etatique { background-color: #cfe2ff; color: #0a58ca; }
        .badge-school-type.conventionne { background-color: #d1e7dd; color: #0f5132; }
        .badge-school-type.prive { background-color: #fff3cd; color: #856404; }
        .badge-school-type.confessionnel { background-color: #e2e3e5; color: #41464b; }

        .bg-soft-primary {
            background-color: rgba(52, 84, 209, 0.1) !important;
        }
        .bg-soft-success {
            background-color: rgba(40, 199, 111, 0.1) !important;
        }
        .bg-soft-info {
            background-color: rgba(23, 162, 184, 0.1) !important;
        }
        .bg-soft-warning {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }
        .bg-soft-danger {
            background-color: rgba(220, 53, 69, 0.1) !important;
        }
        .bg-soft-secondary {
            background-color: rgba(108, 117, 125, 0.1) !important;
        }
    </style>
@endpush

@push('scripts')
<script>
    $(document).ready(function() {
        // Initialisation des tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Gestion de l'expansion des cartes
        $('[data-bs-toggle="expand"]').on('click', function() {
            $(this).closest('.card').toggleClass('expanded');
        });
    });
</script>
@endpush