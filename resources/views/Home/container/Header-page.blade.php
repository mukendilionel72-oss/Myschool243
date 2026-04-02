<!--! ================================================================ !-->
<!--! [Start] Navigation Menu ADMIN ÉCOLE !-->
<!--! ================================================================ !-->
<nav class="nxl-navigation">
    <div class="navbar-wrapper">
        <div class="m-header">
            <a href="{{ route('accueil.index') }}" class="b-brand d-flex align-items-center justify-content-center w-100"
                title="{{ $etablissement->nom ?? 'SchoolApp RDC' }}">
                @php
                    use App\Models\Etablissement;

                    $user = Auth::user();
                    $etablissement = null;

                    if ($user && method_exists($user, 'estSuperAdmin') && !$user->estSuperAdmin()) {
                        $etablissement = Etablissement::deLEtablissement()->first();
                    }

                    $nomEtablissement = $etablissement->nom ?? 'SchoolApp RDC';
                    $sigleEtablissement = $etablissement->sigle ?? 'SA';
                    $logoUrl = $etablissement->logo_url ?? null;
                @endphp

                @if (!empty($logoUrl))
                    <img src="{{ Storage::url($logoUrl) }}" alt="{{ $sigleEtablissement }}"
                        class="logo logo-lg d-none d-sm-block mx-auto" style="max-height: 55px; width: auto;"
                        title="{{ $nomEtablissement }}" />
                    <img src="{{ Storage::url($logoUrl) }}" alt="{{ $sigleEtablissement }}"
                        class="logo logo-sm d-block d-sm-none mx-auto" style="max-height: 40px; width: auto;"
                        title="{{ $nomEtablissement }}" />
                @else
                    <div class="logo logo-lg d-none d-sm-flex align-items-center justify-content-center rounded-3 shadow-lg mx-auto"
                        style="width: 120px; height: 50px; font-weight: 700; font-size: 18px; letter-spacing: 1px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; animation: glowPulse 2s infinite ease-in-out; border: 1px solid rgba(255,255,255,0.2);"
                        title="{{ $nomEtablissement }}">
                        {{ strtoupper(substr($sigleEtablissement, 0, 3)) }}
                    </div>
                    <div class="logo logo-sm d-flex d-sm-none align-items-center justify-content-center rounded-2 mx-auto"
                        style="width: 45px; height: 45px; font-weight: 700; font-size: 16px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; animation: glowPulse 2s infinite ease-in-out;"
                        title="{{ $nomEtablissement }}">
                        {{ strtoupper(substr($sigleEtablissement, 0, 2)) }}
                    </div>
                @endif
            </a>
        </div>

        <style>
            @keyframes glowPulse {
                0% {
                    box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
                }
                50% {
                    box-shadow: 0 0 20px rgba(102, 126, 234, 0.7), 0 0 30px rgba(118, 75, 162, 0.5);
                }
                100% {
                    box-shadow: 0 0 5px rgba(102, 126, 234, 0.3);
                }
            }
            .m-header {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
            }
            .b-brand {
                display: flex;
                justify-content: center;
                align-items: center;
                width: 100%;
            }
            @media (max-width: 576px) {
                .logo-sm {
                    display: flex !important;
                }
                .logo-lg {
                    display: none !important;
                }
            }
        </style>

        <div class="navbar-content">
            <ul class="nxl-navbar">
                <!-- ========== DASHBOARD ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-airplay me-1"></i> TABLEAU DE BORD</label>
                </li>
                <li class="nxl-item {{ request()->routeIs('accueil.index') ? 'active' : '' }}">
                    <a href="{{ route('accueil.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-home"></i></span>
                        <span class="nxl-mtext">Accueil</span>
                    </a>
                </li>
                <li class="nxl-item {{ request()->routeIs('dashboard.administration') ? 'active' : '' }}">
                    <a href="{{ route('dashboard.administration') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-grid"></i></span>
                        <span class="nxl-mtext">Tableau de bord</span>
                    </a>
                </li>

                <!-- ========== ÉLÈVES ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-users me-1"></i> GESTION DES ÉLÈVES</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.eleves.*') || request()->routeIs('admin.inscription.*') || request()->routeIs('admin.absences-eleves.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-users"></i></span>
                        <span class="nxl-mtext">Élèves</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.eleves.index') }}">
                                <i class="feather-list me-2"></i>Liste des élèves
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.inscription.multiple') }}">
                                <i class="feather-plus-circle me-2"></i>Inscriptions
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.presences.index') }}">
                                <i class="feather-calendar me-2"></i>Présences / Absences
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== PÉDAGOGIE ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-book me-1"></i> GESTION PÉDAGOGIQUE</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.classes.*') || request()->routeIs('admin.matieres.*') || request()->routeIs('admin.cours.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-book"></i></span>
                        <span class="nxl-mtext">Structure pédagogique</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.structure-pedagogique.index') }}">
                                <i class="feather-book-open me-2"></i>Niv/Section/Option
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.classes.index') }}">
                                <i class="feather-layers me-2"></i>Classes
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.matieres.index') }}">
                                <i class="feather-book-open me-2"></i>Matières
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.cours.index') }}">
                                <i class="feather-clock me-2"></i>Cours
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.evaluations.*') || request()->routeIs('admin.notes.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-file-text"></i></span>
                        <span class="nxl-mtext">Évaluations & Notes</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.evaluations.index') }}">
                                <i class="feather-list me-2"></i>Évaluations
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.notes.index') }}">
                                <i class="feather-edit-2 me-2"></i>Notes
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.bulletins.index') }}">
                                <i class="feather-file-text me-2"></i>Bulletins
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.classements.index') }}">
                                <i class="feather-trending-up me-2"></i>Classements
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== FINANCES ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-dollar-sign me-1"></i> GESTION FINANCIÈRE</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.frais-scolaires.*') || request()->routeIs('admin.paiements.*') || request()->routeIs('admin.rapports-finance.*') || request()->routeIs('admin.factures-souscription.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-dollar-sign"></i></span>
                        <span class="nxl-mtext">Finances</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.frais-scolaires.index') }}">
                                <i class="feather-file-text me-2"></i>Frais scolaires
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.paiements.index') }}">
                                <i class="feather-credit-card me-2"></i>Paiements Fr-scolaires
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.paiement-abonnement.index') }}">
                                <i class="feather-credit-card me-2"></i>Paiements abonnement
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.factures-souscription.index') }}">
                                <i class="feather-file-text me-2"></i>Mes factures
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.rapports-finance.index') }}">
                                <i class="feather-bar-chart-2 me-2"></i>Rapports
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== CALENDRIER SCOLAIRE ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-calendar me-1"></i> CALENDRIER SCOLAIRE</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.annees-scolaires.*') || request()->routeIs('admin.trimestres.*') || request()->routeIs('admin.types-evaluation.*') || request()->routeIs('admin.evenements.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-calendar"></i></span>
                        <span class="nxl-mtext">Calendrier</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.annees-scolaires.index') }}">
                                <i class="feather-calendar me-2"></i>Années scolaires
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.trimestres.index') }}">
                                <i class="feather-layers me-2"></i>Semestres/Trimestres
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.types-evaluation.index') }}">
                                <i class="feather-file-text me-2"></i>Types d'évaluation
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.evenements.index') }}">
                                <i class="feather-calendar me-2"></i>Événements
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== COMMUNICATION ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-message-square me-1"></i> COMMUNICATION</label>
                </li>
                <li class="nxl-item nxl-hasmenu {{ request()->routeIs('admin.directions.*') || request()->routeIs('admin.messages.*') || request()->routeIs('admin.parents.*') ? 'active' : '' }}">
                    <a href="javascript:void(0);" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-message-square"></i></span>
                        <span class="nxl-mtext">Communication</span>
                        <span class="nxl-arrow"><i class="feather-chevron-right"></i></span>
                    </a>
                    <ul class="nxl-submenu">
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('accueil.notifications') }}">
                                <i class="feather-bell me-2"></i>Notifications
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.directions.index') }}">
                                <i class="feather-layers me-2"></i>Directions
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.messages.index') }}">
                                <i class="feather-message-square me-2"></i>Messages reçus
                            </a>
                        </li>
                        <li class="nxl-item">
                            <a class="nxl-link" href="{{ route('admin.parents.index') }}">
                                <i class="feather-users me-2"></i>Parents
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- ========== CONFIGURATION ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-settings me-1"></i> CONFIGURATION</label>
                </li>
                <li class="nxl-item {{ request()->routeIs('admin.etablissement.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.etablissement.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-home"></i></span>
                        <span class="nxl-mtext">Mon établissement</span>
                    </a>
                </li>
                <li class="nxl-item {{ request()->routeIs('admin.devises.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.devises.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-dollar-sign"></i></span>
                        <span class="nxl-mtext">Devises</span>
                    </a>
                </li>

                <!-- ========== ADMINISTRATION ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-shield me-1"></i> ADMINISTRATION</label>
                </li>
                <li class="nxl-item {{ request()->routeIs('admin.enseignants.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.enseignants.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-user-check"></i></span>
                        <span class="nxl-mtext">Enseignants</span>
                    </a>
                </li>
                <li class="nxl-item {{ request()->routeIs('admin.gestion-acces.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.gestion-acces.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-lock"></i></span>
                        <span class="nxl-mtext">Utilisateurs & Permissions</span>
                    </a>
                </li>

                <!-- ========== AIDE ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-life-buoy me-1"></i> AIDE</label>
                </li>
                <li class="nxl-item">
                    <a href="{{ route('admin.aide.agent.index') }}" class="nxl-link">
                        <span class="nxl-micon"><i class="feather-life-buoy"></i></span>
                        <span class="nxl-mtext">Centre d'aide</span>
                    </a>
                </li>

                <!-- ========== DÉCONNEXION ========== -->
                <li class="nxl-item nxl-caption">
                    <label><i class="feather-log-out me-1"></i> SESSION</label>
                </li>
                <li class="nxl-item">
                    <a href="{{ route('logout') }}" class="nxl-link"
                        onclick="event.preventDefault(); document.getElementById('logout-form-nav').submit();">
                        <span class="nxl-micon"><i class="feather-log-out"></i></span>
                        <span class="nxl-mtext">Déconnexion</span>
                    </a>
                    <form id="logout-form-nav" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</nav>
