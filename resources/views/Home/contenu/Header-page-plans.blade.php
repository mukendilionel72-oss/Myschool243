<header id="header" id="home">
    @php
        $plateforme = App\Models\Plateforme::first();
        
        // Gestion du chemin du logo
        $logoPath = null;
        if ($plateforme && $plateforme->logo_url) {
            $logoPath = $plateforme->logo_url;
            // Si le chemin ne commence pas par http et ne contient pas storage/, on ajoute storage/
            if (!str_starts_with($logoPath, 'http') && !str_starts_with($logoPath, 'storage/') && !str_starts_with($logoPath, '/storage')) {
                $logoPath = 'storage/' . $logoPath;
            }
        }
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
                        
                        {{-- Garder les icônes par défaut si aucun réseau social configuré --}}
                        @if(!$plateforme || (!$plateforme->facebook_url && !$plateforme->twitter_url && !$plateforme->linkedin_url && !$plateforme->whatsapp_url))
                            <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                            <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                            <li><a href="#"><i class="fa fa-dribbble"></i></a></li>
                            <li><a href="#"><i class="fa fa-behance"></i></a></li>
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
                        <a href="tel:+953 012 3654 896" style="text-decoration: none;">
                            <span class="lnr lnr-phone-handset"></span> 
                            <span class="text">+953 012 3654 896</span>
                        </a>
                    @endif
                    
                    @if($plateforme && $plateforme->email_contact)
                        <a href="mailto:{{ $plateforme->email_contact }}" style="text-decoration: none;">
                            <span class="lnr lnr-envelope"></span> 
                            <span class="text">{{ $plateforme->email_contact }}</span>
                        </a>
                    @else
                        <a href="mailto:support@colorlib.com" style="text-decoration: none;">
                            <span class="lnr lnr-envelope"></span> 
                            <span class="text">support@colorlib.com</span>
                        </a>	
                    @endif		
                </div>
            </div>			  					
        </div>
    </div>
    
    <div class="container main-menu">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
                <a href="{{ route('offres.plans') }}">
                    @if($plateforme && $plateforme->logo_url && $logoPath && file_exists(public_path($logoPath)))
                        <img src="{{ asset($logoPath) }}" alt="{{ $plateforme->nom }}" title="{{ $plateforme->nom }}" class="logo-img" />
                    @else
                        {{-- Si le logo n'existe pas, afficher le nom de la plateforme en blanc --}}
                        <span class="plateforme-name">{{ $plateforme->nom ?? 'SchoolApp RDC' }}</span>
                    @endif
                </a>
            </div>
            
            <!-- Menu centré -->
            <nav id="nav-menu-container" class="text-center">
                <ul class="nav-menu d-flex justify-content-center">
                    <li><a href="{{ route('offres.plans') }}">Nos offres</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">À propos</a></li>
                    <li><a href="#">FAQ</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="{{ route('login') }}">Connexion</a></li>
                    
                   
                    
                    <li class="menu-has-children"><a href="">Infos légales</a>
                        <ul>
                            <li><a href="#">Mentions légales</a></li>
                            <li><a href="#">Confidentialité</a></li>
                        </ul>
                    </li>					          					          		          
                </ul>
            </nav><!-- #nav-menu-container -->		    		
        </div>
    </div>
</header><!-- #header -->

<!-- Ajout des CDN Font Awesome (versions récentes) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="https://cdn.linearicons.com/free/1.0.0/icon-font.min.css">

<style>
    /* Styles pour le logo et le nom de la plateforme */
    #logo a {
        text-decoration: none;
        display: inline-block;
    }
    
    /* Logo arrondi */
    .logo-img {
        max-height: 50px;
        width: auto;
        border-radius: 12px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .logo-img:hover {
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    /* Style pour le nom de la plateforme (quand le logo n'est pas chargé) */
    .plateforme-name {
        font-size: 1.5rem;
        font-weight: bold;
        color: white;
        background: linear-gradient(135deg, #dc3545, #fd7e14);
        padding: 8px 20px;
        border-radius: 12px;
        display: inline-block;
        letter-spacing: 1px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    #logo a:hover .plateforme-name {
        opacity: 0.9;
        transform: scale(1.02);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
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
        gap: 30px;
    }
    
    .nav-menu li {
        position: relative;
    }
    
    .nav-menu li a {
        color: dark !important;
        font-weight: 500;
        transition: color 0.3s ease;
        text-decoration: none;
        font-size: 1rem;
        
    }
    
    .nav-menu li a:hover {
        color: #ffc107 !important;
    }
    
    .nav-menu .menu-has-children > a:after {
        content: "\f107";
        font-family: FontAwesome;
        margin-left: 5px;
        color: white;
    }
    
    /* ✅ SOUS-MENU CORRIGÉ */
    .nav-menu .sub-menu {
        position: absolute;
        top: 100%;
        left: 0;
        background: #2c3e50 !important;
        min-width: 200px;
        padding: 10px 0;
        border-radius: 8px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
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
    
    /* ✅ Texte blanc dans le sous-menu (sans class text-dark) */
    .nav-menu .sub-menu li a {
        display: block;
        padding: 10px 20px;
        color: white !important;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        background: transparent;
    }
    
    .nav-menu .sub-menu li a:hover {
        background-color: #dc3545 !important;
        color: white !important;
        padding-left: 25px;
    }
    
    /* Responsive */
    @media (max-width: 768px) {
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
            color: white !important;
            padding: 8px 15px;
        }
        
        .nav-menu .sub-menu li a:hover {
            background-color: #dc3545 !important;
            padding-left: 20px;
        }
        
        #nav-menu-container {
            width: 100%;
            margin-top: 15px;
        }
        
        .main-menu .row {
            flex-direction: column;
        }
        
        #logo {
            text-align: center;
            margin-bottom: 10px;
        }
        
        .nav-menu .menu-has-children > a:after {
            color: white;
        }
    }
</style>