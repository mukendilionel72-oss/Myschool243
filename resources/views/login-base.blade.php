<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $plateforme = App\Models\Plateforme::first();
        $siteTitle = $plateforme->nom ?? 'SchoolApp RDC';
        $siteSigle = $plateforme->sigle ?? 'SA';
        $siteDescription = $plateforme->description ?? 'Système de Gestion Scolaire RDC - Gestion complète des établissements scolaires en République Démocratique du Congo';
        $faviconPath = null;
        if ($plateforme && $plateforme->favicon_url) {
            $faviconPath = $plateforme->favicon_url;
            if (!str_starts_with($faviconPath, 'http') && !str_starts_with($faviconPath, 'storage/') && !str_starts_with($faviconPath, '/storage')) {
                $faviconPath = 'storage/' . $faviconPath;
            }
        }
    @endphp
    <meta name="description" content="{{ $siteDescription }}">
    <meta name="keyword" content="gestion scolaire, RDC, école, bulletins, élèves, enseignants, parents, notes, paiements">
    <meta name="author" content="theme_ocean">
    <!--! BEGIN: Apps Title-->
    <title>{{ $siteTitle }} || Connexion</title>
    <!--! END:  Apps Title-->
    <!--! BEGIN: Favicon-->
    @if($plateforme && $plateforme->favicon_url && $faviconPath && file_exists(public_path($faviconPath)))
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset($faviconPath) }}">
    @else
        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/images/favicon.ico') }}">
    @endif
    <!--! END: Favicon-->
    <!--! BEGIN: Bootstrap CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <!--! END: Bootstrap CSS-->
    <!--! BEGIN: Vendors CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/vendors/css/vendors.min.css') }}">
    <!--! END: Vendors CSS-->
    <!--! BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/theme.min.css') }}">
    <!--! END: Custom CSS-->
    <!--! HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries !-->
    <!--[if lt IE 9]>
    <script src="https:oss.maxcdn.com/html5shiv/3.7.2/html5shiv.min.js"></script>
    <script src="https:oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->

    <style>
        .alert-danger {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1rem;
            border-radius: 0.25rem;
            list-style: none;
        }

        .alert-danger p {
            margin-bottom: 0;
        }

        .alert-danger p:not(:last-child) {
            margin-bottom: 0.5rem;
        }

        .auth-cover-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-light-brand {
            background-color: #f8f9fa;
            border-color: #e9ecef;
            color: #495057;
            transition: all 0.3s ease;
        }

        .btn-light-brand:hover {
            background-color: #e9ecef;
            border-color: #dee2e6;
            color: #212529;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .invalid-feedback {
            display: block;
            font-size: 0.85rem;
            margin-top: 0.25rem;
        }

        .custom-control-label {
            cursor: pointer;
        }
        
        /* Style pour le logo dans le formulaire de connexion */
        .auth-logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        
        .auth-logo img {
            max-height: 60px;
            width: auto;
            border-radius: 12px;
        }
        
        .auth-logo .plateforme-name {
            font-size: 1.8rem;
            font-weight: bold;
            color: #dc3545;
            display: inline-block;
        }
        
        .auth-sigle {
            font-size: 1rem;
            color: #6c757d;
            margin-top: 0.25rem;
        }
    </style>
</head>

