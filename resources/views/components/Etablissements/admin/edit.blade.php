{{-- resources/views/components/etablissement/edit.blade.php --}}

@extends('base')

@section('title')
    Modifier les informations de l'établissement - {{ $etablissement->nom ?? 'SchoolApp RDC' }}
@endsection

@section('content')
    <main class="nxl-container">
        <div class="nxl-content">
            <!-- [ page-header ] start -->
            <div class="page-header">
                <div class="page-header-left d-flex align-items-center">
                    <div class="page-header-title">
                        <h5 class="m-b-10">Modifier l'établissement</h5>
                    </div>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('accueil.index') }}">Accueil</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.etablissement.index') }}">Mon établissement</a>
                        </li>
                        <li class="breadcrumb-item active">Modifier</li>
                    </ul>
                </div>
                <div class="page-header-right ms-auto">
                    <div class="page-header-right-items">
                        <a href="{{ route('admin.etablissement.index') }}" class="btn btn-outline-secondary">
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
                                    <i class="feather-home me-2"></i>
                                    Modifier la configuration de l'établissement
                                </h5>
                            </div>

                            <div class="card-body">
                                <form action="{{ route('admin.etablissement.update') }}" method="POST"
                                    enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <!-- NAVIGATION PAR ONGLETS HORIZONTAUX -->
                                    <ul class="nav nav-tabs mb-4" id="etablissementFormTabs" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="general-tab" data-bs-toggle="tab"
                                                data-bs-target="#general" type="button" role="tab">
                                                <i class="feather-info me-2"></i>Informations générales
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab"
                                                data-bs-target="#contact" type="button" role="tab">
                                                <i class="feather-phone me-2"></i>Coordonnées
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="legal-tab" data-bs-toggle="tab"
                                                data-bs-target="#legal" type="button" role="tab">
                                                <i class="feather-file-text me-2"></i>Informations légales
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="medias-tab" data-bs-toggle="tab"
                                                data-bs-target="#medias" type="button" role="tab">
                                                <i class="feather-image me-2"></i>Logo
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- CONTENU DES ONGLETS -->
                                    <div class="tab-content" id="etablissementFormTabsContent">

                                        <!-- ONGLET 1: INFORMATIONS GÉNÉRALES -->
                                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-tag me-1 text-primary"></i>Nom de l'établissement
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('nom') is-invalid @enderror"
                                                        name="nom" value="{{ old('nom', $etablissement->nom) }}"
                                                        placeholder="Collège Marie Mère du Rédempteur" required>
                                                    @error('nom')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-award me-1 text-primary"></i>Sigle
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('sigle') is-invalid @enderror"
                                                        name="sigle" value="{{ old('sigle', $etablissement->sigle) }}"
                                                        placeholder="CMMR">
                                                    @error('sigle')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-layers me-1 text-primary"></i>Type d'établissement
                                                        <span class="text-danger">*</span>
                                                    </label>
                                                    <select class="form-select @error('type') is-invalid @enderror"
                                                        name="type" required>
                                                        <option value="etatique"
                                                            {{ old('type', $etablissement->type) == 'etatique' ? 'selected' : '' }}>
                                                            Étatique</option>
                                                        <option value="conventionne"
                                                            {{ old('type', $etablissement->type) == 'conventionne' ? 'selected' : '' }}>
                                                            Conventionné</option>
                                                        <option value="prive"
                                                            {{ old('type', $etablissement->type) == 'prive' ? 'selected' : '' }}>
                                                            Privé</option>
                                                        <option value="confessionnel"
                                                            {{ old('type', $etablissement->type) == 'confessionnel' ? 'selected' : '' }}>
                                                            Confessionnel</option>
                                                    </select>
                                                    @error('type')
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
                                                        value="{{ old('date_creation_etablissement', $etablissement->date_creation_etablissement ? \Carbon\Carbon::parse($etablissement->date_creation_etablissement)->format('Y-m-d') : '') }}">
                                                    @error('date_creation_etablissement')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-user me-1 text-primary"></i>Directeur
                                                    </label>
                                                    <select class="form-select @error('directeur_id') is-invalid @enderror"
                                                        name="directeur_id">
                                                        <option value="">-- Sélectionner un directeur --</option>
                                                        @if (isset($directeurs) && is_iterable($directeurs) && count($directeurs) > 0)
                                                            @foreach ($directeurs as $directeur)
                                                                @if (is_object($directeur))
                                                                    <option value="{{ $directeur->id }}"
                                                                        {{ old('directeur_id', $etablissement->directeur_id ?? '') == $directeur->id ? 'selected' : '' }}>
                                                                        {{ $directeur->nom_complet ?? 'N/A' }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                    <small class="text-muted d-block mt-1">
                                                        <i class="feather-info me-1"></i>
                                                        L'administrateur principal de l'école est sélectionné par défaut.
                                                    </small>
                                                    @error('directeur_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-dollar-sign me-1 text-primary"></i>Devise de base
                                                    </label>
                                                    <select
                                                        class="form-select @error('devise_base_id') is-invalid @enderror"
                                                        name="devise_base_id">
                                                        <option value="">-- Sélectionner une devise --</option>
                                                        @foreach ($devises as $devise)
                                                            <option value="{{ $devise->id }}"
                                                                {{ old('devise_base_id', $etablissement->devise_base_id) == $devise->id ? 'selected' : '' }}>
                                                                {{ $devise->code }} - {{ $devise->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('devise_base_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 2: COORDONNÉES -->
                                        <div class="tab-pane fade" id="contact" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-phone me-1 text-primary"></i>Téléphone
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('telephone') is-invalid @enderror"
                                                        name="telephone"
                                                        value="{{ old('telephone', $etablissement->telephone) }}"
                                                        placeholder="+243 81 234 5678">
                                                    @error('telephone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-mail me-1 text-primary"></i>Email
                                                    </label>
                                                    <input type="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        name="email" value="{{ old('email', $etablissement->email) }}"
                                                        placeholder="contact@ecole.cd">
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
                                                        value="{{ old('adresse', $etablissement->adresse) }}"
                                                        placeholder="123 Avenue de la Révolution">
                                                    @error('adresse')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-navigation me-1 text-primary"></i>Commune
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('commune') is-invalid @enderror"
                                                        name="commune"
                                                        value="{{ old('commune', $etablissement->commune) }}"
                                                        placeholder="Kinshasa">
                                                    @error('commune')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-map me-1 text-primary"></i>Quartier
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('quartier') is-invalid @enderror"
                                                        name="quartier"
                                                        value="{{ old('quartier', $etablissement->quartier) }}"
                                                        placeholder="Mont-Ngafula">
                                                    @error('quartier')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 3: INFORMATIONS LÉGALES -->
                                        <div class="tab-pane fade" id="legal" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-file-text me-1 text-primary"></i>Numéro
                                                        d'agrément
                                                    </label>
                                                    <input type="text"
                                                        class="form-control @error('numero_agrement') is-invalid @enderror"
                                                        name="numero_agrement"
                                                        value="{{ old('numero_agrement', $etablissement->numero_agrement) }}"
                                                        placeholder="AD-5242-AED5">
                                                    @error('numero_agrement')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">
                                                        <i class="feather-credit-card me-1 text-primary"></i>Devise de base
                                                    </label>
                                                    <select
                                                        class="form-select @error('devise_base_id') is-invalid @enderror"
                                                        name="devise_base_id">
                                                        <option value="">-- Sélectionner une devise --</option>
                                                        @foreach ($devises as $devise)
                                                            <option value="{{ $devise->id }}"
                                                                {{ old('devise_base_id', $etablissement->devise_base_id) == $devise->id ? 'selected' : '' }}>
                                                                {{ $devise->code }} - {{ $devise->nom }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @error('devise_base_id')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- ONGLET 4: LOGO -->
                                        <div class="tab-pane fade" id="medias" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fw-semibold d-block">
                                                        <i class="feather-image me-1 text-primary"></i>Logo de
                                                        l'établissement
                                                    </label>
                                                    <div class="text-center border rounded p-4 bg-light">
                                                        <!-- PRÉVISUALISATION DU LOGO -->
                                                        <div id="logo-preview-container" class="mb-3">
                                                            @if ($etablissement->logo_url)
                                                                <img src="{{ asset('storage/' . $etablissement->logo_url) }}"
                                                                    id="logo-preview" alt="Logo actuel"
                                                                    class="img-thumbnail"
                                                                    style="max-height: 120px; max-width: 100%;">
                                                            @else
                                                                <img src="https://via.placeholder.com/120x120?text=Logo"
                                                                    id="logo-preview" alt="Aperçu logo"
                                                                    class="img-thumbnail"
                                                                    style="max-height: 120px; max-width: 100%; display: none;">
                                                                <div id="logo-placeholder" class="text-muted">
                                                                    <i class="feather-image fs-40"></i>
                                                                    <p class="mb-0 mt-2">Aucun logo</p>
                                                                </div>
                                                            @endif
                                                        </div>

                                                        <input type="file"
                                                            class="form-control @error('logo') is-invalid @enderror"
                                                            name="logo" id="logo-input"
                                                            accept="image/jpeg,image/png,image/jpg,image/gif">
                                                        <small class="text-muted d-block mt-2">Formats: JPG, PNG, GIF.
                                                            Max: 2Mo</small>

                                                        @if ($etablissement->logo_url)
                                                            <div class="mt-2">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox"
                                                                        name="remove_logo" value="1"
                                                                        id="removeLogo">
                                                                    <label class="form-check-label text-danger"
                                                                        for="removeLogo">
                                                                        <i class="feather-trash-2 me-1"></i>Supprimer le
                                                                        logo actuel
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        @endif
                                                    </div>
                                                    @error('logo')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- BOUTONS D'ACTION -->
                                    <div class="d-flex justify-content-end gap-3 mt-4 pt-3 border-top">
                                        <a href="{{ route('admin.etablissement.index') }}" class="btn btn-secondary">
                                            <i class="feather-x me-2"></i>Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary">
                                            <i class="feather-save me-2"></i>
                                            Mettre à jour
                                        </button>
                                    </div>
                                </form>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // PRÉVISUALISATION DU LOGO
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

        .border.rounded.p-4.bg-light {
            transition: all 0.3s ease;
        }

        .border.rounded.p-4.bg-light:hover {
            border-color: #3454d1 !important;
            box-shadow: 0 0 10px rgba(52, 84, 209, 0.2);
        }

        .btn-primary {
            background-color: #3454d1;
            border-color: #3454d1;
        }

        .btn-primary:hover {
            background-color: #2d46b8;
            border-color: #2d46b8;
        }

        .text-muted small {
            font-size: 0.7rem;
        }
    </style>
@endpush