<!--! ================================================================ !-->
<!--! [End] Navigation Menu !-->
<!--! ================================================================ !-->

<!--! ================================================================ !-->
<!--! [Start] Header !-->
<!--! ================================================================ !-->
<header class="nxl-header">
    <div class="header-wrapper">
        <!-- Header Left -->
        <div class="header-left d-flex align-items-center gap-4">
            <a href="javascript:void(0);" class="nxl-head-mobile-toggler" id="mobile-collapse">
                <div class="hamburger hamburger--arrowturn">
                    <div class="hamburger-box">
                        <div class="hamburger-inner"></div>
                    </div>
                </div>
            </a>
            <div class="nxl-navigation-toggle">
                <a href="javascript:void(0);" id="menu-mini-button"><i class="feather-align-left"></i></a>
                <a href="javascript:void(0);" id="menu-expend-button" style="display: none"><i class="feather-arrow-right"></i></a>
            </div>
        </div>

        <!-- Header Right -->
        <div class="header-right ms-auto">
            <div class="d-flex align-items-center">
                <!-- Nom de l'établissement -->
                <div class="me-3 d-none d-md-block">
                    @php
                        $userHeader = Auth::user();
                        $etablissementHeader = null;

                        if ($userHeader && method_exists($userHeader, 'estSuperAdmin') && !$userHeader->estSuperAdmin()) {
                            $etablissementHeader = Etablissement::deLEtablissement()->first();
                        }

                        $nomEtablissementHeader = $etablissementHeader->nom ?? 'SchoolApp RDC';
                    @endphp
                    <span class="fw-semibold text-dark" style="font-size: 0.9rem;">
                        <i class="feather-home text-primary me-1"></i>
                        {{ $nomEtablissementHeader }}
                    </span>
                </div>

                <!-- User Dropdown -->
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown" role="button" data-bs-auto-close="outside">
                        @php
                            use App\Models\Utilisateur;
                            $authUser = Auth::user();
                            $utilisateur = null;
                            $initials = '';
                            $photoUrl = '';

                            if ($authUser && method_exists($authUser, 'getAuthIdentifier')) {
                                $userId = $authUser->getAuthIdentifier();
                                if ($userId) {
                                    $utilisateur = Utilisateur::with(['personne', 'role'])->find($userId);
                                }
                            }

                            if ($utilisateur) {
                                $displayName = '';
                                if ($utilisateur->personne && $utilisateur->personne->nom_complet) {
                                    $displayName = $utilisateur->personne->nom_complet;
                                } elseif ($utilisateur->username) {
                                    $displayName = $utilisateur->username;
                                }

                                if ($displayName) {
                                    $words = explode(' ', $displayName);
                                    foreach ($words as $word) {
                                        if (!empty($word)) {
                                            $initials .= strtoupper(substr($word, 0, 1));
                                        }
                                    }
                                    $initials = substr($initials, 0, 2);
                                } else {
                                    $initials = 'U';
                                }

                                if (!empty($utilisateur->photo_utilisateur) && Storage::disk('public')->exists($utilisateur->photo_utilisateur)) {
                                    $photoUrl = Storage::url($utilisateur->photo_utilisateur);
                                } elseif ($utilisateur->personne && !empty($utilisateur->personne->photo_url) && Storage::disk('public')->exists($utilisateur->personne->photo_url)) {
                                    $photoUrl = Storage::url($utilisateur->personne->photo_url);
                                }
                            } else {
                                $initials = 'U';
                            }
                        @endphp
                        @if ($photoUrl)
                            <img src="{{ $photoUrl }}" alt="Photo" class="img-fluid user-avtar me-0 rounded-circle" style="width: 40px; height: 40px; object-fit: cover;" />
                        @else
                            <div class="avatar-text bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">{{ $initials }}</div>
                        @endif
                    </a>

                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-timesheets-menu" style="min-width: 280px;">
                        <div class="dropdown-header">
                            <div class="d-flex align-items-center">
                                @if ($photoUrl)
                                    <img src="{{ $photoUrl }}" alt="Photo" class="img-fluid user-avtar me-2 rounded-circle" style="width: 40px; height: 40px; object-fit: cover;" />
                                @else
                                    <div class="avatar-text bg-primary text-white me-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; font-weight: bold;">{{ $initials }}</div>
                                @endif
                                <div>
                                    @php
                                        $displayName = '';
                                        $roleName = '';

                                        if ($utilisateur) {
                                            if ($utilisateur->personne && $utilisateur->personne->nom_complet) {
                                                $displayName = $utilisateur->personne->nom_complet;
                                            } elseif ($utilisateur->username) {
                                                $displayName = $utilisateur->username;
                                            } else {
                                                $displayName = 'Utilisateur';
                                            }

                                            if ($utilisateur->role) {
                                                $roleName = $utilisateur->role->nom_role ?? $utilisateur->role->name ?? 'Utilisateur';
                                            } else {
                                                $roleName = 'Administrateur';
                                            }
                                        } else {
                                            $displayName = 'Utilisateur';
                                            $roleName = 'Administrateur';
                                        }
                                    @endphp
                                    <h6 class="text-dark mb-0">{{ $displayName }}</h6>
                                    <span class="fs-12 fw-medium text-muted">{{ $roleName }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('dashboard.profil.edit') }}" class="dropdown-item">
                            <i class="feather-user me-2"></i> Mon profil
                        </a>
                        <a href="{{ route('admin.etablissement.index') }}" class="dropdown-item">
                            <i class="feather-home me-2"></i> Mon établissement
                        </a>

                        <div class="dropdown-divider"></div>

                        <a href="{{ route('logout') }}" class="dropdown-item text-danger" onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();">
                            <i class="feather-log-out me-2"></i> Déconnexion
                        </a>
                        <form id="logout-form-header" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </div>
                </div>

                <!-- Notifications -->
                <div class="dropdown nxl-h-item" id="notification-container">
                    <a class="nxl-head-link me-3" href="javascript:void(0);" id="notification-bell" role="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="feather-bell"></i>
                        <span class="badge bg-danger nxl-h-badge" id="notif-counter">0</span>
                    </a>

                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-notifications-menu" id="notif-dropdown">
                        <div class="d-flex justify-content-between align-items-center notifications-head">
                            <h6 class="fw-bold text-dark mb-0">Notifications</h6>
                            <a href="javascript:void(0);" id="mark-all-read" class="fs-11 text-success text-end ms-auto">
                                <i class="feather-check"></i> <span>Marquer tout comme lu</span>
                            </a>
                        </div>

                        <div id="notif-list">
                            <div class="text-center py-4">
                                <div class="spinner-border text-primary" role="status">
                                    <span class="visually-hidden">Chargement...</span>
                                </div>
                                <p class="text-muted mt-2">Chargement...</p>
                            </div>
                        </div>

                        <div class="text-center notifications-footer">
                            <a href="{{ route('accueil.notifications') }}" class="fs-13 fw-semibold text-dark">
                                Toutes les notifications
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="dropdown nxl-h-item nxl-header-search">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                        <i class="feather-search"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-search-dropdown">
                        <div class="input-group search-form">
                            <span class="input-group-text"><i class="feather-search fs-6 text-muted"></i></span>
                            <input type="text" class="form-control search-input-field" placeholder="Rechercher..." />
                            <span class="input-group-text"><button type="button" class="btn-close"></button></span>
                        </div>
                        <div class="dropdown-divider mt-0"></div>
                        <div class="search-items-wrapper">
                            <div class="searching-for px-4 py-2">
                                <p class="fs-11 fw-medium text-muted">Je recherche...</p>
                                <div class="d-flex flex-wrap gap-1">
                                    <a href="{{ route('admin.eleves.index') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Élèves</a>
                                    <a href="{{ route('admin.enseignants.index') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Enseignants</a>
                                    <a href="{{ route('admin.classes.index') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Classes</a>
                                    <a href="{{ route('admin.evaluations.index') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Évaluations</a>
                                    <a href="{{ route('admin.bulletins.index') }}" class="flex-fill border rounded py-1 px-2 text-center fs-11 fw-semibold">Bulletins</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Fullscreen -->
                <div class="nxl-h-item d-none d-sm-flex">
                    <div class="full-screen-switcher">
                        <a href="javascript:void(0);" class="nxl-head-link me-0" onclick="$('body').fullScreenHelper('toggle');">
                            <i class="feather-maximize maximize"></i>
                            <i class="feather-minimize minimize"></i>
                        </a>
                    </div>
                </div>

                <!-- Theme switcher -->
                <div class="nxl-h-item dark-light-theme">
                    <a href="javascript:void(0);" class="nxl-head-link me-0 dark-button"><i class="feather-moon"></i></a>
                    <a href="javascript:void(0);" class="nxl-head-link me-0 light-button" style="display: none"><i class="feather-sun"></i></a>
                </div>

                <!-- Calendar -->
                <div class="dropdown nxl-h-item">
                    <a href="javascript:void(0);" class="nxl-head-link me-0" data-bs-toggle="dropdown" role="button" data-bs-auto-close="outside">
                        <i class="feather-calendar"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end nxl-h-dropdown nxl-timesheets-menu">
                        <div class="d-flex justify-content-between align-items-center timesheets-head">
                            <h6 class="fw-bold text-dark mb-0">Calendrier</h6>
                            <a href="javascript:void(0);" class="fs-11 text-success text-end ms-auto" data-bs-toggle="tooltip" title="Événements à venir">
                                <i class="feather-calendar"></i> <span>Événements</span>
                            </a>
                        </div>
                        <div class="d-flex justify-content-between align-items-center flex-column timesheets-body">
                            <i class="feather-calendar fs-1 mb-4"></i>
                            <p class="text-muted">Aucun événement aujourd'hui!</p>
                            <a href="{{ route('admin.evenements.index') }}" class="btn btn-sm btn-primary mt-2">Voir calendrier</a>
                        </div>
                        <div class="text-center timesheets-footer">
                            <a href="{{ route('admin.evenements.index') }}" class="fs-13 fw-semibold text-dark">Tous les événements</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<audio id="notification-ding" preload="auto" style="display: none;">
    <source src="{{ asset('sounds/ding.mp3') }}" type="audio/mpeg">
