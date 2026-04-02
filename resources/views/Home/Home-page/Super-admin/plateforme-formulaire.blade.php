@extends('base-super-admin')

@section('title')
    {{ $plateforme ? 'Modifier' : 'Créer' }} la plateforme - SchoolApp RDC
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">{{ $plateforme ? 'Modifier' : 'Créer' }} la plateforme</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a
                                href="{{ route('dashboard.super-admin.plateforme.index') }}">Plateforme</a></li>
                        <li class="breadcrumb-item">{{ $plateforme ? 'Modifier' : 'Créer' }}</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <a href="{{ route('dashboard.super-admin.plateforme.index') }}" class="btn btn-outline-secondary">
                            <i class="fa fa-arrow-left me-2"></i>
                            <span>Retour</span>
                        </a>
                    </div>
                </div>
            </div>
            <!-- [ page-header ] end -->

            <!-- [ Main Content ] start -->
            <div class="main-content">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="card stretch stretch-full">
                            <div class="card-header">
                                <h5 class="card-title">
                                    <i class="fa fa-cog me-2"></i>
                                    {{ $plateforme ? 'Modifier la configuration' : 'Nouvelle configuration' }}
                                </h5>
                            </div>

                            <div class="card-body">
                                <form
                                    action="{{ $plateforme ? route('dashboard.super-admin.plateforme.update', $plateforme->id) : route('dashboard.super-admin.plateforme.store') }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @if ($plateforme)
                                        @method('PUT')
                                    @endif

                                    <!-- NAVIGATION PAR ONGLETS HORIZONTAUX -->
                                    <ul class="nav nav-tabs mb-4" id="plateformeFormTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab"
                                                data-bs-target="#general" type="button" role="tab">
                                                <i class="fa fa-info-circle me-2"></i>Général
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="medias-tab" data-bs-toggle="tab"
                                                data-bs-target="#medias" type="button" role="tab">
                                                <i class="fa fa-image me-2"></i>Médias
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab"
                                                data-bs-target="#contact" type="button" role="tab">
                                                <i class="fa fa-phone me-2"></i>Contact
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="social-tab" data-bs-toggle="tab"
                                                data-bs-target="#social" type="button" role="tab">
                                                <i class="fa fa-share-alt me-2"></i>Réseaux sociaux
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="legal-tab" data-bs-toggle="tab"
                                                data-bs-target="#legal" type="button" role="tab">
                                                <i class="fa fa-file-text me-2"></i>Infos légales
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="stats-tab" data-bs-toggle="tab"
                                                data-bs-target="#stats" type="button" role="tab">
                                                <i class="fa fa-bar-chart me-2"></i>Statistiques
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- CONTENU DES ONGLETS -->
                                    <div class="tab-content" id="plateformeFormTabsContent">

                                        <!-- ONGLET 1: GÉNÉRAL -->
                                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-tag me-1 text-primary"></i>Nom de la plateforme
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('nom') is-invalid @enderror"
                                                        name="nom" value="{{ old('nom', $plateforme->nom ?? '') }}"
                                                        placeholder="SchoolApp RDC" required>
                                                    @error('nom')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-certificate me-1 text-primary"></i>Sigle
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('sigle') is-invalid @enderror"
                                                        name="sigle"
                                                        value="{{ old('sigle', $plateforme->sigle ?? '') }}"
                                                        placeholder="SARDC">
                                                    @error('sigle')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-quote-right me-1 text-primary"></i>Slogan
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('slogan') is-invalid @enderror"
                                                        name="slogan"
                                                        value="{{ old('slogan', $plateforme->slogan ?? '') }}"
                                                        placeholder="La référence de l'éducation en RDC">
                                                    @error('slogan')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-align-left me-1 text-primary"></i>Description
                                                    </label>
                                                    <textarea class="form-control @error('description') is-invalid @enderror" name="description" rows="4"
                                                        placeholder="Description détaillée de votre plateforme...">{{ old('description', $plateforme->description ?? '') }}</textarea>
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 2: MÉDIAS (AVEC PRÉVISUALISATION) -->
                                        <div class="tab-pane fade" id="medias" role="tabpanel">
                                            <div class="row">
                                                <!-- LOGO -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold d-block">
                                                        <i class="fa fa-image me-1 text-primary"></i>Logo de la plateforme
                                                    </label>
                                                    <div class="text-center border rounded p-3 bg-light">
                                                        <!-- PRÉVISUALISATION DU LOGO -->
                                                        <div id="logo-preview-container" class="mb-3">
                                                            @if (isset($plateforme) && $plateforme->logo_url)
                                                                <img src="{{ asset($plateforme->logo_url) }}"
                                                                    id="logo-preview" alt="Logo actuel"
                                                                    class="img-thumbnail"
                                                                    style="max-height: 120px; max-width: 100%;">
                                                            @else
                                                                <img src="https://via.placeholder.com/120x120?text=Logo"
                                                                    id="logo-preview" alt="Aperçu logo"
                                                                    class="img-thumbnail"
                                                                    style="max-height: 120px; max-width: 100%; display: none;">
                                                                <div id="logo-placeholder" class="text-muted">
                                                                    <i class="fa fa-image fs-40"></i>
                                                                    <p class="mb-0 mt-2">Aucun logo</p>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <input type="file"
                                                            class="form-control @error('logo') is-invalid @enderror"
                                                            name="logo" id="logo-input"
                                                            accept="image/jpeg,image/png,image/jpg,image/gif,image/svg+xml">
                                                        <small class="text-muted d-block mt-2">Formats: JPG, PNG, GIF, SVG.
                                                            Max: 2Mo</small>

                                                        @if (isset($plateforme) && $plateforme->logo_url)
                                                            <div class="mt-2">
                                                                <label class="text-info">
                                                                    <input type="checkbox" name="remove_logo"
                                                                        value="1">
                                                                    <i class="fa fa-trash me-1"></i>Supprimer le logo
                                                                    actuel
                                                                </label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @error('logo')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- BANNIÈRE -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold d-block">
                                                        <i class="fa fa-image me-1 text-primary"></i>Bannière
                                                    </label>
                                                    <div class="text-center border rounded p-3 bg-light">
                                                        <!-- PRÉVISUALISATION DE LA BANNIÈRE -->
                                                        <div id="banner-preview-container" class="mb-3">
                                                            @if (isset($plateforme) && $plateforme->banner_url)
                                                                <img src="{{ asset($plateforme->banner_url) }}"
                                                                    id="banner-preview" alt="Bannière actuelle"
                                                                    class="img-thumbnail"
                                                                    style="max-height: 100px; width: 100%; object-fit: cover;">
                                                            @else
                                                                <img src="https://via.placeholder.com/300x100?text=Bannière"
                                                                    id="banner-preview" alt="Aperçu bannière"
                                                                    class="img-thumbnail"
                                                                    style="max-height: 100px; width: 100%; object-fit: cover; display: none;">
                                                                <div id="banner-placeholder" class="text-muted">
                                                                    <i class="fa fa-image fs-40"></i>
                                                                    <p class="mb-0 mt-2">Aucune bannière</p>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <input type="file"
                                                            class="form-control @error('banner') is-invalid @enderror"
                                                            name="banner" id="banner-input"
                                                            accept="image/jpeg,image/png,image/jpg">
                                                        <small class="text-muted d-block mt-2">Format recommandé:
                                                            1920x400px. Max: 2Mo</small>

                                                        @if (isset($plateforme) && $plateforme->banner_url)
                                                            <div class="mt-2">
                                                                <label class="text-info">
                                                                    <input type="checkbox" name="remove_banner"
                                                                        value="1">
                                                                    <i class="fa fa-trash me-1"></i>Supprimer la bannière
                                                                    actuelle
                                                                </label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @error('banner')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <!-- FAVICON -->
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold d-block">
                                                        <i class="fa fa-heart me-1 text-primary"></i>Favicon
                                                    </label>
                                                    <div class="text-center border rounded p-3 bg-light">
                                                        <!-- PRÉVISUALISATION DU FAVICON -->
                                                        <div id="favicon-preview-container"
                                                            class="mb-3 d-flex align-items-center justify-content-center">
                                                            @if (isset($plateforme) && $plateforme->favicon_url)
                                                                <img src="{{ asset($plateforme->favicon_url) }}"
                                                                    id="favicon-preview" alt="Favicon actuel"
                                                                    style="height: 48px; width: 48px; object-fit: contain;">
                                                            @else
                                                                <img src="https://via.placeholder.com/48x48?text=Favicon"
                                                                    id="favicon-preview" alt="Aperçu favicon"
                                                                    style="height: 48px; width: 48px; object-fit: contain; display: none;">
                                                                <div id="favicon-placeholder" class="text-muted">
                                                                    <i class="fa fa-heart fs-32"></i>
                                                                    <p class="mb-0 mt-2">Aucun favicon</p>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <input type="file"
                                                            class="form-control @error('favicon') is-invalid @enderror"
                                                            name="favicon" id="favicon-input"
                                                            accept="image/x-icon,image/png">
                                                        <small class="text-muted d-block mt-2">Formats: ICO, PNG. Max:
                                                            1Mo</small>

                                                        @if (isset($plateforme) && $plateforme->favicon_url)
                                                            <div class="mt-2">
                                                                <label class="text-info">
                                                                    <input type="checkbox" name="remove_favicon"
                                                                        value="1">
                                                                    <i class="fa fa-trash me-1"></i>Supprimer le favicon
                                                                    actuel
                                                                </label>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @error('favicon')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 3: CONTACT -->
                                        <div class="tab-pane fade" id="contact" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-envelope me-1 text-primary"></i>Email de contact
                                                    </label>
                                                    <input type="email"
                                                        class="form-control @error('email_contact') is-invalid @enderror"
                                                        name="email_contact"
                                                        value="{{ old('email_contact', $plateforme->email_contact ?? '') }}"
                                                        placeholder="contact@schoolapp.cd">
                                                    @error('email_contact')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-headset me-1 text-primary"></i>Email de support
                                                    </label>
                                                    <input type="email"
                                                        class="form-control @error('email_support') is-invalid @enderror"
                                                        name="email_support"
                                                        value="{{ old('email_support', $plateforme->email_support ?? '') }}"
                                                        placeholder="support@schoolapp.cd">
                                                    @error('email_support')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-phone me-1 text-primary"></i>Téléphone
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('telephone') is-invalid @enderror"
                                                        name="telephone"
                                                        value="{{ old('telephone', $plateforme->telephone ?? '') }}"
                                                        placeholder="+243 81 234 5678">
                                                    @error('telephone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-whatsapp me-1 text-success"></i>WhatsApp
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('telephone_whatsapp') is-invalid @enderror"
                                                        name="telephone_whatsapp"
                                                        value="{{ old('telephone_whatsapp', $plateforme->telephone_whatsapp ?? '') }}"
                                                        placeholder="+243 89 876 5432">
                                                    @error('telephone_whatsapp')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-map-marker me-1 text-primary"></i>Adresse
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('adresse') is-invalid @enderror"
                                                        name="adresse"
                                                        value="{{ old('adresse', $plateforme->adresse ?? '') }}"
                                                        placeholder="123 Avenue de l'Université">
                                                    @error('adresse')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-building me-1 text-primary"></i>Ville
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('ville') is-invalid @enderror"
                                                        name="ville"
                                                        value="{{ old('ville', $plateforme->ville ?? '') }}"
                                                        placeholder="Kinshasa">
                                                    @error('ville')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-globe me-1 text-primary"></i>Pays
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('pays') is-invalid @enderror"
                                                        name="pays"
                                                        value="{{ old('pays', $plateforme->pays ?? 'République Démocratique du Congo') }}"
                                                        placeholder="RDC">
                                                    @error('pays')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 4: RÉSEAUX SOCIAUX -->
                                        <div class="tab-pane fade" id="social" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-globe me-1 text-primary"></i>Site web
                                                    </label>
                                                    <input type="url"
                                                        class="form-control @error('site_web') is-invalid @enderror"
                                                        name="site_web"
                                                        value="{{ old('site_web', $plateforme->site_web ?? '') }}"
                                                        placeholder="https://www.schoolapp.cd">
                                                    @error('site_web')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-facebook-square text-primary me-1"></i>Facebook
                                                    </label>
                                                    <input type="url"
                                                        class="form-control @error('facebook_url') is-invalid @enderror"
                                                        name="facebook_url"
                                                        value="{{ old('facebook_url', $plateforme->facebook_url ?? '') }}"
                                                        placeholder="https://facebook.com/schoolapp">
                                                    @error('facebook_url')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-twitter-square text-info me-1"></i>Twitter/X
                                                    </label>
                                                    <input type="url"
                                                        class="form-control @error('twitter_url') is-invalid @enderror"
                                                        name="twitter_url"
                                                        value="{{ old('twitter_url', $plateforme->twitter_url ?? '') }}"
                                                        placeholder="https://twitter.com/schoolapp">
                                                    @error('twitter_url')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-linkedin-square text-primary me-1"></i>LinkedIn
                                                    </label>
                                                    <input type="url"
                                                        class="form-control @error('linkedin_url') is-invalid @enderror"
                                                        name="linkedin_url"
                                                        value="{{ old('linkedin_url', $plateforme->linkedin_url ?? '') }}"
                                                        placeholder="https://linkedin.com/company/schoolapp">
                                                    @error('linkedin_url')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-whatsapp text-success me-1"></i>WhatsApp
                                                    </label>
                                                    <input type="url"
                                                        class="form-control @error('whatsapp_url') is-invalid @enderror"
                                                        name="whatsapp_url"
                                                        value="{{ old('whatsapp_url', $plateforme->whatsapp_url ?? '') }}"
                                                        placeholder="https://wa.me/243812345678">
                                                    @error('whatsapp_url')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 5: INFORMATIONS LÉGALES -->
                                        <div class="tab-pane fade" id="legal" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-file-text me-1 text-primary"></i>Numéro RCCM
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('numero_rc') is-invalid @enderror"
                                                        name="numero_rc"
                                                        value="{{ old('numero_rc', $plateforme->numero_rc ?? '') }}"
                                                        placeholder="RC/KIN/123456">
                                                    @error('numero_rc')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-id-card me-1 text-primary"></i>N° Identification
                                                        nationale
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('numero_id_national') is-invalid @enderror"
                                                        name="numero_id_national"
                                                        value="{{ old('numero_id_national', $plateforme->numero_id_national ?? '') }}"
                                                        placeholder="ID-NAT-789012">
                                                    @error('numero_id_national')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-calendar me-1 text-primary"></i>Année de création
                                                    </label>
                                                    <input type="number"
                                                        class="form-control @error('annee_creation') is-invalid @enderror"
                                                        name="annee_creation"
                                                        value="{{ old('annee_creation', $plateforme->annee_creation ?? '') }}"
                                                        placeholder="2024" min="1900" max="{{ date('Y') }}">
                                                    @error('annee_creation')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 6: STATISTIQUES PUBLIQUES -->
                                        <div class="tab-pane fade" id="stats" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-building me-1 text-primary"></i>Nombre d'écoles à
                                                        afficher
                                                    </label>
                                                    <input type="number"
                                                        class="form-control @error('nb_ecoles_public') is-invalid @enderror"
                                                        name="nb_ecoles_public"
                                                        value="{{ old('nb_ecoles_public', $plateforme->nb_ecoles_public ?? 0) }}"
                                                        min="0" step="1">
                                                    @error('nb_ecoles_public')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="fa fa-users me-1 text-primary"></i>Nombre d'élèves à
                                                        afficher
                                                    </label>
                                                    <input type="number"
                                                        class="form-control @error('nb_eleves_public') is-invalid @enderror"
                                                        name="nb_eleves_public"
                                                        value="{{ old('nb_eleves_public', $plateforme->nb_eleves_public ?? 0) }}"
                                                        min="0" step="1">
                                                    @error('nb_eleves_public')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-12">
                                                    <div class="alert alert-info">
                                                        <i class="fa fa-info-circle me-2"></i>
                                                        Ces statistiques seront affichées sur la page d'accueil publique
                                                        pour mettre en valeur votre plateforme.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- BOUTONS D'ACTION -->
                                    <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                                        <a href="{{ route('dashboard.super-admin.plateforme.index') }}"
                                            class="btn btn-secondary">
                                            <i class="fa fa-times me-2"></i>Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-save me-2"></i>
                                            {{ $plateforme ? 'Mettre à jour' : 'Créer la plateforme' }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // PRÉVISUALISATION DU LOGO
            // ==========================================
            const logoInput = document.getElementById('logo-input');
            const logoPreview = document.getElementById('logo-preview');
            const logoPlaceholder = document.getElementById('logo-placeholder');

            if (logoInput) {
                logoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            logoPreview.src = e.target.result;
                            logoPreview.style.display = 'inline-block';
                            if (logoPlaceholder) logoPlaceholder.style.display = 'none';
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }

            // ==========================================
            // PRÉVISUALISATION DE LA BANNIÈRE
            // ==========================================
            const bannerInput = document.getElementById('banner-input');
            const bannerPreview = document.getElementById('banner-preview');
            const bannerPlaceholder = document.getElementById('banner-placeholder');

            if (bannerInput) {
                bannerInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            bannerPreview.src = e.target.result;
                            bannerPreview.style.display = 'inline-block';
                            if (bannerPlaceholder) bannerPlaceholder.style.display = 'none';
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }

            // ==========================================
            // PRÉVISUALISATION DU FAVICON
            // ==========================================
            const faviconInput = document.getElementById('favicon-input');
            const faviconPreview = document.getElementById('favicon-preview');
            const faviconPlaceholder = document.getElementById('favicon-placeholder');

            if (faviconInput) {
                faviconInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            faviconPreview.src = e.target.result;
                            faviconPreview.style.display = 'inline-block';
                            if (faviconPlaceholder) faviconPlaceholder.style.display = 'none';
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        .nav-tabs .nav-link {
            color: #6c757d;
            font-weight: 500;
            border: none;
            border-bottom: 2px solid transparent;
            padding: 0.75rem 1.25rem;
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

        .nav-tabs .nav-link i {
            font-size: 1rem;
        }

        .form-label {
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .img-thumbnail {
            border-radius: 8px;
            padding: 0.25rem;
        }

        .alert {
            border-radius: 8px;
        }

        /* Styles pour la prévisualisation */
        #logo-preview-container,
        #banner-preview-container,
        #favicon-preview-container {
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .border.rounded.p-3.bg-light {
            transition: all 0.3s ease;
        }

        .border.rounded.p-3.bg-light:hover {
            border-color: #3454d1 !important;
            box-shadow: 0 0 10px rgba(52, 84, 209, 0.2);
        }
    </style>
@endpush
