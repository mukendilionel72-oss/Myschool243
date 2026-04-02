<header id="header" id="home">
    @php
        $plateforme = App\Models\Plateforme::first();
        
        // Gestion du chemin du logo
        $logoPath = null;
        $logoExists = false;
        if ($plateforme && $plateforme->logo_url) {
            $logoPath = $plateforme->logo_url;
            if (!str_starts_with($logoPath, 'http') && !str_starts_with($logoPath, 'storage/') && !str_starts_with($logoPath, '/storage')) {
                $logoPath = 'storage/' . $logoPath;
            }
            $logoExists = file_exists(public_path($logoPath));
        }
        
        // Vérifier si l'utilisateur est connecté
        $user = Auth::user();
        $isAuthenticated = Auth::check();
        $roleCode = $isAuthenticated ? optional($user->role)->code_role : '';
    @endphp
    
    <div class="header-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-6 col-8 header-top-left no-padding">
                    <ul>
                        @if($plateforme && $plateforme->facebook_url)
                            <li><a href="{{ $plateforme->facebook_url }}" target="_blank"><i class="fa fa-facebook"></i></a></li>
                        @endif
                        
                        @if($plateforme && $plateforme->twitter_url)
                            <li><a href="{{ $plateforme->twitter_url }}" target="_blank"><i class="fa fa-twitter"></i></a></li>
                        @endif
                        
                        @if($plateforme && $plateforme->linkedin_url)
                            <li><a href="{{ $plateforme->linkedin_url }}" target="_blank"><i class="fa fa-linkedin"></i></a></li>
                        @endif
                        
                        @if($plateforme && $plateforme->whatsapp_url)
                            <li><a href="{{ $plateforme->whatsapp_url }}" target="_blank"><i class="fa fa-whatsapp"></i></a></li>
                        @endif
                        
                        {{-- Icônes par défaut si aucun réseau social configuré --}}
                        @if(!$plateforme || (!$plateforme->facebook_url && !$plateforme->twitter_url && !$plateforme->linkedin_url && !$plateforme->whatsapp_url))
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                            <li><a href="#"><i class="fa fa-whatsapp"></i></a></li>
                        @endif
                    </ul>			
                </div>
                <div class="col-lg-6 col-sm-6 col-4 header-top-right no-padding">
                    @if($plateforme && $plateforme->telephone)
                        <a href="tel:{{ $plateforme->telephone }}" style="text-decoration: none;">
                            <span class="lnr lnr-phone-handset"></span> 
                            <span class="text">{{ $plateforme->telephone }}</span>
                        </a>
                    @else
                        <a href="tel:+243 123 456 789" style="text-decoration: none;">
                            <span class="lnr lnr-phone-handset"></span> 
                            <span class="text">+243 123 456 789</span>
                        </a>
                    @endif
                    
                    @if($plateforme && $plateforme->email_contact)
                        <a href="mailto:{{ $plateforme->email_contact }}" style="text-decoration: none;">
                            <span class="lnr lnr-envelope"></span> 
                            <span class="text">{{ $plateforme->email_contact }}</span>
                        </a>
                    @else
                        <a href="mailto:contact@schoolapp-rdc.com" style="text-decoration: none;">
                            <span class="lnr lnr-envelope"></span> 
                            <span class="text">contact@schoolapp-rdc.com</span>
                        </a>	
                    @endif		
                </div>
            </div>			  					
        </div>
    </div>
    
    <div class="container main-menu">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo" class="col-auto pb-2">
                <a href="{{ route('accueil.index') }}" class="d-flex align-items-center">
                    {{-- Logo si existe --}}
                    @if($plateforme && $plateforme->logo_url && $logoExists)
                        <img src="{{ asset($logoPath) }}" alt="{{ $plateforme->nom }}" title="{{ $plateforme->nom }}" style="max-height: 50px; width: auto;" />
                    @endif
                    
                    {{-- Nom de la plateforme - UNIQUEMENT si le logo n'existe PAS --}}
                    @if(!$plateforme || !$plateforme->logo_url || !$logoExists)
                        @if($plateforme && $plateforme->nom)
                            <span class="plateforme-name">{{ $plateforme->nom }}</span>
                        @else
                            <span class="plateforme-name">SchoolApp RDC</span>
                        @endif
                    @endif
                </a>
            </div>
            
            <!-- Menu centré -->
            <nav id="nav-menu-container" class="col">
                <ul class="nav-menu d-flex justify-content-center">
                    <li><a href="{{ route('accueil.index') }}">Accueil</a></li>
                    <li><a href="#">À propos</a></li>
                    <li><a href="{{ route('offres.plans') }}">Nos offres</a></li>
                    <li><a href="{{ route('accueil.contact') }}">Contact</a></li>
                    <li><a href="#">Blog</a></li>
                    
                    @auth
                        {{-- Menu pour utilisateur connecté --}}
                        @if($roleCode === 'SUPER_ADMIN')
                            <li class="menu-has-children">
                                <a href="{{ route('dashboard.super-admin.index') }}">
                                    <i class="fa fa-dashboard me-1"></i> Dashboard
                                </a>
                                <ul>
                                    <li><a href="{{ route('dashboard.super-admin.etablissements.index') }}">Établissements</a></li>
                                    <li><a href="{{ route('dashboard.super-admin.souscriptions.index') }}">Souscriptions</a></li>
                                    <li><a href="{{ route('dashboard.super-admin.plans.index') }}">Plans</a></li>
                                    <li><a href="{{ route('dashboard.super-admin.statistiques.index') }}">Statistiques</a></li>
                                </ul>
                            </li>
                        @elseif($roleCode === 'ADMIN_ECOLE')
                            <li class="menu-has-children">
                                <a href="{{ route('accueil.index') }}">
                                    <i class="fa fa-building me-1"></i> Mon école
                                </a>
                                <ul>
                                    <li><a href="{{ route('admin.factures.index') }}">Mes factures</a></li>
                                    <li><a href="#">Mon abonnement</a></li>
                                    <li><a href="#">Gestion</a></li>
                                </ul>
                            </li>
                        @elseif($roleCode === 'ENSEIGNANT')
                            <li class="menu-has-children">
                                <a href="{{ route('enseignant.dashboard.index') }}">
                                    <i class="fa fa-chalkboard-teacher me-1"></i> Enseignant
                                </a>
                                <ul>
                                    <li><a href="#">Mes classes</a></li>
                                    <li><a href="#">Saisie des notes</a></li>
                                    <li><a href="#">Emploi du temps</a></li>
                                </ul>
                            </li>
                        @elseif($roleCode === 'PARENT')
                            <li class="menu-has-children">
                                <a href="{{ route('parent.dashboard.index') }}">
                                    <i class="fa fa-users me-1"></i> Parent
                                </a>
                                <ul>
                                    <li><a href="#">Mes enfants</a></li>
                                    <li><a href="#">Suivi scolaire</a></li>
                                    <li><a href="#">Paiements</a></li>
                                </ul>
                            </li>
                        @elseif($roleCode === 'ELEVE')
                            <li class="menu-has-children">
                                <a href="{{ route('eleve.dashboard.index') }}">
                                    <i class="fa fa-graduation-cap me-1"></i> Élève
                                </a>
                                <ul>
                                    <li><a href="#">Mes notes</a></li>
                                    <li><a href="#">Emploi du temps</a></li>
                                    <li><a href="#">Mes absences</a></li>
                                </ul>
                            </li>
                        @endif
                        
                        {{-- Mon profil --}}
                        <li class="menu-has-children">
                            <a href="#">
                                <i class="fa fa-user-circle me-1"></i> {{ Str::limit($user->username ?? 'Mon compte', 20) }}
                            </a>
                            <ul>
                                <li class="divider"></li>
                                <li>
                                    <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                                        <i class="fa fa-sign-out me-1"></i> Déconnexion
                                    </a>
                                    <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                                </li>
                            </ul>
                        </li>
                        
                    @else
                        {{-- Menu pour utilisateur non connecté --}}
                        <li><a href="{{ route('login') }}">Connexion</a></li>
                        <li class="menu-has-children">
                            <a href="">Espaces</a>
                            <ul>
                                <li><a href="#">Espace Parents</a></li>
                                <li><a href="#">Espace Élèves</a></li>
                                <li><a href="#">Espace Enseignants</a></li>
                                <li><a href="#">Espace Administration</a></li>
                            </ul>
                        </li>
                    @endauth
                    
                    <li class="menu-has-children">
                        <a href="">Infos légales</a>
                        <ul>
                            <li><a href="#">Mentions légales</a></li>
                            <li><a href="#">Confidentialité</a></li>
                            <li><a href="#">CGU</a></li>
                        </ul>
                    </li>
                </ul>
            </nav><!-- #nav-menu-container -->
            
            <!-- Espace vide pour équilibrer -->
            <div class="col-auto" style="width: 120px;"></div>
        </div>
    </div>
</header><!-- #header -->

<!-- Ajout des CDN Font Awesome et Linearicons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">

<style>
    #logo a {
        text-decoration: none;
    }
    #logo a:hover {
        opacity: 0.8;
    }
    
    /* Style pour le nom de la plateforme (quand logo absent) */
    .plateforme-name {
        font-size: 1.5rem;
        font-weight: bold;
        color: white;
        background: linear-gradient(135deg, #dc3545, #fd7e14);
        padding: 8px 20px;
        border-radius: 12px;
        display: inline-block;
        letter-spacing: 1px;
    }
    
    #logo a:hover .plateforme-name {
        opacity: 0.9;
        transform: scale(1.02);
        transition: all 0.3s ease;
    }
    
    /* Menu centré */
    #nav-menu-container {
        flex: 1;
        text-align: center;
    }
    
    .nav-menu {
        margin: 0;
        padding: 0;
        list-style: none;
        display: flex !important;
        justify-content: center;
        gap: 25px;
    }
    
    .nav-menu li {
        position: relative;
    }
    
    /* TEXTE DU MENU EN BLANC */
    .nav-menu li a {
        color: white !important;
        font-weight: 500;
        transition: color 0.3s ease;
        text-decoration: none;
        font-size: 0.95rem;
        display: inline-flex;
        align-items: center;
    }
    
    .nav-menu li a i {
        margin-right: 4px;
        color: white;
    }
    
    .nav-menu li a:hover {
        color: #ffc107 !important;
    }
    
    .nav-menu li a:hover i {
        color: #ffc107;
    }
    
    .nav-menu .menu-has-children > a:after {
        content: "\f107";
        font-family: FontAwesome;
        margin-left: 5px;
        font-size: 12px;
        color: white;
    }
    
    .nav-menu .menu-has-children:hover > a:after {
        color: #ffc107;
    }
    
    /* Sous-menu - fond sombre */
    .nav-menu .sub-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background: #2c3e50 !important;
        min-width: 200px;
        padding: 10px 0;
        border-radius: 8px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        z-index: 1000;
    }
    
    .nav-menu .menu-has-children:hover .sub-menu {
        opacity: 1;
        visibility: visible;
    }
    
    .nav-menu .sub-menu li {
        display: block;
        margin: 0;
        padding: 0;
    }
    
    .nav-menu .sub-menu li a {
        display: block;
        padding: 8px 20px;
        color: white !important;
        font-size: 0.85rem;
        background: transparent;
    }
    
    .nav-menu .sub-menu li a:hover {
        background-color: #007bff !important;
        color: white !important;
    }
    
    .divider {
        height: 1px;
        background-color: #e9ecef;
        margin: 5px 0;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
        .main-menu .row {
            flex-direction: column;
        }
        
        #logo {
            text-align: center;
            margin-bottom: 15px;
        }
        
        #nav-menu-container {
            width: 100%;
        }
        
        .nav-menu {
            flex-direction: column;
            gap: 10px;
            text-align: center;
        }
        
        .nav-menu .sub-menu {
            position: static;
            opacity: 1;
            visibility: visible;
            box-shadow: none;
            padding-left: 20px;
            background: rgba(44, 62, 80, 0.95) !important;
            margin-top: 5px;
        }
        
        .nav-menu .sub-menu li a {
            padding: 5px 15px;
            color: white !important;
        }
        
        .nav-menu .sub-menu li a:hover {
            background-color: #007bff !important;
        }
        
        .col-auto {
            width: 100% !important;
        }
    }
</style>