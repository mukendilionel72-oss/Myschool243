@extends('base-eleve')

@section('title')
    Modifier mon profil - {{ $user->display_name ?? 'Élève' }}
@endsection

@section('styles')
<style>
    /* ===== STYLES PERSONNALISÉS ===== */
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 30px 0;
        margin-bottom: 30px;
        border-radius: 0 0 50px 50px;
        color: white;
    }
    
    /* Photo parfaitement arrondie avec Bootstrap */
    .profile-photo-wrapper {
        position: relative;
        display: inline-block;
    }
    
    .photo-upload-btn {
        position: absolute;
        bottom: 5px;
        right: 5px;
        width: 40px;
        height: 40px;
        border-radius: 50% !important;
        padding: 0 !important;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #3454d1 !important;
        border: 3px solid white !important;
        color: white !important;
        box-shadow: 0 5px 15px rgba(52,84,209,0.3);
        z-index: 10;
    }
    
    .photo-upload-btn:hover {
        background: #1e3a8a !important;
        transform: scale(1.1);
    }
    
    /* Bouton de sélection de photo - placé près du matricule */
    .photo-select-btn {
        background: white !important;
        border: 2px solid #3454d1 !important;
        color: #3454d1 !important;
        border-radius: 50px !important;
        padding: 8px 20px !important;
        font-weight: 600 !important;
        font-size: 0.9rem !important;
        transition: all 0.3s !important;
        box-shadow: 0 4px 10px rgba(52,84,209,0.1) !important;
    }
    
    .photo-select-btn:hover {
        background: #3454d1 !important;
        color: white !important;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(52,84,209,0.3) !important;
    }
    
    .photo-select-btn i {
        margin-right: 8px;
        font-size: 1rem;
    }
    
    /* Correction du bouton outline */
    .btn-outline-custom {
        background: white !important;
        border: 2px solid #dee2e6 !important;
        color: #495057 !important;
        padding: 10px 25px !important;
        font-weight: 600 !important;
        border-radius: 50px !important;
        transition: all 0.3s !important;
    }
    
    .btn-outline-custom:hover {
        background: #f8f9fa !important;
        border-color: #adb5bd !important;
        color: #212529 !important;
        transform: translateY(-2px);
    }
    
    .btn-outline-custom i {
        margin-right: 8px;
    }
    
    /* Bouton primaire */
    .btn-primary-custom {
        background: linear-gradient(135deg, #667eea, #764ba2) !important;
        border: none !important;
        color: white !important;
        padding: 10px 30px !important;
        font-weight: 600 !important;
        border-radius: 50px !important;
        box-shadow: 0 5px 15px rgba(102,126,234,0.3) !important;
        transition: all 0.3s !important;
    }
    
    .btn-primary-custom:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102,126,234,0.4) !important;
    }
    
    .btn-primary-custom i {
        margin-right: 8px;
    }
    
    /* Onglets */
    .nav-tabs-custom {
        border-bottom: 2px solid #dee2e6;
        margin-bottom: 30px;
    }
    
    .nav-tabs-custom .nav-link {
        border: none;
        padding: 12px 25px;
        font-weight: 600;
        color: #6c757d;
        position: relative;
        margin-right: 10px;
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
    
    /* Cartes */
    .info-card {
        background: white;
        border-radius: 15px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.03);
        border: 1px solid #f0f0f0;
    }
    
    /* Champs readonly */
    .form-control[readonly] {
        background-color: #f8f9fa;
        cursor: default;
    }
    
    /* Badge matricule */
    .matricule-badge {
        background: rgba(255,255,255,0.2);
        color: white;
        padding: 5px 15px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        display: inline-block;
        margin-top: 10px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .photo-select-btn {
            margin-top: 15px;
        }
        
        .d-flex.align-items-center {
            flex-direction: column;
            text-align: center;
        }
        
        .ms-3 {
            margin-left: 0 !important;
            margin-top: 15px;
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
                <div class="page-header-title">
                    <h5 class="m-b-10">Mon profil</h5>
                </div>
                <ul class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.index') }}">Accueil</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('dashboard.eleve.profil') }}">Profil</a></li>
                    <li class="breadcrumb-item active">Modifier</li>
                </ul>
            </div>
        </div>
        <!-- [ page-header ] end -->

        <!-- [ Main Content ] start -->
        <div class="main-content">
            <div class="container">
                <!-- Header avec photo et infos -->
                <div class="profile-header">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    <!-- Photo de profil avec classe Bootstrap rounded-circle -->
                                    <div class="profile-photo-wrapper">
                                        <img id="photoPreview" 
                                             src="{{ $user->photo_utilisateur ? Storage::url($user->photo_utilisateur) . '?v=' . time() : asset('assets/images/default-avatar.png') }}" 
                                             alt="Photo de profil" 
                                             class="rounded-circle border border-white border-4 shadow" 
                                             style="width: 120px; height: 120px; object-fit: cover;">
                                        <button type="button" class="btn photo-upload-btn" onclick="document.getElementById('photoInput').click()">
                                            <i class="feather-camera"></i>
                                        </button>
                                    </div>
                                    
                                    <!-- Nom et matricule -->
                                    <div class="ms-4">
                                        <h2 class="text-dark mb-2">{{ $inscription->nom_complet_eleve ?? $eleve->personne->nom_complet }}</h2>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="matricule-badge">
                                                <i class="feather-hash me-1"></i> {{ $eleve->matricule ?? 'Matricule non disponible' }}
                                            </span>
                                            <!-- Bouton de sélection photo placé près du matricule -->
                                            <button type="button" class="btn photo-select-btn text-dark" onclick="document.getElementById('photoInput').click()">
                                                <i class="feather-camera me-2"></i> Changer la photo
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row justify-content-center">
                    <div class="col-lg-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-body p-4">
                                <form method="POST" action="{{ route('dashboard.eleve.profil.update') }}" 
                                      enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <!-- Input file caché - DÉPLACÉ À L'INTÉRIEUR DU FORMULAIRE -->
                                    <input type="file" 
                                           id="photoInput" 
                                           name="photo_utilisateur" 
                                           accept="image/*" 
                                           style="display: none;"
                                           onchange="previewImage(this)">

                                    <!-- Alertes -->
                                    @if(session('success'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                            <i class="feather-check-circle me-2"></i>
                                            {{ session('success') }}
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    @if($errors->any())
                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                            <i class="feather-alert-triangle me-2"></i>
                                            <strong>Erreurs :</strong>
                                            <ul class="mb-0 mt-2">
                                                @foreach($errors->all() as $error)
                                                    <li>{{ $error }}</li>
                                                @endforeach
                                            </ul>
                                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                        </div>
                                    @endif

                                    <!-- Onglets horizontaux Bootstrap -->
                                    <ul class="nav nav-tabs nav-tabs-custom" id="profileTab" role="tablist">
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#info" type="button" role="tab">
                                                <i class="feather-user"></i> Informations
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="contact-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#contact" type="button" role="tab">
                                                <i class="feather-mail"></i> Contact
                                            </button>
                                        </li>
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link" id="security-tab" data-bs-toggle="tab" 
                                                    data-bs-target="#security" type="button" role="tab">
                                                <i class="feather-lock"></i> Sécurité
                                            </button>
                                        </li>
                                    </ul>

                                    <!-- Contenu des onglets -->
                                    <div class="tab-content mt-4" id="profileTabContent">
                                        <!-- Onglet Informations -->
                                        <div class="tab-pane fade show active" id="info" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Nom complet</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           value="{{ $inscription->nom_complet_eleve ?? $eleve->personne->nom_complet }}" 
                                                           readonly>
                                                    <small class="text-muted"><i class="feather-lock me-1"></i>Non modifiable</small>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Matricule</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           value="{{ $eleve->matricule ?? 'N/A' }}" 
                                                           readonly>
                                                    <small class="text-muted"><i class="feather-lock me-1"></i>Non modifiable</small>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Date de naissance</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           value="{{ $inscription->date_naissance_eleve ? \Carbon\Carbon::parse($inscription->date_naissance_eleve)->format('d/m/Y') : 'N/A' }}" 
                                                           readonly>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Lieu de naissance</label>
                                                    <input type="text" 
                                                           class="form-control" 
                                                           value="{{ $inscription->lieu_naissance_eleve ?? 'N/A' }}" 
                                                           readonly>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Onglet Contact -->
                                        <div class="tab-pane fade" id="contact" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                                    <input type="email" 
                                                           name="email" 
                                                           class="form-control @error('email') is-invalid @enderror" 
                                                           value="{{ old('email', $user->email) }}"
                                                           placeholder="exemple@email.com">
                                                    @error('email')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="text-muted"><i class="feather-info me-1"></i>Utilisé pour la connexion</small>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Téléphone <span class="text-danger">*</span></label>
                                                    <input type="tel" 
                                                           name="telephone" 
                                                           class="form-control @error('telephone') is-invalid @enderror" 
                                                           value="{{ old('telephone', $user->telephone) }}"
                                                           placeholder="+243 81 234 5678">
                                                    @error('telephone')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="text-muted"><i class="feather-phone me-1"></i>Format international</small>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Onglet Sécurité -->
                                        <div class="tab-pane fade" id="security" role="tabpanel">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Nouveau mot de passe</label>
                                                    <input type="password" 
                                                           name="password" 
                                                           class="form-control @error('password') is-invalid @enderror" 
                                                           placeholder="••••••••">
                                                    @error('password')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                    <small class="text-muted"><i class="feather-key me-1"></i>Minimum 6 caractères</small>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-semibold">Confirmer le mot de passe</label>
                                                    <input type="password" 
                                                           name="password_confirmation" 
                                                           class="form-control" 
                                                           placeholder="••••••••">
                                                    <small class="text-muted"><i class="feather-check me-1"></i>Laissez vide pour ne pas changer</small>
                                                </div>
                                            </div>
                                            <div class="alert alert-info mt-3">
                                                <i class="feather-info me-2"></i>
                                                Utilisez un mot de passe fort avec des lettres, chiffres et caractères spéciaux.
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Boutons d'action -->
                                    <div class="d-flex justify-content-end gap-3 mt-4 text-danger">
                                        <a href="{{ route('dashboard.eleve.profil') }}" class="btn btn-outline-custom text-dark">
                                            <i class="feather-x me-2 text-danger"></i> Annuler
                                        </a>
                                        <button type="submit" class="btn btn-primary-custom text-dark">
                                            <i class="feather-save me-2"></i> Enregistrer
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- [ Main Content ] end -->
    </div>

    <!-- [ Footer ] start -->
    @include('Home/container/Footer-page')
    <!-- [ Footer ] end -->

    <!-- [Theme Customizer] start -->
    @include('Home/container/Theme-Customizer')
    <!-- [Theme Customizer] end -->
</main>

@push('scripts')
<script>
    function previewImage(input) {
        if (input.files && input.files[0]) {
            if (input.files[0].size > 2 * 1024 * 1024) {
                alert('❌ La photo ne doit pas dépasser 2MB');
                input.value = '';
                return;
            }
            
            if (!input.files[0].type.match('image.*')) {
                alert('❌ Veuillez sélectionner une image valide');
                input.value = '';
                return;
            }
            
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection