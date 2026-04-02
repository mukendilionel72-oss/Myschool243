@extends('base-super-admin')

@section('title')
    {{ isset($etablissement) ? 'Modifier' : 'Créer' }} un établissement - {{ $plateforme->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
<main class="nxl-container">
    <div class="nxl-content">
        <!-- [ page-header ] start -->
        <div class="page-header">
            <div class="page-header-left d-flex align-items-center">
                <div class="page-header-title">
                    <h5 class="m-b-10">{{ isset($etablissement) ? 'Modifier' : 'Créer' }} un établissement</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.super-admin.etablissements.index') }}">Établissements</a></li>
                    <li class="breadcrumb-item">{{ isset($etablissement) ? 'Modifier' : 'Créer' }}</li>
                </ul>
            </div>
            <div class="page-header-right ms-auto">
                <div class="page-header-right-items">
                    <a href="{{ route('dashboard.super-admin.etablissements.index') }}" class="btn btn-outline-secondary">
                        <i class="feather-arrow-left me-2"></i>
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
                                <i class="feather-building me-2"></i>
                                {{ isset($etablissement) ? 'Modifier' : 'Nouvel' }} établissement
                            </h5>
                        </div>

                        <div class="card-body">
                            <form id="etablissementForm" action="{{ isset($etablissement) ? route('dashboard.super-admin.etablissements.update', $etablissement->id) : route('dashboard.super-admin.etablissements.store') }}" 
                                  method="POST" 
                                  enctype="multipart/form-data">
                                @csrf
                                
                                <!-- ✅ AJOUT : Champ caché pour l'ID de la demande -->
                                @if(isset($demande) && $demande->id)
                                    <input type="hidden" name="demande_id" value="{{ $demande->id }}">
                                @endif
                                
                                @if(isset($etablissement))
                                    @method('PUT')
                                @endif

                                <!-- NAVIGATION PAR ONGLETS HORIZONTAUX -->
                                <ul class="nav nav-tabs mb-4" id="etablissementFormTabs" role="tablist">
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                                            <i class="feather-info me-2"></i>Informations générales
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="contact-tab" data-bs-toggle="tab" data-bs-target="#contact" type="button" role="tab">
                                            <i class="feather-phone me-2"></i>Contact & Adresse
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="admin-tab" data-bs-toggle="tab" data-bs-target="#admin" type="button" role="tab">
                                            <i class="feather-user me-2"></i>Administrateur
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="plan-tab" data-bs-toggle="tab" data-bs-target="#plan" type="button" role="tab">
                                            <i class="feather-cube me-2"></i>Plan & Souscription
                                        </button>
                                    </li>
                                    <li class="nav-item" role="presentation">
                                        <button class="nav-link" id="documents-tab" data-bs-toggle="tab" data-bs-target="#documents" type="button" role="tab">
                                            <i class="feather-file-text me-2"></i>Documents
                                        </button>
                                    </li>
                                </ul>

                                <!-- CONTENU DES ONGLETS -->
                                <div class="tab-content" id="etablissementFormTabsContent">
                                    
                                    <!-- ONGLET 1: INFORMATIONS GÉNÉRALES -->
                                    <div class="tab-pane fade show active" id="info" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-8 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-home me-1 text-primary"></i>Nom de l'établissement <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('nom') is-invalid @enderror" 
                                                       name="nom" 
                                                       id="nom"
                                                       value="{{ old('nom', $etablissement->nom ?? $demandeData['nom'] ?? '') }}"
                                                       placeholder="Ex: Complexe Scolaire la Renaissance"
                                                       required>
                                                @error('nom')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-tag me-1 text-primary"></i>Sigle
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('sigle') is-invalid @enderror" 
                                                       name="sigle" 
                                                       id="sigle"
                                                       value="{{ old('sigle', $etablissement->sigle ?? $demandeData['sigle'] ?? '') }}"
                                                       placeholder="Ex: CSR">
                                                @error('sigle')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-bookmark me-1 text-primary"></i>Type d'établissement <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-select @error('type') is-invalid @enderror" name="type" id="type" required>
                                                    <option value="">Sélectionner un type</option>
                                                    @foreach($typesEtablissement as $type)
                                                        <option value="{{ $type }}" {{ old('type', $etablissement->type ?? $demandeData['type'] ?? '') == $type ? 'selected' : '' }}>
                                                            {{ ucfirst($type) }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('type')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-hash me-1 text-primary"></i>Numéro d'agrément
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('numero_agrement') is-invalid @enderror" 
                                                       name="numero_agrement" 
                                                       id="numero_agrement"
                                                       value="{{ old('numero_agrement', $etablissement->numero_agrement ?? $demandeData['numero_agrement'] ?? '') }}"
                                                       placeholder="Ex: MINESU/AGR/001/2024">
                                                @error('numero_agrement')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-calendar me-1 text-primary"></i>Date de création
                                                </label>
                                                <input type="date" 
                                                       class="form-control @error('date_creation_etablissement') is-invalid @enderror" 
                                                       name="date_creation_etablissement" 
                                                       id="date_creation_etablissement"
                                                       value="{{ old('date_creation_etablissement', isset($etablissement) && $etablissement->date_creation_etablissement ? $etablissement->date_creation_etablissement->format('Y-m-d') : '') }}">
                                                @error('date_creation_etablissement')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-flag me-1 text-primary"></i>Devise de base
                                                </label>
                                                <select class="form-select @error('devise_base_id') is-invalid @enderror" name="devise_base_id" id="devise_base_id">
                                                    <option value="">Sélectionner une devise</option>
                                                    @foreach($devises as $devise)
                                                        <option value="{{ $devise->id }}" {{ old('devise_base_id', $etablissement->devise_base_id ?? 1) == $devise->id ? 'selected' : '' }}>
                                                            {{ $devise->code }} ({{ $devise->nom }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('devise_base_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ONGLET 2: CONTACT & ADRESSE -->
                                    <div class="tab-pane fade" id="contact" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-phone me-1 text-primary"></i>Téléphone <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('telephone') is-invalid @enderror" 
                                                       name="telephone" 
                                                       id="telephone"
                                                       value="{{ old('telephone', $etablissement->telephone ?? $demandeData['telephone'] ?? '') }}"
                                                       placeholder="+243 81 234 5678"
                                                       required>
                                                @error('telephone')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-mail me-1 text-primary"></i>Email <span class="text-danger">*</span>
                                                </label>
                                                <input type="email" 
                                                       class="form-control @error('email') is-invalid @enderror" 
                                                       name="email" 
                                                       id="email"
                                                       value="{{ old('email', $etablissement->email ?? $demandeData['email'] ?? '') }}"
                                                       placeholder="contact@etablissement.cd"
                                                       required>
                                                @error('email')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-12 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-map-pin me-1 text-primary"></i>Adresse
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('adresse') is-invalid @enderror" 
                                                       name="adresse" 
                                                       id="adresse"
                                                       value="{{ old('adresse', $etablissement->adresse ?? $demandeData['adresse'] ?? '') }}"
                                                       placeholder="123 Avenue de l'Indépendance">
                                                @error('adresse')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-home me-1 text-primary"></i>Commune
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('commune') is-invalid @enderror" 
                                                       name="commune" 
                                                       id="commune"
                                                       value="{{ old('commune', $etablissement->commune ?? $demandeData['commune'] ?? '') }}"
                                                       placeholder="Gombe">
                                                @error('commune')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-home me-1 text-primary"></i>Quartier
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('quartier') is-invalid @enderror" 
                                                       name="quartier" 
                                                       id="quartier"
                                                       value="{{ old('quartier', $etablissement->quartier ?? '') }}"
                                                       placeholder="Golf">
                                                @error('quartier')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-4 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-map me-1 text-primary"></i>Ville <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('ville') is-invalid @enderror" 
                                                       name="ville" 
                                                       id="ville"
                                                       value="{{ old('ville', $etablissement->ville ?? $demandeData['ville'] ?? 'Kinshasa') }}"
                                                       placeholder="Kinshasa"
                                                       required>
                                                @error('ville')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ONGLET 3: ADMINISTRATEUR -->
                                    <div class="tab-pane fade" id="admin" role="tabpanel">
                                        @if(!isset($etablissement))
                                        <!-- En création, on peut créer un nouvel admin -->
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-user me-1 text-primary"></i>Nom complet de l'admin <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('nom_admin') is-invalid @enderror" 
                                                       name="nom_admin" 
                                                       id="nom_admin"
                                                       value="{{ old('nom_admin', $demandeData['nom_admin'] ?? '') }}"
                                                       placeholder="Jean Pierre Mukendi"
                                                       required>
                                                @error('nom_admin')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-mail me-1 text-primary"></i>Email admin <span class="text-danger">*</span>
                                                </label>
                                                <input type="email" 
                                                       class="form-control @error('email_admin') is-invalid @enderror" 
                                                       name="email_admin" 
                                                       id="email_admin"
                                                       value="{{ old('email_admin', $demandeData['email_admin'] ?? '') }}"
                                                       placeholder="admin@etablissement.cd"
                                                       required>
                                                @error('email_admin')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-phone me-1 text-primary"></i>Téléphone admin <span class="text-danger">*</span>
                                                </label>
                                                <input type="text" 
                                                       class="form-control @error('telephone_admin') is-invalid @enderror" 
                                                       name="telephone_admin" 
                                                       id="telephone_admin"
                                                       value="{{ old('telephone_admin', $demandeData['telephone_admin'] ?? '') }}"
                                                       placeholder="+243 81 234 5678"
                                                       required>
                                                @error('telephone_admin')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-lock me-1 text-primary"></i>Mot de passe <span class="text-danger">*</span>
                                                </label>
                                                <div class="input-group">
                                                    <input type="password" 
                                                           class="form-control @error('password') is-invalid @enderror" 
                                                           name="password" 
                                                           id="password"
                                                           placeholder="••••••••"
                                                           required>
                                                    <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                                        <i class="feather-eye"></i>
                                                    </button>
                                                </div>
                                                @error('password')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                                <small class="text-muted">Minimum 6 caractères</small>
                                            </div>
                                        </div>
                                        @else
                                        <!-- En édition, on affiche l'admin existant -->
                                        <div class="alert alert-info">
                                            <i class="feather-info-circle me-2"></i>
                                            Pour modifier l'administrateur, allez dans la section <strong>Utilisateurs</strong>.
                                        </div>
                                        @endif
                                    </div>

                                    <!-- ONGLET 4: PLAN & SOUSCRIPTION -->
                                    <div class="tab-pane fade" id="plan" role="tabpanel">
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-cube me-1 text-primary"></i>Plan d'abonnement <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-select @error('plan_id') is-invalid @enderror" 
                                                        name="plan_id" 
                                                        id="planSelect"
                                                        required>
                                                    <option value="">Sélectionner un plan</option>
                                                    @foreach($plans as $plan)
                                                        <option value="{{ $plan->id }}" 
                                                                data-mensuel="{{ $plan->prix_mensuel }}"
                                                                data-annuel="{{ $plan->prix_annuel }}"
                                                                data-essai="{{ $plan->periode_essai_jours }}"
                                                                {{ old('plan_id', $etablissement->souscription->plan_id ?? $demandeData['plan_id'] ?? '') == $plan->id ? 'selected' : '' }}>
                                                            {{ $plan->nom_plan }} - {{ number_format($plan->prix_mensuel, 0, ',', ' ') }} {{ $plan->devise->code ?? 'CDF' }}/mois
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('plan_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-semibold">
                                                    <i class="feather-credit-card me-1 text-primary"></i>Mode de paiement <span class="text-danger">*</span>
                                                </label>
                                                <select class="form-select @error('mode_paiement') is-invalid @enderror" name="mode_paiement" id="mode_paiement" required>
                                                    <option value="">Sélectionner</option>
                                                    <option value="mensuel" {{ old('mode_paiement', $etablissement->souscription->mode_paiement ?? '') == 'mensuel' ? 'selected' : '' }}>Mensuel</option>
                                                    <option value="annuel" {{ old('mode_paiement', $etablissement->souscription->mode_paiement ?? '') == 'annuel' ? 'selected' : '' }}>Annuel (économisez 20%)</option>
                                                </select>
                                                @error('mode_paiement')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-12 mb-3" id="periodeEssaiInfo" style="display: none;">
                                                <div class="alert alert-info">
                                                    <i class="feather-clock me-2"></i>
                                                    <span id="essaiMessage"></span>
                                                </div>
                                            </div>

                                            <div class="col-md-12 mb-3">
                                                <div class="card bg-light">
                                                    <div class="card-body">
                                                        <h6 class="fw-bold mb-3">Récapitulatif des prix</h6>
                                                        <div class="row">
                                                            <div class="col-md-6">
                                                                <p class="mb-1">Prix mensuel: <strong id="prixMensuel">-</strong></p>
                                                                <p class="mb-1">Prix annuel: <strong id="prixAnnuel">-</strong></p>
                                                            </div>
                                                            <div class="col-md-6">
                                                                <p class="mb-1">Économie annuelle: <strong id="economieAnnuelle">-</strong></p>
                                                                <p class="mb-1">Période d'essai: <strong id="periodeEssai">-</strong></p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- ONGLET 5: DOCUMENTS (Logo, Agrément, Statuts) -->
                                    <div class="tab-pane fade" id="documents" role="tabpanel">
                                        <div class="row">
                                            <!-- Logo -->
                                            <div class="col-md-4 mb-3">
                                                <div class="card h-100">
                                                    <div class="card-header bg-light py-2">
                                                        <h6 class="mb-0 fw-semibold">
                                                            <i class="feather-image text-primary me-2"></i>Logo
                                                            <span class="badge bg-soft-secondary text-secondary ms-2">Optionnel</span>
                                                        </h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Affichage du logo existant -->
                                                        @if(isset($etablissement) && $etablissement->logo_url)
                                                            <div class="mb-3 text-center" id="current-logo-container">
                                                                <img src="{{ asset($etablissement->logo_url) }}" 
                                                                     alt="Logo actuel" 
                                                                     class="img-thumbnail" 
                                                                     style="max-height: 80px; cursor: pointer;"
                                                                     onclick="window.open('{{ asset($etablissement->logo_url) }}', '_blank')"
                                                                     title="Cliquer pour agrandir">
                                                                <p class="text-muted small mt-1">Logo actuel</p>
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" name="remove_logo" id="removeLogo" value="1">
                                                                    <label class="form-check-label small" for="removeLogo">
                                                                        Supprimer ce logo
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Upload nouveau logo -->
                                                        <div class="text-center mb-2">
                                                            <label for="logoInput" class="btn btn-outline-primary btn-sm">
                                                                <i class="feather-upload me-1"></i>Choisir un fichier
                                                            </label>
                                                            <input type="file" 
                                                                   class="d-none" 
                                                                   name="logo" 
                                                                   id="logoInput"
                                                                   accept="image/jpeg,image/png,image/jpg,image/svg+xml">
                                                        </div>
                                                        
                                                        <!-- Prévisualisation du nouveau logo -->
                                                        <div id="logo-preview-container" class="text-center mt-2" style="display: none;">
                                                            <img id="logo-preview" src="#" alt="Aperçu" class="img-thumbnail" style="max-height: 80px; cursor: pointer;" onclick="window.open($('#logo-preview').attr('src'), '_blank')">
                                                            <p class="text-muted small mt-1">Nouveau logo</p>
                                                            <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeNewLogo()">
                                                                <i class="feather-x"></i> Annuler
                                                            </button>
                                                        </div>
                                                        
                                                        <small class="text-muted d-block text-center">
                                                            <i class="feather-info me-1"></i>JPG, PNG, SVG. Max: 2Mo
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Agrément -->
                                            <div class="col-md-4 mb-3">
                                                <div class="card h-100">
                                                    <div class="card-header bg-light py-2">
                                                        <h6 class="mb-0 fw-semibold">
                                                            <i class="feather-file-text text-danger me-2"></i>Agrément
                                                            <span class="badge bg-soft-secondary text-secondary ms-2">Optionnel</span>
                                                        </h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Affichage de l'agrément existant -->
                                                        @if(isset($etablissement) && $etablissement->agrement_path)
                                                            <div class="mb-3 text-center" id="current-agrement-container">
                                                                <i class="feather-file-text text-danger fs-40" style="cursor: pointer;" onclick="window.open('{{ route('dashboard.super-admin.etablissements.demandes.download-agrement', $etablissement->id) }}', '_blank')" title="Cliquer pour voir"></i>
                                                                <p class="small text-muted mt-1 mb-2">{{ basename($etablissement->agrement_path) }}</p>
                                                                <a href="{{ route('dashboard.super-admin.etablissements.demandes.download-agrement', $etablissement->id) }}" 
                                                                   class="btn btn-sm btn-outline-primary me-1" target="_blank">
                                                                    <i class="feather-eye"></i> Voir
                                                                </a>
                                                                <div class="form-check d-inline-block ms-2">
                                                                    <input class="form-check-input" type="checkbox" name="remove_agrement" id="removeAgrement" value="1">
                                                                    <label class="form-check-label small" for="removeAgrement">
                                                                        Supprimer
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Upload nouvel agrément -->
                                                        <div class="text-center mb-2">
                                                            <label for="agrementInput" class="btn btn-outline-danger btn-sm">
                                                                <i class="feather-upload me-1"></i>Choisir un PDF
                                                            </label>
                                                            <input type="file" 
                                                                   class="d-none" 
                                                                   name="agrement" 
                                                                   id="agrementInput"
                                                                   accept=".pdf">
                                                        </div>
                                                        
                                                        <!-- Information nouvel agrément -->
                                                        <div id="agrement-info" class="text-center mt-2" style="display: none;">
                                                            <i class="feather-file-text text-danger"></i>
                                                            <p class="small text-muted mt-1 mb-0" id="agrementFileName"></p>
                                                            <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeNewAgrement()">
                                                                <i class="feather-x"></i> Annuler
                                                            </button>
                                                        </div>
                                                        
                                                        <small class="text-muted d-block text-center">
                                                            <i class="feather-info me-1"></i>PDF uniquement. Max: 2Mo
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Statuts -->
                                            <div class="col-md-4 mb-3">
                                                <div class="card h-100">
                                                    <div class="card-header bg-light py-2">
                                                        <h6 class="mb-0 fw-semibold">
                                                            <i class="feather-file-text text-success me-2"></i>Statuts
                                                            <span class="badge bg-soft-secondary text-secondary ms-2">Optionnel</span>
                                                        </h6>
                                                    </div>
                                                    <div class="card-body">
                                                        <!-- Affichage des statuts existants -->
                                                        @if(isset($etablissement) && $etablissement->statuts_path)
                                                            <div class="mb-3 text-center" id="current-statuts-container">
                                                                <i class="feather-file-text text-success fs-40" style="cursor: pointer;" onclick="window.open('{{ route('dashboard.super-admin.etablissements.demandes.download-statuts', $etablissement->id) }}', '_blank')" title="Cliquer pour voir"></i>
                                                                <p class="small text-muted mt-1 mb-2">{{ basename($etablissement->statuts_path) }}</p>
                                                                <a href="{{ route('dashboard.super-admin.etablissements.demandes.download-statuts', $etablissement->id) }}" 
                                                                   class="btn btn-sm btn-outline-primary me-1" target="_blank">
                                                                    <i class="feather-eye"></i> Voir
                                                                </a>
                                                                <div class="form-check d-inline-block ms-2">
                                                                    <input class="form-check-input" type="checkbox" name="remove_statuts" id="removeStatuts" value="1">
                                                                    <label class="form-check-label small" for="removeStatuts">
                                                                        Supprimer
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endif
                                                        
                                                        <!-- Upload nouveaux statuts -->
                                                        <div class="text-center mb-2">
                                                            <label for="statutsInput" class="btn btn-outline-success btn-sm">
                                                                <i class="feather-upload me-1"></i>Choisir un PDF
                                                            </label>
                                                            <input type="file" 
                                                                   class="d-none" 
                                                                   name="statuts" 
                                                                   id="statutsInput"
                                                                   accept=".pdf">
                                                        </div>
                                                        
                                                        <!-- Information nouveaux statuts -->
                                                        <div id="statuts-info" class="text-center mt-2" style="display: none;">
                                                            <i class="feather-file-text text-success"></i>
                                                            <p class="small text-muted mt-1 mb-0" id="statutsFileName"></p>
                                                            <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeNewStatuts()">
                                                                <i class="feather-x"></i> Annuler
                                                            </button>
                                                        </div>
                                                        
                                                        <small class="text-muted d-block text-center">
                                                            <i class="feather-info me-1"></i>PDF uniquement. Max: 2Mo
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Statut de l'établissement -->
                                        <div class="row mt-3">
                                            <div class="col-md-12">
                                                <div class="card">
                                                    <div class="card-body">
                                                        <label class="form-label fw-semibold">
                                                            <i class="feather-check-circle me-1 text-success"></i>Statut de l'établissement
                                                        </label>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" 
                                                                   name="active" 
                                                                   id="activeSwitch" 
                                                                   value="1"
                                                                   {{ old('active', $etablissement->active ?? true) ? 'checked' : '' }}>
                                                            <label class="form-check-label" for="activeSwitch">
                                                                {{ old('active', $etablissement->active ?? true) ? 'Actif' : 'Inactif' }}
                                                            </label>
                                                        </div>
                                                        <small class="text-muted d-block mt-2">
                                                            <i class="feather-info me-1"></i>
                                                            Décochez pour désactiver temporairement l'établissement
                                                        </small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- BOUTONS D'ACTION -->
                                <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                                    <a href="{{ route('dashboard.super-admin.etablissements.index') }}" class="btn btn-secondary">
                                        <i class="feather-x me-2"></i>Annuler
                                    </a>
                                    <button type="submit" class="btn btn-primary" id="submitBtn">
                                        <i class="feather-save me-2"></i>
                                        {{ isset($etablissement) ? 'Mettre à jour' : 'Créer l\'établissement' }}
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
        font-weight: 500;
    }
    
    .img-thumbnail {
        border-radius: 8px;
        padding: 0.25rem;
        transition: transform 0.2s;
    }
    
    .img-thumbnail:hover {
        transform: scale(1.05);
        cursor: pointer;
    }
    
    .card.bg-light {
        background-color: #f8f9fa;
        border: 1px solid #e9ecef;
    }
    
    .card .card-header {
        background-color: #f8f9fa;
        border-bottom: 1px solid #e9ecef;
    }
    
    #logo-preview-container,
    #agrement-info,
    #statuts-info {
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary i.fa-image {
        color: #0d6efd;
    }
    
    .btn-outline-danger i.fa-file-pdf {
        color: #dc3545;
    }
    
    .btn-outline-success i.fa-file-pdf {
        color: #198754;
    }
    
    .badge.bg-soft-secondary {
        background-color: #e9ecef;
        color: #6c757d;
    }
    
    .feather-file-text {
        transition: transform 0.2s;
    }
    
    .feather-file-text:hover {
        transform: scale(1.1);
    }
    
    /* Style pour les champs obligatoires */
    .required-field label::after {
        content: " *";
        color: #dc3545;
    }
    
    /* Animation pour les erreurs */
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .shake-animation {
        animation: shake 0.6s ease-in-out;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // ============ GESTION DES PRIX SELON LE PLAN ============
        function updatePrix() {
            const planSelect = $('#planSelect');
            const selectedOption = planSelect.find('option:selected');
            
            if (selectedOption.val()) {
                const mensuel = parseFloat(selectedOption.data('mensuel')) || 0;
                const annuel = parseFloat(selectedOption.data('annuel')) || mensuel * 12;
                const essai = parseInt(selectedOption.data('essai')) || 0;
                
                $('#prixMensuel').text(new Intl.NumberFormat('fr-CD').format(mensuel) + ' FC');
                $('#prixAnnuel').text(new Intl.NumberFormat('fr-CD').format(annuel) + ' FC');
                
                const economie = (mensuel * 12) - annuel;
                if (economie > 0) {
                    const pourcentage = Math.round((economie / (mensuel * 12)) * 100);
                    $('#economieAnnuelle').text(new Intl.NumberFormat('fr-CD').format(economie) + ' FC (' + pourcentage + '%)');
                } else {
                    $('#economieAnnuelle').text('-');
                }
                
                if (essai > 0) {
                    $('#periodeEssai').text(essai + ' jours');
                    $('#essaiMessage').text(`Ce plan inclut une période d'essai de ${essai} jours.`);
                    $('#periodeEssaiInfo').show();
                } else {
                    $('#periodeEssai').text('Aucune');
                    $('#periodeEssaiInfo').hide();
                }
            } else {
                $('#prixMensuel').text('-');
                $('#prixAnnuel').text('-');
                $('#economieAnnuelle').text('-');
                $('#periodeEssai').text('-');
                $('#periodeEssaiInfo').hide();
            }
        }

        $('#planSelect').on('change', updatePrix);
        updatePrix(); // Initialisation

        // ============ GESTION DE L'AFFICHAGE DU MOT DE PASSE ============
        window.togglePassword = function() {
            const passwordInput = $('#password');
            const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
            passwordInput.attr('type', type);
            
            const icon = $(event.currentTarget).find('i');
            if (type === 'text') {
                icon.removeClass('feather-eye').addClass('feather-eye-off');
            } else {
                icon.removeClass('feather-eye-off').addClass('feather-eye');
            }
        };

        // ============ GESTION DE LA SUPPRESSION DES DOCUMENTS ============
        $('#removeLogo').on('change', function() {
            if ($(this).is(':checked')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: 'Le logo actuel sera supprimé lors de la mise à jour.',
                    showConfirmButton: true,
                    confirmButtonColor: '#dc3545'
                });
            }
        });

        $('#removeAgrement').on('change', function() {
            if ($(this).is(':checked')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: "L'agrément actuel sera supprimé lors de la mise à jour.",
                    showConfirmButton: true,
                    confirmButtonColor: '#dc3545'
                });
            }
        });

        $('#removeStatuts').on('change', function() {
            if ($(this).is(':checked')) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Attention',
                    text: 'Les statuts actuels seront supprimés lors de la mise à jour.',
                    showConfirmButton: true,
                    confirmButtonColor: '#dc3545'
                });
            }
        });

        // ============ PRÉVISUALISATION DU LOGO ============
        $('#logoInput').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier la taille (2Mo max)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Fichier trop volumineux',
                        text: 'Le logo ne doit pas dépasser 2 Mo.'
                    });
                    $(this).val('');
                    return;
                }
                
                // Vérifier le type
                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/svg+xml'];
                if (!validTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format non supporté',
                        text: 'Formats acceptés: JPG, PNG, SVG'
                    });
                    $(this).val('');
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Cacher l'ancien logo si présent
                    $('#current-logo-container').hide();
                    
                    $('#logo-preview').attr('src', e.target.result);
                    $('#logo-preview-container').show();
                };
                reader.readAsDataURL(file);
            }
        });

        // Annuler le nouveau logo
        window.removeNewLogo = function() {
            $('#logoInput').val('');
            $('#logo-preview-container').hide();
            $('#current-logo-container').show();
        };

        // ============ AFFICHAGE NOM FICHIER AGRÉMENT ============
        $('#agrementInput').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier la taille (2Mo max)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Fichier trop volumineux',
                        text: "L'agrément ne doit pas dépasser 2 Mo."
                    });
                    $(this).val('');
                    return;
                }
                
                // Vérifier le type
                if (file.type !== 'application/pdf') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format non supporté',
                        text: 'Format accepté: PDF uniquement'
                    });
                    $(this).val('');
                    return;
                }
                
                // Cacher l'ancien fichier si présent
                $('#current-agrement-container').hide();
                
                $('#agrementFileName').text(file.name);
                $('#agrement-info').show();
            }
        });

        // Annuler le nouvel agrément
        window.removeNewAgrement = function() {
            $('#agrementInput').val('');
            $('#agrement-info').hide();
            $('#current-agrement-container').show();
        };

        // ============ AFFICHAGE NOM FICHIER STATUTS ============
        $('#statutsInput').on('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Vérifier la taille (2Mo max)
                if (file.size > 2 * 1024 * 1024) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Fichier trop volumineux',
                        text: 'Les statuts ne doivent pas dépasser 2 Mo.'
                    });
                    $(this).val('');
                    return;
                }
                
                // Vérifier le type
                if (file.type !== 'application/pdf') {
                    Swal.fire({
                        icon: 'error',
                        title: 'Format non supporté',
                        text: 'Format accepté: PDF uniquement'
                    });
                    $(this).val('');
                    return;
                }
                
                // Cacher l'ancien fichier si présent
                $('#current-statuts-container').hide();
                
                $('#statutsFileName').text(file.name);
                $('#statuts-info').show();
            }
        });

        // Annuler les nouveaux statuts
        window.removeNewStatuts = function() {
            $('#statutsInput').val('');
            $('#statuts-info').hide();
            $('#current-statuts-container').show();
        };

        // ============ FONCTION DE VALIDATION AVEC SWEETALERT ============
        function validateForm() {
            const errors = [];
            const errorFields = [];
            
            // 1. Vérifier le nom de l'établissement
            const nom = $('#nom').val();
            if (!nom || nom.trim() === '') {
                errors.push('❌ Le nom de l\'établissement est obligatoire');
                errorFields.push($('#nom'));
            }
            
            // 2. Vérifier le type d'établissement
            const type = $('#type').val();
            if (!type) {
                errors.push('❌ Le type d\'établissement est obligatoire');
                errorFields.push($('#type'));
            }
            
            // 3. Vérifier le téléphone
            const telephone = $('#telephone').val();
            if (!telephone || telephone.trim() === '') {
                errors.push('❌ Le téléphone est obligatoire');
                errorFields.push($('#telephone'));
            }
            
            // 4. Vérifier l'email
            const email = $('#email').val();
            if (!email || email.trim() === '') {
                errors.push('❌ L\'email est obligatoire');
                errorFields.push($('#email'));
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                errors.push('❌ L\'email n\'est pas valide');
                errorFields.push($('#email'));
            }
            
            // 5. Vérifier la ville
            const ville = $('#ville').val();
            if (!ville || ville.trim() === '') {
                errors.push('❌ La ville est obligatoire');
                errorFields.push($('#ville'));
            }
            
            // 6. Vérifier le plan
            const plan = $('#planSelect').val();
            if (!plan) {
                errors.push('❌ Le plan d\'abonnement est obligatoire');
                errorFields.push($('#planSelect'));
            }
            
            // 7. Vérifier le mode de paiement
            const modePaiement = $('#mode_paiement').val();
            if (!modePaiement) {
                errors.push('❌ Le mode de paiement est obligatoire');
                errorFields.push($('#mode_paiement'));
            }
            
            @if(!isset($etablissement))
            // 8. Vérifier le nom de l'admin (uniquement en création)
            const nomAdmin = $('#nom_admin').val();
            if (!nomAdmin || nomAdmin.trim() === '') {
                errors.push('❌ Le nom de l\'administrateur est obligatoire');
                errorFields.push($('#nom_admin'));
            }
            
            // 9. Vérifier l'email admin
            const emailAdmin = $('#email_admin').val();
            if (!emailAdmin || emailAdmin.trim() === '') {
                errors.push('❌ L\'email de l\'administrateur est obligatoire');
                errorFields.push($('#email_admin'));
            } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailAdmin)) {
                errors.push('❌ L\'email de l\'administrateur n\'est pas valide');
                errorFields.push($('#email_admin'));
            }
            
            // 10. Vérifier le téléphone admin
            const telephoneAdmin = $('#telephone_admin').val();
            if (!telephoneAdmin || telephoneAdmin.trim() === '') {
                errors.push('❌ Le téléphone de l\'administrateur est obligatoire');
                errorFields.push($('#telephone_admin'));
            }
            
            // 11. Vérifier le mot de passe
            const password = $('#password').val();
            if (!password || password.trim() === '') {
                errors.push('❌ Le mot de passe est obligatoire');
                errorFields.push($('#password'));
            } else if (password.length < 6) {
                errors.push('❌ Le mot de passe doit contenir au moins 6 caractères');
                errorFields.push($('#password'));
            }
            @endif

            // Si des erreurs, afficher SweetAlert et mettre en évidence les champs
            if (errors.length > 0) {
                // Mettre en évidence les champs en erreur
                $('.is-invalid').removeClass('is-invalid');
                $('.shake-animation').removeClass('shake-animation');
                
                errorFields.forEach(function(field) {
                    field.addClass('is-invalid');
                    field.closest('.mb-3').addClass('shake-animation');
                });
                
                // Afficher SweetAlert avec la liste des erreurs
                Swal.fire({
                    icon: 'error',
                    title: 'Formulaire incomplet',
                    html: `
                        <div style="text-align: left; max-height: 300px; overflow-y: auto;">
                            <p class="mb-3 fw-bold">Veuillez corriger les erreurs suivantes :</p>
                            <ul style="list-style: none; padding-left: 0;">
                                ${errors.map(error => `<li style="margin-bottom: 8px; color: #dc3545;">${error}</li>`).join('')}
                            </ul>
                        </div>
                    `,
                    confirmButtonColor: '#3454d1',
                    confirmButtonText: 'J\'ai compris',
                    customClass: {
                        popup: 'swal2-popup-custom'
                    }
                });
                
                // Scroll vers le premier champ en erreur
                $('html, body').animate({
                    scrollTop: errorFields[0].offset().top - 100
                }, 500);
                
                return false;
            }
            
            return true;
        }

        // ============ SOUSTITUDE DU FORMULAIRE ============
        $('#etablissementForm').on('submit', function(e) {
            e.preventDefault();
            
            // Valider le formulaire
            if (!validateForm()) {
                return false;
            }
            
            // Afficher le chargement
            Swal.fire({
                title: 'Enregistrement en cours...',
                text: 'Veuillez patienter',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Soumettre le formulaire
            this.submit();
        });

        // ============ GESTION DES ERREURS DE VALIDATION ============
        @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Erreur de validation',
            html: '<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
            confirmButtonColor: '#3454d1'
        });
        @endif

        // ============ METTRE À JOUR LE TEXTE DU SWITCH ============
        $('#activeSwitch').on('change', function() {
            const label = $(this).next('label');
            if ($(this).is(':checked')) {
                label.text('Actif');
            } else {
                label.text('Inactif');
            }
        });

        // ============ SUPPRIMER LA CLASSE IS-INVALID AU FOCUS ============
        $('input, select, textarea').on('focus', function() {
            $(this).removeClass('is-invalid');
            $(this).closest('.mb-3').removeClass('shake-animation');
        });

        // ============ VALIDATION EN TEMPS RÉEL POUR L'EMAIL ============
        $('#email, #email_admin').on('blur', function() {
            const email = $(this).val();
            const field = $(this);
            
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                field.addClass('is-invalid');
                field.siblings('.invalid-feedback').text('Format d\'email invalide');
            } else {
                field.removeClass('is-invalid');
            }
        });

        // ============ VALIDATION EN TEMPS RÉEL POUR LE MOT DE PASSE ============
        $('#password').on('blur', function() {
            const password = $(this).val();
            
            if (password && password.length < 6) {
                $(this).addClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('Le mot de passe doit contenir au moins 6 caractères');
            } else {
                $(this).removeClass('is-invalid');
            }
        });

        // ============ VALIDATION EN TEMPS RÉEL POUR LE TÉLÉPHONE ============
        $('#telephone, #telephone_admin').on('blur', function() {
            const phone = $(this).val();
            
            if (phone && phone.trim() === '') {
                $(this).addClass('is-invalid');
                $(this).siblings('.invalid-feedback').text('Ce champ est obligatoire');
            } else {
                $(this).removeClass('is-invalid');
            }
        });
    });
</script>
@endpush