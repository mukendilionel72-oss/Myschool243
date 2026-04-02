<header id="header" id="home">
    <style>
        #logo {
            display: flex;
            align-items: center;
        }

        #logo a {
            display: flex;
            align-items: center;
            text-decoration: none;
        }

        #logo img {
            max-height: 60px;
            width: auto;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        #logo img:hover {
            transform: scale(1.02);
        }

        #logo .bg-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px !important;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
            transition: all 0.3s ease;
        }
        
        #logo .bg-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 6px 16px rgba(102, 126, 234, 0.4);
        }

        /* Responsive */
        @media (max-width: 768px) {
            #logo img {
                max-height: 45px;
                border-radius: 8px;
            }
            
            #logo .bg-primary {
                width: 40px !important;
                height: 40px !important;
                font-size: 14px !important;
                border-radius: 8px !important;
            }
            
            #logo .ms-2 {
                font-size: 14px !important;
            }
        }
        
        /* Animation douce */
        #logo a {
            transition: all 0.3s ease;
        }
    </style>
    
    <div class="header-top">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-sm-6 col-8 header-top-left no-padding">
                    <ul>
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-whatsapp"></i></a></li>
                    </ul>
                </div>
                <div class="col-lg-6 col-sm-6 col-4 header-top-right no-padding">
                    <a href="tel:+243812345678"><span class="lnr lnr-phone-handset"></span> <span class="text">+243 81
                            234 5678</span></a>
                    <a href="mailto:contact@ecolerdc.cd"><span class="lnr lnr-envelope"></span> <span
                            class="text">contact@ecolerdc.cd</span></a>
                </div>
            </div>
        </div>
    </div>

    <div class="container main-menu">
        <div class="row align-items-center justify-content-between d-flex">
            <div id="logo">
                @php
                    use App\Models\Etablissement;
                    
                    $user = Auth::user();
                    $etablissement = null;
                    $logoUrl = null;
                    $nomEtablissement = 'SchoolApp RDC';
                    $sigleEtablissement = 'SA';
                    
                    if ($user && method_exists($user, 'estSuperAdmin') && !$user->estSuperAdmin()) {
                        $etablissement = Etablissement::deLEtablissement()->first();
                        if ($etablissement) {
                            $nomEtablissement = $etablissement->nom ?? 'SchoolApp RDC';
                            $sigleEtablissement = $etablissement->sigle ?? 'SA';
                            $logoUrl = $etablissement->logo_url ?? null;
                        }
                    }
                @endphp
                
                <a href="{{ route('accueil.index') }}">
                    @if (!empty($logoUrl) && Storage::disk('public')->exists($logoUrl))
                        <img src="{{ Storage::url($logoUrl) }}" alt="{{ $sigleEtablissement }}" 
                             style="max-height: 60px; width: auto;" 
                             title="{{ $nomEtablissement }}" />
                    @else
                        <div class="d-flex align-items-center">
                            <div class="bg-primary text-white d-flex align-items-center justify-content-center" 
                                 style="width: 50px; height: 50px; font-weight: bold; font-size: 18px;">
                                {{ strtoupper(substr($sigleEtablissement, 0, 2)) }}
                            </div>
                            <span class="ms-2 fw-bold text-dark" style="font-size: 18px;">{{ $nomEtablissement }}</span>
                        </div>
                    @endif
                </a>
            </div>

            <nav id="nav-menu-container">
                <ul class="nav-menu">
                    <li><a href="{{ route('accueil.index') }}">Accueil</a></li>
                    <li><a href="{{ route('accueil.ecole') }}">L'école</a></li>
                    <li><a href="{{ route('accueil.admission') }}">Admissions</a></li>
                    <li><a href="{{ route('accueil.pedagogie') }}">Pédagogie</a></li>
                    <li><a href="{{ route('accueil.actu') }}">Actualités</a></li>

                    @auth
                        @php
                            $user = Auth::user();

                            // ✅ Récupérer l'ID de manière sécurisée
                            $userId = $user->getAuthIdentifier();

                            // Charger l'utilisateur avec ses relations
                            $utilisateur = \App\Models\Utilisateur::with(['personne', 'role'])->find($userId);

                            // Récupérer le code du rôle (avec vérification de sécurité)
                            $roleCode = optional($utilisateur->role)->code_role ?? '';

                            // Déterminer le dashboard en fonction du code_role
                            if ($roleCode === 'SUPER_ADMIN') {
                                $dashboardRoute = 'dashboard.super-admin.index';
                                $roleDisplay = 'Super Admin';
                                $dashboardName = 'Dashboard Super Admin';
                            } elseif (
                                $roleCode === 'ADMIN_ECOLE' ||
                                in_array($roleCode, [
                                    'DIRECTION',
                                    'SECRETAIRE',
                                    'COMPTABLE',
                                    'CENSEUR',
                                    'PREFET',
                                    'BIBLIOTHECAIRE',
                                    'ADMINISTRATION',
                                ])
                            ) {
                                $dashboardRoute = 'dashboard.administration';
                                $roleDisplay = match ($roleCode) {
                                    'ADMIN_ECOLE' => 'Admin École',
                                    'DIRECTION' => 'Direction',
                                    'SECRETAIRE' => 'Secrétaire',
                                    'COMPTABLE' => 'Comptable',
                                    'CENSEUR' => 'Censeur',
                                    'PREFET' => 'Préfet',
                                    'BIBLIOTHECAIRE' => 'Bibliothécaire',
                                    default => 'Administration',
                                };
                                $dashboardName = 'Tableau de bord';
                            } elseif ($roleCode === 'ENSEIGNANT') {
                                $dashboardRoute = 'dashboard.enseignant';
                                $roleDisplay = 'Enseignant';
                                $dashboardName = 'Mon espace';
                            } elseif ($roleCode === 'ELEVE') {
                                $dashboardRoute = 'dashboard.eleve.index';
                                $roleDisplay = 'Élève';
                                $dashboardName = 'Mon espace';
                            } elseif ($roleCode === 'PARENT') {
                                $dashboardRoute = 'dashboard.parent.dashboard';
                                $roleDisplay = 'Parent';
                                $dashboardName = 'Mon espace';
                            } else {
                                // Fallback pour les rôles inconnus
                                $dashboardRoute = 'accueil.index';
                                $roleDisplay = optional($utilisateur->role)->nom_role ?? 'Utilisateur';
                                $dashboardName = 'Accueil';
                            }

                            // Liste des rôles administratifs
                            $adminRoles = [
                                'SUPER_ADMIN',
                                'ADMIN_ECOLE',
                                'DIRECTION',
                                'SECRETAIRE',
                                'COMPTABLE',
                                'CENSEUR',
                                'PREFET',
                                'BIBLIOTHECAIRE',
                                'ADMINISTRATION',
                            ];
                            $isAdmin = in_array($roleCode, $adminRoles);

                            // Nom d'affichage de l'utilisateur
                            $displayName =
                                optional($utilisateur->personne)->nom_complet ??
                                ($utilisateur->username ?? 'Utilisateur');
                        @endphp

                        <!-- Menu Informations (pour tous) -->
                        <li class="menu-has-children"><a href="">Informations</a>
                            <ul>
                                <li><a href="{{ route('accueil.communication') }}">Communications</a></li>
                                <li><a href="{{ route('accueil.calendrier') }}">Calendrier scolaire</a></li>
                                <li><a href="{{ route('accueil.programme') }}">Programmes</a></li>
                                <li><a href="{{ route('accueil.annuaire') }}">Annuaire</a></li>
                            </ul>
                        </li>

                        <!-- Menus dynamiques selon le rôle -->
                        @if ($roleCode === 'SUPER_ADMIN')
                            <li><a href="{{ route('dashboard.super-admin.index') }}">Dashboard</a></li>
                        @elseif($isAdmin)
                            <li><a href="{{ route('dashboard.administration') }}">Dashboard</a></li>
                        @elseif($roleCode === 'ENSEIGNANT')
                            <li><a href="{{ route('dashboard.enseignant') }}">Dashboard</a></li>
                        @elseif($roleCode === 'ELEVE')
                            <li><a href="{{ route('dashboard.eleve.index') }}">Dashboard</a></li>
                        @elseif($roleCode === 'PARENT')
                            <li><a href="{{ route('dashboard.parent.dashboard') }}">Dashboard</a></li>
                        @endif

                        <!-- Menu utilisateur -->
                        <li class="menu-has-children"><a href="">{{ $displayName }}</a>
                            <ul>
                                <li><a href="{{ route($dashboardRoute) }}"><i class="fa fa-dashboard"></i>
                                        {{ $dashboardName }}</a></li>
                                <li><a href="{{ route('dashboard.profil.edit') }}"><i class="fa fa-user"></i> Mon
                                        profil</a></li>
                                <li><a href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i
                                            class="fa fa-sign-out"></i> Déconnexion</a></li>
                            </ul>
                        </li>
                    @else
                        <!-- Menu non connecté -->
                        <li class="menu-has-children"><a href="">Espace</a>
                            <ul>
                                <li><a href="{{ route('login') }}">Connexion</a></li>
                                <li><a href="{{ route('offres.plans') }}">Nos offres</a></li>
                                <li><a href="{{ route('offres.inscription') }}">Inscription école</a></li>
                            </ul>
                        </li>
                    @endauth

                    <li><a href="{{ route('accueil.contact') }}">Contact</a></li>
                </ul>
            </nav><!-- #nav-menu-container -->
        </div>
    </div>
</header><!-- #header -->

<form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
    @csrf
</form>