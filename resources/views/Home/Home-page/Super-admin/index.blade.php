@extends('base-super-admin')

@section('title')
    Configuration de la plateforme - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Configuration de la plateforme</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item">Plateforme</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        @if(!$plateforme)
                            <a href="{{ route('dashboard.super-admin.plateforme.create') }}" class="btn btn-primary">
                                <i class="fa fa-plus me-2"></i>
                                <span>Créer ma plateforme</span>
                            </a>
                        @endif
                    </div>
                    <div class="d-md-none d-flex align-items-center">
                        <a href="javascript:void(0)" class="page-header-right-open-toggle">
                            <i class="fa fa-align-right fs-20"></i>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <!-- [ Statistiques Cards ] start -->
                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-primary text-primary rounded-circle me-3">
                                        <i class="fa fa-calendar fs-24"></i>
                                    </div>
                                    <div>
                                        @php
                                            $dateCreation = $plateforme ? $plateforme->created_at->format('d/m/Y') : 'Non créée';
                                        @endphp
                                        <h2 class="fw-bold mb-0">{{ $plateforme ? $plateforme->created_at->format('Y') : '—' }}</h2>
                                        <span class="text-muted">Année de création</span>
                                    </div>
                                </div>
                                <div class="mt-3 d-flex align-items-center">
                                    <span class="badge bg-soft-info text-info">
                                        <i class="fa fa-calendar me-1"></i>Créée le {{ $dateCreation }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-success text-success rounded-circle me-3">
                                        <i class="fa fa-check-circle fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $plateforme ? 1 : 0 }}</h2>
                                        <span class="text-muted">Statut</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @if($plateforme)
                                        <span class="badge bg-soft-success text-success">
                                            <i class="fa fa-check-circle me-1"></i>Configurée
                                        </span>
                                    @else
                                        <span class="badge bg-soft-warning text-warning">
                                            <i class="fa fa-exclamation-circle me-1"></i>Non configurée
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-info text-info rounded-circle me-3">
                                        <i class="fa fa-envelope fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0 text-truncate" style="max-width: 150px;">
                                            {{ $plateforme && $plateforme->email_contact ? '✓' : '—' }}
                                        </h2>
                                        <span class="text-muted">Email contact</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @if($plateforme && $plateforme->email_contact)
                                        <span class="text-muted fs-12">
                                            <i class="fa fa-envelope me-1"></i>
                                            {{ Str::limit($plateforme->email_contact, 20) }}
                                        </span>
                                    @else
                                        <span class="text-muted fs-12">Non configuré</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-xxl-3 col-md-6 mb-4">
                        <div class="card stretch stretch-full">
                            <div class="card-body">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-text avatar-lg bg-soft-warning text-warning rounded-circle me-3">
                                        <i class="fa fa-phone fs-24"></i>
                                    </div>
                                    <div>
                                        <h2 class="fw-bold mb-0">{{ $plateforme && $plateforme->telephone ? '✓' : '—' }}</h2>
                                        <span class="text-muted">Téléphone</span>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    @if($plateforme && $plateforme->telephone)
                                        <span class="text-muted fs-12">
                                            <i class="fa fa-phone me-1"></i>
                                            {{ $plateforme->telephone }}
                                        </span>
                                    @else
                                        <span class="text-muted fs-12">Non configuré</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- [ Statistiques Cards ] end -->

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fa fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('info'))
                        <div class="alert alert-info alert-dismissible fade show" role="alert">
                            <i class="fa fa-info-circle me-2"></i>
                            {{ session('info') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (session('warning'))
                        <div class="alert alert-warning alert-dismissible fade show" role="alert">
                            <i class="fa fa-exclamation-triangle me-2"></i>
                            {{ session('warning') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- [ Contenu principal ] start -->
                    <div class="col-xxl-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="fa fa-cog me-2"></i>
                                    Configuration de la plateforme
                                </h5>
                                <div class="card-header-action">
                                    <div class="card-header-btn">
                                        @if($plateforme)
                                            <!-- BOUTON RAFRAÎCHIR -->
                                            <div data-bs-toggle="tooltip" title="Actualiser">
                                                <a href="{{ route('dashboard.super-admin.plateforme.index') }}"
                                                    class="avatar-text avatar-xs bg-warning">
                                                    <i class="fa fa-refresh"></i>
                                                </a>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card-body custom-card-action">
                                @if(!$plateforme)
                                    <!-- Cas 1: Aucune plateforme créée -->
                                    <div class="text-center py-5">
                                        <div class="mb-4">
                                            <i class="fa fa-cog fs-40 text-muted"></i>
                                        </div>
                                        <h4 class="mb-3">Aucune plateforme configurée</h4>
                                        <p class="text-muted mb-4">
                                            Commencez par créer votre plateforme pour personnaliser 
                                            l'apparence et les informations de votre application.
                                        </p>
                                        <a href="{{ route('dashboard.super-admin.plateforme.create') }}" class="btn btn-primary btn-lg">
                                            <i class="fa fa-plus me-2"></i>
                                            Créer ma plateforme
                                        </a>
                                    </div>
                                @else
                                    <!-- Cas 2: Plateforme existante -->
                                    <div class="row">
                                        <!-- Logo et informations principales -->
                                        <div class="col-lg-3 text-center mb-4">
                                            @if($plateforme->logo_url)
                                                <div class="mb-3">
                                                    {{-- Vérifier si le chemin est déjà complet ou relatif --}}
                                                    @if(str_starts_with($plateforme->logo_url, 'http'))
                                                        <img src="{{ $plateforme->logo_url }}" 
                                                             alt="{{ $plateforme->nom }}" 
                                                             class="img-fluid rounded shadow-sm" 
                                                             style="max-height: 120px;">
                                                    @else
                                                        <img src="{{ asset($plateforme->logo_url) }}" 
                                                             alt="{{ $plateforme->nom }}" 
                                                             class="img-fluid rounded shadow-sm" 
                                                             style="max-height: 120px;">
                                                    @endif
                                                </div>
                                            @else
                                                <div class="bg-light p-4 rounded mb-3 d-inline-block">
                                                    <i class="fa fa-image fs-40 text-muted"></i>
                                                </div>
                                            @endif
                                            
                                            @if($plateforme->favicon_url)
                                                <div class="mb-2">
                                                    <small class="text-muted">Favicon:</small>
                                                    @if(str_starts_with($plateforme->favicon_url, 'http'))
                                                        <img src="{{ $plateforme->favicon_url }}" 
                                                             alt="favicon" 
                                                             style="height: 16px; width: 16px;">
                                                    @else
                                                        <img src="{{ asset($plateforme->favicon_url) }}" 
                                                             alt="favicon" 
                                                             style="height: 16px; width: 16px;">
                                                    @endif
                                                </div>
                                            @endif
                                            
                                            @if($plateforme->banner_url)
                                                <div class="mt-2">
                                                    <span class="badge bg-soft-success text-success">
                                                        <i class="fa fa-image me-1"></i>Banner configuré
                                                    </span>
                                                </div>
                                            @endif
                                        </div>
                                        
                                        <div class="col-lg-9">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h3 class="mb-2">{{ $plateforme->nom }}</h3>
                                                    @if($plateforme->sigle)
                                                        <span class="badge bg-primary mb-2">{{ $plateforme->sigle }}</span>
                                                    @endif
                                                    @if($plateforme->slogan)
                                                        <p class="text-muted fst-italic mb-2"><i class="fa fa-quote-right me-1"></i>{{ $plateforme->slogan }}</p>
                                                    @endif
                                                </div>
                                                <div class="dropdown">
                                                    <a href="javascript:void(0);" class="avatar-text avatar-sm" data-bs-toggle="dropdown">
                                                        <i class="fa fa-ellipsis-v"></i>
                                                    </a>
                                                    <div class="dropdown-menu dropdown-menu-end">
                                                        <div class="dropdown-divider"></div>
                                                        <a href="{{ route('dashboard.super-admin.plateforme.edit', $plateforme->id) }}" 
                                                           class="dropdown-item">
                                                            <i class="fa fa-edit me-2"></i>Modifier
                                                        </a>
                                                        <div class="dropdown-divider"></div>
                                                        <button type="button" 
                                                                class="dropdown-item text-danger" 
                                                                onclick="confirmDelete({{ $plateforme->id }})">
                                                            <i class="fa fa-trash me-2"></i>Supprimer
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            @if($plateforme->description)
                                                <div class="mt-3 p-3 bg-light rounded">
                                                    <p class="mb-0">{{ $plateforme->description }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Onglets d'information -->
                                    <ul class="nav nav-tabs mt-4 mb-3" id="plateformeTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                                                <i class="fa fa-phone me-2"></i>Contact
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="social-tab" data-bs-toggle="tab" data-bs-target="#social" type="button" role="tab">
                                                <i class="fa fa-share-alt me-2"></i>Réseaux sociaux
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="legal-tab" data-bs-toggle="tab" data-bs-target="#legal" type="button" role="tab">
                                                <i class="fa fa-file-text me-2"></i>Informations légales
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="stats-tab" data-bs-toggle="tab" data-bs-target="#stats" type="button" role="tab">
                                                <i class="fa fa-bar-chart me-2"></i>Statistiques publiques
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- Contenu des onglets -->
                                    <div class="tab-content" id="plateformeTabsContent">
                                        <!-- Onglet Contact -->
                                        <div class="tab-pane fade show active" id="contact" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Email de contact</strong>
                                                        <span>{{ $plateforme->email_contact ?? 'Non configuré' }}</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Email de support</strong>
                                                        <span>{{ $plateforme->email_support ?? 'Non configuré' }}</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Téléphone</strong>
                                                        <span>{{ $plateforme->telephone ?? 'Non configuré' }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">WhatsApp</strong>
                                                        <span>{{ $plateforme->telephone_whatsapp ?? 'Non configuré' }}</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Adresse</strong>
                                                        <span>{{ $plateforme->adresse ?? 'Non configurée' }}</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Ville / Pays</strong>
                                                        <span>
                                                            @if($plateforme->ville || $plateforme->pays)
                                                                {{ $plateforme->ville ?? '' }}@if($plateforme->ville && $plateforme->pays), @endif
                                                                {{ $plateforme->pays ?? '' }}
                                                            @else
                                                                Non configuré
                                                            @endif
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Onglet Réseaux sociaux -->
                                        <div class="tab-pane fade" id="social" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">
                                                            <i class="fa fa-facebook-square text-primary me-1"></i>Facebook
                                                        </strong>
                                                        @if($plateforme->facebook_url)
                                                            <a href="{{ $plateforme->facebook_url }}" target="_blank">{{ $plateforme->facebook_url }}</a>
                                                        @else
                                                            <span class="text-muted">Non configuré</span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">
                                                            <i class="fa fa-twitter-square text-info me-1"></i>Twitter/X
                                                        </strong>
                                                        @if($plateforme->twitter_url)
                                                            <a href="{{ $plateforme->twitter_url }}" target="_blank">{{ $plateforme->twitter_url }}</a>
                                                        @else
                                                            <span class="text-muted">Non configuré</span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">
                                                            <i class="fa fa-linkedin-square text-primary me-1"></i>LinkedIn
                                                        </strong>
                                                        @if($plateforme->linkedin_url)
                                                            <a href="{{ $plateforme->linkedin_url }}" target="_blank">{{ $plateforme->linkedin_url }}</a>
                                                        @else
                                                            <span class="text-muted">Non configuré</span>
                                                        @endif
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">
                                                            <i class="fa fa-whatsapp text-success me-1"></i>WhatsApp
                                                        </strong>
                                                        @if($plateforme->whatsapp_url)
                                                            <a href="{{ $plateforme->whatsapp_url }}" target="_blank">{{ $plateforme->whatsapp_url }}</a>
                                                        @else
                                                            <span class="text-muted">Non configuré</span>
                                                        @endif
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">
                                                            <i class="fa fa-globe me-1"></i>Site web
                                                        </strong>
                                                        @if($plateforme->site_web)
                                                            <a href="{{ $plateforme->site_web }}" target="_blank">{{ $plateforme->site_web }}</a>
                                                        @else
                                                            <span class="text-muted">Non configuré</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Onglet Informations légales -->
                                        <div class="tab-pane fade" id="legal" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Numéro RCCM</strong>
                                                        <span>{{ $plateforme->numero_rc ?? 'Non configuré' }}</span>
                                                    </div>
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Numéro d'identification nationale</strong>
                                                        <span>{{ $plateforme->numero_id_national ?? 'Non configuré' }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Année de création</strong>
                                                        <span>{{ $plateforme->annee_creation ?? 'Non configurée' }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Onglet Statistiques publiques -->
                                        <div class="tab-pane fade" id="stats" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Nombre d'écoles à afficher</strong>
                                                        <span class="badge bg-primary fs-6 p-2">{{ $plateforme->nb_ecoles_public ?? 0 }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <strong class="d-block text-muted mb-1">Nombre d'élèves à afficher</strong>
                                                        <span class="badge bg-success fs-6 p-2">{{ $plateforme->nb_eleves_public ?? 0 }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-12">
                                                    <p class="text-muted small">
                                                        <i class="fa fa-info-circle me-1"></i>
                                                        Ces statistiques sont affichées sur la page d'accueil publique pour mettre en valeur la plateforme.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Boutons d'action en bas -->
                                    <div class="d-flex justify-content-center gap-3 mt-4 pt-3 border-top">
                                        <a href="{{ route('dashboard.super-admin.plateforme.edit', $plateforme->id) }}" class="btn btn-warning">
                                            <i class="fa fa-edit me-2"></i>Modifier
                                        </a>
                                        <button type="button" class="btn btn-danger" onclick="confirmDelete({{ $plateforme->id }})">
                                            <i class="fa fa-trash me-2"></i>Supprimer
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- [ Contenu principal ] end -->
                </div>
            </div>
            <!-- [ Main Content ] end -->

            <!-- [ Footer ] start -->
            @include('Home/home-page/Super-admin/footer/Footer-page')
            <!-- [ Footer ] end -->

            <!-- [Theme Customizer] start -->
            @include('Home/container/Theme-Customizer')
            <!-- [Theme Customizer] end -->
        </div>
    </main>

    <!-- MODAL CONFIRMATION SUPPRESSION -->
    <div class="modal fade" id="deletePlateformeModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title text-danger">Confirmer la suppression</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Êtes-vous sûr de vouloir supprimer la configuration de la plateforme <strong>{{ $plateforme->nom ?? '' }}</strong> ?</p>
                    <p class="text-danger mb-0">
                        <i class="fa fa-exclamation-triangle me-1"></i>
                        <small>Cette action est irréversible. Toutes les informations de configuration seront définitivement perdues.</small>
                    </p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-soft-secondary" data-bs-dismiss="modal">Annuler</button>
                    <form id="deletePlateformeForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fa fa-trash me-2"></i>Supprimer définitivement
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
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

        .dropdown-menu button.dropdown-item.text-danger:hover {
            background-color: #dc3545 !important;
            color: white !important;
        }

        @keyframes slideIn {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        /* Styles pour le modal */
        .modal-content {
            max-height: 85vh;
            overflow-y: auto;
        }

        .modal-body {
            max-height: 70vh;
            overflow-y: auto;
            padding-right: 15px;
        }

        .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-body::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }

        .modal-body::-webkit-scrollbar-thumb:hover {
            background: #a1a1a1;
        }

        /* Styles pour les icônes Font Awesome */
        .fa-facebook-square, .fa-facebook {
            color: #3b5998;
        }
        .fa-twitter-square, .fa-twitter {
            color: #1da1f2;
        }
        .fa-linkedin-square, .fa-linkedin {
            color: #0077b5;
        }
        .fa-whatsapp {
            color: #25d366;
        }
    </style>
@endpush

@push('scripts')

<!-- Ajout des CDN Font Awesome (versions récentes) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // Initialisation des tooltips
        $('[data-bs-toggle="tooltip"]').tooltip();

        // Gestion de l'expansion des cartes
        $('[data-bs-toggle="expand"]').on('click', function() {
            $(this).closest('.card').toggleClass('expanded');
        });
    });

    // Fonction de confirmation de suppression
    function confirmDelete(plateformeId) {
        const form = document.getElementById('deletePlateformeForm');
        // Construction manuelle de l'URL
        form.action = '/dashboard/super-admin/plateforme/destroy/' + plateformeId;
        
        const modal = new bootstrap.Modal(document.getElementById('deletePlateformeModal'));
        modal.show();
    }

    // Alternative avec SweetAlert2
    function confirmDeleteWithSwal(plateformeId, plateformeNom) {
        Swal.fire({
            title: 'Confirmer la suppression',
            html: `Êtes-vous sûr de vouloir supprimer la configuration de la plateforme <strong>${plateformeNom}</strong> ?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Oui, supprimer',
            cancelButtonText: 'Annuler',
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                // Créer un formulaire et le soumettre
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/dashboard/super-admin/plateforme/destroy/' + plateformeId;
                
                const csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                
                const methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                
                form.appendChild(csrfInput);
                form.appendChild(methodInput);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>
@endpush