<body>
    <!--! ================================================================ !-->
    <!--! [Start] Main Content !-->
    <!--! ================================================================ !-->
    <main class="auth-cover-wrapper">
        <div class="auth-cover-content-inner">
            <div class="auth-cover-content-wrapper">
                <div class="auth-img">
                    <img src="{{ asset('assets/images/auth/auth-cover-login-bg.svg') }}" alt="Illustration connexion"
                        class="img-fluid">
                </div>
            </div>
        </div>
        <div class="auth-cover-sidebar-inner">
            <div class="auth-cover-card-wrapper">
                <div class="auth-cover-card p-sm-5">
                    
                    <!-- Logo ou nom de la plateforme -->
                    <div class="auth-logo">
                        @php
                            $logoPath = null;
                            if ($plateforme && $plateforme->logo_url) {
                                $logoPath = $plateforme->logo_url;
                                if (!str_starts_with($logoPath, 'http') && !str_starts_with($logoPath, 'storage/') && !str_starts_with($logoPath, '/storage')) {
                                    $logoPath = 'storage/' . $logoPath;
                                }
                            }
                        @endphp
                        @if($plateforme && $plateforme->logo_url && $logoPath && file_exists(public_path($logoPath)))
                            <img src="{{ asset($logoPath) }}" alt="{{ $siteTitle }}" title="{{ $siteTitle }}">
                        @else
                            <span class="plateforme-name">{{ $siteTitle }}</span>
                            @if($siteSigle && $siteSigle != $siteTitle)
                                <div class="auth-sigle">{{ $siteSigle }}</div>
                            @endif
                        @endif
                    </div>

                    <p class="fs-12 fw-medium text-muted">Bienvenue sur <strong>{{ $siteTitle }}</strong>, {{ $plateforme->slogan ?? 'le système de gestion scolaire pour la République Démocratique du Congo.' }} Accédez à votre espace selon votre profil.</p>

                    <!-- Affichage des erreurs de validation -->
                    @if ($errors->any())
                        <div class="alert-danger">
                            @foreach ($errors->all() as $error)
                                <p class="mb-0">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    <!-- Affichage des messages de succès (déconnexion, etc.) -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <!-- Affichage des messages d'info -->
                    @if (session('info'))
                        <div class="alert alert-info">
                            {{ session('info') }}
                        </div>
                    @endif

                    <!-- Affichage des erreurs de session -->
                    @if (session('error'))
                        <div class="alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.attempt') }}" class="w-100 mt-4 pt-2">
                        @csrf
                        <div class="mb-4">
                            <input type="text" name="username"
                                class="form-control @error('username') is-invalid @enderror"
                                placeholder="Nom d'utilisateur ou Matricule" value="{{ old('username') }}" required
                                autofocus>
                            @error('username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" placeholder="Mot de passe"
                                required>
                            @error('password')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" name="remember" class="custom-control-input" id="rememberMe"
                                        {{ old('remember') ? 'checked' : '' }}>
                                    <label class="custom-control-label c-pointer" for="rememberMe">Se souvenir de
                                        moi</label>
                                </div>
                            </div>
                            <div>
                                <a href="{{ route('password.request') }}" class="fs-11 text-primary">Mot de passe
                                    oublié ?</a>
                            </div>
                        </div>
                        <div class="mt-5">
                            <button type="submit" class="btn btn-lg btn-primary w-100">
                                <i class="feather-log-in me-2"></i>Se connecter
                            </button>
                        </div>
                    </form>

                    <div class="mt-5 text-center">
                        <p class="text-muted mb-2">
                            <i class="feather-users me-1"></i>
                            Vous êtes directeur d'établissement et souhaitez digitaliser votre école ?
                        </p>
                        <a href="{{ route('offres.plans') }}" class="btn btn-outline-primary btn-sm">
                            <i class="feather-plus-circle me-1"></i>Créer un compte établissement
                        </a>
                    </div>

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            &copy; {{ date('Y') }} {{ $siteTitle }}. Tous droits réservés.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <!--! ================================================================ !-->
    <!--! [End] Main Content !-->
    <!--! ================================================================ !-->

    <!--! ================================================================ !-->
    <!--! BEGIN: Theme Customizer !-->
    <!--! ================================================================ !-->
    <div class="theme-customizer">
        <div class="customizer-handle">
            <a href="javascript:void(0);" class="cutomizer-open-trigger bg-primary">
                <i class="feather-settings"></i>
            </a>
        </div>
        <div class="customizer-sidebar-wrapper">
            <div
                class="customizer-sidebar-header px-4 ht-80 border-bottom d-flex align-items-center justify-content-between">
                <h5 class="mb-0">Paramètres du thème</h5>
                <a href="javascript:void(0);" class="cutomizer-close-trigger d-flex">
                    <i class="feather-x"></i>
                </a>
            </div>
            <div class="customizer-sidebar-body position-relative p-4" data-scrollbar-target="#psScrollbarInit">
                <!-- BEGIN: [Skins] -->
                <div class="position-relative px-3 pb-3 pt-4 mt-3 mb-5 border border-gray-2 theme-options-set">
                    <label
                        class="py-1 px-2 fs-8 fw-bold text-uppercase text-muted text-spacing-2 bg-white border border-gray-2 position-absolute rounded-2 options-label"
                        style="top: -12px">Apparence</label>
                    <div class="row g-2 theme-options-items app-skin" id="appSkinList">
                        <div class="col-6 text-center position-relative single-option light-button active">
                            <input type="radio" class="btn-check" id="app-skin-light" name="app-skin"
                                value="1" data-app-skin="app-skin-light" checked>
                            <label
                                class="py-2 fs-9 fw-bold text-dark text-uppercase text-spacing-1 border border-gray-2 w-100 h-100 c-pointer position-relative options-label"
                                for="app-skin-light">Clair</label>
                        </div>
                        <div class="col-6 text-center position-relative single-option dark-button">
                            <input type="radio" class="btn-check" id="app-skin-dark" name="app-skin"
                                value="2" data-app-skin="app-skin-dark">
                            <label
                                class="py-2 fs-9 fw-bold text-dark text-uppercase text-spacing-1 border border-gray-2 w-100 h-100 c-pointer position-relative options-label"
                                for="app-skin-dark">Sombre</label>
                        </div>
                    </div>
                </div>
                <!-- END: [Skins] -->
            </div>
            <div class="customizer-sidebar-footer px-4 ht-60 border-top d-flex align-items-center gap-2">
                <div class="flex-fill w-50">
                    <a href="javascript:void(0);" class="btn btn-danger"
                        data-style="reset-all-common-style">Réinitialiser</a>
                </div>
            </div>
        </div>
    </div>
    <!--! ================================================================ !-->
    <!--! [End] Theme Customizer !-->
    <!--! ================================================================ !-->

    <!--! BEGIN: Vendors JS !-->
    <script src="{{ asset('assets/vendors/js/vendors.min.js') }}"></script>
    <!-- vendors.min.js {always must need to be top} -->
    <!--! END: Vendors JS !-->

    <!--! BEGIN: Apps Init  !-->
    <script src="{{ asset('assets/js/common-init.min.js') }}"></script>
    <!--! END: Apps Init !-->

    <!--! BEGIN: Theme Customizer  !-->
    <script src="{{ asset('assets/js/theme-customizer-init.min.js') }}"></script>
    <!--! END: Theme Customizer !-->

    <!-- Script pour les démos de connexion -->
    <script>
        function setDemoCredentials(username, password) {
            document.querySelector('input[name="username"]').value = username;
            document.querySelector('input[name="password"]').value = password;
        }

        // Initialisation des tooltips Bootstrap
        document.addEventListener('DOMContentLoaded', function() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        function togglePasswordVisibility() {
            const passwordInput = document.querySelector('input[name="password"]');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }
    </script>

    <style>
        .password-toggle {
            position: relative;
        }

        .password-toggle .toggle-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            z-index: 10;
        }
    </style>
</body>

</html>