</audio>

<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="user-id" content="{{ auth()->id() }}">

<script>
    // ============================================
    // NOTIFICATIONS - DROPDOWN
    // ============================================
    (function() {
        'use strict';

        console.log('✅ Script notifications chargé');

        let previousCount = 0;

        const counter = document.getElementById('notif-counter');
        const audio = document.getElementById('notification-ding');
        const dropdownList = document.getElementById('notif-list');

        function playDingSound() {
            if (!audio) return;
            audio.currentTime = 0;
            audio.play().catch(e => console.log('🔇 Son bloqué'));
        }

        function animateBell() {
            const bellIcon = document.querySelector('.feather-bell');
            if (!bellIcon) return;
            bellIcon.style.transition = 'transform 0.2s ease';
            bellIcon.style.transform = 'rotate(15deg)';
            setTimeout(() => bellIcon.style.transform = 'rotate(-15deg)', 100);
            setTimeout(() => bellIcon.style.transform = 'rotate(0)', 200);
        }

        function loadNotifications() {
            fetch('/accueil/api/notifications/dropdown', {
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            })
            .then(res => res.json())
            .then(data => {
                const newCount = data.unread_count || 0;
                if (counter) {
                    if (newCount > previousCount && newCount > 0) {
                        playDingSound();
                        animateBell();
                    }
                    counter.textContent = newCount;
                    counter.style.display = newCount > 0 ? 'inline-block' : 'none';
                    previousCount = newCount;
                }
                renderDropdownNotifications(data.notifications || []);
            })
            .catch(err => console.error('❌ Erreur:', err));
        }

        function renderDropdownNotifications(notifications) {
            if (!dropdownList) return;

            if (!notifications || notifications.length === 0) {
                dropdownList.innerHTML = `
                <div class="text-center py-4">
                    <i class="feather-bell-off fs-1 text-muted mb-2"></i>
                    <p class="text-muted">Aucune notification</p>
                </div>`;
                return;
            }

            let html = '';
            notifications.slice(0, 4).forEach(notif => {
                let bgColor = 'bg-primary';
                if (notif.color === 'success') bgColor = 'bg-success';
                else if (notif.color === 'info') bgColor = 'bg-info';
                else if (notif.color === 'danger') bgColor = 'bg-danger';
                else if (notif.color === 'warning') bgColor = 'bg-warning';

                html += `
                <div class="notifications-item ${!notif.is_read ? 'bg-light' : ''}" 
                     data-id="${notif.id}"
                     style="cursor: pointer;">
                    <div class="avatar-text ${bgColor} rounded me-3 d-flex align-items-center justify-content-center" 
                         style="width:40px;height:40px;">
                        <i class="feather-${notif.icon || 'bell'} text-white"></i>
                    </div>
                    <div class="notifications-desc">
                        <div class="font-body">
                            <span class="fw-semibold text-dark">${notif.title || ''}</span> 
                            ${notif.message || ''}
                        </div>
                        <div class="notifications-date text-muted">${notif.time || ''}</div>
                    </div>
                </div>`;
            });

            dropdownList.innerHTML = html;

            document.querySelectorAll('#notif-list .notifications-item').forEach(item => {
                item.addEventListener('click', function(e) {
                    const id = this.dataset.id;
                    if (id) markAsRead(id);
                });
            });
        }

        function markAsRead(id) {
            fetch(`/accueil/notifications/${id}/read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content,
                    'Content-Type': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) loadNotifications();
            })
            .catch(err => console.error('❌ Erreur:', err));
        }

        function markAllAsRead() {
            fetch('/accueil/notifications/read-all', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) loadNotifications();
            })
            .catch(err => console.error('❌ Erreur:', err));
        }

        document.addEventListener('DOMContentLoaded', function() {
            loadNotifications();
            setInterval(loadNotifications, 30000);

            document.getElementById('mark-all-read')?.addEventListener('click', function(e) {
                e.preventDefault();
                markAllAsRead();
            });
        });
    })();
</script>

<style>
    .notifications-item {
        display: flex;
        padding: 12px 16px;
        border-bottom: 1px solid #f0f0f0;
        transition: background 0.2s;
        cursor: pointer;
    }
    .notifications-item:hover {
        background-color: #f8f9fa;
    }
    .notifications-item.bg-light {
        background-color: #f0f7ff;
    }
    .avatar-text {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        flex-shrink: 0;
    }
    .badge.bg-danger {
        background-color: #dc3545 !important;
        color: white;
        padding: 3px 6px;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 5px;
    }
    .feather-bell {
        transition: transform 0.2s ease;
    }
    #notif-dropdown {
        min-width: 320px;
        max-width: 400px;
        padding: 0;
        margin-top: 10px;
        border: 1px solid rgba(0, 0, 0, 0.15);
        border-radius: 8px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
    }
    .notifications-head {
        padding: 12px 16px;
        border-bottom: 1px solid #f0f0f0;
        background-color: #f8f9fa;
        border-radius: 8px 8px 0 0;
    }
    .notifications-footer {
        padding: 10px 16px;
        border-top: 1px solid #f0f0f0;
        background-color: #f8f9fa;
        border-radius: 0 0 8px 8px;
    }
    .user-avtar {
        width: 40px;
        height: 40px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #fff;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .nxl-timesheets-menu {
        min-width: 280px !important;
        padding: 0 !important;
        border: 1px solid rgba(0, 0, 0, 0.15) !important;
        border-radius: 8px !important;
    }
    .nxl-timesheets-menu .dropdown-header {
        padding: 15px 20px !important;
        background-color: #f8f9fa !important;
        border-bottom: 1px solid #e9ecef !important;
        border-radius: 8px 8px 0 0 !important;
    }
    .nxl-timesheets-menu .dropdown-item {
        padding: 10px 20px !important;
        font-size: 14px !important;
    }
</style>
<!--! ================================================================ !-->
<!--! [End] Header !-->
<!--! ================================================================ !-->